<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    // Halaman notifikasi user
    public function index()
    {
        $notifikasis = Notifikasi::where('id_user', auth()->id())
                                 ->orderBy('created_at', 'desc')
                                 ->get();

        // Tandai semua sebagai sudah dibaca
        Notifikasi::where('id_user', auth()->id())
                  ->where('is_read', 0)
                  ->update(['is_read' => 1]);

        return view('user.notifikasi', compact('notifikasis'));
    }

    // Hapus satu notifikasi
    public function hapus($id)
    {
        Notifikasi::where('id', $id)
                  ->where('id_user', auth()->id())
                  ->delete();

        return back()->with('success', 'Notifikasi dihapus!');
    }

    // Hapus semua notifikasi
    public function hapusSemua()
    {
        Notifikasi::where('id_user', auth()->id())->delete();
        return back()->with('success', 'Semua notifikasi dihapus!');
    }

    // Jumlah notifikasi belum dibaca (untuk badge di navbar)
    public static function unreadCount()
    {
        if (!auth()->check()) return 0;
        return Notifikasi::where('id_user', auth()->id())
                         ->where('is_read', 0)
                         ->count();
    }
}