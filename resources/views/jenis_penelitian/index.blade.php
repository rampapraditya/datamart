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
                    <li class="breadcrumb-item active">Jenis Penelitian</li>
                </ol>
            </nav>
            <div class="card-datatable text-nowrap">
                <div class="dt-container dt-bootstrap5 dt-empty-footer">
                    <div class="row card-header mx-0 px-2">
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
                            <h5 class="card-title mb-0">Dimensi Jenis Penelitian</h5>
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
                                        <th style="width: 14%;">Kode Jenis</th>
                                        <th style="width: 31%;">Nama Jenis Penelitian</th>
                                        <th style="width: 20%;">Kategori Utama</th>
                                        <th style="width: 15%; text-align: center;">Tingkat</th>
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

    <!-- Modal Form -->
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
                                    <input type="text" id="kode_jenis" class="form-control" placeholder="Contoh: JNS-HKI" autocomplete="off" />
                                    <label for="kode_jenis">Kode Jenis</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="tingkat" class="form-select">
                                        <option value="Internal">Internal</option>
                                        <option value="Nasional">Nasional</option>
                                        <option value="Internasional">Internasional</option>
                                    </select>
                                    <label for="tingkat">Tingkat</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="nama_jenis" class="form-control" placeholder="Contoh: Hak Kekayaan Intelektual (HKI)" autocomplete="off" />
                                    <label for="nama_jenis">Nama Jenis Penelitian / Luaran</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <select id="kategori_utama" class="form-select">
                                        <option value="Akademik">Akademik</option>
                                        <option value="Publikasi">Publikasi</option>
                                        <option value="Hibah/Kompetisi">Hibah/Kompetisi</option>
                                        <option value="Luaran Lainnya">Luaran Lainnya</option>
                                    </select>
                                    <label for="kategori_utama">Kategori Utama</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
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
                url: "{{ url('jenis-penelitian/ajax-list') }}",
                type: "GET"
            },
            "columnDefs": [{
                    "targets": 0,
                    "width": "5%"
                },
                {
                    "targets": 1,
                    "width": "14%"
                },
                {
                    "targets": 2,
                    "width": "31%"
                },
                {
                    "targets": 3,
                    "width": "20%"
                },
                {
                    "targets": 4,
                    "width": "15%",
                    "className": "text-center"
                },
                {
                    "targets": 5,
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
        document.getElementById('form').reset();
        document.getElementById('kode').value = '';
        $('#modal').modal('show');
        $('#modal-title').text('Tambah Jenis Penelitian');
    }

    function save() {
        let kode = document.getElementById('kode').value;
        let kode_jenis = document.getElementById('kode_jenis').value.trim();
        let nama_jenis = document.getElementById('nama_jenis').value.trim();
        let kategori_utama = document.getElementById('kategori_utama').value;
        let tingkat = document.getElementById('tingkat').value;

        if (kode_jenis === '') {
            iziToast.warning({
                title: 'Info',
                message: "Kode jenis tidak boleh kosong",
                position: 'topRight'
            });
        } else if (nama_jenis === '') {
            iziToast.warning({
                title: 'Info',
                message: "Nama jenis penelitian tidak boleh kosong",
                position: 'topRight'
            });
        } else {
            $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
            $('#btnSave').attr('disabled', true);

            let url = (save_method === 'add') ?
                "{{ url('jenis-penelitian/ajax-add') }}" :
                "{{ url('jenis-penelitian/ajax-edit') }}";

            let form_data = new FormData();
            form_data.append('kode', kode);
            form_data.append('kode_jenis', kode_jenis);
            form_data.append('nama_jenis', nama_jenis);
            form_data.append('kategori_utama', kategori_utama);
            form_data.append('tingkat', tingkat);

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
            message: 'Apakah yakin menghapus jenis penelitian ' + nama + ' ?',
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
                            url: "{{ url('jenis-penelitian/hapus') }}",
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
        document.getElementById('form').reset();
        $('#modal').modal('show');
        $('#modal-title').text('Edit Jenis Penelitian');

        $.ajax({
            url: "{{ url('jenis-penelitian/show') }}",
            type: "GET",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(response) {
                document.getElementById('kode').value = response.id_dim_jenis_penelitian;
                document.getElementById('kode_jenis').value = response.kode_jenis;
                document.getElementById('nama_jenis').value = response.nama_jenis;
                document.getElementById('kategori_utama').value = response.kategori_utama;
                document.getElementById('tingkat').value = response.tingkat ?? 'Internal';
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