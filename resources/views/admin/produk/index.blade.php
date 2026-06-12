@extends('admin.layouts.app')

@section('title', 'Manage Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-0">Manage Produk</h5>
    <small class="text-muted">Kelola produk Herbalife HH-FIT</small>
  </div>
  <button class="btn btn-sm text-white" style="background:#1a7a4a;"
    data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-lg me-1"></i>Tambah Produk
  </button>
</div>

{{-- Tabel --}}
<div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead style="background:#f9fafb;">
          <tr>
            <th class="ps-4">No</th>
            <th>Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($produks as $i => $p)
          <tr>
            <td class="ps-4">{{ $i + 1 }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                @if($p->foto_produk)
                  <img src="{{ asset('storage/' . $p->foto_produk) }}" alt="{{ $p->nama_produk }}"
                    style="width:40px;height:40px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                @else
                  <div style="width:40px;height:40px;border-radius:8px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-box-seam text-muted"></i>
                  </div>
                @endif
                <div>
                  <div style="font-size:.85rem;font-weight:600;">{{ $p->nama_produk }}</div>
                  <div style="font-size:.75rem;color:#6b7280;">{{ Str::limit($p->deskripsi, 50) }}</div>
                </div>
              </div>
            </td>
            <td style="font-size:.83rem;">{{ $p->kategori_produk }}</td>
            <td style="font-size:.83rem;">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
            <td>
              <span style="font-size:.83rem;{{ $p->stok == 0 ? 'color:#dc2626;font-weight:600;' : '' }}">
                {{ $p->stok }}
              </span>
            </td>
            <td>
              @if($p->status_produk === 'aktif')
                <span class="badge" style="background:#d1fae5;color:#065f46;">Aktif</span>
              @else
                <span class="badge" style="background:#fee2e2;color:#991b1b;">Nonaktif</span>
              @endif
            </td>
            <td>
              {{-- Tombol Edit --}}
              <button class="btn btn-sm me-1" style="background:#eff6ff;color:#2563eb;border-radius:8px;"
                data-bs-toggle="modal" data-bs-target="#modalEdit{{ $p->id }}">
                <i class="bi bi-pencil"></i>
              </button>

              {{-- Tombol Toggle Aktif/Nonaktif --}}
              <form action="{{ route('admin.produk.toggle', $p->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                @if($p->status_produk === 'aktif')
                  <button type="submit" class="btn btn-sm me-1" title="Nonaktifkan"
                    style="background:#fef9c3;color:#854d0e;border-radius:8px;">
                    <i class="bi bi-toggle-on"></i>
                  </button>
                @else
                  <button type="submit" class="btn btn-sm me-1" title="Aktifkan"
                    style="background:#d1fae5;color:#065f46;border-radius:8px;">
                    <i class="bi bi-toggle-off"></i>
                  </button>
                @endif
              </form>

              {{-- Tombol Hapus Permanen --}}
              <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Yakin hapus permanen produk ini? Data transaksi terkait juga akan terhapus!')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm" style="background:#fef2f2;color:#dc2626;border-radius:8px;" title="Hapus Permanen">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </td>
          </tr>

          {{-- Modal Edit --}}
          <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
              <div class="modal-content" style="border-radius:14px;">
                <div class="modal-header border-0">
                  <h6 class="modal-title fw-bold">Edit Produk</h6>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.produk.update', $p->id) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')
                  <div class="modal-body">
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label" style="font-size:.85rem;font-weight:500;">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" value="{{ $p->nama_produk }}" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label" style="font-size:.85rem;font-weight:500;">Kategori</label>
                        <input type="text" name="kategori_produk" class="form-control" value="{{ $p->kategori_produk }}" required>
                      </div>
                      <div class="col-md-12">
                        <label class="form-label" style="font-size:.85rem;font-weight:500;">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ $p->deskripsi }}</textarea>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" style="font-size:.85rem;font-weight:500;">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="{{ $p->harga }}" required min="0">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" style="font-size:.85rem;font-weight:500;">Stok</label>
                        <input type="number" name="stok" class="form-control" value="{{ $p->stok }}" required min="0">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" style="font-size:.85rem;font-weight:500;">Status</label>
                        <select name="status_produk" class="form-select">
                          <option value="aktif"    {{ $p->status_produk === 'aktif'    ? 'selected' : '' }}>Aktif</option>
                          <option value="nonaktif" {{ $p->status_produk === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                      </div>
                      <div class="col-md-12">
                        <label class="form-label" style="font-size:.85rem;font-weight:500;">Foto Produk</label>
                        @if($p->foto_produk)
                          <div class="mb-2">
                            <img src="{{ asset('storage/' . $p->foto_produk) }}" style="height:80px;border-radius:8px;">
                          </div>
                        @endif
                        <input type="file" name="foto_produk" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm text-white" style="background:#1a7a4a;">Simpan</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          @empty
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">Belum ada produk</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border-radius:14px;">
      <div class="modal-header border-0">
        <h6 class="modal-title fw-bold">Tambah Produk</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" style="font-size:.85rem;font-weight:500;">Nama Produk</label>
              <input type="text" name="nama_produk" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" style="font-size:.85rem;font-weight:500;">Kategori</label>
              <input type="text" name="kategori_produk" class="form-control" required>
            </div>
            <div class="col-md-12">
              <label class="form-label" style="font-size:.85rem;font-weight:500;">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label" style="font-size:.85rem;font-weight:500;">Harga (Rp)</label>
              <input type="number" name="harga" class="form-control" required min="0">
            </div>
            <div class="col-md-4">
              <label class="form-label" style="font-size:.85rem;font-weight:500;">Stok</label>
              <input type="number" name="stok" class="form-control" required min="0">
            </div>
            <div class="col-md-4">
              <label class="form-label" style="font-size:.85rem;font-weight:500;">Status</label>
              <select name="status_produk" class="form-select">
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label" style="font-size:.85rem;font-weight:500;">Foto Produk</label>
              <input type="file" name="foto_produk" class="form-control" accept="image/*">
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm text-white" style="background:#1a7a4a;">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection