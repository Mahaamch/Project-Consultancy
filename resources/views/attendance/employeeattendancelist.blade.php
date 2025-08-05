@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title" style="color:black;">Employee Attendance List</h4>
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
                    <a href="#" style="color:black;">Employee Attendance List</a>
                </li>
            </ul>
        </div>
        <div class="row  ">
            <div class="col-md-12 ">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 ">
                        <div class="d-flex align-items-center ">
                            <h4 class="card-title" style="color:black;">Employee Attendance List</h4>
                        </div>
                    </div>
                    <div class="card-body p-1 pl-2 ">
                        <div class="table-responsive" id="show_all_attendances">
                            <h6 class="text-center " style="color:black;">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- edit -->
<div class="modal fade bd-example-modal-lg" id="editModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="emp_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Employee Attendance</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form id="edit_employee_form">
                    @csrf
                    
                    <input type="hidden" name="emp_att_id" id="emp_att_id">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="fname">Employee Name<strong class="text-danger">*</strong></label>
                            <select name="emp_id" id="emp_id" class="form-control form-control-sm" required readonly>
                                <option value="">Please Select</option>
                                @foreach($emp as $list)
                                <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="fname">Clock In&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="time" class="form-control form-control-sm" id="edit_clockin" required name="clockin">
                        </div>
                        <div class="col-md-6">
                            <label for="fname">Clock Out&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="time" class="form-control form-control-sm" id="edit_clockout" required name="clockout">
                        </div>
                        <div class="col-md-6">
                            <label for="fname">Date&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="date" class="form-control form-control-sm" id="edit_date" required  name="date">
                        </div>
                        <div class="col-md-6">
                            <label for="fname">Attendance Status&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <select class="form-control form-control-sm" required id="att_status" name="att_status">
                                <option value="">Please Select</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Leave">Leave</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-sm" id="edit_emp_btn">Update Attendance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
    fetchallattendances();
    function fetchallattendances() {
    $.ajax({
        url: "{{route('fetchemployeeattendancelist')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_attendances').html(res);
            $('#fetch-employee').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
//delete
$(document).on('click', '.deleteicon', function(e) {
    e.preventDefault();
    $('#warningsound').trigger('play');
    let expid = $(this).attr('id');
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
                url: "{{route('empattendancedelete')}}",
                data: {
                    id: expid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Employee Attendance has been deleted successfully.',
                            'success'
                        )
                        fetchallattendances();
                    }
                }

            })
        }
    })
})
// edit 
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
            $('#emp_att_id').val(res.id);
            $('#emp_id').val(res.emp.empatt_emp_id);
            $('#edit_clockin').val(res.emp.empatt_clockin);
            $('#edit_clockout').val(res.emp.empatt_clockout);
            $('#edit_date').val(res.emp.empatt_date);
            $('#att_status').val(res.emp.empatt_att_status);
        }
    });
})
//update Salary data
$('#edit_employee_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_emp_btn').text('Updating...');
    $("#edit_emp_btn").prop('disabled', false);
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
        url: '{{route("updateempattendance")}}',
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
                    'Atendance has been Updated successfully',
                    'success'
                )
                fetchallattendances();
                $('#edit_emp_btn').text('Update Attendance');
                $("#edit_emp_btn").prop('disabled', false);
                $('#edit_employee_form')[0].reset();
                $('#editModal').modal('hide');
            }
            else{
                swal(
                    'Warning',
                    'Attenadance Already Added in Records for this Employee ',
                    'warning'
                )
            }

        }
    })
})
</script>
@endsection