@extends('layouts.master')
@section('content')
<style>
.select2-container {
    width: 100% !important;
}

.select2-container .select2-selection {
    border: 1px solid #000000;
}

#intake + .select2-container .select2-selection {
    border: 1px solid #000000;
}
#con_name + .select2-container .select2-selection {
    border: 1px solid #000000;
}

#uni_main_camp + .select2-container .select2-selection {
    border: 1px solid #000000;
}

#crs_name + .select2-container .select2-selection {
    border: 1px solid #000000;
}

</style>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container" style="margin-top:7%;">
    <form id="candform" novalidate>
        @csrf
        <input type="hidden" id="form_id" name="form_id">

        <!-- Section 1: Student Personal Info -->
        <div class="card">
            <div class="card-header text-white" style="background-color: #00BFFF;">Student Personal Info</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 field">
                        <label style="font-size:14px;" class="fieldlabels">Full Name<span
                                style="color:red">*</span></label>
                        <input type="text" style="border-color: #000000;" class="form-control form-control-sm txtOnly" maxlength="254" name="cand_name"
                            required>
                        <!-- <p id="errorMessage" style="color: red; font-size: 12px; display: none;">
                                                Please fill this field</p> -->
                    </div>
                    <div class="col-md-4 field">
                        <label style="font-size:14px;" class="fieldlabels">Gender <span
                                style="color:red">*</span></label>
                        <select class="form-control form-control-sm" style="border-color: #000000;" name="cand_gender" id="ddgender" required>
                            <option value="">Select Gender</option>
                            @foreach($gender as $data)
                            <option value="{{$data->id}}">{{$data->gender_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 field">
                        <label style="font-size:14px;" class="fieldlabels">Student Picture</label>
                        <input style="height: 30px;font-size:12px;width: 97%;padding:2px" type="file"
                            class="form-control form-control-sm" style="border-color: #000000;" name="cand_pic" id="picture20">
                    </div>
                    <div class="col-md-2 field">
                        <div id="dvPreview" class="avatar avatar-xl">
                            </div>
                    </div>
                    <div class="col-md-4 field">
                        <label style="font-size:14px;" class="fieldlabels">Date of
                            Birth <span style="color:red">*</span></label>
                        <input type="date" required class="form-control form-control-sm datepicker"
                            onchange="calculateAge(this);" style="border-color: #000000;" name="cand_dob">
                    </div>
                    <div class="col-md-4 field">
                        <label style="font-size:14px;" class="fieldlabels">Age</label>
                        <input type="number" min="1" id="age" style="border-color: #000000;" class="form-control form-control-sm" name="cand_age"
                            value="0" readonly>
                    </div>
                    <div class="col-md-4 field">
                        <label style="font-size:14px;" class="fieldlabels">Marital Status<span
                                style="color:red">*</span></label>
                        <select class="form-control form-control-sm" style="border-color: #000000;" name="cand_marital" id="maritalStatus" required>
                            <option value="">Please Select Marital Status</option>
                            @foreach($marital as $data)
                            <option value="{{$data->id}}">{{$data->marital_name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-check-label" for="dependentCheckbox">
                            To Take Dependents Along
                            <span class="text-danger">(If married)</span>
                        </label>
                        <input type="number" disabled class="form-control form-control-sm" id="dependentsInput"
                            name="cand_take_dep" min="1" max="9" style="border-color: #000000;" oninput="validateDependents(this)">
                    </div>
                    <div class="col-md-4 field">
                        <label class="fieldlabels">National ID</label>
                        <input type="text" class="form-control form-control-sm" style="border-color: #000000;" name="cand_bform" maxlength="15"
                            oninput="this.value = this.value.replace(/\D/g, '').slice(0, 15);">
                    </div>
                    <div class="col-md-4 field">
                        <label class="fieldlabels">Passport No.<span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="cand_passport" id="cand_passport"style="border-color: #000000;"
                            maxlength="9"  required>
                        <small id="passport-error" class="text-danger" style="display:none;">Maximum 9 alphanumeric
                            required</small>
                    </div>

                    <div class="col-md-4 field">
                        <label style="font-size:14px;" class="fieldlabels">Home
                            Address</label>
                        <input type="text" name="cand_address" style="border-color: #000000;" class="form-control form-control-sm" maxlength="254">
                    </div>
                    <div class="col-md-4 field">
                        <label for="phone">Mobile<span style="color:red">*</span></label>
                        <input type="tel" id="phone" class="form-control form-control-sm" name="cand_mobile" style="border-color: #000000;" required />
                        <span id="phone-error" style="color: red; display: none;">Invalid
                            phone number</span>
                    </div>
                    <div class="col-md-4 field">
                        <label style="font-size:14px;" class="fieldlabels"> Email</label>
                        <input type="email" name="cand_email" id="txt__email" class="form-control form-control-sm" style="border-color: #000000;">
                        <span id="error_email" style="display:none;color:red;">Enter a valid
                            email</span>
                    </div>
                    <!-- -->
                </div>
            </div>
            <!-- Accordion Sections (2 to 7) -->
            <div class="accordion" id="formSections">
                <!-- Section 2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed  text-white" style="background-color: #00BFFF;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                            aria-controls="collapseTwo">
                            Academic Info
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div id="degree-container">

                                <!-- Initial Degree Block -->
                                <div class="degree-block">
                                    <div class="row">
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Degree Level <span
                                                    style="color:red">*</span></label>
                                            <select style="height: 30px; font-size:12px; width: 97%;border-color: #000000;"
                                                name="deg_previous[]" class="form-control form-control-sm" required>
                                                <option value="">Select Degree Level</option>
                                                <option value="Matric">Matric</option>
                                                <option value="Intermediate">Intermediate</option>
                                                <option value="Diploma">Diploma</option>
                                                <option value="Bachelors">Bachelors</option>
                                                <option value="Masters">Masters</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Degree Name<span
                                                    style="color:red">*</span></label>
                                            <input type="text" name="deg_crs[]" style="border-color: #000000;"
                                                class="form-control form-control-sm txtOnly" maxlength="254" required>
                                        </div>

                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Institute</label>
                                            <input type="text" name="deg_institute[]"
                                                class="form-control form-control-sm txtOnly" maxlength="254" style="border-color: #000000;">
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Total Marks/ CGPA<span
                                                    style="color:red">*</span></label>
                                            <input type="text" name="deg_totalmarks[]" style="border-color: #000000;"
                                                class="form-control form-control-sm txtOnly" maxlength="15" required
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1'); calculatePercentage(this)">
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Marks/ CGPA<span
                                                    style="color:red">*</span></label>
                                            <input type="text" name="deg_marks[]"
                                                class="form-control form-control-sm txtOnly" style="border-color: #000000;" maxlength="15" required
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1'); calculatePercentage(this)">
                                        </div>
                                        <div class="col-md-4 field">
                                            <label class="fieldlabels">Percentage<span
                                                    style="color:red">*</span></label>
                                            <input type="text" name="deg_pre_percentage[]" id="inputpercent" style="border-color: #000000;"
                                                class="form-control form-control-sm inputpercent percentage" required
                                                readonly>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Completion Year <span
                                                    style="color:red">*</span></label>
                                            <input type="text" name="deg_comp_year[]"
                                                class="form-control form-control-sm" maxlength="4" style="border-color: #000000;" id="completionYear"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, ''); validateYear(this); calculateGap();"
                                                pattern="\d{4}" required>

                                        </div>
                                        <div class="col-md-4 field" id="studyGapField" style="display:none;">
                                            <label style="font-size:14px;" class="fieldlabels">Study Gap (in
                                                years)</label>
                                            <input type="text" class="form-control form-control-sm" style="border-color: #000000;" id="studyGap"
                                                name="gap" readonly>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Last Degree <span
                                                    style="color:red">*</span></label><br>
                                            <label style="font-size:12px;">
                                                <input type="radio" name="last_degree" value="Yes"
                                                    onclick="toggleAddButton();toggleStudyGap()"> Yes
                                            </label>
                                            <label style="font-size:12px; margin-left: 10px;">
                                                <input type="radio" name="last_degree" checked value="No"
                                                    onclick="toggleAddButton();toggleStudyGap()"> No
                                            </label>
                                        </div>
                                        <!-- Study Gap (Shown Only If Yes Selected) -->
                                    </div>
                                    <!-- Remove Button (hidden on first block) -->
                                    <br><br>
                                    <div class="row">
                                        <div class="col-md-12 text-right">
                                            <button type="button" class="btn btn-danger btn-sm remove-degree-btn"
                                                style="display:none;">Remove</button>
                                        </div>
                                    </div>
                                    <br>
                                </div>
                            </div>
                            <!-- Add More Button -->
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <button type="button" class="btn btn-primary btn-sm" id="add-degree-btn">Add
                                        More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed  text-white" style="background-color: #00BFFF;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                            aria-controls="collapseSix">
                            Languages
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row container">

                                <!-- IELTS -->
                                <div class="col-md-2 mb-3">
                                    <label><input type="checkbox" name="ielts"
                                            onchange="toggleTestOptions('ielts', this.checked)">
                                        IELTS</label>
                                    <div id="ieltsOptions" style="display: none; margin-top: 10px;">
                                        <label><input type="radio" name="ieltsRadio" value="Yes"
                                                onclick="toggleInputField('ieltsBands', true)" checked>
                                            Yes</label>
                                        <label><input type="radio" name="ieltsRadio" value="No"
                                                onclick="toggleInputField('ieltsBands', false)">
                                            No</label>
                                        <div id="ieltsBands" style="display: none; margin-top: 5px;">
                                            <label>Bands: <input type="text" name="ieltsBandsInput"
                                                    class="form-control form-control-sm" style="border-color: #000000;"></label>
                                        </div>
                                    </div>
                                </div>

                                <!-- PTE -->
                                <div class="col-md-2 mb-3">
                                    <label><input type="checkbox" name="pte"
                                            onchange="toggleTestOptions('pte', this.checked)">
                                        PTE</label>
                                    <div id="pteOptions" style="display: none; margin-top: 10px;">
                                        <label><input type="radio" name="pteRadio" value="Yes"
                                                onclick="toggleInputField('pteScore', true)" checked>
                                            Yes</label>
                                        <label><input type="radio" name="pteRadio" value="No"
                                                onclick="toggleInputField('pteScore', false)">
                                            No</label>
                                        <div id="pteScore" style="display: none; margin-top: 5px;">
                                            <label>Score: <input type="text" name="pteScoreInput"
                                                    class="form-control form-control-sm" style="border-color: #000000;"></label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Language Cert -->
                                <div class="col-md-2 mb-3">
                                    <label><input type="checkbox" name="langcert"
                                            onchange="toggleTestOptions('langcert', this.checked)">
                                        Language
                                        Cert</label>
                                    <div id="langcertOptions" style="display: none; margin-top: 10px;">
                                        <label><input type="radio" name="langcertRadio" value="Yes"
                                                onclick="toggleInputField('langcertScore', true)" checked>
                                            Yes</label>
                                        <label><input type="radio" name="langcertRadio" value="No"
                                                onclick="toggleInputField('langcertScore', false)">
                                            No</label>
                                        <div id="langcertScore" style="display: none; margin-top: 5px;">
                                            <label>Score: <input type="text" name="langcertScoreInput"
                                                    class="form-control form-control-sm" style="border-color: #000000;"></label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Oxford ELTs -->
                                <div class="col-md-2 mb-3">
                                    <label><input type="checkbox" name="oxford"
                                            onchange="toggleTestOptions('oxford', this.checked)"> Oxford
                                        ELT</label>
                                    <div id="oxfordOptions" style="display: none; margin-top: 10px;">
                                        <label><input type="radio" name="oxfordRadio" value="Yes"
                                                onclick="toggleInputField('oxfordScore', true)" checked>
                                            Yes</label>
                                        <label><input type="radio" name="oxfordRadio" value="No"
                                                onclick="toggleInputField('oxfordScore', false)"> No</label>
                                        <div id="oxfordScore" style="display: none; margin-top: 5px;">
                                            <label>Score: <input type="text" name="oxfordScoreInput"
                                                    class="form-control form-control-sm" style="border-color: #000000;"></label>
                                        </div>
                                    </div>
                                </div>
                                <!-- Other -->
                                <div class="col-md-2 mb-3">
                                    <label><input type="checkbox" name="other"
                                            onchange="toggleOtherInput(this.checked)"> Other</label>
                                    <div id="otherInputDiv" style="display: none; margin-top: 10px;">
                                        <label>Test Name: <input type="text" name="otherTestName"
                                                class="form-control form-control-sm" required style="border-color: #000000;"> </label>
                                    </div>
                                </div>
                            </div>
                            <br>
                        </div>
                    </div>
                </div>
                <!-- Section 7 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingeight">
                        <button class="accordion-button collapsed  text-white" style="background-color: #00BFFF;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven"
                            aria-expanded="false" aria-controls="collapseSeven">
                            General Information
                        </button>
                    </h2>
                    <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Total budget
                                    </label>
                                    <input type="text" name="fee_total" style="border-color: #000000;" class="form-control form-control-sm txtOnly"
                                        maxlength="254">
                                </div>
                                <div class="col-md-4 field">
                                    <label for="">Country<strong class="text-danger">*</strong></label><br>
                                    <select name="con_id[]" id="con_name" style="border-color: #000000;" class="form-control form-control-sm con-dd"
                                        multiple required style="border-color: #000000;">
                                        <option disabled>Select Country</option>
                                        @foreach($country as $list)
                                        <option value="{{$list->id}}">{{$list->con_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 field">
                                    <label for="contact">Institute<strong class="text-danger">*</strong></label>
                                    <select name="uni_main_camp[]" id="uni_main_camp"
                                        class="form-control form-control-sm uni-dd" multiple required style="border-color: #000000;">
                                        <option value="">Please Select Institute</option>
                                    </select>
                                </div>
                                <div class="col-md-4 field">
                                    <label for="degree">Degree Level&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="deg_lvl_apply" id="degree" class="form-control form-control-sm deg-dd"
                                        required style="border-color: #000000;">
                                        <option value="">Please Select Degree Level</option>
                                        @foreach($level as $data)
                                        <option value="{{$data->id}}">{{$data->deglvl_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 field">
                                    <label for="degree">Course&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="crs_id[]" id="crs_name"
                                        class="form-control form-control-sm crs-dd crs_name" style="border-color: #000000;" multiple required>
                                        <option value="">Select Course</option>
                                    </select>
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Intake Applying<span
                                            style="color:red">*</span></label>
                                    <select name="deg_intake" class="form-control form-control-sm" style="border-color: #000000;" id="intake" required>
                                        <option value="">Select Intake</option>
                                        @foreach($intake as $list)
                                        <option value="{{$list->intake_name}}">{{$list->intake_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- section documents  -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingeight">
                        <button class="accordion-button collapsed text-white" style="background-color: #00BFFF;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseeight"
                            aria-expanded="false" aria-controls="collapseeight">
                            Documents
                        </button>
                    </h2>
                    <div id="collapseeight" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                @for ($i = 1; $i <= 15; $i++) <div class="col-md-4 mb-3">
                                    <label for="doc_name{{ $i }}">Document Name {{ $i }}</label>
                                    <input type="text" name="doc_name{{ $i }}" id="doc_name{{ $i }}"
                                        class="form-control form-control-sm" style="border-color: #000000;">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="doc_file{{ $i }}">Document File {{ $i }}</label>
                                <input type="file" name="doc_file{{ $i }}" id="doc_file{{ $i }}"
                                    class="form-control form-control-sm" style="border-color: #000000;">
                            </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Submit Button -->
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary">SAVE</button>
        </div>
        <br>
    </form>
</div>
@endsection
@section('Scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>

<script>
function calculateAge(mytime) {
    var age_date = mytime.value;
    $('#age').val(getAge(age_date));
    /* console.log(age_date); */
}

function getAge(dateString) {
    var today = new Date();
    var birthDate = new Date(dateString);
    var age = today.getFullYear() - birthDate.getFullYear();
    var m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;

}
</script>
<script>
$(function() {
    var dtToday = new Date();

    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();

    if (month < 10)
        month = '0' + month.toString();
    if (day < 10)
        day = '0' + day.toString();

    var maxDate = year + '-' + month + '-' + day;
    $('.datepicker').attr('max', maxDate);
});
$('#txt__email').on('keypress', function() {
    var re = /([A-Z0-9a-z_-][^@])+?@[^$#<>?]+?\.[\w]{2,4}/.test(this.value);
    if (!re) {
        $('#error_email').show();
        document.getElementById("btnCheck").disabled = true;
    } else {
        $('#error_email').hide();
        document.getElementById("btnCheck").disabled = false;
    }
})
</script>
<script>
function testInput(event) {
    var value = String.fromCharCode(event.which);
    var pattern = new RegExp(/[a-zåäö ]/i);
    return pattern.test(value);
}
$('.my-field').bind('keypress', testInput);

// stop tab button for next stap form
const buttons = document.getElementsByClassName('tab');
for (let i = 0; i < buttons.length; i++) {
    buttons[i].addEventListener('keydown', function(event) {
        if (event.key === 'Tab') {
            event.preventDefault();
        }
    });
}
$(document).ready(function() {
    $(document).keydown(function(event) {
        if (event.shiftKey && event.key === 'Tab' && !$('form :input').is(':focus')) {
            event.preventDefault();
            // Perform desired action when Shift+Tab is pressed outside of a form field
        }
    });
});
/* degree */
$(document).ready(function() {
    $('.con-dd').on('change', function() {
        var idCountries = $(this).val(); // multi-selected IDs
        console.log('Selected countries:', idCountries);

        $("#uni_main_camp").html('<option value="">Please Select Institute</option>');

        $.ajax({
            url: "{{ url('fetchuniversitiesmultiselected') }}",
            type: "POST",
            data: {
                con_id: idCountries, // Laravel sees array
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                console.log('Response:', result);
                $('#uni_main_camp').html(''); // clear first
                if (result.uni.length > 0) {
                    $.each(result.uni, function(key, value) {
                        $("#uni_main_camp").append(
                            '<option value="' + value.id + '">' +
                            value.uni_name + ' (' + value.con_name + ')' +
                            '</option>'
                        );
                    });
                } else {
                    $("#uni_main_camp").html(
                        '<option value="">No Institutes Found</option>');
                }
            },
            error: function(xhr) {
                console.log('AJAX error:', xhr.responseText);
            }
        });
    });
});
// dynamic dropdown
function loadCourses() {
    var universityIds = $('#uni_main_camp').val(); // multi-selected array
    var degreeLevel = $('#degree').val();

    if (universityIds && degreeLevel) {
        $.ajax({
            url: "{{url('fetchcourseddstudent')}}",
            type: "POST",
            data: {
                university_id: universityIds, // array
                crs_deg: degreeLevel,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                $('.crs-dd').html('');
                $.each(result.courses, function(key, value) {
                    $('.crs-dd').append(
                        '<option value="' + value.id + '">' +
                        value.crs_name + ' (' + value.uni_name + ')' +
                        '</option>'
                    );
                });
            }
        });
    } else {
        $('.crs-dd').html('<option value="">Select Course</option>');
    }
}
$('#uni_main_camp').on('change', function() {
    loadCourses();
});
$('#degree').on('change', function() {
    loadCourses();
});

$('#candform').submit(function(e) {
    e.preventDefault();

    let invalidField = null;

    // Expand all accordions temporarily
    $('.accordion-collapse').each(function() {
        const collapse = new bootstrap.Collapse(this, {
            toggle: false
        });
        collapse.show();
    });

    // Short timeout to allow accordion to expand before checking
    setTimeout(() => {
        // Validate all visible required fields
        $('#candform').find(':input[required]:visible').each(function() {
            if (!this.checkValidity()) {
                invalidField = this;
                return false; // break loop
            }
        });

        if (invalidField) {
            // Focus and scroll to the first invalid field
            invalidField.focus();
            $(invalidField).addClass('is-invalid');

            // Expand parent accordion where the field exists
            const collapse = $(invalidField).closest('.accordion-collapse')[0];
            new bootstrap.Collapse(collapse, {
                toggle: false
            }).show();

            return; // stop AJAX submit
        }

        // All good? Then proceed with AJAX
        const fd = new FormData($('#candform')[0]);

        $('#btn_save').text('Adding...').prop('disabled', true);

        $.ajax({
            method: 'POST',
            url: "{{ route('storecand') }}",
            data: fd,
            processData: false,
            contentType: false,
            success: function(res) {
                $('#btn_save').text('Add Data');
                $("#btn_save").prop('disabled', false);
                if (res.status === 200) {
                    swal('Added!', 'Candidate Data has been added successfully', 'success');
                    window.location.href = res.url;
                    $('#candform')[0].reset();
                } else if (res.status === 404) {
                    swal('Warning!', 'This Email already exists!', 'warning');
                } else if (res.status === 405) {
                    swal('Warning!', 'This Contact Number already exists!', 'warning');
                } else if (res.status === 409) {
                    swal('Warning!', 'This National ID already exists!', 'warning');
                } else if (res.status === 410) {
                    swal('Warning!', 'This Passport # already exists!', 'warning');
                }
            }
        });
    }, 300); // Delay to allow accordion animation
});
document.getElementById('maritalStatus').addEventListener('change', function() {
    const isMarried = this.value === 'Married';
    document.getElementById('dependentsInput').disabled = !isMarried;
});
/*  calculate the study gap */
function toggleStudyGap() {
    const selected = document.querySelector('input[name="last_degree"]:checked').value;
    const gapField = document.getElementById('studyGapField');

    if (selected === 'Yes') {
        gapField.style.display = 'block';
        calculateGap();
    } else {
        gapField.style.display = 'none';
        document.getElementById('studyGap').value = '';
    }
}

function calculateGap() {
    const completionYear = parseInt(document.getElementById('completionYear').value);
    const currentYear = new Date().getFullYear();
    const studyGapInput = document.getElementById('studyGap');
    const isYesSelected = document.querySelector('input[name="last_degree"]:checked')?.value === 'Yes';

    if (!isNaN(completionYear) && completionYear <= currentYear && isYesSelected) {
        const gap = currentYear - completionYear;
        studyGapInput.value = gap + (gap === 1 ? " year" : " years");
    } else {
        studyGapInput.value = '';
    }
}

function toggleTestOptions(test) {
    const optionsMap = {
        ielts: 'ieltsOptions',
        toefl: 'toeflOptions',
        other: 'otherOptions'
    };

    const checkbox = document.getElementById(`${test}Checkbox`);
    const optionsDiv = document.getElementById(optionsMap[test]);

    if (checkbox.checked) {
        optionsDiv.style.display = 'block';
    } else {
        optionsDiv.style.display = 'none';

        // Reset radio buttons and input fields when unchecked
        if (test !== 'other') {
            document.querySelectorAll(`input[name='${test}_radio']`).forEach(el => el.checked = false);
            document.getElementById(`${test}Input`).style.display = 'none';
        } else {
            document.querySelector("input[name='other_test_name']").value = '';
        }
    }
}

function toggleInput(test, show) {
    const inputDiv = document.getElementById(`${test}Input`);
    inputDiv.style.display = show ? 'block' : 'none';
}

function toggleTestOptions(test, show) {
    const optionsDiv = document.getElementById(test + 'Options');
    const inputDiv = document.getElementById(test + (test === 'ielts' ? 'Bands' : 'Score'));
    const inputField = inputDiv ? inputDiv.querySelector('input') : null;

    optionsDiv.style.display = show ? 'block' : 'none';

    if (show) {
        const yesRadio = document.querySelector(`input[name="${test}Radio"][value="Yes"]`);
        if (yesRadio && yesRadio.checked) {
            toggleInputField(inputDiv.id, true); // 👈 show the input if Yes is already selected
        }
    } else {
        if (inputDiv) inputDiv.style.display = 'none';
        if (inputField) {
            inputField.removeAttribute('required');
            inputField.value = '';
        }

        const radios = document.getElementsByName(test + 'Radio');
        radios.forEach(r => r.checked = false);
    }
}


function toggleInputField(id, show) {
    const inputDiv = document.getElementById(id);
    const input = inputDiv ? inputDiv.querySelector('input') : null;

    if (inputDiv) inputDiv.style.display = show ? 'block' : 'none';
    if (input) {
        input.required = show;
        if (!show) input.value = '';
    }
}

function toggleOtherInput(show) {
    const otherDiv = document.getElementById("otherInputDiv");
    const otherInput = otherDiv.querySelector('input');
    otherDiv.style.display = show ? 'block' : 'none';
    if (otherInput) {
        otherInput.required = show;
        if (!show) otherInput.value = '';
    }
}


function toggleAddButton() {
    const selected = document.querySelector('input[name="last_degree"]:checked').value;
    const addBtn = document.getElementById("add-degree-btn");

    addBtn.disabled = (selected === "Yes");
}

// Optional: update on page load
window.onload = toggleAddButton;
</script>
<script>
// Function to show/hide button and cloned blocks
function toggleAddButton() {
    const selected = document.querySelector('input[name="last_degree"]:checked').value;
    const btn = document.getElementById('add-degree-btn');
    const clonedBlocks = document.querySelectorAll('.cloned-degree');

    if (selected === 'Yes') {
        btn.style.display = 'none'; // Hide button

        // Hide cloned blocks
        clonedBlocks.forEach(block => {
            block.style.display = 'none';
        });
    } else {
        btn.style.display = 'inline-block'; // Show button

        // Show cloned blocks
        clonedBlocks.forEach(block => {
            block.style.display = 'block';
        });
    }
}

// Add More button click logic
document.getElementById('add-degree-btn').addEventListener('click', function() {
    const container = document.getElementById('degree-container');
    const firstBlock = container.querySelector('.degree-block');

    // Clone the block
    const newBlock = firstBlock.cloneNode(true);

    // Clear inputs
    newBlock.querySelectorAll('input, select').forEach(input => input.value = '');

    // Show remove button
    newBlock.querySelector('.remove-degree-btn').style.display = 'inline-block';

    // Add special class to identify cloned blocks
    newBlock.classList.add('cloned-degree');

    // Append to container
    container.appendChild(newBlock);

    // Re-check state in case "Yes" is selected (to hide newly added block)
    toggleAddButton();
});

// Remove button logic (event delegation)
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-degree-btn')) {
        e.target.closest('.degree-block').remove();
    }
});

// Run on page load
window.onload = toggleAddButton;

// Also run toggleAddButton when radio buttons change
document.querySelectorAll('input[name="last_degree"]').forEach(input => {
    input.addEventListener('change', toggleAddButton);
});
// Clone the block
const newBlock = firstBlock.cloneNode(true);

// Remove radio button group (if not needed in cloned block)
newBlock.querySelectorAll('input[name="last_degree"]').forEach(radio => {
    radio.remove();
});
</script>
<!-- // mobile  -->
<!-- CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<!-- Style Fix for Flag and Input -->
<style>
.iti {
    width: 100%;
}

.iti input {
    padding-left: 60px !important;
    width: 100% !important;
    box-sizing: border-box;
}
</style>

<!-- Script -->
<script>
$(document).ready(function() {
    const input = document.querySelector("#phone");

    const iti = window.intlTelInput(input, {
        initialCountry: "pk",
        nationalMode: false,
        autoHideDialCode: false,
        formatOnDisplay: true,
        autoPlaceholder: "polite",
        separateDialCode: false,
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
    });

    input.value = "+" + iti.getSelectedCountryData().dialCode;

    const maxLengthByCountry = {
        pk: 10,
        us: 10,
        in: 10,
        gb: 10,
        // Add more if needed
    };

    function getDigits(str) {
        return str.replace(/\D/g, '');
    }

    input.addEventListener('input', function(e) {
        const countryData = iti.getSelectedCountryData();
        const dialCode = "+" + countryData.dialCode;
        let val = input.value;

        // Ensure dial code always at start
        if (!val.startsWith(dialCode)) {
            val = dialCode + getDigits(val);
        }

        // Extract digits after dial code
        let digits = val.slice(dialCode.length);
        digits = getDigits(digits);

        // Get max length for current country or default 10
        const maxLen = maxLengthByCountry[countryData.iso2] || 10;

        if (digits.length > maxLen) {
            digits = digits.slice(0, maxLen);
        }

        // Set value with dial code + digits
        input.value = dialCode + digits;
    });

    // Block alphabets/symbols except digits and plus
    $("#phone").on("keypress", function(e) {
        const charCode = e.which ? e.which : e.keyCode;
        if (
            !(charCode >= 48 && charCode <= 57) && // digits 0-9
            charCode !== 43 && // plus sign +
            charCode !== 8 && // backspace
            charCode !== 37 && // left arrow
            charCode !== 39 && // right arrow
            charCode !== 46 // delete
        ) {
            e.preventDefault();
        }
    });

    // Prevent deleting country code
    $("#phone").on("keydown", function(e) {
        const dialCode = "+" + iti.getSelectedCountryData().dialCode;
        const cursorPos = input.selectionStart;
        if ((e.key === "Backspace" || e.key === "Delete") && cursorPos <= dialCode.length) {
            e.preventDefault();
        }
    });
});
/* percentage */
function calculatePercentage(input) {
    const marksInputs = document.querySelectorAll('input[name="deg_marks[]"]');
    const totalInputs = document.querySelectorAll('input[name="deg_totalmarks[]"]');
    const percentInputs = document.querySelectorAll('input[name="deg_pre_percentage[]"]');

    let index = -1;

    if (input.name === 'deg_marks[]') {
        marksInputs.forEach((el, i) => {
            if (el === input) index = i;
        });
    } else if (input.name === 'deg_totalmarks[]') {
        totalInputs.forEach((el, i) => {
            if (el === input) index = i;
        });
    }

    if (index === -1) return; // Not found

    const marksInput = marksInputs[index];
    const totalInput = totalInputs[index];
    const percentInput = percentInputs[index];

    let marks = parseFloat(marksInput.value) || 0;
    let total = parseFloat(totalInput.value) || 0;

    if (marks > total) {
        marks = total;
        marksInput.value = total;
    }

    let percent = 0;
    if (total > 0) {
        percent = (marks / total) * 100;
    }

    percentInput.value = percent.toFixed(2) + '%';
}

/* country */
$(document).ready(function() {
    $('.con-dd').select2({
        placeholder: "Select Country"
    });
    $('#uni_main_camp').select2({
        placeholder: "Select University"
    });
    $('.crs-dd').select2({
        placeholder: "Select Course"
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const maritalStatus = document.getElementById('maritalStatus');
    const dependentsInput = document.getElementById('dependentsInput');

    function updateDependentInput() {
        const selectedText = maritalStatus.options[maritalStatus.selectedIndex].text;
        dependentsInput.disabled = selectedText !== 'Married';
    }

    // Initial check
    updateDependentInput();

    // On change
    maritalStatus.addEventListener('change', updateDependentInput);
});

function validateDependents(input) {
    let value = input.value;

    // Remove non-digit characters
    value = value.replace(/\D/g, '');

    if (value !== '') {
        let num = parseInt(value);
        if (num < 1) num = 1;
        if (num > 9) num = 9;
        input.value = num;
    } else {
        input.value = '';
    }
}
/* passport */
/* document.addEventListener('DOMContentLoaded', function() {
    const passportInput = document.getElementById('cand_passport');
    const error = document.getElementById('passport-error');

    passportInput.addEventListener('input', function() {
        const length = this.value.length;
        if (length > 0 && length < 13) {
            error.style.display = 'block';
        } else {
            error.style.display = 'none';
        }
    });
    const form = passportInput.closest('form');
    form.addEventListener('submit', function(e) {
        if (passportInput.value.length < 13) {
            e.preventDefault();
            error.style.display = 'block';
            passportInput.focus();
        }
    });
}); */

function validateYear(input) {
    const year = parseInt(input.value, 10);
    const currentYear = new Date().getFullYear();
    const minYear = 1900;

    if (year > currentYear) {
        input.value = currentYear; // agar future year likha toh current year hi set ho jaye
    } else if (year < minYear && input.value.length === 4) {
        input.value = minYear; // agar bahut purana year likha toh min year
    }
}
$(function() {
    $("#picture20").change(function() {
        $("#dvPreview").html("");
        var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.jpg|.jpeg|.gif|.png|.bmp)$/;
        if (regex.test($(this).val().toLowerCase())) {
            if (typeof(FileReader) != "undefined") {
                $("#dvPreview").show();
                $("#dvPreview").html("<img />");
                $("#dvPreview img").addClass('avatar-img rounded');
                var reader = new FileReader();
                reader.onload = function(e) {
                    $("#dvPreview img").attr("src", e.target.result);
                }
                reader.readAsDataURL($(this)[0].files[0]);
            } else {
                $('#picture20').val('');
                alert("This browser does not support FileReader.");
                $('#dvPreview').html('');

            }
        } else {
            alert("Please upload a valid image format.");
            $('#fileupload').val('');
            $('#dvPreview').html('');
        }
    });
});
</script>

@endsection