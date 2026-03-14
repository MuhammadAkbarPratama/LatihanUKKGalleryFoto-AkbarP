@extends('layouts.app')

@section('content')
<style>
    .show-wrapper {
        background: #f8f9fa;
        min-height: 100vh;
        padding-top: 2rem;
        padding-bottom: 4rem;
    }
    .glass-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        border: 1px solid rgba(197, 160, 89, 0.2);
    }
    .photo-display {
        background: #1a1a1a;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 500px;
    }
    .photo-display img {
        max-width: 100%;
        max-height: 80vh;
        object-fit: contain;
    }
    .info-panel {
        padding: 2.5rem;
    }
    .meta-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #c5a059;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .btn-like {
        border: 1px solid #ddd;
        background: white;
        transition: 0.3s;
        border-radius: 50px;
        padding: 8px 25px;
    }
    .btn-like.liked {
        background: #e74c3c;
        color: white;
        border-color: #e74c3c;
    }
    .comment-list {
        max-height: 300px;
        overflow-y: auto;
        margin-top: 1rem;
        padding-right: 10px;
    }
    .comment-item {
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }
    .comment-user {
        font-weight: 700;
        font-size: 0.85rem;
        color: #0a2e2a;
    }
    .comment-text {
        font-size: 0.9rem;
        color: #555;
        margin: 0;
    }
</style>

<div class="show-wrapper">
    <div class="container">
        <div class="glass-card">
            <div class="row g-0">
                <div class="col-lg-8 photo-display">
                    <img src="{{ asset('img/' . $foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}">
                </div>

                <div class="col-lg-4">
                    <div class="info-panel">
                        <div class="mb-4">
                            <h2 style="font-family: 'Playfair Display', serif;">{{ $foto->JudulFoto }}</h2>
                            <p class="text-muted small">By <strong>{{ $foto->user->NamaLengkap ?? $foto->user->username }}</strong></p>
                        </div>

                        <div class="mb-4">
                            <p class="meta-label">Deskripsi</p>
                            <p class="text-secondary small">{{ $foto->DeskripsiFoto }}</p>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                            @auth
                            <form action="{{ route('foto.like', $foto->FotoID) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-like btn-sm {{ $userHasLiked ? 'liked' : '' }}">
                                    ❤ {{ $userHasLiked ? 'Liked' : 'Like' }}
                                </button>
                            </form>
                            @else
                            <button class="btn btn-like btn-sm disabled">❤ Like</button>
                            @endauth
                            <span class="fw-bold small text-muted">{{ $foto->likes_count ?? 0 }} Likes</span>
                        </div>

                        <div class="comment-section">
                            <p class="meta-label">Komentar</p>
                            <div class="comment-list">
                                @forelse($foto->komentars as $komentar)
                                <div class="comment-item">
                                    <span class="comment-user">{{ $komentar->user->NamaLengkap ?? $komentar->user->username }}</span>
                                    <p class="comment-text">{{ $komentar->IsiKomentar }}</p>
                                </div>
                                @empty
                                <p class="text-muted small italic">No reflections yet.</p>
                                @endforelse
                            </div>

                            @auth
                            <form action="{{ route('komentar.store', $foto->FotoID) }}" method="POST" class="mt-3">
                                @csrf
                                <div class="input-group">
                                    <input type="text" name="IsiKomentar" class="form-control form-control-sm" placeholder="Komentar" required>
                                    <button class="btn btn-dark btn-sm" type="submit">Kirim</button>
                                </div>
                            </form>
                            @endauth
                        </div>

                        <div class="mt-5">
                            <a href="{{ route('fotos.index') }}" class="text-muted small text-decoration-none">← Kembali ke Galeri</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection