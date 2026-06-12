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
            {{-- Stok dengan warna menonjol --}}
            @if($p->stok == 0)
              <span style="font-size:.75rem;background:#fee2e2;color:#dc2626;padding:2px 8px;border-radius:20px;font-weight:600;">
                Stok Habis
              </span>
            @elseif($p->stok <= 5)
              <span style="font-size:.75rem;background:#fef9c3;color:#854d0e;padding:2px 8px;border-radius:20px;font-weight:600;">
                Sisa {{ $p->stok }} lagi!
              </span>
            @else
              <span style="font-size:.75rem;background:#d1fae5;color:#065f46;padding:2px 8px;border-radius:20px;font-weight:600;">
                Stok: {{ $p->stok }}
              </span>
            @endif
          </div>

          @if($p->stok > 0)
            @auth
              {{-- Tombol buka modal pesan --}}
              <button type="button" class="btn btn-sm text-white w-100"
                style="background:#1a7a4a;border-radius:8px;"
                data-bs-toggle="modal"
                data-bs-target="#modalPesan{{ $p->id }}">
                <i class="bi bi-cart-plus me-1"></i>Pesan Sekarang
              </button>
            @else
              <a href="{{ route('login') }}" class="btn btn-sm text-white w-100" style="background:#1a7a4a;border-radius:8px;">
                <i class="bi bi-box-arrow-in-right me-1"></i>Login untuk Pesan
              </a>
            @endauth
          @else
            <button class="btn btn-sm w-100" style="background:#f3f4f6;color:#9ca3af;border-radius:8px;" disabled>
              Stok Habis
            </button>
          @endif
        </div>
      </div>
    </div>

    {{-- Modal Form Pemesanan --}}
    @auth
    <div class="modal fade" id="modalPesan{{ $p->id }}" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;">
          <div class="modal-header border-0 pb-0">
            <h6 class="modal-title fw-bold">Form Pemesanan</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <form action="{{ route('user.keranjang.tambah') }}" method="POST">
            @csrf
            <input type="hidden" name="id_produk" value="{{ $p->id }}">
            <div class="modal-body">

              {{-- Info produk --}}
              <div class="d-flex gap-3 mb-4 p-3" style="background:#f9fafb;border-radius:12px;">
                @if($p->foto_produk)
                  <img src="{{ asset('storage/' . $p->foto_produk) }}" alt="{{ $p->nama_produk }}"
                    style="width:70px;height:70px;object-fit:cover;border-radius:10px;flex-shrink:0;">
                @else
                  <div style="width:70px;height:70px;background:#d1fae5;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-box-seam" style="font-size:1.8rem;color:#1a7a4a;"></i>
                  </div>
                @endif
                <div>
                  <div style="font-weight:600;font-size:.9rem;">{{ $p->nama_produk }}</div>
                  <div style="font-size:.8rem;color:#6b7280;">{{ $p->kategori_produk }}</div>
                  <div style="font-size:1rem;font-weight:700;color:#1a7a4a;margin-top:4px;">
                    Rp {{ number_format($p->harga, 0, ',', '.') }}
                  </div>
                </div>
              </div>

              {{-- Stok tersedia --}}
              <div class="mb-3 p-2 text-center" style="background:#d1fae5;border-radius:8px;">
                <small style="color:#065f46;font-weight:600;">
                  <i class="bi bi-box-seam me-1"></i>Stok tersedia: <strong>{{ $p->stok }} unit</strong>
                </small>
              </div>

              {{-- Input jumlah --}}
              <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:.85rem;">Jumlah Pesanan</label>
                <div class="d-flex align-items-center gap-2">
                  <button type="button" class="btn btn-sm" style="background:#f3f4f6;border-radius:8px;width:36px;"
                    onclick="changeQty('qty{{ $p->id }}', -1, {{ $p->stok }})">
                    <i class="bi bi-dash"></i>
                  </button>
                  <input type="number" id="qty{{ $p->id }}" name="qty"
                    value="1" min="1" max="{{ $p->stok }}"
                    class="form-control text-center"
                    style="width:80px;border-radius:8px;"
                    readonly>
                  <button type="button" class="btn btn-sm" style="background:#f3f4f6;border-radius:8px;width:36px;"
                    onclick="changeQty('qty{{ $p->id }}', 1, {{ $p->stok }})">
                    <i class="bi bi-plus"></i>
                  </button>
                </div>
              </div>

              {{-- Total harga --}}
              <div class="p-3" style="background:#f0fdf4;border-radius:10px;border:1px solid #bbf7d0;">
                <div class="d-flex justify-content-between align-items-center">
                  <span style="font-size:.85rem;color:#6b7280;">Total Harga</span>
                  <span id="total{{ $p->id }}" style="font-size:1.05rem;font-weight:700;color:#1a7a4a;">
                    Rp {{ number_format($p->harga, 0, ',', '.') }}
                  </span>
                </div>
              </div>

            </div>
            <div class="modal-footer border-0 pt-0">
              <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-sm text-white px-4" style="background:#1a7a4a;border-radius:8px;">
                <i class="bi bi-cart-plus me-1"></i>Tambah ke Keranjang
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    @endauth

    @endforeach
  </div>
@endif

<script>
const hargaProduk = {
  @foreach($produks as $p)
    '{{ $p->id }}': {{ $p->harga }},
  @endforeach
};

function changeQty(inputId, delta, maxStok) {
  const input = document.getElementById(inputId);
  let val = parseInt(input.value) + delta;
  if (val < 1) val = 1;
  if (val > maxStok) val = maxStok;
  input.value = val;

  // Update total
  const produkId = inputId.replace('qty', '');
  const harga = hargaProduk[produkId];
  const totalEl = document.getElementById('total' + produkId);
  if (totalEl) {
    totalEl.textContent = 'Rp ' + (harga * val).toLocaleString('id-ID');
  }
}
</script>

@endsection