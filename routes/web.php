<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Pelanggan\PaketController as PelangganPaketController;
use App\Http\Controllers\Pelanggan\PesananController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Dapur\PesananController as DapurPesananController;
use App\Http\Controllers\Admin\PengirimanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BahanBakuController;
use App\Http\Controllers\Admin\RiwayatStokController;
use App\Models\Paket;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Dapur\DashboardController as DapurDashboardController;
use App\Http\Controllers\Admin\KomposisiBahanController;
use App\Http\Controllers\Dapur\KebutuhanBahanController;
use App\Http\Controllers\Pelanggan\PembayaranController as PelangganPembayaranController;
use App\Http\Controllers\Pelanggan\CustomMenuController;

// Halaman utama
Route::get('/', function () {
    $pakets = Paket::with('menus')
        ->where('tersedia', true)
        ->latest()
        ->take(3)
        ->get();

    $menus = \App\Models\Menu::where('tersedia', true)
        ->latest()
        ->take(6)
        ->get();

    return view('home', compact('pakets', 'menus'));
})->name('home');

// Login dan Register
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.process');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::resource('kategori', KategoriController::class)
            ->except(['show'])
            ->names('admin.kategori');

        Route::resource('menu', MenuController::class)
            ->except(['show'])
            ->names('admin.menu');

        Route::resource('paket', PaketController::class)
            ->except(['show'])
            ->names('admin.paket');

        Route::get('/pesanan', [AdminPesananController::class, 'index'])
            ->name('admin.pesanan.index');

        Route::get('/pesanan/{id}', [AdminPesananController::class, 'show'])
            ->name('admin.pesanan.show');

        Route::post('/pesanan/{id}/status', [AdminPesananController::class, 'updateStatus'])
            ->name('admin.pesanan.status');

        Route::get('/pengiriman', [PengirimanController::class, 'index'])
            ->name('admin.pengiriman.index');

        Route::get('/pengiriman/{id}', [PengirimanController::class, 'show'])
            ->name('admin.pengiriman.show');

        Route::post('/pengiriman/{id}/status', [PengirimanController::class, 'updateStatus'])
            ->name('admin.pengiriman.status');

        Route::get(
            '/pengiriman/{id}/surat-jalan',
            [PengirimanController::class, 'suratJalan']
        )->name('admin.pengiriman.surat_jalan');

        Route::resource('bahan-baku', BahanBakuController::class)
            ->except(['show'])
            ->names('admin.bahan_baku');

        Route::get('/bahan-baku/riwayat', [RiwayatStokController::class, 'index'])
            ->name('admin.bahan_baku.riwayat');

        Route::get('/bahan-baku/transaksi', [RiwayatStokController::class, 'create'])
            ->name('admin.bahan_baku.transaksi');

        Route::post('/bahan-baku/transaksi', [RiwayatStokController::class, 'store'])
            ->name('admin.bahan_baku.transaksi.store');

        // PEMBAYARAN
        Route::get('/pembayaran', [PembayaranController::class, 'index'])
            ->name('admin.pembayaran.index');

        Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])
            ->name('admin.pembayaran.show');

        Route::post('/pembayaran/{id}', [PembayaranController::class, 'store'])
            ->name('admin.pembayaran.store');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('admin.laporan.index');

        Route::get('/laporan/export', [LaporanController::class, 'export'])
            ->name('admin.laporan.export');

        // VERIFIKASI PEMBAYARAN
        Route::post('/pembayaran/transaksi/{id}/terima', [PembayaranController::class, 'terima'])
            ->name('admin.pembayaran.terima');

        Route::post('/pembayaran/transaksi/{id}/tolak', [PembayaranController::class, 'tolak'])
            ->name('admin.pembayaran.tolak');

        // KOMPOSISI BAHAN MENU
        Route::get('/menu/{menuId}/komposisi-bahan', [KomposisiBahanController::class, 'index'])
            ->name('admin.komposisi_bahan.index');

        Route::post('/menu/{menuId}/komposisi-bahan', [KomposisiBahanController::class, 'store'])
            ->name('admin.komposisi_bahan.store');

        Route::delete('/menu/{menuId}/komposisi-bahan/{bahanId}', [KomposisiBahanController::class, 'destroy'])
            ->name('admin.komposisi_bahan.destroy');
    });

// Dapur
Route::middleware(['auth', 'role:dapur'])
    ->prefix('dapur')
    ->group(function () {

        Route::get('/dashboard', [DapurDashboardController::class, 'index'])
            ->name('dapur.dashboard');

        Route::get('/pesanan', [DapurPesananController::class, 'index'])
            ->name('dapur.pesanan.index');

        Route::get('/pesanan/{id}', [DapurPesananController::class, 'show'])
            ->name('dapur.pesanan.show');

        Route::post('/pesanan/{id}/status', [DapurPesananController::class, 'updateStatus'])
            ->name('dapur.pesanan.status');

        Route::get('/kebutuhan-bahan', [KebutuhanBahanController::class, 'index'])
            ->name('dapur.kebutuhan_bahan');
    });

// Katalog Paket - Bisa diakses tanpa login
Route::get('/paket', [PelangganPaketController::class, 'index'])
    ->name('pelanggan.paket.index');

Route::get('/paket/{id}', [PelangganPaketController::class, 'show'])
    ->name('pelanggan.paket.show');

// Pemesanan dan pesanan saya - Wajib login pelanggan
Route::middleware(['auth', 'role:pelanggan'])
    ->prefix('pelanggan')
    ->group(function () {

        Route::post('/paket/{id}/pesan', [PelangganPaketController::class, 'pesan'])
            ->name('pelanggan.paket.pesan');

        Route::get('/pesanan-saya', [PesananController::class, 'index'])
            ->name('pelanggan.pesanan.index');

        Route::get('/pesanan-saya/{id}', [PesananController::class, 'show'])
            ->name('pelanggan.pesanan.show');

        // PEMBAYARAN PELANGGAN
        Route::get('/pesanan-saya/{id}/pembayaran', [PelangganPembayaranController::class, 'create'])
            ->name('pelanggan.pembayaran.create');

        Route::post('/pesanan-saya/{id}/pembayaran', [PelangganPembayaranController::class, 'store'])
            ->name('pelanggan.pembayaran.store');

        // PELUNASAN TRANSFER
        Route::get('/pesanan-saya/{id}/pelunasan', [PelangganPembayaranController::class, 'createPelunasan'])
            ->name('pelanggan.pelunasan.create');

        Route::post('/pesanan-saya/{id}/pelunasan', [PelangganPembayaranController::class, 'storePelunasan'])
            ->name('pelanggan.pelunasan.store');

        Route::get('/custom-menu', [CustomMenuController::class, 'index'])
            ->name('pelanggan.custom-menu.index');

        Route::post('/custom-menu', [CustomMenuController::class, 'store'])
            ->name('pelanggan.custom-menu.store');
    });
