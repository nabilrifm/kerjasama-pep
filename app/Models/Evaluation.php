<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $table = 'evaluasi';

    protected $fillable = [
        'tahun',
        'periode',
        'dokumen',
        'deskripsi',
    ];

    protected $casts = [
        'dokumen' => 'array',
    ];
}
