@extends('layouts.master')
@section('content')
<style>
.form-control {
    font-size: 14px;
    border-color: #000000;
    padding: .6rem 1rem;
    height: inherit !important
}

.select {
    font-size: 14px;
    border-color: #000000;
    padding: .6rem 1rem;
    height: inherit !important
}

.form-check {
    display: flex;
    align-items: left;

    gap: 3px;
    margin-top: 2px;
}

.form-check-input[type="radio"] {
    appearance: auto !important;
    opacity: 1 !important;
    position: static !important;
    width: auto !important;
    height: auto !important;
    margin-top: 0 !important;
    margin-left: 0 !important;
}

#intake+.select2-container .select2-selection {
    border: 1px solid #000000;
}

#uni_branch_camp+.select2-container .select2-selection {
    border: 1px solid #000000;
}

.form-check-label {
    margin-right: 2px;
    font-size: 14px;
}

.error-field {
    border: 2px solid red;
}

select option:first-child {
    color: #6c757d !important;
    /* Placeholder gray color like Bootstrap */
    font-size: 0.875rem;
    /* Same as form-control-sm */
    font-family: inherit;
}

select.form-control::placeholder {
    color: #6c757d;
    font-size: 0.875rem;
}

.year-input-wrapper {
    position: relative;
}

.year-input-wrapper input {
    padding-right: 70px;
    /* space for 'Years' text */
}

.year-suffix {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    right: 35px;
    /* shift away from spinner arrows */
    pointer-events: none;
    color: #555;
    font-size: 14px;
}
</style>
<div class="form-outer" style="margin-top:7%;">
    <form id="msform" novalidate>
        @csrf
        <div class="card">
            <div class="card-header  text-white" style="background-color: #00BFFF;">Degree Program</div>
            <div class="card-body">
                <div class="row">

                    <div class="col-md-6">
                        <label for="contact">Institute <strong class="text-danger">*</strong></label>
                        <div class="d-flex align-items-center">
                            <select name="uni_main_camp" class="form-control form-control-sm uni-dd me-2" required
                                id="uni_main_camp" style="flex: 1;">
                                <option value="">Please Select Institute</option>
                                @foreach($university as $list)
                                <option value="{{$list->id}}">{{$list->uni_name}}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#addinstituteModal"
                                type="button">+</button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="contact">Campus</label>
                        <select name="uni_branch_camp[]" multiple class="form-control form-control-sm"
                            id="uni_branch_camp">
                            <option value="">Please Select Campus</option>
                        </select>

                    </div>
                    <div class="col-md-6">
                        <label for="degree">Degree Type <strong class="text-danger">*</strong></label>
                        <div class="d-flex align-items-center">
                            <select name="type_name" id="type_name" class="form-control form-control-sm me-2" required
                                style="flex: 1;">
                                <option value="">Select Degree Type</option>
                                @foreach($type as $data)
                                <option value="{{$data->id}}">{{$data->type_name}}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#adddegreetypeModal"
                                type="button">+</button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="degree">Degree Level&nbsp;<strong class="text-danger">*</strong></label>
                        <div class="d-flex align-items-center">
                            <select name="crs_deg" id="degree" class="form-control form-control-sm deg-dd me-2"
                                required>
                                <option value="">Please Select Degree Level</option>
                                @foreach($level as $data)
                                <option value="{{$data->id}}">{{$data->deglvl_name}}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-success" data-toggle="modal"
                                data-target="#adddegreelevelModal" type="button">+</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="degree">Course&nbsp;<strong class="text-danger">*</strong></label>
                        <div class="d-flex align-items-center">
                            <select name="crs_id" id="crs_name" class="form-control form-control-sm crs-dd me-2"
                                required>
                                <option value="">Select Course</option>
                            </select>
                            <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#addcourseModal"
                                type="button">+</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="email">Marks Percentage<strong class="text-danger">*</strong></label>
                        <input type="text" name="uni_criteria" id="inputpercent" class="form-control form-control-sm"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label for="contact">
                            Available Intakes
                        </label>
                        <select name="uni_intake[]" multiple class="form-control form-control-sm" id="intake">
                            <option value="">Please Select Intake</option>
                            <option value="January">January</option>
                            <option value="February">February</option>
                            <option value="March">March</option>
                            <option value="April">April</option>
                            <option value="May">May</option>
                            <option value="June">June</option>
                            <option value="July">July</option>
                            <option value="August">August</option>
                            <option value="September">September</option>
                            <option value="October">October</option>
                            <option value="November">November</option>
                            <option value="December">December</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <div id="intake-deadlines"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="comp_exp_years">Study Gap</label>
                        <div class="year-input-wrapper">
                            <input type="test" min="0" name="uni_comp_exp_years" id="comp_exp_years"
                                class="form-control form-control-sm" placeholder="Enter number of years"
                                oninput="updateYearSuffix(this.value)">
                            <span class="year-suffix" id="yearSuffix"></span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label style="font-size:14px;" class="fieldlabels">Total Fee</label>
                        <input style="height: 30px;font-size:12px;" type="text" name="feeschlr_crs"
                            class="form-control form-control-sm" maxlength="254" id="feeschlr_crs">
                    </div>
                    <div class="col-md-6">
                        <label style="font-size:14px;" class="fieldlabels">Initial Deposit</label>
                        <input style="height: 30px;font-size:12px;" type="text" name="feeschlr_ini_depst"
                            class="form-control form-control-sm" maxlength="254" id="feeschlr_ini_depst">
                    </div>
                    <div class="col-md-6">
                        <label style="font-size:14px;" class="fieldlabels">Financial Term</label>
                        <input style="height: 30px;font-size:12px;" type="text" name="feeschlr_finan_term"
                            class="form-control form-control-sm" maxlength="254" id="feeschlr_finan_term">
                    </div>
                    <div class="col-md-6">
                        <label for="degree">Scholarship</label>
                        <select name="schlr_id" id="schlr_name" class="form-control form-control-sm schlr-dd">
                            <option value="">Select Scholarship</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="degree">Scholarship Type</label>
                        <input style="height: 30px;font-size:12px;" type="text" name="schlr_type"
                            class="form-control form-control-sm" maxlength="254" id="schlr_type" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="degree">Scholarship Amount</label>
                        <input style="height: 30px;font-size:12px;" type="text" name="schlr_amount"
                            class="form-control form-control-sm" maxlength="254" id="schlr_amount" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="phone">Is Spouses Allowed?</label>
                        <div class="form-check">
                            &nbsp;&nbsp;&nbsp;
                            <input type="radio" class="form-check-input" id="yesPgDeg" name="uni_pg_deg" value="Yes"
                                required>
                            <label class="form-check-label" for="yesPgDeg">Yes</label>&nbsp;&nbsp;&nbsp;
                            <input type="radio" checked class="form-check-input" id="noPgDeg" name="uni_pg_deg"
                                value="No" required>
                            <label class="form-check-label" for="noPgDeg">No</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label style="font-size:14px;" class="fieldlabels">MOI Accepted?</label>
                        <div class="form-check">
                            &nbsp;&nbsp;&nbsp;
                            <input type="radio" class="form-check-input" id="yesmoi_accepted" name="test_moi_accepted"
                                value="Yes" required>
                            <label class="form-check-label mb-1" for="yesmoi_accepted">Yes</label>&nbsp;&nbsp;&nbsp;
                            <input type="radio" checked class="form-check-input" id="nomoi_accepted"
                                name="test_moi_accepted" value="No" required>
                            <label class="form-check-label mb-1" for="nomoi_accepted">No</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label style="font-size:14px;" class="fieldlabels">English Language Test</label>
                        <div class="form-check">
                            &nbsp;&nbsp;&nbsp;
                            <input type="radio" class="form-check-input" id="yesengtst" name="engtst_type" value="Yes"
                                required>
                            <label class="form-check-label mb-1" for="yesengtst">Yes</label>&nbsp;&nbsp;&nbsp;
                            <input type="radio" checked class="form-check-input" id="noengtst" name="engtst_type"
                                value="No" required>
                            <label class="form-check-label mb-1" for="noengtst">No</label>
                        </div>
                    </div>
                </div>
                <!-- IELTS -->
                <div class="row">
                    <div class="col-md-2 mb-3 test-section">
                        <label><input type="checkbox" name="ielts" onchange="toggleTestOptions('ielts', this.checked)">
                            IELTS</label>
                        <div id="ieltsOptions" style="display: none; margin-top: 10px;">
                            <label><input type="radio" name="ieltsRadio" value="Yes" checked
                                    onclick="toggleInputField('ieltsBands', true)">
                                Yes</label>
                            <label><input type="radio" name="ieltsRadio" value="No"
                                    onclick="toggleInputField('ieltsBands', false)">
                                No</label>
                            <div id="ieltsBands" style="display: none; margin-top: 5px;">
                                <label>Bands: <input type="text" name="ieltsBandsInput"
                                        class="form-control form-control-sm score-input" maxlength="14"></label>
                            </div>
                        </div>
                    </div>

                    <!-- PTE -->
                    <div class="col-md-2 mb-3 test-section">
                        <label><input type="checkbox" name="pte" onchange="toggleTestOptions('pte', this.checked)">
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
                                        class="form-control form-control-sm score-input" maxlength="14"></label>
                            </div>
                        </div>
                    </div>

                    <!-- Language Cert -->
                    <div class="col-md-2 mb-3 test-section">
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
                                        class="form-control form-control-sm score-input" maxlength="14"></label>
                            </div>
                        </div>
                    </div>

                    <!-- Oxford ELTs -->
                    <div class="col-md-2 mb-3 test-section">
                        <label><input type="checkbox" name="oxford"
                                onchange="toggleTestOptions('oxford', this.checked)"> Oxford
                            ELLT</label>
                        <div id="oxfordOptions" style="display: none; margin-top: 10px;">
                            <label><input type="radio" name="oxfordRadio" value="Yes"
                                    onclick="toggleInputField('oxfordScore', true)" checked>
                                Yes</label>
                            <label><input type="radio" name="oxfordRadio" value="No"
                                    onclick="toggleInputField('oxfordScore', false)"> No</label>
                            <div id="oxfordScore" style="display: none; margin-top: 5px;">
                                <label>Score: <input type="text" name="oxfordScoreInput"
                                        class="form-control form-control-sm score-input " maxlength="14"></label>
                            </div>
                        </div>
                    </div>
                    <!-- Other -->
                    <div class="col-md-2 mb-3 test-section">
                        <label><input type="checkbox" name="other" onchange="toggleOtherInput(this.checked)">
                            Other</label>
                        <div id="otherInputDiv" style="display: none; margin-top: 10px;">
                            <label>Test Name: <input type="text" name="otherTestName"
                                    class="form-control form-control-sm alphanum-input" required maxlength="30"></label>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Submit Button -->
            <div class="text-center mt-4">
                <button type="submit" id="btn_save" class="btn btn-primary">SAVE</button>
            </div>
        </div>
    </form>
</div>
<!-- modals  -->
<!--Add institute Modal -->
<div class="modal fade bd-example-modal-lg" id="addinstituteModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%">
                </div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Institute</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="add_University_form">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label for="emp_name">Country &nbsp;<strong class="text-danger">*</strong></label>
                            <select name="con_id" class="form-control form-control-sm con-dd" required id="con_name">
                                <option value="">Select Country</option>
                                @foreach($country as $list)
                                <option value="{{$list->id}}">{{$list->con_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="emp_name">State &nbsp;<strong class="text-danger">*</strong></label>
                            <select name="state_id" class="form-control form-control-sm state-dd" required id="st_name">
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
                            <label for="emp_name">Institute Name &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" autofocus name="uni_name" class="form-control form-control-sm" id=""
                                required>
                        </div>
                        <div class="col-md-6">
                            <label for="email">Institute Address&nbsp;<strong class="text-danger">*</strong></label>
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
<!-- add degree type modal -->
<div class="modal fade bd-example-modal-lg" id="adddegreetypeModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%">
                </div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Degree Type</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="add_type_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg">
                            <label for="fname">Degree Type&nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" id="add_type_name" name="type_name" class="form-control form-control-sm"
                                required>
                            <small id="type_name_message" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="modal-footer" id="typemodal-footer">

                        <button type="submit" class="btn btn-sm btn-primary" id="add_type_btn">Add Degree Type</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- add degree level modal -->
<div class="modal fade bd-example-modal-lg" id="adddegreelevelModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%">
                </div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Degree level</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="add_form">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <label for="Store">Degree Level&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" name="deglvl_name" class="form-control form-control-sm"
                                required>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <br>
                                <button type="submit" class="btn btn-sm btn-primary" id="add_btn">Add
                                    Degree Level</button>
                            </center>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- add course modal -->
<div class="modal fade bd-example-modal-lg" id="addcourseModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%">
                </div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Course</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="add_Course_form">
                    @csrf
                    <div class="row">
                        {{-- University Name --}}
                        <div class="col-md-6">
                            <label for="uni_id">University Name &nbsp;<strong class="text-danger">*</strong></label>
                            <select name="uni_id" class="form-control form-control-sm" required id="uni_id">
                                <option value="">Select University</option>
                                @foreach($university as $list)
                                <option value="{{$list->id}}">{{$list->uni_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Degree --}}
                        <div class="col-md-6">
                            <label for="degree">Degree Type&nbsp;<strong class="text-danger">*</strong></label>
                            <select name="type_name" id="type_name" class="form-control form-control-sm" required>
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
                            <label for="crs_name">Course Name &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="crs_name" class="form-control form-control-sm" required>
                        </div>
                        {{-- Duration --}}
                        <div class="col-md-6 mt-2">
                            <label for="duration">Duration &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="crs_duration" id="duration" class="form-control form-control-sm"
                                required>
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="course_fee">Course Fee &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="crs_fee" id="crs_fee" class="form-control form-control-sm" required
                                oninput="validateFee(this)">
                        </div>
                        <div class="modal-footer mt-3">
                            <button type="submit" class="btn btn-sm btn-primary" id="add_deg_btn">Add
                                Course</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Script for ajax -->
@endsection
@section('Scripts')




<script>
$(document).ready(function() {
    $('#intake').select2({
        placeholder: "Please Select Intake"
    });
});
</script>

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
//Text Only 
$('.txtonly').keypress(function(e) {
    var regex = /^[a-zA-Z ]*$/;
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {

        return true;
    } else {
        e.preventDefault();
        alert('Please enter alphabets only')
        return false;
    }
});

function testInput(event) {
    var value = String.fromCharCode(event.which);
    var pattern = new RegExp(/[a-zåäö ]/i);
    return pattern.test(value);
}
$('.my-field').bind('keypress', testInput);
</script>
<script>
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
</script>
<script>
$(document).ready(function() {
    $('#uni_main_camp').on('change', function() {
        var idCountry = this.value;
        $(".schlr-dd").html('');
        $.ajax({
            url: "{{url('fetchschloarships')}}",
            type: "POST",
            data: {
                uni_main_camp: idCountry,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.schlr-dd').html('<option value="">Select Scholarship</option>');
                $.each(result.uni, function(key, value) {
                    $(".schlr-dd").append(
                        '<option value="' + value.id + '" data-type="' + value
                        .schlr_type + '" data-amount="' + value.schlr_amount +
                        '">' + value.schlr_name + '</option>'
                    );
                });
            }
        });
    });
    $(document).on('change', '.schlr-dd', function() {
        var selected = $(this).find('option:selected');
        var type = selected.data('type') || '';
        var amount = selected.data('amount') || '';

        $('#schlr_type').val(type);
        $('#schlr_amount').val(amount);
    });
});
$(document).ready(function() {
    $('#uni_main_camp').on('change', function() {
        var instituteId = $(this).val();
        if (instituteId !== '') {
            $.ajax({
                url: '/get-campuses/' + instituteId,
                type: 'GET',
                success: function(campuses) {
                    $('#uni_branch_camp').empty().append(
                        '<option value="">Please Select Campus</option>');
                    $.each(campuses, function(index, campus) {
                        $('#uni_branch_camp').append('<option value="' + campus +
                            '">' + campus + '</option>');
                    });
                },
                error: function() {
                    $('#uni_branch_camp').html(
                        '<option value="">No Campuses Found</option>');
                }
            });
        } else {
            $('#uni_branch_camp').html('<option value="">Please Select Campus</option>');
        }
    });
});


// dynamic dropdown
$(document).ready(function() {

    // When university OR degree changes, trigger course load
    function loadCourses() {
        var universityId = $('#uni_main_camp').val();
        var degreeLevel = $('#degree').val();
        var degreetype = $('#type_name').val();

        if (universityId && degreeLevel && degreetype) {
            $.ajax({
                url: "{{url('fetchcoursedd')}}",
                type: "POST",
                data: {
                    university_id: universityId,
                    crs_deg: degreeLevel,
                    crs_type: degreetype,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function(result) {
                    $('.crs-dd').html('<option value="">Select Course</option>');
                    $.each(result.courses, function(key, value) {
                        $('.crs-dd').append('<option value="' + value.id + '">' + value
                            .crs_name + '</option>');
                    });
                }
            });
        } else {
            $('.crs-dd').html('<option value="">Select Course</option>');
        }
    }

    // Listen to both dropdowns
    $('#uni_main_camp').on('change', function() {
        loadCourses();
    });

    $('#degree').on('change', function() {
        loadCourses();
    });
});
</script>
<!-- required script -->
<script>
$('#msform').submit(function(e) {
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
        $('#msform').find(':input[required]:visible').each(function() {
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
        const fd = new FormData($('#msform')[0]);

        $('#btn_save').text('Adding...').prop('disabled', true);

        $.ajax({
            method: 'POST',
            url: "{{ route('storefeatures') }}",
            data: fd,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.status === 200) {
                    swal('Added!', 'Features added successfully.', 'success');
                    window.location.href = res.url;
                }
            }
        });
    }, 300); // Delay to allow accordion animation
});
document.addEventListener('DOMContentLoaded', function() {
    const percentInput = document.getElementById('inputpercent');

    // On input
    percentInput.addEventListener('input', function() {
        let value = this.value.replace(/[^0-9.]/g, '');

        // Allow only one decimal
        const parts = value.split('.');
        let beforeDecimal = parts[0].slice(0, 3); // max 3 digits
        let afterDecimal = parts[1] ? parts[1].slice(0, 2) : '';

        let combined = beforeDecimal;
        if (parts.length > 1) {
            combined += '.' + afterDecimal;
        }

        // Convert to number to apply max check
        let num = parseFloat(combined);
        if (!isNaN(num) && num > 100) {
            combined = '100';
        }

        this.value = combined;
    });

    // On blur – add % sign and fix to 2 decimal places
    percentInput.addEventListener('blur', function() {
        let value = this.value.replace(/[^0-9.]/g, '');
        if (value === '') return;

        let num = parseFloat(value);
        if (isNaN(num)) {
            this.value = '';
            return;
        }

        if (num > 100) num = 100;

        this.value = num.toFixed(2) + '%';
    });

    // On focus – remove % sign so user can edit
    percentInput.addEventListener('focus', function() {
        this.value = this.value.replace('%', '');
    });

    // Prevent % from being typed
    percentInput.addEventListener('keydown', function(e) {
        if (e.key === '%') {
            e.preventDefault();
        }
    });
});

function handleengtstChange() {
    const isAccepted = document.getElementById('yesengtst').checked;
    const testSections = document.querySelectorAll('.test-section');

    testSections.forEach(section => {
        const checkbox = section.querySelector('input[type="checkbox"]');
        const radios = section.querySelectorAll('input[type="radio"]');
        const textInputs = section.querySelectorAll('input[type="text"]');
        const hiddenDivs = section.querySelectorAll('div[id$="Score"], div[id$="Bands"], #otherInputDiv');

        if (isAccepted) {
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
            if (checkbox) checkbox.checked = false;

            radios.forEach(r => {
                if (r.value === "Yes") r.checked = true;
            });

            textInputs.forEach(input => input.value = '');

            hiddenDivs.forEach(div => {
                div.style.display = 'none';
            });
        }
    });
}

function toggleTestOptions(testName, isChecked) {
    const options = document.getElementById(testName + 'Options');
    if (!isChecked) {
        // Reset when unchecked
        const section = options.closest('.test-section');
        const radios = section.querySelectorAll('input[type="radio"]');
        const textInputs = section.querySelectorAll('input[type="text"]');
        const hiddenDivs = section.querySelectorAll('div[id$="Score"], div[id$="Bands"], #otherInputDiv');

        radios.forEach(r => {
            if (r.value === "Yes") r.checked = true;
        });

        textInputs.forEach(input => input.value = '');
        hiddenDivs.forEach(div => div.style.display = 'none');
    }

    options.style.display = isChecked ? 'block' : 'none';

    if (isChecked) {
        // Check if "Yes" radio is already selected and show the input field
        const yesRadio = options.querySelector('input[type="radio"][value="Yes"]');
        if (yesRadio && yesRadio.checked) {
            const inputDivId = testName === 'ielts' ? 'ieltsBands' :
                testName === 'pte' ? 'pteScore' :
                testName === 'langcert' ? 'langcertScore' :
                testName === 'oxford' ? 'oxfordScore' :
                '';
            if (inputDivId) toggleInputField(inputDivId, true);
        }
    }
}


function toggleInputField(inputId, show) {
    const inputDiv = document.getElementById(inputId);
    inputDiv.style.display = show ? 'block' : 'none';
    if (!show) {
        // Clear input when hidden
        const input = inputDiv.querySelector('input[type="text"]');
        if (input) input.value = '';
    }
}

function toggleOtherInput(isChecked) {
    const otherDiv = document.getElementById('otherInputDiv');
    otherDiv.style.display = isChecked ? 'block' : 'none';
    if (!isChecked) {
        const input = otherDiv.querySelector('input[type="text"]');
        if (input) input.value = '';
    }
}

document.addEventListener('input', function(e) {
    if (e.target.classList.contains('score-input')) {
        let value = e.target.value;

        // Remove non-numeric and keep only one dot
        value = value.replace(/[^0-9.]/g, '');
        let parts = value.split('.');

        let beforeDot = parts[0].slice(0, 11); // up to 11 digits before dot
        let afterDot = parts[1] ? parts[1].slice(0, 2) : '';

        if (value.includes('.')) {
            value = beforeDot + '.' + afterDot;
        } else {
            value = beforeDot;
        }

        // Limit total length to 14 (11 + 1 + 2)
        if (value.length > 14) {
            value = value.slice(0, 14);
        }

        e.target.value = value;
    }

    // Alphanumeric input for "Other Test"
    if (e.target.classList.contains('alphanum-input')) {
        e.target.value = e.target.value.replace(/[^a-zA-Z0-9\s]/g, '');
    }
});



document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('yesengtst').addEventListener('change', handleengtstChange);
    document.getElementById('noengtst').addEventListener('change', handleengtstChange);

    handleengtstChange(); // Apply on page load
});
$(document).ready(function() {
    $('#intake').on('change', function() {
        let selectedIntakes = $(this).val();
        let container = $('#intake-deadlines');
        container.empty();

        if (selectedIntakes && selectedIntakes.length > 0) {
            let rowDiv = null;

            selectedIntakes.forEach(function(intake, index) {
                if (index % 2 === 0) {
                    rowDiv = $('<div class="row mb-2"></div>');
                    container.append(rowDiv);
                }

                let inputId = `deadline-${intake}`;

                let field = `
                    <div class="col-md-6">
                        <label>${intake} Deadline</label>
                        <input type="text" id="${inputId}" name="uni_intake_deadline[${intake}]" class="form-control form-control-sm day-month-picker" placeholder="dd/mm" autocomplete="off" required>
                    </div>
                `;

                rowDiv.append(field);
            });

            // Add empty column if odd number
            if (selectedIntakes.length % 2 !== 0) {
                rowDiv.append('<div class="col-md-6"></div>');
            }

            // Initialize datepickers after DOM is updated
            $('.day-month-picker').datepicker({
                dateFormat: "dd/mm",
                changeMonth: true,
                changeYear: false,
                showButtonPanel: true,
                onClose: function(dateText, inst) {
                    let selectedDate = $(this).datepicker('getDate');
                    if (selectedDate) {
                        const day = String(selectedDate.getDate()).padStart(2, '0');
                        const month = String(selectedDate.getMonth() + 1).padStart(2, '0');
                        $(this).val(day + "/" + month);
                    }
                },
                beforeShow: function(input, inst) {
                    setTimeout(function() {
                        $(inst.dpDiv).find('.ui-datepicker-year').hide();
                    }, 1);
                }
            });
        }
    });
});
$(document).ready(function() {
    $('#uni_branch_camp').select2({
        placeholder: "Please Select Campus",
        allowClear: true
    });
});
// study gap
function updateYearSuffix(val) {
    const suffix = document.getElementById('yearSuffix');
    const num = parseInt(val);
    if (!val || num === 0) {
        suffix.textContent = '';
    } else if (num === 1) {
        suffix.textContent = 'Year';
    } else {
        suffix.textContent = 'Years';
    }
}
/* ajax */
/* dynamic fetch university */
fetchcomboinstitute();

function fetchcomboinstitute() {
    $.ajax({
        url: "{{route('fetchcomboinstitute')}}",
        method: 'get',
        success: function(res) {

            output = '<option value="">--Please select Institute--</option>';
            for (i = 0; i < res.length; i++) {
                output += '<option value="' + res[i].id + '">' + res[i].uni_name + '</option>';
            }
            $('#uni_main_camp').html(output);
        }
    })
}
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
            if (res.status == 200) {
                $('#addinstituteModal').modal('hide');
                swal(
                    'Added!',
                    'Institute record has been added successfully',
                    'success'
                )
                fetchcomboinstitute();
                $('#add_uni_btn').text('Add Institute');
                $("#add_uni_btn").prop('disabled', false);
                $('#add_University_form')[0].reset();
                $('#addinstituteModal').find(':focus').blur(); // Remove focus
                    $('#addinstituteModal').hide(); // Hide the modal
                    $('.modal-backdrop').remove(); // Remove dark overlay
                    $('body').removeClass('modal-open'); // Restore scroll behavior
                    $('#addinstituteModal').removeAttr(
                    'aria-hidden'); // (Optional) Remove ARIA attribute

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


/* dynamic fetch university */
fetchcombotype();

function fetchcombotype() {
    $.ajax({
        url: "{{route('fetchcombotype')}}",
        method: 'get',
        success: function(res) {

            output = '<option value="">--Please select Type--</option>';
            for (i = 0; i < res.length; i++) {
                output += '<option value="' + res[i].id + '">' + res[i].type_name + '</option>';
            }
            $('#type_name').html(output);
        }
    })
}

function uniquetype(unique_type) {
    var unique;
    $.ajax({
        method: 'post',
        url: 'uniquetype',
        async: false,
        data: {
            type: unique_type,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            if (res.status == 'unique') {
                unique = JSON.parse(true)
            } else if (res.status == 'non-unique') {
                unique = JSON.parse(false)
            }
        }
    });
    return unique;
}
//add Type
$('#add_type_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    if (uniquetype($('#add_type_name').val())) {
        $('#add_type_btn').text('Adding...');
        $("#add_type_btn").prop('disabled', true);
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
            url: "{{route('addtype')}}",
            data: cd,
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
                        'Added!',
                        'Degree Type has been added successfully',
                        'success'
                    )
                    fetchcombotype();
                    $('#add_type_btn').text('Add Type');
                    $("#add_type_btn").prop('disabled', false);
                    $('#type_name_message').html('')
                    $('#add_type_form')[0].reset();
                    $('#adddegreetypeModal').find(':focus').blur(); // Remove focus
                    $('#adddegreetypeModal').hide(); // Hide the modal
                    $('.modal-backdrop').remove(); // Remove dark overlay
                    $('body').removeClass('modal-open'); // Restore scroll behavior
                    $('#adddegreetypeModal').removeAttr(
                    'aria-hidden'); // (Optional) Remove ARIA attribute
                }
            }
        })
    } else {
        $('#type_name_message').html('This type already exists')
    }
})
fetchcombolevel();

function fetchcombolevel() {
    $.ajax({
        url: "{{route('fetchcombolevel')}}",
        method: 'get',
        success: function(res) {

            output = '<option value="">--Please select Degree level--</option>';
            for (i = 0; i < res.length; i++) {
                output += '<option value="' + res[i].id + '">' + res[i].deglvl_name + '</option>';
            }
            $('#degree').html(output);
        }
    })
}
$(document).ready(function() {
    $("#add_form").on("submit", function(e) {
        $('#add_btn').attr('disabled', true);
        e.preventDefault();
        var data = new FormData(this);

        $.ajax({
            type: "POST",
            url: "{{route('adddegreelevel')}}",
            data: data,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {

                if (response.status === 201) {
                    swal(
                        'Warning',
                        'Degree Level already Exist',
                        'warning'
                    )
                    $('#add_btn').attr('disabled', false);
                } else {
                    // Hide the modal safely without blur/overlay issues
                    $('#adddegreelevelModal').find(':focus').blur(); // Remove focus
                    $('#adddegreelevelModal').hide(); // Hide the modal
                    $('.modal-backdrop').remove(); // Remove dark overlay
                    $('body').removeClass('modal-open'); // Restore scroll behavior
                    $('#adddegreelevelModal').removeAttr(
                    'aria-hidden'); // (Optional) Remove ARIA attribute
                    /* $('#branch_id').val('').trigger('change');
                    $('#store_id').val('').trigger('change'); */
                    $('#add_form')[0].reset();
                    swal({
                        title: 'Success',
                        text: 'Degree Level has been added successfully',
                        icon: 'success',
                    }).then(() => {
                        fetchcombolevel();
                        $('#add_btn').attr('disabled', false);
                        $('#adddegreelevelModal').modal('hide');
                    });

                }

            },
            error: function(error) {
                console.log(error)
                alert('Opps!..Something went wrong...!');
                $('#add_btn').attr('disabled', false);
            }
        });
    });
});
/* course  */
fetchcombocourse();

function fetchcombocourse() {
    $.ajax({
        url: "{{route('fetchcombocourse')}}",
        method: 'get',
        success: function(res) {

            output = '<option value="">--Please select course--</option>';
            for (i = 0; i < res.length; i++) {
                output += '<option value="' + res[i].id + '">' + res[i].crs_name + '</option>';
            }
            $('#crs_name').html(output);
        }
    })
}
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
                fetchcombocourse();
                $('#add_deg_btn').text('Add Course');
                $("#add_deg_btn").prop('disabled', false);
                $('#add_Course_form')[0].reset();

                $('#addcourseModal').find(':focus').blur(); // Remove focus
                    $('#addcourseModal').hide(); // Hide the modal
                    $('.modal-backdrop').remove(); // Remove dark overlay
                    $('body').removeClass('modal-open'); // Restore scroll behavior
                    $('#addcourseModal').removeAttr(
                    'aria-hidden'); // (Optional) Remove ARIA attribute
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
/* reset */
function reset() {
    $("#add_Course_form")[0].reset();
    $('#add_form')[0].reset();
    $("#add_type_form")[0].reset();
    $("#add_University_form")[0].reset();
}
</script>
@endsection