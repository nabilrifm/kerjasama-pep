<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partnerships', function (Blueprint $table) {
            if (!Schema::hasColumn('partnerships', 'jenis_perjanjian_id')) {
                $table->foreignId('jenis_perjanjian_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('jenis_perjanjian_masters')
                    ->nullOnDelete();
            }
        });

        try {
            DB::statement('ALTER TABLE `partnerships` MODIFY `jenis_kerja_sama` JSON NULL');
        } catch (\Exception $e) {
            // If the column is already JSON or modification not needed, ignore.
        }
    }

    public function down(): void
    {
        Schema::table('partnerships', function (Blueprint $table) {
            if (Schema::hasColumn('partnerships', 'jenis_perjanjian_id')) {
                try {
                    $table->dropForeign(['jenis_perjanjian_id']);
                } catch (\Exception $e) {
                }
                $table->dropColumn('jenis_perjanjian_id');
            }
        });

        try {
            DB::statement('ALTER TABLE `partnerships` MODIFY `jenis_kerja_sama` VARCHAR(255) NULL');
        } catch (\Exception $e) {
            // ignore
        }
    }
};
