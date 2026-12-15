<?php

namespace App\Models;

use App\Models\Concerns\ClearsFrontendCache;
use Illuminate\Database\Eloquent\Model;

class LandingSetting extends Model
{
    use ClearsFrontendCache;

    protected $fillable = ['key', 'value'];
}
