<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    protected $fillable = [
        'code',
        'original_url',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];
}
