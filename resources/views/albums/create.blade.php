@extends('layouts.app')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6">
        <div class="bg-white p-5 shadow-sm border animate__animated animate__fadeIn">
            <div class="text-center mb-5">
                <h2 style="font-family: 'Playfair Display', serif;">Album Baru</h2>
                <div class="gold-line"></div>
            </div>

            <form action="{{ route('albums.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="small text-uppercase fw-bold letter-spacing-1 mb-2">NAMA ALBUM</label>
                    <input type="text" name="NamaAlbum" class="form-control border-0 border-bottom rounded-0 px-0" placeholder="Kreasikan Nama" required>
                </div>

                <div class="mb-5">
                    <label class="small text-uppercase fw-bold letter-spacing-1 mb-2">DESKRIPSI</label>
                    <textarea name="Deskripsi" class="form-control border-0 border-bottom rounded-0 px-0" rows="3" placeholder="Deskripsikan Album Sesuka Hati" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 mb-3">Tambah Album</button>
                <div class="text-center">
                    <a href="{{ route('albums.index') }}" class="text-muted small text-decoration-none">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection