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
                    <li class="breadcrumb-item active">Dimensi Waktu</li>
                </ol>
            </nav>
            <div class="card-datatable text-nowrap">
                <div class="dt-container dt-bootstrap5 dt-empty-footer">
                    <div class="row card-header mx-0 px-2">
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
                            <div>
                                <h5 class="card-title mb-1">Dimensi Waktu (Auto-Generated)</h5>
                                <small class="text-muted">Data tanggal di-generate otomatis saat proses integrasi data (ETL) berjalan.</small>
                            </div>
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
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="justify-content-between dt-layout-table">
                        <div class="d-md-flex justify-content-between align-items-center dt-layout-full table-responsive">
                            <table id="tb" class="datatables-basic table table-bordered table-responsive dataTable dtr-column">
                                <thead>
                                    <tr>
                                        <th style="width: 6%;">#</th>
                                        <th style="width: 16%;">Tanggal</th>
                                        <th style="width: 28%;">Keterangan Lengkap</th>
                                        <th style="width: 12%; text-align: center;">Kuartal</th>
                                        <th style="width: 18%; text-align: center;">Semester</th>
                                        <th style="width: 20%; text-align: center;">Tahun Akademik</th>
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
</div>
<script type="text/javascript">
    let table;

    $(document).ready(function() {
        table = $('#tb').DataTable({
            destroy: true,
            autoWidth: false,
            ajax: {
                url: "{{ url('dimensi-waktu/ajax-list') }}",
                type: "GET"
            },
            "columnDefs": [{
                    "targets": 0,
                    "width": "6%"
                },
                {
                    "targets": 1,
                    "width": "16%"
                },
                {
                    "targets": 2,
                    "width": "28%"
                },
                {
                    "targets": 3,
                    "width": "12%",
                    "className": "text-center"
                },
                {
                    "targets": 4,
                    "width": "18%",
                    "className": "text-center"
                },
                {
                    "targets": 5,
                    "width": "20%",
                    "className": "text-center"
                }
            ]
        });
    });

    function reload() {
        table.ajax.reload(null, false);
    }
</script>
@endsection