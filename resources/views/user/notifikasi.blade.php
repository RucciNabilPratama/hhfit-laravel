@extends('user.layouts.app')

@section('title', 'Notifikasi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-1">Notifikasi</h5>
    <small class="text-muted">Informasi terbaru untuk kamu</small>
  </div>
  @if($notifikasis->isNotEmpty())
    <form action="{{ route('user.notifikasi.hapusSemua') }}" method="POST">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-sm"
        style="background:#fef2f2;color:#dc2626;border-radius:8px;"
        onclick="return confirm('Hapus semua notifikasi?')">
        <i class="bi bi-trash me-1"></i>Hapus Semua
      </button>
    </form>
  @endif
</div>

@if($notifikasis->isEmpty())
  <div class="text-center py-5">
    <i class="bi bi-bell-slash" style="font-size:3rem;color:#d1fae5;display:block;margin-bottom:1rem;"></i>
    <p class="text-muted">Belum ada notifikasi.</p>
  </div>
@else
  <div class="d-flex flex-column gap-3">
    @foreach($notifikasis as $n)
      @php
        $bgColor = match($n->tipe) {
          'success' => '#f0fdf4',
          'warning' => '#fffbeb',
          'danger'  => '#fef2f2',
          default   => '#eff6ff',
        };
        $borderColor = match($n->tipe) {
          'success' => '#bbf7d0',
          'warning' => '#fde68a',
          'danger'  => '#fecaca',
          default   => '#bfdbfe',
        };
        $iconColor = match($n->tipe) {
          'success' => '#16a34a',
          'warning' => '#d97706',
          'danger'  => '#dc2626',
          default   => '#2563eb',
        };
        $icon = match($n->tipe) {
          'success' => 'bi-check-circle-fill',
          'warning' => 'bi-exclamation-triangle-fill',
          'danger'  => 'bi-x-circle-fill',
          default   => 'bi-info-circle-fill',
        };
      @endphp
      <div class="card border-0" style="border-radius:12px;background:{{ $bgColor }};border:1px solid {{ $borderColor }} !important;{{ $n->is_read ? '' : 'box-shadow:0 2px 8px rgba(0,0,0,.08);' }}">
        <div class="card-body d-flex align-items-start gap-3 py-3">
          <div style="font-size:1.3rem;color:{{ $iconColor }};flex-shrink:0;margin-top:2px;">
            <i class="bi {{ $icon }}"></i>
          </div>
          <div style="flex:1;">
            <div class="d-flex align-items-center gap-2 mb-1">
              <span style="font-weight:600;font-size:.88rem;">{{ $n->judul }}</span>
              @if(!$n->is_read)
                <span style="font-size:.65rem;background:#1a7a4a;color:#fff;padding:1px 7px;border-radius:20px;font-weight:600;">BARU</span>
              @endif
            </div>
            <p style="font-size:.82rem;color:#4b5563;margin:0 0 4px 0;">{{ $n->pesan }}</p>
            <small style="color:#9ca3af;font-size:.75rem;">
              <i class="bi bi-clock me-1"></i>
              {{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}
            </small>
          </div>
          <form action="{{ route('user.notifikasi.hapus', $n->id) }}" method="POST" class="flex-shrink-0">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm" style="background:transparent;color:#9ca3af;padding:2px 6px;" title="Hapus">
              <i class="bi bi-x-lg"></i>
            </button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endif

@endsection