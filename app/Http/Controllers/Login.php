<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\AppSetting;
use App\Models\User;

class Login extends Controller
{
    public function index()
    {
        $data = [];

        $setting = AppSetting::first();
        if ($setting) {
            $logo = asset('img/def.png');
            if (!empty($setting->logo_path) && file_exists(public_path($setting->logo_path))) {
                $logo = asset($setting->logo_path);
            } elseif (!empty($setting->logo_path) && file_exists(public_path('uploads/' . $setting->logo_path))) {
                $logo = asset('uploads/' . $setting->logo_path);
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

        return view('login', $data);
    }

    public function proses(Request $request)
    {
        clearstatcache();

        // 1. Ambil data input dari request AJAX
        $username = strip_tags($request->input('user'));
        $passwordRaw = strip_tags($request->input('pass'));

        $user = User::with('role')->where('username', $username)->first();

        if (!$user) {
            $status = "Sorry, user not found!";
        } elseif (!$user->is_active) {
            $status = "Account is inactive!";
        } else {
            // 2. Validasi password menggunakan Hash Laravel (Bcrypt)
            if (!Hash::check($passwordRaw, $user->password)) {
                $status = "You are not authorized to access!";
            } else {
                // 3. Validasi hak akses berdasarkan kode_role baru
                if ($user->role && in_array($user->role->kode_role, ['ADMIN_P3KM', 'PIMPINAN', 'OPERATOR'])) {
                    session()->put([
                        'idusers'      => $user->id,
                        'nama'         => $user->name,
                        'kode_role'    => $user->role->kode_role,
                        'namaakses'    => $user->role->nama_role,
                        'logged_admin' => true
                    ]);

                    // Commit session secara paksa sebelum redirect AJAX
                    session()->save();

                    $status = "ok";
                } else {
                    $status = "Not your access!";
                }
            }
        }

        // 4. Kembalikan response JSON beserta Token CSRF baru
        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }

    public function logout()
    {
        session()->flush();
        clearstatcache();

        return redirect('login');
    }
}
