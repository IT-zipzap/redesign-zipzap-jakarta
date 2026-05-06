<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'image', 'show_on_landing', 'landing_gallery'];

    protected $casts = [
        'show_on_landing' => 'boolean',
        'landing_gallery' => 'array',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
