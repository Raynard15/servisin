<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mechanic extends Model
{
    protected $fillable = ['user_id', 'name', 'phone', 'commission_rate', 'is_active'];
    protected function casts(): array { return ['commission_rate' => 'decimal:2', 'is_active' => 'boolean']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function workOrders(): HasMany { return $this->hasMany(WorkOrder::class); }
}
