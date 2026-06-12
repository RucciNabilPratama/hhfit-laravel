<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'HH-FIT') — Member</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <style>
    :root { --primary:#1a7a4a; --primary-dark:#0d5c34; --gold:#C9A84C; }
    body { font-family:'Poppins',sans-serif; background:#f4f6f9; margin:0; padding-top:64px; }
    .navbar-hhfit { background:linear-gradient(135deg,#0d2018,#0f2a1a); border-bottom:1px solid rgba(201,168,76,.15); height:64px; position:fixed; top:0; left:0; right:0; z-index:1000; display:flex; align-items:center; padding:0 1.5rem; }
    .navbar-brand-text { font-size:1.05rem; font-weight:700; color:var(--gold); letter-spacing:1px; text-decoration:none; }
    .navbar-brand-sub { font-size:.6rem; color:#4a6a50; letter-spacing:2px; text-transform:uppercase; }
    .nav-links { display:flex; align-items:center; gap:.25rem; margin-left:2rem; }
    .nav-links a { color:#8a9e8d; font-size:.83rem; font-weight:500; text-decoration:none; padding:.45rem .85rem; border-radius:8px; transition:.2s; display:flex; align-items:center; gap:.4rem; }
    .nav-links a:hover, .nav-links a.active { background:rgba(201,168,76,.1); color:var(--gold); }
    .nav-links a i { font-size:.95rem; }
    .navbar-right { margin-left:auto; display:flex; align-items:center; gap:.75rem; }
    .user-avatar { width:34px; height:34px; border-radius:50%; background:linear-gradient(135deg,#1a7a4a,#0d5c34); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:.85rem; cursor:pointer; }
    .cart-btn { position:relative; color:#8a9e8d; font-size:1.1rem; text-decoration:none; padding:.3rem .5rem; border-radius:8px; transition:.2s; }
    .cart-btn:hover { background:rgba(201,168,76,.1); color:var(--gold); }
    .cart-badge { position:absolute; top:-2px; right:-2px; background:#dc2626; color:#fff; font-size:.55rem; font-weight:700; padding:1px 5px; border-radius:10px; }
    .notif-btn { position:relative; color:#8a9e8d; font-size:1.1rem; text-decoration:none; padding:.3rem .5rem; border-radius:8px; transition:.2s; }
    .notif-btn:hover { background:rgba(201,168,76,.1); color:var(--gold); }
    .notif-badge { position:absolute; top:-2px; right:-2px; background:#dc2626; color:#fff; font-size:.55rem; font-weight:700; padding:1px 5px; border-radius:10px; }
    .main-content { padding:1.5rem; max-width:1200px; margin:0 auto; }
    .card { border:none; border-radius:14px; box-shadow:0 2px 12px rgba(0,0,0,.08); }
    .card:hover { box-shadow:0 4px 20px rgba(0,0,0,.12); }
    .badge { font-size:.72rem; font-weight:600; padding:4px 10px; border-radius:6px; }
    .navbar-toggler-hhfit { background:none; border:none; color:#8a9e8d; font-size:1.3rem; cursor:pointer; display:none; }
    .mobile-menu { display:none; position:fixed; top:64px; left:0; right:0; background:#0f2a1a; border-bottom:1px solid rgba(201,168,76,.1); padding:1rem; z-index:999; }
    .mobile-menu a { display:flex; align-items:center; gap:.6rem; padding:.6rem 1rem; color:#8a9e8d; font-size:.85rem; text-decoration:none; border-radius:8px; margin-bottom:.2rem; }
    .mobile-menu a:hover, .mobile-menu a.active { background:rgba(201,168,76,.1); color:var(--gold); }
    @media(max-width:768px) {
      .nav-links { display:none; }
      .navbar-toggler-hhfit { display:block; }
    }
  </style>
</head>
<body>

<nav class="navbar-hhfit">
  <a href="{{ route('user.index') }}" style="display:flex;align-items:center;gap:.6rem;text-decoration:none;">
    <img src="{{ asset('img/logo-hhfit.png') }}" alt="HH-FIT" style="width:32px;height:32px;object-fit:contain;"
      onerror="this.style.display='none';document.getElementById('userLogoFallback').style.display='flex'">
    <div id="userLogoFallback" style="display:none;width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#C9A84C,#a07830);align-items:center;justify-content:center;">
      <i class="bi bi-lightning-charge-fill" style="color:#0d1a0f;font-size:1rem;"></i>
    </div>
    <div>
      <div class="navbar-brand-text">HH-FIT</div>
      <div class="navbar-brand-sub">Member Area</div>
    </div>
  </a>

  <div class="nav-links">
    <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.index') ? 'active' : '' }}">
      <i class="bi bi-house"></i>Home
    </a>
    <a href="{{ route('user.produk') }}" class="{{ request()->routeIs('user.produk*') ? 'active' : '' }}">
      <i class="bi bi-box-seam"></i>Produk
    </a>
    <a href="{{ route('user.kelas') }}" class="{{ request()->routeIs('user.kelas*') ? 'active' : '' }}">
      <i class="bi bi-collection"></i>Kelas
    </a>
    @auth
    <a href="{{ route('user.konsultasi') }}" class="{{ request()->routeIs('user.konsultasi*') ? 'active' : '' }}">
      <i class="bi bi-chat-dots"></i>Konsultasi
    </a>
    <a href="{{ route('user.riwayat') }}" class="{{ request()->routeIs('user.riwayat*') ? 'active' : '' }}">
      <i class="bi bi-clock-history"></i>Riwayat
    </a>
    <a href="{{ route('user.progres') }}" class="{{ request()->routeIs('user.progres*') ? 'active' : '' }}">
      <i class="bi bi-graph-up"></i>Progress
    </a>
    @endauth
  </div>

  <div class="navbar-right">
    @auth
      @php
        $notifCount = \App\Models\Notifikasi::where('id_user', auth()->id())
                        ->where('is_read', 0)->count();
      @endphp

      {{-- Tombol Notifikasi --}}
      <a href="{{ route('user.notifikasi') }}" class="notif-btn">
        <i class="bi bi-bell"></i>
        @if($notifCount > 0)
          <span class="notif-badge">{{ $notifCount > 9 ? '9+' : $notifCount }}</span>
        @endif
      </a>

      {{-- Tombol Keranjang --}}
      <a href="{{ route('user.keranjang') }}" class="cart-btn">
        <i class="bi bi-cart3"></i>
        @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
        @if($cartCount > 0)
          <span class="cart-badge">{{ $cartCount }}</span>
        @endif
      </a>

      <div class="dropdown">
        <div class="user-avatar" data-bs-toggle="dropdown">
          {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <ul class="dropdown-menu dropdown-menu-end" style="font-size:.83rem;border-radius:12px;">
          <li><a class="dropdown-item" href="{{ route('user.profil') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
          <li><a class="dropdown-item" href="{{ route('user.progres') }}"><i class="bi bi-graph-up me-2"></i>Progress</a></li>
          <li><a class="dropdown-item" href="{{ route('user.notifikasi') }}">
            <i class="bi bi-bell me-2"></i>Notifikasi
            @if($notifCount > 0)
              <span class="badge ms-1" style="background:#dc2626;color:#fff;">{{ $notifCount }}</span>
            @endif
          </a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
            </form>
          </li>
        </ul>
      </div>
    @else
      <a href="{{ route('login') }}" class="btn btn-sm me-1"
        style="color:#C9A84C;border:1px solid rgba(201,168,76,.4);border-radius:8px;padding:.35rem .9rem;font-size:.83rem;">
        <i class="bi bi-box-arrow-in-right me-1"></i>Login
      </a>
      <a href="{{ route('register') }}" class="btn btn-sm"
        style="background:#1a7a4a;color:#fff;border-radius:8px;padding:.35rem .9rem;font-size:.83rem;">
        <i class="bi bi-person-plus me-1"></i>Daftar
      </a>
    @endauth
    <button class="navbar-toggler-hhfit" onclick="document.getElementById('mobileMenu').style.display = document.getElementById('mobileMenu').style.display === 'block' ? 'none' : 'block'">
      <i class="bi bi-list"></i>
    </button>
  </div>
</nav>

{{-- Mobile Menu --}}
<div class="mobile-menu" id="mobileMenu">
  <a href="{{ route('user.index') }}"  class="{{ request()->routeIs('user.index')   ? 'active' : '' }}"><i class="bi bi-house"></i>Home</a>
  <a href="{{ route('user.produk') }}" class="{{ request()->routeIs('user.produk*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i>Produk</a>
  <a href="{{ route('user.kelas') }}"  class="{{ request()->routeIs('user.kelas*')  ? 'active' : '' }}"><i class="bi bi-collection"></i>Kelas</a>
  @auth
  <a href="{{ route('user.konsultasi') }}" class="{{ request()->routeIs('user.konsultasi*') ? 'active' : '' }}"><i class="bi bi-chat-dots"></i>Konsultasi</a>
  <a href="{{ route('user.riwayat') }}"    class="{{ request()->routeIs('user.riwayat*')    ? 'active' : '' }}"><i class="bi bi-clock-history"></i>Riwayat</a>
  <a href="{{ route('user.progres') }}"    class="{{ request()->routeIs('user.progres*')    ? 'active' : '' }}"><i class="bi bi-graph-up"></i>Progress</a>
  <a href="{{ route('user.profil') }}"     class="{{ request()->routeIs('user.profil*')     ? 'active' : '' }}"><i class="bi bi-person"></i>Profil</a>
  <a href="{{ route('user.notifikasi') }}" class="{{ request()->routeIs('user.notifikasi*') ? 'active' : '' }}">
    <i class="bi bi-bell"></i>Notifikasi
    @if($notifCount > 0)
      <span class="badge ms-1" style="background:#dc2626;color:#fff;">{{ $notifCount }}</span>
    @endif
  </a>
  @else
  <a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i>Login</a>
  <a href="{{ route('register') }}"><i class="bi bi-person-plus"></i>Daftar</a>
  @endauth
</div>

<div class="main-content">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius:10px;">
      <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius:10px;">
      <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>