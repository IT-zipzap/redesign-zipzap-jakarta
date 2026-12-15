<?php

namespace App\Models;

use App\Models\Concerns\ClearsFrontendCache;
use Illuminate\Database\Eloquent\Model;

class HomeGallery extends Model
{
    use ClearsFrontendCache;

    protected $fillable = ['title', 'image', 'sort_order'];
}
