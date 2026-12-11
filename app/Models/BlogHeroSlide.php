<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogHeroSlide extends Model
{
    protected $fillable = [
        'image',
        'alt',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
