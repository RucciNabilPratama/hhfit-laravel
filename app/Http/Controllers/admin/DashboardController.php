<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Kelas;
use App\Models\Produk;
use App\Models\Konsultasi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMember   = Member::count();
        $bookingHari   = Booking::whereDate('tanggal_booking', today())->count();
        $pendapatan    = Pembayaran::where('status', 'diterima')->sum('jumlah');
        $kelasAktif    = Kelas::count();
        $menungguVerif = Pembayaran::where('status', 'menunggu_verifikasi')->count();
        $pendingKonsul = Konsultasi::where('status', 'pending')->count();
        $totalProduk   = Produk::count();
        $produkAktif   = Produk::where('status_produk', 'aktif')->count();
        $stokHabis     = Produk::where('stok', 0)->where('status_produk', 'aktif')->count();

        $bookingTerbaru = Booking::with(['member.user', 'kelas', 'pembayaran'])
            ->latest('tanggal_booking')
            ->limit(6)
            ->get();

        $pembayaranMenunggu = Pembayaran::with(['booking.member.user', 'booking.kelas'])
            ->where('status', 'menunggu_verifikasi')
            ->oldest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMember', 'bookingHari', 'pendapatan', 'kelasAktif',
            'menungguVerif', 'pendingKonsul', 'totalProduk', 'produkAktif',
            'stokHabis', 'bookingTerbaru', 'pembayaranMenunggu'
        ));
    }
}