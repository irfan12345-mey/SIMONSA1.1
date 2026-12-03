<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KebunController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\BlokController;
use App\Http\Controllers\HasilPanenController;
use App\Http\Controllers\PetugasKebunController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route Admin
    Route::get('/admin/pengguna', [PenggunaController::class, 'index'])->name('admin.pengguna.index');
    Route::patch('/admin/pengguna/{pengguna}/toggle-status', [PenggunaController::class, 'toggleStatus'])->name('admin.pengguna.toggle-status');

    // Route Resource
    Route::resource('kebun', KebunController::class);
    Route::resource('blok', BlokController::class);

    // Route Penempatan & Persetujuan Petugas Kebun
    Route::post('/petugas-kebun', [PetugasKebunController::class, 'store'])->name('petugas-kebun.store');
    Route::delete('/petugas-kebun/{petugasKebun}', [PetugasKebunController::class, 'destroy'])->name('petugas-kebun.destroy');
    Route::post('/petugas/fokus-pemilik', [PetugasKebunController::class, 'setActivePemilik'])->name('petugas.fokus-pemilik');
    Route::get('/pemilik/petugas', [PetugasKebunController::class, 'pemilikIndex'])->name('pemilik.petugas.index');
    Route::patch('/pemilik/petugas/{petugasKebun}/approve', [PetugasKebunController::class, 'approve'])->name('pemilik.petugas.approve');
    Route::patch('/pemilik/petugas/{petugasKebun}/reject', [PetugasKebunController::class, 'reject'])->name('pemilik.petugas.reject');
    
    // ROUTE LAPORAN HARUS DI ATAS RESOURCE
    Route::get('/hasil-panen/laporan', [HasilPanenController::class, 'laporan'])->name('hasil-panen.laporan');
    Route::resource('hasil-panen', HasilPanenController::class);
});

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

// Rute Lupa Password (Simpel)
Route::get('/lupa-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::get('/reset-password', [PasswordResetController::class, 'showForm'])->name('password.reset.form');
Route::post('/reset-password', [PasswordResetController::class, 'updatePassword'])->name('password.update');