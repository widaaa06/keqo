<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index');

// FR-01.03 Login Admin
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // FR-01.04 Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/laporan/pdf', [DashboardController::class, 'pdf'])->name('laporan.pdf');

    // FR-12 Melihat Data Pengguna (hanya baca)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    // FR-13 Kelola Template (tambah, ubah, hapus)
    Route::resource('templates', TemplateController::class)->only(['index', 'show', 'store', 'update', 'destroy']);

    // FR-13.04 Preview template (lihat berkas)
    Route::get('/templates/{template}/preview', [TemplateController::class, 'preview'])
        ->name('templates.preview')
        ->middleware(['auth', 'admin']);

    // FR-14 Memantau Aktivitas Sistem
    Route::get('/aktivitas', [ActivityController::class, 'index'])->name('activity.index');
});
