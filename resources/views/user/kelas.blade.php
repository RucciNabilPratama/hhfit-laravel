@extends('user.layouts.app')

@section('title', 'Kelas Fitness')

@section('content')

<div class="mb-4">
  <h5 class="fw-bold mb-1">Kelas Fitness</h5>
  <small class="text-muted">Pilih kelas dan booking sekarang, bayar saat datang</small>
</div>

@if($kelas_list->isEmpty())
  <div class="text-center py-5">
    <i class="bi bi-calendar-x" style="font-size:3rem;color:#d1fae5;display:block;margin-bottom:1rem;"></i>
    <p class="text-muted">Belum ada kelas tersedia.</p>
  </div>
@else
  <div class="row g-4">
    @php
      $icons  = ['bi-person-arms-up','bi-activity','bi-trophy','bi-heart-pulse','bi-people','bi-lightning','bi-bicycle','bi-water'];
      $colors = ['#1a7a4a','#0d5c34','#27ae60','#1a7a4a','#0d5c34','#27ae60','#1a7a4a','#0d5c34'];
    @endphp

    @foreach($kelas_list as $i => $k)
      @php
        $icon  = $icons[$i % count($icons)];
        $color = $colors[$i % count($colors)];
        $sisa  = $k->kuota - $k->booked_count;
        $pct   = $k->kuota > 0 ? round(($k->booked_count / $k->kuota) * 100) : 0;
        $penuh = $sisa <= 0;
      @endphp
      <div class="col-md-6 col-lg-4">
        <div class="card h-100" style="border-radius:16px;border:1px solid #e5e7eb;">
          <div class="card-body d-flex flex-column">

            <div class="d-flex align-items-start justify-content-between mb-3">
              <div style="font-size:2.2rem;color:{{ $color }};line-height:1;">
                <i class="bi {{ $icon }}"></i>
              </div>
              @if($penuh)
                <span class="badge" style="background:#fee2e2;color:#991b1b;">PENUH</span>
              @elseif($sisa <= 5)
                <span class="badge" style="background:#fef9c3;color:#854d0e;">{{ $sisa }} Sisa</span>
              @else
                <span class="badge" style="background:#d1fae5;color:#065f46;">{{ $sisa }} Sisa</span>
              @endif
            </div>

            <h6 class="fw-bold mb-1">{{ $k->nama_kelas }}</h6>
            <p style="font-size:.8rem;color:#6b7280;flex:1;">{{ $k->deskripsi ?: 'Kelas fitness profesional bersama trainer berpengalaman.' }}</p>

            <div class="mb-3" style="font-size:.8rem;color:#6b7280;">
              <div class="mb-1"><i class="bi bi-calendar3 me-1 text-success"></i>
                {{ \Carbon\Carbon::parse($k->jadwal)->format('D, d M Y H:i') }}
              </div>
              <div class="mb-1"><i class="bi bi-people me-1 text-success"></i>Kuota: {{ $k->kuota }} orang</div>
              <div style="color:#1a7a4a;font-weight:700;font-size:.88rem;">
                <i class="bi bi-tag me-1"></i>Rp {{ number_format($k->harga, 0, ',', '.') }}/sesi
              </div>
            </div>

            {{-- Progress kuota --}}
            <div style="height:6px;border-radius:3px;background:#e9ecef;margin-bottom:1rem;">
              <div style="height:100%;border-radius:3px;width:{{ $pct }}%;background:{{ $pct >= 90 ? '#dc2626' : ($pct >= 60 ? '#f59e0b' : '#1a7a4a') }};transition:width 1s;"></div>
            </div>

            @if($penuh)
              <button class="btn btn-sm w-100" style="background:#f3f4f6;color:#9ca3af;border-radius:8px;" disabled>
                Kelas Penuh
              </button>
            @else
              <form action="{{ route('user.booking') }}" method="POST">
                @csrf
                <input type="hidden" name="id_kelas" value="{{ $k->id_kelas }}">
                <button type="submit" class="btn btn-sm text-white w-100" style="background:#1a7a4a;border-radius:8px;">
                  <i class="bi bi-calendar-plus me-1"></i>Booking Sekarang
                </button>
              </form>
            @endif

          </div>
        </div>
      </div>
    @endforeach
  </div>
@endif

@endsection