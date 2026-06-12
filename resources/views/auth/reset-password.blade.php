<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <link rel="icon" type="image/png" href="{{ asset('img/logo-hhfit.png') }}"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Reset Password - HHFit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('css/user-style.css') }}"/>
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #f0faf4 0%, #e8f5e9 100%); }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(39,174,96,0.12);
            padding: 2.5rem;
            width: 100%;
            max-width: 440px;
        }
        .auth-logo { height: 48px; width: auto; }
        .auth-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            color: #1a3a2a;
            letter-spacing: 1px;
        }
        .auth-subtitle { color: #6c757d; font-size: .9rem; }
        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e0e0e0;
            padding: .75rem 1rem;
            font-family: 'Poppins', sans-serif;
            font-size: .9rem;
            transition: border-color .2s;
        }
        .form-control:focus {
            border-color: #27AE60;
            box-shadow: 0 0 0 3px rgba(39,174,96,.1);
        }
        .form-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: .85rem;
            color: #1a3a2a;
        }
        .btn-login {
            background: linear-gradient(135deg, #27AE60, #2ECC71);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: .8rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: .95rem;
            width: 100%;
            transition: opacity .2s, transform .2s;
        }
        .btn-login:hover { opacity: .9; transform: translateY(-1px); color: #fff; }
        .auth-link { color: #27AE60; font-weight: 600; text-decoration: none; }
        .auth-link:hover { color: #1E8449; text-decoration: underline; }
        .icon-wrapper {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #e8f5e9, #f0faf4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

<div class="auth-card">
    <div class="text-center mb-4">
        <img src="{{ asset('img/logo-hhfit.png') }}" alt="HH-FIT" class="auth-logo mb-3">
        <div class="icon-wrapper">
            <i class="bi bi-shield-lock" style="font-size:2rem;color:#27AE60;"></i>
        </div>
        <h1 class="auth-title">RESET PASSWORD</h1>
        <p class="auth-subtitle">Masukkan password baru kamu di bawah ini.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3 py-2 px-3" style="font-size:.85rem;">
            <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $email) }}" placeholder="email@example.com" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" required>
        </div>
        <button type="submit" class="btn-login">
            <i class="bi bi-check-circle me-2"></i>Reset Password
        </button>
    </form>

    <p class="text-center mt-4 mb-0" style="font-size:.88rem;">
        <a href="{{ route('login') }}" class="auth-link">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Login
        </a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>