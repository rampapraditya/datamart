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
                    <li class="breadcrumb-item">
                        <span>Integrasi Data (ETL)</span>
                        <i class="breadcrumb-icon icon-base ri ri-arrow-right-s-line align-middle"></i>
                    </li>
                    <li class="breadcrumb-item active">Import Data Sumber</li>
                </ol>
            </nav>

            <div class="card-datatable text-nowrap">
                <div class="dt-container dt-bootstrap5 dt-empty-footer">
                    <div class="row card-header mx-0 px-2">
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto gap-3">
                            <h5 class="card-title mb-0">Data Sumber Penelitian</h5>
                            <div style="min-width: 260px;">
                                <select id="filter_sumber" class="form-select form-select-sm" onchange="reload()">
                                    <option value="semua" selected>-- Semua Sumber Data --</option>
                                    <option value="kmhs">1. Kemahasiswaan (Kmhs)</option>
                                    <option value="prodi">2. Program Studi (Prodi)</option>
                                    <option value="ppta_proposal">3. PPTA - Proposal TA</option>
                                    <option value="ppta_laporan">4. PPTA - Laporan Akhir TA</option>
                                    <option value="ppkp">5. PPKP - Kerja Praktik</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto">
                            <div class="dt-buttons d-flex flex-wrap gap-2">
                                <button class="btn btn-label-secondary waves-effect border-none" type="button" onclick="reload()">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="icon-base ri ri-refresh-line icon-18px"></i>
                                        <span class="d-none d-sm-inline-block">Refresh</span>
                                    </span>
                                </button>
                                <button class="btn create-new btn-primary" type="button" onclick="add()">
                                    <span class="d-flex align-items-center">
                                        <i class="icon-base ri ri-add-line icon-18px me-sm-1"></i>
                                        <span class="d-none d-sm-inline-block">Add</span>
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
                                        <th style="width: 25%;">Identitas (NIM / Nama)</th>
                                        <th style="width: 34%;">Judul Penelitian / Kegiatan</th>
                                        <th style="width: 16%;">Detail / Prodi</th>
                                        <th style="width: 10%; text-align: center;">Status ETL</th>
                                        <th style="text-align: center; width: 10%;">Action</th>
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

    <!-- MODAL INPUT & EDIT -->
    <div class="modal fade" id="modal" tabindex="-1">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="modal-title">Tambah Data Sumber</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form">
                        <input type="hidden" id="kode" name="kode" />
                        <div class="row g-3 mt-1">
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <select id="sumber" name="sumber" class="form-select" onchange="renderFields(this.value)">
                                        <option value="kmhs">1. Kemahasiswaan (Kmhs)</option>
                                        <option value="prodi">2. Program Studi (Prodi)</option>
                                        <option value="ppta_proposal">3. PPTA - Proposal TA</option>
                                        <option value="ppta_laporan">4. PPTA - Laporan Akhir TA</option>
                                        <option value="ppkp">5. PPKP - Kerja Praktik</option>
                                    </select>
                                    <label for="sumber">Sumber Data</label>
                                </div>
                            </div>
                        </div>
                        <div id="dynamic-fields" class="row g-3 mt-1"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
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
                url: "{{ url('etl-upload/ajax-list') }}",
                type: "GET",
                data: function(d) {
                    d.sumber = document.getElementById('filter_sumber').value;
                }
            },
            "columnDefs": [{
                    "targets": 0,
                    "width": "5%"
                },
                {
                    "targets": 1,
                    "width": "25%"
                },
                {
                    "targets": 2,
                    "width": "34%"
                },
                {
                    "targets": 3,
                    "width": "16%"
                },
                {
                    "targets": 4,
                    "width": "10%",
                    "className": "text-center"
                },
                {
                    "targets": 5,
                    "width": "10%",
                    "className": "text-center"
                }
            ]
        });
    });

    function reload() {
        table.ajax.reload(null, false);
    }

    function add() {
        if (document.activeElement) document.activeElement.blur();
        save_method = 'add';
        $('#form')[0].reset();
        document.getElementById('kode').value = '';
        let activeSumber = document.getElementById('filter_sumber').value;
        let selectSumber = document.getElementById('sumber');
        selectSumber.value = activeSumber;
        selectSumber.disabled = false;
        renderFields(activeSumber);
        $('#modal').modal('show');
        $('#modal-title').text('Tambah Data Sumber');
    }

    function inputCol(col, id, label, type = 'text', val = '') {
        return `<div class="col-md-${col}">
            <div class="form-floating form-floating-outline">
                <input type="${type}" id="${id}" name="${id}" value="${val}" class="form-control" placeholder="${label}" />
                <label for="${id}">${label}</label>
            </div>
        </div>`;
    }

    function selectCol(col, id, label, options) {
        let opts = options.map(o => `<option value="${o}">${o}</option>`).join('');
        return `<div class="col-md-${col}">
            <div class="form-floating form-floating-outline">
                <select id="${id}" name="${id}" class="form-select">${opts}</select>
                <label for="${id}">${label}</label>
            </div>
        </div>`;
    }

    function renderFields(sumber) {
        let html = '';

        if (sumber === 'kmhs') {
            html = inputCol(6, 'peserta', 'Nama & NIM Peserta') +
                inputCol(6, 'prodi', 'Program Studi') +
                inputCol(12, 'nama_kegiatan', 'Nama Kegiatan / Penghargaan') +
                inputCol(4, 'tgl_kegiatan', 'Tgl Kegiatan / Surat', 'date') +
                inputCol(4, 'penyelenggara', 'Penyelenggara') +
                inputCol(4, 'prestasi', 'Prestasi (Juara)') +
                selectCol(6, 'jenis_prestasi', 'Jenis Prestasi', ['Akademik', 'Non-Akademik']) +
                selectCol(6, 'skala', 'Skala', ['Nasional', 'Provinsi', 'Internasional']);
        } else if (sumber === 'prodi') {
            html = inputCol(4, 'tahun_publikasi', 'Tahun (Publikasi)') +
                inputCol(8, 'nama_mahasiswa', 'Nama Mahasiswa') +
                inputCol(8, 'nama_dosen', 'Nama Dosen') +
                inputCol(4, 'status_keanggotaan', 'Status Keanggotaan') +
                inputCol(12, 'judul_publikasi', 'Judul Publikasi') +
                inputCol(4, 'jenis_publikasi', 'Jenis Publikasi') +
                inputCol(8, 'detail_jurnal', 'Nama Jurnal, Vol, No, Page, Link') +
                inputCol(6, 'sumber_dana', 'Sumber Dana') +
                inputCol(6, 'jumlah_dana', 'Jumlah Dana Penelitian');
        } else if (sumber === 'ppta_proposal') {
            html = inputCol(4, 'nim', 'NIM') +
                inputCol(8, 'nama', 'Nama') +
                inputCol(12, 'judul', 'Judul') +
                inputCol(12, 'file_proposal', 'File');
        } else if (sumber === 'ppta_laporan') {
            html = inputCol(4, 'nim', 'NIM') +
                inputCol(8, 'nama', 'Nama') +
                inputCol(12, 'judul', 'Judul') +
                inputCol(12, 'judul_inggris', 'Judul Inggris') +
                inputCol(6, 'file_laporan_ta', 'File Laporan TA') +
                inputCol(6, 'file_jurnal', 'File Jurnal') +
                inputCol(4, 'bukti_bimbingan', 'Bukti Bimbingan TA', 'text', 'Ada') +
                inputCol(4, 'bukti_seminar', 'Bukti Ikut Seminar', 'text', 'Ada') +
                inputCol(4, 'poster_ta', 'Poster TA', 'text', 'Ada') +
                inputCol(4, 'bukti_originalitas', 'Bukti Originalitas', 'text', 'Ada') +
                inputCol(4, 'bukti_upload_jurnal', 'Bukti Upload Jurnal', 'text', 'Ada') +
                inputCol(4, 'pernyataan_keaslian', 'Pernyataan Keaslian', 'text', 'Ada');
        } else if (sumber === 'ppkp') {
            html = inputCol(4, 'nim', 'NIM') +
                inputCol(8, 'nama', 'Nama') +
                inputCol(12, 'judul', 'Judul') +
                inputCol(6, 'tempat_kp', 'Tempat KP') +
                inputCol(6, 'pembimbing', 'Pembimbing') +
                inputCol(12, 'file_laporan_kp', 'Upload File Laporan KP');
        }

        document.getElementById('dynamic-fields').innerHTML = html;
    }

    function save() {
        $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
        $('#btnSave').attr('disabled', true);

        let url = (save_method === 'add') ? "{{ url('etl-upload/simpan') }}" : "{{ url('etl-upload/update') }}";
        let selectSumber = document.getElementById('sumber');
        let sumberVal = selectSumber.value;

        let form_data = new FormData(document.getElementById('form'));
        form_data.append('sumber', sumberVal);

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

                if (response.status === "Data tersimpan" || response.status === "Data terupdate") {
                    iziToast.success({
                        title: 'Info',
                        message: response.status,
                        position: 'topRight'
                    });
                    document.getElementById('filter_sumber').value = sumberVal;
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

    function ganti(id, sumber) {
        if (document.activeElement) document.activeElement.blur();
        save_method = 'update';
        $('#form')[0].reset();

        let selectSumber = document.getElementById('sumber');
        selectSumber.value = sumber;
        selectSumber.disabled = true;
        renderFields(sumber);

        $('#modal').modal('show');
        $('#modal-title').text('Edit Data Sumber');

        $.ajax({
            url: "{{ url('etl-upload/edit') }}",
            type: "GET",
            data: {
                id: id,
                sumber: sumber
            },
            dataType: "JSON",
            success: function(data) {
                document.getElementById('kode').value = data.id;
                Object.keys(data).forEach(function(key) {
                    let el = document.getElementById(key);
                    if (el && data[key] !== null) {
                        el.value = data[key];
                    }
                });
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

    function hapus(id, sumber, label) {
        iziToast.show({
            color: 'dark',
            icon: 'fas fa-question',
            title: 'Konfirmasi',
            message: 'Apakah yakin menghapus data ' + label + ' ?',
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
                            url: "{{ url('etl-upload/hapus') }}",
                            type: "GET",
                            data: {
                                id: id,
                                sumber: sumber
                            },
                            dataType: "JSON",
                            success: function(data) {
                                if (data.status === "Data terhapus") {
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