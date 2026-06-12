<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Transaksi;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('Y-m');
        $awal  = Carbon::parse($bulan . '-01')->startOfMonth();
        $akhir = Carbon::parse($bulan . '-01')->endOfMonth();

        // Pendapatan dari kelas (booking yang hadir)
        $pendapatanKelas = Booking::whereBetween('waktu_absensi', [$awal, $akhir])
            ->where('absensi', 'hadir')
            ->whereNotNull('nominal_bayar')
            ->sum('nominal_bayar');

        // Pendapatan dari produk (transaksi selesai)
        $pendapatanProduk = Transaksi::whereBetween('created_at', [$awal, $akhir])
            ->where('status', 'selesai')
            ->sum('total_harga');

        $totalPendapatan = $pendapatanKelas + $pendapatanProduk;

        // Jumlah transaksi
        $jumlahBooking   = Booking::whereBetween('tanggal_booking', [$awal, $akhir])->count();
        $jumlahHadir     = Booking::whereBetween('tanggal_booking', [$awal, $akhir])->where('absensi', 'hadir')->count();
        $jumlahTransaksi = Transaksi::whereBetween('created_at', [$awal, $akhir])->where('status', 'selesai')->count();
        $memberBaru      = Member::whereBetween('tanggal_daftar', [$awal, $akhir])->count();

        // Detail booking bulan ini
        $bookings = Booking::with(['member.user', 'kelas'])
            ->whereBetween('tanggal_booking', [$awal, $akhir])
            ->where('absensi', 'hadir')
            ->whereNotNull('nominal_bayar')
            ->orderBy('waktu_absensi', 'desc')
            ->get();

        // Detail transaksi bulan ini
        $transaksis = Transaksi::with('member.user')
            ->whereBetween('created_at', [$awal, $akhir])
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.laporan.index', compact(
            'bulan', 'pendapatanKelas', 'pendapatanProduk', 'totalPendapatan',
            'jumlahBooking', 'jumlahHadir', 'jumlahTransaksi', 'memberBaru',
            'bookings', 'transaksis'
        ));
    }
}