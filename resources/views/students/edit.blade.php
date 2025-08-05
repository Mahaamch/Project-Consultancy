@php
$selectedCountries = explode(',', $loc->loc_con_id ?? '');
@endphp

@extends('layouts.master')
@section('content')
<style>
#con_name+.select2-container .select2-selection {
    border: 1px solid #000000;
}

#deg_uni+.select2-container .select2-selection {
    border: 1px solid #000000;
}

#deg_name+.select2-container .select2-selection {
    border: 1px solid #000000;
}

#dveditPreview img {
    display: block;
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Student Update</h4>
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
                    <a href="#">Update Student</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Update Student</h4>

                        </div>
                    </div>
                    <div class="card-body p-1">
                        <form id="edit_cand_form">
                            @csrf
                            <input type="hidden" name="student_id" id="student_id" value="{{$cand->id}}">
                            <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                        class="fas fa-user"></i><u> Candidate Information:</u></span>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Name<span
                                            style="color:red">*</span></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        class="form-control form-control-sm txtOnly" value="{{$cand->cand_name}}"
                                        maxlength="254" name="cand_name" required>
                                    <p id="errorMessage" style="color: red; font-size: 12px; display: none;">
                                        Please fill this field</p>
                                </div>

                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">
                                        Gender <span style="color:red">*</span>
                                    </label>
                                    <select class="form-control form-control-sm"
                                        style="height: 30px; font-size:12px; width: 97%;" name="cand_gender" id=""
                                        required>
                                        <option value="">Select Gender</option>
                                        @foreach($gender as $data)
                                        <option value="{{$data->id}}"
                                            {{ $data->id == $cand->cand_gender_id ? 'selected' : '' }}>
                                            {{$data->gender_name}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2 field">
                                    <label style="font-size:14px;" class="fieldlabels">Student Picture</label>
                                    <input type="file" class="form-control form-control-sm"
                                        value="{{ $cand->cand_pic }}" name="cand_pic" id="fileeditupload"
                                        style="height: 30px;font-size:12px;width: 97%;padding:2px;">
                                </div>
                                <div class="col-md-2 field">
                                    <div id="dveditPreview" class="avatar avatar-xl">
                                        <img src="{{asset('storage/images/all_image/' .$cand->cand_pic)}}" height="75px" width="75px"
                                            alt="navbar brand" class="navbar-brand">
                                    </div>
                                </div>

                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Date of
                                        Birth <span style="color:red">*</span></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" required
                                        class="form-control form-control-sm datepicker" onchange="calculateAge(this);"
                                        value="{{$cand->cand_dob}}" name="cand_dob">
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Age</label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="number" min="1"
                                        id="age" class="form-control form-control-sm" value="{{$cand->cand_age}}"
                                        name="cand_age" value="0" readonly>
                                    <p id="ageerror" style="color: red; font-size: 12px; display: none;">Age
                                        cannot less than 4 years</p>
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Marital Status<span
                                            style="color:red">*</span></label>
                                    <select class="form-control form-control-sm"
                                        style="height: 30px; font-size:12px; width: 97%;" name="cand_marital"
                                        id="maritalStatus" required>
                                        @foreach($marital as $data)
                                        <option value="{{$data->id}}"
                                            {{ $data->id == $cand->cand_marital_id ? 'selected' : '' }}>
                                            {{$data->marital_name}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-check-label" for="dependentCheckbox">
                                        To Take Dependents Along
                                        <span class="text-danger">(If Married)</span>
                                    </label>
                                    <input style="height: 30px; font-size: 12px; width: 97%;" type="number"
                                        id="dependentsInput" class="form-control form-control-sm"
                                        value="{{$cand->cand_take_dep}}" name="cand_take_dep" min="1" max="9"
                                        oninput="validateDependents(this)">
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">National ID</label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        class="form-control form-control-sm"
                                        oninput="this.value = this.value.replace(/\D/g, '').slice(0, 15);"
                                        value="{{$cand->cand_bform}}" name="cand_bform">
                                    <p id="bformerror" style="color: red; font-size: 12px; display: none;">
                                        Please fill this field</p>
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Passport<span
                                            style="color:red">*</span></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;"
                                        class="form-control form-control-sm" type="text" name="cand_passport"
                                        value="{{$cand->cand_passport}}" maxlength="9" required>
                                    <small id="passport-error" class="text-danger" style="display:none;">Minimum 9
                                        alphanumeric
                                        required</small>
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Home
                                        Address</label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="cand_address" value="{{$cand->cand_address}}"
                                        class="form-control form-control-sm" maxlength="254">
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Mobile<span
                                            style="color:red">*</span>
                                    </label>
                                    <input type="tel" id="phone" class="form-control form-control-sm" name="cand_mobile"
                                        required value="{{$cand->cand_mobile}}" name="cand_mobile">
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels"> Email</label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="email"
                                        name="cand_email" value="{{$cand->cand_email}}" id="txt__email"
                                        class="form-control form-control-sm">
                                    <span id="error_email" style="display:none;color:red;">Enter a valid
                                        email</span>
                                </div>
                            </div>

                            <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                        class="fas fa-book"></i><u> Educational Information:</u></span>
                            </div>
                            <div class="row">
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Degree Level<span
                                            style="color:red">*</span> </label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="deg_previous" class="form-control form-control-sm txtOnly"
                                        value="{{$deg->deg_previous}}" maxlength="254" id="degree" required>
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Degree Name<span
                                            style="color:red">*</span></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="deg_crs"
                                        class="form-control form-control-sm txtOnly" value="{{$deg->deg_crs}}"
                                        maxlength="254" id="subjects" required>
                                    <p id="mothernameerror" style="color: red; font-size: 12px; display: none;">
                                        Please fill this field</p>
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Institute</label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="deg_institute" value="{{$deg->deg_institute}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254" id="institute">
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Completion Year<span
                                            style="color:red">*</span></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="deg_comp_year" value="{{$deg->deg_comp_year}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254" id="comp_year"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, ''); validateYear(this); calculateGap();"
                                        required>
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Total Marks/ CGPA<span
                                            style="color:red">*</span></label>
                                    <input type="text" name="deg_totalmarks"
                                        value="{{ is_array($deg->deg_totalmarks) ? implode('', $deg->deg_totalmarks) : $deg->deg_totalmarks }}"
                                        class="form-control form-control-sm txtOnly" maxlength="254" required
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1'); calculatePercentage(this)">
                                </div>

                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Marks/ CGPA<span
                                            style="color:red">*</span></label>
                                    <input type="text" name="deg_marks"
                                        value="{{ is_array($deg->deg_marks) ? implode('', $deg->deg_marks) : $deg->deg_marks }}"
                                        class="form-control form-control-sm txtOnly" maxlength="254" required
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1'); calculatePercentage(this)">
                                </div>

                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Percentage<span
                                            style="color:red">*</span></label>
                                    <input type="text" name="deg_pre_percentage"
                                        value="{{ is_array($deg->deg_pre_percentage) ? implode('', $deg->deg_pre_percentage) : $deg->deg_pre_percentage }}"
                                        class="form-control form-control-sm inputpercent percentage" readonly
                                        maxlength="254" required>
                                </div>

                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Gap Year<span
                                            style="color:red">*</span></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="deg_gap"
                                        value="{{$deg->deg_gap}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="deg_gap" required>
                                </div>
                            </div>
                            <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                        class="fas fa-book"></i><u>Languages:</u></span>
                            </div>
                            <div class="row">
                                {{-- IELTS --}}
                                <div class="col-md-4" style="margin-bottom: 15px;">
                                    <label>
                                        <input type="checkbox" id="ieltsCheckbox" name="ielts"
                                            {{ ($lang && $lang->lang_ielts == 'Yes') ? 'checked' : '' }}>
                                        IELTS
                                    </label>
                                    @if ($lang && $lang->lang_ielts == 'Yes')
                                    <div id="ieltsOptions" style="margin-left: 20px; margin-top: 5px;">
                                        <label>
                                            <input type="radio" name="ieltsRadio" value="Yes"
                                                {{ $lang->lang_ieltsRadio == 'Yes' ? 'checked' : '' }}>
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="ieltsRadio" value="No"
                                                {{ $lang->lang_ieltsRadio == 'No' ? 'checked' : '' }}>
                                            No
                                        </label>

                                        @if ($lang->lang_ieltsRadio == 'Yes')
                                        <div id="ieltsBandsDiv" style="margin-top: 5px;">
                                            <label>Bands:
                                                <input type="text" name="ieltsBandsInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->lang_ieltsBandsInput }}">
                                            </label>
                                        </div>
                                        @else
                                        <div id="ieltsBandsDiv" style="margin-top: 5px; display:none;">
                                            <label>Bands:
                                                <input type="text" name="ieltsBandsInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->lang_ieltsBandsInput }}">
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
                                            {{ ($lang && $lang->lang_pte == 'Yes') ? 'checked' : '' }}>
                                        PTE
                                    </label>

                                    @if ($lang && $lang->lang_pte == 'Yes')
                                    <div id="pteOptions" style="margin-left: 20px; margin-top: 5px;">
                                        <label>
                                            <input type="radio" name="pteRadio" value="Yes"
                                                {{ $lang->lang_pteRadio == 'Yes' ? 'checked' : '' }}>
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="pteRadio" value="No"
                                                {{ $lang->lang_pteRadio == 'No' ? 'checked' : '' }}>
                                            No
                                        </label>

                                        @if ($lang->lang_pteRadio == 'Yes')
                                        <div id="pteScoreDiv" style="margin-top: 5px;">
                                            <label>Score:
                                                <input type="text" name="pteScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->lang_pteScoreInput }}">
                                            </label>
                                        </div>
                                        @else
                                        <div id="pteScoreDiv" style="margin-top: 5px; display:none;">
                                            <label>Score:
                                                <input type="text" name="pteScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->lang_pteScoreInput }}">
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
                                            {{ ($lang && $lang->lang_oxford == 'Yes') ? 'checked' : '' }}>
                                        Oxford ELLT
                                    </label>

                                    @if ($lang && $lang->lang_oxford == 'Yes')
                                    <div id="oxfordOptions" style="margin-left: 20px; margin-top: 5px;">
                                        <label>
                                            <input type="radio" name="oxfordRadio" value="Yes"
                                                {{ $lang->lang_oxfordRadio == 'Yes' ? 'checked' : '' }}>
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="oxfordRadio" value="No"
                                                {{ $lang->lang_oxfordRadio == 'No' ? 'checked' : '' }}>
                                            No
                                        </label>

                                        @if ($lang->lang_oxfordRadio == 'Yes')
                                        <div id="oxfordScoreDiv" style="margin-top: 5px;">
                                            <label>Score:
                                                <input type="text" name="oxfordScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->lang_oxfordScoreInput }}">
                                            </label>
                                        </div>
                                        @else
                                        <div id="oxfordScoreDiv" style="margin-top: 5px; display:none;">
                                            <label>Score:
                                                <input type="text" name="oxfordScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->lang_oxfordScoreInput }}">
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
                                            {{ ($lang && $lang->lang_langcert == 'Yes') ? 'checked' : '' }}>
                                        Language Cert
                                    </label>

                                    @if ($lang && $lang->lang_langcert == 'Yes')
                                    <div id="langcertOptions" style="margin-left: 20px; margin-top: 5px;">
                                        <label>
                                            <input type="radio" name="langcertRadio" value="Yes"
                                                {{ $lang->lang_langcertRadio == 'Yes' ? 'checked' : '' }}>
                                            Yes
                                        </label>
                                        <label>
                                            <input type="radio" name="langcertRadio" value="No"
                                                {{ $lang->lang_langcertRadio == 'No' ? 'checked' : '' }}>
                                            No
                                        </label>

                                        @if ($lang->lang_langcertRadio == 'Yes')
                                        <div id="langcertScoreDiv" style="margin-top: 5px;">
                                            <label>Score:
                                                <input type="text" name="langcertScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->lang_langcertScoreInput }}">
                                            </label>
                                        </div>
                                        @else
                                        <div id="langcertScoreDiv" style="margin-top: 5px; display:none;">
                                            <label>Score:
                                                <input type="text" name="langcertScoreInput"
                                                    class="form-control form-control-sm"
                                                    value="{{ $lang->lang_langcertScoreInput }}">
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
                                            {{ ($lang && $lang->lang_othertest == 'Yes') ? 'checked' : '' }}>
                                        Other
                                    </label>

                                    @php
                                    $showInput = $lang && $lang->lang_othertest == 'Yes' &&
                                    !empty($lang->lang_otherTestName);
                                    @endphp

                                    <div id="otherTestNameDiv"
                                        style="margin-top: 5px; margin-left: 20px; {{ $showInput ? '' : 'display:none;' }}">
                                        <label>Test Name:
                                            <input type="text" name="otherTestName" class="form-control form-control-sm"
                                                value="{{ $lang->lang_otherTestName ?? '' }}">
                                        </label>
                                    </div>
                                </div>

                            </div>

                            <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                        class="fas fa-map"></i><u> General Information</u></span>
                            </div>
                            <div class="row">
                                <div class="col-md-4 field">
                                    <label for="">Country</label>
                                    <select name="con_id[]" id="con_name"
                                        class="form-control form-control-sm con-dd select2" multiple>
                                        @foreach($country as $list)
                                        <option value="{{ $list->id }}"
                                            {{ in_array(strval($list->id), $selectedCountries) ? 'selected' : '' }}>
                                            {{ $list->con_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size:14px;" class="fieldlabels">Fee budget</label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="fee_total"
                                        value="{{$fee->fee_total}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="fee_total">
                                </div>
                                <div class="col-md-4 field">
                                    <label style="font-size: 14px;" class="fieldlabels">Intake Applying<span
                                            style="color: red">*</span></label>
                                    <select name="deg_intake" class="form-control form-control-sm"
                                        style="height: 30px; font-size: 12px; width: 97%;" id="intake" required>
                                        <option value="" {{ $deg->deg_intake == '' ? 'selected' : '' }}>Please Select
                                        </option>
                                        @foreach($intake as $list)
                                        <option value="{{$list->intake_name}}"
                                            {{ ($deg->deg_intake == $list->intake_name) ? 'selected' : '' }}>
                                            {{$list->intake_name}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- UNIVERSITY -->
                                <div class="col-md-4">
                                    <label for="deg_uni">University&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="deg_uni_apply_id[]" id="deg_uni" class="form-control form-control-sm"
                                        multiple required>
                                        @php
                                        $selected_unis = array_filter(explode(',', $deg->deg_uni_apply_id));
                                        @endphp
                                        @foreach($universities as $uni)
                                        <option value="{{ $uni->id }}"
                                            {{ in_array($uni->id, $selected_unis) ? 'selected' : '' }}>
                                            {{ $uni->uni_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- DEGREE LEVEL -->
                                <div class="col-md-4">
                                    <label for="degree">Applying for (Degree Level) &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="deg_lvl_apply" id="degree" class="form-control form-control-sm"
                                        required>
                                        @foreach($level as $data)
                                        <option value="{{ $data->id }}"
                                            {{ $data->id == $deg->deg_deglvl_apply_id ? 'selected' : '' }}>
                                            {{ $data->deglvl_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- COURSES -->
                                <div class="col-md-4">
                                    <label for="deg_name">Applying for (Degree) &nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <select name="deg_crs_apply_id[]" id="deg_name"
                                        class="form-control form-control-sm degname-dd" multiple required>
                                        @php
                                        $selected_courses = array_filter(explode(',', $deg->deg_crs_apply_id));
                                        @endphp
                                        @foreach($courses as $course)
                                        <option value="{{ $course->id }}"
                                            {{ in_array($course->id, $selected_courses) ? 'selected' : '' }}>
                                            {{ $course->crs_name }}
                                        </option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>
                            <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                        class="fas fa-clipboard"></i><u> Documents</u></span>
                                <div class="row">
                                    @for ($i = 1; $i <= 15; $i++) <div class="col-md-4 mb-3">
                                        <label for="doc_name{{ $i }}">Document Name {{ $i }}</label>
                                        <input type="text" name="doc_name{{ $i }}" id="doc_name{{ $i }}"
                                            class="form-control form-control-sm"
                                            value="{{ old('doc_name'.$i, $doc->{'doc_name'.$i} ?? '') }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="doc_file{{ $i }}">Document File {{ $i }}</label>

                                    @if (!empty($doc->{'doc_file'.$i}))
                                    <p>
                                        <a href="{{ asset('uploads/student_documents/' . $doc->{'doc_file'.$i}) }}"
                                            target="_blank">View/Download Existing</a>
                                    </p>
                                    @endif

                                    <input type="file" name="doc_file{{ $i }}" id="doc_file{{ $i }}"
                                        class="form-control form-control-sm">
                                </div>
                                @endfor
                            </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-3">
                        <center>
                            <button type="submit" class="btn btn-sm btn-success" id="edit_cand_btn">Update</button>
                        </center>
                    </div>
                    <div class="col-md-3"></div>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />
<!-- JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>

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
        initialCountry: "auto",
        nationalMode: false,
        autoHideDialCode: false,
        formatOnDisplay: true,
        autoPlaceholder: "polite",
        separateDialCode: false,
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
    });

    // Set number from existing value (if any)
    const existingNumber = input.value;
    if (existingNumber) {
        iti.setNumber(existingNumber); // This auto-selects the flag and sets value
    } else {
        // Default to Pakistan if no value
        input.value = "+" + iti.getSelectedCountryData().dialCode;
    }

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

/* percent */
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

    if (index === -1) {
        console.error('Input not found in list!');
        return;
    }

    const marksInput = marksInputs[index];
    const totalInput = totalInputs[index];
    const percentInput = percentInputs[index];

    let marks = parseFloat(marksInput.value) || 0;
    let total = parseFloat(totalInput.value) || 0;

    if (marks > total) {
        marks = total;
        marksInput.value = total; // overwrite
    }

    let percent = 0;
    if (total > 0) {
        percent = (marks / total) * 100;
    }

    percentInput.value = percent.toFixed(2) + '%';
}



document.addEventListener('DOMContentLoaded', function() {
    const maritalStatus = document.getElementById('maritalStatus');
    const dependentsInput = document.getElementById('dependentsInput');

    function updateDependentInput() {
        const selectedText = maritalStatus.options[maritalStatus.selectedIndex].text;

        if (selectedText === 'Married') {
            dependentsInput.disabled = false;
        } else {
            dependentsInput.disabled = true;
            dependentsInput.value = ''; // Clear the input value
        }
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

$('#edit_cand_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_cand_btn').text('Updating...');
    $("#edit_cand_btn").prop('disabled', false);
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
        url: "{{route('updatecand')}}",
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
                $('#edit_cand_btn').text('Update features');
                $("#edit_cand_btn").prop('disabled', false);
                $('#edit_cand_form')[0].reset();
            } else if (res.status === 204) {
                swal(
                    'Warning!',
                    'This Email already exist!',
                    'warning'
                )
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'This Contact Number already exist!',
                    'warning'
                )
            } else if (res.status === 205) {
                swal(
                    'Warning!',
                    'This National ID already exist!',
                    'warning'
                )
            } else if (res.status === 210) {
                swal(
                    'Warning!',
                    'This Passport already exist!',
                    'warning'
                )
            }
        }
    })
})
</script>
<script>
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
/* degree */
/* $(document).ready(function() {
    $('.deg-dd').on('change', function() {
        var iddegree = this.value;
        $(".degname-dd").html('');
        $.ajax({
            url: "{{url('fetchdegreenamesapply')}}",
            type: "POST",
            data: {
                deg_lvl: iddegree,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('.degname-dd').html('<option value="">Select Degree</option>');
                $.each(result.degree, function(key, value) {
                    $(".degname-dd").append('<option value="' + value
                        .deg_name_apply + '">' + value.deg_name_apply + '</option>');
                });
            }
        });
    });
}); */

$(document).ready(function() {
    $('#con_name').select2({
        placeholder: "Select Country"
    });
});
$(document).ready(function() {
    $('#deg_name').select2({});
});
$(document).ready(function() {
    $('#deg_uni').select2({});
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
document.addEventListener('DOMContentLoaded', function() {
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

    // Optional: Prevent form submission if less than 13 digits
    const form = passportInput.closest('form');
    form.addEventListener('submit', function(e) {
        if (passportInput.value.length < 13) {
            e.preventDefault();
            error.style.display = 'block';
            passportInput.focus();
        }
    });
});
$(document).ready(function() {
    const selectedValue = $('#deg_name').data('selected');
    if (selectedValue) {
        $('#deg_name').val(selectedValue);
    }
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

function loadCourses(isInitialLoad = false) {
    var universityIds = $('#deg_uni').val();
    var degreeLevel = $('#degree').val();

    // Agar page load par hai — kuch mat karo!
    if (isInitialLoad) {
        console.log('Initial load detected — skipping overwrite.');
        return;
    }

    if (universityIds && degreeLevel) {
        $.ajax({
            url: "{{ url('fetchcourseddstudent') }}",
            type: "POST",
            data: {
                university_id: universityIds,
                crs_deg: degreeLevel,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                console.log('AJAX response:', result);
                if (result.courses && result.courses.length > 0) {
                    $('#deg_name').html(''); // old options hatayein
                    $.each(result.courses, function(key, value) {
                        $('#deg_name').append(
                            '<option value="' + value.id + '">' +
                            value.crs_name + '</option>'
                        );
                    });
                } else {
                    console.warn('No courses found — old options NOT removed!');
                    // agar courses empty hain, purana selected rehne do
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    } else {
        console.log('University ya Degree Level select nahi hua.');
        // $('#deg_name').html('<option value="">Select Course</option>');
    }
}

$('#deg_uni').on('change', function() {
    loadCourses();
});
$('#degree').on('change', function() {
    loadCourses();
});

// page load par sirf selected show ho:
$(document).ready(function() {
    loadCourses(true); // skip AJAX overwrite
});

$(function() {
    $("#fileeditupload").change(function() {
        $("#dveditPreview").html("");
        var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.jpg|.jpeg|.gif|.png|.bmp)$/;

        if (regex.test($(this).val().toLowerCase())) {
            if (typeof(FileReader) !== "undefined") {
                $("#dveditPreview").show();

                // Add image tag with default size
                $("#dveditPreview").html('<img style="width:70px;height:60px;" />');
                $("#dveditPreview img").addClass('avatar-img rounded');

                var reader = new FileReader();
                reader.onload = function(e) {
                    $("#dveditPreview img").attr("src", e.target.result);
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                alert("This browser does not support FileReader.");
                $("#fileeditupload").val('');
            }
        } else {
            alert("Please upload a valid image file.");
            $("#fileeditupload").val('');
            $('#dveditPreview').html('');
        }
    });
});
</script>
@endsection