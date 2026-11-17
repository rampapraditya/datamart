<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AppSetting;
use App\Models\DimMahasiswa;
use App\Models\DimProgramStudi;

class Mahasiswa extends Controller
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

        $data['prodi'] = DimProgramStudi::orderBy('kode_prodi', 'asc')->get();

        return view('mahasiswa.index', $data);
    }

    public function ajaxList()
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil kamus prodi berdasarkan kode_prodi
        $mapProdi = DimProgramStudi::pluck('nama_prodi', 'kode_prodi')->toArray();
        $list = DimMahasiswa::orderBy('nim', 'asc')->get();

        $data = [];
        $no = 1;

        foreach ($list as $row) {
            $namaProdi = isset($mapProdi[$row->kode_prodi])
                ? $row->kode_prodi . ' - ' . $mapProdi[$row->kode_prodi]
                : ($row->kode_prodi ?? '-');

            $jkLabel = $row->jenis_kelamin === 'L' ? 'Laki-laki' : ($row->jenis_kelamin === 'P' ? 'Perempuan' : '-');

            $val = [];
            $val[] = $no;
            $val[] = $row->nim;
            $val[] = $row->nama_mahasiswa;
            $val[] = $namaProdi;
            $val[] = $row->angkatan;
            $val[] = $jkLabel;
            $val[] = '<div class="d-flex align-items-center justify-content-center gap-2">
                        <button onclick="ganti(\'' . $row->id_dim_mahasiswa . '\')" class="btn btn-sm btn-text-warning rounded-pill btn-icon item-edit" title="Edit">
                            <i class="icon-base ri ri-edit-box-line icon-22px"></i>
                        </button>
                        <button onclick="hapus(\'' . $row->id_dim_mahasiswa . '\', \'' . addslashes($row->nama_mahasiswa) . '\')" class="btn btn-sm btn-text-danger rounded-pill btn-icon item-delete" title="Delete">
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

        $nim = strip_tags($request->input('nim'));
        // Jika angkatan kosong, otomatis ambil dari 2 digit awal NIM (misal 22410100076 -> 2022)
        $angkatan = $request->input('angkatan') ?: (int)('20' . substr($nim, 0, 2));

        $simpan = DimMahasiswa::create([
            'nim'            => $nim,
            'nama_mahasiswa' => strip_tags($request->input('nama')),
            'kode_prodi'     => strip_tags($request->input('program_studi')),
            'angkatan'       => (int) $angkatan,
            'jenis_kelamin'  => strip_tags($request->input('jenis_kelamin')) ?: null,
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
        $data = DimMahasiswa::find($id);

        return response()->json($data);
    }

    public function ajax_edit(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $id = strip_tags($request->input('kode'));
        $mhs = DimMahasiswa::find($id);

        if ($mhs) {
            $nim = strip_tags($request->input('nim'));
            $angkatan = $request->input('angkatan') ?: (int)('20' . substr($nim, 0, 2));

            $update = $mhs->update([
                'nim'            => $nim,
                'nama_mahasiswa' => strip_tags($request->input('nama')),
                'kode_prodi'     => strip_tags($request->input('program_studi')),
                'angkatan'       => (int) $angkatan,
                'jenis_kelamin'  => strip_tags($request->input('jenis_kelamin')) ?: null,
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
        $mahasiswa = DimMahasiswa::find($id);

        if ($mahasiswa) {
            try {
                $hapus = $mahasiswa->delete();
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
