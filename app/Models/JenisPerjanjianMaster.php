<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPerjanjianMaster extends Model
{
    use HasFactory;

    protected $table = 'master_jenis_perjanjian';

    protected $fillable = [
        'nama',
    ];
}
