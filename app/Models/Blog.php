<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = ['title', 'slug', 'tag', 'excerpt', 'content', 'image', 'published_at', 'sort_order'];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
