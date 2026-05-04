<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LOGIN ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [LoginController::class, 'showLogin'])->name('root');
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::get('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['checklogin', 'nocache'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    // ADMIN
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/tambah', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin/simpan', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::get('/admin/hapus/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');

    // PESERTA
    Route::get('/peserta', [PesertaController::class, 'index'])->name('peserta.index');
    Route::get('/peserta/tambah', [PesertaController::class, 'create'])->name('peserta.create');
    Route::post('/peserta/simpan', [PesertaController::class, 'store'])->name('peserta.store');
    Route::get('/peserta/edit/{id}', [PesertaController::class, 'edit'])->name('peserta.edit');
    Route::put('/peserta/update/{id}', [PesertaController::class, 'update'])->name('peserta.update');
    Route::get('/peserta/hapus/{id}', [PesertaController::class, 'destroy'])->name('peserta.destroy');

    // RIWAYAT
    Route::get('/peserta/{id}/keluhan', [PesertaController::class, 'riwayatKeluhan'])
        ->name('peserta.keluhan');

    // KELUHAN
    Route::get('/keluhan', [KeluhanController::class, 'index'])->name('keluhan.index');
    Route::get('/keluhan/tambah', [KeluhanController::class, 'create'])->name('keluhan.create');
    Route::post('/keluhan/simpan', [KeluhanController::class, 'store'])->name('keluhan.store');
    Route::get('/keluhan/edit/{id}', [KeluhanController::class, 'edit'])->name('keluhan.edit');
    Route::put('/keluhan/update/{id}', [KeluhanController::class, 'update'])->name('keluhan.update');
    Route::put('/keluhan/{id}/status', [KeluhanController::class, 'updateStatus'])->name('keluhan.updateStatus');
    Route::get('/keluhan/cetak', [KeluhanController::class, 'cetak'])->name('keluhan.cetak');
    Route::delete('/keluhan/{id}', [KeluhanController::class, 'destroy'])->name('keluhan.destroy');
    Route::get('/keluhan/{id}', [KeluhanController::class, 'show'])->name('keluhan.show');
});