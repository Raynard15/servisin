<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        $search = trim((string) request()->query('q', ''));
        $vehicles = Vehicle::when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
            $query->where('plate_number', 'like', "%{$search}%")
                ->orWhere('brand_model', 'like', "%{$search}%")
                ->orWhere('owner_name', 'like', "%{$search}%")
                ->orWhere('owner_phone', 'like', "%{$search}%");
        }))
            ->orderBy('plate_number')
            ->paginate(15)
            ->withQueryString();

        return view('admin.vehicles.index', compact('vehicles', 'search'));
    }
    public function create(): View { return view('admin.vehicles.form', ['vehicle' => new Vehicle()]); }
    public function store(Request $request): RedirectResponse { $vehicle = Vehicle::create($this->validated($request)); return redirect()->route('admin.vehicles.edit', $vehicle)->with('status', 'Data kendaraan berhasil ditambahkan.'); }
    public function edit(Vehicle $vehicle): View { return view('admin.vehicles.form', ['vehicle' => $vehicle]); }
    public function update(Request $request, Vehicle $vehicle): RedirectResponse { $vehicle->update($this->validated($request, $vehicle)); return redirect()->route('admin.vehicles.edit', $vehicle)->with('status', 'Data kendaraan berhasil diperbarui.'); }

    private function validated(Request $request, ?Vehicle $vehicle = null): array
    {
        return $request->validate([
            'plate_number' => ['required', 'string', 'max:255', Rule::unique('vehicles', 'plate_number')->ignore($vehicle?->id)],
            'brand_model' => ['required', 'string', 'max:255'],
            'vehicle_type' => ['required', Rule::in(['motor', 'mobil'])],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_phone' => ['nullable', 'string', 'max:30'],
        ]);
    }
}
