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
    Schema::create('fotos', function (Blueprint $table) {
        $table->id('FotoID'); 

        $table->string('JudulFoto', 255);
        $table->text('DeskripsiFoto');
        $table->date('TanggalUnggah');
        $table->string('LokasiFile', 255);

        // Ubah di sini: tambahkan nullable() agar user bisa upload tanpa album
        $table->unsignedBigInteger('AlbumID')->nullable();
        $table->unsignedBigInteger('UserID');

        // Setup Relasi
        // Perhatikan: onDelete('set null') bisa jadi alternatif jika Anda ingin foto tetap ada saat album dihapus,
        // tapi jika ingin tetap ikut terhapus, 'cascade' sudah benar.
        $table->foreign('AlbumID')->references('AlbumID')->on('albums')->onDelete('cascade');
        $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotos');
    }
};