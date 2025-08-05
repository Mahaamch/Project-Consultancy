<?php
use App\Models\TblBranch;
$branchcount = TblBranch::where('branch_status','Y')->count();
?>
@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Employee Withdraw</h4>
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
                    <a href="#">Employee Withdraw</a>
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
                                <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2 float-right"
                                    data-toggle="modal" data-target="#addModal">

                                    Withdraw Employee
                                </button>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive mt-2" id="show_all_employeewithdraws">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Employee Withdraw</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="addform">
                    @csrf
                    <div class="row">

                       
                        <div class="col-md-12">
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
                        
                        <div class="col-md-12">
                            <label for="">Withdraw Date &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="date" name="withdraw_date" class="form-control form-control-sm"
                                value="{{$mytime}}" required max="{{$mytime}}">
                        </div>

                        <div class="col-md-12">
                            <label for="">Reason of Withdraw&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <textarea name="withdraw_reason" required maxlength="250" cols="5" rows="5"
                                class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-sm" id="addbtn">Withdraw Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="exampleModalLongTitle">Employee Withdraw Details</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity:1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>Employee Name:</strong><br>
                        <span id="employee_name" class="text-dark"></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Date of Withdraw:</strong><br>
                        <span id="withdraw_date" class="text-dark"></span>
                    </div>
                    <div class="col-md-12">
                        <strong>Reason for Withdraw:</strong><br>
                        <p id="show_all_employeewithdrawdetails" class="text-dark mb-0"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('Scripts')
<script>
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
    $('#addform')[0].reset();
    $("#branch_id").val('').trigger('change');
    $("#employee_id").val('').trigger('change');
}
$(document).ready(function() {
    // Initialize Select2 on the modal dropdown //for add
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#addModal') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#addModal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addModal') // Ensure dropdown stays within modal
        });
    });
});
$('#addform').submit(function(e) {
    e.preventDefault();
    $("#addbtn").prop('disabled', true);
    const cd = new FormData(this);

    $.ajax({
        method: 'POST',
        url: "{{route('storeemployeewithdraw')}}",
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
                    text: 'Employee has been withdraw successfully',
                    icon: 'success'
                }).then(function() {
                    fetchemployeeswithdraw();
                    $('#addform')[0].reset();
                    $('#addModal').modal('hide');
                    $("#addbtn").prop('disabled', false);
                });
            }
        },
        error: function() {
            swal({
                title: 'Error!',
                text: 'Something went wrong, Please contact to development team.',
                icon: 'error'
            });
            $("#addbtn").prop('disabled', false);
        }
    });
});
fetchemployeeswithdraw();

function fetchemployeeswithdraw() {
    $.ajax({
        url: 'fetchemployeeswithdraw',
        method: 'get',

        success: function(res) {

            $('#show_all_employeewithdraws').html(res);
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
$(document).on('click', '.showIcon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showemployeewithdraw')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
          

            $("#employee_name").html(res.employee.emp_name);
            $("#employee_type").html(res.employee.emp_type);
            let withdrawDate = new Date(res.employeewithdraw.withdraw_date);

            // Format the date as d-m-Y
            let formattedDate = withdrawDate.toLocaleDateString('en-GB');

            // Update the HTML
            $("#withdraw_date").html(formattedDate);

            $("#show_all_employeewithdrawdetails").html(res.employeewithdraw.withdraw_reason);

        }
    });
});
</script>


@endsection