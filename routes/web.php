<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkOrderController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\CatalogItemController;
use App\Http\Controllers\Admin\MechanicController;
use App\Http\Controllers\Admin\VehicleController;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::middleware('role:admin,kasir')->group(function (): void {
        Route::resource('/work-orders', WorkOrderController::class)->only(['index', 'create', 'store', 'show']);
    });

    Route::middleware('role:admin')->group(function (): void {
        Route::get('/admin/dashboard', fn () => view('dashboard', ['title' => 'Dashboard Admin']))->name('admin.dashboard');
        Route::resource('/admin/mechanics', MechanicController::class)->except('destroy')->names('admin.mechanics');
        Route::resource('/admin/vehicles', VehicleController::class)->except('destroy')->names('admin.vehicles');
        Route::resource('/admin/catalog-items', CatalogItemController::class)->except('destroy')->names('admin.catalog-items');
    });
    Route::middleware('role:kasir')->get('/kasir/dashboard', fn () => view('dashboard', ['title' => 'Dashboard Kasir']))->name('kasir.dashboard');
    Route::middleware('role:mekanik')->get('/mekanik/dashboard', fn () => view('dashboard', ['title' => 'Dashboard Mekanik']))->name('mekanik.dashboard');
});
