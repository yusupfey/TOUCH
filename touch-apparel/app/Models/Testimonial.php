<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'name',
    'role',
    'quote',
    'rating',
    'status',
    'is_active',
    'sort_order',
])]
class Testimonial extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_active' => 'bool',
            'sort_order' => 'integer',
        ];
    }
}
