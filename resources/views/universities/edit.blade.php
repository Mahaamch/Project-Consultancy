@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Institute </h4>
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
                    <a href="#">Institute </a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Institute Detail</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="edit_university_form">
                            @csrf
                            <div class="row">
                                <input type="hidden" name="university_id" id="university_id"
                                    value="{{$university->id}}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="emp_name">Country&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <select name="con_id" class="form-control form-control-sm con-dd" required
                                            id="con_name">
                                            <option value="">Select Country</option>
                                            @foreach($country as $list)
                                            <option value="{{ $list->id }}"
                                                {{ $university->uni_con_id == $list->id ? 'selected' : '' }}>
                                                {{ $list->con_name }}
                                            </option>
                                            @endforeach
                                        </select>

                                    </div>
                                    <div class="col-md-6">
                                        <label for="emp_name">State &nbsp;<strong class="text-danger">*</strong></label>
                                        <select name="state_id" value="{{$university->uni_state_id}}"
                                            class="form-control form-control-sm state-dd" required id="st_name">
                                            <option value="">Please Select State</option>
                                            @foreach($selectedstate as $list)
                                            <option value="{{$list->id}}"
                                                {{ $university->uni_state_id == $list->id ? 'selected' : '' }}>
                                                {{$list->st_name}}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="emp_name">City </label>
                                        <select name="city_id" class="form-control form-control-sm city-dd"
                                            id="ct_name">
                                            <option value="">Please Select City</option>
                                            @foreach($selectedcity as $list)
                                            <option value="{{ $list->id }}"
                                                {{ $university->uni_city_id == $list->id ? 'selected' : '' }}>
                                                {{ $list->ct_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="emp_name">Town </label>
                                        <select name="town_id" class="form-control form-control-sm town-dd"
                                            id="town_name">
                                            <option value="">Please Select Town</option>
                                            @foreach($selectedtown as $list)
                                            <option value="{{ $list->id }}"
                                                {{ $university->uni_town_id == $list->id ? 'selected' : '' }}>
                                                {{ $list->town_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6" id="div_uni_name">
                                        <label for="emp_name">Institute Name &nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <input type="text" autofocus name="uni_name" id="uni_name"
                                            class="form-control form-control-sm" value="{{$university->uni_name}}"
                                            required></input>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email">Institute Address&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <input type="text" name="uni_address" value="{{$university->uni_address}}"
                                            id="uni_address" class="form-control form-control-sm" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="contact">Ranking&nbsp;</label>
                                        <input type="text" name="uni_rank" value="{{$university->uni_rank}}"
                                            id="uni_rank" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <label>
                                            <input type="checkbox" id="haveCampusCheckbox" name="haveCampus" value="on"
                                                {{ $university->uni_haveCampus == 'on' ? 'checked' : '' }}> Have Branch
                                            Campuses
                                        </label>
                                    </div>

                                    <div id="branchCampusesContainer" class="col-md-12 mt-2" style="display: none;">
                                        <label>Branch Campuses</label>
                                        <div id="branchFields">
                                            @php
                                            $campuses = json_decode($university->uni_branch_camp, true);
                                            @endphp

                                            @if(!empty($campuses))
                                            @foreach($campuses as $campus)
                                            <div class="input-group mb-2 branch-input-row">
                                                <input type="text" name="branch_name[]"
                                                    class="form-control form-control-sm" value="{{ $campus }}">
                                                <div class="input-group-append">
                                                    <button type="button"
                                                        class="btn btn-danger btn-sm remove-branch">Remove</button>
                                                </div>
                                            </div>
                                            @endforeach
                                            @endif
                                        </div>

                                        <button type="button" id="addBranchBtn" class="btn btn-sm btn-success mt-2">Add
                                            Campus</button>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-sm btn-primary ml-auto"
                                            id="edit_university_btn">Update Institute</button>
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
//edit university
$(document).on('click', '.edituniversityicon', function(e) {
    e.preventDefault();
    let universityid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('universityedit')}}",
        data: {
            id: universityid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#university_id').val(res.id);
            $("#uni_name").val(res.uni_name);
            $("#uni_address").val(res.uni_address);
            $("#uni_rej_points").val(res.uni_rej_points);
            $("#uni_main_camp").val(res.uni_main_camp);
            $("#uni_branch_camp").val(res.uni_branch_camp);
            $("#uni_rank").val(res.uni_rank);
            $("#uni_agent_portal").val(res.uni_agent_portal);
            $("#uni_def_process").val(res.uni_def_process);
            $("#noPgDeg").val(res.uni_pg_deg);
            $("#yesPgDeg").val(res.uni_pg_deg);
            $("#noRadio").val(res.uni_intake);
            $("#yesRadio").val(res.uni_intake);
            $("#noCompExp").val(res.uni_comp_exp);
            $("#yesCompExp").val(res.uni_comp_exp);
        }
    });
})
//update university data
$('#edit_university_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_university_btn').text('Updating...');
    $("#edit_university_btn").prop('disabled', false);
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
        url: "{{route('updateuniversity')}}",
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
                    'Institute record has been Updated successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#edit_university_btn').text('Update Institute');
                $("#edit_university_btn").prop('disabled', false);
                $('#edit_university_form')[0].reset();
                $('#dveditPreview').html("");
                $('#edituniversityModal').modal('hide');
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This Institute already exist!',
                    'warning'
                )
            }
        }
    })
})

function toggleInput() {
    var janCoursesInput = document.getElementById("janCoursesInput");
    var yesRadio = document.getElementById("yesRadio");

    if (yesRadio.checked) {
        janCoursesInput.removeAttribute("readonly");
    } else {
        janCoursesInput.setAttribute("readonly", "readonly");
    }
}

// Call the function initially to set the initial state
window.onload = toggleInput;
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
                $('.town-dd').html('<option value="">Select town</option>');
                $.each(result.town_id, function(key, value) {
                    $(".town-dd").append('<option value="' + value
                        .id + '">' + value.town_name + '</option>');
                });
            }
        });
    });
});
document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('haveCampusCheckbox');
    const container = document.getElementById('branchCampusesContainer');
    const addBtn = document.getElementById('addBranchBtn');
    const branchFields = document.getElementById('branchFields');

    // Initial check
    if (checkbox.checked) {
        container.style.display = 'block';
        // Mark existing fields required if any
        setBranchFieldsRequired(true);
    }

    // Toggle container
    checkbox.addEventListener('change', function () {
        container.style.display = this.checked ? 'block' : 'none';
        setBranchFieldsRequired(this.checked);
    });

    // Add new input
    addBtn.addEventListener('click', function () {
        const div = document.createElement('div');
        div.className = 'input-group mb-2 branch-input-row';
        div.innerHTML = `
            <input type="text" name="branch_name[]" class="form-control form-control-sm" placeholder="Enter branch campus name" ${checkbox.checked ? 'required' : ''}>
            <div class="input-group-append">
                <button type="button" class="btn btn-danger btn-sm remove-branch">Remove</button>
            </div>
        `;
        branchFields.appendChild(div);
    });

    // Remove input field
    branchFields.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-branch')) {
            e.target.closest('.branch-input-row').remove();
        }
    });

    function setBranchFieldsRequired(isRequired) {
        const inputs = branchFields.querySelectorAll('input[name="branch_name[]"]');
        inputs.forEach(input => {
            if (isRequired) {
                input.setAttribute('required', 'required');
            } else {
                input.removeAttribute('required');
            }
        });
    }
});


</script>
@endsection