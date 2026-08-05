<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partnerships', function (Blueprint $table) {
            if (!Schema::hasColumn('partnerships', 'nomor_dokumen_mitra')) {
                $table->string('nomor_dokumen_mitra')->nullable()->after('nomor_dokumen');
            }
        });
    }

    public function down(): void
    {
        Schema::table('partnerships', function (Blueprint $table) {
            if (Schema::hasColumn('partnerships', 'nomor_dokumen_mitra')) {
                $table->dropColumn('nomor_dokumen_mitra');
            }
        });
    }
};
