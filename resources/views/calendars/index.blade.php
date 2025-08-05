@extends('layouts.master')
@section('content')
<?php
use App\Models\TblBranch;
$branchcount = TblBranch::where('branch_status','Y')->count();
?>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Calendar</h4>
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
                    <a href="#">Calendar</a>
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
                           
                            
                            <div class="col-md-12">
                                <br>
                                <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2 float-right"
                                    data-toggle="modal" data-target="#addcalendarModal">
                                    Add Calendar
                                </button>
                            </div>

                        </div>
                        <hr>
                        <div class="table-responsive mt-2" id="show_all_calendars">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="addcalendarModal" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Calendar</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="add_calendar_form">
                    @csrf
                    <div class="row">

                        <div class="col-md-12">
                            <label for="">Year&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="year" class="form-control form-control-sm" required value="" maxlength="4"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>


                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="add_calendar_btn">Add Calendar</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
function reset() {
    $('#add_calendar_form')[0].reset();
    $("#branch_id").val('').trigger('change');
}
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
$('#add_calendar_form').submit(function(e) {
    e.preventDefault();
    $("#add_calendar_btn").prop('disabled', true);
    const cd = new FormData(this);

    $.ajax({
        method: 'POST',
        url: "{{route('storecalendar')}}",
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                $("#branch_id").val('').trigger('change');
                swal({
                    title: 'Added!',
                    text: 'Calendar has been added successfully',
                    icon: 'success'
                }).then(function() {
                    fetchcalendar();
                    $('#add_calendar_form')[0].reset();
                    $('#addcalendarModal').modal('hide');
                    $("#add_calendar_btn").prop('disabled', false);
                });
            } else if (res.status === 201) {
                swal({
                    title: 'Warning!',
                    text: 'Year should not be less than current year!',
                    icon: 'warning'
                });
                $("#add_calendar_btn").prop('disabled', false);
            } else if (res.status === 202) {
                swal({
                    title: 'Warning!',
                    text: 'Year for this branch already exist!',
                    icon: 'warning'
                });
                $("#add_calendar_btn").prop('disabled', false);
            } 
        },
        error: function() {
            swal({
                title: 'Error!',
                text: 'Something went wrong, Please contact to development team.',
                icon: 'error'
            });
            $("#add_calendar_btn").prop('disabled', false);
        }
    });
});
fetchcalendar();

function fetchcalendar() {
    var branch_id = $('#branch_id').val();
    $.ajax({
        url: 'fetchcalendar',
        method: 'get',
        data: {
            branch_id: branch_id,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {

            $('#show_all_calendars').html(res);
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
</script>

@endsection