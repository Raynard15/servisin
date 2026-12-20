<?php

namespace App\Services;

use App\Models\CatalogItem;
use App\Models\WorkOrder;
use App\Models\WorkOrderItem;
use App\Models\WorkOrderStatusHistory;
use Illuminate\Support\Facades\DB;

class InventoryWorkOrderSynchronizer
{
    public function sync(?int $userId, string $reason): int
    {
        return DB::transaction(function () use ($userId, $reason): int {
            $orders = WorkOrder::whereIn('status', ['antre', 'dikerjakan', 'menunggu_part'])
                ->orderByRaw("CASE status WHEN 'dikerjakan' THEN 0 WHEN 'antre' THEN 1 ELSE 2 END")
                ->orderBy('created_at')->orderBy('id')->lockForUpdate()->get();
            if ($orders->isEmpty()) return 0;

            $lines = WorkOrderItem::whereIn('work_order_id', $orders->modelKeys())
                ->where('item_type', 'part')->get()->groupBy('work_order_id');
            $catalogIds = $lines->flatten()->pluck('catalog_item_id')->unique()->values();
            if ($catalogIds->isEmpty()) return 0;

            $available = CatalogItem::whereIn('id', $catalogIds)->orderBy('id')->lockForUpdate()
                ->pluck('stock', 'id')->map(fn ($stock): int => (int) $stock)->all();
            $changed = 0;

            foreach ($orders as $order) {
                $required = $lines->get($order->id, collect())->groupBy('catalog_item_id')
                    ->map(fn ($items): int => (int) $items->sum('qty'));
                $ready = true;
                foreach ($required as $itemId => $quantity) {
                    if (($available[$itemId] ?? 0) < $quantity) {
                        $ready = false;
                        break;
                    }
                }

                if ($ready) {
                    foreach ($required as $itemId => $quantity) $available[$itemId] -= $quantity;
                    $targetStatus = $order->status === 'menunggu_part' ? 'dikerjakan' : $order->status;
                } else {
                    $targetStatus = 'menunggu_part';
                }

                if ($targetStatus === $order->status) continue;
                $previousStatus = $order->status;
                $order->update(['status' => $targetStatus]);
                WorkOrderStatusHistory::create([
                    'work_order_id' => $order->id,
                    'user_id' => $userId,
                    'from_status' => $previousStatus,
                    'to_status' => $targetStatus,
                    'reason' => $reason,
                ]);
                $changed++;
            }

            return $changed;
        });
    }
}
