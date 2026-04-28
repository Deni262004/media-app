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
    Schema::create('mahasiswa', function (Blueprint $table) {
        $table->id('mahasiswa_id');
        $table->char('nim', 11)->unique(); // Tambahkan unique agar NIM tidak kembar
        $table->string('nama_lengkap');
        $table->string('kelas', 10);
        
        // TAMBAHKAN BARIS INI:
        $table->foreignId('prodi_id')->constrained('prodi', 'prodi_id')->onDelete('cascade');
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};