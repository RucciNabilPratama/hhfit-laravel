@extends('admin.layouts.app')

@section('title', 'Booking & Absensi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-0">Booking & Absensi</h5>
    <small class="text-muted">Kelola booking kelas dan absensi member</small>
  </div>
</div>

{{-- Filter --}}
<div class="card border-0 mb-3" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('admin.booking.index') }}" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label" style="font-size:.8rem;font-weight:500;">Filter Kelas</label>
        <select name="id_kelas" class="form-select form-select-sm">
          <option value="">Semua Kelas</option>
          @foreach($kelas as $k)
            <option value="{{ $k->id_kelas }}" {{ request('id_kelas') == $k->id_kelas ? 'selected' : '' }}>
              {{ $k->nama_kelas }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label" style="font-size:.8rem;font-weight:500;">Status Booking</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua</option>
          <option value="booked"  {{ request('status') === 'booked'  ? 'selected' : '' }}>Booked</option>
          <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
          <option value="cancel"  {{ request('status') === 'cancel'  ? 'selected' : '' }}>Cancel</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label" style="font-size:.8rem;font-weight:500;">Absensi</label>
        <select name="absensi" class="form-select form-select-sm">
          <option value="">Semua</option>
          <option value="belum"       {{ request('absensi') === 'belum'       ? 'selected' : '' }}>Belum</option>
          <option value="hadir"       {{ request('absensi') === 'hadir'       ? 'selected' : '' }}>Hadir</option>
          <option value="tidak_hadir" {{ request('absensi') === 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-sm text-white w-100" style="background:#1a7a4a;">
          <i class="bi bi-funnel me-1"></i>Filter
        </button>
      </div>
      <div class="col-md-2">
        <a href="{{ route('admin.booking.index') }}" class="btn btn-sm btn-secondary w-100">Reset</a>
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
            <th>Member</th>
            <th>Kelas</th>
            <th>Tgl Booking</th>
            <th>Status</th>
            <th>Absensi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($bookings as $i => $b)
          <tr>
            <td class="ps-4">{{ $i + 1 }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#1a7a4a,#0d5c34);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0;">
                  {{ strtoupper(substr($b->member->user->name, 0, 1)) }}
                </div>
                <div>
                  <div style="font-size:.85rem;font-weight:600;">{{ $b->member->user->name }}</div>
                  <div style="font-size:.75rem;color:#6b7280;">{{ $b->member->user->email }}</div>
                </div>
              </div>
            </td>
            <td>
              <div style="font-size:.85rem;font-weight:600;">{{ $b->kelas->nama_kelas }}</div>
              <div style="font-size:.75rem;color:#6b7280;">
                {{ \Carbon\Carbon::parse($b->kelas->jadwal)->format('d M Y, H:i') }}
              </div>
            </td>
            <td style="font-size:.83rem;">
              {{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y, H:i') }}
            </td>
            <td>
              @php
                $badge = match($b->status) {
                  'booked'  => ['background:#dbeafe;color:#1e40af', 'Booked'],
                  'selesai' => ['background:#d1fae5;color:#065f46', 'Selesai'],
                  'cancel'  => ['background:#fee2e2;color:#991b1b', 'Cancel'],
                  default   => ['background:#f3f4f6;color:#374151', $b->status],
                };
              @endphp
              <span class="badge" style="{{ $badge[0] }}">{{ $badge[1] }}</span>
            </td>
            <td>
              @php
                $ab = match($b->absensi) {
                  'hadir'       => ['background:#d1fae5;color:#065f46', 'Hadir'],
                  'tidak_hadir' => ['background:#fee2e2;color:#991b1b', 'Tidak Hadir'],
                  default       => ['background:#f3f4f6;color:#6b7280', 'Belum'],
                };
              @endphp
              <span class="badge" style="{{ $ab[0] }}">{{ $ab[1] }}</span>
              @if($b->waktu_absensi)
                <div style="font-size:.72rem;color:#6b7280;">
                  {{ \Carbon\Carbon::parse($b->waktu_absensi)->format('d M, H:i') }}
                </div>
              @endif
              @if($b->nominal_bayar)
                <div style="font-size:.72rem;color:#059669;">
                  Rp {{ number_format($b->nominal_bayar, 0, ',', '.') }}
                  ({{ $b->metode_bayar }})
                </div>
              @endif
            </td>
            <td>
              <button class="btn btn-sm me-1" style="background:#eff6ff;color:#2563eb;border-radius:8px;"
                data-bs-toggle="modal" data-bs-target="#modalEdit{{ $b->id_booking }}">
                <i class="bi bi-pencil"></i>
              </button>
              <form action="{{ route('admin.booking.destroy', $b->id_booking) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Yakin hapus booking ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm" style="background:#fef2f2;color:#dc2626;border-radius:8px;">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </td>
          </tr>

          {{-- Modal Edit Status & Absensi --}}
          <div class="modal fade" id="modalEdit{{ $b->id_booking }}" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content" style="border-radius:14px;">
                <div class="modal-header border-0">
                  <h6 class="modal-title fw-bold">Edit Booking</h6>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <p style="font-size:.85rem;" class="text-muted mb-3">
                    <strong>{{ $b->member->user->name }}</strong> — {{ $b->kelas->nama_kelas }}
                  </p>

                  {{-- Form Status --}}
                  <form action="{{ route('admin.booking.updateStatus', $b->id_booking) }}" method="POST" class="mb-3">
                    @csrf
                    @method('PUT')
                    <label class="form-label" style="font-size:.85rem;font-weight:500;">Status Booking</label>
                    <div class="d-flex gap-2">
                      <select name="status" class="form-select form-select-sm">
                        <option value="booked"  {{ $b->status === 'booked'  ? 'selected' : '' }}>Booked</option>
                        <option value="selesai" {{ $b->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancel"  {{ $b->status === 'cancel'  ? 'selected' : '' }}>Cancel</option>
                      </select>
                      <button type="submit" class="btn btn-sm text-white px-3" style="background:#1a7a4a;white-space:nowrap;">Simpan</button>
                    </div>
                  </form>

                  <hr>

                  {{-- Form Absensi --}}
                  <form action="{{ route('admin.booking.updateAbsensi', $b->id_booking) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label class="form-label" style="font-size:.85rem;font-weight:500;">Absensi</label>
                    <select name="absensi" class="form-select form-select-sm mb-2"
                      id="absensi{{ $b->id_booking }}"
                      onchange="toggleBayar({{ $b->id_booking }}, this.value)">
                      <option value="belum"       {{ $b->absensi === 'belum'       ? 'selected' : '' }}>Belum</option>
                      <option value="hadir"       {{ $b->absensi === 'hadir'       ? 'selected' : '' }}>Hadir</option>
                      <option value="tidak_hadir" {{ $b->absensi === 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                    </select>

                    {{-- Input pembayaran, muncul hanya kalau Hadir --}}
                    <div id="bayar{{ $b->id_booking }}" style="{{ $b->absensi === 'hadir' ? '' : 'display:none;' }}">
                      <label class="form-label mt-2" style="font-size:.85rem;font-weight:500;">Metode Bayar</label>
                      <select name="metode_bayar" class="form-select form-select-sm mb-2">
                        <option value="cash"     {{ $b->metode_bayar === 'cash'     ? 'selected' : '' }}>Cash</option>
                        <option value="transfer" {{ $b->metode_bayar === 'transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="qris"     {{ $b->metode_bayar === 'qris'     ? 'selected' : '' }}>QRIS</option>
                      </select>
                      <label class="form-label" style="font-size:.85rem;font-weight:500;">Nominal Bayar (Rp)</label>
                      <input type="number" name="nominal_bayar" class="form-control form-control-sm"
                        value="{{ $b->nominal_bayar }}" placeholder="Contoh: 50000" min="0">
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                      <button type="submit" class="btn btn-sm text-white px-3" style="background:#1a7a4a;">Simpan</button>
                    </div>
                  </form>

                </div>
                <div class="modal-footer border-0">
                  <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
              </div>
            </div>
          </div>

          @empty
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">Belum ada booking</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function toggleBayar(id, val) {
  const el = document.getElementById('bayar' + id);
  el.style.display = val === 'hadir' ? '' : 'none';
}
</script>

@endsection