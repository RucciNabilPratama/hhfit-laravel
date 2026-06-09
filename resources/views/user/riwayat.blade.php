@extends('user.layouts.app')

@section('title', 'Riwayat')

@section('content')

<div class="mb-4">
  <h5 class="fw-bold mb-1">Riwayat</h5>
  <small class="text-muted">Riwayat transaksi produk & booking kelas</small>
</div>

{{-- Tab --}}
<ul class="nav nav-pills mb-4 gap-2" id="riwayatTab">
  <li class="nav-item">
    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabProduk"
      style="font-size:.83rem;border-radius:8px;">
      <i class="bi bi-bag me-1"></i>Pesanan Produk
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabBooking"
      style="font-size:.83rem;border-radius:8px;">
      <i class="bi bi-calendar-check me-1"></i>Booking Kelas
    </button>
  </li>
</ul>

<div class="tab-content">

  {{-- Tab Produk --}}
  <div class="tab-pane fade show active" id="tabProduk">
    @forelse($transaksis as $t)
    <div class="card mb-3" style="border-radius:14px;">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <div style="font-size:.88rem;font-weight:700;">{{ $t->kode_transaksi }}</div>
            <div style="font-size:.75rem;color:#6b7280;">
              {{ \Carbon\Carbon::parse($t->created_at)->format('d M Y, H:i') }}
            </div>
          </div>
          @php
            $badge = match($t->status) {
              'pending'      => ['background:#fef9c3;color:#854d0e', 'Pending'],
              'dikonfirmasi' => ['background:#dbeafe;color:#1e40af', 'Dikonfirmasi'],
              'selesai'      => ['background:#d1fae5;color:#065f46', 'Selesai'],
              'dibatalkan'   => ['background:#fee2e2;color:#991b1b', 'Dibatalkan'],
              default        => ['background:#f3f4f6;color:#374151', $t->status],
            };
          @endphp
          <span class="badge" style="{{ $badge[0] }}">{{ $badge[1] }}</span>
        </div>

        {{-- Detail produk --}}
        @foreach($t->details as $d)
        <div class="d-flex align-items-center gap-3 mb-2">
          @if($d->produk && $d->produk->foto_produk)
            <img src="{{ asset('storage/' . $d->produk->foto_produk) }}"
              style="width:44px;height:44px;object-fit:cover;border-radius:8px;flex-shrink:0;">
          @else
            <div style="width:44px;height:44px;border-radius:8px;background:#d1fae5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-box-seam" style="color:#1a7a4a;"></i>
            </div>
          @endif
          <div style="flex:1;">
            <div style="font-size:.83rem;font-weight:600;">{{ $d->nama_produk }}</div>
            <div style="font-size:.75rem;color:#6b7280;">
              {{ $d->qty }} × Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}
            </div>
          </div>
          <div style="font-size:.83rem;font-weight:600;color:#1a7a4a;">
            Rp {{ number_format($d->subtotal, 0, ',', '.') }}
          </div>
        </div>
        @endforeach

        <hr class="my-2">
        <div class="d-flex justify-content-between align-items-center">
          <div style="font-size:.78rem;color:#6b7280;">
            @if($t->status === 'pending')
              <i class="bi bi-info-circle me-1"></i>Datang ke toko untuk ambil & bayar
            @elseif($t->status === 'dikonfirmasi')
              <i class="bi bi-check-circle me-1 text-success"></i>Pesanan dikonfirmasi admin
            @elseif($t->status === 'selesai')
              <i class="bi bi-check-circle-fill me-1 text-success"></i>Pesanan selesai
            @elseif($t->status === 'dibatalkan')
              <i class="bi bi-x-circle me-1 text-danger"></i>Pesanan dibatalkan
            @endif
          </div>
          <div style="font-size:.9rem;font-weight:700;color:#1a7a4a;">
            Total: Rp {{ number_format($t->total_harga, 0, ',', '.') }}
          </div>
        </div>
      </div>
    </div>
    @empty
    <div class="text-center py-5">
      <i class="bi bi-bag" style="font-size:3rem;color:#d1fae5;display:block;margin-bottom:1rem;"></i>
      <p class="text-muted">Belum ada pesanan produk.</p>
      <a href="{{ route('user.produk') }}" class="btn btn-sm text-white" style="background:#1a7a4a;border-radius:8px;">
        Lihat Produk
      </a>
    </div>
    @endforelse
  </div>

  {{-- Tab Booking --}}
  <div class="tab-pane fade" id="tabBooking">
    @forelse($bookings as $b)
    <div class="card mb-3" style="border-radius:14px;">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div style="font-size:.88rem;font-weight:700;">{{ $b->kelas->nama_kelas }}</div>
            <div style="font-size:.75rem;color:#6b7280;">
              <i class="bi bi-calendar3 me-1"></i>
              {{ \Carbon\Carbon::parse($b->kelas->jadwal)->format('d M Y, H:i') }}
            </div>
            <div style="font-size:.75rem;color:#6b7280;margin-top:2px;">
              <i class="bi bi-clock me-1"></i>Booking:
              {{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y, H:i') }}
            </div>
          </div>
          <div class="text-end">
            {{-- Status Booking --}}
            @php
              $bs = match($b->status) {
                'booked'  => ['background:#dbeafe;color:#1e40af', 'Booked'],
                'selesai' => ['background:#d1fae5;color:#065f46', 'Selesai'],
                'cancel'  => ['background:#fee2e2;color:#991b1b', 'Cancel'],
                default   => ['background:#f3f4f6;color:#374151', $b->status],
              };
            @endphp
            <span class="badge mb-1" style="{{ $bs[0] }}">{{ $bs[1] }}</span>
            <br>
            {{-- Absensi --}}
            @php
              $ab = match($b->absensi) {
                'hadir'       => ['background:#d1fae5;color:#065f46', 'Hadir'],
                'tidak_hadir' => ['background:#fee2e2;color:#991b1b', 'Tidak Hadir'],
                default       => ['background:#f3f4f6;color:#6b7280', 'Belum Absen'],
              };
            @endphp
            <span class="badge" style="{{ $ab[0] }}">{{ $ab[1] }}</span>
          </div>
        </div>

        @if($b->nominal_bayar)
        <div class="mt-2 p-2" style="background:#f0fdf4;border-radius:8px;font-size:.78rem;color:#065f46;">
          <i class="bi bi-cash me-1"></i>
          Bayar: Rp {{ number_format($b->nominal_bayar, 0, ',', '.') }}
          ({{ $b->metode_bayar }})
        </div>
        @endif

        @if($b->status === 'booked' && $b->absensi === 'belum')
        <div class="mt-2" style="font-size:.75rem;color:#6b7280;font-style:italic;">
          <i class="bi bi-info-circle me-1"></i>Datang tepat waktu & bayar di tempat
        </div>
        @endif
      </div>
    </div>
    @empty
    <div class="text-center py-5">
      <i class="bi bi-calendar" style="font-size:3rem;color:#d1fae5;display:block;margin-bottom:1rem;"></i>
      <p class="text-muted">Belum ada booking kelas.</p>
      <a href="{{ route('user.kelas') }}" class="btn btn-sm text-white" style="background:#1a7a4a;border-radius:8px;">
        Lihat Kelas
      </a>
    </div>
    @endforelse
  </div>

</div>

@endsection