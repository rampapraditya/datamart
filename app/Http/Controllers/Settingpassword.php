<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\AppSetting;
use App\Models\User;

class Settingpassword extends Controller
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
            $data['email']      = 'p3km@dinamika.ac.id';
            $data['organisasi'] = $setting->instansi;
            $data['tlp']        = '-';
            $data['alamat']     = 'Jl. Raya Kedung Baruk No. 98, Surabaya';
            $data['kdpos']      = '60298';
            $data['logo']       = $logo;
        } else {
            $data['appname']    = "Data Mart P3KM";
            $data['email']      = "";
            $data['organisasi'] = "Universitas Dinamika";
            $data['tlp']        = "";
            $data['alamat']     = "";
            $data['kdpos']      = "";
            $data['logo']       = asset('img/def.png');
        }

        return view('setting.password', $data);
    }

    public function proses(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $oldpass  = $request->input('oldpass');
        $newpass  = $request->input('newpass');
        $confpass = $request->input('confpass');

        $user = User::find(session()->get('idusers'));

        if (!$user) {
            $status = "User tidak ditemukan";
        } elseif (!Hash::check($oldpass, $user->password)) {
            $status = "Password lama tidak sesuai";
        } elseif ($newpass !== $confpass) {
            $status = "Password baru dan konfirmasi tidak sesuai";
        } else {
            $user->password = Hash::make($newpass);
            $user->save();
            $status = "Password berhasil diperbarui";
        }

        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }
}
