
@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Attendance List</h4>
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
                    <a href="#">Attendance List</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="container">
                        <div class="row">

                            <div class="col-md-3">
                                <label for="dtp-form">From </label>
                                <input type="date" class="form-control form-control-sm" value="{{$mytime}}" id="from"
                                    onchange="fetchattendancelist();">
                            </div>
                            <div class="col-md-3">
                                <label for="dtp-form">To :</label>
                                <input type="date" class="form-control form-control-sm" value="{{$mytime}}" id="to"
                                    onchange="fetchattendancelist();">
                            </div>
                            @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' ||
                            Auth::user()->role === 'Manager')
                            @if($branchcount > 1)
                            <div class="col-md-3">
                                <label for="">Branch</label>
                                <select class="form-control form-control-sm branch-dd" id="branch_id"
                                    onchange="fetchattendancelist();">
                                    <option value="">Please select</option>
                                    @foreach($branches as $list)
                                    <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div class="col-md-3">
                                <label for="fname">Employee</label>
                                <select id="employee_id" class="form-control search-dropdown form-control-sm"
                                    onchange="fetchattendancelist();">
                                    <option value="">Please select</option>
                                    @foreach($employee as $list)
                                    <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @else
                            <div class="col-md-3">
                                <label for="fname">Employee</label>
                                <select id="employee_id" class="form-control search-dropdown form-control-sm"
                                    onchange="fetchattendancelist();">
                                    <option value="">Please select</option>
                                    @foreach($employee as $list)
                                    <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <div class="col-md-12">
                                <br>
                                <button class="float-right btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2 mt-1"
                                    id="addattendance" data-toggle="modal" data-target="#addattendanceModal">
                                    New Attandence
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive mt-2" id="show_all_attendancelist">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                    <div class="row container">
                        <div class="col-md-12 text-left">
                            <b>Attendance Status:</b>
                            <p>Total Presents: <span id="numberofpresent"></span></p>
                            <p style="margin-top: -20px;">Total Absent: <span id="numberofabsent"></span></p>
                            <p style="margin-top: -20px;">Total Leaves: <span id="numberofleave"></span></p>
                            <p style="margin-top: -20px;">Total Holidays: <span id="numberofholidays"></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add  Modal -->
<div class="modal fade bd-example-modal-lg" id="addattendanceModal" tabindex="1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="area_modal" role="document">
        <div class="modal-content">

            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Attandence</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="progress" style="display: none;height: 2px;">
                <div class="progress-bar progressBar" role="progressbar" style="width: 0%;" aria-valuenow="0"
                    aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="modal-body" id="modal-body">
                <p class="small text-danger">Mandatory fields are labled with *</p>
                <form id="add_employee_attendance">
                    @csrf

                    <div class="row">
                        @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' ||
                        Auth::user()->role === 'Manager')
                        @if($branchcount > 1)
                        <div class="col-md-6">
                            <label for="">Branch</label>
                            <select class="form-control form-control-sm modalsearch-dropdown branch-dd" required
                                name="branch_id">
                                <option value="">Please select</option>
                                @foreach($branches as $list)
                                <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <div class="col-md-6">
                            <label for="">Branch</label>
                            <input type="text" readonly value="{{$branchname->bran_name}}"
                                class="form-control form-control-sm">
                            <input type="hidden" name="branch_id" value="{{$branchname->id}}">
                        </div>
                        @endif
                        <div class="col-md-6">
                            <label for="fname">Employee<strong class="text-danger">*</strong></label>
                            <select name="emp_id" class="form-control modalsearch-dropdown form-control-sm employee-dd"
                                required>
                                <option value="">Please select</option>
                                @foreach($employee as $list)
                                <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                @endforeach
                            </select>
                            </select>
                        </div>
                        @else
                        <input type="hidden" name="branch_id" value="{{Auth::user()->branch_id}}">
                        <div class="col-md-6">
                            <label for="fname">Employee<strong class="text-danger">*</strong></label>
                            <select name="emp_id" class="form-control modalsearch-dropdown form-control-sm employee-dd"
                                required>
                                <option value="">Please select</option>
                                @foreach($employee as $list)
                                <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="col-md-6">
                            <label for="att_status">Attendance Status&nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select class="form-control form-control-sm" required id="addatt_status"
                                name="attendance_status" onchange="toggleClockFields()">
                                <option value="">Please Select</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Leave">Leave</option>
                                <option value="Holiday">Holiday</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="clockin">Clock In&nbsp;&nbsp;</label>
                            <input type="time" class="form-control form-control-sm" id="clockin" name="clockin">
                        </div>
                        <div class="col-md-6">
                            <label for="clockout">Clock Out&nbsp;&nbsp;</label>
                            <input type="time" class="form-control form-control-sm" id="clockout" name="clockout">
                        </div>
                        <div class="col-md-6">
                            <label for="">Date&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="date" value="{{$mytime}}" class="form-control form-control-sm" required
                                name="date">
                        </div>

                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="add_btn">Add Attendance</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!--Edit  Modal -->
<div class="modal fade bd-example-modal-lg" id="editattendanceModal" tabindex="1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="area_modal" role="document">
        <div class="modal-content">

            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Attandence</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="progress" style="display: none;height: 2px;">
                <div class="progress-bar progressBar" role="progressbar" style="width: 0%;" aria-valuenow="0"
                    aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="modal-body" id="modal-body">
                <p class="small text-danger">Mandatory fields are labled with *</p>
                <form id="edit_employee_form">
                    @csrf
                    <input type="hidden" id="emp_att_id" name="emp_att_id">
                    <div class="row">
                        @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' ||
                        Auth::user()->role === 'Manager')
                        @if($branchcount > 1)
                        <div class="col-md-6">
                            <label for="">Branch</label>
                            <select class="form-control form-control-sm branch-dd modalsearch-dropdown" required
                                name="branch_id" id="editbranch_id">
                                <option value="">Please select</option>
                                @foreach($branches as $list)
                                <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <div class="col-md-6">
                            <label for="">Branch</label>
                            <input type="text" readonly value="{{$branchname->bran_name}}" class="form-control form-control-sm">
                            <input type="hidden" name="branch_id" value="{{$branchname->id}}">
                        </div>
                        @endif
                        <div class="col-md-6">
                            <label for="fname">Employee<strong class="text-danger">*</strong></label>
                            <select name="emp_id" class="form-control form-control-sm employee-dd modalsearch-dropdown"
                                required id="editemployee_id">
                                <option value="">Select Branch First</option>
                            </select>
                        </div>
                        @else
                        <input type="hidden" name="branch_id" value="{{Auth::user()->branch_id}}">
                        <div class="col-md-6">
                            <label for="fname">Employee<strong class="text-danger">*</strong></label>
                            <select name="emp_id" class="form-control form-control-sm employee-dd modalsearch-dropdown"
                                required id="editemployee_id">
                                <option value="">Please select</option>
                                @foreach($employee as $list)
                                <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="col-md-6">
                            <label for="att_status">Attendance Status&nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select class="form-control form-control-sm" required id="att_status"
                                name="attendance_status" onchange="toggleClockFields()">
                                <option value="">Please Select</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Leave">Leave</option>
                                <option value="Holiday">Holiday</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_clockin">Clock In&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="time" class="form-control form-control-sm" id="edit_clockin" required
                                name="clockin">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_clockout">Clock Out&nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="time" class="form-control form-control-sm" id="edit_clockout" required
                                name="clockout">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_date">Date&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="date" class="form-control form-control-sm" id="edit_date" required name="date">
                        </div>

                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="edit_emp_btn">Update Attendance</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
$(document).ready(function() {
    $('.branch-dd').on('change', function() {
        var id = this.value;
        $(".employee-dd").html('');
        $.ajax({
            url: "{{url('fetchbranchwiseemployees')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('.employee-dd').html(
                    '<option value="">Please select</option>');
                $.each(result.employees, function(key, value) {
                    $(".employee-dd").append('<option value="' + value
                        .id + '">' + value.emp_name + '</option>');
                });
            }
        });
    });
});

function toggleClockFields() {
    var attStatus = document.getElementById('addatt_status').value;
    var clockInField = document.getElementById('clockin');
    var clockOutField = document.getElementById('clockout');

    if (attStatus === 'Present') {
        clockInField.disabled = false;
        clockOutField.disabled = false;
    } else {
        clockInField.disabled = true;
        clockOutField.disabled = true;
    }
    var editattStatus = document.getElementById('att_status').value;
    var editclockInField = document.getElementById('edit_clockin');
    var editclockOutField = document.getElementById('edit_clockout');

    if (editattStatus === 'Present') {
        editclockInField.disabled = false;
        editclockOutField.disabled = false;
    } else {
        editclockInField.disabled = true;
        editclockOutField.disabled = true;
        editclockInField.value = '';
        editclockOutField.value = '';
    }
}

// Call the function on page load to set the initial state
window.onload = function() {
    toggleClockFields();
};
fetchattendancelist();

function fetchattendancelist() {
    var from = $("#from").val();
    var to = $("#to").val();
    var branch_id = $("#branch_id").val();
    var employee_id = $("#employee_id").val();
    $.ajax({
        url: "{{route('fetchattendancelist')}}",
        method: 'get',
        data: {
            from: from,
            to: to,
            branch_id: branch_id,
            employee_id: employee_id,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {
            $('#show_all_attendancelist').html(res.output);
            $('#numberofpresent').html(res.numberofpresent);
            $('#numberofabsent').html(res.numberofabsent);
            $('#numberofleave').html(res.numberofleave);
            $('#numberofholidays').html(res.numberofholidays);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false, // Disable sorting
            });
        }
    })
}
$(document).ready(function() {
    $("#add_employee_attendance").on("submit", function(e) {
        $('#add_btn').prop('disabled', true);
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{route('storeemployeeattendance')}}",
            data: data,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {

                if (response.status === 202) {
                    swal(
                        'Warning',
                        'Attendance has been already marked!',
                        'warning'
                    )
                    $('#add_btn').prop('disabled', false);

                } else if (response.status === 203) {
                    swal(
                        'Warning',
                        'Clock out time must be greater than clock in time!',
                        'warning'
                    )
                    $('#add_btn').prop('disabled', false);

                } else if (response.status === 204) {
                    swal(
                        'Warning',
                        'Please add time in clock in!',
                        'warning'
                    )
                    $('#add_btn').prop('disabled', false);

                } else if (response.status === 205) {
                    swal(
                        'Warning',
                        'Please add time in clock out!',
                        'warning'
                    )
                    $('#add_btn').prop('disabled', false);

                } else if (response.status === 200) {
                    $("#addattendanceModal").modal('hide');
                    $('#add_employee_attendance')[0].reset();
                    swal(
                        'Success',
                        'Attendance has been marked sucessfully',
                        'success'
                    )
                    $('#add_btn').prop('disabled', false);
                    fetchattendancelist();
                }

            },
            error: function(error) {
                console.log(error)
                alert('Something went wrong, Please contact to development team');
                $('#add_btn').prop('disabled', false);
            }
        });
    });
});

function reset() {
    $('#add_employee_attendance')[0].reset();
}
$(document).on('click', '.editemployeeicon', function(e) {
    e.preventDefault();
    let empid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: '{{route("editempattendance")}}',
        data: {
            id: empid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#emp_att_id').val(res.emp.id);
            $('#edit_date').val(res.emp.empatt_date);
            $('#att_status').val(res.emp.empatt_att_status);
            $('#edit_clockin').val(res.emp.empatt_clockin);
            $('#edit_clockout').val(res.emp.empatt_clockout);
            $('#editemployee_id').val(res.emp.empatt_emp_id);

            
            // Call toggleClockFields to handle field state based on att_status
            toggleClockFields();
        }
    });
});

function selected(branch_id, employee_id) {

    var idBranch = branch_id;
    var idEmployee = employee_id;

    $.ajax({
        url: "{{url('fetchbranchwiseemployees')}}",
        type: "POST",
        data: {
            id: idBranch,
            _token: '{{csrf_token()}}'
        },
        dataType: 'json',
        success: function(result) {

            $('.employee-dd').html(
                '<option value="">Please select</option>');
            $.each(result.employees, function(key, value) {
                $(".employee-dd").append('<option value="' + value
                    .id + '">' + value.emp_name + '</option>');
            });
            $('#editemployee_id').val(idEmployee);
        }
    });
}
$('#edit_employee_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $("#edit_emp_btn").prop('disabled', true);
    $.ajax({

        method: 'post',
        url: '{{route("updateempattendance")}}',
        data: fd,
        cache: false,
        processData: false,
        contentType: false,

        success: function(res) {

            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Atendance has been Updated successfully',
                    'success'
                )
                fetchattendancelist();
                $("#edit_emp_btn").prop('disabled', false);
                $('#edit_employee_form')[0].reset();
                $('#editattendanceModal').modal('hide');
            } else if (res.status === 203) {
                swal(
                    'Warning',
                    'Clock out time must be greater than clock in time!',
                    'warning'
                )
                $("#edit_emp_btn").prop('disabled', false);

            } else if (res.status === 204) {
                swal(
                    'Warning',
                    'Please add time in clock in!',
                    'warning'
                )
                $('#edit_emp_btn').prop('disabled', false);

            } else if (res.status === 205) {
                swal(
                    'Warning',
                    'Please add time in clock out!',
                    'warning'
                )
                $('#edit_emp_btn').prop('disabled', false);

            } else {
                swal(
                    'Warning',
                    'attenadance Already Added in Records for this Employee ',
                    'warning'
                )
                $("#edit_emp_btn").prop('disabled', false);
            }

        },
        error: function(error) {
            console.log(error)
            alert('Something went wrong, Please contact to development team');
            $("#edit_emp_btn").prop('disabled', false);
        }
    })
})
$(document).on('click', '.deleteicon', function(e) {
    e.preventDefault();
    let employeeattendance = $(this).attr('id');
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
                url: "{{route('deleteemployeeattendance')}}",
                data: {
                    id: employeeattendance,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        swal(
                            'Deleted!',
                            'Employee Attendance has been deleted successfully.',
                            'success'
                        )
                        fetchattendancelist();
                    }
                }

            })
        }
    })
})
$(document).ready(function() {
    //For add
    // Initialize Select2 on the modal dropdown //for add
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#addattendanceModal') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#addattendanceModal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addattendanceModal') // Ensure dropdown stays within modal
        });
    });
    //For edit
    // Initialize Select2 on the modal dropdown //for add
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#editattendanceModal') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#editattendanceModal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#editattendanceModal') // Ensure dropdown stays within modal
        });
    });
});
</script>

@endsection