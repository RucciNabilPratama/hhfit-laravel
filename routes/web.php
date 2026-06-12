<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\KonsultasiController;
use App\Http\Controllers\Admin\LaporanController;

// ── Redirect root ──────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('user.index');
});

// ── User Auth (guest only) ─────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Lupa Password
    Route::get('/forgot-password',        [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password',       [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password',        [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Admin Auth ─────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',   [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',  [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout')->middleware('auth');
});

// ── Admin routes ───────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kelas
    Route::get('/kelas',            [KelasController::class, 'index'])->name('kelas.index');
    Route::post('/kelas',           [KelasController::class, 'store'])->name('kelas.store');
    Route::put('/kelas/{kelas}',    [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');

    // Member
    Route::get('/member',             [MemberController::class, 'index'])->name('member.index');
    Route::put('/member/{member}',    [MemberController::class, 'update'])->name('member.update');
    Route::delete('/member/{member}', [MemberController::class, 'destroy'])->name('member.destroy');

    // Booking
    Route::get('/booking',                   [BookingController::class, 'index'])->name('booking.index');
    Route::put('/booking/{booking}/status',  [BookingController::class, 'updateStatus'])->name('booking.updateStatus');
    Route::put('/booking/{booking}/absensi', [BookingController::class, 'updateAbsensi'])->name('booking.updateAbsensi');
    Route::delete('/booking/{booking}',      [BookingController::class, 'destroy'])->name('booking.destroy');

    // Produk
    Route::get('/produk',                   [ProdukController::class, 'index'])->name('produk.index');
    Route::post('/produk',                  [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/{produk}',          [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}',       [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::patch('/produk/{produk}/toggle', [ProdukController::class, 'toggleStatus'])->name('produk.toggle');

    // Transaksi
    Route::get('/transaksi',                    [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaksi}',        [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::put('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.updateStatus');

    // Konsultasi
    Route::get('/konsultasi',                    [KonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::put('/konsultasi/{konsultasi}/reply', [KonsultasiController::class, 'reply'])->name('konsultasi.reply');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// ── PUBLIC routes (tanpa login) ────────────────────────────
Route::get('/user/home',   [UserController::class, 'index'])->name('user.index');
Route::get('/user/produk', [UserController::class, 'produk'])->name('user.produk');
Route::get('/user/kelas',  [UserController::class, 'kelas'])->name('user.kelas');

// ── User routes (butuh login) ──────────────────────────────
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::post('/booking',             [UserController::class, 'booking'])->name('booking');
    Route::get('/keranjang',            [UserController::class, 'keranjang'])->name('keranjang');
    Route::post('/keranjang',           [UserController::class, 'tambahKeranjang'])->name('keranjang.tambah');
    Route::delete('/keranjang/{id}',    [UserController::class, 'hapusKeranjang'])->name('keranjang.hapus');
    Route::post('/checkout',            [UserController::class, 'checkout'])->name('checkout');
    Route::get('/konsultasi',           [UserController::class, 'konsultasi'])->name('konsultasi');
    Route::post('/konsultasi',          [UserController::class, 'kirimKonsultasi'])->name('konsultasi.kirim');
    Route::get('/riwayat',              [UserController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil',               [UserController::class, 'profil'])->name('profil');
    Route::put('/profil',               [UserController::class, 'updateProfil'])->name('profil.update');
    Route::get('/progres',              [UserController::class, 'progres'])->name('progres');
    Route::post('/progres',             [UserController::class, 'tambahProgres'])->name('progres.tambah');
    Route::delete('/progres/{progres}', [UserController::class, 'hapusProgres'])->name('progres.hapus');

    // Notifikasi
    Route::get('/notifikasi',         [NotifikasiController::class, 'index'])->name('notifikasi');
    Route::delete('/notifikasi/{id}', [NotifikasiController::class, 'hapus'])->name('notifikasi.hapus');
    Route::delete('/notifikasi',      [NotifikasiController::class, 'hapusSemua'])->name('notifikasi.hapusSemua');
});