<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoleController;

Route::get('/', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/barangMasuk', [BarangMasukController::class, 'userIndex'])
        ->name('user.barang-masuk.index');

    Route::get('/barangMasuk/create', [BarangMasukController::class, 'userCreate'])
        ->name('user.barang-masuk.create');

    Route::post('/barangMasuk', [BarangMasukController::class, 'userstore'])
        ->name('user.barang-masuk.store');

    Route::get('/barangMasuk/{id}', [BarangMasukController::class, 'userShow'])
        ->name('user.barang-masuk.show');

    Route::get('/barangMasuk/{id}/edit', [BarangMasukController::class, 'userEdit'])
        ->name('user.barang-masuk.edit');

    Route::put('/barangMasuk/{id}', [BarangMasukController::class, 'userUpdate'])
        ->name('user.barang-masuk.update');

    Route::get('/barangKeluar', [BarangKeluarController::class, 'userIndex'])
        ->name('user.barang-keluar.index');

    Route::get('/barangKeluar/create', [BarangKeluarController::class, 'userCreate'])
        ->name('user.barang-keluar.create');

    Route::post('/barangKeluar', [BarangKeluarController::class, 'userStore'])
        ->name('user.barang-keluar.store');

    Route::get('/barangKeluar/{id}', [BarangKeluarController::class, 'userShow'])
        ->name('user.barang-keluar.show');

    Route::get('/barangKeluar/{id}/edit', [BarangKeluarController::class, 'userEdit'])
        ->name('user.barang-keluar.edit');

    Route::put('/barangKeluar/{id}', [BarangKeluarController::class, 'userUpdate'])
        ->name('user.barang-keluar.update');

    Route::get('/Dashboard', [DashboardController::class, 'dashboardUser'])
        ->name('user.dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('barang', BarangController::class);
    Route::resource('user', UserController::class);
    Route::resource('roles', RoleController::class);

    Route::resource('barang-masuk', BarangMasukController::class);
    Route::resource('barang-keluar', BarangKeluarController::class);

    Route::get('/dashboard', [DashboardController::class, 'dashboardAdmin'])
        ->name('admin.dashboard');
});
