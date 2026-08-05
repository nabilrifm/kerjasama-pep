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
        Schema::rename('partnerships', 'kerja_sama');
        Schema::rename('partnership_activities', 'kegiatan_kerja_sama');
        Schema::rename('partnership_status_histories', 'riwayat_status_kerja_sama');
        Schema::rename('evaluations', 'evaluasi');
        Schema::rename('jenis_perjanjian_masters', 'master_jenis_perjanjian');
        Schema::rename('jenis_kerja_sama_masters', 'master_jenis_kerja_sama');
        Schema::rename('mitras', 'mitra');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('kerja_sama', 'partnerships');
        Schema::rename('kegiatan_kerja_sama', 'partnership_activities');
        Schema::rename('riwayat_status_kerja_sama', 'partnership_status_histories');
        Schema::rename('evaluasi', 'evaluations');
        Schema::rename('master_jenis_perjanjian', 'jenis_perjanjian_masters');
        Schema::rename('master_jenis_kerja_sama', 'jenis_kerja_sama_masters');
        Schema::rename('mitra', 'mitras');
    }
};
