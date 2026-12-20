<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    protected $fillable = [
        'catalog_item_id', 'user_id', 'work_order_id', 'type',
        'quantity', 'stock_before', 'stock_after', 'note',
    ];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'stock_before' => 'integer', 'stock_after' => 'integer'];
    }

    public function catalogItem(): BelongsTo { return $this->belongsTo(CatalogItem::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function workOrder(): BelongsTo { return $this->belongsTo(WorkOrder::class); }
}
