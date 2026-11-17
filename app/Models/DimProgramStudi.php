<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DimProgramStudi extends Model
{
    use HasUuids;

    protected $table = 'dim_program_studi';
    protected $primaryKey = 'id_dim_prodi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_prodi',
        'nama_prodi',
        'jenjang',
        'fakultas',
    ];
}
