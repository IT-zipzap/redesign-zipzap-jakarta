<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $title
 * @property string $slug
 * @property string $location
 * @property string|null $image
 * @property string $status
 * @property bool $is_active
 * @property string|null $description
 */
class Career extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'location',
        'salary',
        'employment_type',
        'experience',
        'education',
        'skills',
        'company_name',
        'image',
        'status',
        'is_active',
        'description',
        'apply_link'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'skills' => 'array'
    ];
}
