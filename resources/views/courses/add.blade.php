@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Course</h4>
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
                    <a href="#">Course</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Course</h4>
                            <!--  <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2">
                                <i class="fa fa-plus"></i>
                                New Course
                            </button> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="small text-danger">Field names with * are Mandatory</p>

                        <form method="POST" id="add_Course_form">
                            @csrf
                            <div class="row">
                                {{-- University Name --}}
                                <div class="col-md-6">
                                    <label for="uni_id">University Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="uni_id" class="form-control form-control-sm" required id="uni_id">
                                        <option value="">Select University</option>
                                        @foreach($university as $list)
                                        <option value="{{$list->id}}">{{$list->uni_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                {{-- Degree --}}
                                <div class="col-md-6">
                                    <label for="degree">Degree Type&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="type_name" id="type_name" class="form-control form-control-sm"
                                        required>
                                        <option value="">Select Degree Type</option>
                                        @foreach($type as $data)
                                        <option value="{{$data->id}}">{{$data->type_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="degree">Degree Level&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="crs_deg" id="degree" class="form-control form-control-sm" required>
                                        <option value="">Please Select Degree Level</option>
                                        @foreach($level as $data)
                                        <option value="{{$data->id}}">{{$data->deglvl_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                {{-- Course Name --}}
                                <div class="col-md-6 ">
                                    <label for="crs_name">Course Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" name="crs_name" class="form-control form-control-sm" required>
                                </div>
                                {{-- Duration --}}
                                <div class="col-md-6 mt-2">
                                    <label for="duration">Duration &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text" name="crs_duration" id="duration"
                                        class="form-control form-control-sm" required>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label for="course_fee">Course Fee &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" name="crs_fee" id="crs_fee" class="form-control form-control-sm"
                                        required oninput="validateFee(this)">
                                </div>

                                {{-- Intake --}}
                                <!-- <div class="col-md-6 mt-2">
                                    <label for="intake">Intake &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="crs_intake" id="intake" class="form-control form-control-sm" required>
                                        <option value="">Select Intake</option>
                                        @foreach($intake as $list)
                                        <option value="{{$list->id}}">{{$list->intake_name}}</option>
                                        @endforeach
                                    </select>
                                </div> -->


                                {{-- Topup (only for UG) --}}
                                <div class="col-md-6 mt-2" id="topup_field" style="display: none;">
                                    <label for="topup">Topup &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="text" name="crs_topup" id="topup" class="form-control form-control-sm">
                                </div>

                                {{-- Foundation (only for UG) --}}
                                <div class="col-md-6 mt-2" id="foundation_field" style="display: none;">
                                    <label for="foundation">Foundation &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" name="crs_foundation" id="foundation"
                                        class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="modal-footer mt-3">
                                <button type="submit" class="btn btn-sm btn-primary" id="add_deg_btn">Add
                                    Course</button>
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
//add Course
$('#add_Course_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_deg_btn').text('Adding...');
    $("#add_deg_btn").prop('disabled', false);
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
        url: "{{route('addcourse')}}",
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
                    'Course record has been added successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#add_deg_btn').text('Add Course');
                $("#add_deg_btn").prop('disabled', false);
                $('#add_Course_form')[0].reset();

                /*  $('#addCourseModal').modal('hide'); */
            } else if (res.status === 404) {
                swal(
                    'Warning!',
                    'This Course already exist!',
                    'warning'
                )
                $("#add_deg_btn").prop('disabled', false);
            }
        }
    })
})

function reset() {
    $("#add_Course_form")[0].reset();
}

/* document.addEventListener('DOMContentLoaded', function () {
    const degree = document.getElementById('degree');
    const topup = document.getElementById('topup_field');
    const foundation = document.getElementById('foundation_field');

    const showForValues = ['UG', 'Bachelor', 'Bachelors', 'undergraduate', 'undergraduates'];

    function checkDegreeValue() {
        const selectedText = degree.options[degree.selectedIndex].text.toLowerCase().trim();

        if (showForValues.includes(selectedText)) {
            topup.style.display = 'block';
            foundation.style.display = 'block';
        } else {
            topup.style.display = 'none';
            foundation.style.display = 'none';
            document.getElementById('topup').value = '';
            document.getElementById('foundation').value = '';
        }
    }

    // Initial check on page load
    checkDegreeValue();

    // On change
    degree.addEventListener('change', checkDegreeValue);
});
 */

function validateFee(input) {
    let value = input.value;

    // Allow only digits and single dot
    value = value.replace(/[^0-9.]/g, '');

    // Only one dot allowed
    const firstDotIndex = value.indexOf('.');
    if (firstDotIndex !== -1) {
        // Remove all extra dots
        const beforeDot = value.slice(0, firstDotIndex);
        const afterDot = value.slice(firstDotIndex + 1).replace(/\./g, '');
        value = beforeDot + '.' + afterDot;
    }

    // Now split and apply length restrictions
    const parts = value.split('.');
    const beforeDecimal = parts[0].slice(0, 11);
    const afterDecimal = parts[1] ? parts[1].slice(0, 2) : '';

    input.value = afterDecimal !== '' ? beforeDecimal + '.' + afterDecimal : beforeDecimal;
}
</script>
@endsection