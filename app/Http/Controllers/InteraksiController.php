<?php

namespace App\Http\Controllers;

use App\Models\KomentarFoto;
use App\Models\LikeFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InteraksiController extends Controller
{
    public function storeKomentar(Request $request, $id)
    {
        $request->validate([
            'IsiKomentar' => 'required|string',
        ]);

        KomentarFoto::create([
            'FotoID' => $id,
            'UserID' => Auth::id(),
            'IsiKomentar' => $request->IsiKomentar,
            'TanggalKomentar' => now(), // Mengisi kolom TanggalKomentar secara manual
        ]);

        return redirect()->back()->with('success', 'Komentar terkirim.');
    }

    public function like($id)
    {
        $userId = Auth::id();
        $like = LikeFoto::where('FotoID', $id)->where('UserID', $userId)->first();

        if ($like) {
            $like->delete();
            return redirect()->back()->with('info', 'Batal menyukai.');
        }

        LikeFoto::create([
            'FotoID' => $id,
            'UserID' => $userId,
            'TanggalLike' => now(),
        ]);

        return redirect()->back()->with('success', 'Disukai.');
    }
}