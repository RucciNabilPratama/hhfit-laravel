@extends('admin.layouts.app')

@section('title', 'Detail Transaksi')

@section('content')

<div class="mb-4">
  <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-secondary">
    <i class="bi bi-arrow-left me-1"></i>Kembali
  </a>
</div>

<div class="row g-4">

  {{-- Info Transaksi --}}
  <div class="col-md-6">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Info Transaksi</h6>
        <table class="table table-sm mb-0" style="font-size:.84rem;">
          <tr><td class="text-muted" style="width:40%">Kode</td><td><strong>{{ $transaksi->kode_transaksi }}</strong></td></tr>
          <tr><td class="text-muted">Member</td><td>{{ $transaksi->member->user->name }}</td></tr>
          <tr><td class="text-muted">Email</td><td>{{ $transaksi->member->user->email }}</td></tr>
          <tr><td class="text-muted">Tanggal</td><td>{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d M Y, H:i') }}</td></tr>
          <tr><td class="text-muted">Total</td><td><strong>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong></td></tr>
          <tr><td class="text-muted">Metode Bayar</td><td>{{ $transaksi->metode_bayar ?? '-' }}</td></tr>
          <tr>
            <td class="text-muted">Status</td>
            <td>
              @php
                $badge = match($transaksi->status) {
                  'pending'      => ['background:#fef9c3;color:#854d0e', 'Pending'],
                  'dikonfirmasi' => ['background:#dbeafe;color:#1e40af', 'Dikonfirmasi'],
                  'selesai'      => ['background:#d1fae5;color:#065f46', 'Selesai'],
                  'dibatalkan'   => ['background:#fee2e2;color:#991b1b', 'Dibatalkan'],
                  default        => ['background:#f3f4f6;color:#374151', $transaksi->status],
                };
              @endphp
              <span class="badge" style="{{ $badge[0] }}">{{ $badge[1] }}</span>
            </td>
          </tr>
          @if($transaksi->catatan)
          <tr><td class="text-muted">Catatan</td><td>{{ $transaksi->catatan }}</td></tr>
          @endif
        </table>
      </div>
    </div>
  </div>

  {{-- Update Status --}}
  <div class="col-md-6">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Update Status</h6>
        <form action="{{ route('admin.transaksi.updateStatus', $transaksi->id_transaksi) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="mb-3">
            <label class="form-label" style="font-size:.85rem;font-weight:500;">Status</label>
            <select name="status" class="form-select">
              <option value="pending"      {{ $transaksi->status === 'pending'      ? 'selected' : '' }}>Pending</option>
              <option value="dikonfirmasi" {{ $transaksi->status === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
              <option value="selesai"      {{ $transaksi->status === 'selesai'      ? 'selected' : '' }}>Selesai</option>
              <option value="dibatalkan"   {{ $transaksi->status === 'dibatalkan'   ? 'selected' : '' }}>Dibatalkan</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label" style="font-size:.85rem;font-weight:500;">Metode Bayar</label>
            <select name="metode_bayar" class="form-select">
              <option value="">-- Pilih --</option>
              <option value="cash"     {{ $transaksi->metode_bayar === 'cash'     ? 'selected' : '' }}>Cash</option>
              <option value="transfer" {{ $transaksi->metode_bayar === 'transfer' ? 'selected' : '' }}>Transfer</option>
              <option value="qris"     {{ $transaksi->metode_bayar === 'qris'     ? 'selected' : '' }}>QRIS</option>
            </select>
          </div>
          <button type="submit" class="btn btn-sm text-white w-100" style="background:#1a7a4a;">
            Simpan Perubahan
          </button>
        </form>
      </div>
    </div>
  </div>

  {{-- Detail Produk --}}
  <div class="col-12">
    <div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Detail Produk</h6>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0" style="font-size:.84rem;">
            <thead style="background:#f9fafb;">
              <tr>
                <th>Produk</th>
                <th>Harga Satuan</th>
                <th>Qty</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach($transaksi->details as $d)
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    @if($d->produk && $d->produk->foto_produk)
                      <img src="{{ asset('storage/' . $d->produk->foto_produk) }}"
                        style="width:36px;height:36px;object-fit:cover;border-radius:6px;">
                    @else
                      <div style="width:36px;height:36px;border-radius:6px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-box-seam text-muted"></i>
                      </div>
                    @endif
                    <span>{{ $d->nama_produk }}</span>
                  </div>
                </td>
                <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                <td>{{ $d->qty }}</td>
                <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
              </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <td colspan="3" class="text-end fw-bold">Total</td>
                <td class="fw-bold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>

@endsection