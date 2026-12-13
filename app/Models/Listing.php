<?php

namespace App\Models;

use App\Actions\Listings\ListingImages;
use App\Enums\ListingPriceType;
use App\Enums\ListingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property ListingStatus $status
 * @property ListingPriceType $price_type
 * @property int|null $price_minor
 * @property Carbon|null $reviewed_at
 * @property Carbon|null $published_at
 * @property Carbon|null $expires_at
 */
class Listing extends Model implements HasMedia
{
    use InteractsWithMedia;

    // All writes go through explicitly authorized, validated actions.
    protected $guarded = ['*'];

    protected $attributes = [
        'status' => ListingStatus::PendingReview->value,
        'price_type' => ListingPriceType::Fixed->value,
        'show_phone' => false,
        'show_contact_url' => false,
        'view_count' => 0,
    ];

    protected $hidden = [
        'media',
        'submission_key',
        'contact_phone',
        'contact_url',
        'show_phone',
        'show_contact_url',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'reviewer',
        'owner',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(ListingImages::COLLECTION)
            ->useDisk(ListingImages::DISK)
            ->storeConversionsOnDisk(ListingImages::DISK)
            ->acceptsMimeTypes(array_keys(ListingImages::MIME_EXTENSIONS));
    }

    protected function casts(): array
    {
        return [
            'status' => ListingStatus::class,
            'price_type' => ListingPriceType::class,
            'price_minor' => 'integer',
            'show_phone' => 'boolean',
            'show_contact_url' => 'boolean',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
            'view_count' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsTo<Location, $this> */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /** @return BelongsTo<User, $this> */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /** @return HasMany<ListingAttributeValue, $this> */
    public function attributeValues(): HasMany
    {
        return $this->hasMany(ListingAttributeValue::class);
    }

    /** @param Builder<Listing> $query */
    public function scopeOwnedBy(Builder $query, User $user): void
    {
        $query->where('user_id', $user->getKey());
    }

    // Base visibility check only. Paid eligibility and public queries belong to
    // the approved publication/browse phases; this does not authorize publication.
    public function isPublishedAndAvailable(): bool
    {
        return $this->status === ListingStatus::Published
            && $this->reviewed_at !== null
            && $this->published_at !== null
            && $this->published_at->lte(now())
            && $this->expires_at !== null
            && $this->expires_at->gt(now())
            && $this->category()->first()?->isAvailable() === true
            && $this->location()->first()?->isAvailable() === true;
    }
}
