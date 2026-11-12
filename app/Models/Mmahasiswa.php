<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Mmahasiswa extends Model
{
    use HasUuids;

    // 1. Tentukan nama tabel secara eksplisit
    protected $table = 'mahasiswa';

    // 2. Ubah primary key bawaan Laravel ke kolom 'idakses'
    protected $primaryKey = 'id_mahasiswa';

    // 3. Beritahu Laravel bahwa primary key-nya adalah string (varchar/UUID)
    public $incrementing = false;
    protected $keyType = 'string';

    // 4. Daftarkan kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'nim',
        'nama_mahasiswa',
        'id_program_studi',
        'kode_prodi',
        'angkatan',
        'email',
        'no_telepon',
        'status_akademik'
    ];

    // Kolom created_at dan updated_at bertipe datetime akan diisi otomatis oleh Laravel

    // Relasi ke tabel program studi
    public function programStudi()
    {
        return $this->belongsTo(Mprogramstudi::class, 'id_program_studi', 'id_program_studi');
    }
}
