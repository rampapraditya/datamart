@extends('index')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="nav-align-top">
                <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-2 gap-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="javascript:void(0);"><i class="icon-base ri ri-building-4-line icon-sm me-1_5"></i>Account</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('setting-profile') }}"><i class="icon-base ri ri-user-3-line icon-sm me-1_5"></i>Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('setting-password') }}"><i class="icon-base ri ri-lock-password-line icon-sm me-1_5"></i>Change Password</a>
                    </li>
                </ul>
            </div>
            <div class="card mb-6">
                <div class="card-body">
                    <div class="d-flex align-items-start align-items-sm-center gap-6">
                        <img src="{{ $logo }}" data-initial-src="{{ $logo }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-sm btn-primary me-3 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">Upload new logo</span>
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
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input class="form-control" type="text" id="namaapp" name="namaapp" placeholder="App Nama" autofocus autocomplete="off" value="{{ $appname }}" />
                                <label for="namaapp">App Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input class="form-control" type="text" id="email" name="email" placeholder="john.doe@example.com" autocomplete="off" value="{{ $email }}" />
                                <label for="email">E-mail</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input type="text" class="form-control" id="organization" name="organization" placeholder="Univ Dinamika" autocomplete="off" value="{{ $organisasi }}" />
                                <label for="organization">Organization</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-merge">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="tlp" name="tlp" class="form-control" placeholder="+62857 3180 3889" autocomplete="off" value="{{ $tlp }}" />
                                    <label for="tlp">Phone Number</label>
                                </div>
                                <span class="input-group-text">ID (+62)</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input type="text" class="form-control" id="address" name="address" placeholder="Address" autocomplete="off" value="{{ $alamat }}" />
                                <label for="address">Address</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input type="text" class="form-control" id="postalCode" name="postalCode" placeholder="231465" maxlength="6" value="{{ $kdpos }}" />
                                <label for="postalCode">Postal Code</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6">
                        <button id="btnSave" type="button" class="btn btn-primary me-3" onclick="save()"><i class="icon-base ri ri-save-line icon-18px me-1"></i> Save</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">Reset</button>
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
                url: "{{ url('setting-account/upload') }}",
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

                    if (response.status == "Logo berhasil diperbarui") {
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
        document.getElementById('namaapp').value = '';
        document.getElementById('email').value = '';
        document.getElementById('organization').value = '';
        document.getElementById('tlp').value = '';
        document.getElementById('address').value = '';
        document.getElementById('postalCode').value = '';

        // Reset the uploaded avatar to the default image
        resetUpload();
    }

    function save() {
        let namaapp = document.getElementById('namaapp').value;
        let email = document.getElementById('email').value;
        let organization = document.getElementById('organization').value;
        let tlp = document.getElementById('tlp').value;
        let address = document.getElementById('address').value;
        let postalCode = document.getElementById('postalCode').value;

        if (namaapp === '') {
            iziToast.warning({
                title: 'Info',
                message: "Nama aplikasi tidak boleh kosong",
                position: 'topRight'
            });
        } else if (email === '') {
            iziToast.warning({
                title: 'Info',
                message: "Email tidak boleh kosong",
                position: 'topRight'
            });
        } else if (organization === '') {
            iziToast.warning({
                title: 'Info',
                message: "Organisasi tidak boleh kosong",
                position: 'topRight'
            });
        } else if (tlp === '') {
            iziToast.warning({
                title: 'Info',
                message: "Nomor telepon tidak boleh kosong",
                position: 'topRight'
            });
        } else if (address === '') {
            iziToast.warning({
                title: 'Info',
                message: "Alamat tidak boleh kosong",
                position: 'topRight'
            });
        } else if (postalCode === '') {
            iziToast.warning({
                title: 'Info',
                message: "Kode pos tidak boleh kosong",
                position: 'topRight'
            });
        } else {
            $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
            $('#btnSave').attr('disabled', true);

            let form_data = new FormData();
            form_data.append('namaapp', namaapp);
            form_data.append('email', email);
            form_data.append('organization', organization);
            form_data.append('tlp', tlp);
            form_data.append('address', address);
            form_data.append('postalCode', postalCode);

            $.ajax({
                url: "{{ url('setting-account/proses') }}",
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
                error: function(xhr, status, errorThrown) {
                    let csrfToken = xhr.getResponseHeader('X-CSRF-TOKEN');
                    if (csrfToken) {
                        $('meta[name="csrf-token"]').attr('content', csrfToken);
                    }

                    let errorMessage = "Terjadi kesalahan sistem.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    iziToast.error({
                        title: 'Error',
                        message: errorMessage,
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