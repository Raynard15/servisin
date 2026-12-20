<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use App\Models\Mechanic;
use App\Models\InventoryMovement;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Models\WorkOrderStatusHistory;
use App\Services\InventoryWorkOrderSynchronizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function index(): View
    {
        app(InventoryWorkOrderSynchronizer::class)->sync(null, 'Status diselaraskan otomatis dengan stok inventory saat daftar WO dibuka.');
        $workOrders = WorkOrder::with(['vehicle', 'mechanic'])->latest();
        if (request()->user()->role === 'mekanik') $workOrders->where('mechanic_id', request()->user()->mechanicProfile?->id ?? 0);
        return view('work-orders.index', ['workOrders' => $workOrders->paginate(15)]);
    }

    public function create(): View
    {
        return view('work-orders.create', [
            'vehicles' => Vehicle::orderBy('plate_number')->get(),
            'mechanics' => Mechanic::where('is_active', true)->orderBy('name')->get(),
            'catalogItems' => CatalogItem::where('is_active', true)->orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['vehicle_mode' => $request->input('vehicle_mode', 'existing')]);

        $data = $request->validate([
            'vehicle_mode' => ['required', Rule::in(['existing', 'new'])],
            'vehicle_id' => ['required_if:vehicle_mode,existing', 'nullable', 'integer', 'exists:vehicles,id'],
            'plate_number' => ['required_if:vehicle_mode,new', 'nullable', 'string', 'max:255', Rule::unique('vehicles', 'plate_number')],
            'brand_model' => ['required_if:vehicle_mode,new', 'nullable', 'string', 'max:255'],
            'vehicle_type' => ['required_if:vehicle_mode,new', 'nullable', Rule::in(['motor', 'mobil'])],
            'owner_name' => ['required_if:vehicle_mode,new', 'nullable', 'string', 'max:255'],
            'owner_phone' => ['nullable', 'string', 'max:30'],
            'mechanic_id' => ['nullable', 'integer', Rule::exists('mechanics', 'id')->where('is_active', true)],
            'complaint' => ['nullable', 'string', 'max:5000'],
            'odometer' => ['nullable', 'integer', 'min:0'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.catalog_item_id' => ['required', 'integer', 'distinct', 'exists:catalog_items,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:10000'],
        ], ['items.required' => 'Tambahkan minimal satu jasa atau sparepart.', 'items.min' => 'Tambahkan minimal satu jasa atau sparepart.']);

        $requestedItems = collect($data['items']);
        $catalogItems = CatalogItem::whereIn('id', $requestedItems->pluck('catalog_item_id'))
            ->where('is_active', true)->get()->keyBy('id');

        if ($catalogItems->count() !== $requestedItems->count()) {
            return back()->withErrors(['items' => 'Salah satu item inventory tidak aktif atau tidak ditemukan.'])->withInput();
        }

        $serviceCents = 0;
        $partCents = 0;
        $lines = [];

        foreach ($requestedItems as $requestedItem) {
            $catalogItem = $catalogItems->get($requestedItem['catalog_item_id']);
            $qty = (int) $requestedItem['qty'];
            $unitPriceCents = (int) round((float) $catalogItem->selling_price * 100);
            $costPriceCents = (int) round((float) $catalogItem->cost_price * 100);
            $subtotalCents = $unitPriceCents * $qty;

            if ($catalogItem->type === 'service') {
                $serviceCents += $subtotalCents;
            } else {
                $partCents += $subtotalCents;
            }

            $lines[] = [
                'catalog_item_id' => $catalogItem->id,
                'item_type' => $catalogItem->type,
                'qty' => $qty,
                'unit_price' => number_format($unitPriceCents / 100, 2, '.', ''),
                'cost_price_snapshot' => number_format($costPriceCents / 100, 2, '.', ''),
                'subtotal' => number_format($subtotalCents / 100, 2, '.', ''),
            ];
        }

        // Totals and subtotals use DECIMAL(14,2), whose maximum value in cents is 99,999,999,999,999.
        if (($serviceCents + $partCents) > 99_999_999_999_999) {
            return back()->withErrors(['items' => 'Total work order melebihi batas nominal yang didukung.'])->withInput();
        }

        $workOrder = DB::transaction(function () use ($data, $lines, $serviceCents, $partCents, $request): WorkOrder {
            $vehicleId = $data['vehicle_mode'] === 'new'
                ? Vehicle::create([
                    'plate_number' => $data['plate_number'],
                    'brand_model' => $data['brand_model'],
                    'vehicle_type' => $data['vehicle_type'],
                    'owner_name' => $data['owner_name'],
                    'owner_phone' => $data['owner_phone'] ?? null,
                ])->id
                : $data['vehicle_id'];

            $workOrder = WorkOrder::create([
                'wo_number' => 'TMP-'.Str::uuid(),
                'vehicle_id' => $vehicleId,
                'mechanic_id' => $data['mechanic_id'] ?? null,
                'cashier_id' => $request->user()->id,
                'complaint' => $data['complaint'] ?? null,
                'odometer' => $data['odometer'] ?? null,
                'status' => 'antre',
                'payment_status' => 'unpaid',
                'total_service' => number_format($serviceCents / 100, 2, '.', ''),
                'total_part' => number_format($partCents / 100, 2, '.', ''),
                'grand_total' => number_format(($serviceCents + $partCents) / 100, 2, '.', ''),
                'mechanic_commission' => '0.00',
            ]);

            $workOrder->update(['wo_number' => 'WO-'.now()->format('Ymd').'-'.str_pad((string) $workOrder->id, 6, '0', STR_PAD_LEFT)]);
            $workOrder->items()->createMany($lines);

            return $workOrder;
        });

        app(InventoryWorkOrderSynchronizer::class)->sync($request->user()->id, 'Status disesuaikan otomatis dengan ketersediaan stok inventory.');
        $workOrder->refresh();
        $message = $workOrder->status === 'menunggu_part'
            ? 'Work order dibuat dan menunggu sparepart karena stok inventory belum cukup.'
            : 'Work order berhasil dibuat.';
        return redirect()->route('work-orders.show', $workOrder)->with('status', $message);
    }

    public function show(WorkOrder $workOrder): View
    {
        $this->authorizeWorkOrder($workOrder);
        app(InventoryWorkOrderSynchronizer::class)->sync(null, 'Status diselaraskan otomatis dengan stok inventory saat detail WO dibuka.');
        $workOrder->refresh();
        return view('work-orders.show', ['workOrder' => $workOrder->load(['vehicle', 'mechanic', 'cashier', 'items.catalogItem', 'statusHistories.changedBy'])]);
    }

    public function updateStatus(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'kasir', 'mekanik'], true), 403);
        $isAdmin = $request->user()->role === 'admin';
        $rules = ['status' => ['required', Rule::in(['antre', 'dikerjakan', 'menunggu_part', 'selesai', 'batal'])]];
        if ($isAdmin) {
            $rules['correction_reason'] = ['required', 'string', 'max:1000'];
        }
        $data = $request->validate($rules);
        $allowed = ['antre' => ['dikerjakan', 'batal'], 'dikerjakan' => ['menunggu_part', 'selesai', 'batal'], 'menunggu_part' => ['dikerjakan', 'batal'], 'selesai' => [], 'batal' => []];
        $result = DB::transaction(function () use ($workOrder, $data, $allowed, $request, $isAdmin): array {
            $lockedWorkOrder = WorkOrder::whereKey($workOrder->getKey())->lockForUpdate()->firstOrFail();
            $this->authorizeWorkOrder($lockedWorkOrder);
            if ($data['status'] === $lockedWorkOrder->status) return ['result' => 'same'];

            $isNormalTransition = in_array($data['status'], $allowed[$lockedWorkOrder->status] ?? [], true);
            if (! $isAdmin && ! $isNormalTransition) return ['result' => 'invalid'];

            $stockError = null;
            if ($data['status'] === 'selesai' && $lockedWorkOrder->status !== 'selesai') {
                $stockError = $this->consumeWorkOrderParts($lockedWorkOrder, $request->user()->id);
            } elseif ($lockedWorkOrder->status === 'selesai' && $data['status'] !== 'selesai') {
                $stockError = $this->restoreWorkOrderParts($lockedWorkOrder, $request->user()->id);
            }
            if ($stockError !== null) return ['result' => 'stock_error', 'message' => $stockError];

            $previousStatus = $lockedWorkOrder->status;
            $lockedWorkOrder->update([
                'status' => $data['status'],
                'completed_at' => $data['status'] === 'selesai' ? now() : null,
            ]);
            WorkOrderStatusHistory::create([
                'work_order_id' => $lockedWorkOrder->id,
                'user_id' => $request->user()->id,
                'from_status' => $previousStatus,
                'to_status' => $data['status'],
                'reason' => $isAdmin ? ($data['correction_reason'] ?? null) : null,
            ]);
            return ['result' => 'changed'];
        });
        if ($result['result'] === 'stock_error') {
            return back()->withErrors(['status' => $result['message']]);
        }
        if ($result['result'] !== 'changed') {
            return back()->withErrors(['status' => 'Status tujuan sama dengan status saat ini atau transisi tersebut tidak diizinkan.']);
        }
        app(InventoryWorkOrderSynchronizer::class)->sync($request->user()->id, 'Status WO disesuaikan otomatis dengan stok inventory.');
        $workOrder->refresh();
        if ($data['status'] === 'dikerjakan' && $workOrder->status === 'menunggu_part') {
            return back()->with('status', 'Stok sparepart tidak cukup; WO dipindahkan otomatis ke Menunggu part.');
        }
        return back()->with('status', 'Status work order berhasil diperbarui.');
    }

    private function consumeWorkOrderParts(WorkOrder $workOrder, int $userId): ?string
    {
        $quantities = $workOrder->items()->where('item_type', 'part')->get()
            ->groupBy('catalog_item_id')->map(fn ($items) => $items->sum('qty'));
        if ($quantities->isEmpty()) return null;

        $items = CatalogItem::whereIn('id', $quantities->keys())->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        foreach ($quantities as $itemId => $quantity) {
            $item = $items->get($itemId);
            if (! $item || $item->stock < $quantity) {
                $available = $item?->stock ?? 0;
                $name = $item?->name ?? 'Sparepart';
                $unit = $item?->unit ?? 'unit';
                return "Stok {$name} tidak cukup untuk menyelesaikan WO. Tersedia {$available} {$unit}, dibutuhkan {$quantity} {$unit}.";
            }
        }

        foreach ($quantities as $itemId => $quantity) {
            $item = $items->get($itemId);
            $before = $item->stock;
            $after = $before - $quantity;
            $item->update(['stock' => $after]);
            InventoryMovement::create([
                'catalog_item_id' => $item->id,
                'user_id' => $userId,
                'work_order_id' => $workOrder->id,
                'type' => 'work_order_out',
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => "Sparepart dipakai pada WO {$workOrder->wo_number}.",
            ]);
        }
        return null;
    }

    private function restoreWorkOrderParts(WorkOrder $workOrder, int $userId): ?string
    {
        $movements = InventoryMovement::where('work_order_id', $workOrder->id)->get();
        $netQuantities = $movements->groupBy('catalog_item_id')->map(function ($rows): int {
            return (int) $rows->sum(fn (InventoryMovement $movement) => match ($movement->type) {
                'work_order_out' => $movement->quantity,
                'work_order_return' => -$movement->quantity,
                default => 0,
            });
        })->filter(fn (int $quantity) => $quantity > 0);
        if ($netQuantities->isEmpty()) return null;

        $items = CatalogItem::whereIn('id', $netQuantities->keys())->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        foreach ($netQuantities as $itemId => $quantity) {
            $item = $items->get($itemId);
            if (! $item) continue;
            if ($quantity > 2147483647 - $item->stock) {
                return "Stok {$item->name} melebihi batas saat mengembalikan sparepart WO.";
            }
        }
        foreach ($netQuantities as $itemId => $quantity) {
            $item = $items->get($itemId);
            if (! $item) continue;
            $before = $item->stock;
            $after = $before + $quantity;
            $item->update(['stock' => $after]);
            InventoryMovement::create([
                'catalog_item_id' => $item->id,
                'user_id' => $userId,
                'work_order_id' => $workOrder->id,
                'type' => 'work_order_return',
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => "Stok dikembalikan karena WO {$workOrder->wo_number} dibuka kembali.",
            ]);
        }
        return null;
    }

    public function assignMechanic(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $data = $request->validate([
            'mechanic_id' => ['required', 'integer', Rule::exists('mechanics', 'id')->where('is_active', true)],
        ]);

        $mechanicCanLogIn = Mechanic::whereKey($data['mechanic_id'])
            ->where('is_active', true)
            ->whereHas('user', fn ($query) => $query->where('is_active', true))
            ->exists();
        if (! $mechanicCanLogIn) {
            return back()->withErrors(['mechanic_id' => 'Pilih mekanik aktif yang memiliki akun login aktif.'])->withInput();
        }

        $assigned = DB::transaction(function () use ($workOrder, $data): bool {
            $lockedWorkOrder = WorkOrder::whereKey($workOrder->getKey())->lockForUpdate()->firstOrFail();
            if ($lockedWorkOrder->mechanic_id !== null || in_array($lockedWorkOrder->status, ['selesai', 'batal'], true)) {
                return false;
            }

            $lockedWorkOrder->update(['mechanic_id' => $data['mechanic_id']]);
            return true;
        });

        if (! $assigned) {
            return back()->withErrors(['mechanic_id' => 'WO ini sudah ditugaskan atau tidak lagi aktif.'])->withInput();
        }

        return back()->with('status', 'WO berhasil ditugaskan kepada mekanik.');
    }

    private function authorizeWorkOrder(WorkOrder $workOrder): void
    {
        $user = request()->user();
        abort_unless(in_array($user->role, ['admin', 'kasir'], true) || ($user->role === 'mekanik' && $user->mechanicProfile?->id === $workOrder->mechanic_id), 403);
    }
}
