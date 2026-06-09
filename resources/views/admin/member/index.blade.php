@extends('admin.layouts.app')

@section('title', 'Kelola Member')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-0">Kelola Member</h5>
    <small class="text-muted">Daftar semua member yang terdaftar</small>
  </div>
</div>

<div class="card border-0" style="border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead style="background:#f9fafb;">
          <tr>
            <th class="ps-4">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Tanggal Daftar</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($members as $i => $m)
          <tr>
            <td class="ps-4">{{ $i + 1 }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#1a7a4a,#0d5c34);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0;">
                  {{ strtoupper(substr($m->user->name, 0, 1)) }}
                </div>
                <div>
                  <div style="font-size:.85rem;font-weight:600;">{{ $m->user->name }}</div>
                </div>
              </div>
            </td>
            <td style="font-size:.83rem;">{{ $m->user->email }}</td>
            <td style="font-size:.83rem;">{{ $m->no_hp ?? '-' }}</td>
            <td style="font-size:.83rem;">{{ \Carbon\Carbon::parse($m->tanggal_daftar)->format('d M Y') }}</td>
            <td>
              @if($m->status === 'aktif')
                <span class="badge" style="background:#d1fae5;color:#065f46;">Aktif</span>
              @else
                <span class="badge" style="background:#fee2e2;color:#991b1b;">Nonaktif</span>
              @endif
            </td>
            <td>
              <button class="btn btn-sm me-1" style="background:#eff6ff;color:#2563eb;border-radius:8px;"
                data-bs-toggle="modal" data-bs-target="#modalEdit{{ $m->id_member }}">
                <i class="bi bi-pencil"></i>
              </button>
              <form action="{{ route('admin.member.destroy', $m->id_member) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Yakin hapus member ini? Data tidak bisa dikembalikan!')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm" style="background:#fef2f2;color:#dc2626;border-radius:8px;">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </td>
          </tr>

          {{-- Modal Edit --}}
          <div class="modal fade" id="modalEdit{{ $m->id_member }}" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content" style="border-radius:14px;">
                <div class="modal-header border-0">
                  <h6 class="modal-title fw-bold">Edit Member — {{ $m->user->name }}</h6>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.member.update', $m->id_member) }}" method="POST">
                  @csrf
                  @method('PUT')
                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label" style="font-size:.85rem;font-weight:500;">No HP</label>
                      <input type="text" name="no_hp" class="form-control" value="{{ $m->no_hp }}">
                    </div>
                    <div class="mb-3">
                      <label class="form-label" style="font-size:.85rem;font-weight:500;">Alamat</label>
                      <textarea name="alamat" class="form-control" rows="3">{{ $m->alamat }}</textarea>
                    </div>
                    <div class="mb-3">
                      <label class="form-label" style="font-size:.85rem;font-weight:500;">Status</label>
                      <select name="status" class="form-select">
                        <option value="aktif"     {{ $m->status === 'aktif'     ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif"  {{ $m->status === 'nonaktif'  ? 'selected' : '' }}>Nonaktif</option>
                      </select>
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
            <td colspan="7" class="text-center py-4 text-muted">Belum ada member</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection