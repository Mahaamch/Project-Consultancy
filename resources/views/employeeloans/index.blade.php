@extends('layouts.master')
@section('content')
<?php
use App\Models\TblBranch;
$branchcount = TblBranch::where('bran_status','Y')->count();
?>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Employee Loan</h4>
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
                    <a href="#">Employee Loan</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">


                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="row">

                            <div class="col-md-12 ">
                                <br>
                                <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2 float-right" id="adduser"
                                    data-toggle="modal" data-target="#addloanModal">
                                    Add Loan
                                </button>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive mt-2" id="show_all_employeeloans">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade bd-example-modal-lg" id="addloanModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Employee Loan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="add_loan_form">
                    @csrf
                    <div class="row">

                        @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role
                        === 'Manager')
                        @if($branchcount > 1)
                        <div class="col-md-6">
                            <label for="branchLabel">Branch &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <select name="branch_id" id="branch_id" required
                                class="form-control form-control-sm modalsearch-dropdown branch-dd" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($branches as $list)
                                <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <div class="col-md-6">
                            <label for="branchLabel">Branch &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" readonly value="{{$branchname->bran_name}}" class="form-control form-control-sm">
                            <input type="hidden" name="branch_id" value="{{$branchname->id}}">
                        </div>
                        @endif
                        <div class="col-md-6">
                            <label for="">Employee &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <select name="employee_id" id="employee_id" required
                                class="form-control form-control-sm modalsearch-dropdown employee_id"
                                style="width:100%">
                                <option value="">Please select</option>
                                @foreach($employees as $list)
                                <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <input type="hidden" name="branch_id" value="{{Auth::user()->branch_id}}">
                        <div class="col-md-6">
                            <label for="">Employee &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <select name="employee_id" id="employee_id" required
                                class="form-control form-control-sm modalsearch-dropdown" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($employees as $list)
                                <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="col-md-6">
                            <label for="">Date &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{$mytime}}"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="">Loan Amount&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="loan_amount" class="form-control form-control-sm" required
                                value="0" maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-6">
                            <label for="">Monthly Deduction Amount&nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" name="monthlydeduction_amount" class="form-control form-control-sm"
                                required value="0" maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>


                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="add_loan_btn">Add Employee Loan</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Loan Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <b>Branch: </b><span id="branch_name"></span><br>
                        <b>Employee Name: </b><span id="employee_name"></span><br>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive mt-2" id="show_all_employeeloandetails">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>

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

function handleInputChange(element) {
    // Remove all non-digit characters
    element.value = element.value.replace(/[^\d.]/g, '');

    // Remove leading zero if present
    if (element.value.length > 1 && element.value.startsWith('0')) {
        element.value = element.value.substring(1);
    }
}
$(document).ready(function() {
    $('.branch-dd').on('change', function() {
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
});

function reset() {
    $('#add_loan_form')[0].reset();
    $("#branch_id").val('').trigger('change');
    $("#employee_id").val('').trigger('change');
}
$('#add_loan_form').submit(function(e) {
    e.preventDefault();
    $("#add_loan_btn").prop('disabled', true);
    const cd = new FormData(this);

    $.ajax({
        method: 'POST',
        url: "{{route('storeloan')}}",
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
                    text: 'Employee loan has been added successfully',
                    icon: 'success'
                }).then(function() {
                    fetchemployeeloan();
                    $('#add_loan_form')[0].reset();
                    $('#addloanModal').modal('hide');
                    $("#add_loan_btn").prop('disabled', false);
                });
            } else if (res.status === 201) {
                swal({
                    title: 'Warning!',
                    text: 'Loan Amount cannot be zero!',
                    icon: 'warning'
                });
                $("#add_loan_btn").prop('disabled', false);
            } else if (res.status === 202) {
                swal({
                    title: 'Warning!',
                    text: 'Monthly deduction amount cannot be zero!',
                    icon: 'warning'
                });
                $("#add_loan_btn").prop('disabled', false);
            } else if (res.status === 203) {
                swal({
                    title: 'Warning!',
                    text: 'Monthly deduction amount cannot be grater than loan amount!',
                    icon: 'warning'
                });
                $("#add_loan_btn").prop('disabled', false);
            }
        },
        error: function() {
            swal({
                title: 'Error!',
                text: 'Something went wrong, Please contact to development team.',
                icon: 'error'
            });
            $("#add_loan_btn").prop('disabled', false);
        }
    });
});
fetchemployeeloan();

function fetchemployeeloan() {
    $.ajax({
        url: 'fetchemployeeloan',
        method: 'get',

        success: function(res) {

            $('#show_all_employeeloans').html(res);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false,
            });

        },
        error: function(xhr, status, error) {
            // Handle error
            console.error(xhr.responseText);
        }
    });
}
$(document).ready(function() {
    // Initialize Select2 on the modal dropdown //for add
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#addloanModal') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#addloanModal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addloanModal') // Ensure dropdown stays within modal
        });
    });
});
$(document).on('click', '.showIcon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showemployeeloandetail')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            if (res.employee.branch_id) {
                $("#branch_name").html(res.branch.bran_name);
            } else {
                $("#branch_name").html('--');
            }
          
            $("#employee_name").html(res.employee.emp_name);
            $("#show_all_employeeloandetails").html(res.output);
           
        }
    });
});
</script>
@endsection