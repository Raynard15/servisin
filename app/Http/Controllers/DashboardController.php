<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use App\Models\Mechanic;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Services\InventoryWorkOrderSynchronizer;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = request()->user();
        app(InventoryWorkOrderSynchronizer::class)->sync(null, 'Status diselaraskan otomatis dengan stok inventory saat dashboard dibuka.');
        $workOrders = WorkOrder::query();

        if ($user->role === 'mekanik') {
            $mechanicId = $user->mechanicProfile?->id;
            $workOrders->where('mechanic_id', $mechanicId ?? 0);
        }

        $recentWorkOrders = (clone $workOrders)->with(['vehicle', 'mechanic', 'items.catalogItem'])->latest()->take($user->role === 'mekanik' ? 50 : 7)->get();
        $statusCounts = (clone $workOrders)->selectRaw('status, COUNT(*) as aggregate')->groupBy('status')->pluck('aggregate', 'status');
        $unassignedQuery = WorkOrder::whereNull('mechanic_id')->whereIn('status', ['antre', 'dikerjakan', 'menunggu_part']);
        $unassignedWorkOrderCount = $user->role === 'admin' ? (clone $unassignedQuery)->count() : 0;
        $unassignedWorkOrders = $user->role === 'admin'
            ? (clone $unassignedQuery)->with('vehicle')->oldest()->take(5)->get()
            : collect();

        return view('dashboard', [
            'title' => match ($user->role) {
                'admin' => 'Ringkasan Bengkel',
                'kasir' => 'Ringkasan Kasir',
                default => 'Pekerjaan Saya',
            },
            'dateLabel' => now()->locale('id')->translatedFormat('l, d F Y'),
            'workOrderCount' => (clone $workOrders)->count(),
            'waitingCount' => $statusCounts->get('antre', 0),
            'workingCount' => $statusCounts->get('dikerjakan', 0),
            'waitingPartCount' => $statusCounts->get('menunggu_part', 0),
            'unpaidCount' => (clone $workOrders)->where('payment_status', 'unpaid')->count(),
            'mechanicCount' => Mechanic::where('is_active', true)->count(),
            'vehicleCount' => Vehicle::count(),
            'catalogCount' => CatalogItem::where('is_active', true)->count(),
            'lowStockCount' => CatalogItem::where('type', 'part')->where('is_active', true)->whereColumn('stock', '<=', 'min_stock')->count(),
            'lowStockItems' => CatalogItem::where('type', 'part')->where('is_active', true)
                ->whereColumn('stock', '<=', 'min_stock')->orderBy('stock')->take(5)->get(),
            'recentWorkOrders' => $recentWorkOrders,
            'unassignedWorkOrderCount' => $unassignedWorkOrderCount,
            'unassignedWorkOrders' => $unassignedWorkOrders,
            'activeMechanics' => $user->role === 'admin'
                ? Mechanic::where('is_active', true)->whereHas('user', fn ($query) => $query->where('is_active', true))->orderBy('name')->get()
                : collect(),
        ]);
    }
}
