@extends('layouts.app')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-lg-11">
        <div class="shadow-lg overflow-hidden border-0" style="background: var(--soft-cream);">
            <div class="row g-0">
                <div class="col-md-5 d-flex align-items-center justify-content-center p-5" style="background-color: var(--admin-dark);">
                    <div class="text-center w-100">
                        <p class="text-uppercase small mb-4" style="color: var(--accent-gold); letter-spacing: 3px;">Curation Preview</p>
                        <div class="p-2 bg-white shadow-lg" style="display: inline-block;">
                            <img src="{{ asset('img/' . $foto->LokasiFile) }}" class="img-fluid" style="max-height: 450px;">
                        </div>
                        <div class="mt-4">
                            <span class="text-white-50 small">Artist Identity:</span>
                            <p class="text-white fw-bold mb-0">{{ $foto->user->nama_lengkap }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-7 p-5">
                    <h2 class="mb-2">Overwrite Masterpiece</h2>
                    <div class="gold-line m-0 mb-5" style="width: 50px;"></div>

                    <form action="{{ route('admin.fotos.update', $foto->FotoID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="small fw-bold text-uppercase mb-2 d-block" style="color: var(--muted-text); letter-spacing: 1px;">Judul Karya</label>
                            <input type="text" name="JudulFoto" class="form-control border-0 border-bottom rounded-0 bg-transparent px-0 text-dark fw-bold" 
                                   value="{{ $foto->JudulFoto }}" style="font-size: 1.2rem; border-color: var(--accent-gold) !important;" required>
                        </div>

                        <div class="mb-4">
                            <label class="small fw-bold text-uppercase mb-2 d-block" style="color: var(--muted-text); letter-spacing: 1px;">Narasi / Deskripsi</label>
                            <textarea name="DeskripsiFoto" class="form-control border-0 border-bottom rounded-0 bg-transparent px-0" 
                                      rows="6" style="border-color: var(--accent-gold) !important; resize: none;" required>{{ $foto->DeskripsiFoto }}</textarea>
                        </div>

                        <div class="mb-5 d-flex gap-4">
                            <div>
                                <label class="small text-uppercase d-block text-muted">Original Album</label>
                                <span class="badge rounded-0 py-2 px-3 mt-1" style="background: var(--luxury-emerald); color: var(--accent-gold);">
                                    {{ $foto->album->NamaAlbum ?? 'General Collection' }}
                                </span>
                            </div>
                        </div>

                        <div class="d-flex gap-3 pt-3">
                            <button type="submit" class="btn btn-primary px-5 py-2 shadow">SAVE CHANGES</button>
                            <a href="{{ route('admin.fotos') }}" class="btn btn-outline-dark rounded-0 px-4">CANCEL</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection