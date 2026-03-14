@extends('layouts.app')

@section('content')
<style>
    .gallery-title { font-family: 'Playfair Display', serif; color: var(--luxury-emerald); font-size: 3.5rem; text-align: center; }
    .photo-card { border: none; margin-bottom: 3rem; background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    .photo-wrapper { position: relative; overflow: hidden; border-radius: 4px; }
    .photo-img { width: 100%; height: 450px; object-fit: cover; transition: 0.5s; }
    .photo-card:hover .photo-img { transform: scale(1.02); }
    
    /* Overlay minimalis untuk judul saja */
    .photo-overlay { position: absolute; bottom: 0; left: 0; width: 100%; padding: 20px; background: linear-gradient(transparent, rgba(0,0,0,0.7)); opacity: 0; transition: 0.4s; }
    .photo-card:hover .photo-overlay { opacity: 1; }

    /* Area Interaksi Bawah */
    .interaction-bar { padding-top: 15px; border-top: 1px solid #eee; margin-top: 15px; }
    .action-btn { background: none; border: none; font-size: 1.4rem; transition: 0.2s; display: flex; align-items: center; gap: 8px; text-decoration: none; color: var(--luxury-emerald); padding: 0; }
    .action-btn:hover { transform: scale(1.1); }
    .count-text { font-size: 1rem; font-weight: 600; color: #555; }
    
    .fab-upload { position: fixed; bottom: 40px; right: 40px; background: var(--luxury-emerald); color: var(--accent-gold); width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 1000; text-decoration: none; font-size: 35px; box-shadow: 0 10px 20px rgba(0,0,0,0.2); border: 2px solid var(--accent-gold); }
</style>

<div class="container pb-5">
    <div class="mb-5 mt-4 text-center">
        <h1 class="gallery-title">Koleksi Agung</h1>
        <div style="width: 100px; height: 3px; background: var(--accent-gold); margin: 10px auto;"></div>
        <p class="text-muted text-uppercase letter-spacing-2">Lensa kejujuran alam yang terabadikan</p>
    </div>

    <div class="row g-4">
        @foreach($fotos as $foto)
        <div class="col-md-6 col-lg-4">
            <div class="photo-card">
                <div class="photo-wrapper">
                    <a href="{{ route('fotos.show', $foto->FotoID) }}">
                        <img src="{{ asset('img/' . $foto->LokasiFile) }}" class="photo-img">
                    </a>
                    <div class="photo-overlay">
                        <h4 class="text-white m-0">{{ $foto->JudulFoto }}</h4>
                        <small style="color: var(--accent-gold)">Oleh: {{ $foto->user->NamaLengkap ?? 'Anonim' }}</small>
                    </div>
                </div>

                <div class="mt-3">
                    <small class="text-uppercase fw-bold" style="color: var(--accent-gold); letter-spacing: 1px;">
                        📁 {{ $foto->album->NamaAlbum ?? 'Umum' }}
                    </small>
                </div>

                <div class="interaction-bar d-flex align-items-center gap-4">
    @auth
        @php
            $sudahLike = false;
            if ($foto->likes) {
                foreach ($foto->likes as $l) {
                    if ($l->UserID == Auth::id()) {
                        $sudahLike = true;
                        break;
                    }
                }
            }
        @endphp
        
        <form action="{{ url('/galeri/'.$foto->FotoID.'/like') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="action-btn">
                @if($sudahLike)
                    <span style="color: #e74c3c">❤️</span>
                @else
                    <span style="color: #bbb">🤍</span>
                @endif
                <span class="count-text">{{ $foto->likes_count ?? 0 }}</span>
            </button>
        </form>
    @else
        <div class="action-btn">
            <span style="color: #bbb">🤍</span>
            <span class="count-text">{{ $foto->likes_count ?? 0 }}</span>
        </div>
    @endauth

    <a href="{{ route('fotos.show', $foto->FotoID) }}" class="action-btn">
        <span>💬</span>
        <span class="count-text">{{ $foto->komentars_count ?? 0 }}</span>
    </a>
</div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@auth
<a href="{{ route('fotos.create') }}" class="fab-upload shadow-lg">+</a>
@endauth
@endsection