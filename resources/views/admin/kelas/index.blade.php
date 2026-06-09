@extends('admin.layouts.app')

@section('title', 'Kelola Kelas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-0">Kelola Kelas</h5>
    <small class="text-muted">Tambah, edit, dan hapus kelas fitness</small>
  </div>
  <button class="btn btn-sm text-white" style="background:#1a7a4a;border-radius:10px;"
    data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-circle me-1"></i> Tambah Kelas
  </button>
</div>

{{-- Tabel Kelas --}}
<div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead style="background:#f9fafb;">
          <tr>
            <th class="ps-4">No</th>
            <th>Nama Kelas</th>
            <th>Jadwal</th>
            <th>Kuota</th>
            <th>Harga</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($kelas as $i => $k)
          <tr>
            <td class="ps-4">{{ $i + 1 }}</td>
            <td>
              <div class="fw-600">{{ $k->nama_kelas }}</div>
              <small class="text-muted">{{ Str::limit($k->deskripsi, 50) }}</small>
            </td>
            <td>{{ \Carbon\Carbon::parse($k->jadwal)->format('d M Y, H:i') }}</td>
            <td>{{ $k->kuota }} orang</td>
            <td>Rp {{ number_format($k->harga, 0, ',', '.') }}</td>
            <td>
              <button class="btn btn-sm me-1" style="background:#eff6ff;color:#2563eb;border-radius:8px;"
                data-bs-toggle="modal" data-bs-target="#modalEdit{{ $k->id_kelas }}">
                <i class="bi bi-pencil"></i>
              </button>
              <form action="{{ route('admin.kelas.destroy', $k->id_kelas) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Yakin hapus kelas ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm" style="background:#fef2f2;color:#dc2626;border-radius:8px;">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </td>
          </tr>

          {{-- Modal Edit --}}
          <div class="modal fade" id="modalEdit{{ $k->id_kelas }}" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content" style="border-radius:14px;">
                <div class="modal-header border-0">
                  <h6 class="modal-title fw-bold">Edit Kelas</h6>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.kelas.update', $k->id_kelas) }}" method="POST">
                  @csrf
                  @method('PUT')
                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label fw-500" style="font-size:.85rem;">Nama Kelas</label>
                      <input type="text" name="nama_kelas" class="form-control" value="{{ $k->nama_kelas }}" required>
                    </div>
                    <div class="mb-3">
                      <label class="form-label fw-500" style="font-size:.85rem;">Deskripsi</label>
                      <textarea name="deskripsi" class="form-control" rows="3">{{ $k->deskripsi }}</textarea>
                    </div>
                    <div class="mb-3">
                      <label class="form-label fw-500" style="font-size:.85rem;">Jadwal</label>
                      <input type="datetime-local" name="jadwal" class="form-control"
                        value="{{ \Carbon\Carbon::parse($k->jadwal)->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="row g-3">
                      <div class="col-6">
                        <label class="form-label fw-500" style="font-size:.85rem;">Kuota</label>
                        <input type="number" name="kuota" class="form-control" value="{{ $k->kuota }}" min="1" required>
                      </div>
                      <div class="col-6">
                        <label class="form-label fw-500" style="font-size:.85rem;">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="{{ $k->harga }}" min="0" required>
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
            <td colspan="6" class="text-center py-4 text-muted">Belum ada kelas</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:14px;">
      <div class="modal-header border-0">
        <h6 class="modal-title fw-bold">Tambah Kelas</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('admin.kelas.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-500" style="font-size:.85rem;">Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" placeholder="contoh: Zumba Morning" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-500" style="font-size:.85rem;">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi kelas..."></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-500" style="font-size:.85rem;">Jadwal</label>
            <input type="datetime-local" name="jadwal" class="form-control" required>
          </div>
          <div class="row g-3">
            <div class="col-6">
              <label class="form-label fw-500" style="font-size:.85rem;">Kuota</label>
              <input type="number" name="kuota" class="form-control" value="20" min="1" required>
            </div>
            <div class="col-6">
              <label class="form-label fw-500" style="font-size:.85rem;">Harga (Rp)</label>
              <input type="number" name="harga" class="form-control" value="0" min="0" required>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm text-white" style="background:#1a7a4a;">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection