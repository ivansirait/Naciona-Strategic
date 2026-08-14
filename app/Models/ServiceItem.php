<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceItem extends Model
{
    protected $fillable = ['service_id', 'name', 'sort_order'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
