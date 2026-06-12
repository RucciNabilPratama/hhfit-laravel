@extends('user.layouts.app')

@section('title', 'Progress Saya')

@section('content')

<div class="mb-4">
  <h5 class="fw-bold mb-1">Progress Saya</h5>
  <small class="text-muted">Pantau perkembangan fisik kamu dari waktu ke waktu</small>
</div>

<div class="row g-4">

  {{-- Form Tambah Progress --}}
  <div class="col-lg-4">
    <div class="card" style="border-radius:14px;">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Catat Progress Baru</h6>
        <form action="{{ route('user.progres.tambah') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label" style="font-size:.83rem;font-weight:500;">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label" style="font-size:.83rem;font-weight:500;">Berat Badan (kg)</label>
            <input type="number" name="berat_badan" class="form-control" step="0.1" min="1" max="300"
              placeholder="Contoh: 65.5" required>
          </div>
          <div class="mb-3">
            <label class="form-label" style="font-size:.83rem;font-weight:500;">Tinggi Badan (cm)</label>
            <input type="number" name="tinggi_badan" class="form-control" step="0.1" min="50" max="250"
              placeholder="Contoh: 170" required>
          </div>
          <div class="mb-3">
            <label class="form-label" style="font-size:.83rem;font-weight:500;">Catatan (opsional)</label>
            <textarea name="catatan" class="form-control" rows="3"
              placeholder="Misal: sudah mulai terasa lebih ringan..."></textarea>
          </div>
          <button type="submit" class="btn text-white w-100" style="background:#1a7a4a;border-radius:10px;">
            <i class="bi bi-plus-lg me-1"></i>Simpan Progress
          </button>
        </form>
      </div>
    </div>

    {{-- BMI Info --}}
    @if($progres->count() > 0)
    @php
      $latest = $progres->first();
      $bmi    = $latest->berat_badan / (($latest->tinggi_badan / 100) ** 2);
      $bmiLabel = $bmi < 18.5 ? ['Kurus', '#854d0e', '#fef9c3'] :
                 ($bmi < 25   ? ['Normal', '#065f46', '#d1fae5'] :
                 ($bmi < 30   ? ['Gemuk', '#854d0e', '#fef9c3'] :
                                ['Obesitas', '#991b1b', '#fee2e2']));
    @endphp
    <div class="card mt-3" style="border-radius:14px;">
      <div class="card-body text-center">
        <div style="font-size:.8rem;color:#6b7280;margin-bottom:.5rem;">BMI Terkini</div>
        <div style="font-size:2rem;font-weight:700;color:#1a7a4a;">{{ number_format($bmi, 1) }}</div>
        <span class="badge" style="background:{{ $bmiLabel[2] }};color:{{ $bmiLabel[1] }};">
          {{ $bmiLabel[0] }}
        </span>
        <div style="font-size:.75rem;color:#6b7280;margin-top:.5rem;">
          {{ $latest->berat_badan }} kg · {{ $latest->tinggi_badan }} cm
        </div>
      </div>
    </div>
    @endif
  </div>

  {{-- Riwayat Progress --}}
  <div class="col-lg-8">
    <h6 class="fw-bold mb-3">Riwayat Progress</h6>

    @forelse($progres as $i => $p)
    <div class="card mb-3" style="border-radius:14px;">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div class="d-flex align-items-center gap-3">
            <div style="width:42px;height:42px;border-radius:10px;background:#d1fae5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-activity" style="color:#1a7a4a;font-size:1.1rem;"></i>
            </div>
            <div>
              <div style="font-size:.88rem;font-weight:600;">
                {{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}
              </div>
              <div style="font-size:.8rem;color:#6b7280;">
                <i class="bi bi-speedometer2 me-1"></i>{{ $p->berat_badan }} kg
                · <i class="bi bi-rulers me-1"></i>{{ $p->tinggi_badan }} cm
              </div>
            </div>
          </div>

          <div class="d-flex align-items-center gap-2">
            @php
              $bmiP = $p->berat_badan / (($p->tinggi_badan / 100) ** 2);
            @endphp
            <span style="font-size:.8rem;font-weight:600;color:#1a7a4a;">
              BMI {{ number_format($bmiP, 1) }}
            </span>

            @if($i === 0)
              <span class="badge" style="background:#d1fae5;color:#065f46;">Terbaru</span>
            @endif

            <form action="{{ route('user.progres.hapus', $p->id_progres) }}" method="POST"
              onsubmit="return confirm('Hapus data progress ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm" style="background:#fef2f2;color:#dc2626;border-radius:8px;">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </div>
        </div>

        @if($p->catatan)
        <div class="mt-2 p-2" style="background:#f9fafb;border-radius:8px;font-size:.8rem;color:#4b5563;">
          <i class="bi bi-chat-left-text me-1 text-muted"></i>{{ $p->catatan }}
        </div>
        @endif

        {{-- Progress vs sebelumnya --}}
        @if($i < $progres->count() - 1)
        @php
          $prev   = $progres[$i + 1];
          $selisih = $p->berat_badan - $prev->berat_badan;
        @endphp
        <div class="mt-2" style="font-size:.75rem;">
          @if($selisih < 0)
            <span style="color:#065f46;"><i class="bi bi-arrow-down-circle me-1"></i>Turun {{ abs($selisih) }} kg dari sebelumnya</span>
          @elseif($selisih > 0)
            <span style="color:#991b1b;"><i class="bi bi-arrow-up-circle me-1"></i>Naik {{ $selisih }} kg dari sebelumnya</span>
          @else
            <span style="color:#6b7280;"><i class="bi bi-dash-circle me-1"></i>Sama dengan sebelumnya</span>
          @endif
        </div>
        @endif

      </div>
    </div>
    @empty
    <div class="text-center py-5">
      <i class="bi bi-graph-up" style="font-size:3rem;color:#d1fae5;display:block;margin-bottom:1rem;"></i>
      <p class="text-muted">Belum ada data progress. Mulai catat sekarang!</p>
    </div>
    @endforelse
  </div>

</div>

@endsection