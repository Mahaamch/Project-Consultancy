<?php
use App\Models\TblBranch;
$branchcount = TblBranch::where('branch_status','Y')->count();
?>
@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title" style="color:black;">All Employee Attendance</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="{{route('dashboard')}}">
                        <i class="flaticon-home" style="color:black;"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="#" style="color:black;">All Employee Attendance</a>
                </li>
            </ul>
        </div>
        <div class="row  ">
            <div class="col-md-12 ">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 ">
                        <div class="d-flex align-items-center ">
                            <h4 class="card-title" style="color:black;">Add Employee Attendance</h4>
                        </div>
                    </div>
                    <div class="progress" style="display: none;height: 2px;">
                        <div id="" class="progress-bar progressBar" role="progressbar" style="width: 0%;"
                            aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <form id="addtocartform">
                                    @csrf
                                    <div class="row">
                                        
                                       
                                        <div class="col-md-6 d-flex align-items-end">
                                            <button type="submit" class="btn btn-sm btn-primary ml-2" id="load_emp">Load
                                                Employee</button>
                                            <button type="button" class="btn btn-sm btn-danger ml-2 mt-3"
                                                id="remove_emp">Reset List</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                    <div class="ml-1 mr-1" id="cart_tbl">
                    </div><br>
                    <center><button class="btn btn-sm btn-success" id="save_emp">Submit</button></center><br>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('Scripts')
<script>
$('#addtocartform').submit(function(e) {
    e.preventDefault();
    $("#load_emp").prop('disabled', true);
    const cd = new FormData(this);

    $.ajax({
        method: 'post',
        url: "{{ route('addtoEmployeeattendancecart') }}",
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                loademployeecart();
                $("#load_emp").prop('disabled', false);
                $('#addtocartform')[0].reset();
            } else if (res.status === 201) {
                swal('Warning!', 'Please select branch first!', 'warning');
                $("#load_emp").prop('disabled', false);
            } else if (res.status === 202) {
                swal('Warning!', 'Employees not available!', 'warning');
                $("#load_emp").prop('disabled', false);
            }

            $(".ui-autocomplete").hide();
        },
        error: function(error) {
            console.log(error)
            alert('Somthing went wrong, Please contact to development team!');
            $("#load_emp").prop('disabled', false);
        }
    });
});

loademployeecart();

function loademployeecart() {
    $.ajax({
        url: 'loademployeecart',
        method: 'get',
        success: function(res) {
            $('#cart_tbl').html(res.cart);
        }
    })
    return true;
}
$(document).ready(function() {
    $('#remove_emp').on('click', function() {
        $.ajax({
            type: 'POST',
            url: '{{ route("clearEmployeecart") }}',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(data) {
                // Handle success
                console.log(data.message);
                // Remove or update the data in the frontend
                $('#cart_tbl').empty(); // Replace 'yourTableId' with your actual table ID
                // or any other suitable frontend update
            },
            error: function(xhr, status, error) {
                // Handle errors, if any
                console.error(error);
            }
        });
    });
});


// update inline 
$(document).on('change', ".clockin input[type='time']", function(e) {
    let $parentRow = $(this).closest('tr');
    let sid = $parentRow.attr('id');
    let clockin = $(this).val();
    let prevClockin = $(this).data('prev-value'); // Store previous value
    console.log(sid);
    console.log(clockin);
    e.preventDefault();

    $.ajax({
        type: "POST",
        url: "{{ route('updateattendance') }}",
        data: {
            sid: sid,
            clockin: clockin,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.status === 203) {
                swal(
                    'Warning',
                    'Clock out time must be greater than clock in time!',
                    'warning'
                ).then((result) => {
                    if (result) {
                        // Reset value
                        $(this).val(prevClockin);
                    }
                });
            }
            console.log(response);
        },
        error: function(error) {
            console.log(error);
            alert('Something Wrong');
        }
    });
});

// update inline clockout
$(document).on('change', ".clockout input[type='time']", function(e) {
    let $parentRow = $(this).closest('tr');
    let sid = $parentRow.attr('id');
    let clockout = $(this).val();
    let prevClockout = $(this).data('prev-value'); // Store previous value
    console.log(sid);
    console.log(clockout);
    e.preventDefault();
    $.ajax({
        type: "POST",
        url: "{{ route('updateattendanceclockout') }}",
        data: {
            sid: sid,
            clockout: clockout,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.status === 203) {
                swal(
                    'Warning',
                    'Clock out time must be greater than clock in time!',
                    'warning'
                ).then((result) => {
                    if (result) {
                        // Reset value
                        $(this).val(prevClockout);
                    }
                });
            }
            console.log(response);
        },
        error: function(error) {
            console.log(error);
            alert('Something Wrong');
        }
    });
});


// update inline attendance status
$(document).on('change', ".attendancestatus select", function(e) {
    let $parentRow = $(this).closest('tr');
    let sid = $parentRow.attr('id'); // Retrieve the sid from the parent row's ID
    let att_status = $(this).val(); // Get the selected attendance status

    e.preventDefault();

    $.ajax({
        type: "POST",
        url: "{{ route('updateattendancestatus') }}",
        data: {
            sid: sid,
            att_status: att_status,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            console.log(response);
            if (response.status === 200) {}
        },
        error: function(error) {
            console.log(error);
            alert('Something went wrong');
        }
    });
});


// upate date 
$(document).on('change', ".date input", function(e) {
    let $parentRow = $(this).closest('tr');
    let sid = $parentRow.attr('id'); // This should be the index used in the session
    let date = $(this).val(); // Get the actual value of the date input

    e.preventDefault();

    $.ajax({
        type: "POST",
        url: "{{ route('updateattendancedate') }}",
        data: {
            sid: sid, // Make sure this matches the session key
            date: date, // Use the value of the input field
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            console.log(response);
        },
        error: function(error) {
            console.log(error);
            alert('Something went wrong');
        }
    });
});



// checkout
$(document).on('click', '#save_emp', function(e) {
    e.preventDefault();
    $("#save_emp").prop('disabled', true);


    $.ajax({

        url: "{{route('completeattendance')}}",
        method: 'post',
        data: {

            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            if (res.status === 200) {
                $("#save_emp").prop('disabled', false);
                emptycart();
                swal("Success!", "Attendance has been marked successfully!", {
                    icon: "success",
                    buttons: {
                        confirm: {
                            className: 'btn btn-success'
                        }
                    },
                });
                window.location.href = res.url;
            } else if (res.status === 201) {
                $("#save_emp").prop('disabled', false);
                swal("Warning!", "Load Employee First!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } else if (res.status === 202) {
                $("#save_emp").prop('disabled', false);

                swal("Warning!", "You have already marked attendance!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } else if (res.status === 203) {

                $("#save_emp").prop('disabled', false);


                swal("Warning!", "Make sure Clock out time must be greater than clock in time!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            }

        },
        error: function(error) {
            console.log(error)
            alert('Somthing went wrong, Please contact to development team!');
            $("#save_emp").prop('disabled', false);
        }
    })

})


function emptycart() {
    $.ajax({
        url: "{{route('emptyattendancecart')}}",
        method: 'get',
        success: function() {
            loademployeecart();
        }
    })
}
</script>

@endsection