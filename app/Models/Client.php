<?php

namespace App\Models;

use App\Models\Concerns\ClearsFrontendCache;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use ClearsFrontendCache;

    protected $fillable = ['name', 'logo', 'is_active', 'sort_order'];
}
