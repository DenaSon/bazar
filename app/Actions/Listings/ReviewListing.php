<?php

namespace App\Actions\Listings;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ReviewListing
{
    public function fingerprint(Listing $listing): string
    {
        // Include the actual image order: image mutations share the listing lock.
        $images = app(ListingImages::class)->records($listing)->map(fn ($image) => [
            $image->id,
            $image->order_column,
        ])->all();

        return hash('sha256', serialize([$listing->getRawOriginal(), $images]));
    }

    public function canPublish(Listing $listing): bool
    {
        $days = (int) config('listings.publication_days', 0);

        return $days >= 1 && $days <= 365
            && in_array((string) $listing->category_id, config('listings.free_publication_categories', []), true);
    }

    public function execute(User $actor, int $listingId, bool $approve, string $reason, string $fingerprint): void
    {
        DB::transaction(function () use ($actor, $listingId, $approve, $reason, $fingerprint): void {
            $reviewer = User::query()->findOrFail($actor->id);
            $listing = Listing::query()->lockForUpdate()->findOrFail($listingId);
            Gate::forUser($reviewer)->authorize('viewAny', Listing::class);
            Gate::forUser($reviewer)->authorize('moderate', $listing);

            if ($listing->status !== ListingStatus::PendingReview) {
                throw ValidationException::withMessages(['review' => __('listing.not_pending')]);
            }

            if (! hash_equals($this->fingerprint($listing), $fingerprint)) {
                throw ValidationException::withMessages(['review' => __('listing.review_changed')]);
            }

            $data = Validator::make(['reason' => trim($reason)], [
                'reason' => ['nullable', 'string', 'max:1000'],
            ])->validate();

            if ($approve) {
                if (! $this->canPublish($listing)) {
                    throw ValidationException::withMessages(['review' => __('listing.publication_disabled')]);
                }

                if ($listing->category()->first()?->isAvailable() !== true
                    || $listing->location()->first()?->isAvailable() !== true) {
                    throw ValidationException::withMessages(['review' => __('listing.invalid_publication')]);
                }
            }

            $now = now();
            $listing->forceFill([
                'status' => $approve ? ListingStatus::Published : ListingStatus::Rejected,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => $now,
                'rejection_reason' => ! $approve && filled($data['reason'] ?? null) ? $data['reason'] : null,
                'published_at' => $approve ? $now : null,
                'expires_at' => $approve ? $now->copy()->addDays((int) config('listings.publication_days')) : null,
            ])->save();

            $event = $approve ? 'approved' : 'rejected';
            activity('listings')->performedOn($listing)->causedBy($reviewer)->event($event)->log('listings.'.$event);
        });
    }
}
