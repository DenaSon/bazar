<?php

namespace App\Actions\Listings;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;

class ListingImages
{
    public const COLLECTION = 'images';

    public const DISK = 'listing-images';

    public const MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function maxCount(): int
    {
        return (int) config('listings.max_images', 6);
    }

    public static function maxKilobytes(): int
    {
        return (int) config('listings.max_image_kb', 5120);
    }

    /** @param array<mixed> $files */
    public function validateFiles(array $files, int $existing = 0): void
    {
        $this->validateCount(count($files) + $existing);
        foreach ($files as $file) {
            $this->inspect($file);
        }
    }

    private function validateCount(int $count): void
    {
        if ($count > self::maxCount()) {
            throw ValidationException::withMessages(['images' => __('listing.image_count', ['count' => self::maxCount()])]);
        }
    }

    /** @return array{bytes: string, extension: string} */
    private function inspect(mixed $file): array
    {
        if (! $file instanceof UploadedFile || ! $file->isValid()) {
            throw ValidationException::withMessages(['images' => __('listing.image_invalid')]);
        }

        try {
            $size = $file->getSize();
            if ($size === false || $size < 1 || $size > self::maxKilobytes() * 1024) {
                throw ValidationException::withMessages(['images' => __('listing.image_size', ['size' => self::maxKilobytes()])]);
            }
            $bytes = $file->get();
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable) {
            throw ValidationException::withMessages(['images' => __('listing.image_invalid')]);
        }

        if (! is_string($bytes) || $bytes === '' || strlen($bytes) > self::maxKilobytes() * 1024) {
            throw ValidationException::withMessages(['images' => __('listing.image_size', ['size' => self::maxKilobytes()])]);
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
        $dimensions = @getimagesizefromstring($bytes);
        if (! is_string($mime) || ! isset(self::MIME_EXTENSIONS[$mime]) || $dimensions === false
            || ($dimensions['mime'] ?? null) !== $mime
            || $dimensions[0] < 1 || $dimensions[1] < 1
            || $dimensions[0] > 4096 || $dimensions[1] > 4096
            || $dimensions[0] * $dimensions[1] > 12000000
            || ! function_exists('imagecreatefromstring')) {
            throw ValidationException::withMessages(['images' => __('listing.image_invalid')]);
        }

        // Decode, not just inspect the client extension or the header.
        $decoded = @imagecreatefromstring($bytes);
        if ($decoded === false) {
            throw ValidationException::withMessages(['images' => __('listing.image_invalid')]);
        }
        unset($decoded);

        return ['bytes' => $bytes, 'extension' => self::MIME_EXTENSIONS[$mime]];
    }

    /**
     * Caller holds the listing lock (or is creating it in the same transaction).
     * Random directories let the caller clean up filesystem writes on rollback.
     *
     * @param  array<mixed>  $files
     * @param  list<string>  $written
     */
    public function attach(Listing $listing, array $files, array &$written): void
    {
        $existing = $this->records($listing);
        $this->validateCount($existing->count() + count($files));
        $order = (int) $existing->max('order_column');

        foreach ($files as $file) {
            $image = $this->inspect($file);
            $key = (string) Str::uuid();
            $written[] = $key;
            $temporary = tempnam(sys_get_temp_dir(), 'bazar-image-');
            if ($temporary === false) {
                throw new RuntimeException('Unable to stage listing image.');
            }
            try {
                if (file_put_contents($temporary, $image['bytes']) !== strlen($image['bytes'])) {
                    throw new RuntimeException('Unable to stage listing image.');
                }
                $listing->addMedia($temporary)
                    ->preservingOriginal()
                    ->usingName('image')
                    ->usingFileName('image.'.$image['extension'])
                    ->withCustomProperties(['storage_key' => $key])
                    ->setOrder(++$order)
                    ->toMediaCollection(self::COLLECTION, self::DISK);
            } finally {
                @unlink($temporary);
            }
        }
        $listing->unsetRelation('media');
    }

    /** @return Builder<Media> */
    public function query(Listing $listing): Builder
    {
        return Media::query()
            ->where('model_type', $listing->getMorphClass())
            ->where('model_id', $listing->id)
            ->where('collection_name', self::COLLECTION)
            ->where('disk', self::DISK);
    }

    /** @return Collection<int, Media> */
    public function records(Listing $listing): Collection
    {
        return $this->query($listing)->orderBy('order_column')->orderBy('id')->get();
    }

    /** @param list<string> $keys */
    public function cleanup(array $keys): void
    {
        foreach ($keys as $key) {
            try {
                // In the event of an ambiguous commit failure, never delete a
                // directory still referenced by a committed media record.
                if (Media::query()->where('disk', self::DISK)->where('custom_properties->storage_key', $key)->exists()) {
                    continue;
                }
                Storage::disk(self::DISK)->deleteDirectory($key);
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }

    public function editable(User $actor, int $listingId, bool $lock = false): Listing
    {
        $listing = Listing::query()->when($lock, fn ($query) => $query->lockForUpdate())->findOrFail($listingId);
        Gate::forUser($actor)->authorize('view', $listing);
        Gate::forUser($actor)->authorize('update', $listing);
        // Editing published/expired/rejected listings belongs to the lifecycle phase.
        abort_unless($listing->status === ListingStatus::PendingReview, 403);

        return $listing;
    }

    /** @param array<mixed> $files */
    public function append(User $actor, int $listingId, array $files): void
    {
        $written = [];
        try {
            DB::transaction(function () use ($actor, $listingId, $files, &$written): void {
                $listing = $this->editable(User::query()->findOrFail($actor->id), $listingId, true);
                $this->attach($listing, $files, $written);
                activity('listings')->performedOn($listing)->causedBy($actor)->event('images_added')->log('listings.images_added');
            });
        } catch (Throwable $exception) {
            $this->cleanup($written);
            throw $exception;
        }
    }

    public function remove(User $actor, int $listingId, int $mediaId): void
    {
        $key = DB::transaction(function () use ($actor, $listingId, $mediaId): string {
            $listing = $this->editable(User::query()->findOrFail($actor->id), $listingId, true);
            $media = $this->query($listing)->findOrFail($mediaId);
            $key = $media->getCustomProperty('storage_key');
            abort_unless(is_string($key) && Str::isUuid($key), 404);
            // Delete the reference first; filesystem deletion must not precede
            // the database commit. No public URL can address an orphaned file.
            $this->query($listing)->whereKey($mediaId)->delete();
            $this->renumber($this->records($listing)->all());
            activity('listings')->performedOn($listing)->causedBy($actor)->event('image_removed')->log('listings.image_removed');

            return $key;
        });

        $this->cleanup([$key]);
    }

    public function move(User $actor, int $listingId, int $mediaId, int $direction): void
    {
        abort_unless(in_array($direction, [-1, 1], true), 422);
        DB::transaction(function () use ($actor, $listingId, $mediaId, $direction): void {
            $listing = $this->editable(User::query()->findOrFail($actor->id), $listingId, true);
            $records = $this->records($listing)->values()->all();
            $ids = array_map(fn (Media $media): int => (int) $media->id, $records);
            $index = array_search($mediaId, $ids, true);
            abort_if($index === false, 404);
            $target = $index + $direction;
            if (! isset($records[$target])) {
                return;
            }
            [$records[$index], $records[$target]] = [$records[$target], $records[$index]];
            $this->renumber($records);
            activity('listings')->performedOn($listing)->causedBy($actor)->event('images_reordered')->log('listings.images_reordered');
        });
    }

    /** @param list<Media> $records */
    private function renumber(array $records): void
    {
        foreach ($records as $index => $record) {
            $record->order_column = $index + 1;
            $record->save();
        }
    }
}
