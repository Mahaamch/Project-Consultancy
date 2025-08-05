@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Country</h4>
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
                    <a href="#">Country</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Country</h4>
                            <!--  <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2">
                                <i class="fa fa-plus"></i>
                                New Country
                            </button> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="small text-danger">Field names with * are Mandatory</p>

                        <form method="POST" id="add_country_form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="emp_name">Country Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="con_name" class="form-control form-control-sm"
                                        id="" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary" id="add_con_btn">
                                    Add Country</button>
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
//add Country
$('#add_country_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_con_btn').text('Adding...');
    $("#add_con_btn").prop('disabled', false);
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
        url: "{{route('addcountry')}}",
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
                    'Country record has been added successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#add_con_btn').text('Add Country ');
                $("#add_con_btn").prop('disabled', false);
                $('#add_country_form')[0]
                    .reset();

                /*  $('#addCountryModal').modal('hide'); */
            } else if (res.status === 404) {
                swal(
                    'Warning!',
                    'This Country already exist!',
                    'warning'
                )
                $("#add_con_btn").prop('disabled', false);
            }
        }
    })
})
function reset() {
    $("#add_country_form")[0].reset();
}
</script>
@endsection