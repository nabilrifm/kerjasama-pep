<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partnerships', function (Blueprint $table) {
            if (Schema::hasColumn('partnerships', 'judul_dokumen')) {
                $table->dropColumn('judul_dokumen');
            }
        });
    }

    public function down(): void
    {
        Schema::table('partnerships', function (Blueprint $table) {
            if (!Schema::hasColumn('partnerships', 'judul_dokumen')) {
                $table->string('judul_dokumen')->nullable()->after('file_dokumen_final');
            }
        });
    }
};
