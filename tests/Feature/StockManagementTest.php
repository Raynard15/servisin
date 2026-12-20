<?php

namespace Tests\Feature;

use App\Models\CatalogItem;
use App\Models\InventoryMovement;
use App\Models\Mechanic;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Models\WorkOrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'admin-stock@example.test', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
    }

    private function part(int $stock = 5): CatalogItem
    {
        return CatalogItem::create(['code' => 'PART-'.uniqid(), 'type' => 'part', 'name' => 'Oli mesin', 'unit' => 'botol', 'cost_price' => 40000, 'selling_price' => 60000, 'stock' => $stock, 'min_stock' => 2, 'is_active' => true]);
    }

    public function test_admin_can_record_stock_in_out_and_cannot_remove_more_than_available(): void
    {
        $admin = $this->admin();
        $part = $this->part(5);

        $this->actingAs($admin)->post(route('admin.catalog-items.stock-movements.store', $part), ['type' => 'in', 'quantity' => 4, 'note' => 'Pembelian stok'])->assertRedirect();
        $this->assertDatabaseHas('catalog_items', ['id' => $part->id, 'stock' => 9]);
        $this->actingAs($admin)->post(route('admin.catalog-items.stock-movements.store', $part), ['type' => 'out', 'quantity' => 2, 'note' => 'Barang rusak'])->assertRedirect();
        $this->assertDatabaseHas('catalog_items', ['id' => $part->id, 'stock' => 7]);

        $this->actingAs($admin)->post(route('admin.catalog-items.stock-movements.store', $part), ['type' => 'out', 'quantity' => 8, 'note' => 'Terlalu banyak'])->assertSessionHasErrors('stock');
        $this->assertDatabaseHas('catalog_items', ['id' => $part->id, 'stock' => 7]);
        $this->assertDatabaseCount('inventory_movements', 2);
    }

    public function test_work_order_parts_are_deducted_on_completion_and_returned_on_admin_reopen(): void
    {
        $admin = $this->admin();
        $part = $this->part(5);
        $mechanic = Mechanic::create(['name' => 'Mekanik tes', 'commission_rate' => 20, 'is_active' => true]);
        $vehicle = Vehicle::create(['plate_number' => 'B 1414 MMM', 'brand_model' => 'Honda', 'vehicle_type' => 'motor', 'owner_name' => 'Pelanggan']);
        $order = WorkOrder::create(['wo_number' => 'WO-STOCK-'.uniqid(), 'vehicle_id' => $vehicle->id, 'mechanic_id' => $mechanic->id, 'status' => 'dikerjakan', 'payment_status' => 'unpaid', 'mechanic_commission' => 0]);
        WorkOrderItem::create(['work_order_id' => $order->id, 'catalog_item_id' => $part->id, 'item_type' => 'part', 'qty' => 3, 'unit_price' => 60000, 'cost_price_snapshot' => 40000, 'subtotal' => 180000]);

        $this->actingAs($admin)->patch(route('work-orders.status', $order), ['status' => 'selesai', 'correction_reason' => 'Admin menyelesaikan WO'])->assertRedirect();
        $this->assertDatabaseHas('catalog_items', ['id' => $part->id, 'stock' => 2]);
        $this->assertDatabaseHas('work_orders', ['id' => $order->id, 'status' => 'selesai', 'payment_status' => 'unpaid', 'mechanic_commission' => 0]);
        $this->assertDatabaseHas('inventory_movements', ['work_order_id' => $order->id, 'type' => 'work_order_out', 'quantity' => 3]);

        $this->actingAs($admin)->patch(route('work-orders.status', $order), ['status' => 'dikerjakan', 'correction_reason' => 'WO dibuka kembali'])->assertRedirect();
        $this->assertDatabaseHas('catalog_items', ['id' => $part->id, 'stock' => 5]);
        $this->assertDatabaseHas('inventory_movements', ['work_order_id' => $order->id, 'type' => 'work_order_return', 'quantity' => 3]);
    }

    public function test_completing_work_order_with_insufficient_stock_is_rejected_without_partial_changes(): void
    {
        $admin = $this->admin();
        $part = $this->part(1);
        $mechanic = Mechanic::create(['name' => 'Mekanik stok kurang', 'commission_rate' => 20, 'is_active' => true]);
        $vehicle = Vehicle::create(['plate_number' => 'B 1515 NNN', 'brand_model' => 'Yamaha', 'vehicle_type' => 'motor', 'owner_name' => 'Pelanggan']);
        $order = WorkOrder::create(['wo_number' => 'WO-LOW-'.uniqid(), 'vehicle_id' => $vehicle->id, 'mechanic_id' => $mechanic->id, 'status' => 'dikerjakan', 'payment_status' => 'unpaid']);
        WorkOrderItem::create(['work_order_id' => $order->id, 'catalog_item_id' => $part->id, 'item_type' => 'part', 'qty' => 2, 'unit_price' => 60000, 'cost_price_snapshot' => 40000, 'subtotal' => 120000]);

        $this->actingAs($admin)->patch(route('work-orders.status', $order), ['status' => 'selesai', 'correction_reason' => 'Admin menyelesaikan WO'])->assertSessionHasErrors('status');
        $this->assertDatabaseHas('work_orders', ['id' => $order->id, 'status' => 'dikerjakan']);
        $this->assertDatabaseHas('catalog_items', ['id' => $part->id, 'stock' => 1]);
        $this->assertDatabaseCount('inventory_movements', 0);
    }

    public function test_wo_waiting_part_is_promoted_when_inventory_arrives_and_waits_again_if_stock_runs_out(): void
    {
        $admin = $this->admin();
        $part = $this->part(0);
        $mechanic = Mechanic::create(['name' => 'Mekanik menunggu', 'commission_rate' => 20, 'is_active' => true]);
        $vehicle = Vehicle::create(['plate_number' => 'B 1616 OOO', 'brand_model' => 'Suzuki', 'vehicle_type' => 'motor', 'owner_name' => 'Pelanggan']);
        $order = WorkOrder::create(['wo_number' => 'WO-WAIT-'.uniqid(), 'vehicle_id' => $vehicle->id, 'mechanic_id' => $mechanic->id, 'status' => 'menunggu_part', 'payment_status' => 'unpaid']);
        WorkOrderItem::create(['work_order_id' => $order->id, 'catalog_item_id' => $part->id, 'item_type' => 'part', 'qty' => 1, 'unit_price' => 60000, 'cost_price_snapshot' => 40000, 'subtotal' => 60000]);

        $this->actingAs($admin)->post(route('admin.catalog-items.stock-movements.store', $part), ['type' => 'in', 'quantity' => 1, 'note' => 'Part datang'])->assertRedirect();
        $this->assertDatabaseHas('work_orders', ['id' => $order->id, 'status' => 'dikerjakan']);
        $this->assertDatabaseHas('work_order_status_histories', ['work_order_id' => $order->id, 'from_status' => 'menunggu_part', 'to_status' => 'dikerjakan']);

        $this->actingAs($admin)->post(route('admin.catalog-items.stock-movements.store', $part), ['type' => 'out', 'quantity' => 1, 'note' => 'Penyesuaian stok keluar'])->assertRedirect();
        $this->assertDatabaseHas('work_orders', ['id' => $order->id, 'status' => 'menunggu_part']);
        $this->assertDatabaseHas('work_order_status_histories', ['work_order_id' => $order->id, 'from_status' => 'dikerjakan', 'to_status' => 'menunggu_part']);
    }

    public function test_new_work_order_with_out_of_stock_part_starts_waiting_for_part(): void
    {
        $admin = $this->admin();
        $part = $this->part(0);
        $vehicle = Vehicle::create(['plate_number' => 'B 1717 PPP', 'brand_model' => 'Kawasaki', 'vehicle_type' => 'motor', 'owner_name' => 'Pelanggan']);

        $this->actingAs($admin)->post(route('work-orders.store'), [
            'vehicle_mode' => 'existing',
            'vehicle_id' => $vehicle->id,
            'items' => [['catalog_item_id' => $part->id, 'qty' => 1]],
        ])->assertRedirect();

        $this->assertDatabaseHas('work_orders', ['vehicle_id' => $vehicle->id, 'status' => 'menunggu_part']);
    }

    public function test_existing_work_order_is_synchronized_when_dashboard_is_opened(): void
    {
        $admin = $this->admin();
        $part = $this->part(0);
        $mechanic = Mechanic::create(['name' => 'Mekanik data lama', 'commission_rate' => 20, 'is_active' => true]);
        $vehicle = Vehicle::create(['plate_number' => 'B 1818 QQQ', 'brand_model' => 'Honda', 'vehicle_type' => 'motor', 'owner_name' => 'Pelanggan']);
        $order = WorkOrder::create(['wo_number' => 'WO-OLD-'.uniqid(), 'vehicle_id' => $vehicle->id, 'mechanic_id' => $mechanic->id, 'status' => 'antre', 'payment_status' => 'unpaid']);
        WorkOrderItem::create(['work_order_id' => $order->id, 'catalog_item_id' => $part->id, 'item_type' => 'part', 'qty' => 1, 'unit_price' => 60000, 'cost_price_snapshot' => 40000, 'subtotal' => 60000]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->assertDatabaseHas('work_orders', ['id' => $order->id, 'status' => 'menunggu_part']);
    }
}
