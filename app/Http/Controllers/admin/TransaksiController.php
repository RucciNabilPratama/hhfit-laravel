<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['member.user', 'details.produk'])
                          ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksis = $query->get();

        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['member.user', 'details.produk']);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status'       => 'required|in:pending,dikonfirmasi,selesai,dibatalkan',
            'metode_bayar' => 'nullable|in:cash,transfer,qris',
        ]);

        $transaksi->update([
            'status'      => $request->status,
            'metode_bayar'=> $request->metode_bayar ?? $transaksi->metode_bayar,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Status transaksi berhasil diupdate!');
    }
}