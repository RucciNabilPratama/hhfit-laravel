<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::orderBy('nama_produk')->get();
        return view('admin.produk.index', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk'     => 'required|string|max:200',
            'kategori_produk' => 'required|string|max:100',
            'deskripsi'       => 'nullable|string',
            'harga'           => 'required|numeric|min:0',
            'stok'            => 'required|integer|min:0',
            'status_produk'   => 'required|in:aktif,nonaktif',
            'foto_produk'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only('nama_produk', 'kategori_produk', 'deskripsi', 'harga', 'stok', 'status_produk');

        if ($request->hasFile('foto_produk')) {
            $data['foto_produk'] = $request->file('foto_produk')->store('produk', 'public');
        }

        Produk::create($data);
        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk'     => 'required|string|max:200',
            'kategori_produk' => 'required|string|max:100',
            'deskripsi'       => 'nullable|string',
            'harga'           => 'required|numeric|min:0',
            'stok'            => 'required|integer|min:0',
            'status_produk'   => 'required|in:aktif,nonaktif',
            'foto_produk'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only('nama_produk', 'kategori_produk', 'deskripsi', 'harga', 'stok', 'status_produk');

        if ($request->hasFile('foto_produk')) {
            if ($produk->foto_produk) {
                Storage::disk('public')->delete($produk->foto_produk);
            }
            $data['foto_produk'] = $request->file('foto_produk')->store('produk', 'public');
        }

        $produk->update($data);
        return back()->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy(Produk $produk)
    {
        // Hapus detail transaksi terkait dulu
        $produk->details()->delete();

        // Hapus foto dari storage
        if ($produk->foto_produk) {
            Storage::disk('public')->delete($produk->foto_produk);
        }

        $produk->delete();
        return back()->with('success', 'Produk berhasil dihapus!');
    }

    public function toggleStatus(Produk $produk)
    {
        $produk->update([
            'status_produk' => $produk->status_produk === 'aktif' ? 'nonaktif' : 'aktif'
        ]);
        return back()->with('success', 'Status produk berhasil diubah!');
    }
}