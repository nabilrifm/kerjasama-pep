<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kerja_sama', function (Blueprint $table) {
            $table->dropColumn(['lokasi', 'lama_pelaksanaan_bulan']);
        });
    }

    public function down(): void
    {
        Schema::table('kerja_sama', function (Blueprint $table) {
            $table->string('lokasi')->nullable();
            $table->integer('lama_pelaksanaan_bulan')->nullable();
        });
    }
};
