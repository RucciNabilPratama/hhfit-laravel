@extends('admin.layouts.app')

@section('title', 'Transaksi Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-0">Transaksi Produk</h5>
    <small class="text-muted">Kelola pesanan produk member</small>
  </div>
</div>

{{-- Filter --}}
<div class="card border-0 mb-3" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('admin.transaksi.index') }}" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label" style="font-size:.8rem;font-weight:500;">Filter Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="pending"      {{ request('status') === 'pending'      ? 'selected' : '' }}>Pending</option>
          <option value="dikonfirmasi" {{ request('status') === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
          <option value="selesai"      {{ request('status') === 'selesai'      ? 'selected' : '' }}>Selesai</option>
          <option value="dibatalkan"   {{ request('status') === 'dibatalkan'   ? 'selected' : '' }}>Dibatalkan</option>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-sm text-white w-100" style="background:#1a7a4a;">
          <i class="bi bi-funnel me-1"></i>Filter
        </button>
      </div>
      <div class="col-md-2">
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-secondary w-100">Reset</a>
      </div>
    </form>
  </div>
</div>

{{-- Tabel --}}
<div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead style="background:#f9fafb;">
          <tr>
            <th class="ps-4">No</th>
            <th>Kode</th>
            <th>Member</th>
            <th>Total</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transaksis as $i => $t)
          <tr>
            <td class="ps-4">{{ $i + 1 }}</td>
            <td style="font-size:.83rem;font-weight:600;">{{ $t->kode_transaksi }}</td>
            <td>
              <div style="font-size:.85rem;font-weight:600;">{{ $t->member->user->name }}</div>
              <div style="font-size:.75rem;color:#6b7280;">{{ $t->member->user->email }}</div>
            </td>
            <td style="font-size:.83rem;font-weight:600;">
              Rp {{ number_format($t->total_harga, 0, ',', '.') }}
            </td>
            <td style="font-size:.83rem;">
              {{ \Carbon\Carbon::parse($t->created_at)->format('d M Y, H:i') }}
            </td>
            <td>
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
            </td>
            <td>
              <a href="{{ route('admin.transaksi.show', $t->id_transaksi) }}"
                class="btn btn-sm" style="background:#eff6ff;color:#2563eb;border-radius:8px;">
                <i class="bi bi-eye"></i>
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection