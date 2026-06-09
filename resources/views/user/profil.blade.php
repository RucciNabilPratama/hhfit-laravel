@extends('user.layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="mb-4">
  <h5 class="fw-bold mb-1">Profil Saya</h5>
  <small class="text-muted">Kelola informasi akun kamu</small>
</div>

<div class="row g-4">

  {{-- Info Profil --}}
  <div class="col-lg-4">
    <div class="card text-center" style="border-radius:14px;">
      <div class="card-body py-4">
        <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#1a7a4a,#0d5c34);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:2rem;margin:0 auto 1rem;">
          {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <h6 class="fw-bold mb-1">{{ auth()->user()->name }}</h6>
        <div style="font-size:.83rem;color:#6b7280;">{{ auth()->user()->email }}</div>
        <div class="mt-2">
          <span class="badge" style="background:#d1fae5;color:#065f46;">
            Member {{ ucfirst($member->status) }}
          </span>
        </div>
        <hr>
        <div style="font-size:.8rem;color:#6b7280;">
          <div class="mb-1"><i class="bi bi-telephone me-1"></i>{{ $member->no_hp ?? '-' }}</div>
          <div><i class="bi bi-geo-alt me-1"></i>{{ $member->alamat ?? '-' }}</div>
        </div>
        <div class="mt-3" style="font-size:.75rem;color:#9ca3af;">
          Bergabung sejak {{ \Carbon\Carbon::parse($member->tanggal_daftar)->format('d M Y') }}
        </div>
      </div>
    </div>
  </div>

  {{-- Form Edit --}}
  <div class="col-lg-8">
    <div class="card" style="border-radius:14px;">
      <div class="card-body">
        <h6 class="fw-bold mb-4">Edit Profil</h6>
        <form action="{{ route('user.profil.update') }}" method="POST">
          @csrf
          @method('PUT')

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" style="font-size:.83rem;font-weight:500;">Nama Lengkap</label>
              <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" style="font-size:.83rem;font-weight:500;">Email</label>
              <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled
                style="background:#f9fafb;">
              <small class="text-muted">Email tidak dapat diubah</small>
            </div>
            <div class="col-md-6">
              <label class="form-label" style="font-size:.83rem;font-weight:500;">No HP</label>
              <input type="text" name="no_hp" class="form-control" value="{{ $member->no_hp }}"
                placeholder="08xxxxxxxxxx">
            </div>
            <div class="col-md-12">
              <label class="form-label" style="font-size:.83rem;font-weight:500;">Alamat</label>
              <textarea name="alamat" class="form-control" rows="3"
                placeholder="Alamat lengkap...">{{ $member->alamat }}</textarea>
            </div>

            <div class="col-12">
              <hr>
              <h6 class="fw-bold mb-3" style="font-size:.88rem;">Ganti Password</h6>
            </div>
            <div class="col-md-6">
              <label class="form-label" style="font-size:.83rem;font-weight:500;">Password Baru</label>
              <input type="password" name="password" class="form-control"
                placeholder="Kosongkan jika tidak ingin ganti">
            </div>
            <div class="col-md-6">
              <label class="form-label" style="font-size:.83rem;font-weight:500;">Konfirmasi Password</label>
              <input type="password" name="password_confirmation" class="form-control"
                placeholder="Ulangi password baru">
            </div>
          </div>

          <div class="mt-4">
            <button type="submit" class="btn text-white px-4" style="background:#1a7a4a;border-radius:10px;">
              <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>

@endsection