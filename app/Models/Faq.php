<?php

namespace App\Models;

use App\Models\Concerns\ClearsFrontendCache;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use ClearsFrontendCache;

    protected $fillable = ['question', 'answer', 'sort_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
