<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('fotos', function (Blueprint $table) {
        // Mengizinkan AlbumID menjadi kosong
        $table->unsignedBigInteger('AlbumID')->nullable()->change();
    });
}

public function down(): void
{
    Schema::table('fotos', function (Blueprint $table) {
        $table->unsignedBigInteger('AlbumID')->nullable(false)->change();
    });
}
};
