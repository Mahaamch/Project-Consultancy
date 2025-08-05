@php
$showExtraFields = in_array(strtolower($Course->crs_deg), ['ug', 'bachelor', 'bachelors', 'undergraduate',
'undergraduates']);
@endphp

@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Course </h4>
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
                    <a href="#">Course </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Course Detail</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_Course_form">
                            @csrf
                            <div class="row">
                                {{-- Hidden Course ID --}}
                                <input type="hidden" name="Course_id" id="Course_id" value="{{ $Course->id }}">

                                {{-- University Name --}}
                                <div class="col-md-6">
                                    <label for="uni_id">University Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="uni_id" class="form-control form-control-sm" required id="uni_id">
                                        <option value="">Select University</option>
                                        @foreach($university as $list)
                                        <option value="{{ $list->id }}"
                                            {{ $list->id == $Course->crs_uni_id ? 'selected' : '' }}>
                                            {{ $list->uni_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Degree --}}
                                <div class="col-md-6">
                                    <label for="degree">Degree Type&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="type_name" id="type_name" class="form-control form-control-sm"
                                        required>
                                        <option value="">Select Degree Type</option>
                                        @foreach($type as $data)
                                        <option value="{{ $data->id }}"
                                            {{ $data->id == $Course->crs_type_id ? 'selected' : '' }}>
                                            {{ $data->type_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="degree">Degree &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="crs_deg" id="degree" class="form-control form-control-sm" required>
                                        <option value="">Select Degree</option>
                                        @foreach($level as $data)
                                        <option value="{{ $data->id }}"
                                            {{ $data->id == $Course->crs_deglvl_id ? 'selected' : '' }}>
                                            {{ $data->deglvl_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="crs_name">Course Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" name="crs_name" id="crs_name"
                                        class="form-control form-control-sm" value="{{ $Course->crs_name }}" required>
                                </div>

                                {{-- Duration --}}
                                <div class="col-md-6 mt-2">
                                    <label for="duration">Duration &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text" name="crs_duration" id="duration"
                                        class="form-control form-control-sm" value="{{ $Course->crs_duration }}"
                                        required>
                                </div>

                                {{-- Course Fee --}}
                                <div class="col-md-6 mt-2">
                                    <label for="course_fee">Course Fee &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="number" name="crs_fee" id="course_fee"
                                        class="form-control form-control-sm" value="{{ $Course->crs_fee }}" required>
                                </div>

                                <!--  {{-- Intake --}}
                                <div class="col-md-6 mt-2">
                                    <label for="intake">Intake &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="crs_intake" id="intake" class="form-control form-control-sm" required>
                                        <option value="">Select Intake</option>
                                        @foreach($intake as $list)
                                        <option value="{{ $list->id }}"
                                            {{ $list->id == $Course->crs_intake_id ? 'selected' : '' }}>
                                            {{ $list->intake_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div> -->
                                {{-- Topup (only for UG) --}}


                                <div class="col-md-6 mt-2" id="topup_field"
                                    style="{{ $showExtraFields ? '' : 'display: none;' }}">
                                    <label for="topup">Topup &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text" name="crs_topup" id="topup" class="form-control form-control-sm"
                                        value="{{ $Course->crs_topup }}">
                                </div>

                                <div class="col-md-6 mt-2" id="foundation_field"
                                    style="{{ $showExtraFields ? '' : 'display: none;' }}">
                                    <label for="foundation">Foundation &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" name="crs_foundation" id="foundation"
                                        class="form-control form-control-sm" value="{{ $Course->crs_foundation }}">
                                </div>

                                <div class="modal-footer mt-3">
                                    <button type="submit" class="btn btn-sm btn-primary ml-auto"
                                        id="edit_Course_btn">Update
                                        Course</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
    @section('Scripts')
    <script>
    $('#edit_Course_form').submit(function(e) {
        e.preventDefault();

        const fd = new FormData(this);

        // Disable the button and show updating text
        $('#edit_Course_btn').text('Updating...');
        $("#edit_Course_btn").prop('disabled', true);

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
            url: "{{ route('updatecourse') }}",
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
                    $('#successsound').trigger('play');
                    swal('Updated!', 'Course has been Updated successfully', 'success');

                    // Hide modal and reset form before redirect
                    $('#edit_Course_form')[0].reset();
                    $('#dveditPreview').html("");
                    $('#editCourseModal').modal('hide');

                    $('#edit_Course_btn').text('Update Course');
                    $("#edit_Course_btn").prop('disabled', false);

                    // Redirect after short delay
                    setTimeout(function() {
                        window.location.href = res.url;
                    }, 1500); // Optional delay
                } else if (res.status === 202) {
                    swal('Warning!', 'This Course already exists!', 'warning');
                    $('#edit_Course_btn').text('Update Course');
                    $("#edit_Course_btn").prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", error);
                swal('Error!', 'Something went wrong. Please try again.', 'error');
                $('#edit_Course_btn').text('Update Course');
                $("#edit_Course_btn").prop('disabled', false);
            }
        });
    });
    </script>
    @endsection