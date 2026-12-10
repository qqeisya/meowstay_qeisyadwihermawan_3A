<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV USER (terbuka untuk umum) ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== PROFIL (semua yang sudah login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ===== POV USER (wajib login DAN role user) ===== //
Route::middleware(['auth', 'role:user'])->name('user.')->group(function () {
    // CRUD Kucing Saya (alamat /kucing, parameter {cat})
    Route::resource('kucing', CatController::class)
        ->parameters(['kucing' => 'cat'])
        ->except(['create', 'show']);

    // Reservasi
    Route::get('/reservasi/create', [ReservationController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservasi.store');
    Route::get('/riwayat', [ReservationController::class, 'riwayat'])->name('riwayat');
    Route::patch('/reservasi/{reservation}/batal', [ReservationController::class, 'batal'])->name('reservasi.batal');
});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Kamar dan Layanan (alamat /admin/kamar dan /admin/layanan)
    Route::resource('kamar', RoomController::class)
        ->parameters(['kamar' => 'room'])
        ->except('show');
    Route::resource('layanan', ServiceController::class)
        ->parameters(['layanan' => 'service'])
        ->except('show');

    // Data Reservasi (transaksi)
    Route::get('/reservasi', [AdminReservationController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{reservation}/status', [AdminReservationController::class, 'ubahStatus'])->name('reservasi.status');
});

// ===== ROUTE LOGIN, REGISTER, LOGOUT (dari Breeze) ===== //
require __DIR__.'/auth.php';
