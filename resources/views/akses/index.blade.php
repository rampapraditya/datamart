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
                    <li class="breadcrumb-item active">Akses</li>
                </ol>
            </nav>
            <div class="card-datatable text-nowrap">
                <div class="dt-container dt-bootstrap5 dt-empty-footer">
                    <div class="row card-header mx-0 px-2">
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
                            <h5 class="card-title mb-0">Akses</h5>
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
                                <button class="btn btn-outline-primary waves-effect" type="button" onclick="modalUpload()">
                                    <span class="d-flex align-items-center">
                                        <i class="icon-base ri ri-file-excel-2-line icon-18px me-sm-1"></i>
                                        <span class="d-none d-sm-inline-block">Import Excel</span>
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
                                        <th style="width: 15%;">Kode</th>
                                        <th style="width: 25%;">Nama</th>
                                        <th style="width: 40%;">Deskripsi</th>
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
                        <input type="hidden" id="id" name="id" autocomplete="off" readonly>
                        <div class="row g-3 mt-1">
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="kode" name="kode" class="form-control" placeholder="Kode Akses (Contoh: ADM)" autocomplete="off" />
                                    <label for="kode">Kode Akses</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama Akses (Contoh: Administrator)" autocomplete="off" />
                                    <label for="nama">Nama Akses</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea id="deskripsi" name="deskripsi" class="form-control" style="height: 100px" placeholder="Deskripsi hak akses"></textarea>
                                    <label for="deskripsi">Deskripsi</label>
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

    <div class="modal fade" id="modal-upload" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Import File Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form-upload">
                        <div class="row g-3 mt-1">
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <select id="upload_sumber" class="form-select">
                                        <option value="kmhs">1. Kemahasiswaan (Kmhs)</option>
                                        <option value="prodi">2. Program Studi (Prodi)</option>
                                        <option value="ppta_proposal">3. PPTA - Proposal TA</option>
                                        <option value="ppta_laporan">4. PPTA - Laporan Akhir TA</option>
                                        <option value="ppkp">5. PPKP - Kerja Praktik</option>
                                    </select>
                                    <label for="upload_sumber">Sumber Data</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="file_excel">Pilih File Excel (.xlsx / .xls / .csv)</label>
                                <input type="file" id="file_excel" class="form-control" accept=".xlsx,.xls,.csv" />
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button id="btnUpload" type="button" class="btn btn-primary" onclick="saveUpload()">
                        <i class="icon-base ri ri-upload-2-line icon-18px me-1"></i> Upload
                    </button>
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
                url: "{{ url('akses/ajax-list') }}",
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
                    "width": "40%"
                },
                {
                    "targets": 4,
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
        $('#modal-title').text('Tambah Akses');
    }

    function save() {
        let id = document.getElementById('id').value;
        let kode = document.getElementById('kode').value;
        let nama = document.getElementById('nama').value;
        let deskripsi = document.getElementById('deskripsi').value;

        if (kode === '') {
            iziToast.warning({
                title: 'Info',
                message: "Kode akses tidak boleh kosong",
                position: 'topRight'
            });
        } else if (nama === '') {
            iziToast.warning({
                title: 'Info',
                message: "Nama akses tidak boleh kosong",
                position: 'topRight'
            });
        } else {
            $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
            $('#btnSave').attr('disabled', true);

            var url = "";
            if (save_method === 'add') {
                url = "{{ url('akses/ajax-add') }}";
            } else {
                url = "{{ url('akses/ajax-edit') }}";
            }

            let form_data = new FormData();
            form_data.append('id', id);
            form_data.append('kode', kode);
            form_data.append('nama', nama);
            form_data.append('deskripsi', deskripsi);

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
                    if (csrfToken) $('meta[name="csrf-token"]').attr('content', csrfToken);

                    $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Save');
                    $('#btnSave').attr('disabled', false);

                    if (response.status == "Data tersimpan" || response.status == "Data terupdate") {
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
                    if (csrfToken) $('meta[name="csrf-token"]').attr('content', csrfToken);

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
            message: 'Apakah yakin menghapus akses ' + nama + ' ?',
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
                            url: "{{ url('akses/hapus') }}",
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
        $('#modal-title').text('Ganti Akses');

        $.ajax({
            url: "{{ url('akses/show') }}",
            type: "GET",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(response) {
                document.getElementById('id').value = response.id;
                document.getElementById('kode').value = response.kode_role;
                document.getElementById('nama').value = response.nama_role;
                document.getElementById('deskripsi').value = response.deskripsi ?? '';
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

    function modalUpload() {
        if (document.activeElement) document.activeElement.blur();
        document.getElementById('form-upload').reset();
        let activeFilter = document.getElementById('filter_sumber').value;
        document.getElementById('upload_sumber').value = (activeFilter === 'semua' || activeFilter === '') ? 'kmhs' : activeFilter;
        $('#modal-upload').modal('show');
    }

    function saveUpload() {
        let sumber = document.getElementById('upload_sumber').value;
        let fileInput = document.getElementById('file_excel');

        if (fileInput.files.length === 0) {
            iziToast.warning({
                title: 'Info',
                message: "Pilih file Excel terlebih dahulu",
                position: 'topRight'
            });
            return;
        }

        $('#btnUpload').html('<i class="icon-base ri ri-loader-4-line icon-18px me-1"></i> Uploading...');
        $('#btnUpload').attr('disabled', true);

        let form_data = new FormData();
        form_data.append('sumber_data', sumber);
        form_data.append('file_excel', fileInput.files[0]);

        $.ajax({
            url: "{{ url('etl-upload/proses-upload') }}",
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
                if (csrfToken) $('meta[name="csrf-token"]').attr('content', csrfToken);

                $('#btnUpload').html('<i class="icon-base ri ri-upload-2-line icon-18px me-1"></i> Upload');
                $('#btnUpload').attr('disabled', false);

                if (response.status === "Data tersimpan") {
                    iziToast.success({
                        title: 'Info',
                        message: response.message,
                        position: 'topRight'
                    });
                    reload();
                    $('#modal-upload').modal('hide');
                } else {
                    iziToast.info({
                        title: 'Info',
                        message: response.message,
                        position: 'topRight'
                    });
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                let csrfToken = jqXHR.getResponseHeader('X-CSRF-TOKEN');
                if (csrfToken) $('meta[name="csrf-token"]').attr('content', csrfToken);

                iziToast.error({
                    title: 'Error',
                    message: jqXHR.responseJSON?.message || "Error json " + errorThrown,
                    position: 'topRight'
                });
                $('#btnUpload').html('<i class="icon-base ri ri-upload-2-line icon-18px me-1"></i> Upload');
                $('#btnUpload').attr('disabled', false);
            }
        });
    }
</script>
@endsection