<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kelas;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['member.user', 'kelas'])
                        ->orderBy('tanggal_booking', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('id_kelas')) {
            $query->where('id_kelas', $request->id_kelas);
        }

        if ($request->filled('absensi')) {
            $query->where('absensi', $request->absensi);
        }

        $bookings = $query->get();
        $kelas    = Kelas::orderBy('nama_kelas')->get();

        return view('admin.booking.index', compact('bookings', 'kelas'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:booked,cancel,selesai',
        ]);

        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Status booking berhasil diupdate!');
    }

    public function updateAbsensi(Request $request, Booking $booking)
    {
        $request->validate([
            'absensi'       => 'required|in:hadir,tidak_hadir,belum',
            'metode_bayar'  => 'nullable|in:cash,transfer,qris',
            'nominal_bayar' => 'nullable|numeric|min:0',
        ]);

        $booking->update([
            'absensi'       => $request->absensi,
            'waktu_absensi' => $request->absensi !== 'belum' ? now() : null,
            'verified_by'   => auth()->id(),
            'metode_bayar'  => $request->absensi === 'hadir' ? $request->metode_bayar : null,
            'nominal_bayar' => $request->absensi === 'hadir' ? $request->nominal_bayar : null,
        ]);

        return back()->with('success', 'Absensi & pembayaran berhasil diupdate!');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Booking berhasil dihapus!');
    }
}