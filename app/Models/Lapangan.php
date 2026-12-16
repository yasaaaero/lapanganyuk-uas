<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    protected $table = 'lapangans';

    protected $primaryKey = 'id_lapangan';

    protected $fillable = [
        'gambar',
        'nama_lapangan',
        'jenis',
        'lokasi',
        'kondisi',
        'deskripsi',
    ];
}