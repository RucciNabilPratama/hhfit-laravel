<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Member;
use App\Models\Produk;
use App\Models\Booking;
use App\Models\Transaksi;
use App\Models\Konsultasi;
use App\Models\Progres;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private function getMember()
    {
        $member = auth()->user()->member;
        if (!$member) {
            abort(403, 'Data member tidak ditemukan. Silakan hubungi admin.');
        }
        return $member;
    }

    // ── Home (PUBLIC) ──────────────────────────────────────
    public function index()
    {
        $member       = auth()->check() ? auth()->user()->member : null;
        $total_member = Member::where('status', 'aktif')->count();
        $total_kelas  = Kelas::count();
        $kelas_list   = Kelas::withCount(['bookings as booked_count' => function($q) {
            $q->where('status', '!=', 'cancel');
        }])->orderBy('jadwal')->get();

        return view('user.index', compact('member', 'total_member', 'total_kelas', 'kelas_list'));
    }

    // ── Produk (PUBLIC) ───────────────────────────────────
    public function produk()
    {
        $produks = Produk::where('status_produk', 'aktif')->orderBy('nama_produk')->get();
        return view('user.produk', compact('produks'));
    }

    // ── Kelas (PUBLIC) ────────────────────────────────────
    public function kelas()
    {
        $kelas_list = Kelas::withCount(['bookings as booked_count' => function($q) {
            $q->where('status', '!=', 'cancel');
        }])->orderBy('jadwal')->get();

        return view('user.kelas', compact('kelas_list'));
    }

    // ── Booking Kelas ─────────────────────────────────────
    public function booking(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|exists:kelas,id_kelas',
        ]);

        $member = $this->getMember();
        $kelas  = Kelas::findOrFail($request->id_kelas);

        $sudahBooking = Booking::where('id_member', $member->id_member)
                               ->where('id_kelas', $request->id_kelas)
                               ->whereIn('status', ['booked'])
                               ->exists();

        if ($sudahBooking) {
            return back()->with('error', 'Kamu sudah booking kelas ini!');
        }

        $booked = Booking::where('id_kelas', $request->id_kelas)
                         ->where('status', '!=', 'cancel')
                         ->count();

        if ($booked >= $kelas->kuota) {
            return back()->with('error', 'Maaf, kuota kelas sudah penuh!');
        }

        Booking::create([
            'id_member'       => $member->id_member,
            'id_kelas'        => $request->id_kelas,
            'tanggal_booking' => now(),
            'status'          => 'booked',
            'absensi'         => 'belum',
            'catatan'         => $request->catatan,
        ]);

        // Notifikasi untuk user
        Notifikasi::buatUntukUser(
            auth()->id(),
            'Booking Berhasil! 🎉',
            'Booking kelas ' . $kelas->nama_kelas . ' pada ' . \Carbon\Carbon::parse($kelas->jadwal)->format('d M Y H:i') . ' berhasil. Bayar saat datang ya!',
            'success'
        );

        // Notifikasi untuk admin
        Notifikasi::buatUntukAdmin(
            'Booking Baru',
            auth()->user()->name . ' melakukan booking kelas ' . $kelas->nama_kelas . ' pada ' . \Carbon\Carbon::parse($kelas->jadwal)->format('d M Y H:i'),
            'info'
        );

        return back()->with('success', 'Booking berhasil! Datang tepat waktu ya 😊');
    }

    // ── Keranjang ─────────────────────────────────────────
    public function keranjang()
    {
        $cart    = session('cart', []);
        $produks = [];
        $total   = 0;

        foreach ($cart as $id => $item) {
            $produks[] = $item;
            $total    += $item['subtotal'];
        }

        return view('user.keranjang', compact('produks', 'total'));
    }

    public function tambahKeranjang(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:produk,id',
            'qty'       => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->id_produk);
        $cart   = session('cart', []);

        if (isset($cart[$produk->id])) {
            $cart[$produk->id]['qty']      += $request->qty;
            $cart[$produk->id]['subtotal']  = $cart[$produk->id]['qty'] * $produk->harga;
        } else {
            $cart[$produk->id] = [
                'id_produk'   => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'harga'       => $produk->harga,
                'foto_produk' => $produk->foto_produk,
                'qty'         => $request->qty,
                'subtotal'    => $produk->harga * $request->qty,
            ];
        }

        session(['cart' => $cart]);
        return back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function hapusKeranjang($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return back()->with('success', 'Produk dihapus dari keranjang!');
    }

    // ── Checkout ──────────────────────────────────────────
    public function checkout(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.keranjang')->with('error', 'Keranjang kosong!');
        }

        $member = $this->getMember();
        $total  = array_sum(array_column($cart, 'subtotal'));

        $transaksi = Transaksi::create([
            'id_member'      => $member->id_member,
            'kode_transaksi' => 'TRX-' . strtoupper(uniqid()),
            'total_harga'    => $total,
            'status'         => 'pending',
            'catatan'        => $request->catatan,
        ]);

        foreach ($cart as $item) {
            $transaksi->details()->create([
                'id_produk'    => $item['id_produk'],
                'nama_produk'  => $item['nama_produk'],
                'harga_satuan' => $item['harga'],
                'qty'          => $item['qty'],
                'subtotal'     => $item['subtotal'],
            ]);

            Produk::where('id', $item['id_produk'])->decrement('stok', $item['qty']);
        }

        // Notifikasi untuk user
        Notifikasi::buatUntukUser(
            auth()->id(),
            'Pesanan Berhasil Dibuat! 🛍️',
            'Pesanan ' . $transaksi->kode_transaksi . ' senilai Rp ' . number_format($total, 0, ',', '.') . ' berhasil dibuat. Ambil & bayar langsung di toko ya!',
            'success'
        );

        // Notifikasi untuk admin
        Notifikasi::buatUntukAdmin(
            'Pesanan Baru',
            auth()->user()->name . ' membuat pesanan ' . $transaksi->kode_transaksi . ' senilai Rp ' . number_format($total, 0, ',', '.'),
            'info'
        );

        session()->forget('cart');

        return redirect()->route('user.riwayat')->with('success', 'Pesanan berhasil dibuat! Datang ke toko untuk mengambil & membayar.');
    }

    // ── Konsultasi ────────────────────────────────────────
    public function konsultasi()
    {
        $member      = $this->getMember();
        $konsultasis = Konsultasi::where('id_member', $member->id_member)
                                 ->orderBy('created_at', 'desc')
                                 ->get();

        return view('user.konsultasi', compact('konsultasis'));
    }

    public function kirimKonsultasi(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:200',
            'pesan' => 'required|string',
        ]);

        $member = $this->getMember();

        Konsultasi::create([
            'id_member' => $member->id_member,
            'subjek'    => $request->judul,
            'pesan'     => $request->pesan,
            'status'    => 'pending',
        ]);

        // Notifikasi untuk admin
        Notifikasi::buatUntukAdmin(
            'Konsultasi Baru',
            auth()->user()->name . ' mengirim konsultasi baru: ' . $request->judul,
            'info'
        );

        return back()->with('success', 'Konsultasi berhasil dikirim!');
    }

    // ── Riwayat ───────────────────────────────────────────
    public function riwayat()
    {
        $member     = $this->getMember();
        $transaksis = Transaksi::with('details.produk')
                               ->where('id_member', $member->id_member)
                               ->orderBy('created_at', 'desc')
                               ->get();
        $bookings   = Booking::with('kelas')
                             ->where('id_member', $member->id_member)
                             ->orderBy('tanggal_booking', 'desc')
                             ->get();

        return view('user.riwayat', compact('transaksis', 'bookings'));
    }

    // ── Profil ────────────────────────────────────────────
    public function profil()
    {
        $member = $this->getMember();
        return view('user.profil', compact('member'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = auth()->user();
        $user->update(['name' => $request->name]);

        if ($request->filled('password')) {
            $user->update(['password' => bcrypt($request->password)]);
        }

        $user->member->update([
            'no_hp'  => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Profil berhasil diupdate!');
    }

    // ── Progres ───────────────────────────────────────────
    public function progres()
    {
        $member  = $this->getMember();
        $progres = Progres::where('id_member', $member->id_member)
                          ->orderBy('tanggal', 'desc')
                          ->get();

        return view('user.progres', compact('progres'));
    }

    public function tambahProgres(Request $request)
    {
        $request->validate([
            'tanggal'      => 'required|date',
            'berat_badan'  => 'required|numeric|min:1|max:300',
            'tinggi_badan' => 'required|numeric|min:50|max:250',
            'catatan'      => 'nullable|string|max:500',
        ]);

        $member = $this->getMember();

        Progres::create([
            'id_member'    => $member->id_member,
            'tanggal'      => $request->tanggal,
            'berat_badan'  => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'catatan'      => $request->catatan,
            'created_at'   => now(),
        ]);

        return back()->with('success', 'Data progress berhasil ditambahkan!');
    }

    public function hapusProgres(Progres $progres)
    {
        $member = $this->getMember();

        if ($progres->id_member !== $member->id_member) {
            abort(403);
        }

        $progres->delete();
        return back()->with('success', 'Data progress berhasil dihapus!');
    }
}