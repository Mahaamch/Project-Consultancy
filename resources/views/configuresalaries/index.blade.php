@extends('layouts.master')
@section('content')
<?php
use App\Models\TblBranch;
$branchcount = TblBranch::where('branch_status','Y')->count();
?>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Configurer Salary</h4>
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
                    <a href="#">Configurer Salary</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="adduser"
                                data-toggle="modal" data-target="#addsalaryModal">

                                Configure Salary
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive mt-2" id="show_all_configuresalaries">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add Modal -->
<div class="modal fade bd-example-modal-lg" id="addsalaryModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Configure Salary</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="add_salary_form">
                    @csrf
                    <div class="row">

                       
                        <div class="col-md-6">
                            <label for="">Employee Name &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <select name="employee_id" id="employee_id" required
                                class="form-control form-control-sm modalsearch-dropdown employee_id"
                                style="width:100%">
                                <option value="">Please select</option>
                                @foreach($employees as $list)
                                <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- <div class="col-md-6">
                            <label for="">Employee Type&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" readonly name="role" class="form-control form-control-sm role" id="role"
                                required>
                        </div> -->
                        <div class="col-md-6">
                            <label for="">Monthly Salary&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="monthly_salary" id="monthly_salary"
                                class="form-control form-control-sm" required value="0" maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="calculatetotalsalary();if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-6">
                            <label for="">Allowance Amount&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="allowance_amount" id="allowance_amount"
                                class="form-control form-control-sm" required value="0" maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="calculatetotalsalary();if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-6">
                            <label for="">Total Amount </label>
                            <input type="text" name="total_amount" id="total_amount"
                                class="form-control form-control-sm" value="0" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="">Salary With Attendance &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label><br>
                            <label for="yesattendance"><input type="radio" name="attendance_basesalary" value="Yes"
                                    id="yesattendance" checked> Yes</label>
                            &nbsp;&nbsp;&nbsp;
                            <label for="noattendance"><input type="radio" name="attendance_basesalary" value="No"
                                    id="noattendance"> No</label>
                        </div>
                        <div class="col-md-6">
                            <label for="">WEF Date &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="date" name="wef_date" class="form-control form-control-sm" value="{{$mytime}}"
                                required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-sm" id="add_salary_btn">Configure Salary</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--update Modal -->
<div class="modal fade bd-example-modal-lg" id="editesalaryModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Configure Salary</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="update_salary_form">
                    @csrf
                    <div class="row">
                        <input type="hidden" name="configuresalary_id" id="configuresalary_id">
                      
                        <div class="col-md-6">
                            <label for="">Employee Name &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <select name="employee_id" id="editemployee_id" required
                                class="form-control form-control-sm modalsearch-dropdown employee_id"
                                style="width:100%">
                                <option value="">Please select</option>
                                @foreach($employees as $list)
                                <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="branch_id" id="editbranch_id" value="{{Auth::user()->branch_id}}">
                        <!-- <div class="col-md-6">
                            <label for="">Employee Name &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <select name="employee_id" id="editemployee_id" required
                                class="form-control form-control-sm modalsearch-dropdown employee_id"
                                style="width:100%">
                                <option value="">Please select</option>
                                @foreach($employees as $list)
                                <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                @endforeach
                            </select>
                        </div> -->
                        <!-- <div class="col-md-6">
                            <label for="">Employee Type&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" readonly name="role" class="form-control form-control-sm role"
                                id="editrole" required>
                        </div> -->

                        <div class="col-md-6">
                            <label for="">Monthly Salary&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="monthly_salary" id="editmonthly_salary"
                                class="form-control form-control-sm" required value="0" maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="editcalculatetotalsalary();if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-6">
                            <label for="">Allowance Amount&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="allowance_amount" id="editallowance_amount"
                                class="form-control form-control-sm" required value="0" maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="editcalculatetotalsalary();if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-6">
                            <label for="">Total Amount </label>
                            <input type="text" name="total_amount" id="edittotal_amount"
                                class="form-control form-control-sm" value="0" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="">Salary With Attendance &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label><br>
                            <label for="edityesattendance"><input type="radio" name="attendance_basesalary" value="Yes"
                                    id="edityesattendance" checked> Yes</label>
                            &nbsp;&nbsp;&nbsp;
                            <label for="editnoattendance"><input type="radio" name="attendance_basesalary" value="No"
                                    id="editnoattendance"> No</label>
                        </div>
                        <div class="col-md-6">
                            <label for="">WEF Date </label>
                            <input type="date" name="wef_date" class="form-control form-control-sm" id="edit_wefdate"
                                readonly required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-sm" id="edit_salary_btn">Update Configure
                            Salary</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection
@section('Scripts')

<script>
// Limit the number of digits before and after the decimal point
function restrictDecimalPlaces(inputElement, maxDigitsBeforeDecimal, maxDigitsAfterDecimal) {
    const value = inputElement.value;

    // Check if the value contains more than the maximum allowed digits before the decimal point
    const decimalPointIndex = value.indexOf('.');
    if (decimalPointIndex !== -1) {
        const digitsBeforeDecimal = value.substring(0, decimalPointIndex);
        if (digitsBeforeDecimal.length > maxDigitsBeforeDecimal) {
            // Truncate the value to allow only the maximum allowed digits before the decimal point
            inputElement.value = value.substring(0, maxDigitsBeforeDecimal) + value.substring(decimalPointIndex);
        }
    } else {
        // Check if the value contains more than the maximum allowed digits
        if (value.length > maxDigitsBeforeDecimal) {
            // Truncate the value to allow only the maximum allowed digits before the decimal point
            inputElement.value = value.substring(0, maxDigitsBeforeDecimal);
        }
    }

    // Check if the value contains more than the maximum allowed digits after the decimal point
    if (decimalPointIndex !== -1) {
        const decimalPlaces = value.substring(decimalPointIndex + 1);
        if (decimalPlaces.length > maxDigitsAfterDecimal) {
            // Truncate the value to allow only the maximum allowed digits after the decimal point
            inputElement.value = value.substring(0, decimalPointIndex + maxDigitsAfterDecimal + 1);
        }
    }
}

function handleInput(input) {
    // Check if the input is empty or contains only whitespace
    if (input.value.trim() === '') {
        input.value = '0';
    }

    // Check if the input value is '0' and select the text
    if (input.value === '0') {
        input.select();
    }
}
$(document).ready(function() {
    /* $('#branch_id').on('change', function() {
        var id = this.value;
        $(".employee_id").html('');
        $.ajax({
            url: "{{url('fetchbranchesalaryusers')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('.employee_id').html(
                    '<option value="">Please select</option>');
                $.each(result.users, function(key, value) {
                    $(".employee_id").append('<option value="' + value
                        .id + '">' + value.name + '</option>');
                });
            }
        });
    }); */
    $('#branch_id').on('change', function() {
        var id = this.value;
        $(".employee_id").html('');
        $.ajax({
            url: "{{url('fetchbranchwiseemployees')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('.employee_id').html(
                    '<option value="">Please select</option>');
                $.each(result.employees, function(key, value) {
                    $(".employee_id").append('<option value="' + value
                        .id + '">' + value.emp_name + '</option>');
                });
            }
        });
    });
    $('.employee_id').on('change', function() {
        var id = this.value;
        $.ajax({
            url: "{{ url('fetchemployeetype') }}",
            type: "POST",
            data: {
                id: id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('.role').val(result.emp_type);
            }
        });
    });
});

function handleInputChange(element) {
    // Remove all non-digit characters
    element.value = element.value.replace(/[^\d.]/g, '');

    // Remove leading zero if present
    if (element.value.length > 1 && element.value.startsWith('0')) {
        element.value = element.value.substring(1);
    }
}

function calculatetotalsalary() {

    var monthly_salary = Number(document.getElementById("monthly_salary").value);
    var allowance_amount = Number(document.getElementById("allowance_amount").value);

    var total = (monthly_salary + allowance_amount);
    document.getElementById("total_amount").value = total;
}
$('#add_salary_form').submit(function(e) {
    e.preventDefault();
    $("#add_salary_btn").prop('disabled', true);
    const cd = new FormData(this);

    $.ajax({
        method: 'POST',
        url: "{{route('storeconfiguresalary')}}",
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                $("#branch_id").val('').trigger('change');
                $("#employee_id").val('').trigger('change');
                swal({
                    title: 'Added!',
                    text: 'Salary has been configured successfully',
                    icon: 'success'
                }).then(function() {
                    fetchconfiguresalary();
                    $('#add_salary_form')[0].reset();
                    $('#addsalaryModal').modal('hide');
                    $("#add_salary_btn").prop('disabled', false);
                });
            } else if (res.status === 201) {
                swal({
                    title: 'Warning!',
                    text: 'Salary already configured!',
                    icon: 'warning'
                });
                $("#add_salary_btn").prop('disabled', false);
            } else if (res.status === 202) {
                swal({
                    title: 'Warning!',
                    text: 'Salary amount cannot be zero!',
                    icon: 'warning'
                });
                $("#add_salary_btn").prop('disabled', false);
            } else if (res.status === 203) {
                swal({
                    title: 'Warning!',
                    text: 'WEF date is today\'s date!',
                    icon: 'warning',
                    buttons: ['Cancel', 'Confirm']
                }).then(function(isConfirm) {
                    if (isConfirm) {
                        cd.append('confirm_today', true);
                        $.ajax({
                            method: 'POST',
                            url: "{{route('storeconfiguresalary')}}",
                            data: cd,
                            cache: false,
                            processData: false,
                            contentType: false,
                            success: function(res) {
                                if (res.status === 200) {
                                    $("#branch_id").val('').trigger('change');
                                    $("#employee_id").val('').trigger('change');
                                    swal({
                                        title: 'Added!',
                                        text: 'Salary has been configured successfully',
                                        icon: 'success'
                                    }).then(function() {
                                        fetchconfiguresalary();
                                        $('#add_salary_form')[0]
                                            .reset();
                                        $('#addsalaryModal').modal(
                                            'hide');
                                        $("#add_salary_btn").prop(
                                            'disabled', false);
                                    });
                                }
                            },
                            error: function() {
                                swal({
                                    title: 'Error!',
                                    text: 'Something went wrong, Please contact to development team.',
                                    icon: 'error'
                                });
                                $("#add_salary_btn").prop('disabled', false);
                            }
                        });
                    } else {
                        $("#add_salary_btn").prop('disabled', false);
                    }
                });
            }
        },
        error: function() {
            swal({
                title: 'Error!',
                text: 'Something went wrong, Please contact to development team.',
                icon: 'error'
            });
            $("#add_salary_btn").prop('disabled', false);
        }
    });
});


function reset() {
    $("#add_salary_form")[0].reset();
    $("#branch_id").val('').trigger('change');
    $("#employee_id").val('').trigger('change');
}
fetchconfiguresalary();

function fetchconfiguresalary() {
    $.ajax({
        url: "{{route('fetchconfiguresalary')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_configuresalaries').html(res);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false, // Disable sorting
            });
        }
    })
}
$(document).on('click', '.editicon', function(e) {
    e.preventDefault();
    let salaryid = $(this).attr('id');

    $.ajax({
        method: 'GET',
        url: "{{route('editconfiguresalary')}}",
        data: {
            id: salaryid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#configuresalary_id').val(res.salary.id);

            $('#editrole').val(res.salary.cnfgsal_emp_type);
            $('#editmonthly_salary').val(res.salary.cnfgsal_monthly_salary);
            $('#editallowance_amount').val(res.salary.cnfgsal_allowance_amount);
            $('#edittotal_amount').val(res.salary.cnfgsal_total_amount);
            $('#edit_wefdate').val(res.salary.cnfgsal_wef_date);
            if (res.salary.cnfgsal_attendance_basesalary === 'Yes') {
                $('#edityesattendance').prop('checked', true);
                $('#editnoattendance').prop('checked', false);
            } else {
                $('#edityesattendance').prop('checked', false);
                $('#editnoattendance').prop('checked', true);
            }
            $('#editbranch_id').val(res.salary.cnfgsal_branch_id).trigger('change');
            $('#editemployee_id').val(res.salary.cnfgsal_emp_id).trigger('change');
            branch_id = res.salary.cnfgsal_branch_id;
            employee_id = res.salary.cnfgsal_emp_id;
            employee_type = res.salary.cnfgsal_emp_type;
            selected(branch_id, employee_id, cnfgsal_emp_type);
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText); // Log any errors for debugging
        }
    });
});

function selected(branch_id, employee_id, employee_type) {

    var idBranch = branch_id;
    var idEmployee = employee_id;
    var employeeType = employee_type;
    $.ajax({
        url: "{{url('fetchbranchwiseemployees')}}",
        type: "POST",
        data: {
            id: idBranch,
            _token: '{{csrf_token()}}'
        },
        dataType: 'json',
        success: function(result) {

            $('.employee_id').html(
                '<option value="">Please select</option>');
            $.each(result.employees, function(key, value) {
                $(".employee_id").append('<option value="' + value
                    .id + '">' + value.emp_name + '</option>');
            });
            $('#editemployee_id').val(idEmployee);
            $('#editrole').val(employeeType);
        }
    });

}

function editcalculatetotalsalary() {

    var monthly_salary = Number(document.getElementById("editmonthly_salary").value);
    var allowance_amount = Number(document.getElementById("editallowance_amount").value);

    var total = (monthly_salary + allowance_amount);
    document.getElementById("edittotal_amount").value = total;
}
$('#update_salary_form').submit(function(e) {
    e.preventDefault();
    $("#edit_salary_btn").prop('disabled', true);
    const fd = new FormData(this);

    $.ajax({

        method: 'post',
        url: "{{route('updateconfiguresalary')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Configure Salary record has been Updated successfully',
                    'success'
                )
                fetchconfiguresalary();
                $('#editesalaryModal').modal('hide');
                $("#edit_salary_btn").prop('disabled', false);
            } else if (res.status === 201) {
                swal(
                    'Warning!',
                    'Salary already configured!',
                    'warning'
                )
                $("#edit_salary_btn").prop('disabled', false);
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'Monthly Salary cannot be zero!',
                    'warning'
                )
                $("#edit_salary_btn").prop('disabled', false);
            }
        },
        error: function(error) {
            console.log(error)
            alert('Somthing went wrong, Please contact to development team!');
            $('#edit_salary_btn').attr('disabled', false);
        }
    })
})
$(document).on('click', '.deleteicon', function(e) {
    e.preventDefault();
    let salaryid = $(this).attr('id');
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
                method: 'get',
                url: "{{route('deleteconfiguresalary')}}",
                data: {
                    id: salaryid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        swal(
                            'Deleted!',
                            'Configured salary Record has been deleted successfully.',
                            'success'
                        )
                        fetchconfiguresalary();
                    }
                }

            })
        }
    })
})

$(document).ready(function() {
    // Initialize Select2 on the modal dropdown //for add
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#addsalaryModal') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#addsalaryModal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addsalaryModal') // Ensure dropdown stays within modal
        });
    });

    // Initialize Select2 on the modal dropdown //for edit
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#editesalaryModal') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#editesalaryModal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#editesalaryModal') // Ensure dropdown stays within modal
        });
    });
});
</script>
@endsection