<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use App\Models\Mechanic;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    // Daftar Work Order
    public function index(): View
    {
        return view('work-orders.index', [
            'orders' => WorkOrder::with('vehicle', 'mechanic')->latest('id')->paginate(15),
        ]);
    }

    // Form Work Order baru
    public function create(): View
    {
        return view('work-orders.create', [
            'vehicles' => Vehicle::orderBy('plate_number')->get(),
            'mechanics' => Mechanic::where('is_active', true)->orderBy('name')->get(),
            'catalog' => CatalogItem::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    // Simpan Work Order
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'mechanic_id' => ['nullable', Rule::exists('mechanics', 'id')->where('is_active', true)],
            'complaint' => ['required', 'string', 'max:2000'],
            'odometer' => ['nullable', 'integer', 'min:0', 'max:9999999'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.catalog_item_id' => ['required', 'distinct', Rule::exists('catalog_items', 'id')->where('is_active', true)],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $totals = ['service' => 0, 'part' => 0];
            $lines = [];

            foreach ($data['items'] as $row) {
                // Harga diambil dari database, bukan dari browser
                $item = CatalogItem::findOrFail($row['catalog_item_id']);
                $subtotal = $item->selling_price * $row['qty'];
                $totals[$item->type] += $subtotal;
                $lines[] = [
                    'catalog_item_id' => $item->id,
                    'item_type' => $item->type,
                    'qty' => $row['qty'],
                    'unit_price' => $item->selling_price,
                    'cost_price_snapshot' => $item->cost_price,
                    'subtotal' => $subtotal,
                ];
            }

            $order = WorkOrder::create([
                'wo_number' => (string) Str::uuid(),
                'vehicle_id' => $data['vehicle_id'],
                'mechanic_id' => $data['mechanic_id'] ?? null,
                'cashier_id' => $request->user()->id,
                'complaint' => $data['complaint'],
                'odometer' => $data['odometer'] ?? null,
                'status' => 'antre',
                'payment_status' => 'unpaid',
                'total_service' => $totals['service'],
                'total_part' => $totals['part'],
                'grand_total' => $totals['service'] + $totals['part'],
            ]);
            $order->update(['wo_number' => sprintf('WO-%s-%04d', now()->format('Ymd'), $order->id)]);
            $order->items()->createMany($lines);

            return $order;
        });

        return redirect()->route('work-orders.show', $order)->with('status', 'Work Order berhasil dibuat.');
    }

    // Detail Work Order
    public function show(WorkOrder $workOrder): View
    {
        return view('work-orders.show', ['order' => $workOrder->load('vehicle', 'mechanic', 'cashier', 'items.catalogItem')]);
    }
}
