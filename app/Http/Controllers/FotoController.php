<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Album;
use App\Models\LikeFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class FotoController extends Controller
{
    
    public function index()
{
    
    $fotos = Foto::with(['user', 'album', 'likes']) 
        ->withCount(['likes', 'komentars']) 
        ->latest()
        ->get();

    return view('fotos.index', compact('fotos'));
}

   
    public function show($id)
    {
        $foto = Foto::with(['user', 'album', 'komentars.user'])
            ->withCount('likes')
            ->findOrFail($id);
        
        $userHasLiked = false;
        if (Auth::check()) {
            $userHasLiked = LikeFoto::where('FotoID', $id)
                            ->where('UserID', Auth::id())
                            ->exists();
        }

        return view('fotos.show', compact('foto', 'userHasLiked'));
    }

    
    public function create()
    {
        $albums = Album::where('UserID', Auth::id())->get();
        return view('fotos.create', compact('albums'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'JudulFoto' => 'required|string|max:255',
            'DeskripsiFoto' => 'required|string',
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'AlbumID' => 'nullable|exists:albums,AlbumID',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('img'), $nama_file);

            Foto::create([
                'JudulFoto'     => $request->JudulFoto,
                'DeskripsiFoto' => $request->DeskripsiFoto,
                'TanggalUnggah' => now(),
                'LokasiFile'    => $nama_file,
                'AlbumID'       => $request->AlbumID,
                'UserID'        => Auth::id(),
            ]);

            return redirect()->route('fotos.index')->with('success', 'Masterpiece archived!');
        }

        return redirect()->back()->with('error', 'Failed to upload image.');
    }

    
    public function destroy($id)
    {
        $foto = Foto::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $foto->UserID !== Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        $path = public_path('img/' . $foto->LokasiFile);
        if (File::exists($path)) {
            File::delete($path);
        }

        $foto->delete();

        return redirect()->route('fotos.index')->with('success', 'The piece has been removed.');
    }
}