@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">State </h4>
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
                    <a href="#">State </a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">State Update</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_state_form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="emp_name">Country Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="con_id" class="form-control form-control-sm" required id="con_name">
                                        <option value="">Select Country</option>
                                        @foreach($country as $list)
                                         <option value="{{$list->id}}" {{ $state->st_con_id == $list->id ? 'selected' : '' }}>{{$list->con_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="hidden" name="state_id" id="state_id" value="{{$state->id}}">
                                    <label for="emp_name">State Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="st_name" id="st_name" value="{{$state->st_name}}"
                                        class="form-control form-control-sm" id="" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-sm btn-primary ml-auto"
                                        id="edit_state_btn">Update State</button>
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
$('#edit_state_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_state_btn').text('Updating...');
    $("#edit_state_btn").prop('disabled', false);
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
        url: "{{route('updatestate')}}",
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
                    'State record has been Updated successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#edit_state_btn').text('Update country');
                $("#edit_state_btn").prop('disabled', false);
                $('#edit_state_form')[0].reset();
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This State already exist!',
                    'warning'
                )
            }
        }
    })
})
</script>
@endsection