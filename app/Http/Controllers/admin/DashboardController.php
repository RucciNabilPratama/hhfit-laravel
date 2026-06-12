<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Booking;
use App\Models\Kelas;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\Konsultasi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMember   = Member::count();
        $bookingHari   = Booking::whereDate('tanggal_booking', today())->count();
        $kelasAktif    = Kelas::count();
        $totalProduk   = Produk::count();
        $produkAktif   = Produk::where('status_produk', 'aktif')->count();
        $stokHabis     = Produk::where('stok', 0)->where('status_produk', 'aktif')->count();
        $pendingKonsul = Konsultasi::where('status', 'menunggu')->count();

        // Pendapatan gabungan: kelas + produk
        $pendapatanKelas  = Booking::where('absensi', 'hadir')
                                   ->whereNotNull('nominal_bayar')
                                   ->sum('nominal_bayar');
        $pendapatanProduk = Transaksi::where('status', 'selesai')
                                     ->sum('total_harga');
        $pendapatan       = $pendapatanKelas + $pendapatanProduk;

        // Menunggu verifikasi = transaksi pending
        $menungguVerif = Transaksi::where('status', 'pending')->count();

        $bookingTerbaru = Booking::with(['member.user', 'kelas'])
            ->latest('tanggal_booking')
            ->limit(6)
            ->get();

        $pembayaranMenunggu = Transaksi::with('member.user')
            ->where('status', 'pending')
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