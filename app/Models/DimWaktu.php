<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DimWaktu extends Model
{
    use HasUuids;

    protected $table = 'dim_waktu';
    protected $primaryKey = 'id_dim_waktu';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'tanggal',
        'hari',
        'bulan',
        'nama_bulan',
        'kuartal',
        'tahun',
        'semester',
        'tahun_akademik',
    ];

    public static function ambilAtauBuat(string $tanggalInput): self
    {
        $date = Carbon::parse($tanggalInput);
        $tanggalFormatted = $date->format('Y-m-d');

        $daftarBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $bulan = (int) $date->format('n');
        $tahun = (int) $date->format('Y');

        $semester = ($bulan >= 2 && $bulan <= 7) ? 'Genap' : 'Ganjil';
        $tahunAkademik = ($bulan >= 8)
            ? $tahun . '/' . ($tahun + 1)
            : ($tahun - 1) . '/' . $tahun;

        return self::firstOrCreate(
            ['tanggal' => $tanggalFormatted],
            [
                'hari'           => (int) $date->format('j'),
                'bulan'          => $bulan,
                'nama_bulan'     => $daftarBulan[$bulan],
                'kuartal'        => (int) ceil($bulan / 3),
                'tahun'          => $tahun,
                'semester'       => $semester,
                'tahun_akademik' => $tahunAkademik,
            ]
        );
    }
}