<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AppSetting;
use App\Models\DimWaktu;

class Dimensiwaktu extends Controller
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

        return view('dimensi_waktu.index', $data);
    }

    public function ajaxList()
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $list = DimWaktu::orderBy('tanggal', 'desc')->get();

        $data = [];
        $no = 1;

        foreach ($list as $row) {
            $badgeSemester = $row->semester === 'Ganjil'
                ? '<span class="badge bg-label-primary">Ganjil</span>'
                : '<span class="badge bg-label-info">Genap</span>';

            $val = [];
            $val[] = $no;
            $val[] = date('d-m-Y', strtotime($row->tanggal));
            $val[] = $row->hari . ' ' . $row->nama_bulan . ' ' . $row->tahun;
            $val[] = 'Q' . $row->kuartal;
            $val[] = $badgeSemester;
            $val[] = $row->tahun_akademik;

            $data[] = $val;
            $no++;
        }

        return response()->json(['data' => $data]);
    }
}
