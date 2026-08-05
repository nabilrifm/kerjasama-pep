<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah tipe kolom dari ENUM menjadi VARCHAR/string agar fleksibel menerima opsi baru
        Schema::table('mitra', function (Blueprint $table) {
            $table->string('jenis_mitra', 255)->change();
        });

        // Sesuaikan data lama (jika ada) di tabel mitra ke nomenklatur baru
        DB::table('mitra')->where('jenis_mitra', 'Lembaga Pemerintah')->update(['jenis_mitra' => 'Kementerian/Lembaga']);
        DB::table('mitra')->where('jenis_mitra', 'Perusahaan')->update(['jenis_mitra' => 'Badan Usaha']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('mitra')->where('jenis_mitra', 'Kementerian/Lembaga')->update(['jenis_mitra' => 'Lembaga Pemerintah']);
        DB::table('mitra')->where('jenis_mitra', 'Badan Usaha')->update(['jenis_mitra' => 'Perusahaan']);

        Schema::table('mitra', function (Blueprint $table) {
            $table->string('jenis_mitra', 255)->change();
        });
    }
};
