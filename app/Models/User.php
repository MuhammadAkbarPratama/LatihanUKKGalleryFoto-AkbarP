<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    
    protected $table = 'users'; 

    
    protected $primaryKey = 'UserID';

   
    protected $fillable = [
        'username',
        'password',
        'email',
        'nama_lengkap',
        'alamat',
        'role', 
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function albums()
    {
        return $this->hasMany(Album::class, 'UserID', 'UserID');
    }

    
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'UserID', 'UserID');
    }

    public function komentarFotos()
    {
        return $this->hasMany(KomentarFoto::class, 'UserID', 'UserID');
    }

    public function likeFotos()
    {
        return $this->hasMany(LikeFoto::class, 'UserID', 'UserID');
    }
}