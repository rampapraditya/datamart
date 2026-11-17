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
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 15%;">NIM</th>
                                        <th style="width: 25%;">Nama Mahasiswa</th>
                                        <th style="width: 22%;">Program Studi</th>
                                        <th style="width: 10%; text-align: center;">Angkatan</th>
                                        <th style="width: 11%; text-align: center;">Jenis Kelamin</th>
                                        <th style="text-align: center; width: 12%;">Action</th>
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
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="nim" class="form-control" placeholder="Contoh: 22410100076" autocomplete="off" />
                                    <label for="nim">NIM</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" id="angkatan" class="form-control" placeholder="Contoh: 2022" autocomplete="off" />
                                    <label for="angkatan">Angkatan</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="nama" class="form-control" placeholder="Nama Mahasiswa" autocomplete="off" />
                                    <label for="nama">Nama Mahasiswa</label>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-floating form-floating-outline">
                                    <select id="program_studi" name="program_studi" class="form-select">
                                        <option value="">-- Pilih Program Studi --</option>
                                        @foreach ($prodi as $p)
                                        <option value="{{ $p->kode_prodi }}">
                                            {{ $p->kode_prodi }} - {{ $p->nama_prodi }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <label for="program_studi">Program Studi</label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-floating form-floating-outline">
                                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-select">
                                        <option value="">-- Pilih --</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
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
                    "targets": 0,
                    "width": "5%"
                },
                {
                    "targets": 1,
                    "width": "15%"
                },
                {
                    "targets": 2,
                    "width": "25%"
                },
                {
                    "targets": 3,
                    "width": "22%"
                },
                {
                    "targets": 4,
                    "width": "10%",
                    "className": "text-center"
                },
                {
                    "targets": 5,
                    "width": "11%",
                    "className": "text-center"
                },
                {
                    "targets": 6,
                    "width": "12%",
                    "className": "text-center"
                }
            ]
        });

        // Otomatis deteksi Angkatan & Kode Prodi dari NIM Undika (contoh: 22410100076)
        $('#nim').on('input', function() {
            let nimVal = $(this).val().trim();
            if (nimVal.length >= 2 && !isNaN(nimVal.substring(0, 2))) {
                document.getElementById('angkatan').value = '20' + nimVal.substring(0, 2);
            }
            if (nimVal.length >= 7) {
                let kodeProdiNim = nimVal.substring(2, 7);
                if ($("#program_studi option[value='" + kodeProdiNim + "']").length > 0) {
                    document.getElementById('program_studi').value = kodeProdiNim;
                }
            }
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
        $('#modal-title').text('Tambah Mahasiswa');
    }

    function save() {
        let kode = document.getElementById('kode').value;
        let nim = document.getElementById('nim').value.trim();
        let nama = document.getElementById('nama').value.trim();
        let program_studi = document.getElementById('program_studi').value;
        let angkatan = document.getElementById('angkatan').value.trim();
        let jenis_kelamin = document.getElementById('jenis_kelamin').value;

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
        } else if (angkatan === '') {
            iziToast.warning({
                title: 'Info',
                message: "Angkatan tidak boleh kosong",
                position: 'topRight'
            });
        } else {
            $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
            $('#btnSave').attr('disabled', true);

            let url = (save_method === 'add') ?
                "{{ url('mahasiswa/ajax-add') }}" :
                "{{ url('mahasiswa/ajax-edit') }}";

            let form_data = new FormData();
            form_data.append('kode', kode);
            form_data.append('nim', nim);
            form_data.append('nama', nama);
            form_data.append('program_studi', program_studi);
            form_data.append('angkatan', angkatan);
            form_data.append('jenis_kelamin', jenis_kelamin);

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
                    if (csrfToken) {
                        $('meta[name="csrf-token"]').attr('content', csrfToken);
                    }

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
                error: function(jqXHR, textStatus, errorThrown) {
                    let csrfToken = jqXHR.getResponseHeader('X-CSRF-TOKEN');
                    if (csrfToken) {
                        $('meta[name="csrf-token"]').attr('content', csrfToken);
                    }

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
            position: 'center',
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
        $('#modal-title').text('Edit Mahasiswa');

        $.ajax({
            url: "{{ url('mahasiswa/show') }}",
            type: "GET",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(response) {
                document.getElementById('kode').value = response.id_dim_mahasiswa;
                document.getElementById('nim').value = response.nim;
                document.getElementById('nama').value = response.nama_mahasiswa;
                document.getElementById('program_studi').value = response.kode_prodi;
                document.getElementById('angkatan').value = response.angkatan;
                document.getElementById('jenis_kelamin').value = response.jenis_kelamin ?? '';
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