@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0" style="font-family: 'Playfair Display', serif;">Registrasi Anggota</h2>
            <p class="text-muted small mb-0">Manajemen akses dan identitas seluruh anggota galeri</p>
        </div>
        <div class="gold-line m-0" style="width: 40px; height: 3px; background: var(--accent-gold);"></div>
    </div>
    
    <div class="table-responsive shadow-sm" style="border-radius: 0; background: var(--soft-cream);">
        <table class="table table-hover align-middle mb-0">
            <thead style="background: var(--luxury-emerald); color: var(--accent-gold);">
                <tr>
                    <th class="p-3 small text-uppercase" style="letter-spacing: 1px;">Anggota</th>
                    <th class="p-3 small text-uppercase" style="letter-spacing: 1px;">Kontak Surel</th>
                    <th class="p-3 small text-uppercase" style="letter-spacing: 1px;">Alamat Domisili</th>
                    <th class="p-3 small text-uppercase text-end" style="letter-spacing: 1px;">Otoritas Keamanan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr style="border-bottom: 1px solid rgba(10, 46, 42, 0.05);">
                    <td class="p-3">
                        <div class="fw-bold" style="color: var(--luxury-emerald);">{{ $user->nama_lengkap }}</div>
                        <div class="text-muted small">@ {{ $user->username }}</div>
                    </td>
                    <td class="p-3 text-muted small">{{ $user->email }}</td>
                    <td class="p-3 text-muted small">{{ Str::limit($user->alamat, 40) }}</td>
                    <td class="p-3 text-end">
                        @if($user->role !== 'admin')
                            <form action="{{ route('admin.users.destroy', $user->UserID) }}" method="POST" onsubmit="return confirm('Cabut akses anggota ini secara permanen?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm p-0 text-danger fw-bold border-0" style="letter-spacing: 1px; font-size: 0.75rem;">BLOKIR AKSES</button>
                            </form>
                        @else
                            <span class="badge bg-secondary opacity-50 small" style="font-size: 0.6rem;">ADMIN UTAMA</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($users->isEmpty())
    <div class="text-center py-5 shadow-sm mt-3" style="background: var(--soft-cream);">
        <p class="text-muted italic mb-0">Belum ada anggota yang terdaftar dalam sistem.</p>
    </div>
    @endif
</div>
@endsection