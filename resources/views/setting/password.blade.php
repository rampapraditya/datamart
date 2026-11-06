@extends('index')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="nav-align-top">
                <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-2 gap-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('setting-account') ?>"><i class="icon-base ri ri-building-4-line icon-sm me-1_5"></i>Account</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('setting-profile') ?>"><i class="icon-base ri ri-user-3-line icon-sm me-1_5"></i>Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="javascript:void(0);"><i class="icon-base ri ri-lock-password-line icon-sm me-1_5"></i>Change Password</a>
                    </li>
                </ul>
            </div>
            <div class="card mb-6">
                <div class="card-body pt-0">
                    <div class="row mt-1 g-5">
                        <div class="col-md-4">
                            <div class="form-floating form-floating-outline">
                                <input class="form-control" type="password" id="oldpass" placeholder="Current Password" autofocus autocomplete="off" />
                                <label for="oldpass">Current Password</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating form-floating-outline">
                                <input class="form-control" type="password" id="newpass" placeholder="New Password" autocomplete="off" />
                                <label for="newpass">New Password</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating form-floating-outline">
                                <input class="form-control" type="password" id="confpass" placeholder="Confirm Password" autocomplete="off" />
                                <label for="confpass">Confirm Password</label>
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
    function resetForm() {
        document.getElementById('oldpass').value = "";
        document.getElementById('newpass').value = "";
        document.getElementById('confpass').value = "";
    }

    function save() {
        let oldpass = document.getElementById('oldpass').value;
        let newpass = document.getElementById('newpass').value;
        let confpass = document.getElementById('confpass').value;

        if (oldpass === '') {
            iziToast.warning({
                title: 'Info',
                message: "Current password tidak boleh kosong",
                position: 'topRight'
            });
        } else if (newpass === '') {
            iziToast.warning({
                title: 'Info',
                message: "New password tidak boleh kosong",
                position: 'topRight'
            });
        } else if (confpass === '') {
            iziToast.warning({
                title: 'Info',
                message: "Confirm password tidak boleh kosong",
                position: 'topRight'
            });
        } else {
            $('#btnSave').html('<i class="icon-base ri ri-save-line icon-18px me-1"></i> Loading...');
            $('#btnSave').attr('disabled', true);

            let form_data = new FormData();
            form_data.append('oldpass', oldpass);
            form_data.append('newpass', newpass);
            form_data.append('confpass', confpass);

            $.ajax({
                url: "<?php echo base_url('setting-pass/proses'); ?>",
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

                        resetForm();

                    } else {
                        iziToast.warning({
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