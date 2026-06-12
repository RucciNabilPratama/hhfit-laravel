@extends('user.layouts.app')

@section('title', 'Konsultasi')

@section('content')

<div class="mb-4">
  <h5 class="fw-bold mb-1">Konsultasi</h5>
  <small class="text-muted">Tanyakan apapun seputar fitness & nutrisi</small>
</div>

<div class="row g-4">

  {{-- Form Kirim Konsultasi --}}
  <div class="col-lg-5">
    <div class="card" style="border-radius:14px;">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Kirim Pertanyaan</h6>
        <form action="{{ route('user.konsultasi.kirim') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label" style="font-size:.83rem;font-weight:500;">Judul</label>
            <input type="text" name="judul" class="form-control" required
              placeholder="Contoh: Tips diet untuk pemula">
          </div>
          <div class="mb-3">
            <label class="form-label" style="font-size:.83rem;font-weight:500;">Pertanyaan</label>
            <textarea name="pesan" class="form-control" rows="5" required
              placeholder="Tulis pertanyaanmu di sini..."></textarea>
          </div>
          <button type="submit" class="btn text-white w-100" style="background:#1a7a4a;border-radius:10px;">
            <i class="bi bi-send me-1"></i>Kirim Pertanyaan
          </button>
        </form>
      </div>
    </div>
  </div>

  {{-- Riwayat Konsultasi --}}
  <div class="col-lg-7">
    <h6 class="fw-bold mb-3">Riwayat Konsultasi</h6>

    @forelse($konsultasis as $k)
    <div class="card mb-3" style="border-radius:14px;">
      <div class="card-body">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div style="font-size:.88rem;font-weight:700;">{{ $k->subjek }}</div>
          @if($k->status === 'dibalas')
            <span class="badge" style="background:#d1fae5;color:#065f46;flex-shrink:0;">Dijawab</span>
          @else
            <span class="badge" style="background:#fef9c3;color:#854d0e;flex-shrink:0;">Menunggu</span>
          @endif
        </div>

        {{-- Pertanyaan --}}
        <div class="p-3 mb-2" style="background:#f9fafb;border-radius:10px;">
          <div style="font-size:.75rem;color:#6b7280;margin-bottom:4px;">
            <i class="bi bi-person me-1"></i>Pertanyaan kamu
            · {{ \Carbon\Carbon::parse($k->created_at)->format('d M Y, H:i') }}
          </div>
          <div style="font-size:.83rem;">{{ $k->pesan }}</div>
        </div>

        {{-- Balasan --}}
        @if($k->balasan)
        <div class="p-3" style="background:#f0fdf4;border-radius:10px;border-left:3px solid #1a7a4a;">
          <div style="font-size:.75rem;color:#1a7a4a;font-weight:600;margin-bottom:4px;">
            <i class="bi bi-person-badge me-1"></i>Jawaban Admin
          </div>
          <div style="font-size:.83rem;">{{ $k->balasan }}</div>
        </div>
        @else
        <div style="font-size:.78rem;color:#9ca3af;font-style:italic;">
          <i class="bi bi-clock me-1"></i>Menunggu jawaban dari admin...
        </div>
        @endif

      </div>
    </div>
    @empty
    <div class="text-center py-5">
      <i class="bi bi-chat-dots" style="font-size:3rem;color:#d1fae5;display:block;margin-bottom:1rem;"></i>
      <p class="text-muted">Belum ada konsultasi. Kirim pertanyaan pertamamu!</p>
    </div>
    @endforelse
  </div>

</div>

@endsection