<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Identitas;
use App\Models\Users;
use Illuminate\Http\UploadedFile;

class Settingprofile extends Controller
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
            if ($user && !empty($user->foto) && file_exists(public_path($user->foto))) {
                $foto = asset($user->foto);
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
        return view('setting.profile', $data);
    }

    public function proses(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $data = [
            'namaapp' => strip_tags($request->input('namaapp')),
            'email' => strip_tags($request->input('email')),
            'organisasi' => strip_tags($request->input('organization')),
            'tlp' => strip_tags($request->input('tlp')),
            'alamat' => strip_tags($request->input('address')),
            'kdpos' => strip_tags($request->input('postalCode'))
        ];

        // update dengan where
        // $simpan = Identitas::where('kode', $request->input('id'))->update($data);

        // update tanpa where karena hanya ada satu record di tabel identitas
        $identitas = Identitas::first();
        if ($identitas) {
            $simpan = $identitas->update($data);
            if ($simpan) {
                $status = "Data tersimpan";
            } else {
                $status = "Data gagal tersimpan";
            }
        } else {
            $status = "Data identitas tidak ditemukan. Silakan periksa database.";
        }
        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }

    public function upload_foto(Request $request)
    {
        // 1. Proteksi Session Login ala Laravel
        if (!$request->session()->has('logged_admin') || $request->session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cek apakah ada file yang diunggah dan valid
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $file = $request->file('file');
            $status = $this->update_dengan($file);
        } else {
            $status = "File tidak ditemukan. Silakan pilih file untuk diunggah.";
        }

        // 3. Return JSON Response beserta token baru untuk AJAX
        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }

    private function update_dengan(UploadedFile $file)
    {
        // 1. Ambil data identitas saat ini (Single Row)
        $identitas = Identitas::first();

        // 2. Validasi Ekstensi, Mime, dan Ukuran File (Maksimal 10MB = 10240 KB)
        $validator = validator(['file' => $file], [
            'file' => 'image|mimes:jpeg,jpg,png|max:10240',
        ]);

        if ($validator->fails()) {
            // Cek spesifik jika ukurannya yang melebihi batas
            if ($file->getSize() / 1024 / 1024 >= 10) {
                return "Hanya diperkenankan file di bawah 10 MB";
            }
            return "Hanya diperkenankan file gambar (JPG/JPEG/PNG)";
        }

        // 3. Buat nama file acak yang unik & aman
        $fileName = $file->hashName();

        // 4. Tentukan target folder tujuan (langsung ke public/uploads)
        $destinationPath = public_path('uploads');

        // 5. Eksekusi pemindahan file fisik langsung ke folder public/uploads
        if ($file->move($destinationPath, $fileName)) {

            // Hapus logo lama dari folder public/uploads jika sukses upload file baru
            if ($identitas && !empty($identitas->logo)) {
                $oldFilePath = public_path('uploads/' . $identitas->logo);
                if (file_exists($oldFilePath) && is_file($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            // 6. Jalankan logika Update jika data identitas ditemukan
            if ($identitas) {
                $data = ['logo' => $fileName];
                $update = $identitas->update($data);

                return $update ? "Logo berhasil diperbarui" : "Logo gagal diperbarui";
            } else {
                // Bersihkan kembali file baru yang terlanjur ter-upload karena data DB tidak ditemukan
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
