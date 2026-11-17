<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DimJenisPenelitian extends Model
{
    use HasUuids;

    protected $table = 'dim_jenis_penelitian';
    protected $primaryKey = 'id_dim_jenis_penelitian';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_jenis',
        'nama_jenis',
        'kategori_utama',
        'tingkat',
    ];
}