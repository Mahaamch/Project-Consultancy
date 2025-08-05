@extends('layouts.master')
@section('content')
<style>
.progress-ring 
{
    width: 120px;
    /* Adjust the width to increase the size */
    height: 120px;
    /* Adjust the height to increase the size */
    position: relative;
}

.progress-circle 
{
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 8px solid rgba(0, 0, 0, 0.1);
    border-top-color: #333;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Employee Account</h4>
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
                    <a href="#">Employee Account</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div id="progressBar" style="display: none;">
                            <div class="d-flex justify-content-center align-items-center"
                                style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5); z-index: 9999;">
                                <div class="progress-ring">
                                    <div class="progress-circle"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row align-items-center">
                            <div class="form-group form-inline  col-md-4">
                                <h4 for="inlineinput" class="card-title ">Employee Account</h4>
                            </div>
                            <div class="col-md-8 ">
                                <button type="button" style="display: none;"
                                    class="btn btn-primary btn-sm float-right mx-2" data-toggle="modal"
                                    data-target="#empaddpayment">
                                    Add Payment
                                </button>
                                <button type="button" style="display: none;"
                                    class="btn btn-primary btn-sm float-right mx-2" data-toggle="modal"
                                    data-target="#empwithdraw">
                                    WithDraw Payment
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="container row">
                            <div class="col-md-4">
                                <b> From</b><input type="date" id="from" style="width: 100%;" name="d1"
                                    class="form-control form-control-sm" value="{{$mytime}}"
                                    onchange="fetchemppayment();" />
                            </div>
                            <div class="col-md-4">
                                <b> To</b> <input type="date" id="to" style="width: 100%;" name="d2"
                                    class="form-control form-control-sm" value="{{$mytime1}}"
                                    onchange="fetchemppayment();" />
                            </div>
                            <div class="col-md-4">
                                <b>Employee</b>
                                <select name="" id="employee" class="form-control form-control-sm search-dropdown"
                                    onchange="fetchemppayment();">
                                    <option value="">Please Select</option>
                                    @foreach($employees as $list)
                                    <option value="{{$list->id}}">{{$list->emp_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="tab-content mt-2 mb-3" id="pills-without-border-tabContent">
                            <div class="tab-pane fade show active" id="pills-home-nobd" role="tabpanel"
                                aria-labelledby="pills-home-tab-nobd">
                                <div class="table-responsive mt-2" id="empaccount">
                                    <h5 class="text-center text-secondary ">Select Employee to load the account details.
                                    </h5>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Payment -->
<div class="modal fade" id="empaddpayment" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Add Payment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="frm_emp_payment">
                    @csrf
                    <div class="mb-2">
                        <label for="customer">Employee &nbsp;<strong class="text-danger">*</strong></label><br>
                        <select name="emp_id" id="emp_pay_id" required class="form-control form-control-sm mb-2"
                            style="width:100%">
                            <option value="">Please Select Employee</option>
                            @foreach($employee as $list)
                            <option value="{{$list->id}}">{{$list->emp_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <label for="amount">Amount &nbsp;<strong class="text-danger">*</strong></label>
                    <input type="number" class="form-control form-control-sm mb-2" name="emp_withdrawl" required
                        id="amount">
                    <label for="date">Date &nbsp;<strong class="text-danger">*</strong></label>
                    <input type="date" class="form-control form-control-sm mb-2" name="emp_acc_date" required
                        value="{{$mytime}}" id="">
                    <label for="amount">Added By &nbsp;<strong class="text-danger">*</strong></label>
                    <input type="text" class="form-control form-control-sm mb-2" name="addedby" required>
                    <label for="amount">Note &nbsp;</label>
                    <textarea name="note" id="" cols="2" rows="2" class="form-control form-control-sm"></textarea>

                    <button class="btn btn-xs btn-primary pull-right mt-2" type="submit" id="addbtn">Add
                        Payment</button>
                </form>
            </div>

        </div>
    </div>
</div>
<!-- Withdraw Payment -->
<div class="modal fade" id="empwithdraw" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Withdraw Payment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset_form();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="frm_emp_withdraw">
                    @csrf
                    <div class="mb-2">
                        <label for="customer">Employee &nbsp;<strong class="text-danger">*</strong></label><br>
                        <select name="emp_id" id="emp_name_dd" required class="form-control form-control-sm mb-2"
                            style="width:100%">
                            <option value="">Please Select Employee</option>
                            @foreach($employee as $list)
                            <option value="{{$list->id}}">{{$list->emp_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <label for="amount">Amount &nbsp;<strong class="text-danger">*</strong></label>
                    <input type="number" class="form-control form-control-sm mb-2" name="emp_income" required
                        id="amount">
                    <label for="date">Date &nbsp;<strong class="text-danger">*</strong></label>
                    <input type="date" class="form-control form-control-sm mb-2" name="emp_acc_date" required
                        value="{{$mytime}}" id="">
                    <label for="amount">Added By &nbsp;<strong class="text-danger">*</strong></label>
                    <input type="text" class="form-control form-control-sm mb-2" name="addedby" required>
                    <label for="amount">Note &nbsp;</label>
                    <textarea name="note" id="" cols="2" rows="2" class="form-control form-control-sm"></textarea>

                    <button class="btn btn-xs btn-primary pull-right mt-2" type="submit" id="add_btn">Add
                        payment</button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
// fetchusers
fetchemppayment();

function fetchemppayment() {
    // Show progress bar
    $('#progressBar').show();
    $.ajax({
        url: "{{route('fetchemppayment')}}",
        method: 'get',
        data: {
            from: $('#from').val(),
            to: $('#to').val(),
            employee: $('#employee').val(),
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            // Hide progress bar
            $('#progressBar').hide();
            $('#empaccount').html(res);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false, // Disable sorting
            });
        }
    })
}


//add Payment
$('#frm_emp_payment').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $('#addbtn').text('Adding...');
    $("#addbtn").prop('disabled', true);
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
        url: '{{route("addpayment")}}',
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $(".progress-bar").width('0%');
        },
        success: function(res) {
            $(".progress-bar").width('0%');
            $('#successsound').trigger('play')
            swal(
                'Added!',
                'Payment has been added successfully',
                'success'
            )
            /* fetchallusers(); */
            $('#emp_pay_id').val('');
            $('#addbtn').text('Add Payment');
            $("#addbtn").prop('disabled', false);
            $('#frm_emp_payment')[0].reset();
            $('#empaddpayment').modal('hide');


        }

    })
})
//withdraw Payment
$('#frm_emp_withdraw').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $('#add_btn').text('Adding...');
    $("#add_btn").prop('disabled', true);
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
        url: '{{route("withdrawpayment")}}',
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $(".progress-bar").width('0%');
        },
        success: function(res) {
            $(".progress-bar").width('0%');
            $('#successsound').trigger('play')
            swal(
                'Added!',
                'Withdraw has been successfully',
                'success'
            )
            $('#emp_name_dd').val("");
            /* fetchallusers(); */
            $('#add_btn').text('Add Payment');
            $("#add_btn").prop('disabled', false);
            $('#frm_emp_withdraw')[0].reset();
            $('#empwithdraw').modal('hide');


        }

    })
})
/* $(document).ready(function() {
  $('#emp_pay_id').select2();
}); */
function reset() {
    $("#frm_emp_payment")[0].reset();
    $("#emp_pay_id").html('');
}

function reset_form() {
    $("#frm_emp_withdraw")[0].reset();
    $("#emp_name_dd").html('');
}
$(document).ready(function() {

    $('#employee_type').on('change', function() {
        var type = this.value;
        $("#employee").html('');
        $.ajax({
            url: "{{url('fetchtypebasedemployees')}}",
            type: "POST",
            data: {
                type: type,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('#employee').html(
                    '<option value="">Please select</option>');
                $.each(result.employees, function(key, value) {
                    $("#employee").append('<option value="' + value
                        .id + '">' + value.emp_name + '</option>');
                });
            }
        });
    });
});
$(document).ready(function() {
    $('#branch_id').on('change', function() {
        var id = this.value;
        $("#employee").html('');
        $.ajax({
            url: "{{url('fetchbranchwiseledgeremployees')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('#employee').html(
                    '<option value="">Please select</option>');
                $.each(result.employees, function(key, value) {
                    $("#employee").append('<option value="' + value
                        .id + '">' + value.emp_name + '</option>');
                });
            }
        });
    });
});
</script>
@endsection