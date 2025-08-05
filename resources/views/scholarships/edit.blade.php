@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Scholarship </h4>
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
                    <a href="#">Scholarship </a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Scholarship Detail</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_scholarship_form">
                            @csrf
                            <div class="row">
                                <input type="hidden" name="scholarship_id" id="scholarship_id"
                                    value="{{$scholarship->id}}">
                                <div class="col-md-6" id="">
                                    <label for="emp_name">University Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="uni_id" class="form-control form-control-sm" required id="uni_id">
                                        <option value="">Select University</option>
                                        @foreach($university as $list)
                                        <option value="{{ $list->id }}"
                                            {{ $list->id == $scholarship->schlr_uni_id ? 'selected' : '' }}>
                                            {{ $list->uni_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6" id="div_schlr_name">
                                    <label for="emp_name">Scholarship Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="schlr_name" id="schlr_name"
                                        class="form-control form-control-sm" value="{{$scholarship->schlr_name}}"
                                        required></input>
                                </div>
                                <div class="col-md-6" id="div_schlr_name">
                                    <label for="emp_name">Scholarship Type &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="schlr_type" id="schlr_type"
                                        class="form-control form-control-sm" value="{{$scholarship->schlr_type}}"
                                        required></input>
                                </div>
                                <div class="col-md-6" id="div_schlr_name">
                                    <label for="emp_name">Scholarship Amount &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="schlr_amount" id="schlr_amount"
                                        class="form-control form-control-sm" value="{{$scholarship->schlr_amount}}"
                                        required></input>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary ml-auto"
                                    id="edit_scholarship_btn">Update scholarship</button>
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
//update scholarship data
$('#edit_scholarship_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_scholarship_btn').text('Updating...');
    $("#edit_scholarship_btn").prop('disabled', false);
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
        url: "{{route('updatescholarship')}}",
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
                    'scholarship record has been Updated successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#edit_scholarship_btn').text('Update scholarship');
                $("#edit_scholarship_btn").prop('disabled', false);
                $('#edit_scholarship_form')[0].reset();
                $('#dveditPreview').html("");
                $('#editscholarshipModal').modal('hide');
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This scholarship already exist!',
                    'warning'
                )
            }
        }
    })
})
</script>
@endsection