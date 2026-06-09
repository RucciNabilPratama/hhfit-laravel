<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::orderBy('jadwal', 'asc')->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas'  => 'required|string|max:100',
            'deskripsi'   => 'nullable|string',
            'jadwal'      => 'required|date',
            'kuota'       => 'required|integer|min:1',
            'harga'       => 'required|numeric|min:0',
        ]);

        Kelas::create($request->all());
        return back()->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas'  => 'required|string|max:100',
            'deskripsi'   => 'nullable|string',
            'jadwal'      => 'required|date',
            'kuota'       => 'required|integer|min:1',
            'harga'       => 'required|numeric|min:0',
        ]);

        $kelas->update($request->all());
        return back()->with('success', 'Kelas berhasil diupdate!');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return back()->with('success', 'Kelas berhasil dihapus!');
    }
}