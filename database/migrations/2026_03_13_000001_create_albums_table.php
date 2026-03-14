<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            // Primary Key sesuai ERD
            $table->id('AlbumID'); 
            
            // Kolom data sesuai ERD
            $table->string('NamaAlbum', 255);
            $table->text('Deskripsi');
            $table->date('TanggalDibuat');

            // Foreign Key ke tabel users (UserID)
            $table->unsignedBigInteger('UserID');

            // Setup Relasi
            // Jika User dihapus, maka Album miliknya juga otomatis terhapus (cascade)
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};