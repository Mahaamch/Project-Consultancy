@extends('layouts.master')
@section('content')
<?php
use App\Models\TblBranch;
$branchcount = TblBranch::where('bran_status','Y')->count();
?>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Receive Loan</h4>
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
                    <a href="#">Receive Loan</a>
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
                            <div class="col-md-3">
                                <label for="dtp-form">From : </label>
                                <input type="date" name="purchase_date" class="form-control form-control-sm mb-2"
                                    value="{{$mytime}}" id="from" onchange="fetchemployeereceiveloan();">
                            </div>
                            <div class="col-md-3">
                                <label for="dtp-form">To :</label>
                                <input type="date" name="purchase_date" class="form-control form-control-sm mb-2"
                                    value="{{$mytime}}" id="to" onchange="fetchemployeereceiveloan();">
                            </div>
                            <div class="col-md-6 ">
                                <br>
                                <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2 float-right"
                                    data-toggle="modal" data-target="#receiveloanModal">

                                    Receive Loan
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
<div class="modal fade bd-example-modal-lg" id="receiveloanModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Receive Employee Loan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="receive_loan_form">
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
                                class="form-control form-control-sm modalsearch-dropdown employee_id" style="width:100%">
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
                            <label for="">Remaining Loan Amount&nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" name="loan_amount" id="remaining_loan_amount"
                                class="form-control form-control-sm" required value="0" maxlength="14" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="">Receive Amount&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="receive_amount" class="form-control form-control-sm" required
                                value="0" maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-6">
                            <label for="">Date &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{$mytime}}"
                                required>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="receive_loan_btn">Receive Employee
                    Loan</button>
            </div>
            </form>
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
    
    $('#employee_id').on('change', function() {
        var employee_id = this.value;

        $.ajax({
            url: "{{ route('fetchdynamicemployeeremainingloanamount') }}",
            type: "post",
            data: {
                employee_id: employee_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                if(result.employeeloan)
                {
                    $('#remaining_loan_amount').val(result.employeeloan.remaining_loan);
                }
                else
                {
                    $('#remaining_loan_amount').val(0);
                }


            }
        });
    });
});
$('#receive_loan_form').submit(function(e) {
    e.preventDefault();
    $("#receive_loan_btn").prop('disabled', true);
    const cd = new FormData(this);

    $.ajax({
        method: 'POST',
        url: "{{route('storeemployeereceiveloan')}}",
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
                    text: 'Employee loan has been received successfully',
                    icon: 'success'
                }).then(function() {
                    fetchemployeereceiveloan();
                    $('#receive_loan_form')[0].reset();
                    $('#receiveloanModal').modal('hide');
                    $("#receive_loan_btn").prop('disabled', false);
                });
            } else if (res.status === 201) {
                swal({
                    title: 'Warning!',
                    text: 'Remaining Loan Amount cannot be less than one!',
                    icon: 'warning'
                });
                $("#receive_loan_btn").prop('disabled', false);
            } else if (res.status === 202) {
                swal({
                    title: 'Warning!',
                    text: 'Receive amount cannot be zero',
                    icon: 'warning'
                });
                $("#receive_loan_btn").prop('disabled', false);
            }
            else if (res.status === 203) {
                swal({
                    title: 'Warning!',
                    text: 'Receive amount cannot be greater than remaining loan amount!',
                    icon: 'warning'
                });
                $("#receive_loan_btn").prop('disabled', false);
            } 
        },
        error: function() {
            swal({
                title: 'Error!',
                text: 'Something went wrong, Please contact to development team.',
                icon: 'error'
            });
            $("#receive_loan_btn").prop('disabled', false);
        }
    });
});
fetchemployeereceiveloan();

function fetchemployeereceiveloan() {
    var from = $('#from').val();
    var to = $('#to').val();
    $.ajax({
        url: 'fetchemployeereceiveloan',
        method: 'get',
        data: {
            from: from,
            to: to,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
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
        dropdownParent: $('#receiveloanModal') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#receiveloanModal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#receiveloanModal') // Ensure dropdown stays within modal
        });
    });
});
function reset()
{
    $('#receive_loan_form')[0].reset();
    $("#branch_id").val('').trigger('change');
    $("#employee_id").val('').trigger('change');
}
</script>

@endsection