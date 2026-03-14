@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="mb-5 animate__animated animate__fadeIn">
        <h1 class="display-5">Pengawasan Sistem</h1>
        <p class="text-muted text-uppercase small" style="letter-spacing: 2px;">Statistik dan kendali ekosistem galeri</p>
        <div class="gold-line m-0" style="width: 60px; height: 3px; background: var(--accent-gold);"></div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4 animate__animated animate__fadeInUp">
            <div class="p-4 shadow-sm border-0" style="background: var(--soft-cream); border-left: 4px solid var(--luxury-emerald) !important;">
                <p class="small text-uppercase fw-bold mb-1" style="color: var(--muted-text);">Total Karya</p>
                <h2 class="display-6" style="color: var(--luxury-emerald);">{{ $total_fotos }}</h2>
            </div>
        </div>
        <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
            <div class="p-4 shadow-sm border-0" style="background: var(--soft-cream); border-left: 4px solid var(--accent-gold) !important;">
                <p class="small text-uppercase fw-bold mb-1" style="color: var(--muted-text);">Pengguna Aktif</p>
                <h2 class="display-6" style="color: var(--luxury-emerald);">{{ $total_users }}</h2>
            </div>
        </div>
        <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
            <div class="p-4 shadow-sm border-0" style="background: var(--soft-cream); border-left: 4px solid var(--deep-forest) !important;">
                <p class="small text-uppercase fw-bold mb-1" style="color: var(--muted-text);">Total Album</p>
                <h2 class="display-6" style="color: var(--luxury-emerald);">{{ $total_albums }}</h2>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="p-5 text-white shadow-lg" style="background-color: var(--admin-dark); border: 1px solid var(--accent-gold); border-radius: 10px;">
                <h3 class="mb-4 text-white">Akses Kontrol Cepat</h3>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('admin.fotos') }}" class="btn btn-success px-4 rounded-pill">KELOLA KARYA</a>
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-warning px-4 rounded-pill">DAFTAR PENGGUNA</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection