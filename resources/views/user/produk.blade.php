@extends('user.layouts.app')

@section('title', 'Produk')

@section('content')

<div class="mb-4">
  <h5 class="fw-bold mb-1">Produk Herbalife</h5>
  <small class="text-muted">Pesan sekarang, ambil & bayar di toko</small>
</div>

@if($produks->isEmpty())
  <div class="text-center py-5">
    <i class="bi bi-box-seam" style="font-size:3rem;color:#d1fae5;display:block;margin-bottom:1rem;"></i>
    <p class="text-muted">Belum ada produk tersedia.</p>
  </div>
@else
  <div class="row g-4">
    @foreach($produks as $p)
    <div class="col-md-6 col-lg-4">
      <div class="card h-100" style="border-radius:16px;border:1px solid #e5e7eb;transition:all .3s;">
        {{-- Foto --}}
        @if($p->foto_produk)
          <img src="{{ asset('storage/' . $p->foto_produk) }}" alt="{{ $p->nama_produk }}"
            style="width:100%;height:200px;object-fit:cover;border-radius:16px 16px 0 0;">
        @else
          <div style="width:100%;height:200px;background:linear-gradient(135deg,#d1fae5,#a7f3d0);border-radius:16px 16px 0 0;display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-box-seam" style="font-size:3rem;color:#1a7a4a;"></i>
          </div>
        @endif

        <div class="card-body d-flex flex-column">
          <div class="mb-1">
            <span style="font-size:.72rem;background:#d1fae5;color:#065f46;padding:2px 8px;border-radius:20px;font-weight:600;">
              {{ $p->kategori_produk }}
            </span>
          </div>
          <h6 class="fw-bold mt-2 mb-1" style="font-size:.9rem;">{{ $p->nama_produk }}</h6>
          @if($p->deskripsi)
            <p style="font-size:.8rem;color:#6b7280;flex:1;">{{ Str::limit($p->deskripsi, 80) }}</p>
          @endif

          <div class="d-flex align-items-center justify-content-between mt-2 mb-3">
            <span style="font-size:1rem;font-weight:700;color:#1a7a4a;">
              Rp {{ number_format($p->harga, 0, ',', '.') }}
            </span>
            <span style="font-size:.75rem;color:{{ $p->stok <= 5 ? '#dc2626' : '#6b7280' }};">
              Stok: {{ $p->stok }}
            </span>
          </div>

          @if($p->stok > 0)
            <form action="{{ route('user.keranjang.tambah') }}" method="POST">
              @csrf
              <input type="hidden" name="id_produk" value="{{ $p->id }}">
              <div class="d-flex gap-2">
                <input type="number" name="qty" value="1" min="1" max="{{ $p->stok }}"
                  class="form-control form-control-sm" style="width:70px;">
                <button type="submit" class="btn btn-sm text-white flex-1 w-100" style="background:#1a7a4a;border-radius:8px;">
                  <i class="bi bi-cart-plus me-1"></i>Tambah
                </button>
              </div>
            </form>
          @else
            <button class="btn btn-sm w-100" style="background:#f3f4f6;color:#9ca3af;border-radius:8px;" disabled>
              Stok Habis
            </button>
          @endif
        </div>
      </div>
    </div>
    @endforeach
  </div>
@endif

@endsection