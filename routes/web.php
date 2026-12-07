<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminTransaksiController;
use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AdminAuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login/do', [AdminAuthController::class, 'doLogin'])->middleware('guest');
Route::get('logout', [AdminAuthController::class, 'logout'])->middleware('auth');

Route::get('/', function () {
    $data = [
        'content' => 'admin.dashboard.index'
    ];
    return view('admin.layouts.wrapper', $data);
})->middleware('auth');

Route::prefix('/admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', function(){
        $data = [
            'content' => 'admin.dashboard.index'
        ];
        return view('admin.layouts.wrapper', $data);

    });

    // Hanya admin yang bisa mengelola user, kategori, dan produk
    Route::resource('/user', AdminUserController::class)->middleware('role:admin');
    Route::resource('/kategori', AdminKategoriController::class)->middleware('role:admin');
    Route::resource('/produk', AdminProdukController::class)->middleware('role:admin');

    // Admin dan user dapat mengakses transaksi
    Route::resource('/transaksi', AdminTransaksiController::class);
    Route::get('/transaksi/{transaksi}/cetak', [AdminTransaksiController::class, 'cetak'])->name('transaksi.cetak');
    Route::get('/transaksi/cetak/all', [AdminTransaksiController::class, 'cetakAll'])->name('transaksi.cetakAll');
});

