@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Edit Profile </h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="{{route('dashboard')}}">
                        <i class="flaticon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Edit Profile </a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #6E11B0">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Edit Profile</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_user_form">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="user_id" id="user_id" value="{{ $user->id }}">

                            <div class="col-md-6">
                                <label for="name">User Name&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                                <input type="text" id="name" class="form-control" required name="name"
                                    value="{{ old('name', $user->name) }}">
                            </div>

                            <div class="col-md-6">
                                <label for="contact">Contact#&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                                <input type="tel" id="contact" name="contact" class="form-control" required
                                    value="{{ old('contact', $user->contact) }}"
                                    data-inputmask="'mask': '0399-9999999'">
                            </div>

                            <div class="col-md-6">
                                <label for="cnic">CNIC#&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                                <input type="text" name="cnic" id="cnic" class="form-control" required
                                    value="{{ old('cnic', $user->cnic) }}" data-inputmask="'mask': '99999-9999999-9'">
                            </div>

                            <div class="col-md-6">
                                <label for="email">Email&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                                <input type="email" name="email" id="email" class="form-control" required readonly
                                    value="{{ old('email', $user->email) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="role">Role&nbsp;<strong class="text-danger">*</strong></label>
                                <input type="text" name="role" class="form-control" id="role"
                                    value="{{ $user->role }}" required readonly>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary btn-sm" id="edit_user_btn">Update
                                    Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
//update User data
$('#edit_user_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_user_btn').text('Updating...');
    $("#edit_user_btn").prop('disabled', true);

    $.ajax({
        xhr: function() {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    var percentComplete = ((evt.loaded / evt.total) * 100);
                    $(".progress-bar").width(percentComplete + '%');
                }
            }, false);
            return xhr;
        },
        method: 'post',
        url: "{{ route('updateusers') }}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $(".progress-bar").width('0%');
        },
        success: function(res) {
            $(".progress-bar").width('0%');
            if (res.status === 200) {
                $('#successsound').trigger('play');
                swal(
                    'Updated!',
                    'User has been updated successfully.',
                    'success'
                ).then(() => {
                    window.location.href = "{{ route('dashboard') }}";
                });
            } else {
                $('#edit_user_btn').text('Update User');
                $("#edit_user_btn").prop('disabled', false);
                swal('Error!', 'Something went wrong.', 'error');
            }
        },
        error: function(xhr, status, error) {
            $('#edit_user_btn').text('Update User');
            $("#edit_user_btn").prop('disabled', false);
            $(".progress-bar").width('0%');
            swal('Error!', 'An unexpected error occurred.', 'error');
        }
    });
});

</script>
@endsection