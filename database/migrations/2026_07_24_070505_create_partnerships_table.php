<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partnerships', function (Blueprint $table) {
            $table->id();
            // Data Utama
            $table->text('nama_kerja_sama')->nullable();
            $table->string('nomor_dokumen')->nullable();
            $table->string('status'); // Inisiasi, Pembahasan, Penandatangan, Implementasi, Evaluasi
            
            // Tanggal
            $table->date('tanggal_perjanjian')->nullable();
            $table->date('tanggal_berakhir')->nullable();
            
            // Detail Pelaksanaan
            $table->string('jenis_kerja_sama')->nullable(); // Beasiswa, Penelitian, Magang
            $table->integer('jumlah_peserta')->nullable();
            $table->integer('lama_pelaksanaan_bulan')->nullable();
            $table->string('lokasi')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partnerships');
    }
};

