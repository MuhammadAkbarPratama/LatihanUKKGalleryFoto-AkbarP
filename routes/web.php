<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\InteraksiController;
use App\Http\Controllers\Admin\AdminController;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});


Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


Route::get('/galeri', [FotoController::class, 'index'])->name('fotos.index');
Route::get('/galeri/{id}', [FotoController::class, 'show'])->name('fotos.show');


Route::middleware('auth')->group(function () {
    Route::get('/foto/unggah', [FotoController::class, 'create'])->name('fotos.create');
    Route::post('/foto/unggah', [FotoController::class, 'store'])->name('fotos.store');
    Route::delete('/galeri/{id}', [FotoController::class, 'destroy'])->name('fotos.destroy');

    Route::resource('albums', AlbumController::class);
    
    Route::post('/galeri/{id}/komentar', [InteraksiController::class, 'storeKomentar'])->name('komentar.store');
    Route::post('/galeri/{id}/like', [InteraksiController::class, 'like'])->name('foto.like');
});


Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/fotos', [AdminController::class, 'fotos'])->name('admin.fotos');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/fotos/{id}/edit', [AdminController::class, 'editFoto'])->name('admin.fotos.edit'); 
    Route::put('/fotos/{id}', [AdminController::class, 'updateFoto'])->name('admin.fotos.update');
});