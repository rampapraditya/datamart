<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Identitas;
use App\Models\Users;
use App\Libraries\Modul;

class Settingpassword extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil data menu aktif
        $data['menu'] = $request->segment(1);

        // 3. Ambil data nama dan akses langsung dari session login
        $data['nama']  = session()->get('nama');
        $data['akses'] = session()->get('namaakses');

        // 4. Mengambil Foto Profil Asli Pengguna dari database
        $user = Users::find(session()->get('idusers'));
        if ($user) {
            $foto = asset('img/def.png');
            if ($user && !empty($user->foto) && file_exists(public_path('uploads/' . $user->foto))) {
                $foto = asset('uploads/' . $user->foto);
            }
            $data['foto'] = $foto;
            $data['namauser'] = $user->nama;
            $data['emailusers'] = $user->email;
        } else {
            $data['foto'] = asset('img/def.png');
            $data['namauser'] = '';
            $data['emailusers'] = '';
        }

        // 5. Mengambil Nama Aplikasi & Logo Aplikasi dari tabel 'identitas'
        $identitas = Identitas::first();
        if ($identitas) {
            $logo = asset('img/def.png');
            if (!empty($identitas->logo) && file_exists(public_path('uploads/' . $identitas->logo))) {
                $logo = asset('uploads/' . $identitas->logo);
            }

            $data['appname']    = $identitas->namaapp;
            $data['email']      = $identitas->email;
            $data['organisasi'] = $identitas->organisasi;
            $data['tlp']        = $identitas->tlp;
            $data['alamat']     = $identitas->alamat;
            $data['kdpos']      = $identitas->kdpos;
            $data['logo']       = $logo;
        } else {
            // Fallback jika database kosong
            $data['appname']    = "Data Mart";
            $data['email']      = "";
            $data['organisasi'] = "";
            $data['tlp']        = "";
            $data['alamat']     = "";
            $data['kdpos']      = "";
            $data['logo']       = asset('img/def.png');
        }

        // 6. Tampilkan halaman
        return view('setting.password', $data);
    }

    public function proses(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $oldpass = $request->input('oldpass');
        $newpass = $request->input('newpass');
        $confpass = $request->input('confpass');

        $idusers = session()->get("idusers");

        // Cari data user berdasarkan idusers
        $user = Users::where('idusers', $idusers)->first();

        if (!$user) {
            $status = "User tidak ditemukan";
        } else {
            // Validasi password lama
            $oldpassEnkrip = Modul::enkrip_pass($oldpass);
            if ($user->pass !== $oldpassEnkrip) {
                $status = "Password lama tidak sesuai";
            } elseif ($newpass !== $confpass) {
                $status = "Password baru dan konfirmasi tidak sesuai";
            } else {
                // Update password baru
                $user->pass = Modul::enkrip_pass($newpass);
                $user->save();
                $status = "Password berhasil diperbarui";
            }
        }

        $output = ['status' => $status];

        return response()->json($output, 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }
}
