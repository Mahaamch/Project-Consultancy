<!-- CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
@extends('layouts.master')
@section('content')
<style>
.card {
    border-radius: 10px;
    transition: transform 0.2s;
    border-top: 4px solid #00BFFF;
    /* Blue top border */
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    height: 100%;
}



.card-body {
    flex-grow: 1;
}

.card-title {
    font-size: 1.1rem;
    font-weight: bold;
    color: #222;
    /* Darker text */
}

.card-subtitle {
    color: #333;
    font-weight: 600;
}

.card-text {
    font-size: 0.9rem;
    color: #333;
}

.card-footer {
    background: #f7f7f7;
    padding: 10px 20px;
    border-top: 1px solid #ddd;
}

.card-footer .btn {
    width: 100%;
    /* Full width button */
    font-weight: 600;
}
</style>

<style>
/* Card style */
#walkinform .card {
    border: 1px solid #ddd;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    padding: 10px;
    background: #f9f9f9;
}

/* Section headings */
#walkinform b {
    display: block;
    font-size: 18px;
    font-weight: 700;
    color: #007bff;
    margin-bottom: 3px;
}

/* All labels same style */
#walkinform label {
    display: block;
    font-weight: 600;
    font-size: 13px;
    color: #333;
    margin-bottom: 4px;
}

/* Inputs & selects neat */
#walkinform input.form-control-sm,
#walkinform select.form-control-sm {
    border-radius: 4px;
    border: 1px solid #ced4da;
    font-size: 13px;
    height: 34px;
    padding: 0;
    transition: border-color 0.2s;
}

#walkinform input.form-control-sm:focus,
#walkinform select.form-control-sm:focus {
    border-color: #007bff;
    box-shadow: none;
    outline: none;
}

/* Field spacing */
#walkinform .field {
    margin-bottom: 2px;
}

/* Checkboxes tidy */
#walkinform .mb-3 {
    margin-bottom: 2px !important;
}

/* Small note text */
#walkinform span {
    font-size: 11px;
}

/* Button style */
#walkinform button.btn-primary {
    border-radius: 4px;
    padding: 6px 18px;
    font-size: 13px;
    background: #007bff;
    border: none;
}


/* Tighter rows */

#walkinform .row.container>div {
    padding: 0 10px;
}
#inputconname + .select2-container .select2-selection {
    border: 1px solid #000000;
}
.deg_previous{
    border: 1px solid #000000;
}
</style>

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Matching Data</h4>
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
                    <a href="#">Matching Data</a>
                </li>
            </ul>
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-2">
                        <h4 class="card-title m-0">Matching Data</h4>
                    </div>

                    <div class="card-body">
                        <!-- Radio Buttons -->
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="mr-3 mb-0">
                                    <input type="radio" name="student_type" style="display:none;"checked value="walkin"> Walk-in Student
                                </label>
                                <!-- <label class="mb-0">
                                    <input type="radio" name="student_type" value="regular"> Regular Student
                                </label> -->
                            </div>
                        </div>
                        <!-- Walk-in Form -->
                        <div class="row" id="walkinform">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <b style="font-size:18px;margin-left:1%;">Basic Information</b>
                                        <!--  form  -->
                                        <div class="row container">
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Full Name<span
                                                        style="color:red">*</span></label>
                                                <input type="text" class="form-control form-control-sm candidate_dd"
                                                    required id="name"  style="border-color: #000000;"name="name">
                                            </div>
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Gender </label>
                                                <select class="form-control form-control-sm" name="cand_gender"
                                                    id="ddgender" style="border-color: #000000;" required>
                                                    <option value="">Select Gender</option>
                                                    @foreach($gender as $data)
                                                    <option value="{{$data->id}}">{{$data->gender_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Date of
                                                    Birth </label>
                                                <input type="date" required
                                                    class="form-control form-control-sm datepicker" style="border-color: #000000;"
                                                    onchange="calculateAge(this);" name="cand_dob" id="cand_dob">
                                            </div>
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Age</label>
                                                <input type="number" class="form-control form-control-sm age_dd"
                                                    id="inputagelimit" name="agelimit" style="border-color: #000000;" readonly>
                                            </div>
                                            <div class="col-md-4 field">
                                                <label style="font-size:14px;" class="fieldlabels">Marital
                                                    Status</label>
                                                <select class="form-control form-control-sm" style="border-color: #000000;" name="cand_marital"
                                                    id="maritalStatus" required>
                                                    <option value="">Please Select Marital Status</option>
                                                    @foreach($marital as $data)
                                                    <option value="{{$data->id}}">{{$data->marital_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-check-label" for="dependentCheckbox">
                                                    (To Take Dependents Along)
                                                    <span class="text-danger">(If married)</span>
                                                </label>
                                                <input type="number" disabled class="form-control form-control-sm" style="border-color: #000000;"
                                                    id="dependentsInput" name="cand_take_dep" min="1" max="9"
                                                    oninput="validateDependents(this)">
                                            </div>

                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">National ID</label>
                                                <input required type="text" class="form-control form-control-sm" style="border-color: #000000;"
                                                    name="cand_bform" maxlength="15"
                                                    oninput="this.value = this.value.replace(/\D/g, '').slice(0, 15);">
                                            </div>
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Passport No.</label>
                                                <input required type="text" class="form-control form-control-sm" style="border-color: #000000;"
                                                    required name="cand_passport" id="cand_passport" maxlength="15"
                                                    oninput="this.value = this.value.replace(/\D/g, '').slice(0, 15);">
                                            </div>
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Home
                                                    Address</label>
                                                <input type="text" name="cand_address" style="border-color: #000000;"
                                                    class="form-control form-control-sm" maxlength="254">
                                            </div>
                                            <div class="col-md-4 field">
                                                <label for="phone">Mobile Number</label>
                                                <input type="tel" id="phone" class="form-control form-control-sm"  style="border-color: #000000;" />
                                                <span id="phone-error" style="color: red; display: none;">Invalid
                                                    phone number</span>
                                            </div>
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">
                                                    Email</label>
                                                <input type="email" name="cand_email" id="txt_email" style="border-color: #000000;"
                                                    class="form-control form-control-sm">
                                                <span id="error_email" style="display:none;color:red;">Enter a
                                                    valid
                                                    email</span>
                                                <span id="error_email_" style="display:none;color:red;">Email is
                                                </span>
                                            </div>
                                            <!-- -->
                                        </div><br>
                                        <b style="font-size:18px;margin-top:3%;margin-left:1%;">Last Degree</b><br>
                                        <div class="row container">
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Degree
                                                    Level<span style="color:red">*</span></label>
                                                <select style="height: 30px; font-size:12px; width: 97%;border-color: #000000;"
                                                    name="deg_previous" class="form-control form-control-sm deg_previous"
                                                    id="deg_previous" required>
                                                    <option value="">Select Degree Level
                                                    </option>
                                                    <option value="Matric">Matric</option>
                                                    <option value="Intermediate">Intermediate</option>
                                                    <option value="Diploma">Diploma</option>
                                                    <option value="Bachelors">Bachelors</option>
                                                    <option value="Masters">Masters</option>
                                                    <option value="Others">Others</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Degree
                                                    Name<span style="color:red">*</span></label>
                                                <input type="text" name="deg_crs"
                                                    class="form-control form-control-sm txtOnly" style="border-color: #000000;" id="deg_crs"
                                                    maxlength="254" required>
                                            </div>

                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Institute</label>
                                                <input type="text" name="deg_institute"
                                                    class="form-control form-control-sm txtOnly" style="border-color: #000000;" maxlength="254">
                                            </div>

                                            <div class="col-md-4 field">
                                                <label style="font-size:14px;" class="fieldlabels">Total Marks/
                                                    CGPA<span style="color:red">*</span></label>
                                                <input type="text" name="deg_totalmarks"
                                                    class="form-control form-control-sm txtOnly" style="border-color: #000000;" maxlength="15" required
                                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1'); calculatePercentage(this)">
                                            </div>
                                            <div class="col-md-4 field">
                                                <label style="font-size:14px;" class="fieldlabels">Marks/ CGPA<span
                                                        style="color:red">*</span></label>
                                                <input type="text" name="deg_marks"
                                                    class="form-control form-control-sm txtOnly" style="border-color: #000000;" maxlength="15" required
                                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1'); calculatePercentage(this)">
                                            </div>
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Percentage<span
                                                        style="color:red">*</span></label>
                                                <input type="text" name="deg_pre_percentage" id="inputpercent" style="border-color: #000000;"
                                                    class="form-control form-control-sm inputpercent percentage"
                                                    required readonly>
                                            </div>


                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Completion
                                                    Year
                                                </label>
                                                <input type="text" name="deg_comp_year" style="border-color: #000000;"
                                                    class="form-control form-control-sm" maxlength="4"
                                                    id="completionYear"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, ''); validateYear(this); calculateGap();">
                                            </div>

                                            <!-- Study Gap (Shown Only If Yes Selected) -->
                                            <div class="col-md-4 field" id="studyGapField">
                                                <label class="fieldlabels">Study Gap
                                                    (in
                                                    years)</label>
                                                <input type="text" class="form-control form-control-sm gap_dd" style="border-color: #000000;"
                                                    id="inputstudygap" name="studygap" readonly>
                                            </div>
                                        </div>
                                        <br>
                                        <b style="font-size:18px;margin-top:3%;margin-left:1%;">Languages</b>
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
                                                        <label>Bands: <input type="text" name="ieltsBandsInput" style="border-color: #000000;"
                                                                class="form-control form-control-sm"></label>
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
                                                        <label>Score: <input type="text" name="pteScoreInput" style="border-color: #000000;"
                                                                class="form-control form-control-sm"></label>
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
                                                        <label>Score: <input type="text" name="langcertScoreInput" style="border-color: #000000;"
                                                                class="form-control form-control-sm"></label>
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
                                                            onclick="toggleInputField('oxfordScore', false)">
                                                        No</label>
                                                    <div id="oxfordScore" style="display: none; margin-top: 5px;">
                                                        <label>Score: <input type="text" name="oxfordScoreInput" style="border-color: #000000;"
                                                                class="form-control form-control-sm"></label>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Other -->
                                            <div class="col-md-2 mb-3">
                                                <label><input type="checkbox" name="other"
                                                        onchange="toggleOtherInput(this.checked)"> Other</label>
                                                <div id="otherInputDiv" style="display: none; margin-top: 10px;">
                                                    <label>Test Name: <input type="text" name="otherTestName" style="border-color: #000000;"
                                                            class="form-control form-control-sm" required></label>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <b style="font-size:18px;margin-top:3%;margin-left:1%;">General
                                            Information</b><br>
                                        <div class="row container">
                                            <div class="col-md-4 field">
                                                <label class="fieldlabels">Total budget
                                                </label>
                                                <input type="number" class="form-control form-control-sm fee_dd" style="border-color: #000000;"
                                                    id="inputinitial_deposit" name="initial_deposit">
                                            </div>
                                            <div class="col-md-4 field">
                                                <label for="">Country</label>
                                                <select name="con_id[]" class="form-control form-control-sm con-dd" style="border-color: #000000;"
                                                    required id="inputconname" multiple>
                                                    <option disabled>Select Country</option>
                                                    @foreach($country as $list)
                                                    <option value="{{$list->id}}">{{$list->con_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 field">
                                                <label style="font-size:14px;" class="fieldlabels">Intake
                                                    Applying<span style="color:red">*</span></label>
                                                <select name="deg_intake" class="form-control form-control-sm" style="border-color: #000000;"
                                                    id="inputintake">
                                                    <option value="">Select Intake</option>
                                                    @foreach($intake as $list)
                                                    <option value="{{$list->intake_name}}">{{$list->intake_name}}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="degree">Degree Type&nbsp;<strong
                                                        class="text-danger">*</strong></label>
                                                <select name="type_name" id="inputtype"
                                                    class="form-control form-control-sm" style="border-color: #000000;" required>
                                                    <option value="">Select Degree Type</option>
                                                    @foreach($type as $data)
                                                    <option value="{{$data->id}}">{{$data->type_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="degree">Degree Level Apply&nbsp;</label>
                                                <select name="deg_lvl_apply" id="inputdegree" style="border-color: #000000;"
                                                    class="form-control form-control-sm degr-dd">
                                                    <option value="">Select Degree Level</option>
                                                    @foreach($level as $data)
                                                    <option value="{{$data->id}}">{{$data->deglvl_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- <div class="col-md-4">
                                                <label for="emp_name">Degree Apply</label>
                                                <select name="deg_name_apply" id="inputdeg_name"
                                                    class="form-control form-control-sm degname-dd">
                                                    <option value="">Select Degree</option>
                                                </select>
                                            </div> -->
                                        </div>
                                    </div>
                                    <div class="col-md-12 text-right">
                                        <button type="button" onclick="fetchallfeatures()"
                                            class="btn btn-sm btn-primary mt-3">Search</button>
                                    </div>
                                </div>

                                <br>
                            </div>
                        </div>

                        <!-- Regular Form -->
                        <div class="row container" id="allfilters" style="display:none;">
                            <div class="col-md-4">
                                <b>Student:</b>
                                <select class="form-control form-control-sm mt-1 cand-dd" style="border-color: #000000;" id="candidate_dd"
                                    name="cand-id">
                                    <option value="">Please Select Student</option>
                                    @foreach($cand as $data)
                                    <option value="{{$data->id}}">{{$data->cand_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <b>Intake:</b>
                                <select class="form-control form-control-sm mt-1 deg-dd" style="border-color: #000000;" id="intake_dd">
                                    <option value="">Please Select Intake</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <b>Study Gap:</b>
                                <select class="form-control form-control-sm mt-1 gap-dd" style="border-color: #000000;" id="gap_dd">
                                    <option value="">Please Select Gap</option>
                                </select>
                            </div>

                            <!-- <div class="col-md-4 mt-3">
                                <b>Age:</b>
                                <select class="form-control form-control-sm mt-1 age-dd" id="age_dd">
                                    <option value="">Please Select Age</option>
                                </select>
                            </div> -->

                            <div class="col-md-4 mt-3">
                                <b>Fee Budget:</b>
                                <select class="form-control form-control-sm mt-1 fee-dd" id="fee_dd" style="border-color: #000000;">
                                    <option value="">Please Select Initial Deposit</option>
                                </select>
                            </div>

                            <!-- <div class="col-md-4 mt-3">
                                <b>Candidate Dependents:</b>
                                <select class="form-control form-control-sm mt-1 dep-dd" id="dep_dd">
                                    <option value="">Please Select</option>
                                </select>
                            </div> -->
                            <!--
                            <div class="col-md-4 mt-3">
                                <b>Candidate Degree:</b>
                                <select class="form-control form-control-sm mt-1 degname-dd" id="deg_dd">
                                    <option value="">Please Select</option>
                                </select>
                            </div> -->
                            <div class="col-md-4 mt-3">
                                <b>Candidate Degree Type:</b>
                                <select class="form-control form-control-sm mt-1 type-dd" id="type_dd" style="border-color: #000000;">
                                    <option value="">Please Select</option>
                                </select>
                            </div>
                            <div class="col-md-4 mt-3">
                                <b>Candidate Degree Level:</b>
                                <select class="form-control form-control-sm mt-1 deglvl-dd" id="lvl_dd" style="border-color: #000000;">
                                    <option value="">Please Select</option>
                                </select>
                            </div>
                            <div class="col-md-4 mt-3">
                                <b>Candidate Percentage:</b>
                                <select class="form-control form-control-sm mt-1 percent-dd" id="percent_dd" style="border-color: #000000;">
                                    <option value="">Please Select</option>
                                </select>
                            </div>
                            <div class="col-md-4 mt-3">
                                <b> Country:</b>
                                <select class="form-control form-control-sm mt-1 con-dd" id="con_dd" style="border-color: #000000;">
                                    <option value="">Please Select</option>
                                </select>
                            </div>

                            <!-- Multi-select Language Test Dropdown -->
                            <div class="col-md-4 mt-3">
                                <b>Language Tests:</b><br>
                                <select multiple class="form-control form-control-sm mt-1" style="border-color: #000000;" id="test_dd"></select>
                            </div>

                            <!-- Container for displaying selected test score + point -->
                            <div class="col-md-12 mt-3" id="test-scores-container"></div>

                            <div class="col-md-12 text-right mt-3">
                                <button type="button" onclick="fetchallfeatures()"
                                    class="btn btn-sm btn-primary">Search</button>
                            </div>
                        </div>

                        <!-- Student form -->
                        <div id="student_data_container" class="mt-4"></div><br>
                        <!-- Table -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive" id="show_all_features">
                                    <h6 class="text-center text-secondary">No record found for the applied filters</h6>
                                </div>
                            </div>
                        </div>
                    </div> <!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('Scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
const input = document.querySelector("#phone");
window.intlTelInput(input, {
    initialCountry: "auto",
    geoIpLookup: function(callback) {
        fetch('https://ipapi.co/json/')
            .then(response => response.json())
            .then(data => callback(data.country_code))
            .catch(() => callback('us'));
    },
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
});



function fetchallfeatures() {
    var student_type = $('input[name="student_type"]:checked').val();

    if (student_type === 'walkin') {

        if (!$('#name').val()) {
            return swal('Required', 'Please select Name.', 'warning');
        }

        /* if (!$('#ddgender').val()) {
            return swal('Required', 'Please select Gender.', 'warning');
        }
        if (!$('#cand_dob').val()) {
            return swal('Required', 'Please select DOB.', 'warning');
        }
        if (!$('#maritalStatus').val()) {
            return swal('Required', 'Please select Marital Status.', 'warning');
        }
         if (!$('#cand_passport').val()) {
            return swal('Required', 'Please select Passport Number.', 'warning');
        } */
        if (!$('#deg_previous').val()) {
            return swal('Required', 'Please select Previous Degree level.', 'warning');
        }
        if (!$('#deg_crs').val()) {
            return swal('Required', 'Please select Degree.', 'warning');
        }
        /*   if (!$('#deg_totalmarks').val()) {
              return swal('Required', 'Please add Total marks.', 'warning');
          }
          if (!$('#deg_marks').val()) {
              return swal('Required', 'Please add Degree marks.', 'warning');
          } */

        if (!$('#inputpercent').val()) {
            return swal('Required', 'Please enter Percentage.', 'warning');
        }
        /*  if (!$('#completionYear').val()) {
             return swal('Required', 'Please enter Completion Year.', 'warning');
         }
         if (!$('#inputintake').val()) {
             return swal('Required', 'Please select Intake.', 'warning');
         } 
         if (!$('#inputconname').val()) {
             return swal('Required', 'Please select Country.', 'warning');
         } */

    }

    // ✅ Continue if all fields are validated
    var intake = $('#intake_dd').val();
    var gap = $('#gap_dd').val();
    var age = $('#age_dd').val();
    var fee = $('#fee_dd').val();
    var dep = $('#dep_dd').val();
    var con = $('#con_dd').val();
    var lvl = $('#lvl_dd').val();
    var deg = $('#deg_dd').val();
    var percent = $('#percent_dd').val();
    var test = $('#test_dd').val();
    var type = $('#type_dd').val();

    var inputagelimit = $('#inputagelimit').val();
    var inputstudygap = $('#inputstudygap').val();
    var inputintake = $('#inputintake').val();
    var inputdeg_name = $('#inputdeg_name').val();
    var inputdegree = $('#inputdegree').val();
    var inputconname = $('#inputconname').val();
    var inputpercent = $('#inputpercent').val();
    var inputinitial_deposit = $('#inputinitial_deposit').val();
    var inputdependents = $('#inputdependents').val();

    var ielts_score = $('#inputielts').val();
    var pte_score = $('#inputpte').val();
    var oxford_score = $('#inputoxford').val();
    var langcert_score = $('#inputlangcert').val();
    var inputtype = $('#inputtype').val();

    $.ajax({
        url: "{{ route('fetchallfeatureslist') }}",
        method: 'POST',
        data: {
            intake,
            gap,
            age,
            fee,
            dep,
            deg,
            lvl,
            con,
            percent,
            test,
            type,
            ielts_score,
            pte_score,
            oxford_score,
            langcert_score,
            student_type,
            inputagelimit,
            inputconname,
            inputdegree,
            inputdeg_name,
            inputstudygap,
            inputintake,
            inputinitial_deposit,
            inputdependents,
            inputpercent,
            inputtype,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {

            $('#show_all_features').html(res.html);
            $('#fetch-features').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            });
        }
    });
}
</script>
<script>
$(document).ready(function() {
    $('.cand-dd').on('change', function() {
        var idCountry = this.value;
        $(".deg-dd").html('');
        $.ajax({
            url: "{{url('fetchdegrees')}}",
            type: "POST",
            data: {
                cand_id: idCountry,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.deg-dd').html('<option value="">Select Intake</option>');
                $.each(result.deg_id, function(key, value) {
                    $(".deg-dd").append('<option value="' + value
                        .deg_intake + '">' + value.deg_intake + '</option>');
                });
            }
        });
    });
    $('.cand-dd').on('change', function() {
        var idCountry = this.value;
        $(".gap-dd").html('');
        $.ajax({
            url: "{{url('fetchdeggap')}}",
            type: "POST",
            data: {
                cand_id: idCountry,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.gap-dd').html('<option value="">Select Study Gap</option>');
                $.each(result.deg_id, function(key, value) {
                    $(".gap-dd").append('<option value="' + value
                        .deg_gap + '">' + value.deg_gap + '</option>');
                });
            }
        });
    });
    $('.cand-dd').on('change', function() {
        var idCountry = this.value;
        $(".percent-dd").html('');
        $.ajax({
            url: "{{url('fetchpercentage')}}",
            type: "POST",
            data: {
                cand_id: idCountry,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.percent-dd').html('<option value="">Select Marks Percentage</option>');
                $.each(result.percent, function(key, value) {
                    $(".percent-dd").append('<option value="' + value
                        .deg_pre_percentage + '">' + value.deg_pre_percentage +
                        '</option>');
                });
            }
        });
    });

    $('.cand-dd').on('change', function() {
        var cand_id = this.value;
        $(".fee-dd").html('');
        $.ajax({
            url: "{{url('fetchfeedeposit')}}",
            type: "POST",
            data: {
                cand_id: cand_id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.fee-dd').html('<option value="">Select Fee Budget</option>');
                $.each(result.fees, function(key, value) {
                    $(".fee-dd").append('<option value="' + value
                        .fee_total + '">' + value.fee_total +
                        '</option>');
                });
            }
        });
    });

    $('.cand-dd').on('change', function() {
        var cand_id = this.value;
        $(".deglvl-dd").html('');
        $.ajax({
            url: "{{url('fetchdegreeapplylevel')}}",
            type: "POST",
            data: {
                cand_id: cand_id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.deglvl-dd').html('<option value="">Select Level</option>');
                $.each(result.level, function(key, value) {
                    $(".deglvl-dd").append('<option value="' + value.id + '">' +
                        value.deglvl_name + '</option>');
                });
            }
        });
    });

    $('.cand-dd').on('change', function() {
        var cand_id = this.value;
        $(".degname-dd").html('');
        $.ajax({
            url: "{{url('fetchdegreeapplyname')}}",
            type: "POST",
            data: {
                cand_id: cand_id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.degname-dd').html('<option value="">Select Degree Name</option>');
                $.each(result.deg_name_apply, function(key, value) {
                    $(".degname-dd").append('<option value="' + value
                        .deg_name_apply + '">' + value
                        .deg_name_apply + '</option>');
                });
            }
        });
    });
    $('.cand-dd').on('change', function() {
        var cand_id = this.value;
        $(".con-dd").html('');
        $.ajax({
            url: "{{ url('fetchcandcountry') }}",
            type: "POST",
            data: {
                cand_id: cand_id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.con-dd').html('<option value="">Select Country</option>');
                $.each(result.con_name, function(key, value) {
                    $(".con-dd").append('<option value="' + value.country_id +
                        '">' + value
                        .con_name + '</option>');
                });
            }
        });
    });
});

$(document).ready(function() {
    let testMap = {};

    // Initialize select2 for language test dropdown
    $('#test_dd').select2({
        placeholder: "Select Language Tests"
    });

    // When candidate is selected
    $('.cand-dd').on('change', function() {
        const cand_id = $(this).val();

        // Clear existing test dropdown and scores
        $("#test_dd").html('').trigger('change');
        $("#test-scores-container").html('');
        testMap = {};

        // AJAX call to get tests
        $.ajax({
            url: "{{ url('fetchcandidateTests') }}",
            type: "POST",
            data: {
                cand_id: cand_id,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.tests.length > 0) {
                    $.each(response.tests, function(index, test) {
                        // Save in map for access later
                        testMap[test.key] = {
                            score: test.score || '',
                            point: test.point || '',
                            custom_name: test.custom_name || ''
                        };

                        $('#test_dd').append(
                            `<option value="${test.key}">${test.label}</option>`
                        );
                    });

                    // Refresh dropdown
                    $('#test_dd').trigger('change');
                }
            }
        });
    });

    // When test is selected
    $('#test_dd').on('change', function() {
        const selectedTests = $(this).val() || [];
        let html = '';

        selectedTests.forEach(function(testKey) {
            const test = testMap[testKey];

            if (testKey === 'Other') {
                html += `
                    <div class="row mb-2">
                        <div class="col-md-4"><b>Other Test Name:</b></div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" 
                                value="${test.custom_name}" readonly placeholder="Enter Other Test Name">
                        </div>
                    </div>
                `;
            } else if (test) {
                html += `
                    <div class="row mb-2">
                        <div class="col-md-4"><b>${testKey}:</b></div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" 
                                value="${test.score}" readonly placeholder="Band/Score">
                        </div>
                    </div>
                `;
            }
        });

        $("#test-scores-container").html(html);
    });
});



document.addEventListener("DOMContentLoaded", function() {
    const studentRadios = document.getElementsByName("student_type");

    studentRadios.forEach(radio => {
        radio.addEventListener("change", function() {
            if (this.value === "walkin") {
                document.getElementById("walkinform").style.display = "block";
                document.getElementById("allfilters").style.display = "none";
            } else {
                document.getElementById("walkinform").style.display = "none";
                document.getElementById("allfilters").style.display = "flex";
                document.getElementById("allfilters").style.flexWrap =
                    "wrap"; // Ensure proper row behavior
            }
        });
    });
});
$('#candidate_dd').on('change', function() {
    var cand_id = $(this).val();
    if (cand_id) {
        $.ajax({
            url: "{{ url('/fetch-student-data') }}/" + cand_id,
            method: "GET",
            success: function(response) {
                $('#student_data_container').html(response.html);

            },
            error: function() {
                alert('Error loading student data.');
            }
        });
    } else {
        $('#student_data_container').html('');
    }
});
$('input[name="student_type"]').on('change', function() {
    if ($(this).val() === 'walkin') {
        $('#student_data_container').hide();
    } else {
        $('#student_data_container').show();
    }
});

// Optional: trigger once on page load
$(document).ready(function() {
    $('input[name="student_type"]:checked').trigger('change');
});

function calculateGap() {
    const completionYear = parseInt(document.getElementById('completionYear').value);
    const currentYear = new Date().getFullYear();
    const studyGapInput = document.getElementById('inputstudygap');

    if (!isNaN(completionYear) && completionYear <= currentYear) {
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


$(document).ready(function() {
    $('.degr-dd').on('change', function() {
        var iddegree = this.value;
        $(".degname-dd").html('');
        $.ajax({
            url: "{{url('fetchdegreenames')}}",
            type: "POST",
            data: {
                deg_lvl: iddegree,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.degname-dd').html(
                    '<option value="">Select Degree</option>');
                $.each(result.degree, function(key, value) {
                    $(".degname-dd").append('<option value="' + value
                        .deg_name + '">' + value.deg_name +
                        '</option>');
                });
            }
        });
    });
});
// type 
$('.cand-dd').on('change', function() {
    var iddegree = this.value;
    $(".type-dd").html('');

    $.ajax({
        url: "{{url('fetchdegreetypes')}}",
        type: "POST",
        data: {
            deg_type: iddegree, // candidate ID bhej rahe ho
            _token: '{{csrf_token()}}'
        },
        dataType: 'json',
        success: function(result) {
            console.log(result);
            $('.type-dd').html('<option value="">Select Degree Type</option>');
            $.each(result.degree, function(key, value) {
                $(".type-dd").append('<option value="' + value.id + '">' + value.type_name +
                    '</option>');
            });
        }
    });
});

function calculateAge(mytime) {
    var age_date = mytime.value;
    $('#inputagelimit').val(getAge(age_date));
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
</script>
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

function calculatePercentage(input) {
    const marksInputs = document.querySelectorAll('input[name="deg_marks"]');
    const totalInputs = document.querySelectorAll('input[name="deg_totalmarks"]');
    const percentInputs = document.querySelectorAll('input[name="deg_pre_percentage"]');

    let index = -1;

    if (input.name === 'deg_marks') {
        marksInputs.forEach((el, i) => {
            if (el === input) index = i;
        });
    } else if (input.name === 'deg_totalmarks') {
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
$(document).ready(function() {
    $('#inputconname').select2({
        placeholder: "Select Country"
    });
});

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
</script>

@endsection