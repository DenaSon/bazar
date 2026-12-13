<?php

namespace App\Models;

use App\Enums\AttributeType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

/**
 * @property AttributeType $type
 * @property array<int, array{key: string, name: array<string, string>}>|null $options
 */
class CategoryAttribute extends Model
{
    use HasTranslations;

    protected $fillable = ['category_id', 'key', 'name', 'type', 'options', 'is_required', 'is_active'];

    public array $translatable = ['name'];

    protected function casts(): array
    {
        return [
            'type' => AttributeType::class,
            'options' => 'array',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return HasMany<ListingAttributeValue, $this> */
    public function listingValues(): HasMany
    {
        return $this->hasMany(ListingAttributeValue::class);
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->category?->isAvailable() === true;
    }
}
