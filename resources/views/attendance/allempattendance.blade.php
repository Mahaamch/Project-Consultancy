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
                    <div class="row">
                        <div class="col-12">
                            <button class="btn btn-sm btn-primary mt-2 ml-2" id="load_emp">Load Employee</button>
                            <button class="btn btn-sm btn-danger mt-2 ml-2" id="remove_emp">Reset</button>
                        </div>
                    </div><br>
                    <div class="ml-1 mr-1" id="cart_tbl"></div><br>
                    <center><button class="btn btn-sm btn-success" id="save_emp">Submit</button></center><br>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
loadcart();
emptycart();
function loadcart() {
    $.ajax({
        url: 'loadcartemp',
        method: 'get',
        success: function(res) {
            $('#cart_tbl').html(res.cart);
        }
    })
    return true;
}
$('#load_emp').click(function(e) {
    e.preventDefault();
    var token = $('meta[name="csrf-token"]').attr('content'); // Get CSRF token

    $.ajax({
        method: 'post',
        url: "{{ route('addtoEmployeeattendancecart') }}",
        headers: {
            'X-CSRF-TOKEN': token // Include CSRF token in the headers
        },
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                loadcart();
            }
            $('#cust_id').val("");
            $(".ui-autocomplete").hide();
        }
    });
});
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
    console.log(sid);
    console.log(clockin);
    e.preventDefault();

    $.ajax({
        type: "POST",
        url: "{{ route('attendance.updateattendance') }}",
        data: {
            sid: sid,
            clockin: clockin,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            console.log(response);
        },
        error: function(error) {
            console.log(error);
            alert('Something Wrong');
        }
    });
});
// update inline clockout
$(document).on('change', ".clockouts input[type='time']", function(e) {
    let $parentRow = $(this).closest('tr');
    let sid = $parentRow.attr('id');
    let clockout = $(this).val();
    console.log(sid);
    console.log(clockout);
    e.preventDefault();
    
    $.ajax({
        type: "POST",
        url: "{{ route('attendance.updateattendanceclockout') }}",
        data: {
            sid: sid,
            clockout: clockout,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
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
    let sid = $(this).attr('detail_id');
    let att_status = $(this).val();
    console.log(sid);
    console.log(att_status);
    e.preventDefault();
    $.ajax({
        type: "POST",
        url: "{{ route('attendance.updateattendancestatus') }}",
        data: {
            sid: sid,
            att_status: att_status,
            _token: '{{ csrf_token() }}'
        },

        success: function(response) {
            console.log(response);
        },
        error: function(error) {
            console.log(error)
            alert('Something Wrong');
        }
    });
});
// checkout
$(document).on('click', '#save_emp', function(e) {
    $("#save_emp").prop('disabled', false);
    var emp_id = $("#emp_id").val();
    var date = $("#date").val();
    var clockin = $("#clockin").val();
    var clockout = $("#clockout").val();
    var att_status = $("#att_status").val(); 
    {
        $.ajax({
            url: "{{route('empcompleteattendance')}}",
            method: 'post',
            data: {
                emp_id: emp_id,
                date: date,
                clockin: clockin,
                clockout: clockout,
                att_status: att_status,
                _token: '{{csrf_token()}}',
            },
            success: function(res) {
                if (res === 200) {    
                    emptycart();  
                    swal("Success!", "Attendance has been marked successfully!", {
                        icon: "success",
                        buttons: {
                            confirm: {
                                className: 'btn btn-success'
                            }
                        },
                    });
                } 
                $("#save_emp").prop('disabled', false);
            }
        })
    }
})
function emptycart() {
    $.ajax({
        url: "{{route('emptyattendancecart')}}",
        method: 'get',
        success: function() {
            loadcart();
        }
    })
}
</script>
@endsection