<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class Settingaccount extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $data['menu']  = $request->segment(1);
        $data['nama']  = session()->get('nama');
        $data['akses'] = session()->get('namaakses');

        // Foto profil pengguna dari tabel 'users'
        $foto = asset('img/def.png');
        $user = User::find(session()->get('idusers'));
        if ($user && !empty($user->foto_profil) && file_exists(public_path($user->foto_profil))) {
            $foto = asset($user->foto_profil);
        }
        $data['foto'] = $foto;

        // Data aplikasi dari tabel 'app_settings'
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

        return view('setting.index', $data);
    }

    public function proses(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $data = [
            'app_name'   => strip_tags($request->input('namaapp')),
            'instansi'   => strip_tags($request->input('organization')),
            'updated_at' => now(),
        ];

        $setting = AppSetting::first();
        if ($setting) {
            $simpan = $setting->update($data);
            $status = $simpan ? "Data tersimpan" : "Data gagal tersimpan";
        } else {
            $status = "Data pengaturan aplikasi tidak ditemukan. Silakan periksa database.";
        }

        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }

    public function upload_foto(Request $request)
    {
        if (!$request->session()->has('logged_admin') || $request->session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $file = $request->file('file');
            $status = $this->update_dengan($file);
        } else {
            $status = "File tidak ditemukan. Silakan pilih file untuk diunggah.";
        }

        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }

    private function update_dengan(UploadedFile $file)
    {
        $setting = AppSetting::first();

        $validator = validator(['file' => $file], [
            'file' => 'image|mimes:jpeg,jpg,png|max:10240',
        ]);

        if ($validator->fails()) {
            if ($file->getSize() / 1024 / 1024 >= 10) {
                return "Hanya diperkenankan file di bawah 10 MB";
            }
            return "Hanya diperkenankan file gambar (JPG/JPEG/PNG)";
        }

        $fileName = $file->hashName();
        $destinationPath = public_path('uploads');

        if ($file->move($destinationPath, $fileName)) {
            if ($setting && !empty($setting->logo_path)) {
                $oldFilePath = public_path($setting->logo_path);
                if (file_exists($oldFilePath) && is_file($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            if ($setting) {
                $update = $setting->update([
                    'logo_path'  => 'uploads/' . $fileName,
                    'updated_at' => now(),
                ]);

                return $update ? "Logo berhasil diperbarui" : "Logo gagal diperbarui";
            } else {
                $newFilePath = public_path('uploads/' . $fileName);
                if (file_exists($newFilePath) && is_file($newFilePath)) {
                    unlink($newFilePath);
                }

                return "Data tidak ditemukan. Silakan periksa database.";
            }
        }

        return "File gagal terupload";
    }
}