<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppSetting;
use App\Models\User;

class Home extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 1. Ambil data menu aktif
        $data['menu'] = $request->segment(1);

        // 2. Ambil data nama dan akses langsung dari session login
        $data['nama']  = session()->get('nama');
        $data['akses'] = session()->get('namaakses');

        // 3. Mengambil Foto Profil Pengguna dari tabel 'users'
        $foto = asset('img/def.png');
        $user = User::find(session()->get('idusers'));
        if ($user && !empty($user->foto_profil) && file_exists(public_path($user->foto_profil))) {
            $foto = asset($user->foto_profil);
        }
        $data['foto'] = $foto;

        // 4. Mengambil Nama Aplikasi & Logo Aplikasi dari tabel 'app_settings'
        $setting = AppSetting::first();
        if ($setting) {
            $logo = asset('img/def.png');
            if (!empty($setting->logo_path) && file_exists(public_path($setting->logo_path))) {
                $logo = asset($setting->logo_path);
            }
            $data['appname'] = $setting->app_name;
            $data['logo']    = $logo;
        } else {
            $data['appname'] = "Data Mart P3KM";
            $data['logo']    = asset('img/def.png');
        }

        // 5. Tampilkan halaman view home utama (resources/views/home/index.blade.php)
        return view('home.index', $data);
    }
}
