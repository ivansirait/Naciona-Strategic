<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'icon', 'sort_order'];

    public function items()
    {
        return $this->hasMany(ServiceItem::class)->orderBy('sort_order');
    }
}
