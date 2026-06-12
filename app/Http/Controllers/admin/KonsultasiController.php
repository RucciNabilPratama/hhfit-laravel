<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Konsultasi::with('member.user')
                           ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $konsultasis = $query->get();

        return view('admin.konsultasi.index', compact('konsultasis'));
    }

    public function reply(Request $request, Konsultasi $konsultasi)
    {
        $request->validate([
            'balasan' => 'required|string',
        ]);

        $konsultasi->update([
            'balasan' => $request->balasan,
            'status'  => 'dibalas',
        ]);

        // Notifikasi untuk user bahwa konsultasinya sudah dibalas
        if ($konsultasi->member && $konsultasi->member->user) {
            Notifikasi::buatUntukUser(
                $konsultasi->member->user->id,
                'Konsultasi Dibalas! 💬',
                'Konsultasi kamu dengan subjek "' . $konsultasi->subjek . '" sudah dibalas oleh admin. Cek sekarang!',
                'success'
            );
        }

        return back()->with('success', 'Balasan berhasil dikirim!');
    }
}