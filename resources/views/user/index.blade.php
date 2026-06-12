<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <link rel="icon" type="image/png" href="{{ asset('img/logo-hhfit.png') }}"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>HH-FIT | Fitness Center Terbaik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('css/user-style.css') }}"/>
  <style>
    .kuota-bar  { height:6px; border-radius:3px; background:#E9ECEF; margin-top:6px; }
    .kuota-fill { height:100%; border-radius:3px; transition:width 1s ease; }
    .scroll-indicator { position:fixed; top:0; left:0; width:0%; height:3px; background:linear-gradient(90deg,#27AE60,#2ECC71); z-index:9999; transition:width .1s; }
    .hero-section { padding-top: 80px !important; min-height: 100vh; display: flex; align-items: center; }
  </style>
</head>
<body>

<div class="scroll-indicator" id="scrollBar"></div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg hhfit-navbar fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('user.index') }}">
      <img src="/img/logo-hhfit.png" alt="HH-FIT" style="height:38px;width:auto;object-fit:contain;">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <i class="bi bi-list fs-4" style="color:var(--green-primary)"></i>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item"><a class="nav-link active" href="{{ route('user.index') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#kelas">Kelas Fitness</a></li>
        <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
      </ul>
      <div class="d-flex gap-2 align-items-center">
        @auth
          <div class="dropdown">
            <button class="btn btn-outline-gold dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
            </button>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('user.kelas') }}"><i class="bi bi-calendar-check me-2 text-success"></i>Booking Kelas</a></li>
              <li><a class="dropdown-item" href="{{ route('user.riwayat') }}"><i class="bi bi-clock-history me-2 text-success"></i>Riwayat</a></li>
              <li><a class="dropdown-item" href="{{ route('user.produk') }}"><i class="bi bi-box-seam me-2 text-success"></i>Produk</a></li>
              <li><a class="dropdown-item" href="{{ route('user.konsultasi') }}"><i class="bi bi-chat-dots me-2 text-success"></i>Konsultasi</a></li>
              <li><a class="dropdown-item" href="{{ route('user.profil') }}"><i class="bi bi-person me-2 text-success"></i>Profil Saya</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                  </button>
                </form>
              </li>
            </ul>
          </div>
        @else
          <a href="{{ route('login') }}" class="btn btn-outline-gold px-3">
            <i class="bi bi-box-arrow-in-right me-1"></i>Login
          </a>
          <a href="{{ route('register') }}" class="btn btn-gold px-3">
            <i class="bi bi-person-plus me-1"></i>Daftar
          </a>
        @endauth
      </div>
    </div>
  </div>
</nav>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show m-3" role="alert" style="border-radius:10px;margin-top:80px!important;">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show m-3" role="alert" style="margin-top:80px!important;">
    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<!-- HERO -->
<section class="hero-section d-flex align-items-center" id="home">
  <div class="hero-overlay"></div>
  <div class="container position-relative py-5" style="padding-top:100px!important;">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <div class="badge-hero mb-3 mx-auto">⚡ FITNESS CENTER #1 DI KOTA</div>
        <h1 class="hero-title mb-3">
          WUJUDKAN TUBUH<br><span class="text-gold">IMPIANMU</span><br>BERSAMA KAMI
        </h1>
        <p class="hero-desc mb-4 mx-auto">
          Program fitness profesional dengan trainer berpengalaman. Ratusan member telah membuktikan hasilnya.
        </p>
        <div class="d-flex flex-wrap gap-3 mb-5 justify-content-center">
          <a href="{{ route('user.kelas') }}" class="btn btn-gold px-4 py-2">
            <i class="bi bi-calendar-plus me-2"></i>Booking Kelas Sekarang
          </a>
          <a href="#kelas" class="btn btn-outline-gold px-4 py-2">Lihat Kelas</a>
        </div>
        <div class="d-flex align-items-center gap-4 hero-stats justify-content-center">
          <div class="stat-item text-center">
            <span class="stat-num counter" data-target="{{ $total_member }}">0</span>
            <span class="stat-label">Member Aktif</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-item text-center">
            <span class="stat-num counter" data-target="{{ $total_kelas }}">0</span>
            <span class="stat-label">Kelas Tersedia</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-item text-center">
            <span class="stat-num">5★</span>
            <span class="stat-label">Rating Member</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-item text-center">
            <span class="stat-num">10+</span>
            <span class="stat-label">Tahun Berpengalaman</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- KELAS -->
<section class="section-darker py-5" id="kelas">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-tag">Program Kami</span>
      <h2 class="section-title">KELAS FITNESS TERSEDIA</h2>
      <p class="section-sub">Pilih kelas yang sesuai dengan goals dan jadwal kamu</p>
    </div>
    @if($kelas_list->isEmpty())
      <div class="text-center py-5" style="color:var(--text-muted);">
        <i class="bi bi-calendar-x" style="font-size:3rem;display:block;margin-bottom:1rem;color:var(--green-primary)"></i>
        Belum ada kelas tersedia.
      </div>
    @else
      <div class="row g-4">
        @php $icons = ['bi-person-arms-up','bi-activity','bi-trophy','bi-heart-pulse','bi-people','bi-lightning','bi-bicycle','bi-water'];
        $colors = ['#27AE60','#2ECC71','#1E8449','#27AE60','#2ECC71','#1E8449','#27AE60','#2ECC71']; @endphp
        @foreach($kelas_list as $i => $k)
          @php
            $icon  = $icons[$i % count($icons)];
            $color = $colors[$i % count($colors)];
            $sisa  = $k->kuota - $k->booked_count;
            $pct   = $k->kuota > 0 ? round(($k->booked_count / $k->kuota) * 100) : 0;
            $penuh = $sisa <= 0;
          @endphp
          <div class="col-md-6 col-lg-4">
            <div class="kelas-card h-100">
              <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="kelas-icon" style="color:{{ $color }};font-size:2.5rem;"><i class="bi {{ $icon }}"></i></div>
                @if($penuh)
                  <span class="badge" style="background:#fdf2f2;color:#c0392b;">PENUH</span>
                @else
                  <span class="badge" style="background:var(--green-mint);color:var(--green-dark);">{{ $sisa }} Sisa</span>
                @endif
              </div>
              <div class="kelas-name">{{ $k->nama_kelas }}</div>
              <div class="kelas-desc">{{ $k->deskripsi ?: 'Kelas fitness profesional.' }}</div>
              <div class="kelas-meta mb-3">
                <div class="kelas-jadwal"><i class="bi bi-calendar3 text-success"></i>{{ \Carbon\Carbon::parse($k->jadwal)->translatedFormat('D, d M Y H:i') }}</div>
                <div class="kelas-level"><i class="bi bi-people text-success"></i>Kuota: {{ $k->kuota }} orang</div>
                <div class="kelas-level" style="color:var(--green-primary);font-weight:600;"><i class="bi bi-tag"></i>Rp {{ number_format($k->harga, 0, ',', '.') }}/sesi</div>
              </div>
              <div class="kuota-bar mb-3">
                <div class="kuota-fill" style="width:0%;background:{{ $pct >= 90 ? '#e74c3c' : ($pct >= 60 ? '#f39c12' : '#27AE60') }}" data-width="{{ $pct }}"></div>
              </div>
              @if($penuh)
                <button class="btn-gold-sm w-100" disabled>Kelas Penuh</button>
              @else
                @auth
                  <!-- PERBAIKAN: Mengubah form langsung menjadi pemicu modal konfirmasi -->
                  <button type="button" class="btn-gold-sm w-100 text-center" 
                          data-bs-toggle="modal" 
                          data-bs-target="#modalBookingIndex{{ $k->id_kelas }}">
                    <i class="bi bi-calendar-plus me-1"></i>Booking Sekarang
                  </button>
                @else
                  <a href="{{ route('login') }}" class="btn-gold-sm w-100 text-center text-decoration-none d-block">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Login untuk Booking
                  </a>
                @endauth
              @endif
            </div>
          </div>

          <!-- MODAL FORM BOOKING (Ditempatkan di dalam loop agar id_kelas sesuai) -->
          @auth
          <div class="modal fade" id="modalBookingIndex{{ $k->id_kelas }}" tabindex="-1" aria-hidden="true" style="color: #333 !important;">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content" style="border-radius:16px; background: #ffffff;">
                <div class="modal-header border-0 pb-0">
                  <h6 class="modal-title fw-bold text-dark">Konfirmasi Booking Kelas</h6>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('user.booking') }}" method="POST">
                  @csrf
                  <input type="hidden" name="id_kelas" value="{{ $k->id_kelas }}">
                  <div class="modal-body text-start">

                    {{-- Detail Kelas --}}
                    <div class="p-3 mb-3" style="background:#f9fafb; border-radius:12px; border: 1px solid #f3f4f6;">
                      <div class="d-flex align-items-center gap-3 mb-2">
                        <div style="font-size:2rem; color:{{ $color }}; line-height:1;">
                          <i class="bi {{ $icon }}"></i>
                        </div>
                        <div>
                          <div class="text-dark" style="font-weight:700; font-size:.95rem;">{{ $k->nama_kelas }}</div>
                          <div style="font-size:.78rem; color:#6b7280;">{{ $k->deskripsi ?: 'Kelas fitness profesional.' }}</div>
                        </div>
                      </div>
                      <hr style="margin:.5rem 0; border-color:#e5e7eb;">
                      <div style="font-size:.82rem; color:#4b5563;">
                        <div class="mb-1"><i class="bi bi-calendar3 me-2 text-success"></i>{{ \Carbon\Carbon::parse($k->jadwal)->translatedFormat('D, d M Y H:i') }}</div>
                        <div class="mb-1"><i class="bi bi-people me-2 text-success"></i>Kuota: {{ $k->kuota }} orang &nbsp;|&nbsp; Sisa: <strong style="color:{{ $sisa <= 5 ? '#dc2626' : '#065f46' }};">{{ $sisa }} tempat</strong></div>
                        <div><i class="bi bi-tag me-2 text-success"></i>Harga: <strong style="color:#27AE60;">Rp {{ number_format($k->harga, 0, ',', '.') }}/sesi</strong></div>
                      </div>
                    </div>

                    {{-- Info Pembayaran --}}
                    <div class="p-3 mb-3" style="background:#fffbeb; border-radius:10px; border:1px solid #fde68a;">
                      <div style="font-size:.82rem; color:#92400e;">
                        <i class="bi bi-info-circle me-1"></i>
                        Pembayaran dilakukan <strong>langsung di tempat</strong> saat kamu datang ke gym.
                      </div>
                    </div>

                    {{-- Catatan Opsional --}}
                    <div class="mb-2">
                      <label class="form-label fw-semibold text-dark" style="font-size:.85rem;">
                        Catatan <span style="color:#9ca3af; font-weight:400;">(opsional)</span>
                      </label>
                      <textarea name="catatan" class="form-control" rows="2"
                        style="border-radius:8px; font-size:.85rem; background: #ffffff; color: #333;"
                        placeholder="Contoh: saya pemula, ada cedera lutut, dll."></textarea>
                    </div>

                  </div>
                  <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm text-white px-4" style="background:#27AE60; border-radius:8px; border:none;">
                      <i class="bi bi-calendar-check me-1"></i>Konfirmasi Booking
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          @endauth

        @endforeach
      </div>
    @endif
  </div>
</section>

<!-- LAYANAN -->
<section class="section-dark py-5" id="layanan">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-tag">Fasilitas</span>
      <h2 class="section-title">LAYANAN UNGGULAN KAMI</h2>
      <p class="section-sub">Semua yang kamu butuhkan untuk perjalanan fitness terbaik</p>
    </div>
    <div class="row g-4">
      @foreach([
        ['bi-person-workspace','Personal Trainer','Didampingi trainer profesional bersertifikat.'],
        ['bi-graph-up-arrow','Tracking Progress','Pantau perkembangan fisik kamu setiap minggu.'],
        ['bi-chat-dots','Konsultasi Gratis','Konsultasikan program diet dan olahraga.'],
        ['bi-cash-coin','Bayar di Tempat','Bayar langsung saat datang, cash atau transfer.'],
        ['bi-calendar-check','Booking Online','Booking kelas kapan saja lewat website.'],
        ['bi-trophy','Program Reward','Reward spesial untuk member setia.'],
      ] as $l)
        <div class="col-md-6 col-lg-4">
          <div class="layanan-card">
            <i class="bi {{ $l[0] }} layanan-icon"></i>
            <h5>{{ $l[1] }}</h5>
            <p>{{ $l[2] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- KONTAK -->
<section class="section-darker py-5" id="kontak">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-tag">Hubungi Kami</span>
      <h2 class="section-title">INFORMASI KONTAK</h2>
    </div>
    <div class="row g-4 justify-content-center">
      @foreach([
        ['bi-geo-alt','Alamat','Jl. Sektor 13 No 46, Ciledug, Tangerang'],
        ['bi-telephone','Telepon','0812-9797-7418'],
        ['bi-clock','Jam Buka','Sen–Sab: 07.30–20.30'],
        ['bi-envelope','Email','Novasucisari99@gmail.com'],
      ] as $k)
        <div class="col-md-6 col-lg-3">
          <div class="kontak-card text-center">
            <i class="bi {{ $k[0] }}" style="font-size:2rem;margin-bottom:1rem;display:block;color:var(--green-primary);"></i>
            <h6>{{ $k[1] }}</h6>
            <p style="color:var(--text-muted);font-size:.83rem;margin:0;">{{ $k[2] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="hhfit-footer py-4">
  <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div class="d-flex align-items-center gap-2">
      <img src="/img/logo-hhfit.png" alt="HH-FIT" style="height:28px;width:auto;">
      <span class="brand-name" style="font-size:1rem;">HH-FIT</span>
    </div>
    <p class="footer-copy">© {{ date('Y') }} HH-FIT Fitness Center. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/hhfit.js"></script>
<script>
window.addEventListener('scroll', () => {
  const pct = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
  document.getElementById('scrollBar').style.width = pct + '%';
  document.querySelector('.hhfit-navbar').classList.toggle('scrolled', window.scrollY > 50);
});
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) { e.preventDefault(); target.scrollIntoView({ behavior:'smooth', block:'start' }); }
  });
});
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    const el = entry.target;
    const target = parseInt(el.dataset.target) || 0;
    let current = 0;
    const step = Math.ceil(target / 40);
    const timer = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = current;
      if (current >= target) clearInterval(timer);
    }, 40);
    observer.unobserve(el);
  });
}, { threshold: 0.5 });
document.querySelectorAll('.counter').forEach(c => observer.observe(c));
document.querySelectorAll('.kuota-fill').forEach(bar => {
  setTimeout(() => { bar.style.width = bar.dataset.width + '%'; }, 500);
});
</script>
</body>
</html>