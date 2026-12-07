<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrderItem extends Model
{
    protected $fillable = ['work_order_id', 'catalog_item_id', 'item_type', 'qty', 'unit_price', 'cost_price_snapshot', 'subtotal'];
    protected function casts(): array { return ['qty' => 'integer', 'unit_price' => 'decimal:2', 'cost_price_snapshot' => 'decimal:2', 'subtotal' => 'decimal:2']; }
    public function workOrder(): BelongsTo { return $this->belongsTo(WorkOrder::class); }
    public function catalogItem(): BelongsTo { return $this->belongsTo(CatalogItem::class); }
}
