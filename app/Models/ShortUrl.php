<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Str;
use Throwable;

class ShortUrl extends Model
{
    protected $fillable = [
        'code',
        'original_url',
    ];
}
