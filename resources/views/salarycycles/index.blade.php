@extends('layouts.master')
@section('content')

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Salary Cycle</h4>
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
                    <a href="#">Salary Cycle</a>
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
                                    data-toggle="modal" data-target="#addsalarycycleModal">
                                    Run Cycle
                                </button>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive mt-2" id="show_all_salarycyclelist">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="addsalarycycleModal" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Run Cycle</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" id="add_cycle_form">
                    @csrf
                    <div class="row">

                        
                        <div class="col-md-12">
                            <label for="">Year&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <select name="year" id="year" required class="form-control form-control-sm search-dropdown"
                                style="width:100%">
                                <option value="">Please select</option>
                                @foreach($years as $list)
                                <option value="{{$list->cal_year}}">{{$list->cal_year}}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-12">
                            <label for="">Month<span style="color:red">*</span></label>
                            <select required id="month" name="month" required class="form-control form-control-sm">
                                <option value="">Select Month</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-sm" id="add_cycle_btn">Run Cycle</button>
                    </div>
                </form>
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
        $("#year").html('');
        $.ajax({
            url: "{{url('fetchbranchwiseyear')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                $('#year').html('<option value="">Please select</option>');
                $.each(result.years, function(key, value) {
                    $("#year").append('<option value="' + value + '">' + value +
                        '</option>');
                });
            }
        });
    });
});
var yearSelect = document.getElementById('year');
var monthSelect = document.getElementById('month');

// Function to populate the month dropdown based on the selected year
function populateMonths() {
    var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October',
        'November', 'December'
    ];

    monthSelect.innerHTML = ''; // Clear existing options

    for (var i = 0; i < months.length; i++) {
        var option = document.createElement('option');
        option.value = months[i]; // Use month name as the option value
        option.text = months[i];
        monthSelect.appendChild(option);
    }
}

// Call the populateMonths function when the year select changes
yearSelect.addEventListener('change', populateMonths);

// Initial population of the month dropdown
populateMonths();

$(document).ready(function() {
    $("#add_cycle_form").on("submit", function(e) {
        e.preventDefault();
        $("#add_cycle_btn").prop('disabled', true);
        var data = new FormData(this);

        $.ajax({
            type: "POST",
            url: "{{ route('runsalarycycle') }}",
            data: data,

            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {
                 if (response.status === 400) {
                    $("#add_cycle_btn").prop('disabled', false);
                    swal(
                        'Warning',
                        'The Current Salary Cycle is already generated!',
                        'warning'
                    )
                    fetchsalarycalendar();

                } else if (response.status === 200) {

                    swal(
                        'Success',
                        'Salary cycle run successfully',
                        'success'
                    )
                    $("#addsalarycycleModal").modal('hide');
                    $('#add_cycle_form')[0].reset();
                    $("#branch_id").val('').trigger('change');
                    $("#year").val('').trigger('change');
                    fetchsalarycalendar();
                    location.reload();
                } else if (response.status === 302) {
                    $("#add_cycle_btn").prop('disabled', false);
                    swal(
                        'Warning',
                        'Please configure salary first!',
                        'warning'
                    )
                } else if (response.status === 401) {
                    $("#add_cycle_btn").prop('disabled', false);
                    swal(
                        'Warning',
                        'Please Select current month and year',
                        'warning'
                    )
                    fetchsalarycalendar();

                } else {
                    $("#add_cycle_btn").prop('disabled', false);

                    swal(
                        'Error',
                        'Something Wrong!',
                        'error'
                    )
                    fetchsalarycalendar();
                }
            },
            error: function(error) {
                $("#add_cycle_btn").prop('disabled', false);
                console.log(error)
                alert('Something went wrong, Please contact to development team');
            }
        });
    });
});
function reset()
{
    $('#add_cycle_form')[0].reset();
    $("#branch_id").val('').trigger('change');
    $("#year").val('').trigger('change');
}
fetchsalarycalendar();

function fetchsalarycalendar() {
    var branch_id = $('#branch_id').val();
    $.ajax({
        url: 'fetchsalarycalendar',
        method: 'get',
        data: {
            branch_id: branch_id,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {

            $('#show_all_salarycyclelist').html(res);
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