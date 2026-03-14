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
        Schema::create('komentar_fotos', function (Blueprint $table) {
            // Primary Key sesuai ERD
            $table->id('KomentarID'); 

            // Foreign Key ke tabel Foto (FotoID)
            // Pastikan tabel 'fotos' sudah dibuat sebelum ini running
            $table->unsignedBigInteger('FotoID');
            
            // Foreign Key ke tabel Users (UserID)
            $table->unsignedBigInteger('UserID');

            // Kolom konten sesuai ERD
            $table->text('IsiKomentar');
            $table->date('TanggalKomentar');

            // Setup Relasi (Constraint)
            // onDelete('cascade') artinya jika foto/user dihapus, komentar ikut terhapus
            $table->foreign('FotoID')->references('FotoID')->on('fotos')->onDelete('cascade');
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komentar_fotos');
    }
};