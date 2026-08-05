<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partnership_activities', function (Blueprint $table) {
            if (!Schema::hasColumn('partnership_activities', 'partnership_id')) {
                $table->foreignId('partnership_id')->nullable()->constrained('partnerships')->nullOnDelete()->after('id');
            }
            if (!Schema::hasColumn('partnership_activities', 'nama_kegiatan')) {
                $table->string('nama_kegiatan')->nullable()->after('partnership_id');
            }
            if (!Schema::hasColumn('partnership_activities', 'tanggal_kegiatan')) {
                $table->date('tanggal_kegiatan')->nullable()->after('nama_kegiatan');
            }
            if (!Schema::hasColumn('partnership_activities', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('tanggal_kegiatan');
            }
            if (!Schema::hasColumn('partnership_activities', 'dokumen')) {
                $table->json('dokumen')->nullable()->after('deskripsi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('partnership_activities', function (Blueprint $table) {
            if (Schema::hasColumn('partnership_activities', 'dokumen')) {
                $table->dropColumn('dokumen');
            }
            if (Schema::hasColumn('partnership_activities', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }
            if (Schema::hasColumn('partnership_activities', 'tanggal_kegiatan')) {
                $table->dropColumn('tanggal_kegiatan');
            }
            if (Schema::hasColumn('partnership_activities', 'nama_kegiatan')) {
                $table->dropColumn('nama_kegiatan');
            }
            if (Schema::hasColumn('partnership_activities', 'partnership_id')) {
                $table->dropForeign(['partnership_id']);
                $table->dropColumn('partnership_id');
            }
        });
    }
};
