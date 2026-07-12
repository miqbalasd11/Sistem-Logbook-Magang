<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'nama',
        'nim',
        'program_studi',
        'fakultas',
        'universitas',
    ];

    public function kegiatan()
{
    return $this->belongsToMany(
        Kegiatan::class,
        'kegiatan_mahasiswa'
    );
}
}