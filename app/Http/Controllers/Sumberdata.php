<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AppSetting;
use App\Models\DimSumberData;

class Sumberdata extends Controller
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

        return view('sumber_data.index', $data);
    }

    public function ajaxList()
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $list = DimSumberData::orderBy('kode_sumber', 'asc')->get();

        $data = [];
        $no = 1;

        foreach ($list as $row) {
            $val = [];
            $val[] = $no;
            $val[] = $row->kode_sumber;
            $val[] = $row->nama_unit;
            $val[] = $row->jenis_media;
            $val[] = $row->keterangan ?? '-';
            $val[] = '<div class="d-flex align-items-center justify-content-center gap-2">
                        <button onclick="ganti(\'' . $row->id_dim_sumber_data . '\')" class="btn btn-sm btn-text-warning rounded-pill btn-icon item-edit" title="Edit">
                            <i class="icon-base ri ri-edit-box-line icon-22px"></i>
                        </button>
                        <button onclick="hapus(\'' . $row->id_dim_sumber_data . '\', \'' . addslashes($row->nama_unit) . '\')" class="btn btn-sm btn-text-danger rounded-pill btn-icon item-delete" title="Delete">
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

        $simpan = DimSumberData::create([
            'kode_sumber' => strtoupper(strip_tags($request->input('kode_sumber'))),
            'nama_unit'   => strip_tags($request->input('nama_unit')),
            'jenis_media' => strip_tags($request->input('jenis_media')),
            'keterangan'  => strip_tags($request->input('keterangan')),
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
        $data = DimSumberData::find($id);

        return response()->json($data);
    }

    public function ajax_edit(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $id = strip_tags($request->input('kode'));
        $sumber = DimSumberData::find($id);

        if ($sumber) {
            $update = $sumber->update([
                'kode_sumber' => strtoupper(strip_tags($request->input('kode_sumber'))),
                'nama_unit'   => strip_tags($request->input('nama_unit')),
                'jenis_media' => strip_tags($request->input('jenis_media')),
                'keterangan'  => strip_tags($request->input('keterangan')),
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
        $sumber = DimSumberData::find($id);

        if ($sumber) {
            try {
                $hapus = $sumber->delete();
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
