@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Scholarship</h4>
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
                    <a href="#">Scholarship</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Scholarship</h4>
                            <!--  <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2">
                                <i class="fa fa-plus"></i>
                                New scholarship
                            </button> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="small text-danger">Field names with * are Mandatory</p>

                        <form method="POST" id="add_scholarship_form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6" id="">
                                    <label for="emp_name">University Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="uni_id" class="form-control form-control-sm" required id="uni_id">
                                        <option value="">Select University</option>
                                        @foreach($university as $list)
                                        <option value="{{$list->id}}">{{$list->uni_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6" id="div_schlr_name">
                                    <label for="emp_name">Scholarship Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="schlr_name" class="form-control form-control-sm"
                                        id="" required>
                                </div>
                                <div class="col-md-6" id="div_schlr_name">
                                    <label for="emp_name">Scholarship Type &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="schlr_type" class="form-control form-control-sm"
                                        id="" required>
                                </div>
                                <div class="col-md-6" id="div_schlr_name">
                                    <label for="emp_name">Scholarship Amount &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="schlr_amount" class="form-control form-control-sm"
                                        id="" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary" id="add_schlr_btn">
                                    Add scholarship</button>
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
//add scholarship
$('#add_scholarship_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_schlr_btn').text('Adding...');
    $("#add_schlr_btn").prop('disabled', false);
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
        url: "{{route('addscholarship')}}",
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
                    'scholarship record has been added successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#add_schlr_btn').text('Add scholarship');
                $("#add_schlr_btn").prop('disabled', false);
                $('#add_scholarship_form')[0].reset();

                /*  $('#addscholarshipModal').modal('hide'); */
            } else if (res.status === 404) {
                swal(
                    'Warning!',
                    'This scholarship already exist!',
                    'warning'
                )
                $("#add_schlr_btn").prop('disabled', false);
            }
        }
    })
})

function reset() {
    $("#add_scholarship_form")[0].reset();
}
</script>
@endsection