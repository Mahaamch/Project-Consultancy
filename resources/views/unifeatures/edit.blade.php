@php
$selectedType = null;
if (isset($pathway) && $pathway->pw_type == 'pathways') {
$selectedType = 'pathways';
} elseif (isset($foundation) && $foundation->fd_type == 'foundation') {
$selectedType = 'foundation';
} elseif (isset($topup) && $topup->topup_type == 'topup') {
$selectedType = 'topup';
}
@endphp

@extends('layouts.master')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.year-input-wrapper {
    position: relative;
}

.year-input-wrapper input {
    padding-right: 70px;
    /* space for 'Years' text */
}

#uni_branch_camp+.select2-container .select2-selection {
    border: 1px solid #000000;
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

.me-2 {
    margin-right: 10px;
    /* adjust to your needs */
}

#intake+.select2-container .select2-selection {
    border: 1px solid #000000;
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Degree Programs List</h4>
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
                    <a href="#">Update Degree Programs</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Update Degree Programs</h4>

                        </div>
                    </div>
                    <div class="card-body p-1">
                        <form id="edit_features_form">
                            @csrf
                            <input type="hidden" name="unifeature_id" id="unifeature_id" value="{{$uni->id}}">
                            <!-- uni features -->
                            <div class="row">
                                <div class="col-md-7 col-sm-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-star"></i><u> Main Features:</u></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contact">Institute <strong class="text-danger">*</strong></label>
                                    <div class="d-flex align-items-center">
                                        <select name="uni_main_camp" class="form-control form-control-sm uni-dd me-2"
                                            required id="uni_main_camp">
                                            <option value="">Please Select Institute</option>
                                            @foreach($all_universities as $list)
                                            <option value="{{ $list->id }}"
                                                {{ $list->id == $university->id ? 'selected' : '' }}>
                                                {{ $list->uni_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-success" data-toggle="modal"
                                            data-target="#addinstituteModal" type="button">+</button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contact">Campus</label>
                                    <select name="uni_branch_camp[]" id="uni_branch_camp"
                                        class="form-control form-control-sm" multiple>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="degree">Degree Type&nbsp;<strong class="text-danger">*</strong></label>
                                    <div class="d-flex align-items-center">
                                        <select name="type_name" id="type_name"
                                            class="form-control form-control-sm me-2" required>
                                            @foreach($type as $data)
                                            <option value="{{$data->id}}"
                                                {{ $data->id == $uni_crs->crs_type_id ? 'selected' : '' }}>
                                                {{$data->type_name}}
                                                @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-success" data-toggle="modal"
                                            data-target="#adddegreetypeModal" type="button">+</button>
                                    </div>
                                </div>
                                {{-- Degree Level Dropdown --}}
                                <div class="col-md-6">
                                    <label for="degree">Degree Level&nbsp;<strong class="text-danger">*</strong></label>
                                    <div class="d-flex align-items-center">
                                        <select name="crs_deg" id="degree" class="form-control form-control-sm deg-dd"
                                            required>
                                            @foreach($level as $data)
                                            <option value="{{$data->id}}"
                                                {{ $data->id == $university->uni_crs_deg_id ? 'selected' : '' }}>
                                                {{$data->deglvl_name}}
                                            </option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-success" data-toggle="modal"
                                            data-target="#adddegreelevelModal" type="button">+</button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="crs_name">Course&nbsp;<strong class="text-danger">*</strong></label>
                                    <div class="d-flex align-items-center">
                                        <select name="crs_id" id="crs_name"
                                            class="form-control form-control-sm crs-dd me-2" required>
                                            <option value="">Select Course</option>
                                        </select>
                                        <button class="btn btn-sm btn-success" data-toggle="modal"
                                            data-target="#addcourseModal" type="button">+</button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="email">Marks Percentage&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="text" name="uni_criteria" value="{{$uni->uni_criteria}}"
                                        class="form-control form-control-sm" required>
                                </div>
                                <!-- Intake dropdown -->
                                <div class="col-md-6">
                                    <label for="contact">Available Intakes</label>
                                    <select name="uni_intake[]" multiple id="intake"
                                        class="form-control form-control-sm">
                                        <option value="">Please Select Intake</option>
                                        @php
                                        $months =
                                        ['January','February','March','April','May','June','July','August','September','October','November','December'];
                                        @endphp
                                        @foreach($months as $month)
                                        <option value="{{ $month }}"
                                            {{ in_array($month, $selectedIntakes ?? []) ? 'selected' : '' }}>
                                            {{ $month }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Deadline fields container -->
                                <div class="col-md-12 mt-2">
                                    <div id="intake-deadlines"></div>
                                </div>
                                <!-- Hidden field for preloaded deadlines -->
                                <input type="hidden" id="old-deadlines" value='@json($deadlines ?? [])'>
                                <div class="col-md-6">
                                    <label for="comp_exp_years">Study Gap</label>
                                    <div class="year-input-wrapper" style="position: relative;">
                                        <input type="text" maxlength="2" name="uni_comp_exp"
                                            value="{{ preg_replace('/[^0-9]/', '', $uni->uni_comp_exp) }}"
                                            id="comp_exp_years" class="form-control form-control-sm"
                                            oninput="updateYearSuffix(this)">
                                        <span class="year-suffix" id="yearSuffix"
                                            style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); color: #555;"></span>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Initial Deposit</label>
                                    <input style="height: 30px;" type="text" name="feeschlr_ini_depst"
                                        value="{{ $fee ? $fee->feeschlr_ini_depst : '' }}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="feeschlr_ini_depst">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Total Fee</label>
                                    <input style="height: 30px;" type="text" name="feeschlr_crs"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{ $fee ? $fee->feeschlr_crs : '' }}" maxlength="254" id="feeschlr_crs">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Financial Term</label>
                                    <input style="height: 30px;" type="text" name="feeschlr_finan_term"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{ $fee ? $fee->feeschlr_finan_term : '' }}" maxlength="254"
                                        id="feeschlr_finan_term">
                                </div>
                                <input type="hidden" id="selected_scholarship_id" value="{{ $selectedScholarshipId }}">


                                <div class="col-md-6">
                                    <label for="degree">Scholarship&nbsp;</label>
                                    <select name="schlr_id" id="schlr_name"
                                        class="form-control form-control-sm schlr-dd">
                                        <option value="">Select Scholarship</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="degree">Scholarship Type&nbsp;</label>
                                    <input style="height: 30px;font-size:12px;" type="text" name="schlr_type"
                                        class="form-control form-control-sm" maxlength="254" readonly id="schlr_type">
                                </div>
                                <div class="col-md-6">
                                    <label for="degree">Scholarship Amount</label>
                                    <input style="height: 30px;font-size:12px;" type="text" name="schlr_amount"
                                        class="form-control form-control-sm" maxlength="254" readonly id="schlr_amount">
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Is allowed spouses?
                                    </label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesPgDeg" name="uni_pg_deg"
                                            value="Yes" {{ $uni->uni_pg_deg === 'Yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="yesPgDeg">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noPgDeg" name="uni_pg_deg"
                                            value="No" {{ $uni->uni_pg_deg === 'No' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="noPgDeg">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">MOI Accepted</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesmoi_accepted"
                                            name="moi_type" value="Yes"
                                            {{ $lang && $lang->moi_type === 'Yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="yesmoi_accepted">Yes</label>
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nomoi_accepted" name="moi_type"
                                            value="No" {{ $lang && $lang->moi_type === 'No' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="nomoi_accepted">No</label>
                                    </div>
                                </div>

                            </div>
                            <!-- <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-route"></i><u> MOI:</u></span>
                                    </div>
                                </div>

                            </div> -->
                            <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                        class="fas fa-book"></i><u>English Language Test:</u></span>
                            </div>
                            <div class="row">
                                {{-- IELTS --}}
                                <div class="col-md-4" style="margin-bottom: 15px;">
                                    <label>
                                        <input type="checkbox" id="ieltsCheckbox" name="ielts"
                                            {{ ($lang && $lang->engtst_ielts == 'Yes') ? 'checked' : '' }}>
                                        IELTS
                                    </label>
                                    @if ($lang && $lang->engtst_ielts == 'Yes')
                                    <div id="ieltsOptions" style="margin-left: 20px; margin-top: 5px;">
                                        <label>
                                            <input type="radio" name="ieltsRadio" value="Yes"
                                                {{ $lang->engtst_ieltsRadio == 'Yes' ? 'checked' : '' }}>
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="ieltsRadio" value="No"
                                                {{ $lang->engtst_ieltsRadio == 'No' ? 'checked' : '' }}>
                                            No
                                        </label>

                                        @if ($lang->engtst_ieltsRadio == 'Yes')
                                        <div id="ieltsBandsDiv" style="margin-top: 5px;">
                                            <label>Bands:
                                                <input type="text" name="ieltsBandsInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->engtst_ieltsBandsInput }}">
                                            </label>
                                        </div>
                                        @else
                                        <div id="ieltsBandsDiv" style="margin-top: 5px; display:none;">
                                            <label>Bands:
                                                <input type="text" name="ieltsBandsInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->engtst_ieltsBandsInput }}">
                                            </label>
                                        </div>
                                        @endif
                                    </div>
                                    @else
                                    <div id="ieltsOptions" style="margin-left: 20px; margin-top: 5px; display:none;">
                                        <label>
                                            <input type="radio" name="ieltsRadio" value="Yes">
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="ieltsRadio" value="No" checked>
                                            No
                                        </label>
                                        <div id="ieltsBandsDiv" style="margin-top: 5px; display:none;">
                                            <label>Bands:
                                                <input type="text" name="ieltsBandsInput"
                                                    class="form-control form-control-sm" value="">
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                {{-- pte --}}
                                <div class="col-md-4" style="margin-bottom: 15px;">
                                    <label>
                                        <input type="checkbox" id="pteCheckbox" name="pte"
                                            {{ ($lang && $lang->engtst_pte == 'Yes') ? 'checked' : '' }}>
                                        PTE
                                    </label>

                                    @if ($lang && $lang->engtst_pte == 'Yes')
                                    <div id="pteOptions" style="margin-left: 20px; margin-top: 5px;">
                                        <label>
                                            <input type="radio" name="pteRadio" value="Yes"
                                                {{ $lang->engtst_pteRadio == 'Yes' ? 'checked' : '' }}>
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="pteRadio" value="No"
                                                {{ $lang->engtst_pteRadio == 'No' ? 'checked' : '' }}>
                                            No
                                        </label>

                                        @if ($lang->engtst_pteRadio == 'Yes')
                                        <div id="pteScoreDiv" style="margin-top: 5px;">
                                            <label>Score:
                                                <input type="text" name="pteScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->engtst_pteScoreInput }}">
                                            </label>
                                        </div>
                                        @else
                                        <div id="pteScoreDiv" style="margin-top: 5px; display:none;">
                                            <label>Score:
                                                <input type="text" name="pteScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->engtst_pteScoreInput }}">
                                            </label>
                                        </div>
                                        @endif
                                    </div>
                                    @else
                                    <div id="pteOptions" style="margin-left: 20px; margin-top: 5px; display:none;">
                                        <label>
                                            <input type="radio" name="pteRadio" value="Yes">
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="pteRadio" value="No" checked>
                                            No
                                        </label>
                                        <div id="pteScoreDiv" style="margin-top: 5px; display:none;">
                                            <label>Score:
                                                <input type="text" name="pteScoreInput"
                                                    class="form-control form-control-sm" value="">
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                {{-- oxford --}}
                                <div class="col-md-4" style="margin-bottom: 15px;">
                                    <label>
                                        <input type="checkbox" id="oxfordCheckbox" name="oxford"
                                            {{ ($lang && $lang->engtst_oxford == 'Yes') ? 'checked' : '' }}>
                                        Oxford ELLT
                                    </label>

                                    @if ($lang && $lang->engtst_oxford == 'Yes')
                                    <div id="oxfordOptions" style="margin-left: 20px; margin-top: 5px;">
                                        <label>
                                            <input type="radio" name="oxfordRadio" value="Yes"
                                                {{ $lang->engtst_oxfordRadio == 'Yes' ? 'checked' : '' }}>
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="oxfordRadio" value="No"
                                                {{ $lang->engtst_oxfordRadio == 'No' ? 'checked' : '' }}>
                                            No
                                        </label>

                                        @if ($lang->engtst_oxfordRadio == 'Yes')
                                        <div id="oxfordScoreDiv" style="margin-top: 5px;">
                                            <label>Score:
                                                <input type="text" name="oxfordScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->engtst_oxfordScoreInput }}">
                                            </label>
                                        </div>
                                        @else
                                        <div id="oxfordScoreDiv" style="margin-top: 5px; display:none;">
                                            <label>Score:
                                                <input type="text" name="oxfordScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->engtst_oxfordScoreInput }}">
                                            </label>
                                        </div>
                                        @endif
                                    </div>
                                    @else
                                    <div id="oxfordOptions" style="margin-left: 20px; margin-top: 5px; display:none;">
                                        <label>
                                            <input type="radio" name="oxfordRadio" value="Yes">
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="oxfordRadio" value="No" checked>
                                            No
                                        </label>
                                        <div id="oxfordScoreDiv" style="margin-top: 5px; display:none;">
                                            <label>Score:
                                                <input type="text" name="oxfordScoreInput"
                                                    class="form-control form-control-sm" value="">
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                {{-- langauge cert --}}
                                <div class="col-md-4" style="margin-bottom: 15px;">
                                    <label>
                                        <input type="checkbox" id="langcertCheckbox" name="langcert"
                                            {{ ($lang && $lang->engtst_langcert == 'Yes') ? 'checked' : '' }}>
                                        Language Cert
                                    </label>

                                    @if ($lang && $lang->engtst_langcert == 'Yes')
                                    <div id="langcertOptions" style="margin-left: 20px; margin-top: 5px;">
                                        <label>
                                            <input type="radio" name="langcertRadio" value="Yes"
                                                {{ $lang->engtst_langcertRadio == 'Yes' ? 'checked' : '' }}>
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="langcertRadio" value="No"
                                                {{ $lang->engtst_langcertRadio == 'No' ? 'checked' : '' }}>
                                            No
                                        </label>

                                        @if ($lang->engtst_langcertRadio == 'Yes')
                                        <div id="langcertScoreDiv" style="margin-top: 5px;">
                                            <label>Score:
                                                <input type="text" name="langcertScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->engtst_langcertScoreInput }}">
                                            </label>
                                        </div>
                                        @else
                                        <div id="langcertScoreDiv" style="margin-top: 5px; display:none;">
                                            <label>Score:
                                                <input type="text" name="langcertScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->engtst_langcertScoreInput }}">
                                            </label>
                                        </div>
                                        @endif
                                    </div>
                                    @else
                                    <div id="langcertOptions" style="margin-left: 20px; margin-top: 5px; display:none;">
                                        <label>
                                            <input type="radio" name="langcertRadio" value="Yes">
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="langcertRadio" value="No" checked>
                                            No
                                        </label>
                                        <div id="langcertScoreDiv" style="margin-top: 5px; display:none;">
                                            <label>Score:
                                                <input type="text" name="langcertScoreInput"
                                                    class="form-control form-control-sm" value="">
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                {{-- Other --}}
                                <div class="col-md-4" style="margin-bottom: 15px;">
                                    <label>
                                        <input type="checkbox" id="otherCheckbox" name="othertest"
                                            {{ ($lang && $lang->engtst_othertest == 'Yes') ? 'checked' : '' }}>
                                        Other
                                    </label>

                                    @php
                                    $showInput = $lang && $lang->engtst_othertest == 'Yes' &&
                                    !empty($lang->engtst_otherTestName);
                                    @endphp

                                    <div id="otherTestNameDiv"
                                        style="margin-top: 5px; margin-left: 20px; {{ $showInput ? '' : 'display:none;' }}">
                                        <label>Test Name:
                                            <input type="text" name="otherTestName" class="form-control form-control-sm"
                                                value="{{ $lang->engtst_otherTestName ?? '' }}">
                                        </label>
                                    </div>
                                </div>

                            </div>
                            <div class="mb-2 mt-2">
                                <center>
                                    <button type="submit" class="btn btn-sm btn-success"
                                        id="edit_feature_btn">Update</button>
                                </center>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                                @foreach($universities as $list)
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
@endsection
@section('Scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$('#uni_branch_camp').select2({
    placeholder: "Please Select"
});

//update
$('#edit_features_form').submit(function(e) {
    e.preventDefault();

    // 🔧 Fix: Remove 'required' from all hidden or disabled inputs
    $(this).find(':input[required]').each(function() {
        if ($(this).is(':hidden') || $(this).is(':disabled')) {
            $(this).removeAttr('required');
        }
    });

    const fd = new FormData(this);
    $('#edit_feature_btn').text('Updating...');
    $("#edit_feature_btn").prop('disabled', true);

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
        url: "{{route('updatefeatures')}}",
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
                    'Record has been Updated successfully',
                    'success'
                )
                window.location.href = res.url;
                $('#edit_feature_btn').text('Update features');
                $("#edit_feature_btn").prop('disabled', false);
                $('#edit_features_form')[0].reset();
            }
        }
    });
});


$(document).ready(function() {
    $('.con-dd').on('change', function() {
        var idCountry = this.value;
        $("#uni_main_camp").html('');
        $.ajax({
            url: "{{url('fetchuniversities')}}",
            type: "POST",
            data: {
                con_id: idCountry,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('#uni_main_camp').html('<option value="">Select Univeristy</option>');
                $.each(result.uni, function(key, value) {
                    $("#uni_main_camp").append('<option value="' + value
                        .id + '">' + value.uni_name + '</option>');
                });
            }
        });
    });

});
$(document).ready(function() {
    var selectedCampuses = @json($selectedCampus ?? []); // Should be an array: ['Campus A', 'Campus B']

    $('#uni_main_camp').on('change', function() {
        var instituteId = $(this).val();
        if (instituteId !== '') {
            $.ajax({
                url: '/get-campuses/' + instituteId,
                type: 'GET',
                success: function(campuses) {
                    $('#uni_branch_camp').empty();

                    $.each(campuses, function(index, campus) {
                        var selected = selectedCampuses.includes(campus) ?
                            'selected' : '';
                        $('#uni_branch_camp').append('<option value="' + campus +
                            '" ' + selected + '>' + campus + '</option>');
                    });
                },
                error: function() {
                    $('#uni_branch_camp').html(
                        '<option value="">No Campuses Found</option>');
                }
            });
        } else {
            $('#uni_branch_camp').html('<option value="">Please Select</option>');
        }
    });

    // Trigger change for edit mode to load selected campuses
    if ($('#uni_main_camp').val()) {
        $('#uni_main_camp').trigger('change');
    }
});


// dynamic dropdown
function loadCourses() {
    let selectedCourse = @json($selectedCourseId ?? null);

    $.ajax({
        url: "{{ route('fetchcoursedd') }}",
        type: "GET",
        data: {
            university_id: $('#uni_main_camp').val(),
            crs_deg: $('#degree').val(),
            crs_type: $('#type_name').val()
        },
        success: function(result) {
            $('.crs-dd').empty().append('<option value="">Select Course</option>');

            $.each(result.courses, function(key, value) {
                let isSelected = (value.id == selectedCourse) ? 'selected' : '';
                $('.crs-dd').append(
                    `<option value="${value.id}" ${isSelected}>${value.crs_name}</option>`);
            });
        }
    });
}

setTimeout(() => {
    if ($('#uni_main_camp').val() && $('#degree').val() && $('#type_name').val()) {
        loadCourses();
    }
}, 200);


$('#type_name').on('change', function() {
    loadCourses();
});

// dynmaic dropdown for scholarship
$(document).ready(function() {
    let selectedScholarship = $('#selected_scholarship_id').val();

    function loadScholarship() {
        let universityId = $('#uni_main_camp').val();

        if (universityId) {
            $.ajax({
                url: "{{ url('fetchscholarshipdd') }}",
                type: "POST",
                data: {
                    university_id: universityId,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(res) {
                    let options = '<option value="">Select Scholarship</option>';

                    $.each(res.scholarships, function(index, scholarship) {
                        let selected = (scholarship.id == selectedScholarship) ?
                            'selected' : '';
                        options +=
                            `<option value="${scholarship.id}" data-type="${scholarship.schlr_type}" data-amount="${scholarship.schlr_amount}" ${selected}>${scholarship.schlr_name}</option>`;
                    });

                    $('.schlr-dd').html(options);

                    // Auto-fill type & amount
                    let selected = $(".schlr-dd option:selected");
                    $('#schlr_type').val(selected.data('type') || '');
                    $('#schlr_amount').val(selected.data('amount') || '');
                }
            });
        } else {
            $('.schlr-dd').html('<option value="">Select Scholarship</option>');
            $('#schlr_type').val('');
            $('#schlr_amount').val('');
        }
    }

    // Page load or university change
    if ($('#uni_main_camp').val()) {
        loadScholarship();
    }

    $('#uni_main_camp').on('change', function() {
        loadScholarship();
    });

    // Scholarship dropdown change
    $(document).on('change', '.schlr-dd', function() {
        let selected = $(this).find('option:selected');
        $('#schlr_type').val(selected.data('type') || '');
        $('#schlr_amount').val(selected.data('amount') || '');
    });
});

document.addEventListener('DOMContentLoaded', function() {
    toggleSection();

    document.getElementById('sectionSelector').addEventListener('change', toggleSection);
});
</script>
<!-- jQuery & Select2 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#intake').select2({
        placeholder: "Please Select Intake",
        closeOnSelect: false,
        hideSelected: false,
        width: '100%'
    });
});

$(document).ready(function() {

    function toggleInputDiv(radioName, inputDivId) {
        let selectedVal = $('input[name="' + radioName + '"]:checked').val();
        if (selectedVal === 'Yes') {
            $('#' + inputDivId).show();
        } else {
            $('#' + inputDivId).hide();
            // Clear the input value if 'No' selected
            $('#' + inputDivId + ' input').val('');
        }
    }

    // On checkbox toggle, show/hide radio options
    $('#ieltsCheckbox').change(function() {
        if ($(this).is(':checked')) {
            $('#ieltsOptions').show();
        } else {
            $('#ieltsOptions').hide();
            // Clear radios and inputs
            $('input[name="ieltsRadio"]').prop('checked', false);
            $('#ieltsBandsDiv input').val('');
            $('#ieltsBandsDiv').hide();
        }
    });

    $('#pteCheckbox').change(function() {
        if ($(this).is(':checked')) {
            $('#pteOptions').show();
        } else {
            $('#pteOptions').hide();
            $('input[name="pteRadio"]').prop('checked', false);
            $('#pteScoreDiv input').val('');
            $('#pteScoreDiv').hide();
        }
    });

    $('#oxfordCheckbox').change(function() {
        if ($(this).is(':checked')) {
            $('#oxfordOptions').show();
        } else {
            $('#oxfordOptions').hide();
            $('input[name="oxfordRadio"]').prop('checked', false);
            $('#oxfordScoreDiv input').val('');
            $('#oxfordScoreDiv').hide();
        }
    });

    $('#langcertCheckbox').change(function() {
        if ($(this).is(':checked')) {
            $('#langcertOptions').show();
        } else {
            $('#langcertOptions').hide();
            $('input[name="langcertRadio"]').prop('checked', false);
            $('#langcertScoreDiv input').val('');
            $('#langcertScoreDiv').hide();
        }
    });

    $('#otherCheckbox').change(function() {
        if ($(this).is(':checked')) {
            $('#otherOptions').show();
        } else {
            $('#otherOptions').hide();
            $('input[name="otherRadio"]').prop('checked', false);
            $('#otherTestNameDiv input').val('');
            $('#otherTestNameDiv').hide();
        }
    });

    // On radio change, toggle input field
    $('input[name="ieltsRadio"]').change(function() {
        toggleInputDiv('ieltsRadio', 'ieltsBandsDiv');
    });

    $('input[name="pteRadio"]').change(function() {
        toggleInputDiv('pteRadio', 'pteScoreDiv');
    });

    $('input[name="oxfordRadio"]').change(function() {
        toggleInputDiv('oxfordRadio', 'oxfordScoreDiv');
    });

    $('input[name="langcertRadio"]').change(function() {
        toggleInputDiv('langcertRadio', 'langcertScoreDiv');
    });

    /* $('input[name="otherRadio"]').change(function() {
        toggleInputDiv('otherRadio', 'otherTestNameDiv');
    }); */

    // Trigger on page load for initial states
    $('#ieltsCheckbox').trigger('change');
    $('#pteCheckbox').trigger('change');
    $('#oxfordCheckbox').trigger('change');
    $('#langcertCheckbox').trigger('change');
    $('#otherCheckbox').trigger('change');

    // Also trigger radio change to show/hide inputs correctly
    $('input[name="ieltsRadio"]:checked').trigger('change');
    $('input[name="pteRadio"]:checked').trigger('change');
    $('input[name="oxfordRadio"]:checked').trigger('change');
    $('input[name="langcertRadio"]:checked').trigger('change');
    /* $('input[name="otherRadio"]:checked').trigger('change'); */

});

function toggleInputDiv(radioName, inputDivId) {
    let selectedVal = $('input[name="' + radioName + '"]:checked').val();
    let $inputField = $('#' + inputDivId).find('input');

    if (selectedVal === 'Yes') {
        $('#' + inputDivId).show();
        $inputField.prop('required', true);
    } else {
        $('#' + inputDivId).hide();
        $inputField.prop('required', false);
        $inputField.val('');
    }
}

// Checkbox toggle
$('#ieltsCheckbox').change(function() {
    if ($(this).is(':checked')) {
        $('#ieltsOptions').show();
        toggleInputDiv('ieltsRadio', 'ieltsBandsDiv');
    } else {
        $('#ieltsOptions').hide();
        $('input[name="ieltsRadio"]').prop('checked', false);
        $('#ieltsBandsDiv input').prop('required', false).val('');
        $('#ieltsBandsDiv').hide();
    }
});

// Radio buttons change
$('input[name="ieltsRadio"]').change(function() {
    toggleInputDiv('ieltsRadio', 'ieltsBandsDiv');
});

// Initial call on page load
if ($('#ieltsCheckbox').is(':checked')) {
    $('#ieltsOptions').show();
    toggleInputDiv('ieltsRadio', 'ieltsBandsDiv');
} else {
    $('#ieltsOptions').hide();
    $('#ieltsBandsDiv input').prop('required', false);
    $('#ieltsBandsDiv').hide();
}
</script>
<script>
$(document).ready(function() {
    const oldDeadlines = JSON.parse($('#old-deadlines').val() || '{}');

    function initializeDatePickers() {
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

    function renderIntakeDeadlines(selectedIntakes) {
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
                let savedValue = oldDeadlines[intake] || '';

                let field = `
                    <div class="col-md-6">
                        <label>${intake} Deadline</label>
                        <input type="text" id="${inputId}" 
                            name="uni_intake_deadline[${intake}]" 
                            class="form-control form-control-sm day-month-picker" 
                            placeholder="dd/mm" value="${savedValue}" autocomplete="off" required>
                    </div>
                `;

                rowDiv.append(field);
            });

            if (selectedIntakes.length % 2 !== 0) {
                rowDiv.append('<div class="col-md-6"></div>');
            }

            initializeDatePickers();
        }
    }

    // Run on page load
    renderIntakeDeadlines($('#intake').val());

    // Also update when changed (including Select2)
    $('#intake').on('change select2:select select2:unselect', function() {
        renderIntakeDeadlines($(this).val());
    });
});

function updateYearSuffix(input) {
    // Remove any non-digit character from input (just in case)
    input.value = input.value.replace(/\D/g, '');

    const val = input.value;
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

// Run on page load for edit mode
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('comp_exp_years');
    updateYearSuffix(input);
});
/* ajax */
/* dynamic fetch university */
fetchcomboinstitute();

function fetchcomboinstitute() {
    $.ajax({
        url: "{{route('fetchcomboinstitute')}}",
        method: 'get',
        success: function(res) {
            let uniId = $('#uni_main_camp').val(); // ✅ get currently selected ID

            let output = '<option value="">--Please select Institute--</option>';
            for (let i = 0; i < res.length; i++) {
                let selected = (res[i].id == uniId) ? 'selected' : '';
                output += '<option value="' + res[i].id + '" ' + selected + '>' + res[i].uni_name +
                    '</option>';
            }
            $('#uni_main_camp').html(output);
        }
    });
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
            // ✅ Get the currently selected type ID before replacing options
            let selectedId = $('#type_name').val();

            let output = '<option value="">--Please select Type--</option>';
            for (let i = 0; i < res.length; i++) {
                let selected = (res[i].id == selectedId) ? 'selected' : '';
                output += '<option value="' + res[i].id + '" ' + selected + '>' + res[i].type_name +
                    '</option>';
            }
            $('#type_name').html(output);
        }
    });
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
        url: "{{ route('fetchcombolevel') }}",
        method: 'get',
        success: function(res) {
            // ✅ Get the currently selected value before rebuilding options
            let selectedId = $('#degree').val();

            let output = '<option value="">--Please select Degree level--</option>';
            for (let i = 0; i < res.length; i++) {
                let selected = (res[i].id == selectedId) ? 'selected' : '';
                output += '<option value="' + res[i].id + '" ' + selected + '>' + res[i].deglvl_name +
                    '</option>';
            }

            $('#degree').html(output);
        }
    });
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
fetchcombocourse()

function fetchcombocourse() {
    let university_id = $('#uni_id').val(); // Get university ID
    let crs_deg = $('#deg_level_id').val(); // Get degree level ID
    let crs_type = $('#deg_type_id').val(); // Get degree type ID
    let selectedId = $('#crs_name').data('selected'); // Get selected ID (if any)

    $.ajax({
        url: "{{ route('fetchcombocourse') }}",
        method: 'get',
        data: {
            university_id: university_id,
            crs_deg: crs_deg,
            crs_type: crs_type
        },
        success: function(res) {
            for (let i = 0; i < res.courses.length; i++) {
                output += '<option value="' + res.courses[i].id + '">' + res.courses[i].crs_name +
                    '</option>';
            }

            $('#crs_name').html(output);

            if (selectedId) {
                $('#crs_name').val(selectedId);
            }
        }
    });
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