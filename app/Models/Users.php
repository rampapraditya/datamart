<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Users extends Model
{
    use HasUuids;

    // 1. Tentukan nama tabel secara eksplisit (karena jamak default Laravel mencari 'users')
    protected $table = 'users';

    // 2. Ubah primary key bawaan Laravel ke kolom 'idusers'
    protected $primaryKey = 'idusers';

    // 3. Beritahu Laravel bahwa primary key-nya adalah string (varchar)
    public $incrementing = false;
    protected $keyType = 'string';

    // 4. Daftarkan semua kolom yang boleh diisi (Mass Assignment) sesuai gambar
    protected $fillable = [
        'username',
        'pass',
        'nama',
        'email',
        'foto',
        'idakses',
        'suspend'
    ];

    // Relasi ke tabel akses
    public function akses()
    {
        return $this->belongsTo(Makses::class, 'idakses', 'idakses');
    }
}