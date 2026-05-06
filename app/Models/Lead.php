<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = ['name', 'institution', 'whatsapp', 'email', 'source', 'metadata'];

    protected $casts = [
        'metadata' => 'array',
    ];
}
