@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Town </h4>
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
                    <a href="#">Town </a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Update Town</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_town_form">
                            @csrf
                            <div class="row">
                            <input type="hidden" name="town_id" id="town_id" value= "{{$town->id}}">
                                <div class="col-md-6">
                                    <label for="emp_name">Country&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="con_id" class="form-control form-control-sm con-dd" required
                                        id="con_name">
                                        <option value="">Select Country</option>
                                        @foreach($country as $list)
                                        <option value="{{$list->id}}" {{ $town->town_con_id == $list->id ? 'selected' : '' }}>{{$list->con_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">State &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="state_id" value="{{$town->state_id}}" class="form-control form-control-sm state-dd" required
                                        id="st_name">
                                        <option value="">Please Select State</option>
                                        @foreach($selectedstate as $list)
                                        <option value="{{$list->id}}" {{ $town->town_state_id == $list->id ? 'selected' : '' }}>{{$list->st_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">City &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="city_id" value="{{$town->city_id}}" class="form-control form-control-sm city-dd" required
                                        id="ct_name">
                                        <option value="">Please Select City</option>
                                        @foreach($selectedcity as $list)
                                        <option value="{{$list->id}}" {{ $town->town_city_id == $list->id ? 'selected' : '' }}>{{$list->ct_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">Town&nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text" name="town_name"  value="{{$town->town_name}}" class="form-control form-control-sm" id="town_name"
                                        required>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-sm btn-primary ml-auto"
                                        id="edit_town_btn">Update Town</button>
                                </div>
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
//update country data
$('#edit_town_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_town_btn').text('Updating...');
    $("#edit_town_btn").prop('disabled', false);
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
        url: "{{route('updatetown')}}",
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
                    'Town record has been Updated successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#edit_town_btn').text('Update country');
                $("#edit_town_btn").prop('disabled', false);
                $('#edit_town_form')[0].reset();
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This town already exist!',
                    'warning'
                )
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

});

</script>
@endsection