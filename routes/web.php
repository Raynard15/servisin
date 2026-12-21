<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkOrderController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\CatalogItemController;
use App\Http\Controllers\Admin\MechanicController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    $user = request()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'kasir' => redirect()->route('kasir.dashboard'),
        'mekanik' => redirect()->route('mekanik.dashboard'),
        default => abort(403),
    };
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::middleware('role:admin,kasir')->group(function (): void {
        Route::get('/work-orders/create', [WorkOrderController::class, 'create'])->name('work-orders.create');
        Route::post('/work-orders', [WorkOrderController::class, 'store'])->name('work-orders.store');
        Route::post('/work-orders/{workOrder}/payments/cash', [WorkOrderController::class, 'payCash'])->name('work-orders.payments.cash');
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    });
    Route::middleware('role:admin,kasir,mekanik')->group(function (): void {
        Route::get('/work-orders', [WorkOrderController::class, 'index'])->name('work-orders.index');
        Route::get('/work-orders/{workOrder}/note', [WorkOrderController::class, 'note'])->name('work-orders.note');
        Route::get('/work-orders/{workOrder}', [WorkOrderController::class, 'show'])->name('work-orders.show');
    });
    Route::middleware('role:admin,kasir,mekanik')->patch('/work-orders/{workOrder}/status', [WorkOrderController::class, 'updateStatus'])->name('work-orders.status');
    Route::middleware('role:admin')->patch('/work-orders/{workOrder}/mechanic', [WorkOrderController::class, 'assignMechanic'])->name('work-orders.assign-mechanic');

    Route::middleware('role:admin')->group(function (): void {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::resource('/admin/services', ServiceController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('admin.services');
        Route::get('/admin/catalog-items/{catalog_item}/stock', [CatalogItemController::class, 'stock'])->name('admin.catalog-items.stock');
        Route::post('/admin/catalog-items/{catalog_item}/stock-movements', [CatalogItemController::class, 'moveStock'])->name('admin.catalog-items.stock-movements.store');
        Route::resource('/admin/mechanics', MechanicController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('admin.mechanics');
        Route::resource('/admin/vehicles', VehicleController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('admin.vehicles');
        Route::resource('/admin/catalog-items', CatalogItemController::class)->only(['index', 'create', 'store', 'edit', 'update'])->names('admin.catalog-items');
    });
    Route::middleware('role:kasir')->get('/kasir/dashboard', [DashboardController::class, 'index'])->name('kasir.dashboard');
    Route::middleware('role:mekanik')->get('/mekanik/dashboard', [DashboardController::class, 'index'])->name('mekanik.dashboard');

});
