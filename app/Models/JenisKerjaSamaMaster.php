<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisKerjaSamaMaster extends Model
{
    use HasFactory;

    protected $table = 'master_jenis_kerja_sama';

    protected $fillable = [
        'nama',
    ];

    public function partnerships(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Partnership::class, 'jenis_kerja_sama_id');
    }
}
