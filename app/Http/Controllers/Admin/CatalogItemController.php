<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogItem;
use App\Services\InventoryWorkOrderSynchronizer;
use App\Support\LocalizedNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogItemController extends Controller
{
    public function index(): View
    {
        $search = trim((string) request()->query('q', ''));
        $lowStockOnly = request()->boolean('low_stock');
        $items = CatalogItem::where('type', 'part')
            ->when($lowStockOnly, fn ($query) => $query->where('is_active', true)->whereColumn('stock', '<=', 'min_stock'))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.catalog-items.index', compact('items', 'search', 'lowStockOnly'));
    }
    public function create(): View { return view('admin.catalog-items.form', ['item' => new CatalogItem()]); }
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $item = DB::transaction(function () use ($data, $request): CatalogItem {
            $item = CatalogItem::create($data);
            if ($item->type === 'part' && $item->stock > 0) {
                $item->inventoryMovements()->create([
                    'user_id' => $request->user()->id,
                    'type' => 'in',
                    'quantity' => $item->stock,
                    'stock_before' => 0,
                    'stock_after' => $item->stock,
                    'note' => 'Stok awal saat sparepart dibuat.',
                ]);
            }
            return $item;
        });
        return redirect()->route('admin.catalog-items.edit', $item)->with('status', 'Item inventory berhasil ditambahkan.');
    }
    public function edit(CatalogItem $catalog_item): View { return view('admin.catalog-items.form', ['item' => $catalog_item]); }
    public function update(Request $request, CatalogItem $catalog_item): RedirectResponse
    {
        $catalog_item->update($this->validated($request, $catalog_item));
        $destination = $request->input('return_to') === 'stock' && $catalog_item->type === 'part'
            ? 'admin.catalog-items.stock'
            : 'admin.catalog-items.edit';
        return redirect()->route($destination, $catalog_item)->with('status', 'Item inventory berhasil diperbarui.');
    }

    public function stock(CatalogItem $catalog_item): View
    {
        abort_unless($catalog_item->type === 'part', 404);
        return view('admin.catalog-items.stock', [
            'item' => $catalog_item,
            'movements' => $catalog_item->inventoryMovements()->with(['user', 'workOrder'])->latest()->paginate(20),
        ]);
    }

    public function moveStock(Request $request, CatalogItem $catalog_item): RedirectResponse
    {
        abort_unless($catalog_item->type === 'part', 404);
        $request->merge(['quantity' => LocalizedNumber::integer($request->input('quantity'))]);
        $data = $request->validate([
            'type' => ['required', Rule::in(['in', 'out'])],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'note' => ['required', 'string', 'max:1000'],
        ]);

        $result = DB::transaction(function () use ($catalog_item, $data, $request): array {
            $item = CatalogItem::whereKey($catalog_item->id)->lockForUpdate()->firstOrFail();
            $before = $item->stock;
            if ($data['type'] === 'out' && $data['quantity'] > $before) {
                return ['error' => "Stok {$item->name} hanya {$before} {$item->unit}; pengeluaran dibatalkan."];
            }
            if ($data['type'] === 'in' && $data['quantity'] > 2147483647 - $before) {
                return ['error' => 'Jumlah stok melebihi batas yang didukung.'];
            }

            $after = $data['type'] === 'in' ? $before + $data['quantity'] : $before - $data['quantity'];
            $item->update(['stock' => $after]);
            $item->inventoryMovements()->create([
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => $data['note'],
            ]);
            return ['success' => true];
        });

        if (isset($result['error'])) return back()->withErrors(['stock' => $result['error']])->withInput();
        $changedOrders = app(InventoryWorkOrderSynchronizer::class)->sync($request->user()->id, 'Status disesuaikan otomatis setelah perubahan stok inventory.');
        $message = 'Stok berhasil diperbarui dan pergerakan dicatat.';
        if ($changedOrders > 0) $message .= " Status {$changedOrders} WO aktif ikut disesuaikan.";
        return redirect()->route('admin.catalog-items.stock', $catalog_item)->with('status', $message);
    }

    private function validated(Request $request, ?CatalogItem $item = null): array
    {
        $request->merge([
            'cost_price' => LocalizedNumber::decimal($request->input('cost_price')),
            'selling_price' => LocalizedNumber::decimal($request->input('selling_price')),
            'stock' => LocalizedNumber::integer($request->input('stock')),
            'min_stock' => LocalizedNumber::integer($request->input('min_stock')),
        ]);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:255', Rule::unique('catalog_items', 'code')->ignore($item?->id)],
            'type' => ['required', Rule::in(['service', 'part'])],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:255'],
            'cost_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock' => [$item ? 'nullable' : 'required', 'integer', 'min:0', 'max:2147483647'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
        if ($item) unset($data['stock']);
        elseif ($data['type'] === 'service') $data['stock'] = 0;
        return $data;
    }
}
