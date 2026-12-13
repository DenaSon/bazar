<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasTranslations;

    public const MAX_DEPTH = 4;

    protected $fillable = ['parent_id', 'slug', 'name', 'depth', 'is_active'];

    public array $translatable = ['name'];

    protected function casts(): array
    {
        return [
            'depth' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Category, $this> */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** @return HasMany<Category, $this> */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /** @return HasMany<Listing, $this> */
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function isAvailable(): bool
    {
        // Fail closed on a broken hierarchy, a disabled ancestor or invalid depth.
        $node = $this;
        $depth = $this->depth;
        if ($depth > self::MAX_DEPTH) {
            return false;
        }

        while (true) {
            if (! $node->is_active || $node->depth !== $depth) {
                return false;
            }

            if ($depth === 0) {
                return $node->parent_id === null;
            }

            $parent = $node->parent()->first();
            if ($parent === null) {
                return false;
            }

            $node = $parent;
            $depth--;
        }
    }

    /** @return HasMany<CategoryAttribute, $this> */
    public function listingAttributes(): HasMany
    {
        return $this->hasMany(CategoryAttribute::class);
    }
}
