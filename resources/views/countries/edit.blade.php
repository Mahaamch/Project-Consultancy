@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Country </h4>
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
                    <a href="#">Country </a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Country Detail</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_country_form">
                            @csrf
                            <div class="row">
                                <input type="hidden" name="country_id" id="country_id" value= "{{$con->id}}">
                                <label for="emp_name">Country Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="con_name" id="con_name" value="{{$con->con_name}}" class="form-control form-control-sm"
                                        id="" required>
                                </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-sm btn-primary ml-auto"
                                            id="edit_country_btn">Update Country</button>
                                    </div>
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
//edit country
$(document).on('click', '.editcountryicon', function(e) {
    e.preventDefault();
    let countryid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('countryedit')}}",
        data: {
            id: countryid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#country_id').val(res.id);
            $("#con_name").val(res.con_name);
        }
    });
})
//update country data
$('#edit_country_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_country_btn').text('Updating...');
    $("#edit_country_btn").prop('disabled', false);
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
        url: "{{route('updatecountry')}}",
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
                    'Country record has been Updated successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#edit_country_btn').text('Update country');
                $("#edit_country_btn").prop('disabled', false);
                $('#edit_country_form')[0].reset();
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This country already exist!',
                    'warning'
                )
            }
        }
    })
})
    
</script>
@endsection