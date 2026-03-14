@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0" style="font-family: 'Playfair Display', serif;">Moderasi Konten</h2>
            <p class="text-muted small mb-0">Kelola dan awasi seluruh karya yang terpublikasi</p>
        </div>
        <div class="gold-line m-0" style="width: 60px; height: 3px; background: var(--accent-gold);"></div>
    </div>
    
    <div class="table-responsive shadow-sm" style="background: var(--soft-cream); border-radius: 8px; overflow: hidden;">
        <table class="table table-hover align-middle mb-0">
            <thead style="background: var(--luxury-emerald); color: var(--accent-gold);">
                <tr>
                    <th class="p-3 small text-uppercase" style="letter-spacing: 1px;">Visual</th>
                    <th class="p-3 small text-uppercase" style="letter-spacing: 1px;">Judul & Seniman</th>
                    <th class="p-3 small text-uppercase" style="letter-spacing: 1px;">Koleksi Album</th>
                    <th class="p-3 small text-uppercase text-end" style="letter-spacing: 1px;">Tindakan Kurator</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fotos as $foto)
                <tr>
                    <td class="p-3">
                        <img src="{{ asset('img/'.$foto->LokasiFile) }}" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid var(--accent-gold); border-radius: 4px;">
                    </td>
                    <td class="p-3">
                        <div class="fw-bold" style="color: var(--luxury-emerald); font-size: 1rem;">{{ $foto->JudulFoto }}</div>
                        <div class="small" style="color: var(--accent-gold);">oleh {{ $foto->user->NamaLengkap ?? $foto->user->nama_lengkap }}</div>
                    </td>
                    <td class="p-3 small text-muted">
                        <i class="bi bi-folder2-open me-1"></i> {{ $foto->album->NamaAlbum ?? 'Koleksi Pribadi' }}
                    </td>
                    <td class="p-3 text-end">
                        <div class="btn-group">
                            <a href="{{ route('admin.fotos.edit', $foto->FotoID) }}" class="btn btn-sm btn-primary rounded-0 px-3">EDIT</a>
                            
                            <form action="{{ route('fotos.destroy', $foto->FotoID) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus karya ini secara permanen?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-0 px-3">HAPUS</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    @if($fotos->isEmpty())
    <div class="text-center py-5 shadow-sm mt-3" style="background: var(--soft-cream);">
        <p class="text-muted italic mb-0">Belum ada konten yang perlu dimoderasi.</p>
    </div>
    @endif
</div>
@endsection