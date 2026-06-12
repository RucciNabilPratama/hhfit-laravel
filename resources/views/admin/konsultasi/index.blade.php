@extends('admin.layouts.app')

@section('title', 'Konsultasi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-0">Konsultasi</h5>
    <small class="text-muted">Kelola pertanyaan & konsultasi member</small>
  </div>
</div>

{{-- Filter --}}
<div class="card border-0 mb-3" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('admin.konsultasi.index') }}" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label" style="font-size:.8rem;font-weight:500;">Filter Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua</option>
          <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Menunggu</option>
          <option value="dibalas"  {{ request('status') === 'dibalas'  ? 'selected' : '' }}>Dibalas</option>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-sm text-white w-100" style="background:#1a7a4a;">
          <i class="bi bi-funnel me-1"></i>Filter
        </button>
      </div>
      <div class="col-md-2">
        <a href="{{ route('admin.konsultasi.index') }}" class="btn btn-sm btn-secondary w-100">Reset</a>
      </div>
    </form>
  </div>
</div>

{{-- List Konsultasi --}}
<div class="d-flex flex-column gap-3">
  @forelse($konsultasis as $k)
  <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
    <div class="card-body">

      {{-- Header --}}
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div class="d-flex align-items-center gap-2">
          <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#1a7a4a,#0d5c34);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0;">
            {{ strtoupper(substr($k->member->user->name, 0, 1)) }}
          </div>
          <div>
            <div style="font-size:.85rem;font-weight:600;">{{ $k->member->user->name }}</div>
            <div style="font-size:.75rem;color:#6b7280;">{{ \Carbon\Carbon::parse($k->created_at)->format('d M Y, H:i') }}</div>
          </div>
        </div>
        @if($k->status === 'dibalas')
          <span class="badge" style="background:#d1fae5;color:#065f46;">Dibalas</span>
        @else
          <span class="badge" style="background:#fef9c3;color:#854d0e;">Menunggu</span>
        @endif
      </div>

      {{-- Subjek & Pesan --}}
      <div class="mb-3">
        <div style="font-size:.9rem;font-weight:600;">{{ $k->subjek }}</div>
        <div style="font-size:.83rem;color:#4b5563;margin-top:4px;">{{ $k->pesan }}</div>
      </div>

      {{-- Balasan --}}
      @if($k->balasan)
      <div class="p-3 mb-3" style="background:#f0fdf4;border-radius:10px;border-left:3px solid #1a7a4a;">
        <div style="font-size:.75rem;font-weight:600;color:#1a7a4a;margin-bottom:4px;">Balasan Admin</div>
        <div style="font-size:.83rem;color:#374151;">{{ $k->balasan }}</div>
      </div>
      @endif

      {{-- Form Balas --}}
      <form action="{{ route('admin.konsultasi.reply', $k->id_konsultasi) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="d-flex gap-2">
          <input type="text" name="balasan" class="form-control form-control-sm"
            placeholder="{{ $k->balasan ? 'Update balasan...' : 'Tulis balasan...' }}"
            value="{{ $k->balasan }}" required>
          <button type="submit" class="btn btn-sm text-white px-3" style="background:#1a7a4a;white-space:nowrap;">
            <i class="bi bi-send me-1"></i>{{ $k->balasan ? 'Update' : 'Balas' }}
          </button>
        </div>
      </form>

    </div>
  </div>
  @empty
  <div class="text-center py-5 text-muted">Belum ada konsultasi</div>
  @endforelse
</div>

@endsection