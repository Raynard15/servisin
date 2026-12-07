<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogItemController extends Controller
{
    public function index(): View { return view('admin.catalog-items.index', ['items' => CatalogItem::orderBy('type')->orderBy('name')->paginate(15)]); }
    public function create(): View { return view('admin.catalog-items.form', ['item' => new CatalogItem()]); }
    public function store(Request $request): RedirectResponse { $item = CatalogItem::create($this->validated($request)); return redirect()->route('admin.catalog-items.edit', $item)->with('status', 'Item katalog berhasil ditambahkan.'); }
    public function edit(CatalogItem $catalog_item): View { return view('admin.catalog-items.form', ['item' => $catalog_item]); }
    public function update(Request $request, CatalogItem $catalog_item): RedirectResponse { $catalog_item->update($this->validated($request, $catalog_item)); return redirect()->route('admin.catalog-items.edit', $catalog_item)->with('status', 'Item katalog berhasil diperbarui.'); }

    private function validated(Request $request, ?CatalogItem $item = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:255', Rule::unique('catalog_items', 'code')->ignore($item?->id)],
            'type' => ['required', Rule::in(['service', 'part'])],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:255'],
            'cost_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
