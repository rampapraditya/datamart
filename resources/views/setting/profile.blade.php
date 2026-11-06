@extends('index')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="nav-align-top">
                <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-2 gap-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('setting-account') }}"><i class="icon-base ri ri-building-4-line icon-sm me-1_5"></i>Account</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="javascript:void(0);"><i class="icon-base ri ri-user-3-line icon-sm me-1_5"></i>Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('setting-pass') }}"><i class="icon-base ri ri-lock-password-line icon-sm me-1_5"></i>Change Password</a>
                    </li>
                </ul>
            </div>
            <div class="card mb-6">
                <div class="card-body">
                    <div class="d-flex align-items-start align-items-sm-center gap-6">
                        <img src="{{ $foto }}" data-initial-src="{{ $foto }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-sm btn-primary me-3 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">Upload new photo</span>
                                <i class="icon-base ri ri-upload-2-line d-block d-sm-none"></i>
                                <input type="file" id="upload" name="foto" onchange="directUpload(this)" class="account-file-input" hidden accept="image/png, image/jpeg" />
                            </label>
                            <button onclick="resetUpload();" type="button" class="btn btn-sm btn-outline-danger account-image-reset mb-4">
                                <i class="icon-base ri ri-refresh-line d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Reset</span>
                            </button>
                            <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="row mt-1 g-5">
                        <div class="col-md-6 form-control-validation">
                            <div class="form-floating form-floating-outline">
                                <input class="form-control" type="text" id="nama" name="nama" placeholder="Nama" autofocus autocomplete="off" value="{{ $namauser }}" />
                                <label for="nama">Nama</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input class="form-control" type="text" id="email" name="email" placeholder="admin@gmail.com" autocomplete="off" value="{{ $emailusers }}" />
                                <label for="email">E-mail</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6">
                        <button id="btnSave" type="button" class="btn btn-primary me-3" onclick="save();"><i class="icon-base ri ri-save-line icon-18px me-1"></i> Save</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="resetForm();">Reset</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function resetUpload() {
        let initialSrc = $('#uploadedAvatar').data('initial-src');
        $('#uploadedAvatar').attr('src', initialSrc);
        document.getElementById('upload').value = '';
    }

    function directUpload(input) {
        if (input.files && input.files[0]) {
            let file = input.files[0];

            // 1. Validasi Ukuran File di Client Side (Maksimal 10 MB)
            if (file.size > 10485760) {
                iziToast.warning({
                    title: 'Info',
                    message: "Ukuran file maksimal 10MB",
                    position: 'topRight'
                });
                input.value = ''; // Reset input file jika kebesaran
                return;
            }

            // Tampilkan preview sementara
            let objectURL = URL.createObjectURL(file);
            $('#uploadedAvatar').attr('src', objectURL);

            let form_data = new FormData();
            form_data.append('file', file);

            $.ajax({
                url: "{{ url('setting-profile/upload') }}",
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
                    // Update CSRF Token dari Header Response Laravel
                    let csrfToken = xhr.getResponseHeader('X-CSRF-TOKEN');
                    if (csrfToken) {
                        $('meta[name="csrf-token"]').attr('content', csrfToken);
                    }

                    if (response.status == "Foto berhasil diperbarui") {
                        iziToast.success({
                            title: 'Sukses',
                            message: response.status,
                            position: 'topRight'
                        });

                        // Update data-initial-src dengan URL gambar yang baru jika diperlukan
                        $('#uploadedAvatar').data('initial-src', objectURL);
                    } else {
                        iziToast.error({
                            title: 'Gagal',
                            message: response.status,
                            position: 'topRight'
                        });

                        // JIKA GAGAL: Kembalikan preview ke gambar semula
                        resetUpload();
                    }
                },
                error: function(xhr, status, errorThrown) {
                    let csrfToken = xhr.getResponseHeader('X-CSRF-TOKEN');
                    if (csrfToken) {
                        $('meta[name="csrf-token"]').attr('content', csrfToken);
                    }

                    // Ambil pesan error validasi atau sistem dari Laravel jika ada
                    let errorMessage = "Gagal mengunggah gambar ke server.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    iziToast.error({
                        title: 'Error',
                        message: errorMessage,
                        position: 'topRight'
                    });

                    // JIKA ERROR SISTEM: Kembalikan preview ke gambar semula
                    resetUpload();
                }
            });
        }
    }

    function resetForm() {
        document.getElementById('nama').value = "";
        document.getElementById('email').value = "";
        resetUpload();
    }

    function save() {
        let nama = document.getElementById('nama').value;
        let email = document.getElementById('email').value;

        if (nama === '') {
            iziToast.warning({
                title: 'Info',
                message: "Nama tidak boleh kosong",
                position: 'topRight'
            });
        } else if (email === '') {
            iziToast.warning({
                title: 'Info',
                message: "Email tidak boleh kosong",
                position: 'topRight'
            });
        } else {
            $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
            $('#btnSave').attr('disabled', true);

            let form_data = new FormData();
            form_data.append('nama', nama);
            form_data.append('email', email);

            $.ajax({
                url: "{{ url('setting-profile/proses') }}",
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
</script>
@endsection