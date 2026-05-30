<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPageContent extends Model
{
    protected $fillable = [
        'landing_type',
        'section',
        'content',
    ];

    protected $casts = [
        'content' => 'array',
    ];
}
