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
                    <li class="breadcrumb-item active">Dosen</li>
                </ol>
            </nav>
            <div class="card-datatable text-nowrap">
                <div class="dt-container dt-bootstrap5 dt-empty-footer">
                    <div class="row card-header mx-0 px-2">
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
                            <h5 class="card-title mb-0">Dosen</h5>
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
                                        <th style="width: 11%;">NIDN</th>
                                        <th style="width: 21%;">Dosen</th>
                                        <th style="width: 12%;">Gelar</th>
                                        <th style="width: 21%;">Email</th>
                                        <th style="width: 20%;">Keahlian</th>
                                        <th style="text-align: center; width: 11%;">Action</th>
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
                                    <input type="text" id="nidn" class="form-control" placeholder="NIDN" autocomplete="off" />
                                    <label for="nidn">NIDN</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-4 mt-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="nama" class="form-control" placeholder="Nama Dosen" autocomplete="off" />
                                    <label for="nama">Nama Dosen</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-4 mt-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="gelar" class="form-control" placeholder="Gelar" autocomplete="off" />
                                    <label for="gelar">Gelar</label>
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
                                    <input type="text" id="keahlian_utama" class="form-control" placeholder="Keahlian Utama" autocomplete="off" />
                                    <label for="keahlian_utama">Keahlian Utama</label>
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
                url: "{{ url('dosen/ajax-list') }}",
                type: "GET"
            },
            "columnDefs": [{
                    "targets": 0, // #
                    "width": "4%"
                },
                {
                    "targets": 1, // NIDN
                    "width": "11%"
                },
                {
                    "targets": 2, // Dosen
                    "width": "21%"
                },
                {
                    "targets": 3, // Gelar
                    "width": "12%"
                },
                {
                    "targets": 4, // Email
                    "width": "21%"
                },
                {
                    "targets": 5, // Keahlian
                    "width": "20%"
                },
                {
                    "targets": 6, // Action
                    "width": "11%",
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
        let nidn = document.getElementById('nidn').value;
        let nama = document.getElementById('nama').value;
        let gelar = document.getElementById('gelar').value;
        let email = document.getElementById('email').value;
        let keahlian = document.getElementById('keahlian_utama').value;

        if (nama === '') {
            iziToast.warning({
                title: 'Info',
                message: "Nama dosen tidak boleh kosong",
                position: 'topRight'
            });
        } else {
            $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
            $('#btnSave').attr('disabled', true);

            var url = "";
            if (save_method === 'add') {
                url = "{{ url('dosen/ajax-add') }}";
            } else {
                url = "{{ url('dosen/ajax-edit') }}";
            }

            let form_data = new FormData();
            form_data.append('kode', kode);
            form_data.append('nidn', nidn);
            form_data.append('nama', nama);
            form_data.append('gelar', gelar);
            form_data.append('email', email);
            form_data.append('keahlian', keahlian);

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
            message: 'Apakah yakin menghapus dosen ' + nama + ' ?',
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
                            url: "{{ url('dosen/hapus') }}",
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
        $('#modal-title').text('Ganti Dosen');

        $.ajax({
            url: "{{ url('dosen/show') }}",
            type: "GET",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(response) {
                document.getElementById('kode').value = response.id_dosen;
                document.getElementById('nama').value = response.nama_dosen;
                document.getElementById('nidn').value = response.nidn;
                document.getElementById('gelar').value = response.gelar;
                document.getElementById('email').value = response.email;
                document.getElementById('keahlian_utama').value = response.keahlian_utama;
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