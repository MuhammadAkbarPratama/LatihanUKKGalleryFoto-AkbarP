<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LikeFoto extends Model
{
    use HasFactory;

    protected $table = 'like_fotos'; // Nama tabel di database
    protected $primaryKey = 'LikeID';
    
    // Karena di migrasi kamu ada $table->timestamps()
    public $timestamps = true; 

    protected $fillable = [
        'FotoID', 
        'UserID', 
        'TanggalLike'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    // Relasi ke Foto
    public function foto()
    {
        return $this->belongsTo(Foto::class, 'FotoID');
    }
}