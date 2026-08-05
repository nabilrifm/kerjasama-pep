<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnershipStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'riwayat_status_kerja_sama';

    protected $fillable = [
        'partnership_id',
        'status_lama',
        'status_baru',
        'tanggal',
        'memo',
        'tindak_lanjut',
        'dokumen_file',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'dokumen_file' => 'array',
    ];

    public function partnership()
    {
        return $this->belongsTo(Partnership::class);
    }
}
