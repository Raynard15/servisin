<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogItem;
use App\Support\LocalizedNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $search = trim((string) request()->query('q', ''));
        $services = CatalogItem::where('type', 'service')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.index', compact('services', 'search'));
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new CatalogItem()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $service = CatalogItem::create($data + ['type' => 'service', 'unit' => 'jasa', 'cost_price' => 0, 'stock' => 0, 'min_stock' => 0, 'is_active' => true]);
        return redirect()->route('admin.services.edit', $service)->with('status', 'Jasa berhasil ditambahkan.');
    }

    public function edit(CatalogItem $service): View
    {
        abort_unless($service->type === 'service', 404);
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, CatalogItem $service): RedirectResponse
    {
        abort_unless($service->type === 'service', 404);
        $service->update($this->validated($request, $service));
        return redirect()->route('admin.services.edit', $service)->with('status', 'Jasa berhasil diperbarui.');
    }

    private function validated(Request $request, ?CatalogItem $service = null): array
    {
        $request->merge(['selling_price' => LocalizedNumber::decimal($request->input('selling_price'))]);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:255', Rule::unique('catalog_items', 'code')->ignore($service?->id)],
            'name' => ['required', 'string', 'max:255'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        return $data + ['is_active' => $request->boolean('is_active')];
    }
}
