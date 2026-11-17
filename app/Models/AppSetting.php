<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    use HasUuids;

    protected $table = 'app_settings';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false; // Karena tabel app_settings hanya punya updated_at

    protected $fillable = [
        'app_name',
        'app_short_name',
        'instansi',
        'logo_path',
        'tahun_aktif',
    ];
}
