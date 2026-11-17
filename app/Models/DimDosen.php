<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DimDosen extends Model
{
    use HasUuids;

    protected $table = 'dim_dosen';
    protected $primaryKey = 'id_dim_dosen';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nidn_nik',
        'nama_dosen',
        'gelar_depan',
        'gelar_belakang',
        'nama_lengkap_gelar',
        'homebase_prodi',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];
}