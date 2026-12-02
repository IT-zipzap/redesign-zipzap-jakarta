<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public const URL_SLUGS = [
        'kaos' => 'produksi-kaos-custom',
        'polo-shirt' => 'produksi-kaos-polo',
    ];

    protected $fillable = ['name', 'slug', 'description', 'image', 'show_on_landing', 'landing_gallery'];

    public function getPublicSlugAttribute(): string
    {
        return self::URL_SLUGS[$this->slug] ?? $this->slug;
    }

    protected $casts = [
        'show_on_landing' => 'boolean',
        'landing_gallery' => 'array',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
