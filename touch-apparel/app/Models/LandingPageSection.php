<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'key',
    'eyebrow',
    'title',
    'highlight',
    'description',
    'image_path',
    'image_alt',
    'cta_label',
    'cta_url',
    'data',
    'is_active',
    'sort_order',
])]
class LandingPageSection extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'is_active' => 'bool',
            'sort_order' => 'integer',
        ];
    }
}
