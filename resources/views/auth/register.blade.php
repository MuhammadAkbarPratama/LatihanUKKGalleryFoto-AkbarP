@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    .auth-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(197, 160, 89, 0.3);
        border-radius: 0px; 
        box-shadow: 0 25px 50px rgba(0,0,0,0.1);
    }

    .form-control {
        background-color: transparent;
        border: none;
        border-bottom: 1px solid #ccc;
        border-radius: 0;
        padding: 10px 5px;
        transition: all 0.3s;
    }

    .form-control:focus {
        background-color: transparent;
        box-shadow: none;
        border-color: var(--accent-gold);
    }

    .register-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--muted-text);
        font-weight: 600;
    }

    .btn-register {
        background-color: var(--luxury-emerald);
        color: var(--accent-gold);
        border: 1px solid var(--luxury-emerald);
        letter-spacing: 2px;
        font-weight: 700;
        transition: 0.4s;
        border-radius: 0;
    }

    .btn-register:hover {
        background-color: transparent;
        color: var(--luxury-emerald);
        border-color: var(--luxury-emerald);
    }
</style>

<div class="row justify-content-center align-items-center" style="min-height: 85vh; padding: 40px 0;">
    <div class="col-md-8 col-lg-6">
        <div class="auth-card p-5 animate__animated animate__fadeIn">
            
            <div class="text-center mb-5">
                <h2 class="display-6" style="color: var(--luxury-emerald); letter-spacing: -1px; font-family: 'Playfair Display', serif;">Pendaftaran Anggota</h2>
                <div class="gold-line mx-auto" style="width: 40px; height: 2px; background: var(--accent-gold); margin-top: 10px;"></div>
                <p class="text-muted small text-uppercase mt-3" style="letter-spacing: 1px;">Jadilah bagian dari koleksi eksklusif kami</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="row g-4">
                @csrf
                <div class="col-md-6 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                    <label class="register-label">Nama Pengguna</label>
                    <input type="text" name="username" class="form-control" placeholder="Contoh: penjelajah_alam" required autofocus>
                </div>

                <div class="col-md-6 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <label class="register-label">Alamat Surel</label>
                    <input type="email" name="email" class="form-control" placeholder="email@anda.com" required>
                </div>

                <div class="col-12 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                    <label class="register-label">Nama Lengkap Sesuai Identitas</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                </div>

                <div class="col-12 animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                    <label class="register-label">Alamat Domisili</label>
                    <textarea name="alamat" class="form-control" rows="1" placeholder="Di mana lokasi Anda saat ini?" required></textarea>
                </div>

                <div class="col-md-6 animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                    <label class="register-label">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="col-md-6 animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">
                    <label class="register-label">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                </div>
                
                <div class="col-12 mt-5 animate__animated animate__fadeInUp" style="animation-delay: 0.7s;">
                    <button type="submit" class="btn btn-register w-100 py-3 shadow">
                        GABUNG KE GALERI
                    </button>
                </div>
            </form>

            <div class="text-center mt-5 animate__animated animate__fadeIn" style="animation-delay: 0.9s;">
                <p class="small text-muted">Sudah menjadi anggota? 
                    <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: var(--accent-gold); letter-spacing: 1px;">MASUK DISINI</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection