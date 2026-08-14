<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'description', 'image', 'is_featured', 'sort_order'];

    protected $casts = [
        'is_featured' => 'boolean',
    ];
}
