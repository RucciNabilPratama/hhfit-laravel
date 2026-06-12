<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kelas;
use App\Models\Notifikasi;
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

        // Notifikasi ke user jika status diubah
        if ($booking->member && $booking->member->user) {
            $pesan = match($request->status) {
                'selesai' => 'Booking kelas ' . $booking->kelas->nama_kelas . ' kamu telah selesai. Terima kasih sudah hadir!',
                'cancel'  => 'Booking kelas ' . $booking->kelas->nama_kelas . ' kamu telah dibatalkan. Hubungi admin untuk info lebih lanjut.',
                default   => 'Status booking kelas ' . $booking->kelas->nama_kelas . ' kamu diubah menjadi ' . $request->status . '.',
            };
            $tipe = $request->status === 'cancel' ? 'danger' : 'info';

            Notifikasi::buatUntukUser(
                $booking->member->user->id,
                'Update Status Booking',
                $pesan,
                $tipe
            );
        }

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

        // Notifikasi ke user
        if ($booking->member && $booking->member->user) {
            if ($request->absensi === 'hadir') {
                Notifikasi::buatUntukUser(
                    $booking->member->user->id,
                    'Pembayaran Dikonfirmasi ✅',
                    'Kehadiran & pembayaran kelas ' . $booking->kelas->nama_kelas . ' sebesar Rp ' . number_format($request->nominal_bayar, 0, ',', '.') . ' via ' . strtoupper($request->metode_bayar) . ' telah dikonfirmasi. Terima kasih!',
                    'success'
                );
            } elseif ($request->absensi === 'tidak_hadir') {
                Notifikasi::buatUntukUser(
                    $booking->member->user->id,
                    'Absensi Tidak Hadir',
                    'Kamu tercatat tidak hadir pada kelas ' . $booking->kelas->nama_kelas . '. Hubungi admin jika ada kesalahan.',
                    'warning'
                );
            }
        }

        return back()->with('success', 'Absensi & pembayaran berhasil diupdate!');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Booking berhasil dihapus!');
    }
}