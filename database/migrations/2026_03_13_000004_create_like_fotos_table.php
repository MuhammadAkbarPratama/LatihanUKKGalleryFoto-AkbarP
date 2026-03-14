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
        Schema::create('like_fotos', function (Blueprint $table) {
            // Primary Key sesuai ERD
            $table->id('LikeID'); 

            // Foreign Key ke tabel fotos (FotoID)
            $table->unsignedBigInteger('FotoID');
            
            // Foreign Key ke tabel users (UserID)
            $table->unsignedBigInteger('UserID');

            // Tanggal interaksi like sesuai ERD
            $table->date('TanggalLike');

            // Setup Relasi (Constraint)
            // Jika foto dihapus atau user dihapus, data like otomatis hilang (cascade)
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
        Schema::dropIfExists('like_fotos');
    }
};