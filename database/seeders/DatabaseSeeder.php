<?php

namespace Database\Seeders;

use App\Models\CatalogItem;
use App\Models\InventoryMovement;
use App\Models\Mechanic;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Models\WorkOrderItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@servisin.test'], ['name' => 'Admin Servisin', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
        $cashier = User::updateOrCreate(['email' => 'kasir@servisin.test'], ['name' => 'Kasir Demo', 'password' => 'password', 'role' => 'kasir', 'is_active' => true]);

        $mechanicA = Mechanic::updateOrCreate(['name' => 'Budi Santoso'], ['phone' => '081234567801', 'commission_rate' => 20, 'is_active' => true]);
        $mechanicB = Mechanic::updateOrCreate(['name' => 'Andi Pratama'], ['phone' => '081234567802', 'commission_rate' => 20, 'is_active' => true]);
        if (app()->environment('local')) {
            $mechanicUser = User::updateOrCreate(['email' => 'mekanik@servisin.test'], ['name' => 'Budi Santoso', 'password' => 'password', 'role' => 'mekanik', 'is_active' => true]);
            $mechanicA->update(['user_id' => $mechanicUser->id]);
        }

        $service = CatalogItem::updateOrCreate(['code' => 'SRV-OLI'], ['type' => 'service', 'name' => 'Ganti Oli', 'unit' => 'jasa', 'cost_price' => 0, 'selling_price' => 25000, 'stock' => 0, 'min_stock' => 0, 'is_active' => true]);
        $part = CatalogItem::firstOrCreate(['code' => 'PRT-OLI10W40'], ['type' => 'part', 'name' => 'Oli Mesin 10W-40', 'unit' => 'botol', 'cost_price' => 45000, 'selling_price' => 60000, 'stock' => 20, 'min_stock' => 5, 'is_active' => true]);
        if ($part->wasRecentlyCreated && $part->stock > 0) {
            InventoryMovement::create(['catalog_item_id' => $part->id, 'user_id' => $admin->id, 'type' => 'in', 'quantity' => $part->stock, 'stock_before' => 0, 'stock_after' => $part->stock, 'note' => 'Stok awal seeder lokal.']);
        }

        $vehicle = Vehicle::updateOrCreate(['plate_number' => 'B 1234 SVC'], ['brand_model' => 'Honda Vario 160', 'vehicle_type' => 'motor', 'owner_name' => 'Pelanggan Demo', 'owner_phone' => '081234567899']);
        $order = WorkOrder::updateOrCreate(['wo_number' => 'WO-DEMO-0001'], ['vehicle_id' => $vehicle->id, 'mechanic_id' => $mechanicA->id, 'cashier_id' => $cashier->id, 'complaint' => 'Servis berkala dan ganti oli', 'odometer' => 12500, 'status' => 'antre', 'payment_status' => 'unpaid', 'total_service' => 25000, 'total_part' => 60000, 'grand_total' => 85000, 'mechanic_commission' => 0, 'commission_rate_snapshot' => null]);
        WorkOrderItem::updateOrCreate(['work_order_id' => $order->id, 'catalog_item_id' => $service->id], ['item_type' => 'service', 'qty' => 1, 'unit_price' => 25000, 'cost_price_snapshot' => 0, 'subtotal' => 25000]);
        WorkOrderItem::updateOrCreate(['work_order_id' => $order->id, 'catalog_item_id' => $part->id], ['item_type' => 'part', 'qty' => 1, 'unit_price' => 60000, 'cost_price_snapshot' => 45000, 'subtotal' => 60000]);
    }
}
