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
        Schema::create('media', function (Blueprint $table) {
            $table->id('media_id');
            
            // UBAH BAGIAN INI:
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa', 'mahasiswa_id')->onDelete('cascade');
            $table->foreignId('kategori_id')->constrained('kategori', 'kategori_id')->onDelete('cascade');
            
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('judul_penelitian');
            $table->year('tahun_terbit');
            $table->string('link_media')->nullable();
            $table->string('gambar_cover')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};