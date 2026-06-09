@extends('user.layouts.app')

@section('title', 'Keranjang')

@section('content')

<div class="mb-4">
  <h5 class="fw-bold mb-1">Keranjang Belanja</h5>
  <small class="text-muted">Pesan sekarang, ambil & bayar di toko</small>
</div>

@if(empty($produks))
  <div class="text-center py-5">
    <i class="bi bi-cart3" style="font-size:3rem;color:#d1fae5;display:block;margin-bottom:1rem;"></i>
    <p class="text-muted mb-3">Keranjang masih kosong.</p>
    <a href="{{ route('user.produk') }}" class="btn btn-sm text-white" style="background:#1a7a4a;border-radius:8px;">
      <i class="bi bi-box-seam me-1"></i>Lihat Produk
    </a>
  </div>
@else
  <div class="row g-4">
    {{-- List Produk --}}
    <div class="col-lg-8">
      <div class="card" style="border-radius:14px;">
        <div class="card-body p-0">
          @foreach($produks as $item)
          <div class="d-flex align-items-center gap-3 p-3" style="border-bottom:1px solid #f3f4f6;">
            {{-- Foto --}}
            @if($item['foto_produk'])
              <img src="{{ asset('storage/' . $item['foto_produk']) }}"
                style="width:60px;height:60px;object-fit:cover;border-radius:10px;flex-shrink:0;">
            @else
              <div style="width:60px;height:60px;border-radius:10px;background:#d1fae5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-box-seam" style="color:#1a7a4a;font-size:1.3rem;"></i>
              </div>
            @endif

            {{-- Info --}}
            <div class="flex-1" style="flex:1;">
              <div style="font-size:.88rem;font-weight:600;">{{ $item['nama_produk'] }}</div>
              <div style="font-size:.8rem;color:#6b7280;">
                Rp {{ number_format($item['harga'], 0, ',', '.') }} × {{ $item['qty'] }}
              </div>
            </div>

            {{-- Subtotal --}}
            <div style="font-size:.9rem;font-weight:700;color:#1a7a4a;white-space:nowrap;">
              Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
            </div>

            {{-- Hapus --}}
            <form action="{{ route('user.keranjang.hapus', $item['id_produk']) }}" method="POST">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm" style="background:#fef2f2;color:#dc2626;border-radius:8px;"
                onclick="return confirm('Hapus produk ini dari keranjang?')">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Summary --}}
    <div class="col-lg-4">
      <div class="card" style="border-radius:14px;">
        <div class="card-body">
          <h6 class="fw-bold mb-3">Ringkasan Pesanan</h6>

          <div class="d-flex justify-content-between mb-2" style="font-size:.85rem;">
            <span class="text-muted">Subtotal</span>
            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
          </div>
          <div class="d-flex justify-content-between mb-3" style="font-size:.85rem;">
            <span class="text-muted">Pembayaran</span>
            <span style="color:#1a7a4a;font-weight:600;">Bayar di Toko</span>
          </div>
          <hr>
          <div class="d-flex justify-content-between mb-4" style="font-size:1rem;font-weight:700;">
            <span>Total</span>
            <span style="color:#1a7a4a;">Rp {{ number_format($total, 0, ',', '.') }}</span>
          </div>

          <div class="p-3 mb-3" style="background:#f0fdf4;border-radius:10px;border:1px solid #d1fae5;">
            <div style="font-size:.78rem;color:#065f46;">
              <i class="bi bi-info-circle me-1"></i>
              Pesanan akan disiapkan. Datang ke toko untuk mengambil & membayar.
            </div>
          </div>

          <form action="{{ route('user.checkout') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label class="form-label" style="font-size:.83rem;">Catatan (opsional)</label>
              <textarea name="catatan" class="form-control form-control-sm" rows="2"
                placeholder="Misal: minta dikemas rapi..."></textarea>
            </div>
            <button type="submit" class="btn text-white w-100" style="background:#1a7a4a;border-radius:10px;"
              onclick="return confirm('Konfirmasi pesanan?')">
              <i class="bi bi-bag-check me-1"></i>Buat Pesanan
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endif

@endsection