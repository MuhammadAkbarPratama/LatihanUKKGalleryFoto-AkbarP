@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="bg-white p-5 shadow-sm border">
                <h2 class="mb-4" style="font-family: 'Playfair Display', serif;">Tambah Foto Baru</h2>
                
                <form action="{{ route('fotos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="small fw-bold text-uppercase opacity-50">Foto</label>
                        <input type="file" name="file" class="form-control rounded-0" required>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-uppercase opacity-50">Judul</label>
                        <input type="text" name="JudulFoto" class="form-control rounded-0" placeholder="e.g. Morning Mist" required>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-uppercase opacity-50">Pilih Album / kosong</label>
                        <select name="AlbumID" class="form-select rounded-0">
                            <option value="">Pilih Album / Kosong</option>
                            @foreach($albums as $album)
                                <option value="{{ $album->AlbumID }}">{{ $album->NamaAlbum }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-uppercase opacity-50">Deskripsi</label>
                        <textarea name="DeskripsiFoto" class="form-control rounded-0" rows="4" placeholder="Deskripsikan foto yang di unggah" required></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark rounded-0 py-3 fw-bold">Tambah Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection