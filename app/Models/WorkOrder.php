<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    protected $fillable = ['wo_number', 'vehicle_id', 'mechanic_id', 'cashier_id', 'complaint', 'odometer', 'status', 'payment_status', 'payment_method', 'total_service', 'total_part', 'grand_total', 'mechanic_commission', 'commission_rate_snapshot', 'completed_at'];
    protected function casts(): array { return ['odometer' => 'integer', 'total_service' => 'decimal:2', 'total_part' => 'decimal:2', 'grand_total' => 'decimal:2', 'mechanic_commission' => 'decimal:2', 'commission_rate_snapshot' => 'decimal:2', 'completed_at' => 'datetime']; }
    public function vehicle(): BelongsTo { return $this->belongsTo(Vehicle::class); }
    public function mechanic(): BelongsTo { return $this->belongsTo(Mechanic::class); }
    public function cashier(): BelongsTo { return $this->belongsTo(User::class, 'cashier_id'); }
    public function items(): HasMany { return $this->hasMany(WorkOrderItem::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function statusHistories(): HasMany { return $this->hasMany(WorkOrderStatusHistory::class); }
}
