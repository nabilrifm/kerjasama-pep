<?php

namespace Database\Seeders;

use App\Models\JenisKerjaSamaMaster;
use App\Models\JenisPerjanjianMaster;
use App\Models\Mitra;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Jenis Kerja Sama
        $jenisKerjaSama = [
            'Pendidikan/Pengajaran',
            'Penelitian',
            'Pengabdian kepada Masyarakat',
            'Pengembangan Kelembagaan',
            'Lainnya',
        ];

        foreach ($jenisKerjaSama as $nama) {
            JenisKerjaSamaMaster::firstOrCreate(['nama' => $nama]);
        }

        // Jenis Perjanjian
        $jenisPerjanjian = [
            'MoU (Memorandum of Understanding)',
            'MoA (Memorandum of Agreement)',
            'IA (Implementation Arrangement)',
            'SPK (Surat Perjanjian Kerjasama)',
        ];

        foreach ($jenisPerjanjian as $nama) {
            JenisPerjanjianMaster::firstOrCreate(['nama' => $nama]);
        }

        // Mitra
        $mitraList = [
            [
                'nama_mitra' => 'Universitas Indonesia',
                'jenis_mitra' => 'Perguruan Tinggi',
                'lokasi' => 'Depok, Jawa Barat',
            ],
            [
                'nama_mitra' => 'Kementerian ESDM',
                'jenis_mitra' => 'Instansi Pemerintah',
                'lokasi' => 'Jakarta',
            ],
            [
                'nama_mitra' => 'PT Pertamina',
                'jenis_mitra' => 'BUMN/Perusahaan',
                'lokasi' => 'Jakarta',
            ],
        ];

        foreach ($mitraList as $mitra) {
            Mitra::firstOrCreate(
                ['nama_mitra' => $mitra['nama_mitra']],
                $mitra
            );
        }
    }
}
