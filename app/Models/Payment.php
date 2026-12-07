<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['work_order_id', 'order_id', 'payment_method', 'amount', 'paid_amount', 'change_amount', 'status', 'snap_token', 'payload', 'paid_at'];
    protected function casts(): array { return ['amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'change_amount' => 'decimal:2', 'payload' => 'array', 'paid_at' => 'datetime']; }
    public function workOrder(): BelongsTo { return $this->belongsTo(WorkOrder::class); }
}
