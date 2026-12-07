<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = ['plate_number', 'brand_model', 'vehicle_type', 'owner_name', 'owner_phone'];
    public function workOrders(): HasMany { return $this->hasMany(WorkOrder::class); }
}
