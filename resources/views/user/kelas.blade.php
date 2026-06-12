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
              @auth
                <button type="button" class="btn btn-sm text-white w-100"
                  style="background:#1a7a4a;border-radius:8px;"
                  data-bs-toggle="modal"
                  data-bs-target="#modalBooking{{ $k->id_kelas }}">
                  <i class="bi bi-calendar-plus me-1"></i>Booking Sekarang
                </button>
              @else
                <a href="{{ route('login') }}" class="btn btn-sm text-white w-100" style="background:#1a7a4a;border-radius:8px;">
                  <i class="bi bi-box-arrow-in-right me-1"></i>Login untuk Booking
                </a>
              @endauth
            @endif

          </div>
        </div>
      </div>

      {{-- Modal Form Booking --}}
      @auth
      <div class="modal fade" id="modalBooking{{ $k->id_kelas }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header border-0 pb-0">
              <h6 class="modal-title fw-bold">Konfirmasi Booking Kelas</h6>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user.booking') }}" method="POST">
              @csrf
              <input type="hidden" name="id_kelas" value="{{ $k->id_kelas }}">
              <div class="modal-body">

                {{-- Info kelas --}}
                <div class="p-3 mb-3" style="background:#f9fafb;border-radius:12px;">
                  <div class="d-flex align-items-center gap-3 mb-2">
                    <div style="font-size:2rem;color:{{ $color }};line-height:1;">
                      <i class="bi {{ $icon }}"></i>
                    </div>
                    <div>
                      <div style="font-weight:700;font-size:.95rem;">{{ $k->nama_kelas }}</div>
                      <div style="font-size:.78rem;color:#6b7280;">{{ $k->deskripsi ?: 'Kelas fitness profesional.' }}</div>
                    </div>
                  </div>
                  <hr style="margin:.5rem 0;border-color:#e5e7eb;">
                  <div style="font-size:.82rem;color:#6b7280;">
                    <div class="mb-1"><i class="bi bi-calendar3 me-2 text-success"></i>{{ \Carbon\Carbon::parse($k->jadwal)->format('D, d M Y H:i') }}</div>
                    <div class="mb-1"><i class="bi bi-people me-2 text-success"></i>Kuota: {{ $k->kuota }} orang &nbsp;|&nbsp; Sisa: <strong style="color:{{ $sisa <= 5 ? '#dc2626' : '#065f46' }};">{{ $sisa }} tempat</strong></div>
                    <div><i class="bi bi-tag me-2 text-success"></i>Harga: <strong style="color:#1a7a4a;">Rp {{ number_format($k->harga, 0, ',', '.') }}/sesi</strong></div>
                  </div>
                </div>

                {{-- Info pembayaran --}}
                <div class="p-3 mb-3" style="background:#fffbeb;border-radius:10px;border:1px solid #fde68a;">
                  <div style="font-size:.82rem;color:#92400e;">
                    <i class="bi bi-info-circle me-1"></i>
                    Pembayaran dilakukan <strong>langsung di tempat</strong> saat kamu datang ke gym.
                  </div>
                </div>

                {{-- Catatan --}}
                <div class="mb-2">
                  <label class="form-label fw-semibold" style="font-size:.85rem;">
                    Catatan <span style="color:#9ca3af;font-weight:400;">(opsional)</span>
                  </label>
                  <textarea name="catatan" class="form-control" rows="2"
                    style="border-radius:8px;font-size:.85rem;"
                    placeholder="Contoh: saya pemula, ada cedera lutut, dll."></textarea>
                </div>

              </div>
              <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm text-white px-4" style="background:#1a7a4a;border-radius:8px;">
                  <i class="bi bi-calendar-check me-1"></i>Konfirmasi Booking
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

@endsection