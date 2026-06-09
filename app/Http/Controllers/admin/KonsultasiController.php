<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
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
            'balasan'    => $request->balasan,
            'status'     => 'dijawab',
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Balasan berhasil dikirim!');
    }
}