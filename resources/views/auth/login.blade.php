@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    .auth-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(197, 160, 89, 0.3);
        box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        border-radius: 0; 
    }

    .form-control {
        background-color: transparent;
        border: none;
        border-bottom: 1px solid #ccc;
        border-radius: 0;
        padding: 10px 5px;
        transition: 0.3s;
    }

    .form-control:focus {
        background-color: transparent;
        box-shadow: none;
        border-color: var(--accent-gold);
    }

    .login-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--muted-text);
        font-weight: 600;
    }

    .btn-login {
        background-color: var(--luxury-emerald);
        color: var(--accent-gold);
        border: 1px solid var(--luxury-emerald);
        letter-spacing: 3px;
        font-weight: 700;
        transition: 0.4s;
        border-radius: 0;
    }

    .btn-login:hover {
        background-color: transparent;
        color: var(--luxury-emerald);
    }
</style>

<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-5 col-lg-4">
        <div class="auth-card p-5 animate__animated animate__fadeInDown">
            
            <div class="text-center mb-5">
                <h2 class="display-6" style="color: var(--luxury-emerald); letter-spacing: -2px; font-family: 'Playfair Display', serif;">Akses Masuk</h2>
                <div class="gold-line mx-auto" style="width: 40px; height: 2px; background: var(--accent-gold); margin-top: 10px;"></div>
                <p class="text-muted small mt-3">Selamat datang kembali di lingkaran eksklusif kami</p>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <label class="login-label d-block mb-1">Nama Pengguna</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan identitas Anda" required autofocus>
                    @error('username')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-5 animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                    <label class="login-label d-block mb-1">Kunci Rahasia</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    @error('password')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">
                    <button type="submit" class="btn btn-login w-100 py-3 mb-4">
                        BUKA GALERI
                    </button>
                </div>
            </form>

            <div class="text-center animate__animated animate__fadeIn" style="animation-delay: 0.8s;">
                <p class="small text-muted mb-0">Belum memiliki undangan?</p>
                <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: var(--accent-gold); font-size: 0.8rem; letter-spacing: 1px;">AJUKAN AKSES</a>
            </div>
        </div>
    </div>
</div>
@endsection