<?php

namespace App\Models;

use App\Models\Concerns\ClearsFrontendCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeaturedProduct extends Model
{
    use HasFactory;
    use ClearsFrontendCache;

    protected $fillable = ['name', 'images', 'order'];
    
    protected $casts = [
        'images' => 'array'
    ];
}
