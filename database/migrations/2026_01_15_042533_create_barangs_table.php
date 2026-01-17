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
    Schema::create('barangs', function (Blueprint $table) {
        $table->id();
        $table->string('nama_barang');
        // Relasi ke tabel kategori dan penyumbang
        $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');
        $table->foreignId('penyumbang_id')->nullable()->constrained('penyumbangs')->onDelete('set null');
        
        $table->string('kondisi'); // Bagus, Rusak Ringan, dll
        $table->string('status');  // Tersedia, Dipinjam, dll
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
