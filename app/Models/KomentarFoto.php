<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarFoto extends Model
{
    // SESUAIKAN: Nama tabel di database kamu
    protected $table = 'komentar_fotos'; 

    protected $primaryKey = 'KomentarID';
    
    // Set true karena di migrasi kamu ada $table->timestamps()
    public $timestamps = true; 

    protected $fillable = [
        'FotoID', 
        'UserID', 
        'IsiKomentar', 
        'TanggalKomentar'
    ];

    /**
     * Relasi ke User (Penulis Komentar)
     */
    public function user()
    {
        // Parameter 2: Foreign Key di tabel komentar_fotos
        // Parameter 3: Primary Key di tabel users
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    /**
     * Relasi ke Foto
     */
    public function foto()
    {
        return $this->belongsTo(Foto::class, 'FotoID', 'FotoID');
    }
}