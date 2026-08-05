<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $table = 'mitra';

    protected $fillable = [
        'nama_mitra',
        'jenis_mitra',
        'lokasi',
    ];

    public function partnerships()
    {
        return $this->hasMany(Partnership::class);
    }
}
