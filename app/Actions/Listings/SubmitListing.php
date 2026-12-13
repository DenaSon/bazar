<?php

namespace App\Actions\Listings;

use App\Enums\AttributeType;
use App\Enums\ListingPriceType;
use App\Enums\ListingStatus;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Listing;
use App\Models\ListingAttributeValue;
use App\Models\Location;
use App\Models\User;
use Brick\Money\Money;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class SubmitListing
{
    /** @param array<string, mixed> $input
     * @return array{category: Category, province: Location, city: Location, location: Location}
     */
    public function selection(array $input, bool $lock = false): array
    {
        $data = Validator::make(['form' => $input], [
            'form.category_id' => ['required', 'integer', 'min:1'],
            'form.province_id' => ['required', 'integer', 'min:1'],
            'form.city_id' => ['required', 'integer', 'min:1'],
            'form.area_id' => ['nullable', 'integer', 'min:1'],
        ])->validate()['form'];

        $category = Category::query()->whereKey($data['category_id'])->when($lock, fn ($query) => $query->lockForUpdate())->first();
        if ($category === null || ! $this->categoryAvailable($category, $lock)) {
            throw ValidationException::withMessages(['form.category_id' => __('listing.invalid_category')]);
        }

        $province = $this->location((int) $data['province_id'], $lock);
        if ($province === null || ! $province->is_active || $province->depth !== 0 || $province->parent_id !== null) {
            throw ValidationException::withMessages(['form.province_id' => __('listing.invalid_location')]);
        }

        $city = $this->location((int) $data['city_id'], $lock);
        if ($city === null || ! $city->is_active || $city->depth !== 1 || $city->parent_id !== $province->id) {
            throw ValidationException::withMessages(['form.city_id' => __('listing.invalid_location')]);
        }

        $location = $city;
        if (filled($data['area_id'] ?? null)) {
            $area = $this->location((int) $data['area_id'], $lock);
            if ($area === null || ! $area->is_active || $area->depth !== 2 || $area->parent_id !== $city->id) {
                throw ValidationException::withMessages(['form.area_id' => __('listing.invalid_location')]);
            }
            $location = $area;
        }

        return compact('category', 'province', 'city', 'location');
    }

    /** @return Collection<int, CategoryAttribute> */
    public function attributes(Category $category, bool $lock = false): Collection
    {
        return $category->listingAttributes()
            ->where('is_active', true)
            ->orderBy('id')
            ->when($lock, fn ($query) => $query->lockForUpdate())
            ->get();
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function details(array $input, Category $category, bool $lock = false): array
    {
        foreach (['title', 'description'] as $field) {
            if (is_string($input[$field] ?? null)) {
                $input[$field] = trim($input[$field]);
            }
        }

        $definitions = $this->attributes($category, $lock);
        $rules = [
            'form.title' => ['required', 'string', 'min:3', 'max:160'],
            'form.description' => ['required', 'string', 'min:10', 'max:5000'],
            'form.price_type' => ['required', Rule::enum(ListingPriceType::class)],
            'form.price' => ['nullable', 'required_if:form.price_type,fixed', 'required_with:form.currency', 'string', 'regex:/\A[0-9]{1,12}(?:\.[0-9]{1,2})?\z/'],
            'form.currency' => ['nullable', 'required_with:form.price', 'string', Rule::in(config('listings.currencies', []))],
            'form.contact_phone' => ['nullable', 'required_if:form.show_phone,true', 'string', 'regex:/\A\+[1-9][0-9]{6,14}\z/'],
            'form.contact_url' => ['nullable', 'required_if:form.show_contact_url,true', 'string', 'max:2048', 'regex:~\Ahttps://(?:t\.me/[A-Za-z][A-Za-z0-9_]{4,31}|wa\.me/[1-9][0-9]{6,14})\z~'],
            'form.show_phone' => ['required', 'boolean'],
            'form.show_contact_url' => ['required', 'boolean'],
            'form.attribute_values' => ['present', 'array', 'max:100'],
        ];

        foreach ($definitions as $definition) {
            $valueRules = match ($definition->type) {
                AttributeType::Text => ['string', 'max:500'],
                AttributeType::Number => ['string', 'regex:/\A-?[0-9]{1,15}(?:\.[0-9]{1,6})?\z/'],
                AttributeType::Select => ['string', Rule::in(array_column($definition->options ?? [], 'key'))],
            };
            $rules['form.attribute_values.'.$definition->id] = [
                $definition->is_required ? 'required' : 'nullable',
                ...$valueRules,
            ];
        }

        $data = Validator::make(['form' => $input], $rules, [], [
            'form.title' => __('listing.title'),
            'form.description' => __('listing.description'),
            'form.price' => __('listing.price'),
            'form.currency' => __('listing.currency'),
            'form.contact_phone' => __('listing.phone'),
            'form.contact_url' => __('listing.contact_url'),
        ])->validate()['form'];

        $rawValues = $input['attribute_values'] ?? [];
        $allowedIds = $definitions->modelKeys();
        foreach (array_keys($rawValues) as $id) {
            if (! in_array((string) $id, array_map('strval', $allowedIds), true)) {
                throw ValidationException::withMessages(['form.attribute_values' => __('listing.invalid_attributes')]);
            }
        }

        $showPhone = (bool) $data['show_phone'];
        $showUrl = (bool) $data['show_contact_url'];
        if ((! $showPhone && ! $showUrl)
            || ($showPhone && blank($data['contact_phone'] ?? null))
            || ($showUrl && blank($data['contact_url'] ?? null))) {
            throw ValidationException::withMessages(['form.contact_phone' => __('listing.contact_required')]);
        }

        $values = [];
        foreach ($definitions as $definition) {
            $value = $data['attribute_values'][$definition->id] ?? null;
            if (filled($value)) {
                $values[$definition->id] = trim((string) $value);
            }
        }

        $price = filled($data['price'] ?? null) ? (string) $data['price'] : null;
        $currency = $price === null ? null : (string) $data['currency'];

        return [
            'title' => trim($data['title']),
            'description' => trim($data['description']),
            'price_type' => ListingPriceType::from($data['price_type']),
            'price_minor' => $price === null ? null : Money::of($price, (string) $currency)->getMinorAmount()->toInt(),
            'currency' => $currency,
            'contact_phone' => filled($data['contact_phone'] ?? null) ? $data['contact_phone'] : null,
            'contact_url' => filled($data['contact_url'] ?? null) ? $data['contact_url'] : null,
            'show_phone' => $showPhone,
            'show_contact_url' => $showUrl,
            'attribute_values' => $values,
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @param  array<mixed>  $images
     */
    public function execute(User $actor, array $input, string $submissionKey, array $images = []): Listing
    {
        Gate::forUser($actor)->authorize('create', Listing::class);
        Validator::make(['submission_key' => $submissionKey], ['submission_key' => ['required', 'uuid']])->validate();

        $written = [];
        $media = app(ListingImages::class);
        try {
            return DB::transaction(function () use ($actor, $input, $submissionKey, $images, $media, &$written): Listing {
                // Serialize repeated submissions from the same account, and recheck
                // authorization against a freshly loaded user inside the transaction.
                $owner = User::query()->lockForUpdate()->findOrFail($actor->id);
                Gate::forUser($owner)->authorize('create', Listing::class);

                $existing = Listing::query()->ownedBy($owner)->where('submission_key', $submissionKey)->lockForUpdate()->first();
                if ($existing !== null) {
                    return $existing;
                }

                $selection = $this->selection($input, true);
                $details = $this->details($input, $selection['category'], true);
                $values = $details['attribute_values'];
                unset($details['attribute_values']);

                $listing = new Listing;
                $listing->forceFill([
                    ...$details,
                    'user_id' => $owner->id,
                    'category_id' => $selection['category']->id,
                    'location_id' => $selection['location']->id,
                    'submission_key' => $submissionKey,
                    'status' => ListingStatus::PendingReview,
                ])->save();

                foreach ($values as $attributeId => $value) {
                    $record = new ListingAttributeValue;
                    $record->forceFill([
                        'listing_id' => $listing->id,
                        'category_attribute_id' => $attributeId,
                        'value' => $value,
                    ])->save();
                }

                $media->attach($listing, $images, $written);

                activity('listings')->performedOn($listing)->causedBy($owner)
                    ->event('submitted')->log('listings.submitted');

                return $listing;
            });
        } catch (Throwable $exception) {
            $media->cleanup($written);
            throw $exception;
        }
    }

    private function location(int $id, bool $lock): ?Location
    {
        return Location::query()->whereKey($id)->when($lock, fn ($query) => $query->lockForUpdate())->first();
    }

    private function categoryAvailable(Category $category, bool $lock): bool
    {
        $depth = $category->depth;
        if (! in_array($depth, range(0, Category::MAX_DEPTH), true)) {
            return false;
        }

        while (true) {
            if (! $category->is_active || $category->depth !== $depth) {
                return false;
            }
            if ($depth === 0) {
                return $category->parent_id === null;
            }
            $parent = Category::query()->whereKey($category->parent_id)
                ->when($lock, fn ($query) => $query->lockForUpdate())->first();
            if ($parent === null) {
                return false;
            }
            $category = $parent;
            $depth--;
        }
    }
}
