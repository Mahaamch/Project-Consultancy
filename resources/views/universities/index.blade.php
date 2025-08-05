@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Institute</h4>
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
                    <a href="#">Institute</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #6E11B0">
                    <div class="card-header p-1 pl-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Institute</h4>
                            <!--  <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2">
                                <i class="fa fa-plus"></i>
                                New University
                            </button> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="small text-danger">Field names with * are Mandatory</p>

                        <form method="POST" id="add_University_form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="emp_name">Country &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="con_id" class="form-control form-control-sm con-dd" required
                                        id="con_name">
                                        <option value="">Select Country</option>
                                        @foreach($country as $list)
                                        <option value="{{$list->id}}">{{$list->con_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">State &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="state_id" class="form-control form-control-sm state-dd" required
                                        id="st_name">
                                        <option value="">Please Select Country First</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">City </label>
                                    <select name="city_id" class="form-control form-control-sm city-dd" id="ct_name">
                                        <option value="">Please Select State First</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emp_name">Town </label>
                                    <select name="town_id" class="form-control form-control-sm town-dd" id="town_name">
                                        <option value="">Please Select City First</option>
                                    </select>
                                </div>
                                <div class="col-md-6" id="div_uni_name">
                                    <label for="emp_name">Institute Name &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" autofocus name="uni_name" class="form-control form-control-sm"
                                        id="" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email">Institute Address&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" name="uni_address" class="form-control form-control-sm" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="contact">Ranking&nbsp;</label>
                                    <input type="text" name="uni_rank" class="form-control form-control-sm">
                                </div>

                                <!-- Checkbox -->
                                <div class="col-md-12 mt-3">
                                    <div class="form-check">
                                        <div class="col-md-12 mt-3">
                                            <label><input type="checkbox" id="haveCampus" name="haveCampus"> Have
                                                Campus?</label>
                                        </div>
                                    </div>

                                    <!-- Campus Field Container -->
                                    <div id="campusFields" class="row" style="display: none;">
                                        <!-- First row: input on left, button on right -->
                                        <div class="col-md-6 ">
                                            <label>Campus Name</label>
                                            <input type="text" name="branch_name[]"
                                                class="form-control form-control-sm campus-input">
                                        </div>
                                        <div class="col-md-6 mt-4 d-flex justify-content-end align-items-start">
                                            <button type="button" class="btn btn-sm btn-success" id="addCampusField">+
                                                Add
                                                More</button>
                                        </div>
                                    </div>
                                    <br>
                                    <br>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-sm btn-primary" id="add_uni_btn">
                                            Add Institute</button>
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
//add University
$('#add_University_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_uni_btn').text('Adding...');
    $("#add_uni_btn").prop('disabled', false);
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
        url: "{{route('addUniversity')}}",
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
                    'Institute record has been added successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#add_uni_btn').text('Add Institute');
                $("#add_uni_btn").prop('disabled', false);
                $('#add_University_form')[0].reset();

                /*  $('#addUniversityModal').modal('hide'); */
            } else if (res.status === 404) {
                swal(
                    'Warning!',
                    'This Institute already exist!',
                    'warning'
                )
                $("#add_uni_btn").prop('disabled', false);
            }
        }
    })
})
document.addEventListener("DOMContentLoaded", function() {
    toggleInput();
});

function toggleInput() {
    var janCoursesInput = document.getElementById("janCoursesInput");
    var yesRadio = document.getElementById("yesRadio");

    if (yesRadio.checked) {
        janCoursesInput.removeAttribute("readonly");
    } else {
        janCoursesInput.setAttribute("readonly", "readonly");
    }
}

function reset() {
    $("#add_University_form")[0].reset();
}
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
                $('.town-dd').html('<option value="">Select Town</option>');
                $.each(result.town_id, function(key, value) {
                    $(".town-dd").append('<option value="' + value
                        .id + '">' + value.town_name + '</option>');
                });
            }
        });
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('haveCampus');
    const campusFields = document.getElementById('campusFields');
    const addBtn = document.getElementById('addCampusField');

    checkbox.addEventListener('change', function() {
        if (this.checked) {
            campusFields.style.display = 'flex';
            setCampusRequired(true);
        } else {
            campusFields.style.display = 'none';
            // Remove additional rows
            document.querySelectorAll('.extra-campus-row').forEach(row => row.remove());
            // Clear first input
            const first = campusFields.querySelector('.campus-input');
            if (first) first.value = '';
            setCampusRequired(false);
        }
    });

    addBtn.addEventListener('click', function() {
        const row = document.createElement('div');
        row.className = 'row extra-campus-row w-100 mt-2';

        row.innerHTML = `
            <div class="col-md-6 mt-1">
                <label style="margin-left:12px;">Campus Name</label>
                <input type="text" name="branch_name[]" style="margin-left:12px;" class="form-control form-control-sm campus-input" required>
            </div>
            <div class="col-md-6 mt-4 d-flex justify-content-end">
                <button type="button" class="btn btn-sm btn-danger removeCampus">- Remove</button>
            </div>
        `;
        campusFields.appendChild(row);
    });

    campusFields.addEventListener('click', function(e) {
        if (e.target.classList.contains('removeCampus')) {
            e.target.closest('.extra-campus-row').remove();
        }
    });

    function setCampusRequired(status) {
        // IMPORTANT: Target ALL campus inputs, including first one!
        campusFields.querySelectorAll('.campus-input').forEach(input => {
            input.required = status;
        });
    }
});

</script>
@endsection