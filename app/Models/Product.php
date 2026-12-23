<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'slug',
        'name_ar',
        'name_fr',
        'category_id',
        'subcategory_id',
        'price',
        'promo_price',
        'unit_ar',
        'unit_fr',
        'badge_text',
        'badge_variant',
        'image',
        'gallery_json',
        'document_path',
        'short_desc_ar',
        'short_desc_fr',
        'description_ar',
        'description_fr',
        'specs_json',
        'details_json',
        'is_featured',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'gallery_json' => 'array',
            'specs_json' => 'array',
            'details_json' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    public function allImages(): array
    {
        return array_values(array_unique(array_filter(array_merge(
            [$this->image],
            $this->gallery_json ?? []
        ))));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }

    public function getLocalizedNameAttribute(): string
    {
        return app()->getLocale() === 'fr' && $this->name_fr ? $this->name_fr : $this->name_ar;
    }

    public function getLocalizedUnitAttribute(): string
    {
        return app()->getLocale() === 'fr' && $this->unit_fr ? $this->unit_fr : $this->unit_ar;
    }

    public function getLocalizedShortDescAttribute(): string
    {
        return app()->getLocale() === 'fr' && $this->short_desc_fr ? $this->short_desc_fr : $this->short_desc_ar;
    }

    public function getLocalizedDescriptionAttribute(): ?string
    {
        return app()->getLocale() === 'fr' && $this->description_fr ? $this->description_fr : $this->description_ar;
    }

    public function isOnPromo(): bool
    {
        return $this->promo_price !== null && $this->promo_price > 0 && $this->promo_price < $this->price;
    }

    public function effectivePrice(): int
    {
        return $this->isOnPromo() ? (int) $this->promo_price : (int) $this->price;
    }

    public function discountPercent(): int
    {
        if (!$this->isOnPromo()) {
            return 0;
        }

        return (int) round((($this->price - $this->promo_price) / $this->price) * 100);
    }
}
