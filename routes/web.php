<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\KonsultasiController;

// ── Redirect root ──────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ── Auth (guest only) ──────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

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
    Route::get('/produk',             [ProdukController::class, 'index'])->name('produk.index');
    Route::post('/produk',            [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/{produk}',    [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

    // Transaksi
    Route::get('/transaksi',                    [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaksi}',        [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::put('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.updateStatus');

    // Konsultasi
    Route::get('/konsultasi',                    [KonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::put('/konsultasi/{konsultasi}/reply', [KonsultasiController::class, 'reply'])->name('konsultasi.reply');
});

// ── User routes ────────────────────────────────────────────
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/home',           [UserController::class, 'index'])->name('index');
    Route::get('/produk',         [UserController::class, 'produk'])->name('produk');
    Route::get('/kelas',          [UserController::class, 'kelas'])->name('kelas');
    Route::post('/booking',       [UserController::class, 'booking'])->name('booking');
    Route::get('/keranjang',      [UserController::class, 'keranjang'])->name('keranjang');
    Route::post('/keranjang',     [UserController::class, 'tambahKeranjang'])->name('keranjang.tambah');
    Route::delete('/keranjang/{id}', [UserController::class, 'hapusKeranjang'])->name('keranjang.hapus');
    Route::post('/checkout',      [UserController::class, 'checkout'])->name('checkout');
    Route::get('/konsultasi',     [UserController::class, 'konsultasi'])->name('konsultasi');
    Route::post('/konsultasi',    [UserController::class, 'kirimKonsultasi'])->name('konsultasi.kirim');
    Route::get('/riwayat',        [UserController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil',         [UserController::class, 'profil'])->name('profil');
    Route::put('/profil',         [UserController::class, 'updateProfil'])->name('profil.update');
});