<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    /**
     * Menampilkan daftar album milik user yang sedang login.
     */
    public function index()
    {
        $albums = Album::where('UserID', Auth::id())->latest()->get();
        return view('albums.index', compact('albums'));
    }

    /**
     * Menampilkan form untuk membuat album baru.
     */
    public function create()
    {
        return view('albums.create');
    }

    /**
     * Menyimpan album baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'required|string',
        ]);

        Album::create([
            'NamaAlbum' => $request->NamaAlbum,
            'Deskripsi' => $request->Deskripsi,
            'TanggalDibuat' => now(),
            'UserID' => Auth::id(),
        ]);

        return redirect()->route('albums.index')->with('success', 'New archive collection has been created.');
    }

    /**
     * Menampilkan isi album tertentu (opsional).
     */
    public function show($id)
    {
        $album = Album::with('fotos')->where('UserID', Auth::id())->findOrFail($id);
        return view('albums.show', compact('album'));
    }

    /**
     * Menampilkan form edit album.
     */
    public function edit($id)
    {
        $album = Album::where('UserID', Auth::id())->findOrFail($id);
        return view('albums.edit', compact('album'));
    }

    /**
     * Memperbarui data album.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'required|string',
        ]);

        $album = Album::where('UserID', Auth::id())->findOrFail($id);
        $album->update([
            'NamaAlbum' => $request->NamaAlbum,
            'Deskripsi' => $request->Deskripsi,
        ]);

        return redirect()->route('albums.index')->with('success', 'Archive updated successfully.');
    }

    /**
     * Menghapus album.
     */
    public function destroy($id)
    {
        $album = Album::where('UserID', Auth::id())->findOrFail($id);
        $album->delete();

        return redirect()->route('albums.index')->with('success', 'Archive collection removed.');
    }
}