<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'Dashboard') — HH-FIT Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <style>
    :root{--primary:#1a7a4a;--sidebar-w:250px;--header-h:64px;}
    body{font-family:'Poppins',sans-serif;background:#f4f6f9;margin:0;}
    .sidebar{position:fixed;top:0;left:0;width:var(--sidebar-w);height:100vh;background:linear-gradient(180deg,#0d2018,#0f2a1a);border-right:1px solid rgba(201,168,76,.1);z-index:1000;overflow-y:auto;transition:.3s;}
    .sidebar-brand{padding:1.2rem 1.4rem;border-bottom:1px solid rgba(201,168,76,.1);display:flex;align-items:center;gap:.75rem;}
    .brand-logo{width:36px;height:36px;background:linear-gradient(135deg,#C9A84C,#a07830);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#0d1a0f;flex-shrink:0;}
    .brand-text{font-size:1.05rem;font-weight:700;color:#C9A84C;letter-spacing:1px;}
    .brand-sub2{font-size:.6rem;color:#4a6a50;letter-spacing:2px;text-transform:uppercase;}
    .nav-section{padding:.6rem 1rem .25rem;font-size:.65rem;font-weight:700;color:#4a6a50;text-transform:uppercase;letter-spacing:1.5px;}
    .nav-item a{display:flex;align-items:center;gap:.7rem;padding:.6rem 1.2rem;color:#8a9e8d;font-size:.83rem;font-weight:500;text-decoration:none;border-radius:8px;margin:.1rem .6rem;transition:.2s;position:relative;}
    .nav-item a:hover,.nav-item a.active{background:rgba(201,168,76,.1);color:#C9A84C;}
    .nav-item a i{font-size:1rem;width:18px;text-align:center;}
    .nav-badge{background:#dc2626;color:#fff;font-size:.6rem;font-weight:700;padding:2px 6px;border-radius:10px;margin-left:auto;}
    .admin-header{position:fixed;top:0;left:var(--sidebar-w);right:0;height:var(--header-h);background:#fff;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;padding:0 1.5rem;z-index:999;box-shadow:0 1px 4px rgba(0,0,0,.06);}
    .page-heading{font-size:1.05rem;font-weight:700;color:#111827;}
    .admin-avatar{width:36px;height:36px;background:linear-gradient(135deg,#1a7a4a,#0d5c34);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.9rem;}
    .admin-main{margin-left:var(--sidebar-w);padding-top:var(--header-h);min-height:100vh;}
    .main-content{padding:1.5rem;}
    .stat-card{border-radius:14px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.08);transition:.25s;}
    .stat-card:hover{transform:translateY(-3px);box-shadow:0 6px 24px rgba(0,0,0,.12);}
    .table{font-size:.83rem;}
    .table th{font-weight:600;color:#6b7280;font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;}
    .badge{font-size:.72rem;font-weight:600;padding:4px 10px;border-radius:6px;}
    @media(max-width:768px){
      .sidebar{transform:translateX(-100%)}
      .sidebar.open{transform:translateX(0)}
      .admin-header{left:0}
      .admin-main{margin-left:0}
    }
  </style>
</head>
<body>

<div class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <img src="{{ asset('img/logo-hhfit.png') }}" alt="HH-FIT" style="width:36px;height:36px;object-fit:contain;"
         onerror="this.style.display='none';document.getElementById('adminLogoFallback').style.display='flex'">
    <div id="adminLogoFallback" class="brand-logo" style="display:none;"><i class="bi bi-lightning-charge-fill"></i></div>
    <div><div class="brand-text">HH-FIT</div><div class="brand-sub2">Admin Panel</div></div>
  </div>

  <div class="py-2">
    <div class="nav-section">Utama</div>
    <div class="nav-item">
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>Dashboard
      </a>
    </div>
    <div class="nav-item">
      <a href="{{ route('admin.member.index') }}" class="{{ request()->routeIs('admin.member*') ? 'active' : '' }}">
        <i class="bi bi-people"></i>Member
      </a>
    </div>

    <div class="nav-section">Kelas & Booking</div>
    <div class="nav-item">
      <a href="{{ route('admin.kelas.index') }}" class="{{ request()->routeIs('admin.kelas*') ? 'active' : '' }}">
        <i class="bi bi-collection"></i>Kelas
      </a>
    </div>
    <div class="nav-item">
      <a href="{{ route('admin.booking.index') }}" class="{{ request()->routeIs('admin.booking*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i>Booking & Absensi
      </a>
    </div>
    <div class="nav-item">
      <a href="#" class="{{ request()->routeIs('admin.pembayaran*') ? 'active' : '' }}">
        <i class="bi bi-credit-card"></i>Pembayaran
        @if(($badgeBayar ?? 0) > 0)
          <span class="nav-badge">{{ $badgeBayar }}</span>
        @endif
      </a>
    </div>

    <div class="nav-section">Produk Herbalife</div>
    <div class="nav-item">
      <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i>Produk
      </a>
    </div>
    <div class="nav-item">
      <a href="{{ route('admin.transaksi.index') }}" class="{{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}">
        <i class="bi bi-cart-check"></i>Transaksi Produk
      </a>
    </div>

    <div class="nav-section">Laporan</div>
    <div class="nav-item">
      <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line"></i>Laporan Keuangan
      </a>
    </div>

    <div class="nav-section">Lainnya</div>
    <div class="nav-item">
      <a href="{{ route('admin.konsultasi.index') }}" class="{{ request()->routeIs('admin.konsultasi*') ? 'active' : '' }}">
        <i class="bi bi-chat-dots"></i>Konsultasi
        @if(($badgeKonsul ?? 0) > 0)
          <span class="nav-badge">{{ $badgeKonsul }}</span>
        @endif
      </a>
    </div>
    <hr style="border-color:rgba(201,168,76,.1);margin:.5rem 1rem;">
    <div class="nav-item">
      <a href="{{ route('user.index') }}" target="_blank">
        <i class="bi bi-box-arrow-up-right"></i>Lihat Website
      </a>
    </div>
    <div class="nav-item">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
          style="background:none;border:none;width:100%;text-align:left;display:flex;align-items:center;gap:.7rem;padding:.6rem 1.2rem;color:#8a9e8d;font-size:.83rem;font-weight:500;border-radius:8px;margin:.1rem .6rem;transition:.2s;cursor:pointer;"
          onmouseover="this.style.background='rgba(201,168,76,.1)';this.style.color='#C9A84C'"
          onmouseout="this.style.background='none';this.style.color='#8a9e8d'">
          <i class="bi bi-box-arrow-right" style="font-size:1rem;width:18px;text-align:center;"></i>Logout
        </button>
      </form>
    </div>
  </div>
</div>

<div class="admin-header">
  <div class="d-flex align-items-center gap-3">
    <button class="btn btn-sm d-md-none" onclick="document.getElementById('sidebar').classList.toggle('open')" style="border:none;background:none;">
      <i class="bi bi-list fs-4"></i>
    </button>
    <div class="page-heading">@yield('title', 'Dashboard')</div>
  </div>
  <div class="d-flex align-items-center gap-3">
    @if(($badgeBayar ?? 0) > 0)
    <a href="#" class="position-relative text-decoration-none" style="color:#dc2626;font-size:.82rem;">
      <i class="bi bi-bell-fill"></i>
      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.55rem;">{{ $badgeBayar }}</span>
    </a>
    @endif
    <span style="font-size:.82rem;color:#6b7280;">{{ auth()->user()->name }}</span>
    <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
  </div>
</div>

<div class="admin-main">
  <div class="main-content">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:10px;">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:10px;">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @yield('content')

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/hhfit.js') }}"></script>
</body>
</html>