<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarFoto extends Model
{
    
    protected $table = 'komentar_fotos'; 

    protected $primaryKey = 'KomentarID';
    
    
    public $timestamps = true; 

    protected $fillable = [
        'FotoID', 
        'UserID', 
        'IsiKomentar', 
        'TanggalKomentar'
    ];

    
    public function user()
    {
        
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    
    public function foto()
    {
        return $this->belongsTo(Foto::class, 'FotoID', 'FotoID');
    }
}