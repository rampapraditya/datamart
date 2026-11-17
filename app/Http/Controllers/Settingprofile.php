<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class Settingprofile extends Controller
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

        return view('setting.profile', $data);
    }

    public function proses(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idusers = session()->get('idusers');
        $nama    = strip_tags($request->input('nama'));
        $email   = strip_tags($request->input('email'));

        $user = User::find($idusers);
        if ($user) {
            $simpan = $user->update([
                'name'  => $nama,
                'email' => $email,
            ]);

            if ($simpan) {
                $status = "Data tersimpan";
                session()->put('nama', $nama);
            } else {
                $status = "Data gagal tersimpan";
            }
        } else {
            $status = "User tidak ditemukan";
        }

        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }

    public function upload_foto(Request $request)
    {
        if (!$request->session()->has('logged_admin') || $request->session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $idusers = $request->session()->get('idusers');

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $file = $request->file('file');
            $status = $this->update_dengan($file, $idusers);
        } else {
            $status = "File tidak ditemukan. Silakan pilih file untuk diunggah.";
        }

        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }

    private function update_dengan(UploadedFile $file, string $idusers)
    {
        $user = User::find($idusers);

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
            if ($user && !empty($user->foto_profil)) {
                $oldFilePath = public_path($user->foto_profil);
                if (file_exists($oldFilePath) && is_file($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            if ($user) {
                $update = $user->update(['foto_profil' => 'uploads/' . $fileName]);
                return $update ? "Foto berhasil diperbarui" : "Foto gagal diperbarui";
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
