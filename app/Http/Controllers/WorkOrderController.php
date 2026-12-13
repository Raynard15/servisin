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
    public function index(): View
    {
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
        $data = $request->validate([
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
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
            return back()->withErrors(['items' => 'Salah satu item katalog tidak aktif atau tidak ditemukan.'])->withInput();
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
            $workOrder = WorkOrder::create([
                'wo_number' => 'TMP-'.Str::uuid(),
                'vehicle_id' => $data['vehicle_id'],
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

        return redirect()->route('work-orders.show', $workOrder)->with('status', 'Work order berhasil dibuat.');
    }

    public function show(WorkOrder $workOrder): View
    {
        $this->authorizeWorkOrder($workOrder);
        return view('work-orders.show', ['workOrder' => $workOrder->load(['vehicle', 'mechanic', 'cashier', 'items.catalogItem'])]);
    }

    public function updateStatus(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'mekanik'], true), 403);
        $data = $request->validate(['status' => ['required', Rule::in(['antre', 'dikerjakan', 'menunggu_part', 'selesai', 'batal'])]]);
        $allowed = ['antre' => ['dikerjakan', 'batal'], 'dikerjakan' => ['menunggu_part', 'selesai', 'batal'], 'menunggu_part' => ['dikerjakan', 'batal'], 'selesai' => [], 'batal' => []];
        $changed = DB::transaction(function () use ($workOrder, $data, $allowed, $request): bool {
            $lockedWorkOrder = WorkOrder::whereKey($workOrder->getKey())->lockForUpdate()->firstOrFail();
            $this->authorizeWorkOrder($lockedWorkOrder);
            if (!in_array($data['status'], $allowed[$lockedWorkOrder->status] ?? [], true)) return false;
            $lockedWorkOrder->update(['status' => $data['status'], 'completed_at' => $data['status'] === 'selesai' ? now() : $lockedWorkOrder->completed_at]);
            return true;
        });
        if (! $changed) {
            return back()->withErrors(['status' => 'Perubahan status tersebut tidak diizinkan. Periksa status WO saat ini.']);
        }
        return back()->with('status', 'Status work order berhasil diperbarui.');
    }

    private function authorizeWorkOrder(WorkOrder $workOrder): void
    {
        $user = request()->user();
        abort_unless(in_array($user->role, ['admin', 'kasir'], true) || ($user->role === 'mekanik' && $user->mechanicProfile?->id === $workOrder->mechanic_id), 403);
    }
}
