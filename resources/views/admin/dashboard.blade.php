@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- Stats Row 1 --}}
<div class="row g-3 mb-3">
  @php
  $stats = [
    ['Total Member',        $totalMember,           'people-fill',          '#1a7a4a', '#e8f5ee'],
    ['Booking Hari Ini',    $bookingHari,            'calendar-check-fill',  '#2563eb', '#eff6ff'],
    ['Pendapatan Diterima', 'Rp '.number_format($pendapatan,0,',','.'), 'cash-stack', '#d97706', '#fef9ee'],
    ['Kelas Tersedia',      $kelasAktif,             'collection-fill',      '#7c3aed', '#f5f3ff'],
  ];
  @endphp
  @foreach($stats as $s)
  <div class="col-6 col-xl-3">
    <div class="card stat-card h-100">
      <div class="card-body d-flex align-items-center gap-3 p-3">
        <div style="width:46px;height:46px;border-radius:12px;background:{{ $s[4] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="bi bi-{{ $s[2] }}" style="font-size:1.35rem;color:{{ $s[3] }}"></i>
        </div>
        <div>
          <div style="font-size:.72rem;color:#6b7280;font-weight:500;">{{ $s[0] }}</div>
          <div style="font-size:1.2rem;font-weight:800;color:#111827;">{{ $s[1] }}</div>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

{{-- Stats Row 2 --}}
<div class="row g-3 mb-4">
  @php
  $stats2 = [
    ['Total Produk',        $totalProduk,   'box-seam',             '#0f766e', '#ecfdf5'],
    ['Produk Aktif',        $produkAktif,   'check-circle',         '#16a34a', '#dcfce7'],
    ['Stok Habis',          $stokHabis,     'exclamation-triangle', '#dc2626', '#fef2f2'],
    ['Menunggu Verifikasi', $menungguVerif, 'clock-history',        '#d97706', '#fef3c7'],
    ['Konsultasi Baru',     $pendingKonsul, 'chat-dots-fill',       '#0891b2', '#ecfeff'],
  ];
  @endphp
  @foreach($stats2 as $s)
  <div class="col-6 col-lg-4 col-xxl-2">
    <div class="card stat-card h-100 {{ ($s[0] === 'Menunggu Verifikasi' && $s[1] > 0) ? 'border border-warning' : '' }}">
      <div class="card-body d-flex align-items-center gap-3 p-3">
        <div style="width:44px;height:44px;border-radius:12px;background:{{ $s[4] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="bi bi-{{ $s[2] }}" style="font-size:1.2rem;color:{{ $s[3] }}"></i>
        </div>
        <div>
          <div style="font-size:.7rem;color:#6b7280;font-weight:500;">{{ $s[0] }}</div>
          <div style="font-size:1.2rem;font-weight:800;color:#111827;">{{ $s[1] }}</div>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

<div class="row g-4">
  {{-- Pembayaran Menunggu --}}
  <div class="col-lg-5">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-header bg-white border-0 pt-3 pb-0 px-4 d-flex justify-content-between">
        <h6 class="fw-bold mb-0">⏳ Menunggu Verifikasi</h6>
        <a href="#" class="btn btn-sm" style="background:#fef3c7;color:#92400e;border-radius:8px;font-size:.75rem;">Lihat Semua</a>
      </div>
      <div class="card-body px-4 pb-4">
        @forelse($pembayaranMenunggu as $p)
        <div class="d-flex align-items-center justify-content-between py-2" style="border-bottom:1px solid #f3f4f6;">
          <div>
            <div style="font-size:.83rem;font-weight:600;">{{ $p->booking->member->user->name }}</div>
            <div style="font-size:.73rem;color:#6b7280;">{{ $p->booking->kelas->nama_kelas }} · Rp {{ number_format($p->jumlah,0,',','.') }}</div>
          </div>
          <a href="#" class="btn btn-sm" style="background:#fef3c7;color:#92400e;border-radius:7px;font-size:.72rem;">Verifikasi</a>
        </div>
        @empty
        <div class="text-center py-3 text-muted" style="font-size:.83rem;">Tidak ada pembayaran menunggu</div>
        @endforelse
      </div>
    </div>
  </div>

  {{-- Booking Terbaru --}}
  <div class="col-lg-7">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-header bg-white border-0 pt-3 pb-0 px-4 d-flex justify-content-between">
        <h6 class="fw-bold mb-0">📋 Booking Terbaru</h6>
        <a href="#" class="btn btn-sm" style="background:#e8f5ee;color:#1a7a4a;border-radius:8px;font-size:.75rem;">Lihat Semua</a>
      </div>
      <div class="card-body px-4 pb-4">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th>Member</th>
                <th>Kelas</th>
                <th>Tanggal</th>
                <th>Pembayaran</th>
              </tr>
            </thead>
            <tbody>
              @forelse($bookingTerbaru as $b)
              @php
                $statusBayar = optional($b->pembayaran)->status ?? 'belum';
                $map = [
                  'diterima'            => ['#d1fae5','#065f46','✔ Diterima'],
                  'menunggu_verifikasi' => ['#fef3c7','#92400e','⏳ Verifikasi'],
                  'ditolak'             => ['#fee2e2','#991b1b','✘ Ditolak'],
                  'belum'               => ['#f3f4f6','#6b7280','Belum Bayar'],
                ];
                $s = $map[$statusBayar] ?? ['#f3f4f6','#9ca3af','—'];
              @endphp
              <tr>
                <td><strong>{{ $b->member->user->name }}</strong></td>
                <td style="font-size:.78rem;">{{ $b->kelas->nama_kelas }}</td>
                <td style="font-size:.75rem;">{{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') }}</td>
                <td>
                  <span class="badge" style="background:{{ $s[0] }};color:{{ $s[1] }};">{{ $s[2] }}</span>
                </td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center text-muted py-3">Belum ada booking</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection