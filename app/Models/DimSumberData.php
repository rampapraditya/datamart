<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DimSumberData extends Model
{
    use HasUuids;

    protected $table = 'dim_sumber_data';
    protected $primaryKey = 'id_dim_sumber_data';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_sumber',
        'nama_unit',
        'jenis_media',
        'keterangan',
    ];
}