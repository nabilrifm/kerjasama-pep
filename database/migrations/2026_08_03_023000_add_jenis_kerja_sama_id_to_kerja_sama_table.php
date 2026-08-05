<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kerja_sama', function (Blueprint $table) {
            if (!Schema::hasColumn('kerja_sama', 'jenis_kerja_sama_id')) {
                $table->foreignId('jenis_kerja_sama_id')
                    ->nullable()
                    ->after('jenis_perjanjian_id')
                    ->constrained('master_jenis_kerja_sama')
                    ->nullOnDelete();
            }
        });

        // Migrate existing data from string/JSON jenis_kerja_sama to jenis_kerja_sama_id
        if (Schema::hasColumn('kerja_sama', 'jenis_kerja_sama')) {
            $partnerships = DB::table('kerja_sama')->get();
            foreach ($partnerships as $p) {
                if (!empty($p->jenis_kerja_sama)) {
                    $name = $p->jenis_kerja_sama;
                    $decoded = json_decode($name, true);
                    if (is_array($decoded) && count($decoded) > 0) {
                        $name = $decoded[0];
                    } elseif (is_string($decoded)) {
                        $name = $decoded;
                    }

                    $master = DB::table('master_jenis_kerja_sama')->where('nama', $name)->first();
                    if ($master) {
                        DB::table('kerja_sama')
                            ->where('id', $p->id)
                            ->update(['jenis_kerja_sama_id' => $master->id]);
                    }
                }
            }

            Schema::table('kerja_sama', function (Blueprint $table) {
                $table->dropColumn('jenis_kerja_sama');
            });
        }
    }

    public function down(): void
    {
        Schema::table('kerja_sama', function (Blueprint $table) {
            if (!Schema::hasColumn('kerja_sama', 'jenis_kerja_sama')) {
                $table->json('jenis_kerja_sama')->nullable()->after('jenis_perjanjian_id');
            }
        });

        if (Schema::hasColumn('kerja_sama', 'jenis_kerja_sama_id')) {
            $partnerships = DB::table('kerja_sama')->get();
            foreach ($partnerships as $p) {
                if (!empty($p->jenis_kerja_sama_id)) {
                    $master = DB::table('master_jenis_kerja_sama')->where('id', $p->jenis_kerja_sama_id)->first();
                    if ($master) {
                        DB::table('kerja_sama')
                            ->where('id', $p->id)
                            ->update(['jenis_kerja_sama' => json_encode([$master->nama])]);
                    }
                }
            }

            Schema::table('kerja_sama', function (Blueprint $table) {
                try {
                    $table->dropForeign(['jenis_kerja_sama_id']);
                } catch (\Exception $e) {}
                $table->dropColumn('jenis_kerja_sama_id');
            });
        }
    }
};
