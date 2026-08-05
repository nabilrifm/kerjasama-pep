<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partnership extends Model
{
    use HasFactory;

    protected $table = 'kerja_sama';

    protected $fillable = [
        'nama_kerja_sama',
        'nomor_dokumen',
        'mitra_id',
        'jenis_perjanjian_id',
        'jenis_kerja_sama_id',
        'status',
        'tanggal_perjanjian',
        'tanggal_berakhir',
        'jumlah_peserta',
        'penerimaan_hasil',
        'file_dokumen_final',
        'nomor_dokumen_mitra',
    ];

    protected $casts = [
        'tanggal_perjanjian' => 'date',
        'tanggal_berakhir' => 'date',
        'file_dokumen_final' => 'array',
    ];

    /**
     * Accessor: hitung lama pelaksanaan otomatis dari tanggal_perjanjian dan tanggal_berakhir.
     * Jika >= 12 bulan → satuan tahun, jika < 12 bulan → satuan bulan.
     */
    public function getLamaPelaksanaanAttribute(): ?string
    {
        if (empty($this->tanggal_perjanjian) || empty($this->tanggal_berakhir)) {
            return null;
        }

        $bulan = (int) $this->tanggal_perjanjian->diffInMonths($this->tanggal_berakhir);

        if ($bulan <= 0) {
            return null;
        }

        if ($bulan >= 12) {
            $tahun = round($bulan / 12, 1);
            return $tahun == (int) $tahun
                ? (int) $tahun . ' Tahun'
                : $tahun . ' Tahun';
        }

        return $bulan . ' Bulan';
    }

    public function activities(): HasMany
    {
        return $this->hasMany(PartnershipActivity::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(PartnershipStatusHistory::class);
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function jenisPerjanjianMaster()
    {
        return $this->belongsTo(JenisPerjanjianMaster::class, 'jenis_perjanjian_id');
    }

    public function jenisKerjaSamaMaster()
    {
        return $this->belongsTo(JenisKerjaSamaMaster::class, 'jenis_kerja_sama_id');
    }
}
