<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;

Route::get('/', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::middleware(['auth', 'verified', 'role:pegawai'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Pegawai\DashboardController::class, 'index'])->name('dashboard');
});
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('pegawai', \App\Http\Controllers\Admin\EmployeeController::class);
});

Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::get('/eksekutif/login', function () {
    return view('eksekutif.login');
})->name('eksekutif.login');

Route::middleware(['auth', 'role:eksekutif'])->prefix('eksekutif')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Eksekutif\EksekutifDashboardController::class, 'index'])->name('eksekutif.dashboard');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
