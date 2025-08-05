@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Supervisor Officer</h4>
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
                    <a href="#">Supervisor Officer</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Supervising Officer</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="small text-danger">Field names with * are Mandatory</p>

                        <form method="POST" id="add_supervisor_form">
                            @csrf
                            <div class="row">
                                <div class="col-lg" id="div_sup_name">
                                    <label for="emp_name">Supervising Officer Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="sup_name" class="form-control form-control-sm"
                                        id="" required>
                                    <small id="sup_name_message" class="form-text text-danger"></small>
                                </div>
                                <div class="col-lg" id="div_cust_cnic">
                                    <label for="phone">CNIC # &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                        data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                        class="form-control form-control-sm" id="cust_cnic" required>
                                    <small id="cust_cnic_message" class="form-text text-danger"></small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg">
                                    <label for="email">Contact&nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$"
                                        data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                        required>
                                </div>
                                <div class="col-lg">
                                    <label for="email">E-mail</label>
                                    <input type="email" name="email" class="form-control form-control-sm"
                                        id="cust_email">
                                    <small id="cust_email_message" class="form-text text-danger"></small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg" id="div_cust_contact">
                                    <label for="contact">Contact Person 1</label>
                                    <input type="text" name="contact_person_one" class="form-control form-control-sm">
                                    <small id="cust_contact_message" class="form-text text-danger"></small>
                                </div>
                                <div class="col-lg" id="div_cust_contact">
                                    <label for="contact">Contact 1</label>
                                    <input type="tel" name="sec_contact" max="11" pattern="^\d{4}-\d{7}$"
                                        data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                                    <small id="cust_contact_message" class="form-text text-danger"></small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg" id="div_cust_contact">
                                    <label for="contact">Contact Person 2</label>
                                    <input type="text" name="contact_person_two" class="form-control form-control-sm">
                                    <small id="cust_contact_message" class="form-text text-danger"></small>
                                </div>
                                <div class="col-lg" id="">
                                    <label for="contact">Contact 2&nbsp;</label>
                                    <input type="tel" name="third_contact" max="11" pattern="^\d{4}-\d{7}$"
                                        data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg">
                                    <label for="phone"> Address &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text" name="address" class="form-control form-control-sm" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg">
                                    <label for="avatar">Supervising Officer Picture</label>
                                    <input type="file" name="sup_image" class="form-control form-control-sm"
                                        id="fileupload">
                                </div>
                                <div class="col-lg">
                                    <div id="dvPreview" class="avatar avatar-xxl">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary" id="add_supervisor_btn">
                                    Add Supervising Officer</button>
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
//add supervisor
$('#add_supervisor_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_supervisor_btn').text('Adding...');
    $("#add_supervisor_btn").prop('disabled', false);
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
        method: 'POST',
        url: "{{route('addsupervisors')}}",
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
                swal(
                    'Added!',
                    'Supervising officer record has been added successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#add_supervisor_btn').text('Add supervisor ');
                $("#add_supervisor_btn").prop('disabled', false);
                $('#add_supervisor_form')[0].reset();

                /*  $('#addsupervisorModal').modal('hide'); */
            } else if (res.status === 404) {
                swal(
                    'Warning!',
                    'This Email already exist!',
                    'warning'
                )
                $("#add_supervisor_btn").prop('disabled', false);
            }
            else if (res.status === 405) {
                swal(
                    'Warning!',
                    'This Contact Number already exist!',
                    'warning'
                )
                $("#add_supervisor_btn").prop('disabled', false);
            }
            else if (res.status === 409) {
                swal(
                    'Warning!',
                    'This CNIC already exist!',
                    'warning'
                )
                $("#add_supervisor_btn").prop('disabled', false);
            }
        }
    })
})


function reset() {
    $("#add_supervisor_form")[0].reset();
}
</script>
@endsection