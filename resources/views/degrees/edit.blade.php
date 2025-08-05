@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Degree </h4>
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
                    <a href="#">Degree </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Degree Detail</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_degree_form">
                            @csrf
                            <div class="row">
                                <input type="hidden" name="degree_id" id="degree_id" value="{{$degree->id}}">
                                <div class="col-md-6">
                                    <label for="degree">Degree Level&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="deg_lvl" id="degree" class="form-control form-control-sm deg-dd"
                                        required>
                                        <option value="">Select Degree Level</option>
                                        @foreach($level as $list)
                                        <option value="{{ $list->id }}"
                                            {{ isset($degree) && $list->id == $degree->deg_deglvl_id ? 'selected' : '' }}>
                                            {{ $list->deglvl_name }}
                                        </option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="col-md-6" id="div_deg_name">
                                    <label for="emp_name">Degree Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="deg_name" id="deg_name"
                                        class="form-control form-control-sm" value="{{$degree->deg_name}}"
                                        required></input>

                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary ml-auto" id="edit_degree_btn">Update
                                    Degree</button>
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
//update degree data
$('#edit_degree_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_degree_btn').text('Updating...');
    $("#edit_degree_btn").prop('disabled', false);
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
        url: "{{route('updatedegree')}}",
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
                    'Degree has been Updated successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#edit_degree_btn').text('Update degree');
                $("#edit_degree_btn").prop('disabled', false);
                $('#edit_degree_form')[0].reset();
                $('#dveditPreview').html("");
                $('#editdegreeModal').modal('hide');
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This degree already exist!',
                    'warning'
                )
            }
        }
    })
})
</script>
@endsection