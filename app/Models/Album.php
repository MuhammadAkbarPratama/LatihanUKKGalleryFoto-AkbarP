<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

   
    protected $table = 'albums';

    
    protected $primaryKey = 'AlbumID';

    
    protected $fillable = [
        'NamaAlbum',
        'Deskripsi',
        'TanggalDibuat',
        'UserID',
    ];

    
    public $timestamps = true;

 
    
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'AlbumID', 'AlbumID');
    }
}