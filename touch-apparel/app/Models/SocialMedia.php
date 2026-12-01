<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'platform',
    'url',
    'image_path',
    'caption',
    'is_video',
    'is_active',
    'sort_order',
])]
class SocialMedia extends Model
{
    use HasFactory;

    protected $table = 'social_media';

    protected function casts(): array
    {
        return [
            'is_video' => 'bool',
            'is_active' => 'bool',
            'sort_order' => 'integer',
        ];
    }
}
