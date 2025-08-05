@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Employees</h4>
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
                    <a href="#">Employees</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Employee</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addemployee"
                                data-toggle="modal" data-target="#addemployeeModal">
                                <i class="fa fa-plus"></i>
                                New Employee
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_employees">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add Employee Modal -->
<div class="modal fade bd-example-modal-lg" id="addemployeeModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Employee</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="add_employee_form" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-lg">
                            <label for="" style="font-size:14px;">Designation <span class="text-danger">*</span></label>
                            <div class="d-flex">
                                <select class="form-control form-control-sm modalsearch-dropdown" id="editdesignation"
                                    name="designation_id" required style="height: 33px;font-size:14px;width: 100%;">
                                    <option value="">Please select</option>
                                </select>
                                &nbsp;&nbsp;<button class="btn btn-sm btn-success" data-toggle="modal"
                                    data-target="#adddesignationModal" type="button"> + </button>
                            </div>
                        </div>
                        <div class="col-lg"></div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="emp_name">Employee Name&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="emp_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-lg">
                            <label for="fathername">Father Name</label>
                            <input type="text" name="fathername" class="form-control form-control-sm">
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="contact">Contact&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-lg">
                            <label for="phone">CNIC&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="">
                            <label for="emp_name">Contact Person One </label>
                            <input type="text" name="contact_person_one" class="form-control form-control-sm">
                        </div>
                        <div class="col-lg">
                            <label for="contact">Contact&nbsp;</label>
                            <input type="tel" name="sec_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="">
                            <label for="emp_name">Contact Person Two </label>
                            <input type="text" name="contact_person_two" class="form-control form-control-sm">
                        </div>
                        <div class="col-lg">
                            <label for="contact">Contact&nbsp;</label>
                            <input type="tel" name="third_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="email">E-mail&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="email" name="email" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-lg">
                            <label for="phone">Address&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="address" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <!-- <div class="form-check">
                        <label>Employee Type&nbsp;<strong class="text-danger">*</strong></label><br>
                        <div class="row ml-1">
                            <div>
                                <label class="form-radio-label">
                                    <input class="form-radio-input" type="radio" name="emp_type" id="worker"
                                        value="Worker" checked>
                                    <span class="form-radio-sign">Worker</span>
                                </label>
                                <label class="form-radio-label ml-3">
                                    <input class="form-radio-input" type="radio" id="other" value="other"
                                        name="emp_type">
                                    <span class="form-radio-sign">Other</span>
                                </label>
                            </div>
                            <div class="col-lg">
                                <input class="form-control form-control-sm input-border-bottom" type="text"
                                    id="checkinput" name="employeetype" required />
                            </div>
                        </div>
                    </div> -->
                    <div class="form-group">
                        <label>Login Access</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="login_access" id="allow_login" value="1">
                            <label class="form-check-label mt-2" for="allow_login">Allow Login</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" checked name="login_access"
                                id="not_allow_login" value="0">
                            <label class="form-check-label mt-2" for="not_allow_login">Not Allow to Login</label>
                        </div>
                    </div>
                    <div class="row" id="password_fields" style="display: none;">
                        <div class="col-md-6">
                            <label for="password">Password&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="password" name="password" id="password" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password">Confirm Password&nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="password" id="confirm_password" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Select Image</label>
                            <input type="file" name="employeeimg" class="form-control form-control-sm" id="fileupload">
                        </div>
                        <div class="col-lg">
                            <div id="dvPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="add_employee_btn">Add Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!--Edit Employee Modal -->
<div class="modal fade bd-example-modal-lg" id="editemployeeModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Employee</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="edit_employee_form">
                    @csrf
                    <input type="hidden" name="emp_id" id="emp_id">
                    <input type="hidden" name="emp_image" id="emp_image">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="" style="font-size:14px;">Designation <span class="text-danger">*</span></label>
                            <div class="d-flex">
                                <select class="form-control form-control-sm modalsearch-dropdown" id="adddesignation"
                                    name="designation_id" required style="height: 33px;font-size:14px;width: 100%;">
                                    <option value="">Please select</option>
                                </select>
                                &nbsp;&nbsp;<button class="btn btn-sm btn-success" data-toggle="modal"
                                    data-target="#adddesignationModal" type="button"> + </button>
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="emp_name">Employee Name&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="emp_name" id="emp_name" class="form-control form-control-sm"
                                required>
                        </div>
                        <div class="col-lg">
                            <label for="fathername">Father Name</label>
                            <input type="text" name="fathername" id="fathername" class="form-control form-control-sm">
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="contact">Contact&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$" id="contact"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-lg">
                            <label for="phone">CNIC&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$" id="cnic"
                                data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="">
                            <label for="emp_name">Contact Person One </label>
                            <input type="text" name="contact_person_one" id="contact_person_one"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-lg">
                            <label for="contact">Contact&nbsp;</label>
                            <input type="tel" name="sec_contact" max="11" id="sec_contact" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="">
                            <label for="emp_name">Contact Person Two </label>
                            <input type="text" name="contact_person_two" id="contact_person_two"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-lg">
                            <label for="contact">Contact&nbsp;</label>
                            <input type="tel" name="third_contact" id="third_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="email">E-mail&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="email" name="email" required id="email" class="form-control form-control-sm">
                        </div>
                        <div class="col-lg">
                            <label for="phone">Address&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="address" id="address" class="form-control form-control-sm"
                                required>
                        </div>
                    </div>
                    <!--   <div class="form-check">
                        <label>Employee Type&nbsp;<strong class="text-danger">*</strong></label><br>
                        <div class="row">
                            <div>
                                <label class="form-radio-label">
                                    <input class="form-radio-input" type="radio" name="emp_type" id="workeredit"
                                        value="Worker" checked>
                                    <span class="form-radio-sign">Worker</span>
                                </label>
                                <label class="form-radio-label ml-3">
                                    <input class="form-radio-input" type="radio" id="otheredit" value="other"
                                        name="emp_type">
                                    <span class="form-radio-sign">Other</span>
                                </label>
                            </div>
                            <div class="col-lg">
                                <input class="form-control form-control-sm input-border-bottom" type="text"
                                    id="checkinputedit" name="employeetype" required />
                            </div>
                        </div>
                    </div> -->
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Select Image</label>
                            <input type="file" name="employeeimg" class="form-control form-control-sm"
                                id="fileeditupload">
                        </div>
                        <div class="col-lg">
                            <div id="dveditPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-success" id="edit_employee_btn">Update
                            Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showempmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="exampleModalLongTitle">Employee Details</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity:1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>Designation</th>
                            <td id="show_designation" colspan="3"></td>
                        </tr>
                        <tr>
                            <th>Employee Name</th>
                            <td id="show_emp_name"></td>
                            <th>Father Name</th>
                            <td id="show_fathername"></td>
                        </tr>
                        <tr>
                            <th>Contact</th>
                            <td id="show_contact"></td>
                            <th>Email</th>
                            <td id="show_email"></td>
                        </tr>
                        <tr>
                            <th>Contact Person 1</th>
                            <td id="show_contact_person_1"></td>
                            <th>Contact</th>
                            <td id="show_sec_contact"></td>
                        </tr>
                        <tr>
                            <th>Contact Person 2</th>
                            <td id="show_contact_person_2"></td>
                            <th>Contact</th>
                            <td id="show_third_contact"></td>
                        </tr>
                        <tr>
                            <th>Employee Type</th>
                            <td id="show_emp_type"></td>
                            <th>Address</th>
                            <td id="show_address"></td>
                        </tr>
                        <tr>
                            <th>CNIC</th>
                            <td id="show_cnic"></td>
                            <th>Picture</th>
                            <td id="show_emp_image"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!--Add Designation Modal -->
<div class="modal fade bd-example-modal-lg" id="adddesignationModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%">
                </div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Designation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="add_form">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <label for="Store">Designation&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" name="des_name" class="form-control form-control-sm"
                                required>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <br>
                                <button type="submit" class="btn btn-sm btn-primary" id="add_btn">Add
                                    Designation</button>
                            </center>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
//add disable enable
$(document).ready(function() {
    $("#checkinput").prop('disabled', true);
    $("input[type='radio']").change(function() {
        if ($(this).val() == "other") {
            $("#checkinput").prop('disabled', false);
        } else {
            $("#checkinput").prop('disabled', true);
        }
    });
});
//edit disable enable
$(document).ready(function() {
    $("#checkinputedit").prop('disabled', true);
    $("input[type='radio']").change(function() {
        if ($(this).val() == "other") {
            $("#checkinputedit").prop('disabled', false);
        } else {
            $("#checkinputedit").prop('disabled', true);
            $("#checkinputedit").val('');
        }
    });
});

//modal open sound
$(document).on('click', '#addemployee', function(e) {
    $('#modelopen').trigger('play')
});
// fetchemployees
fetchallemployees();

function fetchallemployees() {
    $.ajax({
        url: '{{route("fetchemployeedata")}}',
        method: 'get',
        success: function(res) {
            $('#show_all_employees').html(res);
            $('#fetch-employee').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}

//editemployees
$(document).on('click', '.editemployeeicon', function(e) {
    $('#modelopen').trigger('play')
    e.preventDefault();
    let empid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: '{{route("editemployee")}}',
        data: {
            id: empid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#emp_name").val(res.emp_name);
            $("#address").val(res.emp_address);
            $("#contact").val(res.emp_contact);
            $("#fathername").val(res.emp_fathername);
            $("#contact_person_two").val(res.emp_contact_person_two);
            $("#contact_person_one").val(res.emp_contact_person_one);
            $("#sec_contact").val(res.emp_sec_contact);
            $("#third_contact").val(res.emp_third_contact);
            $("#cnic").val(res.emp_cnic);
            $("#email").val(res.emp_email);
            $("#editdesignation").data('selected', res.emp_des_id); // store selected ID temporarily
            fetchcombodesignation(); // re-fetch and apply the selected

            $("#dveditPreview").html('<img src="/user.webp" class="avatar-img rounded"/>');
            if (res.emp_image) {
                $("#dveditPreview").html(`<img src="storage/images/employee_images/${res.emp_image}" 
            class="avatar-img rounded"/>`);
            }
            $('#emp_id').val(res.id);
            if (res.emp_type === "Worker") {
                $('#checkinputedit').val("");
                $("#checkinputedit").prop('disabled', true);
                $("#workeredit").prop("checked", true)
            } else {
                $('#checkinputedit').val(res.emp_type);
                $("#checkinputedit").prop('disabled', false);
                $("#otheredit").prop("checked", true)
            }
            $('#emp_image').val(res.emp_image);


        }
    });
})
//delete employee
$(document).on('click', '.deleteemployeeicon', function(e) {
    e.preventDefault();
    $('#warningsound').trigger('play');
    let catid = $(this).attr('id');
    swal({
        icon: "info",
        title: 'Are you sure?',
        text: "You won't be able to revert this record!",
        type: 'warning',
        buttons: {
            cancel: {
                visible: true,
                className: 'btn btn-danger'
            },
            confirm: {
                text: 'Yes, delete it!',
                className: 'btn btn-success'
            }
        }
    }).then((Delete) => {
        if (Delete) {
            $.ajax({
                method: 'post',
                url: '{{route("employeedelete")}}',
                data: {
                    id: catid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Employee Record has been deleted successfully.',
                            'success'
                        )
                        fetchallemployees();
                    } else if (res.status === 301) {
                        swal(
                            'Warning!',
                            'This Employee cannot be deleted It has balance greater than 0!',
                            'warning'
                        )
                    }
                }
            })
        }
    })
})

//update employee data
$('#edit_employee_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_employee_btn').text('Updating...');
    $("#edit_employee_btn").prop('disabled', false);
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
        url: '{{route("updateemployee")}}',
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
                $('#successsound').trigger('play')
                swal(
                    'Updated!',
                    'Employee record has been Updated successfully',
                    'success'
                )
                fetchallemployees();
                $('#edit_employee_btn').text('Update Employee');
                $("#edit_employee_btn").prop('disabled', false);
                $('#edit_employee_form')[0].reset();
                $('#dveditPreview').html("");
                $('#editemployeeModal').modal('hide');
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'Contact number already exist!',
                    'warning'
                )
            } else if (res.status === 204) {
                swal(
                    'Warning!',
                    'Email already exist!',
                    'warning'
                )
            } else if (res.status === 203) {
                swal(
                    'Warning!',
                    'CNIC already exist!',
                    'warning'
                )
            }
        }
    })
})
//add employees
$('#add_employee_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $('#add_employee_btn').text('Adding...');
    $("#add_employee_btn").prop('disabled', false);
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
        url: '{{route("addemployee")}}',
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $(".progress-bar").width('0%');
        },
        success: function(res) {
            $(".progress-bar").width('0%');
            if (res.status === 200) {
                $('#successsound').trigger('play')
                swal(
                    'Added!',
                    'Employee has been added successfully',
                    'success'
                )
                fetchallemployees();
                $('#add_employee_btn').text('Add Employee');
                $("#add_employee_btn").prop('disabled', false);
                $('#add_employee_form')[0].reset();
                $('#dvPreview').html("");
                $('#addemployeeModal').modal('hide');
            } else if (res.status == 404) {
                swal(
                    'Warning',
                    'Email already exist!. Please enter another.',
                    'warning'
                )
            } else if (res.status == 405) {
                swal(
                    'Warning',
                    'Contact Number already exist!. Please enter another.',
                    'warning'
                )
            } else if (res.status == 409) {
                swal(
                    'Warning',
                    'CNIC already exists!.',
                    'warning'
                )
            }
        }
    })
})
</script>
<script language="javascript" type="text/javascript">
$(function() {
    $("#fileupload").change(function() {
        $("#dvPreview").html("");
        var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.jpg|.jpeg|.gif|.png|.bmp)$/;
        if (regex.test($(this).val().toLowerCase())) {

            if (typeof(FileReader) != "undefined") {
                $("#dvPreview").show();
                $("#dvPreview").html("<img />");
                $("#dvPreview img").addClass('avatar-img rounded');
                var reader = new FileReader();
                reader.onload = function(e) {
                    $("#dvPreview img").attr("src", e.target.result);
                }
                reader.readAsDataURL($(this)[0].files[0]);
            } else {
                alert("This browser does not support FileReader.");
            }

        } else {
            alert("Please upload a valid image file.");
        }
    });
});
</script>
<script language="javascript" type="text/javascript">
$(function() {
    $("#fileeditupload").change(function() {
        $("#dveditPreview").html("");
        var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.jpg|.jpeg|.gif|.png|.bmp)$/;
        if (regex.test($(this).val().toLowerCase())) {

            if (typeof(FileReader) != "undefined") {
                $("#dveditPreview").show();
                $("#dveditPreview").html("<img />");
                $("#dveditPreview img").addClass('avatar-img rounded');
                var reader = new FileReader();
                reader.onload = function(e) {
                    $("#dveditPreview img").attr("src", e.target.result);
                }
                reader.readAsDataURL($(this)[0].files[0]);
            } else {
                alert("This browser does not support FileReader.");
            }

        } else {
            alert("Please upload a valid image file.");
        }
    });
});
// show employee
$(document).on('click', '.showIcon', function(e) {
    e.preventDefault();
    let cust_id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showemp')}}",
        data: {
            id: cust_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#show_emp_name").html(res.emp.emp_name);
            $("#show_contact").html(res.emp.emp_contact);
            $("#show_sec_contact").html(res.emp.emp_sec_contact);
            $("#show_third_contact").html(res.emp.emp_third_contact);
            $("#show_contact_person_1").html(res.emp.emp_contact_person_one);
            $("#show_contact_person_2").html(res.emp.emp_contact_person_two);
            $("#show_email").html(res.emp.emp_email);
            $("#show_fathername").html(res.emp.emp_fathername);
            $("#show_cnic").html(res.emp.emp_cnic);
            $("#show_address").html(res.emp.emp_address);
            $("#show_emp_type").html(res.emp.emp_type);
            $("#show_designation").html(res.designation.des_name);
            $("#show_emp_image").html(`<img src="storage/images/employee_images/${res.emp.emp_image}"
            class="rounded" width="100px" height="100px"/>`);

        }
    });
});

function reset() {
    $("#add_employee_form")[0].reset();
    $("#dvPreview").html('');
}
$(document).ready(function() {
    /* /   Add  Modal Open Close / */
    $("#adddesignationModal").on('shown.bs.modal', function() {
        $("#addemployeeModal").css({
            opacity: 1
        });
        $('#addemployeeModal').css('z-index', 1039);
    });

    $('#adddesignationModal').on('hidden.bs.modal', function() {
        $("#addemployeeModal").css({
            opacity: 1
        });
        $('#addemployeeModal').css('z-index', 1041);

    });
    /* /   Edit  Modal Open Close / */
    $("#adddesignationModal").on('shown.bs.modal', function() {
        $("#editemployeeModal").css({
            opacity: 1
        });
        $('#editemployeeModal').css('z-index', 1039);
    });

    $('#adddesignationModal').on('hidden.bs.modal', function() {
        $("#editemployeeModal").css({
            opacity: 1
        });
        $('#editemployeeModal').css('z-index', 1041);

    });
});
//Add Dynamic Designation
fetchcombodesignation();

function fetchcombodesignation() {
    $.ajax({
        url: "{{route('fetchcombodesignation')}}",
        method: 'get',
        success: function(res) {
            let empDesId = $('#editdesignation').data(
                'selected'); // get previously set selected ID if exists
            let output = '<option value="">Please Select</option>';
            for (let i = 0; i < res.length; i++) {
                let selected = (res[i].id == empDesId) ? 'selected' : '';
                output += `<option value="${res[i].id}" ${selected}>${res[i].des_name}</option>`;
            }
            $('#adddesignation').html(output);
            $('#editdesignation').html(output);
        }
    })
}

$("#add_form").on("submit", function(e) {
    $('#add_btn').attr('disabled', true);
    e.preventDefault();
    var data = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{route('adddesignation')}}",
        data: data,
        cache: false,
        processData: false,
        contentType: false,
        success: function(response) {

            if (response.status === 201) {
                swal(
                    'Warning',
                    'Designation already Exist',
                    'warning'
                )
                $('#add_btn').attr('disabled', false);
            } else {
                $("#adddesignationModal").modal('hide');
                $('#add_form')[0].reset();
                swal({
                    title: 'Success',
                    text: 'Designation has been added successfully',
                    icon: 'success',
                }).then(() => {
                    fetchcombodesignation();
                    $('#add_btn').attr('disabled', false);
                });
                $(document).on('keydown', function(e) {
                    if (e.key === 'Enter') {
                        swal.close();
                    }
                });

            }

        },
        error: function(error) {
            console.log(error)
            alert('Opps!..Something went wrong...!');
            $('#add_btn').attr('disabled', false);
        }
    });
});
var password = document.getElementById("password"),
    confirm_password = document.getElementById("confirm_password");

function validatePassword() {
    if (password.value != confirm_password.value) {
        confirm_password.setCustomValidity("Passwords Don't Match");
    } else {
        confirm_password.setCustomValidity('');
    }
}

password.onchange = validatePassword;
confirm_password.onkeyup = validatePassword;
// password hide and show 
$(document).ready(function() {
    // On page load, hide/show based on default selected value
    togglePasswordFields();

    // On radio button change
    $('input[name="login_access"]').change(function() {
        togglePasswordFields();
    });

    function togglePasswordFields() {
        if ($('#allow_login').is(':checked')) {
            $('#password_fields').slideDown();
            $('#password, #confirm_password').attr('required', true);
        } else {
            $('#password_fields').slideUp();
            $('#password, #confirm_password').removeAttr('required');
        }
    }
});
</script>
@endsection