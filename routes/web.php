<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::middleware('role:admin')->get('/admin/dashboard', fn () => view('dashboard', ['title' => 'Dashboard Admin']))->name('admin.dashboard');
    Route::middleware('role:kasir')->get('/kasir/dashboard', fn () => view('dashboard', ['title' => 'Dashboard Kasir']))->name('kasir.dashboard');
    Route::middleware('role:mekanik')->get('/mekanik/dashboard', fn () => view('dashboard', ['title' => 'Dashboard Mekanik']))->name('mekanik.dashboard');
});
