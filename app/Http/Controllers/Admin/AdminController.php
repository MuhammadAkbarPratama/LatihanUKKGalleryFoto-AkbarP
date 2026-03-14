<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\User;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // WAJIB ADA

class AdminController extends Controller
{
    /**
     * Halaman Dashboard Admin
     */
    public function index()
    {
        $total_fotos = Foto::count();
        $total_users = User::where('role', 'user')->count();
        $total_albums = Album::count();

        return view('admin.dashboard', compact('total_fotos', 'total_users', 'total_albums'));
    }

    /**
     * Daftar Semua Foto untuk Moderasi
     */
    public function fotos()
    {
        $fotos = Foto::with(['user', 'album'])->latest()->get();
        return view('admin.fotos.index', compact('fotos'));
    }

    /**
     * Form Edit Foto (Admin)
     */
    public function editFoto($id)
    {
        $foto = Foto::with('user')->findOrFail($id);
        return view('admin.edit', compact('foto'));
    }

    /**
     * Update Foto (Admin)
     */
    public function updateFoto(Request $request, $id)
    {
        $request->validate([
            'JudulFoto'     => 'required|string|max:255',
            'DeskripsiFoto' => 'required|string',
        ]);

        $foto = Foto::findOrFail($id);
        $foto->update([
            'JudulFoto'     => $request->JudulFoto,
            'DeskripsiFoto' => $request->DeskripsiFoto,
        ]);

        return redirect()->route('admin.fotos')->with('success', 'The archive has been updated by the curator.');
    }

    /**
     * Daftar User
     */
    public function users()
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Hapus User
     */
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        
        // PERBAIKAN: Gunakan Auth::id() untuk mengambil ID user yang sedang login
        // Dan bandingkan dengan $user->UserID
        if ($user->UserID == Auth::id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();
        return back()->with('success', 'User has been removed.');
    }
}