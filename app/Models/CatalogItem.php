<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CatalogItem extends Model
{
    protected $fillable = ['code', 'type', 'name', 'unit', 'cost_price', 'selling_price', 'stock', 'min_stock', 'is_active'];
    protected function casts(): array { return ['cost_price' => 'decimal:2', 'selling_price' => 'decimal:2', 'stock' => 'integer', 'min_stock' => 'integer', 'is_active' => 'boolean']; }
    public function workOrderItems(): HasMany { return $this->hasMany(WorkOrderItem::class); }
    public function inventoryMovements(): HasMany { return $this->hasMany(InventoryMovement::class); }
}
