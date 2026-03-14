@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5 animate__animated animate__fadeIn">
        <h1 class="display-4" style="font-family: 'Playfair Display', serif;">{{ $album->NamaAlbum }}</h1>
        <p class="text-muted mx-auto" style="max-width: 600px;">{{ $album->Deskripsi }}</p>
        <div class="gold-line"></div>
        <small class="text-uppercase letter-spacing-2">Ditambah oleh  {{ Auth::user()->nama_lengkap }}</small>
    </div>

    <div class="row g-4 mt-4">
        @forelse($album->fotos as $foto)
        <div class="col-md-6 col-lg-4 animate__animated animate__fadeInUp">
            <div class="position-relative overflow-hidden shadow-sm" style="height: 350px;">
                <img src="{{ asset('img/' . $foto->LokasiFile) }}" class="w-100 h-100 object-fit-cover transition-all" style="object-fit: cover;">
                
                <a href="{{ route('fotos.show', $foto->FotoID) }}" class="stretched-link">
                    <div class="position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(transparent, rgba(10, 46, 42, 0.8));">
                        <h5 class="text-white mb-0" style="font-family: 'Playfair Display', serif;">{{ $foto->JudulFoto }}</h5>
                        <small class="text-white-50">{{ \Carbon\Carbon::parse($foto->TanggalUnggah)->format('M Y') }}</small>
                    </div>
                </a>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted italic">Tidak ada Foto </p>
            <a href="{{ route('fotos.create') }}?album_id={{ $album->AlbumID }}" class="text-decoration-none fw-bold" style="color: var(--accent-gold);">Tambah FotoMu</a>
        </div>
        @endforelse
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('albums.index') }}" class="btn btn-outline-dark px-4 btn-sm">Kembali</a>
    </div>
</div>
@endsection