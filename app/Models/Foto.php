<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    protected $table = 'fotos';
    protected $primaryKey = 'FotoID';
    public $timestamps = true;

    protected $fillable = ['JudulFoto', 'DeskripsiFoto', 'TanggalUnggah', 'LokasiFile', 'AlbumID', 'UserID'];

    public function user() {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    public function album() {
        return $this->belongsTo(Album::class, 'AlbumID', 'AlbumID');
    }

    // Pastikan menunjuk ke Model LikeFoto yang benar
    public function likes() {
        return $this->hasMany(LikeFoto::class, 'FotoID', 'FotoID');
    }

    public function komentars() {
        return $this->hasMany(KomentarFoto::class, 'FotoID', 'FotoID');
    }
}