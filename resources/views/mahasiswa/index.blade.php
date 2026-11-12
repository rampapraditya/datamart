@extends('index')
@section('content')
<div class="container-xxl grow container-p-y">
    <div class="card">
        <div class="card-body">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom-icon">
                    <li class="breadcrumb-item">
                        <a href="{{ url('home') }}">Dashboard</a>
                        <i class="breadcrumb-icon icon-base ri ri-arrow-right-s-line align-middle"></i>
                    </li>
                    <li class="breadcrumb-item active">Mahasiswa</li>
                </ol>
            </nav>
            <div class="card-datatable text-nowrap">
                <div class="dt-container dt-bootstrap5 dt-empty-footer">
                    <div class="row card-header mx-0 px-2">
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
                            <h5 class="card-title mb-0">Mahasiswa</h5>
                        </div>
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto">
                            <div class="dt-buttons d-flex flex-wrap gap-2">
                                <button class="btn btn-label-secondary waves-effect border-none" type="button" onclick="reload()">
                                    <span>
                                        <span class="d-flex align-items-center gap-2">
                                            <i class="icon-base ri ri-refresh-line icon-18px"></i>
                                            <span class="d-none d-sm-inline-block">Refresh</span>
                                        </span>
                                    </span>
                                </button>
                                <button class="btn create-new btn-primary" type="button" onclick="add()">
                                    <span>
                                        <span class="d-flex align-items-center">
                                            <i class="icon-base ri ri-add-line icon-18px me-sm-1"></i>
                                            <span class="d-none d-sm-inline-block">Add</span>
                                        </span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="justify-content-between dt-layout-table">
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-full table-responsive">
                            <table id="tb" class="datatables-basic table table-bordered table-responsive dataTable dtr-column">
                                <thead>
                                    <tr>
                                        <th style="width: 4%;">#</th>
                                        <th style="width: 12%;">NIM</th>
                                        <th style="width: 16%;">Nama</th>
                                        <th style="width: 11%;">Prodi</th>
                                        <th style="width: 20%;">Email</th>
                                        <th style="width: 13%;">No Telp</th>
                                        <th style="width: 9%;">Status</th>
                                        <th style="text-align: center; width: 15%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="modal-title">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form">
                        <input type="hidden" id="kode" autocomplete="off" readonly>
                        <div class="row">
                            <div class="col-12 mb-4 mt-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="nim" class="form-control" placeholder="NIM" autocomplete="off" />
                                    <label for="nim">NIM</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-4 mt-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="nama" class="form-control" placeholder="Nama Mahasiswa" autocomplete="off" />
                                    <label for="nama">Nama Mahasiswa</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-4 mt-2">
                                <div class="form-floating form-floating-outline">
                                    <select id="program_studi" name="program_studi" class="form-select">
                                        <option value="">-- Pilih Program Studi --</option>
                                        @foreach ($prodi as $p)
                                        <option value="{{ $p->id_program_studi }}">
                                            {{ $p->kode_prodi }} - {{ $p->nama_prodi }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <label for="program_studi">Program Studi</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-4 mt-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="email" id="email" class="form-control" placeholder="Email" autocomplete="off" />
                                    <label for="email">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-4 mt-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="tlp" class="form-control" placeholder="No Telepon" autocomplete="off" />
                                    <label for="tlp">No Telepon</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-4 mt-2">
                                <div class="form-floating form-floating-outline">
                                    <select id="status_akademik" name="status_akademik" class="form-select">
                                        <option value="">-- Pilih Status Akademik --</option>
                                        <option value="Aktif">Aktif</option>
                                        <option value="Tidak Aktif">Tidak Aktif</option>
                                    </select>
                                    <label for="status_akademik">Status Akademik</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button id="btnSave" type="button" class="btn btn-primary" onclick="save()">Save</button>
                </div>
            </div>
        </div>
    </div>

</div>

<script type="text/javascript">
    let save_method;
    let table;

    $(document).ready(function() {
        table = $('#tb').DataTable({
            destroy: true,
            autoWidth: false,
            ajax: {
                url: "{{ url('mahasiswa/ajax-list') }}",
                type: "GET"
            },
            "columnDefs": [{
                    "targets": 0, // #
                    "width": "4%"
                },
                {
                    "targets": 1, // NIM
                    "width": "12%"
                },
                {
                    "targets": 2, // Nama
                    "width": "16%"
                },
                {
                    "targets": 3, // Prodi
                    "width": "11%"
                },
                {
                    "targets": 4, // Email
                    "width": "20%"
                },
                {
                    "targets": 5, // No Telp
                    "width": "13%"
                },
                {
                    "targets": 6, // Status Akademik
                    "width": "9%"
                },
                {
                    "targets": 7, // Action
                    "width": "15%",
                    "className": "text-center"
                }
            ]
        });
    });

    function reload() {
        table.ajax.reload(null, false);
    }

    function add() {
        if (document.activeElement) {
            document.activeElement.blur();
        }
        save_method = 'add';
        $('#form')[0].reset();
        $('#modal').modal('show');
        $('#modal-title').text('Tambah Dosen');
    }

    function save() {
        let kode = document.getElementById('kode').value;
        let nim = document.getElementById('nim').value;
        let nama = document.getElementById('nama').value;
        let program_studi = document.getElementById('program_studi').value;
        let email = document.getElementById('email').value;
        let tlp = document.getElementById('tlp').value;
        let status_akademik = document.getElementById('status_akademik').value;

        if (nim === '') {
            iziToast.warning({
                title: 'Info',
                message: "NIM tidak boleh kosong",
                position: 'topRight'
            });
        } else if (nama === '') {
            iziToast.warning({
                title: 'Info',
                message: "Nama tidak boleh kosong",
                position: 'topRight'
            });
        } else if (program_studi === '') {
            iziToast.warning({
                title: 'Info',
                message: "Program Studi tidak boleh kosong",
                position: 'topRight'
            });
        } else {
            $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
            $('#btnSave').attr('disabled', true);

            var url = "";
            if (save_method === 'add') {
                url = "{{ url('mahasiswa/ajax-add') }}";
            } else {
                url = "{{ url('mahasiswa/ajax-edit') }}";
            }

            let form_data = new FormData();
            form_data.append('kode', kode);
            form_data.append('nim', nim);
            form_data.append('nama', nama);
            form_data.append('program_studi', program_studi);
            form_data.append('email', email);
            form_data.append('tlp', tlp);
            form_data.append('status_akademik', status_akademik);

            $.ajax({
                url: url,
                dataType: 'JSON',
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'POST',
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
                },
                success: function(response, status, xhr) {
                    let csrfToken = xhr.getResponseHeader('X-CSRF-TOKEN');
                    $('meta[name="csrf-token"]').attr('content', csrfToken);

                    $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Save');
                    $('#btnSave').attr('disabled', false);

                    if (response.status == "Data tersimpan") {

                        iziToast.success({
                            title: 'Info',
                            message: response.status,
                            position: 'topRight'
                        });

                        reload();
                        $('#modal').modal('hide');

                    } else {
                        iziToast.info({
                            title: 'Info',
                            message: response.status,
                            position: 'topRight'
                        });
                    }
                },
                error: function(response, status, xhr) {
                    let csrfToken = xhr.getResponseHeader('X-CSRF-TOKEN');
                    $('meta[name="csrf-token"]').attr('content', csrfToken);

                    iziToast.error({
                        title: 'Error',
                        message: "Error json " + errorThrown,
                        position: 'topRight'
                    });

                    $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Save');
                    $('#btnSave').attr('disabled', false);
                }
            });
        }
    }

    function hapus(id, nama) {
        iziToast.show({
            color: 'dark',
            icon: 'fas fa-question',
            title: 'Konfirmasi',
            message: 'Apakah yakin menghapus mahasiswa ' + nama + ' ?',
            position: 'center', // bottomRight, bottomLeft, topRight, topLeft, topCenter, bottomCenter
            progressBarColor: 'rgb(0, 255, 184)',
            buttons: [
                [
                    '<button>Ok</button>',
                    function(instance, toast) {
                        instance.hide({
                            transitionOut: 'fadeOutUp'
                        }, toast);

                        $.ajax({
                            url: "{{ url('mahasiswa/hapus') }}",
                            type: "GET",
                            data: {
                                id: id
                            },
                            dataType: "JSON",
                            success: function(data) {
                                if (data.status == "Data terhapus") {
                                    iziToast.success({
                                        title: 'Info',
                                        message: data.status,
                                        position: 'topRight'
                                    });
                                    reload();
                                } else {
                                    iziToast.info({
                                        title: 'Info',
                                        message: data.status,
                                        position: 'topRight'
                                    });
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                iziToast.error({
                                    title: 'Error',
                                    message: "Error json " + errorThrown,
                                    position: 'topRight'
                                });
                            }
                        });
                    }
                ],
                [
                    '<button>Close</button>',
                    function(instance, toast) {
                        instance.hide({
                            transitionOut: 'fadeOutUp'
                        }, toast);
                    }
                ]
            ]
        });
    }

    function ganti(id) {
        if (document.activeElement) {
            document.activeElement.blur();
        }
        save_method = 'update';
        $('#form')[0].reset();
        $('#modal').modal('show');
        $('#modal-title').text('Ganti Mahasiswa');

        $.ajax({
            url: "{{ url('mahasiswa/show') }}",
            type: "GET",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(response) {
                document.getElementById('kode').value = response.id_mahasiswa;
                document.getElementById('nim').value = response.nim;
                document.getElementById('nama').value = response.nama_mahasiswa;
                document.getElementById('program_studi').value = response.id_program_studi;
                document.getElementById('email').value = response.email;
                document.getElementById('tlp').value = response.no_telepon;
                document.getElementById('status_akademik').value = response.status_akademik;
            },
            error: function(jqXHR, textStatus, errorThrown) {
                iziToast.error({
                    title: 'Error',
                    message: "Error json " + errorThrown,
                    position: 'topRight'
                });
            }
        });
    }
</script>
@endsection