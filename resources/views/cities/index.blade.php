@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">City</h4>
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
                    <a href="#">City</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New City</h4>
                            <!--  <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2">
                                <i class="fa fa-plus"></i>
                                New city
                            </button> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="small text-danger">Field names with * are Mandatory</p>

                        <form method="POST" id="add_city_form">
                            @csrf
                            <div class="row">
                               <!--  <div class="col-md-6">
                                 <label for="emp_name">Country Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="con_id" class="form-control form-control-sm" required id="con_name">
                                        <option value="">Select Country</option>
                                        @foreach($country as $list)
                                        <option value="{{$list->id}}">{{$list->con_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">State Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="state_id" class="form-control form-control-sm" required id="st_name">
                                        <option value="">Select State</option>
                                        @foreach($state as $list)
                                        <option value="{{$list->id}}">{{$list->st_name}}</option>
                                        @endforeach
                                    </select>
                                    </div> -->
                                <div class="col-md-6">
                                    <label for="emp_name">Country Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                            <select name="con_id" class="form-control form-control-sm con-dd" required id="con_name">
                                        <option value="">Select Country</option>
                                        @foreach($country as $list)
                                        <option value="{{$list->id}}">{{$list->con_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">State Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="state_id" class="form-control form-control-sm state-dd" required id="st_name">
                                    <option value="">Please Select Country First</option>
                                </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">City Name &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text"  name="ct_name" class="form-control form-control-sm"
                                        id="" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary" id="add_city_btn">
                                    Add City</button>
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
//add city
$('#add_city_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_city_btn').text('Adding...');
    $("#add_city_btn").prop('disabled', false);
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
        url: "{{route('addcity')}}",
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
                    'City record has been added successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#add_city_btn').text('Add city ');
                $("#add_city_btn").prop('disabled', false);
                $('#add_city_form')[0]
                    .reset();

                /*  $('#addcityModal').modal('hide'); */
            } else if (res.status === 404) {
                swal(
                    'Warning!',
                    'This city already exist!',
                    'warning'
                )
                $("#add_city_btn").prop('disabled', false);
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

});

function reset() {
    $("#add_city_form")[0].reset();
}
</script>
@endsection