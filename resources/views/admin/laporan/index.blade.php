@extends('admin.layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-0">Laporan Keuangan</h5>
    <small class="text-muted">Ringkasan pendapatan bulanan</small>
  </div>
</div>

{{-- Filter Bulan --}}
<div class="card border-0 mb-4" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label" style="font-size:.8rem;font-weight:500;">Pilih Bulan</label>
        <input type="month" name="bulan" class="form-control form-control-sm" value="{{ $bulan }}">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-sm text-white w-100" style="background:#1a7a4a;">
          <i class="bi bi-search me-1"></i>Tampilkan
        </button>
      </div>
    </form>
  </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card border-0 text-center" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body py-3">
        <div style="width:42px;height:42px;border-radius:10px;background:#d1fae5;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;">
          <i class="bi bi-cash-stack" style="color:#1a7a4a;font-size:1.2rem;"></i>
        </div>
        <div style="font-size:.75rem;color:#6b7280;">Total Pendapatan</div>
        <div style="font-size:1.1rem;font-weight:700;color:#1a7a4a;">
          Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 text-center" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body py-3">
        <div style="width:42px;height:42px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;">
          <i class="bi bi-calendar-check" style="color:#2563eb;font-size:1.2rem;"></i>
        </div>
        <div style="font-size:.75rem;color:#6b7280;">Pendapatan Kelas</div>
        <div style="font-size:1.1rem;font-weight:700;color:#2563eb;">
          Rp {{ number_format($pendapatanKelas, 0, ',', '.') }}
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 text-center" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body py-3">
        <div style="width:42px;height:42px;border-radius:10px;background:#fef9c3;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;">
          <i class="bi bi-box-seam" style="color:#854d0e;font-size:1.2rem;"></i>
        </div>
        <div style="font-size:.75rem;color:#6b7280;">Pendapatan Produk</div>
        <div style="font-size:1.1rem;font-weight:700;color:#854d0e;">
          Rp {{ number_format($pendapatanProduk, 0, ',', '.') }}
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 text-center" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body py-3">
        <div style="width:42px;height:42px;border-radius:10px;background:#f3e8ff;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;">
          <i class="bi bi-people" style="color:#7c3aed;font-size:1.2rem;"></i>
        </div>
        <div style="font-size:.75rem;color:#6b7280;">Member Baru</div>
        <div style="font-size:1.1rem;font-weight:700;color:#7c3aed;">{{ $memberBaru }}</div>
      </div>
    </div>
  </div>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;border-radius:10px;background:#d1fae5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="bi bi-calendar3" style="color:#1a7a4a;font-size:1.2rem;"></i>
        </div>
        <div>
          <div style="font-size:.75rem;color:#6b7280;">Total Booking</div>
          <div style="font-size:1.2rem;font-weight:700;">{{ $jumlahBooking }}</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;border-radius:10px;background:#d1fae5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="bi bi-person-check" style="color:#1a7a4a;font-size:1.2rem;"></i>
        </div>
        <div>
          <div style="font-size:.75rem;color:#6b7280;">Member Hadir</div>
          <div style="font-size:1.2rem;font-weight:700;">{{ $jumlahHadir }}</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;border-radius:10px;background:#fef9c3;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="bi bi-bag-check" style="color:#854d0e;font-size:1.2rem;"></i>
        </div>
        <div>
          <div style="font-size:.75rem;color:#6b7280;">Transaksi Selesai</div>
          <div style="font-size:1.2rem;font-weight:700;">{{ $jumlahTransaksi }}</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">

  {{-- Detail Pendapatan Kelas --}}
  <div class="col-lg-6">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body p-0">
        <div class="p-3 border-bottom">
          <h6 class="fw-bold mb-0" style="font-size:.9rem;">
            <i class="bi bi-calendar-check me-2 text-success"></i>Pendapatan Kelas
          </h6>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead style="background:#f9fafb;">
              <tr>
                <th class="ps-3" style="font-size:.75rem;">Member</th>
                <th style="font-size:.75rem;">Kelas</th>
                <th style="font-size:.75rem;">Metode</th>
                <th style="font-size:.75rem;">Nominal</th>
              </tr>
            </thead>
            <tbody>
              @forelse($bookings as $b)
              <tr>
                <td class="ps-3" style="font-size:.82rem;">{{ $b->member->user->name }}</td>
                <td style="font-size:.82rem;">{{ $b->kelas->nama_kelas }}</td>
                <td style="font-size:.82rem;">{{ ucfirst($b->metode_bayar) }}</td>
                <td style="font-size:.82rem;font-weight:600;color:#1a7a4a;">
                  Rp {{ number_format($b->nominal_bayar, 0, ',', '.') }}
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="4" class="text-center py-3 text-muted" style="font-size:.83rem;">
                  Belum ada pembayaran kelas bulan ini
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  {{-- Detail Pendapatan Produk --}}
  <div class="col-lg-6">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body p-0">
        <div class="p-3 border-bottom">
          <h6 class="fw-bold mb-0" style="font-size:.9rem;">
            <i class="bi bi-box-seam me-2" style="color:#854d0e;"></i>Pendapatan Produk
          </h6>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead style="background:#f9fafb;">
              <tr>
                <th class="ps-3" style="font-size:.75rem;">Kode</th>
                <th style="font-size:.75rem;">Member</th>
                <th style="font-size:.75rem;">Total</th>
              </tr>
            </thead>
            <tbody>
              @forelse($transaksis as $t)
              <tr>
                <td class="ps-3" style="font-size:.82rem;font-weight:600;">{{ $t->kode_transaksi }}</td>
                <td style="font-size:.82rem;">{{ $t->member->user->name }}</td>
                <td style="font-size:.82rem;font-weight:600;color:#854d0e;">
                  Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="3" class="text-center py-3 text-muted" style="font-size:.83rem;">
                  Belum ada transaksi produk bulan ini
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>

@endsection