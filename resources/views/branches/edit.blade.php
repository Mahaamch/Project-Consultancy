@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Branch </h4>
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
                    <a href="#">Branch </a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Update Branch</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_branch_form">
                            @csrf
                            <div class="row">
                                <input type="hidden" name="branch_id" id="branch_id" value="{{$branch->id}}">

                                <div class="col-md-6">
                                    <label for="contact">Institute <strong class="text-danger">*</strong></label>
                                    <select name="uni_id" class="form-control form-control-sm uni-dd" required
                                        id="uni_id">
                                        <option value="">Please Select Institute</option>
                                        @foreach($uni as $list)
                                        <option value="{{ $list->id }}"
                                            {{ (isset($selecteduni) && $selecteduni->id == $list->id) ? 'selected' : '' }}>
                                            {{ $list->uni_name }}
                                        </option>

                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">Branch&nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text" name="branch_name" value="{{$branch->branch_name}}"
                                        class="form-control form-control-sm" id="branch_name" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-sm btn-primary ml-auto"
                                        id="edit_branch_btn">Update branch</button>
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
$('#edit_branch_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_branch_btn').text('Updating...');
    $("#edit_branch_btn").prop('disabled', false);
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
        url: "{{route('updatebranch')}}",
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
                    'branch record has been Updated successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#edit_branch_btn').text('Update country');
                $("#edit_branch_btn").prop('disabled', false);
                $('#edit_branch_form')[0].reset();
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This branch already exist!',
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
                $('.town-dd').html('<option value="">Select town</option>');
                $.each(result.town_id, function(key, value) {
                    $(".town-dd").append('<option value="' + value
                        .id + '">' + value.town_name + '</option>');
                });
            }
        });
    });
});
</script>
@endsection