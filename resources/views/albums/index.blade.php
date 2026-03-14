@extends('layouts.app')

@section('content')
<style>
    .album-card {
        background: white;
        border: 1px solid rgba(197, 160, 89, 0.2);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
        border-radius: 4px;
    }
    .album-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(10, 46, 42, 0.1);
        border-color: var(--accent-gold);
    }
    .album-count {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 0.7rem;
        letter-spacing: 2px;
        color: var(--accent-gold);
        font-weight: bold;
    }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h1 style="font-family: 'Playfair Display', serif;" class="display-5">Arsip Anda</h1>
            <div class="gold-line m-0" style="width: 40px; height: 2px; background: var(--accent-gold);"></div>
        </div>
        <a href="{{ route('albums.create') }}" class="btn btn-primary px-4 rounded-pill">BUAT ALBUM BARU</a>
    </div>

    <div class="row g-4">
        @forelse($albums as $album)
        <div class="col-md-4 animate__animated animate__fadeInUp">
            <div class="album-card p-5 h-100 d-flex flex-column">
                <span class="album-count text-uppercase">{{ $album->fotos_count ?? 0 }} Karya</span>
                
                <h3 style="font-family: 'Playfair Display', serif;" class="mb-3">{{ $album->NamaAlbum }}</h3>
                <p class="text-muted small flex-grow-1">{{ Str::limit($album->Deskripsi, 100) }}</p>
                
                <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ route('albums.show', $album->AlbumID) }}" class="text-decoration-none fw-bold small" style="color: var(--luxury-emerald); letter-spacing: 1px;">JELAJAHI →</a>
                    
                    <form action="{{ route('albums.destroy', $album->AlbumID) }}" method="POST" onsubmit="return confirm('Hapus seluruh arsip album ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-link text-danger p-0 border-0 btn-sm text-decoration-none">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted italic">Arsip Anda masih kosong. Mulailah dengan membuat koleksi bertema.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection