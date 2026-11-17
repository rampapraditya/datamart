<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AppSetting;
use App\Models\DimDosen;

class Dosen extends Controller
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

        return view('dosen.index', $data);
    }

    public function ajaxList()
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $list = DimDosen::orderBy('nama_dosen', 'asc')->get();

        $data = [];
        $no = 1;

        foreach ($list as $row) {
            $statusBadge = $row->status_aktif
                ? '<span class="badge bg-label-success">Aktif</span>'
                : '<span class="badge bg-label-secondary">Tidak Aktif</span>';

            $val = [];
            $val[] = $no;
            $val[] = $row->nidn_nik;
            $val[] = $row->nama_lengkap_gelar;
            $val[] = $row->homebase_prodi ?? '-';
            $val[] = $statusBadge;
            $val[] = '<div class="d-flex align-items-center justify-content-center gap-2">
                        <button onclick="ganti(\'' . $row->id_dim_dosen . '\')" class="btn btn-sm btn-text-warning rounded-pill btn-icon item-edit" title="Edit">
                            <i class="icon-base ri ri-edit-box-line icon-22px"></i>
                        </button>
                        <button onclick="hapus(\'' . $row->id_dim_dosen . '\', \'' . addslashes($row->nama_lengkap_gelar) . '\')" class="btn btn-sm btn-text-danger rounded-pill btn-icon item-delete" title="Delete">
                            <i class="icon-base ri ri-delete-bin-line icon-22px"></i>
                        </button>
                    </div>';

            $data[] = $val;
            $no++;
        }

        return response()->json(['data' => $data]);
    }

    public function ajax_add(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $gelarDepan    = trim(strip_tags($request->input('gelar_depan', '')));
        $namaDosen     = trim(strip_tags($request->input('nama')));
        $gelarBelakang = trim(strip_tags($request->input('gelar_belakang', $request->input('gelar', ''))));

        $namaLengkap = trim(($gelarDepan ? $gelarDepan . ' ' : '') . $namaDosen . ($gelarBelakang ? ', ' . $gelarBelakang : ''));

        $simpan = DimDosen::create([
            'nidn_nik'           => strip_tags($request->input('nidn')),
            'nama_dosen'         => $namaDosen,
            'gelar_depan'        => $gelarDepan ?: null,
            'gelar_belakang'     => $gelarBelakang ?: null,
            'nama_lengkap_gelar' => $namaLengkap,
            'homebase_prodi'     => strip_tags($request->input('homebase_prodi', $request->input('keahlian', ''))),
            'status_aktif'       => $request->input('status_aktif', true),
        ]);
        $status = $simpan ? "Data tersimpan" : "Data gagal tersimpan";

        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }

    public function show(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $id = strip_tags($request->query('id'));
        $data = DimDosen::find($id);

        return response()->json($data);
    }

    public function ajax_edit(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $id = strip_tags($request->input('kode'));
        $dosen = DimDosen::find($id);

        if ($dosen) {
            $gelarDepan    = trim(strip_tags($request->input('gelar_depan', '')));
            $namaDosen     = trim(strip_tags($request->input('nama')));
            $gelarBelakang = trim(strip_tags($request->input('gelar_belakang', $request->input('gelar', ''))));

            $namaLengkap = trim(($gelarDepan ? $gelarDepan . ' ' : '') . $namaDosen . ($gelarBelakang ? ', ' . $gelarBelakang : ''));

            $update = $dosen->update([
                'nidn_nik'           => strip_tags($request->input('nidn')),
                'nama_dosen'         => $namaDosen,
                'gelar_depan'        => $gelarDepan ?: null,
                'gelar_belakang'     => $gelarBelakang ?: null,
                'nama_lengkap_gelar' => $namaLengkap,
                'homebase_prodi'     => strip_tags($request->input('homebase_prodi', $request->input('keahlian', ''))),
                'status_aktif'       => $request->has('status_aktif') ? (bool)$request->input('status_aktif') : $dosen->status_aktif,
            ]);
            $status = $update ? "Data tersimpan" : "Data gagal tersimpan";
        } else {
            $status = "Data tidak ditemukan";
        }

        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }

    public function hapus(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $id = $request->query('id');
        $dosen = DimDosen::find($id);

        if ($dosen) {
            try {
                $hapus = $dosen->delete();
                $status = $hapus ? "Data terhapus" : "Data gagal terhapus";
            } catch (\Exception $e) {
                $status = "Data gagal terhapus karena masih terhubung dengan Data Fakta Penelitian";
            }
        } else {
            $status = "Data tidak ditemukan";
        }

        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }
}