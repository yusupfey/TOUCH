<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'description',
    'price',
    'image_path',
    'stock',
    'badge',
    'rating',
    'reviews_count',
    'is_active',
    'is_featured',
    'best_seller_rank',
    'sort_order',
    'sizes',
    'customization',
])]
class Product extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'rating' => 'float',
            'reviews_count' => 'integer',
            'is_active' => 'bool',
            'is_featured' => 'bool',
            'best_seller_rank' => 'integer',
            'sort_order' => 'integer',
            'sizes' => 'array',
            'customization' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
