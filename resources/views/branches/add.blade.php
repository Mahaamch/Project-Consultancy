@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Branch</h4>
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
                    <a href="#">Branch</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Branch</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="small text-danger">Field names with * are Mandatory</p>

                        <form method="POST" id="add_branch_form">
                            @csrf
                            <div class="row">
                                <!-- <div class="col-md-6">
                                    <label for="emp_name">Country  &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                            <select name="con_id" class="form-control form-control-sm con-dd" required id="con_name">
                                        <option value="">Select Country</option>
                                        @foreach($country as $list)
                                        <option value="{{$list->id}}">{{$list->con_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">State &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="state_id" class="form-control form-control-sm state-dd" required id="st_name">
                                    <option value="">Please Select Country First</option>
                                </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">City </label>
                                    <select name="city_id" class="form-control form-control-sm city-dd"  id="ct_name">
                                    <option value="">Please Select State First</option>
                                </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">Town </label>
                                    <select name="town_id" class="form-control form-control-sm town-dd"  id="town_name">
                                    <option value="">Please Select City First</option>
                                </select>
                                </div> -->
                                <div class="col-md-6">
                                    <label>Institute<span
                                            style="color:red">*</span></label>
                                    <select class="form-control" style="height: 30px; font-size:12px; width: 97%;"
                                        name="uni_id" id="uni_id">
                                        <option value="">Select Institute</option>
                                            @foreach($uni as $list)
                                            <option value="{{$list->id}}">{{$list->uni_name}}</option>
                                            @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">Branch &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text"  name="branch_name" class="form-control form-control-sm"
                                        id="" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary" id="add_branch_btn">
                                    Add Branch</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
//add branch
$('#add_branch_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_branch_btn').text('Adding...');
    $("#add_branch_btn").prop('disabled', false);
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
        url: "{{route('addbranches')}}",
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
                swal(
                    'Added!',
                    'Branch record has been added successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#add_branch_btn').text('Add branch ');
                $("#add_branch_btn").prop('disabled', false);
                $('#add_branch_form')[0].reset();

                /*  $('#addbranchModal').modal('hide'); */
            } else if (res.status === 404) {
                swal(
                    'Warning!',
                    'This branch already exist!',
                    'warning'
                )
                $("#add_branch_btn").prop('disabled', false);
            }
        }
    })
})
$(document).ready(function() {
    $('.con-dd').on('change', function() {
        var idCountry = this.value;
        $(".state-dd").html('');
        $.ajax({
            url: "{{url('fetchstates')}}",
            type: "POST",
            data: {
                con_id: idCountry,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.state-dd').html('<option value="">Select State</option>');
                $.each(result.state_id, function(key, value) {
                    $(".state-dd").append('<option value="' + value
                        .id + '">' + value.st_name + '</option>');
                });
            }
        });
    });
    $('.state-dd').on('change', function() {
        var idCountry = this.value;
        $(".city-dd").html('');
        $.ajax({
            url: "{{url('fetchcitiesdd')}}",
            type: "POST",
            data: {
                state_id: idCountry,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.city-dd').html('<option value="">Select City</option>');
                $.each(result.city_id, function(key, value) {
                    $(".city-dd").append('<option value="' + value
                        .id + '">' + value.ct_name + '</option>');
                });
            }
        });
    }); 
    $('.city-dd').on('change', function() {
        var idCountry = this.value;
        $(".town-dd").html('');
        $.ajax({
            url: "{{url('fetchtowndd')}}",
            type: "POST",
            data: {
                city_id: idCountry,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.town-dd').html('<option value="">Select Town</option>');
                $.each(result.town_id, function(key, value) {
                    $(".town-dd").append('<option value="' + value
                        .id + '">' + value.town_name + '</option>');
                });
            }
        });
    }); 
});

function reset() {
    $("#add_branch_form")[0].reset();
}
</script>
@endsection