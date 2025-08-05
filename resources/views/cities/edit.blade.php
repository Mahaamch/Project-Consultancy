@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">City </h4>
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
                    <a href="#">City </a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Update City</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_city_form">
                            @csrf
                            <div class="row">
                            <input type="hidden" name="city_id" id="city_id" value= "{{$city->id}}">
                                <div class="col-md-6">
                                    <label for="emp_name">Country&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="con_id" class="form-control form-control-sm con-dd" required
                                        id="con_name">
                                        <option value="">Select Country</option>
                                        @foreach($country as $list)
                                        <option value="{{$list->id}}" {{ $city->ct_con_id == $list->id ? 'selected' : '' }}>{{$list->con_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">State &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="state_id" value="{{$city->ct_state_id}}" class="form-control form-control-sm state-dd" required
                                        id="st_name">
                                        <option value="">Please Select State</option>
                                        @foreach($selectedstate as $list)
                                        <option value="{{$list->id}}" {{ $city->ct_state_id == $list->id ? 'selected' : '' }}>{{$list->st_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">City&nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text" name="ct_name"  value="{{$city->ct_name}}" class="form-control form-control-sm" id="ct_name"
                                        required>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-sm btn-primary ml-auto"
                                        id="edit_city_btn">Update City</button>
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
$('#edit_city_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_city_btn').text('Updating...');
    $("#edit_city_btn").prop('disabled', false);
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
        url: "{{route('updatecity')}}",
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
                    'City record has been Updated successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#edit_city_btn').text('Update country');
                $("#edit_city_btn").prop('disabled', false);
                $('#edit_city_form')[0].reset();
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This City already exist!',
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
                    $(".state-dd").append('<option value="' + value.id + '">' + value.st_name + '</option>');
                });
            }
        });
    });
});
</script>
@endsection