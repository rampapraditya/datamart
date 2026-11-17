<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DimMahasiswa extends Model
{
    use HasUuids;

    protected $table = 'dim_mahasiswa';
    protected $primaryKey = 'id_dim_mahasiswa';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nim',
        'nama_mahasiswa',
        'angkatan',
        'kode_prodi',
        'jenis_kelamin',
    ];
}