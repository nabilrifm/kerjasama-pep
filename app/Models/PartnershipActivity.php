<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnershipActivity extends Model
{
    use HasFactory;

    protected $table = 'kegiatan_kerja_sama';

    protected $fillable = [
        'partnership_id',
        'nama_kegiatan',
        'tanggal_kegiatan',
        'deskripsi',
        'dokumen',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'dokumen' => 'array',
    ];

    public function partnership(): BelongsTo
    {
        return $this->belongsTo(Partnership::class);
    }

    protected static function booted(): void
    {
        static::saved(function ($activity) {
            $partnership = $activity->partnership;
            if ($partnership && in_array($partnership->status, ['Ditandatangani', 'Implementasi'])) {
                $partnership->update([
                    'status' => $partnership->activities()->count() > 0 ? 'Implementasi' : 'Ditandatangani',
                ]);
            }
        });

        static::deleted(function ($activity) {
            $partnership = $activity->partnership;
            if ($partnership && in_array($partnership->status, ['Ditandatangani', 'Implementasi'])) {
                $partnership->update([
                    'status' => $partnership->activities()->count() > 0 ? 'Implementasi' : 'Ditandatangani',
                ]);
            }
        });
    }
}
