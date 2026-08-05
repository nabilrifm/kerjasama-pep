<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update partnerships table
        DB::table('partnerships')->where('status', 'Inisiasi')->update(['status' => 'Proses Pembahasan']);
        DB::table('partnerships')->where('status', 'Pembahasan')->update(['status' => 'Proses Penandatanganan']);
        DB::table('partnerships')->where('status', 'Penandatanganan')->update(['status' => 'Proses Implementasi']);
        DB::table('partnerships')->where('status', 'Implementasi')->update(['status' => 'Proses Implementasi']);

        // Update partnership_status_histories table
        DB::table('partnership_status_histories')->where('status_lama', 'Inisiasi')->update(['status_lama' => 'Proses Pembahasan']);
        DB::table('partnership_status_histories')->where('status_lama', 'Pembahasan')->update(['status_lama' => 'Proses Penandatanganan']);
        DB::table('partnership_status_histories')->where('status_lama', 'Penandatanganan')->update(['status_lama' => 'Proses Implementasi']);
        DB::table('partnership_status_histories')->where('status_lama', 'Implementasi')->update(['status_lama' => 'Proses Implementasi']);

        DB::table('partnership_status_histories')->where('status_baru', 'Inisiasi')->update(['status_baru' => 'Proses Pembahasan']);
        DB::table('partnership_status_histories')->where('status_baru', 'Pembahasan')->update(['status_baru' => 'Proses Penandatanganan']);
        DB::table('partnership_status_histories')->where('status_baru', 'Penandatanganan')->update(['status_baru' => 'Proses Implementasi']);
        DB::table('partnership_status_histories')->where('status_baru', 'Implementasi')->update(['status_baru' => 'Proses Implementasi']);
    }

    public function down(): void
    {
        // Revert partnerships table
        DB::table('partnerships')->where('status', 'Proses Pembahasan')->update(['status' => 'Inisiasi']);
        DB::table('partnerships')->where('status', 'Proses Penandatanganan')->update(['status' => 'Pembahasan']);
        DB::table('partnerships')->where('status', 'Proses Implementasi')->update(['status' => 'Implementasi']);

        // Revert partnership_status_histories table
        DB::table('partnership_status_histories')->where('status_lama', 'Proses Pembahasan')->update(['status_lama' => 'Inisiasi']);
        DB::table('partnership_status_histories')->where('status_lama', 'Proses Penandatanganan')->update(['status_lama' => 'Pembahasan']);
        DB::table('partnership_status_histories')->where('status_lama', 'Proses Implementasi')->update(['status_lama' => 'Implementasi']);

        DB::table('partnership_status_histories')->where('status_baru', 'Proses Pembahasan')->update(['status_baru' => 'Inisiasi']);
        DB::table('partnership_status_histories')->where('status_baru', 'Proses Penandatanganan')->update(['status_baru' => 'Pembahasan']);
        DB::table('partnership_status_histories')->where('status_baru', 'Proses Implementasi')->update(['status_baru' => 'Implementasi']);
    }
};
