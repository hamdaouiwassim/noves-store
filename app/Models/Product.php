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
        'category_id',
        'subcategory_id',
        'price',
        'unit_ar',
        'badge_text',
        'badge_variant',
        'image',
        'short_desc_ar',
        'description_ar',
        'specs_json',
        'details_json',
        'is_featured',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'specs_json' => 'array',
            'details_json' => 'array',
            'is_featured' => 'boolean',
        ];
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
}
