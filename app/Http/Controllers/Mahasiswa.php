<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use App\Models\Identitas;
use App\Models\Mmahasiswa;
use App\Models\Mprogramstudi;

class Mahasiswa extends Controller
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

        $data['prodi'] = Mprogramstudi::orderBy('nama_prodi', 'asc')->get();

        // 6. Tampilkan halaman
        return view('mahasiswa.index', $data);
    }

    public function ajaxList()
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $list = Mmahasiswa::with('programStudi')->orderBy('created_at', 'asc')->get();

        $data = [];
        $no = 1;

        foreach ($list as $row) {
            $val = [];
            $val[] = $no;
            $val[] = $row->nim;
            $val[] = $row->nama_mahasiswa;
            $val[] = $row->programStudi?->kode_prodi ?? '-';
            $val[] = $row->email;
            $val[] = $row->no_telepon;
            $val[] = $row->status_akademik;
            $val[] = '<div class="d-flex align-items-center justify-content-center gap-2">
                        <button onclick="ganti(\'' . $row->id_mahasiswa . '\')" class="btn btn-sm btn-text-warning rounded-pill btn-icon item-edit" title="Edit">
                            <i class="icon-base ri ri-edit-box-line icon-22px"></i>
                        </button>
                        <button onclick="hapus(\'' . $row->id_mahasiswa . '\', \'' . $row->nama_mahasiswa . '\')" class="btn btn-sm btn-text-danger rounded-pill btn-icon item-delete" title="Delete">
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

        $simpan = Mmahasiswa::create([
            'nim' => strip_tags($request->input('nim')),
            'nama_mahasiswa' => strip_tags($request->input('nama')),
            'id_program_studi' => strip_tags($request->input('program_studi')),
            'email' => strip_tags($request->input('email')),
            'no_telepon' => strip_tags($request->input('tlp')),
            'status_akademik' => strip_tags($request->input('status_akademik')),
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
        $data = Mmahasiswa::find($id);

        return response()->json($data);
    }

    public function ajax_edit(Request $request)
    {
        if (!session()->has('logged_admin') || session()->get('logged_admin') !== true) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $id = strip_tags($request->input('kode'));
        $data = Mmahasiswa::find($id);

        if ($data) {
            $update = $data->update([
                'nim' => strip_tags($request->input('nim')),
                'nama_mahasiswa' => strip_tags($request->input('nama')),
                'id_program_studi' => strip_tags($request->input('program_studi')),
                'email' => strip_tags($request->input('email')),
                'no_telepon' => strip_tags($request->input('tlp')),
                'status_akademik' => strip_tags($request->input('status_akademik'))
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
        $mahasiswa = Mmahasiswa::find($id);

        if ($mahasiswa) {
            $hapus = $mahasiswa->delete();
            $status = $hapus ? "Data terhapus" : "Data gagal terhapus";
        } else {
            $status = "Data tidak ditemukan";
        }

        return response()->json(['status' => $status], 200)
            ->header('X-CSRF-TOKEN', csrf_token());
    }
}
