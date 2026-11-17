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
                    <li class="breadcrumb-item active">Sumber Data</li>
                </ol>
            </nav>
            <div class="card-datatable text-nowrap">
                <div class="dt-container dt-bootstrap5 dt-empty-footer">
                    <div class="row card-header mx-0 px-2">
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
                            <h5 class="card-title mb-0">Dimensi Sumber Data</h5>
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
                                        <th style="width: 14%;">Kode Sumber</th>
                                        <th style="width: 28%;">Nama Unit Sumber</th>
                                        <th style="width: 20%;">Jenis Media</th>
                                        <th style="width: 20%;">Keterangan</th>
                                        <th style="text-align: center; width: 13%;">Action</th>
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
                            <div class="col-md-5">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="kode_sumber" class="form-control" placeholder="Contoh: SRC-LPPM" autocomplete="off" />
                                    <label for="kode_sumber">Kode Sumber</label>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-floating form-floating-outline">
                                    <select id="jenis_media" class="form-select">
                                        <option value="Spreadsheet / Excel">Spreadsheet / Excel</option>
                                        <option value="Repository Institusi">Repository Institusi</option>
                                        <option value="Google Form / Spreadsheet">Google Form / Spreadsheet</option>
                                        <option value="Sistem Informasi Kampus">Sistem Informasi Kampus</option>
                                        <option value="Email / Dokumen">Email / Dokumen</option>
                                    </select>
                                    <label for="jenis_media">Jenis Media Data</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="nama_unit" class="form-control" placeholder="Contoh: Fakultas Teknologi dan Informatika" autocomplete="off" />
                                    <label for="nama_unit">Nama Unit / Bagian Sumber</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea id="keterangan" class="form-control" style="height: 85px;" placeholder="Deskripsi singkat data yang dihasilkan unit ini"></textarea>
                                    <label for="keterangan">Keterangan</label>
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
                url: "{{ url('sumber-data/ajax-list') }}",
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
                    "width": "28%"
                },
                {
                    "targets": 3,
                    "width": "20%"
                },
                {
                    "targets": 4,
                    "width": "20%"
                },
                {
                    "targets": 5,
                    "width": "13%",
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
        $('#modal-title').text('Tambah Sumber Data');
    }

    function save() {
        let kode = document.getElementById('kode').value;
        let kode_sumber = document.getElementById('kode_sumber').value.trim();
        let nama_unit = document.getElementById('nama_unit').value.trim();
        let jenis_media = document.getElementById('jenis_media').value;
        let keterangan = document.getElementById('keterangan').value.trim();

        if (kode_sumber === '') {
            iziToast.warning({
                title: 'Info',
                message: "Kode sumber tidak boleh kosong",
                position: 'topRight'
            });
        } else if (nama_unit === '') {
            iziToast.warning({
                title: 'Info',
                message: "Nama unit sumber tidak boleh kosong",
                position: 'topRight'
            });
        } else {
            $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
            $('#btnSave').attr('disabled', true);

            let url = (save_method === 'add') ?
                "{{ url('sumber-data/ajax-add') }}" :
                "{{ url('sumber-data/ajax-edit') }}";

            let form_data = new FormData();
            form_data.append('kode', kode);
            form_data.append('kode_sumber', kode_sumber);
            form_data.append('nama_unit', nama_unit);
            form_data.append('jenis_media', jenis_media);
            form_data.append('keterangan', keterangan);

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
            message: 'Apakah yakin menghapus sumber data ' + nama + ' ?',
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
                            url: "{{ url('sumber-data/hapus') }}",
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
        $('#modal-title').text('Edit Sumber Data');

        $.ajax({
            url: "{{ url('sumber-data/show') }}",
            type: "GET",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(response) {
                document.getElementById('kode').value = response.id_dim_sumber_data;
                document.getElementById('kode_sumber').value = response.kode_sumber;
                document.getElementById('nama_unit').value = response.nama_unit;
                document.getElementById('jenis_media').value = response.jenis_media;
                document.getElementById('keterangan').value = response.keterangan ?? '';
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