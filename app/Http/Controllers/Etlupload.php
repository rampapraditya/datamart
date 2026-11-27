<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Kemahasiswaan;
use App\Models\Ppkp;
use App\Models\Ppta;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Etlupload extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $data['menu']  = $request->segment(1);
        $data['nama']  = session()->get('nama');
        $data['akses'] = session()->get('namaakses');

        $user = User::find(session()->get('idusers'));
        if ($user) {
            $foto = asset('img/def.png');
            if (!empty($user->foto_profil) && file_exists(public_path($user->foto_profil))) {
                $foto = asset($user->foto_profil);
            }
            $data['foto']       = $foto;
            $data['namauser']   = $user->name;
            $data['emailusers'] = $user->email;
        } else {
            $data['foto']       = asset('img/def.png');
            $data['namauser']   = '';
            $data['emailusers'] = '';
        }

        $setting = AppSetting::first();
        if ($setting) {
            $logo = asset('img/def.png');
            if (!empty($setting->logo_path) && file_exists(public_path($setting->logo_path))) {
                $logo = asset($setting->logo_path);
            }
            $data['appname']    = $setting->app_name;
            $data['organisasi'] = $setting->instansi;
            $data['logo']       = $logo;
        } else {
            $data['appname']    = "Data Mart P3KM";
            $data['organisasi'] = "Universitas Dinamika";
            $data['logo']       = asset('img/def.png');
        }

        return view('etlupload.index', $data);
    }

    public function ajaxlist(Request $request)
    {
        $sumber = $request->get('sumber', 'semua');
        $data = [];
        $no = 1;

        if ($sumber === 'semua' || $sumber === 'kmhs') {
            $rows = Kemahasiswaan::orderBy('created_at', 'desc')->get();
            foreach ($rows as $r) {
                $data[] = [
                    $no++,
                    e($r->peserta ?? '-'),
                    e($r->nama_kegiatan ?? '-'),
                    '<span class="badge bg-label-primary mb-1">Kmhs</span><br>' . e(($r->prodi ?? '-') . ' (' . ($r->skala ?? '-') . ')'),
                    $this->badgeStatus($r->status_etl),
                    $this->tombolAksi($r->id, 'kmhs', $r->peserta ?? 'data ini')
                ];
            }
        }

        if ($sumber === 'semua' || $sumber === 'prodi') {
            $rows = Prodi::orderBy('created_at', 'desc')->get();
            foreach ($rows as $r) {
                $data[] = [
                    $no++,
                    e(($r->nama_mahasiswa ?? '-') . ' | Dosen: ' . ($r->nama_dosen ?? '-')),
                    e($r->judul_publikasi ?? '-'),
                    '<span class="badge bg-label-info mb-1">Prodi</span><br>' . e(($r->jenis_publikasi ?? '-') . ' (' . ($r->tahun_publikasi ?? '-') . ')'),
                    $this->badgeStatus($r->status_etl),
                    $this->tombolAksi($r->id, 'prodi', $r->nama_mahasiswa ?? 'data ini')
                ];
            }
        }

        if ($sumber === 'semua' || $sumber === 'ppta_proposal' || $sumber === 'ppta_laporan') {
            $query = Ppta::orderBy('created_at', 'desc');
            if ($sumber === 'ppta_proposal') {
                $query->where('tahap', 'proposal');
            } elseif ($sumber === 'ppta_laporan') {
                $query->where('tahap', 'laporan');
            }
            $rows = $query->get();
            foreach ($rows as $r) {
                $jenisPpta = ($r->tahap === 'proposal') ? 'ppta_proposal' : 'ppta_laporan';
                $data[] = [
                    $no++,
                    e(($r->nim ?? '-') . ' - ' . ($r->nama ?? '-')),
                    e($r->judul ?? '-'),
                    '<span class="badge bg-label-secondary mb-1">PPTA ' . ucfirst($r->tahap) . '</span>',
                    $this->badgeStatus($r->status_etl),
                    $this->tombolAksi($r->id, $jenisPpta, $r->nama ?? 'data ini')
                ];
            }
        }

        if ($sumber === 'semua' || $sumber === 'ppkp') {
            $rows = Ppkp::orderBy('created_at', 'desc')->get();
            foreach ($rows as $r) {
                $data[] = [
                    $no++,
                    e(($r->nim ?? '-') . ' - ' . ($r->nama ?? '-')),
                    e($r->judul ?? '-'),
                    '<span class="badge bg-label-dark mb-1">PPKP</span><br>' . e(($r->tempat_kp ?? '-') . ' (Pemb: ' . ($r->pembimbing ?? '-') . ')'),
                    $this->badgeStatus($r->status_etl),
                    $this->tombolAksi($r->id, 'ppkp', $r->nama ?? 'data ini')
                ];
            }
        }

        return response()->json(['data' => $data]);
    }


    private function badgeStatus($status)
    {
        if ($status === 'sukses') {
            return '<span class="badge rounded-pill bg-label-success">Sukses</span>';
        } elseif ($status === 'gagal') {
            return '<span class="badge rounded-pill bg-label-danger">Gagal</span>';
        }
        return '<span class="badge rounded-pill bg-label-warning">Pending</span>';
    }

    private function tombolAksi($id, $sumber, $label)
    {
        $safeLabel = addslashes($label);
        return '<div class="d-inline-block">
            <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect" onclick="ganti(\'' . $id . '\', \'' . $sumber . '\')"><i class="icon-base ri ri-edit-box-line icon-20px"></i></button>
            <button type="button" class="btn btn-sm btn-icon btn-text-danger rounded-pill waves-effect" onclick="hapus(\'' . $id . '\', \'' . $sumber . '\', \'' . $safeLabel . '\')"><i class="icon-base ri ri-delete-bin-line icon-20px"></i></button>
        </div>';
    }

    public function simpan(Request $request)
    {
        $sumber = $request->sumber;

        try {
            if ($sumber === 'kmhs') {
                Kemahasiswaan::create($request->only([
                    'nama_kegiatan',
                    'tgl_kegiatan',
                    'penyelenggara',
                    'prestasi',
                    'jenis_prestasi',
                    'skala',
                    'peserta',
                    'prodi'
                ]) + ['status_etl' => 'pending']);
            } elseif ($sumber === 'prodi') {
                Prodi::create($request->only([
                    'tahun_publikasi',
                    'nama_dosen',
                    'status_keanggotaan',
                    'judul_publikasi',
                    'jenis_publikasi',
                    'detail_jurnal',
                    'sumber_dana',
                    'jumlah_dana',
                    'nama_mahasiswa'
                ]) + ['status_etl' => 'pending']);
            } elseif ($sumber === 'ppta_proposal') {
                Ppta::create($request->only(['nim', 'nama', 'judul', 'file_proposal']) + [
                    'tahap' => 'proposal',
                    'status_etl' => 'pending'
                ]);
            } elseif ($sumber === 'ppta_laporan') {
                Ppta::create($request->only([
                    'nim',
                    'nama',
                    'judul',
                    'judul_inggris',
                    'bukti_bimbingan',
                    'file_laporan_ta',
                    'file_jurnal',
                    'bukti_seminar',
                    'poster_ta',
                    'bukti_originalitas',
                    'bukti_upload_jurnal',
                    'pernyataan_keaslian'
                ]) + ['tahap' => 'laporan', 'status_etl' => 'pending']);
            } elseif ($sumber === 'ppkp') {
                Ppkp::create($request->only([
                    'nim',
                    'nama',
                    'judul',
                    'tempat_kp',
                    'pembimbing',
                    'file_laporan_kp'
                ]) + ['status_etl' => 'pending']);
            }

            return response()->json(['status' => 'Data tersimpan']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function edit(Request $request)
    {
        $sumber = $request->sumber;
        $id = $request->id;

        if ($sumber === 'kmhs') $row = Kemahasiswaan::find($id);
        elseif ($sumber === 'prodi') $row = Prodi::find($id);
        elseif (str_starts_with($sumber, 'ppta')) $row = Ppta::find($id);
        elseif ($sumber === 'ppkp') $row = Ppkp::find($id);

        return response()->json($row);
    }

    public function update(Request $request)
    {
        $sumber = $request->sumber;
        $id = $request->kode;

        try {
            if ($sumber === 'kmhs') {
                Kemahasiswaan::where('id', $id)->update($request->only([
                    'nama_kegiatan',
                    'tgl_kegiatan',
                    'penyelenggara',
                    'prestasi',
                    'jenis_prestasi',
                    'skala',
                    'peserta',
                    'prodi'
                ]));
            } elseif ($sumber === 'prodi') {
                Prodi::where('id', $id)->update($request->only([
                    'tahun_publikasi',
                    'nama_dosen',
                    'status_keanggotaan',
                    'judul_publikasi',
                    'jenis_publikasi',
                    'detail_jurnal',
                    'sumber_dana',
                    'jumlah_dana',
                    'nama_mahasiswa'
                ]));
            } elseif ($sumber === 'ppta_proposal') {
                Ppta::where('id', $id)->update($request->only(['nim', 'nama', 'judul', 'file_proposal']));
            } elseif ($sumber === 'ppta_laporan') {
                Ppta::where('id', $id)->update($request->only([
                    'nim',
                    'nama',
                    'judul',
                    'judul_inggris',
                    'bukti_bimbingan',
                    'file_laporan_ta',
                    'file_jurnal',
                    'bukti_seminar',
                    'poster_ta',
                    'bukti_originalitas',
                    'bukti_upload_jurnal',
                    'pernyataan_keaslian'
                ]));
            } elseif ($sumber === 'ppkp') {
                Ppkp::where('id', $id)->update($request->only([
                    'nim',
                    'nama',
                    'judul',
                    'tempat_kp',
                    'pembimbing',
                    'file_laporan_kp'
                ]));
            }

            return response()->json(['status' => 'Data terupdate']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function hapus(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return response()->json(['status' => 'Unauthorized'], 401);
        }

        $sumber = $request->sumber;
        $id     = $request->id;

        try {
            $deleted = 0;

            if ($sumber === 'kmhs') {
                $deleted = Kemahasiswaan::where('id', $id)->delete();
            } elseif ($sumber === 'prodi') {
                $deleted = Prodi::where('id', $id)->delete();
            } elseif (str_starts_with($sumber, 'ppta')) {
                $deleted = Ppta::where('id', $id)->delete();
            } elseif ($sumber === 'ppkp') {
                $deleted = Ppkp::where('id', $id)->delete();
            }

            if ($deleted) {
                return response()->json(['status' => 'Data terhapus']);
            }

            return response()->json(['status' => 'Data tidak ditemukan']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'Gagal hapus: ' . $e->getMessage()], 500);
        }
    }

    public function prosesUpload(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return response()->json(['status' => 'Unauthorized'], 401);
        }

        $request->validate([
            'sumber_data' => 'required',
            'file_excel'  => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $sumber = $request->sumber_data;
            $file = $request->file('file_excel');
            $spreadsheet = IOFactory::load($file->getPathname());
            $rows = $spreadsheet->getActiveSheet()->toArray();

            // Lewati baris header Excel (baris pertama)
            array_shift($rows);

            $batchId = (string) Str::uuid();
            $jumlah = 0;

            DB::beginTransaction();

            foreach ($rows as $row) {
                // Lewati baris yang kosong semua selnya
                if (empty(array_filter($row))) continue;

                if ($sumber === 'kmhs') {
                    // Urutan kolom: [0]No, [1]Nama Kegiatan, [2]Tgl, [3]Penyelenggara, [4]Prestasi, [5]Jenis, [6]Skala, [7]Nama&NIM, [8]Prodi
                    Kemahasiswaan::create([
                        'batch_id'       => $batchId,
                        'nama_kegiatan'  => $row[1] ?? null,
                        'tgl_kegiatan'   => $row[2] ?? null,
                        'penyelenggara'  => $row[3] ?? null,
                        'prestasi'       => $row[4] ?? null,
                        'jenis_prestasi' => $row[5] ?? null,
                        'skala'          => $row[6] ?? null,
                        'peserta'        => $row[7] ?? null,
                        'prodi'          => $row[8] ?? null,
                        'status_etl'     => 'pending',
                    ]);
                } elseif ($sumber === 'prodi') {
                    // Urutan kolom: [0]Tahun, [1]Nama Dosen, [2]Keanggotaan, [3]Judul, [4]Jenis, [5]Detail Jurnal, [6]Sumber Dana, [7]Jumlah Dana, [8]Nama Mhs
                    Prodi::create([
                        'batch_id'           => $batchId,
                        'tahun_publikasi'    => $row[0] ?? null,
                        'nama_dosen'         => $row[1] ?? null,
                        'status_keanggotaan' => $row[2] ?? null,
                        'judul_publikasi'    => $row[3] ?? null,
                        'jenis_publikasi'    => $row[4] ?? null,
                        'detail_jurnal'      => $row[5] ?? null,
                        'sumber_dana'        => $row[6] ?? null,
                        'jumlah_dana'        => $row[7] ?? null,
                        'nama_mahasiswa'     => $row[8] ?? null,
                        'status_etl'         => 'pending',
                    ]);
                } elseif ($sumber === 'ppta_proposal') {
                    // Urutan kolom: [0]NIM, [1]Nama, [2]Judul, [3]File
                    Ppta::create([
                        'batch_id'      => $batchId,
                        'tahap'         => 'proposal',
                        'nim'           => $row[0] ?? null,
                        'nama'          => $row[1] ?? null,
                        'judul'         => $row[2] ?? null,
                        'file_proposal' => $row[3] ?? null,
                        'status_etl'    => 'pending',
                    ]);
                } elseif ($sumber === 'ppta_laporan') {
                    // Urutan kolom: [0]NIM, [1]Nama, [2]Judul, [3]Judul Inggris, [4]Bimbingan, [5]Lap TA, [6]Jurnal, [7]Seminar, [8]Poster, [9]Originalitas, [10]Upload Jurnal, [11]Keaslian
                    Ppta::create([
                        'batch_id'            => $batchId,
                        'tahap'               => 'laporan',
                        'nim'                 => $row[0] ?? null,
                        'nama'                => $row[1] ?? null,
                        'judul'               => $row[2] ?? null,
                        'judul_inggris'       => $row[3] ?? null,
                        'bukti_bimbingan'     => $row[4] ?? null,
                        'file_laporan_ta'     => $row[5] ?? null,
                        'file_jurnal'         => $row[6] ?? null,
                        'bukti_seminar'       => $row[7] ?? null,
                        'poster_ta'           => $row[8] ?? null,
                        'bukti_originalitas'  => $row[9] ?? null,
                        'bukti_upload_jurnal' => $row[10] ?? null,
                        'pernyataan_keaslian' => $row[11] ?? null,
                        'status_etl'          => 'pending',
                    ]);
                } elseif ($sumber === 'ppkp') {
                    // Urutan kolom: [0]NIM, [1]Nama, [2]Judul, [3]Tempat KP, [4]Pembimbing, [5]File
                    Ppkp::create([
                        'batch_id'        => $batchId,
                        'nim'             => $row[0] ?? null,
                        'nama'            => $row[1] ?? null,
                        'judul'           => $row[2] ?? null,
                        'tempat_kp'       => $row[3] ?? null,
                        'pembimbing'      => $row[4] ?? null,
                        'file_laporan_kp' => $row[5] ?? null,
                        'status_etl'      => 'pending',
                    ]);
                }
                $jumlah++;
            }

            DB::commit();
            return response()->json([
                'status'  => 'Data tersimpan',
                'message' => "Berhasil import {$jumlah} baris data dari Excel"
            ], 200)->header('X-CSRF-TOKEN', csrf_token());
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'Error',
                'message' => 'Gagal import: ' . $e->getMessage()
            ], 500)->header('X-CSRF-TOKEN', csrf_token());
        }
    }
}
