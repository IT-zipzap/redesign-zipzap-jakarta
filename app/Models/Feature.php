<?php

namespace App\Models;

use App\Models\Concerns\ClearsFrontendCache;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use ClearsFrontendCache;

    protected $fillable = ['title', 'description', 'image', 'sort_order'];
}
