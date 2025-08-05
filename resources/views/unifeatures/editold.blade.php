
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
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Institute Features List</h4>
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
                    <a href="#">Update Institute Features</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #6E11B0">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Update Institute Features</h4>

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

                                <div class="col-md-5 col-sm-5"></div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" for="">Country <span
                                            style="color:red">*</span></label>
                                    <select name="con_id" class="form-control form-control-sm con-dd" required
                                        id="con_name">
                                        <option value="">Select Country</option>
                                        @foreach($con as $list)
                                        <option value="{{ $list->id }}"
                                            {{ ($university?->uni_con_id == $list->id) ? 'selected' : '' }}>
                                            {{ $list->con_name }}
                                        </option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="col-md-6">
                                    <label for="contact">Institute <strong class="text-danger">*</strong></label>
                                    <select name="uni_main_camp" class="form-control form-control-sm uni-dd" required
                                        id="uni_main_camp">
                                        <option value="">Please Select Institute</option>
                                        @foreach($all_universities as $list)
                                        <option value="{{ $list->id }}"
                                            {{ $list->id == $university->id ? 'selected' : '' }}>
                                            {{ $list->uni_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="col-md-6">
                                    <label for="contact">Campus</label>
                                    <select name="uni_branch_camp" class="form-control form-control-sm" required
                                        id="uni_branch_camp">
                                        <option value="">Please Select Campus</option>
                                    </select>
                                </div>
                                {{-- Degree Level Dropdown --}}
                                <div class="col-md-6">
                                    <label for="degree">Degree Level&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="crs_deg" id="degree" class="form-control form-control-sm deg-dd"
                                        required>
                                        @foreach($level as $data)
                                        <option value="{{$data->id}}"
                                            {{ $data->id == $crs->crs_deglvl_id ? 'selected' : '' }}>
                                            {{$data->deglvl_name}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="crs_name">Course&nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="crs_id" id="crs_name" class="form-control form-control-sm crs-dd" required>
                                        <option value="">Select Course</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="email">Eligibility Criteria</label>
                                    <input type="text" name="uni_criteria" value="{{$uni->uni_criteria}}"
                                        class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label for="contact">Key Rankings of the Institute&nbsp;</label>
                                    <input type="text" name="uni_rank" value="{{$uni->uni_rank}}"
                                        class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label for="contact">
                                        Available Intakes
                                    </label>
                                    <select name="uni_intake[]" multiple id="intake"
                                        class="form-control form-control-sm" required>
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
                                <div class="col-md-6">
                                    <label for="phone">Commercial Experience as Study Gap?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesCompExp" name="uni_comp_exp"
                                            value="Yes" {{ $uni->uni_comp_exp === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesCompExp">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noCompExp" name="uni_comp_exp"
                                            value="No" {{ $uni->uni_comp_exp === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noCompExp">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Do you allow spouses and dependents for PG degrees?
                                        <strong class="text-danger">*</strong>
                                    </label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesPgDeg" name="uni_pg_deg"
                                            value="Yes" {{ $uni->uni_pg_deg === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesPgDeg">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noPgDeg" name="uni_pg_deg"
                                            value="No" {{ $uni->uni_pg_deg === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noPgDeg">No</label>
                                    </div>
                                </div>
                            </div>
                            <!-- pathways -->
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-route"></i><u> Pathways:</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5"></div>
                                <div class="col-md-4">
                                    <input type="radio" name="path_type" value="pathways" id="pathways"
                                        {{ $selectedType == 'pathways' ? 'checked' : '' }}>
                                    Pathways
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" name="path_type" value="foundation" id="foundation"
                                        {{ $selectedType == 'foundation' ? 'checked' : '' }}>
                                    Foundation
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" name="path_type" value="topup" id="topup"
                                        {{ $selectedType == 'topup' ? 'checked' : '' }}>
                                    Topup
                                </div>

                                <div class="row container" style="display:none;" id="sectionstep0">
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own pathway programmes or only through a
                                            pathway provider?
                                            <strong class="text-danger">*</strong>
                                        </label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespwpro" name="pw_pro"
                                                value="Yes" {{ $pathway->pw_pro === 'Yes' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="yespwpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nopwpro" name="pw_pro"
                                                value="No" {{ $pathway->pw_pro === 'No' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="nopwpro">No</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">If Yes then do you accept
                                            SSC with more than 70% marks for your own pathways?</label>
                                        <input style="height: 30px;" type="text" name="pw_marks"
                                            class="form-control form-control-sm txtOnly"
                                            value="{{ $pathway->pw_marks }}" maxlength="254" id="pw_marks" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for pathway programmes with
                                            UG?
                                            <strong class="text-danger">*</strong>
                                        </label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="cas" name="pw_ug_pro"
                                                value="CAS" {{ $pathway->pw_ug_pro === 'CAS' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="cas">CAS</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="icas" name="pw_ug_pro"
                                                value="ICAS" {{ $pathway->pw_ug_pro === 'ICAS' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="icas">ICAS</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespremstr"
                                                name="pw_pre_mstr" value="Yes"
                                                {{ $pathway->pw_pre_mstr === 'Yes' ? 'checked' : '' }} required>
                                            <label class="form-check-label"
                                                for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nopremstr"
                                                name="pw_pre_mstr" value="No"
                                                {{ $pathway->pw_pre_mstr === 'No' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="nopremstr">No</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for pathway programmes with
                                            PG?
                                            &nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespgpro" name="pw_pg_pro"
                                                value="Yes" {{ $pathway->pw_pg_pro === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="yespgpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nopgpro" name="pw_pg_pro"
                                                value="No" {{ $pathway->pw_pg_pro === 'No' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="nopgpro">No</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you accept ADP for your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yesadppremstr"
                                                name="pw_adppre_mstr" value="Yes"
                                                {{ $pathway->pw_adppre_mstr === 'Yes' ? 'checked' : '' }} required>
                                            <label class="form-check-label"
                                                for="yesadppremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="noadppremstr"
                                                name="pw_adppre_mstr" value="No"
                                                {{ $pathway->pw_adppre_mstr === 'No' ? 'checked' : '' }} required>
                                            <label class="form-check-label"
                                                for="noadppremstr">No</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="caseadppremstr"
                                                name="pw_adppre_mstr" value="Case By Case"
                                                {{ $pathway->pw_adppre_mstr === 'Case By Case' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="caseadppremstr">Case By Case</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Do you accept DAE and two
                                            years bachelors for pre-masters programmes?</label>
                                        <input style="height: 30px;width: 97%;" type="text" name="pw_daepro"
                                            class="form-control form-control-sm txtOnly"
                                            value="{{ $pathway->pw_daepro }}" maxlength="254" id="pw_daepro" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Study gap accepted for
                                            pathway programmes</label>
                                        <input style="height: 30px;width: 97%;" type="text" name="pw_gap"
                                            class="form-control form-control-sm txtOnly" value="{{ $pathway->pw_gap }}"
                                            maxlength="254" id="pw_gap" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you consider commercial experience as study
                                            gap?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yescomexp" name="pw_comexp"
                                                value="Yes" {{ $pathway->pw_comexp === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="yescomexp">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nocomexp" name="pw_comexp"
                                                value="No" {{ $pathway->pw_comexp === 'No' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="nocomexp">No</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row container" style="display:none;" id="sectionstep1">
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own foundation programmes or only through a
                                            foundation provider?
                                            <strong class="text-danger">*</strong>
                                        </label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yesfdpro" name="fd_pro"
                                                value="Yes" {{ $foundation?->fd_pro === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="yesfdpro">Yes</label>&nbsp;&nbsp;&nbsp;

                                            <input type="radio" class="form-check-input" id="nofdpro" name="fd_pro"
                                                value="No" {{ $foundation?->fd_pro === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="nofdpro">No</label>

                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">If Yes then do you accept
                                            SSC with more than 70% marks for your own foundations?</label>
                                        <input style="height: 30px;" type="text" name="fd_marks"
                                            class="form-control form-control-sm txtOnly"
                                            value="{{ isset($foundation) ? $foundation->fd_marks : '' }}"
                                            maxlength="254" id="fd_marks" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for foundation programmes
                                            with UG?
                                            <strong class="text-danger">*</strong>
                                        </label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="cas" name="fd_ug_pro"
                                                value="CAS"
                                                {{ isset($foundation) && $foundation->fd_ug_pro === 'CAS' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="cas">CAS</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="icas" name="fd_ug_pro"
                                                value="ICAS"
                                                {{ isset($foundation) && $foundation->fd_ug_pro === 'ICAS' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="icas">ICAS</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespremstr"
                                                name="fd_pre_mstr" value="Yes"
                                                {{ isset($foundation) && $foundation->fd_pre_mstr === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nopremstr"
                                                name="fd_pre_mstr" value="No"
                                                {{ isset($foundation) && $foundation->fd_pre_mstr === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="nopremstr">No</label>
                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for foundation programmes
                                            with PG?
                                            &nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespgpro" name="fd_pg_pro"
                                                value="Yes"
                                                {{ isset($foundation) && $foundation->fd_pg_pro === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="yespgpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nopgpro" name="fd_pg_pro"
                                                value="No"
                                                {{ isset($foundation) && $foundation->fd_pg_pro === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="nopgpro">No</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you accept ADP for your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yesadppremstr"
                                                name="fd_adppre_mstr" value="Yes"
                                                {{ isset($foundation) && $foundation->fd_adppre_mstr === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="yesadppremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="noadppremstr"
                                                name="fd_adppre_mstr" value="No"
                                                {{ isset($foundation) && $foundation->fd_adppre_mstr === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="noadppremstr">No</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="caseadppremstr"
                                                name="fd_adppre_mstr" value="Case By Case"
                                                {{ isset($foundation) && $foundation->fd_adppre_mstr === 'Case By Case' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="caseadppremstr">Case By Case</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Do you accept DAE and two
                                            years bachelors for pre-masters programmes?</label>
                                        <input style="height: 30px;width: 97%;" type="text" name="fd_daepro"
                                            class="form-control form-control-sm txtOnly"
                                            value="{{ isset($foundation) ? $foundation->fd_daepro : '' }}"
                                            maxlength="254" id="fd_daepro" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Study gap accepted for
                                            foundation programmes</label>
                                        <input style="height: 30px;width: 97%;" type="text" name="fd_gap"
                                            class="form-control form-control-sm txtOnly"
                                            value="{{ isset($foundation) ? $foundation->fd_gap : '' }}" maxlength="254"
                                            id="fd_gap" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you consider commercial experience as study
                                            gap?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yescomexp" name="fd_comexp"
                                                value="Yes"
                                                {{ isset($foundation) && $foundation->fd_comexp === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="yescomexp">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nocomexp" name="fd_comexp"
                                                value="No"
                                                {{ isset($foundation) && $foundation->fd_comexp === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="nocomexp">No</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row container" style="display:none;" id="sectionstep2">
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own topup programmes or only through a
                                            topup provider? <strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yestopuppro"
                                                name="topup_pro" value="Yes"
                                                {{ isset($topup) && $topup->topup_pro === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="yestopuppro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="notopuppro"
                                                name="topup_pro" value="No"
                                                {{ isset($topup) && $topup->topup_pro === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="notopuppro">No</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">If Yes then do you accept SSC
                                            with more than 70% marks for your own topups?</label>
                                        <input style="height: 30px;" type="text" name="topup_marks"
                                            class="form-control form-control-sm txtOnly"
                                            value="{{ isset($topup) ? $topup->topup_marks : '' }}" maxlength="254"
                                            id="topup_marks" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for topup programmes with UG?
                                            <strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="cas" name="topup_ug_pro"
                                                value="CAS"
                                                {{ isset($topup) && $topup->topup_ug_pro === 'CAS' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="cas">CAS</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="icas" name="topup_ug_pro"
                                                value="ICAS"
                                                {{ isset($topup) && $topup->topup_ug_pro === 'ICAS' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="icas">ICAS</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespremstr"
                                                name="topup_pre_mstr" value="Yes"
                                                {{ isset($topup) && $topup->topup_pre_mstr === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nopremstr"
                                                name="topup_pre_mstr" value="No"
                                                {{ isset($topup) && $topup->topup_pre_mstr === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="nopremstr">No</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for topup programmes with
                                            PG?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespgpro"
                                                name="topup_pg_pro" value="Yes"
                                                {{ isset($topup) && $topup->topup_pg_pro === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="yespgpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nopgpro"
                                                name="topup_pg_pro" value="No"
                                                {{ isset($topup) && $topup->topup_pg_pro === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="nopgpro">No</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you accept ADP for your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yesadppremstr"
                                                name="topup_adppre_mstr" value="Yes"
                                                {{ isset($topup) && $topup->topup_adppre_mstr === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="yesadppremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="noadppremstr"
                                                name="topup_adppre_mstr" value="No"
                                                {{ isset($topup) && $topup->topup_adppre_mstr === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="noadppremstr">No</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="caseadppremstr"
                                                name="topup_adppre_mstr" value="Case By Case"
                                                {{ isset($topup) && $topup->topup_adppre_mstr === 'Case By Case' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="caseadppremstr">Case By Case</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Do you accept DAE and two
                                            years bachelors for pre-masters programmes?</label>
                                        <input style="height: 30px;width: 97%;" type="text" name="topup_daepro"
                                            class="form-control form-control-sm txtOnly"
                                            value="{{ isset($topup) ? $topup->topup_daepro : '' }}" maxlength="254"
                                            id="topup_daepro" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Study gap accepted for topup
                                            programmes</label>
                                        <input style="height: 30px;width: 97%;" type="text" name="topup_gap"
                                            class="form-control form-control-sm txtOnly"
                                            value="{{ isset($topup) ? $topup->topup_gap : '' }}" maxlength="254"
                                            id="topup_gap" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone">Do you consider commercial experience as study
                                            gap?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yescomexp"
                                                name="topup_comexp" value="Yes"
                                                {{ isset($topup) && $topup->topup_comexp === 'Yes' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label"
                                                for="yescomexp">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="nocomexp"
                                                name="topup_comexp" value="No"
                                                {{ isset($topup) && $topup->topup_comexp === 'No' ? 'checked' : '' }}
                                                required>
                                            <label class="form-check-label" for="nocomexp">No</label>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- undergraduate -->
                            <div class="row" id="sectionstep3">
                                <div class="col-md-7 col-sm-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-graduation-cap"></i><u> UNDERGRADUATE:</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5"></div>
                                <div class="col-md-6">
                                    <label for="phone">Do you accept HSSC for direct UG programmes?&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yeshssc" name="ug_hssc"
                                            value="Yes" {{ $ug->ug_hssc === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yeshssc">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nohssc" name="ug_hssc"
                                            value="No" {{ $ug->ug_hssc === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nohssc">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">If Yes then minimum %
                                        required in HSSC for UG programmes.</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="ug_marks"
                                        class="form-control form-control-sm txtOnly" value="{{$ug->ug_marks}}"
                                        maxlength="254" id="ug_marks" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels"> Minimum % required in
                                        Bachelor degree (2 years) for UG programmes.</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="ug_bach_deg"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ug->ug_bach_deg}}" id="ug_bach_deg" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Is DAE accepted for
                                        direct UG entry</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="ug_dae"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ug->ug_dae}}" id="ug_dae" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Study Gap accepted for UG
                                        entry</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="ug_gap"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ug->ug_gap}}" id="ug_gap" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept distance
                                        learning
                                        qualifications for UG entry?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdislearn"
                                            name="ug_dis_learn" value="Yes" required
                                            {{ $ug->ug_dis_learn == 'Yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="yesdislearn">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nodislearn" name="ug_dis_learn"
                                            value="No" required {{ $ug->ug_dis_learn == 'No' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="nodislearn">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept credits
                                        transfer
                                        for UG
                                        programmes and for which year of entry?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yescredittrans"
                                            name="ug_credit_trans" value="Yes"
                                            {{ $ug->ug_credit_trans === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                            for="yescredittrans">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nocredittrans"
                                            name="ug_credit_trans" value="No"
                                            {{ $ug->ug_credit_trans === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nocredittrans">No</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="casecredittrans"
                                            name="ug_credit_trans" value="Case By Case"
                                            {{ $ug->ug_credit_trans === 'Case By Case' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="casecredittrans">Case By Case</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept students for UG
                                        top-up
                                        (final year entry)?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yestopup" name="ug_topup"
                                            value="Yes" {{ $ug->ug_topup === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yestopup">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="notopup" name="ug_topup"
                                            value="No" {{ $ug->ug_topup === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="notopup">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Top Up
                                        requirements</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="ug_topup_req"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ug->ug_topup_req}}" id="ug_topup_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer placement with
                                        UG?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesplacment" name="ug_placment"
                                            value="Yes" {{ $ug->ug_placment === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesplacment">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noplacment" name="ug_placment"
                                            value="No" {{ $ug->ug_placment === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noplacment">No</label>
                                    </div>
                                </div>
                            </div>
                            <!-- postgraduate -->
                            <div class="row" id="sectionstep4">
                                <div class="col-md-7 col-sm-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-graduation-cap"></i><u> Postgraduate:</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">How much percentage is
                                        required for PG programmes(Level 6)</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pg_lvl_six"
                                        class="form-control form-control-sm txtOnly" value="{{$pg->pg_lvl_six}}"
                                        maxlength="254" id="pg_lvl_six" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">How much percentage is
                                        required for PG programmes(Level 5)</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pg_lvl_five"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$pg->pg_lvl_five}}" id="pg_lvl_five" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept 2 year
                                        bachelors and 2 years masters for PG programmes?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pg_bachmas_pro"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$pg->pg_bachmas_pro}}" id="pg_bachmas_pro" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Study gap accepted for PG
                                        entry</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pg_gap"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$pg->pg_gap}}" id="pg_gap" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept distance
                                        learning
                                        qualifications for PG entry?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdislrng" name="pg_dis_learn"
                                            value="Yes" {{ $pg->pg_dis_learn === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesdislrng">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nodislrng" name="pg_dis_learn"
                                            value="No" {{ $pg->pg_dis_learn === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nodislrng">No</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="casedislrng"
                                            name="pg_dis_learn" value="Case By Case"
                                            {{ $pg->pg_dis_learn === 'Case By Case' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="casedislrng">Case By Case</label>
                                    </div>

                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Do you offer placement
                                            with PG
                                            entry?</label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yesplcmnt"
                                                name="pg_placment" value="Yes"
                                                {{ $pg->pg_placment === 'Yes' ? 'checked' : '' }} required>
                                            <label class="form-check-label"
                                                for="yesplcmnt">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="noplcmnt"
                                                name="pg_placment" value="No"
                                                {{ $pg->pg_placment === 'No' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="noplcmnt">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- intermidiate -->
                            <div class="" id="sectionstep5">
                                <div class="form-card" style="margin-top:10%">
                                    <div class="row">
                                        <div class="col-md-7 col-sm-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-graduation-cap"></i><u>
                                                        Intermidiate:</u></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Do you offer
                                                placement
                                                with Intermidiate entry?<strong class="text-danger">*</strong></label>
                                            <div class="form-check">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="yesplcmnt"
                                                    name="inter_placment" value="Yes" required>
                                                <label class="form-check-label"
                                                    for="yesplcmnt">YES</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" checked class="form-check-input" id="noplcmnt"
                                                    name="inter_placment" value="No" required>
                                                <label class="form-check-label" for="noplcmnt">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- deadline -->
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-clock"></i><u>Deadline:</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Pathway Applications
                                        Deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_pw"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_pw ?? ''}}"
                                        maxlength="254" id="dl_pw" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">UG Applications
                                        Deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_ug"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_ug ?? ''}}"
                                        maxlength="254" id="dl_ug" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">PG Applications
                                        Deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_pg"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_pg ?? ''}}"
                                        maxlength="254" id="dl_pg" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Defferal Deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_defrl"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_defrl ?? ''}}"
                                        maxlength="254" id="dl_defrl" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Offer Acceptance
                                        Deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_offer_acc"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$ddl->dl_offer_acc ?? ''}}" maxlength="254" id="dl_offer_acc" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels"> Deadline to meet
                                        conditions</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_meetcon"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_meetcon ?? ''}}"
                                        maxlength="254" id="dl_meetcon" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Kira Interview</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_kira"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_kira ?? ''}}"
                                        maxlength="254" id="dl_kira" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Documents uploaded to the
                                        application/agent
                                        portal</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_agntportal"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$ddl->dl_agntportal ?? ''}}" maxlength="254" id="dl_agntportal"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Compliance
                                        Interview</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_compliance"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$ddl->dl_compliance ?? ''}}" maxlength="254" id="dl_compliance"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee deposit
                                        deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_fee_dep"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_fee_dep ?? ''}}"
                                        maxlength="254" id="dl_fee_dep" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Pre-CAS interview(PCI)
                                        and credibility interview deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_credible"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_credible ?? ''}}"
                                        maxlength="254" id="dl_credible" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS request
                                        deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_cas_req"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_cas_req ?? ''}}"
                                        maxlength="254" id="dl_cas_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Welcome Week</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_welcom"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_welcom ?? ''}}"
                                        maxlength="254" id="dl_welcom" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS issuance
                                        deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_cas_issue"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$ddl->dl_cas_issue ?? ''}}" maxlength="254" id="dl_cas_issue" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS ready
                                        deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_cas_ready"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$ddl->dl_cas_ready ?? ''}}" maxlength="254" id="dl_cas_ready" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Enrollment
                                        deadline</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_enroll"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_enroll ?? ''}}"
                                        maxlength="254" id="dl_enroll" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Orientation Week</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_orient"
                                        class="form-control form-control-sm txtOnly" value="{{$ddl->dl_orient ?? ''}}"
                                        maxlength="254" id="dl_orient" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Start of Teaching</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_strt_teach"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$ddl->dl_strt_teach ?? ''}}" maxlength="254" id="dl_strt_teach"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Last Arrival</label>
                                    <input style="height: 30px;width: 97%;" type="date" name="dl_lst_arivl"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$ddl->dl_lst_arivl ?? ''}}" maxlength="254" id="dl_lst_arivl" required>
                                </div>
                            </div>
                            <!-- application processing -->
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-cogs"></i><u>Application, processsing and
                                                Compliance:</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">What is your application
                                        method(email,applicant portal or agent portal)?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_methd"
                                        class="form-control form-control-sm txtOnly" value="{{$app->app_methd}}"
                                        maxlength="254" id="app_methd" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Can we make a direct UG
                                        application or only through UCAS?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_ug"
                                        class="form-control form-control-sm txtOnly" value="{{$app->app_ug}}"
                                        maxlength="254" id="app_ug" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Application processing
                                        Time</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_pro_time"
                                        class="form-control form-control-sm txtOnly" value="{{$app->app_pro_time}}"
                                        maxlength="254" id="app_pro_time" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">How does a student accept
                                        the offer?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_stu_ofr"
                                        class="form-control form-control-sm txtOnly" value="{{$app->app_stu_ofr}}"
                                        maxlength="254" id="app_stu_ofr" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Confirmation
                                        Process</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_cnfrm_pro"
                                        class="form-control form-control-sm txtOnly" value="{{$app->app_cnfrm_pro}}"
                                        maxlength="254" id="app_cnfrm_pro" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">At what stage do you take
                                        credibility or pre-CAS interview?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_crdblty"
                                        class="form-control form-control-sm txtOnly" value="{{$app->app_crdblty}}"
                                        maxlength="254" id="app_crdblty" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Procedure of booking the
                                        interview</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_intrvw_pro"
                                        class="form-control form-control-sm txtOnly" value="{{$app->app_intrvw_pro}}"
                                        maxlength="254" id="app_intrvw_pro" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">How do yo conduct the
                                        interview?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_intrvw_cndct"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$app->app_intrvw_cndct}}" id="app_intrvw_cndct" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Number of credibility
                                        interview attempts</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_intrvw_attmpts"
                                        value="{{$app->app_intrvw_attmpts}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="app_intrvw_attmpts" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Interview outcomes
                                        time</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_intrvw_outcms"
                                        value="{{$app->app_intrvw_outcms}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="app_intrvw_outcms" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Pre-CAS Procedure</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_cas_pro"
                                        class="form-control form-control-sm txtOnly" value="{{$app->app_cas_pro}}"
                                        maxlength="254" id="app_cas_pro" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS Amendment
                                        Procedure</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_amndmnt_pro"
                                        value="{{$app->app_amndmnt_pro}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="app_amndmnt_pro" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do You require bank statement
                                        before
                                        the issuance of CAS?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesbnkstmnt"
                                            name="app_bnk_stmnt" value="Yes"
                                            {{ $app->app_bnk_stmnt === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesbnkstmnt">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nobnkstmnt"
                                            name="app_bnk_stmnt" value="No"
                                            {{ $app->app_bnk_stmnt === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nobnkstmnt">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS Processing
                                        Time</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_cas_pro_time"
                                        value="{{$app->app_cas_pro_time}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="app_cas_pro_time" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Is Online enrollment possible if
                                        visa
                                        is still under process?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesvisaundrpro"
                                            name="app_visa_undrpro" value="Yes"
                                            {{ $app->app_visa_undrpro === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                            for="yesvisaundrpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="novisaundrpro"
                                            name="app_visa_undrpro" value="No"
                                            {{ $app->app_visa_undrpro === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="novisaundrpro">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Documents required for
                                        CAS issuance</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_doc_cas_issue"
                                        value="{{$app->app_doc_cas_issue}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="app_doc_cas_issue" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Please provide your SOP
                                        guidlines</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="app_sop"
                                        class="form-control form-control-sm txtOnly" value="{{$app->app_sop}}"
                                        maxlength="254" id="app_sop" required>
                                </div>
                            </div>
                            <div class="row">
                                <!-- tagging and agent transfer -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-tags"></i><u>Tagging and agent transfer
                                                guidlines</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Do you accept tagging or agent transfer?&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yestagtrans" name="tag_trans"
                                            value="Yes" {{ $tag->tag_trans === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yestagtrans">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="notagtrans" name="tag_trans"
                                            value="No" {{ $tag->tag_trans === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="notagtrans">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Till what stage we can tag applications or do an agent
                                        transfer?&nbsp;<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesagnttrans"
                                            name="tag_agnt_trans" value="Yes"
                                            {{ $tag->tag_agnt_trans === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesagnttrans">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noagnttrans"
                                            name="tag_agnt_trans" value="No"
                                            {{ $tag->tag_agnt_trans === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noagnttrans">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Do you have your own tagging or agent transfer form (if yes
                                        please
                                        attach)?&nbsp;<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesagntfrm"
                                            name="tag_trans_frm" value="Yes"
                                            {{ $tag->tag_trans_frm === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesagntfrm">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noagntfrm" name="tag_trans_frm"
                                            value="No" {{ $tag->tag_trans_frm === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noagntfrm">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Tagging and agent transfer guidelines&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yestransguide"
                                            name="tag_trans_gudlne" value="Yes"
                                            {{ $tag->tag_trans_gudlne === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                            for="yestransguide">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="notransguide"
                                            name="tag_trans_gudlne" value="No"
                                            {{ $tag->tag_trans_gudlne === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="notransguide">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Tagging and agent transfer deadlines&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yestransdlne"
                                            name="tag_trans_dlne" value="Yes"
                                            {{ $tag->tag_trans_dlne === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yestransdlne">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="notransdlne"
                                            name="tag_trans_dlne" value="No"
                                            {{ $tag->tag_trans_dlne === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="notransdlne">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Tagging and agent transfer processing time&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesprotime"
                                            name="tag_trans_time" value="Yes"
                                            {{ $tag->tag_trans_time === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesprotime">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noprotime"
                                            name="tag_trans_time" value="No"
                                            {{ $tag->tag_trans_time === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noprotime">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Do you require consent for student through his personal email
                                        address?&nbsp;<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesprsnlemail"
                                            name="tag_prsnl_email" value="Yes"
                                            {{ $tag->tag_prsnl_email === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                            for="yesprsnlemail">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noprsnlemail"
                                            name="tag_prsnl_email" value="No"
                                            {{ $tag->tag_prsnl_email === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noprsnlemail">No</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!-- fee scholarship -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-money-bill-wave"></i><u>Fee and
                                                Scholarship</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Initial Deposit</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_ini_depst"
                                        value="{{$fee->feeschlr_ini_depst}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="feeschlr_ini_depst" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Payment Til CAS and or
                                        Enrollment</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_pymnt"
                                        class="form-control form-control-sm txtOnly" value="{{$fee->feeschlr_pymnt}}"
                                        maxlength="254" id="feeschlr_pymnt" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Foundation Courses
                                        Fee</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_crs"
                                        class="form-control form-control-sm txtOnly" value="{{$fee->feeschlr_crs}}"
                                        maxlength="254" id="feeschlr_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Placement Fee</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_placment"
                                        value="{{$fee->feeschlr_placment}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="feeschlr_placment" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">AVG UG Courses
                                        Fee</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_ug_crs"
                                        value="{{$fee->feeschlr_ug_crs}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="feeschlr_ug_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">AVG PG Courses
                                        Fee</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_pg_crs"
                                        value="{{$fee->feeschlr_pg_crs}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="feeschlr_pg_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Scholarship For Pakistani
                                        students</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_pak_stu"
                                        value="{{$fee->feeschlr_pak_stu}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="feeschlr_pak_stu" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee payment method from
                                        Pakistan</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_pak_mthd"
                                        value="{{$fee->feeschlr_pak_mthd}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="feeschlr_pak_mthd" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Installment Plan</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_intslmnt"
                                        value="{{$fee->feeschlr_intslmnt}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="feeschlr_intslmnt" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Refund Policy on change
                                        of mind </label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_refnd"
                                        class="form-control form-control-sm txtOnly" value="{{$fee->feeschlr_refnd}}"
                                        maxlength="254" id="feeschlr_refnd" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee acknowledgement
                                        Time</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="feeschlr_ackndgmnt"
                                        value="{{$fee->feeschlr_ackndgmnt}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="feeschlr_ackndgmnt" required>
                                </div>
                                <!-- english tests -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-language"></i><u>English Language Tests
                                                Accepted
                                                other
                                                than SELT</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5"></div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">IELTS for UKVI
                                        Academic</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_ielts"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_ielts}}" id="engtst_ielts" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">PTE Academic
                                        UKVI</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_pte"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_pte}}" id="engtst_pte" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Trinity College
                                        London
                                        ISE</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yestrntyclg"
                                            name="engtst_tri_clg" value="Yes"
                                            {{ $lang->engtst_tri_clg === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yestrntyclg">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="notrntyclg"
                                            name="engtst_tri_clg" value="No"
                                            {{ $lang->engtst_tri_clg === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="notrntyclg">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">LanguageCert
                                        SELT</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_lngcrt"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_lngcrt}}" id="engtst_lngcrt" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">English language level
                                        test</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yeslvltst" name="engtst_lvltst"
                                            value="Yes" {{ $lang->engtst_lvltst === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yeslvltst">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nolvltst" name="engtst_lvltst"
                                            value="No" {{ $lang->engtst_lvltst === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nolvltst">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">IELTS
                                        Academic/indicator</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_ieltsacdmc"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$lang->engtst_ieltsacdmc}}" maxlength="254" id="engtst_ieltsacdmc"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">PTE Academic (Online
                                        Version)</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_pteacdmc"
                                        class="form-control form-control-sm txtOnly" value="{{$lang->engtst_oet}}"
                                        maxlength="254" id="engtst_pteacdmc" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Oxford International (OIETC)
                                        ELLT</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesoxfrdellt"
                                            name="engtst_oxfrdellt" value="Yes"
                                            {{ $lang->engtst_oxfrdellt === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesoxfrdellt">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nooxfrdellt"
                                            name="engtst_oxfrdellt" value="No"
                                            {{ $lang->engtst_oxfrdellt === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nooxfrdellt">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">OET</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_oet"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_oet}}" id="engtst_oet" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">TOEFL iBT (and TOEFL
                                        at
                                        home)</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_toefl"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_toefl}}" id="engtst_toefl" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Doulingo</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_doulingo"
                                        class="form-control form-control-sm txtOnly" value="{{$lang->engtst_doulingo}}"
                                        maxlength="254" id="engtst_doulingo" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Password</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_pswrd"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_pswrd}}" id="engtst_pswrd" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Language Cert
                                        Internaltional ESOL Online</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_lngcert_esol"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$lang->engtst_lngcert_esol}}" maxlength="254" id="engtst_lngcert_esol"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">MOI Acceptance and its
                                        conditions</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesmoiaccpt"
                                            name="engtst_moiaccpt" value="Yes"
                                            {{ $lang->engtst_moiaccpt === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesmoiaccpt">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nomoiaccpt"
                                            name="engtst_moiaccpt" value="No"
                                            {{ $lang->engtst_moiaccpt === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nomoiaccpt">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you have your Institute's own
                                        test?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesunitst" name="engtst_unitst"
                                            value="Yes" {{ $lang->engtst_unitst === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesunitst">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nounitst" name="engtst_unitst"
                                            value="No" {{ $lang->engtst_unitst === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nounitst">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Internal Test and
                                        method
                                        to book it</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_intrnltst"
                                        class="form-control form-control-sm txtOnly" value="{{$lang->engtst_intrnltst}}"
                                        maxlength="254" id="engtst_intrnltst" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">International
                                        Baccalaureate(A or B Higher)</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_intrnlbch"
                                        class="form-control form-control-sm txtOnly" value="{{$lang->engtst_intrnlbch}}"
                                        maxlength="254" id="engtst_intrnlbch" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">International
                                        Baccalaureate(B Standard)</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_intrnlbch_b"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$lang->engtst_intrnlbch_b}}" maxlength="254" id="engtst_intrnlbch_b"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">GCSE/IGCSE English
                                        Language </label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_englng"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_englng}}" id="engtst_englng" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">OxfordAQA GCSE
                                    </label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_oxfr_aqa"
                                        class="form-control form-control-sm txtOnly" value="{{$lang->engtst_oxfr_aqa}}"
                                        maxlength="254" id="engtst_oxfr_aqa" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Gatehouse
                                        International
                                        ESOL</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_gatehouse"
                                        class="form-control form-control-sm txtOnly" value="{{$lang->engtst_gatehouse}}"
                                        maxlength="254" id="engtst_gatehouse" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer English Language
                                        exemption for students with more than 70% in their English Subject of
                                        HSSC?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesenglng"
                                            name="engtst_englng_exmptn" value="Yes"
                                            {{ $lang->engtst_englng_exmptn === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesenglng">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noenglng"
                                            name="engtst_englng_exmptn" value="No"
                                            {{ $lang->engtst_englng_exmptn === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noenglng">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Any fee offers for the English
                                        test i.e some universities issue a free voucher for certain language
                                        tests?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_feeofr"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_feeofr}}" id="engtst_feeofr" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Any other English
                                        langauage test accepted?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_othrtst"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_othrtst}}" id="engtst_othrtst" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Student who is
                                        studying
                                        at a UK Institute qualifies for an IELTS exemption?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_ieltsqlfy"
                                        class="form-control form-control-sm txtOnly" value="{{$lang->engtst_ieltsqlfy}}"
                                        maxlength="254" id="engtst_ieltsqlfy" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Minimum SELT score
                                        required for UG programmes</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_selt_ug"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_selt_ug}}" id="engtst_selt_ug" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Minimum SELT score
                                        required for PG programmes</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="engtst_selt_pg"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$lang->engtst_selt_pg}}" id="engtst_selt_pg" required>
                                </div>
                                <!-- presessional -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-cogs"></i><u>Pre-Sessional</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5"></div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer pre-sessional for UG
                                        and
                                        PG entry</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yespresess"
                                            name="presess_ug_pg" value="Yes"
                                            {{ $sess->presess_ug_pg === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yespresess">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nopresess" name="presess_ug_pg"
                                            value="No" {{ $sess->presess_ug_pg === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nopresess">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Is pre-sessional offered for
                                        students
                                        who have taken non-SELT exams?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesnonselt"
                                            name="presess_non_selt" value="Yes"
                                            {{ $sess->presess_non_selt === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesnonselt">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nononselt"
                                            name="presess_non_selt" value="No"
                                            {{ $sess->presess_non_selt === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nononselt">No</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!-- courses -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-book"></i><u>Courses</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5"></div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Hot Courses</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="crs_hot"
                                        class="form-control form-control-sm txtOnly" value="{{$crs->crs_hot}}"
                                        maxlength="254" id="crs_hot" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Course List for
                                        Foundation and Pre-Masters</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="crs_pre_mstr"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$crs->crs_pre_mstr}}" id="crs_pre_mstr" required>
                                </div>
                                <!-- contact detail -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-phone-alt"></i><u>Key Support Contact
                                                details</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5"></div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Contact details of
                                        regional/country manager</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="cont_con_mngr"
                                        class="form-control form-control-sm txtOnly" value="{{$contact->cont_con_mngr}}"
                                        maxlength="254" id="cont_con_mngr" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">WhatsApp numbers of
                                        key
                                        Contacts</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="cont_whtsapp"
                                        class="form-control form-control-sm txtOnly" value="{{$contact->cont_whtsapp}}"
                                        maxlength="254" id="cont_whtsapp" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Admissions team
                                        Contact
                                        details</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="cont_admsn_team"
                                        value="{{$contact->cont_admsn_team}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="cont_admsn_team" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Finance department
                                        contact details</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="cont_fince_dprt"
                                        value="{{$contact->cont_fince_dprt}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="cont_fince_dprt" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Compliance department
                                        contact details</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="cont_cmplnce_dprt"
                                        value="{{$contact->cont_cmplnce_dprt}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="cont_cmplnce_dprt" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Contact details for
                                        application tagging</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="cont_app_tag"
                                        class="form-control form-control-sm txtOnly" value="{{$contact->cont_app_tag}}"
                                        maxlength="254" id="cont_app_tag" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Marketing team
                                        Contact
                                        details</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="cont_mrkt_team"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$contact->cont_mrkt_team}}" maxlength="254" id="cont_mrkt_team"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Who to contact to be
                                        added on t the broadcasting list?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="cont_brdcst"
                                        class="form-control form-control-sm txtOnly" value="{{$contact->cont_brdcst}}"
                                        maxlength="254" id="cont_brdcst" required>
                                </div>
                                <!-- accomodation -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-home"></i><u>Accommodation</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5"></div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer
                                        your own student residence or through third party?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="acmo_residnce"
                                        class="form-control form-control-sm txtOnly" value="{{$accomo->acmo_residnce}}"
                                        maxlength="254" id="acmo_residnce" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Contact detail of
                                        accommodation team</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="acmo_contact"
                                        class="form-control form-control-sm txtOnly" value="{{$accomo->acmo_contact}}"
                                        maxlength="254" id="acmo_contact" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Accommodation cost
                                        range (per academic year)</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="acmo_cost_rng"
                                        class="form-control form-control-sm txtOnly" value="{{$accomo->acmo_cost_rng}}"
                                        maxlength="254" id="acmo_cost_rng" required>
                                </div>
                            </div>
                            <div class="row">
                                <!-- additional information -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-info-circle"></i><u>Additional
                                                Information</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Other selling
                                        features
                                        such as free shuttle service airport meet and greet</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="addinfo_selng_feature"
                                        value="{{$info->addinfo_selng_feature}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="addinfo_selng_feature" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">see some further
                                        information </label>
                                    <input style="height: 30px;width: 97%;" type="text" name="addinfo_further_feature"
                                        value="{{$info->addinfo_further_feature}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="addinfo_further_feature" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Employee Rate</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="addinfo_emp_rate"
                                        value="{{$info->addinfo_emp_rate}}" class="form-control form-control-sm txtOnly"
                                        maxlength="254" id="addinfo_emp_rate" required>
                                </div>
                                <!-- pathway related question -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-map-signs"></i><u>Pathways related
                                                questions</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5"></div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer single
                                        CAS
                                        or ICAS for IFY?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_ify"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$pthwyqstn->pwqstn_ify}}" id="pwqstn_ify" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirements
                                        of
                                        IFY on the basis of SSC</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_acdmc_requirment"
                                        value="{{$pthwyqstn->pwqstn_acdmc_requirment}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="pwqstn_acdmc_requirment" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Mimnimum Requirements
                                        of
                                        IELTS for SSC base</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_min_req"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$pthwyqstn->pwqstn_min_req}}" maxlength="254" id="pwqstn_min_req"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirements
                                        of
                                        IFY on the basis of HSC</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_acdmc_req_ify"
                                        value="{{$pthwyqstn->pwqstn_acdmc_req_ify}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="pwqstn_acdmc_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Minimum English
                                        requiremnts on HSC base</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_acdmc_req"
                                        value="{{$pthwyqstn->pwqstn_acdmc_req}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="pwqstn_acdmc_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Accepted gap for
                                        IFY</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_gap_ify"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$pthwyqstn->pwqstn_gap_ify}}" maxlength="254" id="pwqstn_gap_ify"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Age limit for
                                        IFY</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_age_ify"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$pthwyqstn->pwqstn_age_ify}}" id="pwqstn_age_ify" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Courses of
                                        IFY</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_crs_ify"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$pthwyqstn->pwqstn_crs_ify}}" maxlength="254" id="pwqstn_crs_ify"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Progression for
                                        special
                                        courses</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_pro_crs"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$pthwyqstn->pwqstn_pro_crs}}" maxlength="254" id="pwqstn_pro_crs"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee and scholarship
                                        of
                                        IFY</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pwqstn_fee_schlr_ify"
                                        value="{{$pthwyqstn->pwqstn_fee_schlr_ify}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="pwqstn_fee_schlr_ify" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept DAE diploma for
                                        IFY?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesaccptdae"
                                            name="pwqstn_accpt_dae" value="Yes"
                                            {{ $pthwyqstn->pwqstn_accpt_dae === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesaccptdae">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noaccptdae"
                                            name="pwqstn_accpt_dae" value="No"
                                            {{ $pthwyqstn->pwqstn_accpt_dae === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noaccptdae">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer A-level or O-level
                                        entry
                                        for IFY?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesentryify"
                                            name="pwqstn_entry_ify" value="Yes"
                                            {{ $pthwyqstn->pwqstn_entry_ify === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesentryify">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noentryify"
                                            name="pwqstn_entry_ify" value="No"
                                            {{ $pthwyqstn->pwqstn_entry_ify === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noentryify">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept distance
                                        learning?</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdislrng"
                                            name="pwqstn_distnce_learning" value="Yes"
                                            {{ $pthwyqstn->pwqstn_distnce_learning === 'Yes' ? 'checked' : '' }}
                                            required>
                                        <label class="form-check-label" for="yesdislrng">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nodislrng"
                                            name="pwqstn_distnce_learning" value="No"
                                            {{ $pthwyqstn->pwqstn_distnce_learning === 'No' ? 'checked' : '' }}
                                            required>
                                        <label class="form-check-label" for="nodislrng">No</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!-- iy1 -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-info-circle"></i><u>IY1</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirement of
                                        IY1</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="iy_acd_req"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ini->iy_acd_req}}" id="iy_acd_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels"> Minimum English
                                        Requirements for IY1</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="iy_min_eng_req"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ini->iy_min_eng_req}}" id="iy_min_eng_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirements
                                        for
                                        2 years Bachelor</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="iy_two_yrs_bach"
                                        class="form-control form-control-sm txtOnly" value="{{$ini->iy_two_yrs_bach}}"
                                        maxlength="254" id="iy_two_yrs_bach" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept Two
                                        years
                                        Bachelor for IY1?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="iy_acc_two_yrs_bach"
                                        class="form-control form-control-sm txtOnly"
                                        value="{{$ini->iy_acc_two_yrs_bach}}" maxlength="254" id="iy_acc_two_yrs_bach"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Accepted gap for IFY
                                    </label>
                                    <input style="height: 30px;width: 97%;" type="text" name="iy_acc_gap"
                                        class="form-control form-control-sm txtOnly" maxlength="254" id="iy_acc_gap"
                                        value="{{$ini->iy_acc_gap}}" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Age limit for IFY
                                    </label>
                                    <input style="height: 30px;width: 97%;" type="text" name="iy_age_lim"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ini->iy_age_lim}}" id="iy_age_lim" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Courses of
                                        IFY</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="iy_crs"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ini->iy_crs}}" id="iy_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Progression for
                                        special
                                        courses</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="iy_pro_crs"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ini->iy_pro_crs}}" id="iy_pro_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee and scholarship
                                        of
                                        IY1</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="iy_fee_schlr"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        value="{{$ini->iy_fee_schlr}}" id="iy_fee_schlr" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you Offer A-level
                                        Entry</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesalvlentry"
                                            name="iy_a_lvl_entry" value="Yes"
                                            {{ $ini->iy_a_lvl_entry === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="yesalvlentry">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="noalvlentry"
                                            name="iy_a_lvl_entry" value="No"
                                            {{ $ini->iy_a_lvl_entry === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="noalvlentry">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept distance
                                        learning</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdis_learning"
                                            name="iy_dis_lrng" value="Yes"
                                            {{ $ini->iy_dis_lrng === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                            for="yesdis_learning">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nodis_learning"
                                            name="iy_dis_lrng" value="No"
                                            {{ $ini->iy_dis_lrng === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nodis_learning">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept DAE Diploma</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdae_diploma"
                                            name="iy_acc_dae" value="Yes"
                                            {{ $ini->iy_acc_dae === 'Yes' ? 'checked' : '' }} required>
                                        <label class="form-check-label"
                                            for="yesdae_diploma">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nodae_diploma"
                                            name="iy_acc_dae" value="No"
                                            {{ $ini->iy_acc_dae === 'No' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="nodae_diploma">No</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!-- pmp -->
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-tasks"></i><u>PMP:</u></span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do You Offer single
                                        CAS
                                        or ICAS?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_ofr_sngl"
                                        class="form-control form-control-sm txtOnly" value="{{$pmp->pmp_ofr_sngl}}"
                                        maxlength="254" id="pmp_ofr_sngl" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirements
                                        of
                                        PMP</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_acdm_req"
                                        class="form-control form-control-sm txtOnly" value="{{$pmp->pmp_acdm_req}}"
                                        maxlength="254" id="pmp_acdm_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept 2 years
                                        bachelor and 2 year Master?</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_two_yrs_bach_mstr"
                                        value="{{$pmp->pmp_two_yrs_bach_mstr}}"
                                        class="form-control form-control-sm txtOnly" maxlength="254"
                                        id="pmp_two_yrs_bach_mstr" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Minimum English
                                        requirments for PMP</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_min_req"
                                        class="form-control form-control-sm txtOnly" value="{{$pmp->pmp_min_req}}"
                                        maxlength="254" id="pmp_min_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Age limit of PMP
                                        students</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_age_lim"
                                        class="form-control form-control-sm txtOnly" value="{{$pmp->pmp_age_lim}}"
                                        maxlength="254" id="pmp_age_lim" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Gap limit for
                                        PMP</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_gap_lim"
                                        class="form-control form-control-sm txtOnly" value="{{$pmp->pmp_gap_lim}}"
                                        maxlength="254" id="pmp_gap_lim" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">English Accepted
                                        Tests</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_eng_tst"
                                        class="form-control form-control-sm txtOnly" value="{{$pmp->pmp_eng_tst}}"
                                        maxlength="254" id="pmp_eng_tst" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept level 7
                                        diplomas</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yessvnlvldiploma"
                                            name="pmp_svn_lvl_diploma" value="Yes"
                                            {{ $pmp->pmp_svn_lvl_diploma === 'Yes' ? 'checked' : '' }}>
                                        <label class="form-check-label"
                                            for="yessvnlvldiploma">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nosvnlvldiploma"
                                            name="pmp_svn_lvl_diploma" value="No"
                                            {{ $pmp->pmp_svn_lvl_diploma === 'No' ? 'checked' : '' }}>
                                        <label class="form-check-label"
                                            for="nosvnlvldiploma">No</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="casesvnlvldiploma"
                                            name="pmp_svn_lvl_diploma" value="Case By Case"
                                            {{ $pmp->pmp_svn_lvl_diploma === 'Case By Case' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="casesvnlvldiploma">Case By Case</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept level 5 or 6
                                        diplomas</label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesfivelvldiploma"
                                            name="pmp_five_lvl_diploma" value="Yes"
                                            {{ $pmp->pmp_five_lvl_diploma === 'Yes' ? 'checked' : '' }}>
                                        <label class="form-check-label"
                                            for="yesfivelvldiploma">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nofivelvldiploma"
                                            name="pmp_five_lvl_diploma" value="No"
                                            {{ $pmp->pmp_five_lvl_diploma === 'No' ? 'checked' : '' }}>
                                        <label class="form-check-label"
                                            for="nofivelvldiploma">No</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="casefivelvldiploma"
                                            name="pmp_five_lvl_diploma" value="Case By Case"
                                            {{ $pmp->pmp_five_lvl_diploma === 'Case By Case' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="casefivelvldiploma">Case By Case</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Distance learning is accepted for
                                        PMP
                                    </label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdis_lrng"
                                            name="pmp_dis_lrng" value="Yes"
                                            {{ $pmp->pmp_dis_lrng === 'Yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="yesdis_lrng">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="nodis_lrng" name="pmp_dis_lrng"
                                            value="No" {{ $pmp->pmp_dis_lrng === 'No' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="nodis_lrng">No</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="casedis_lrng"
                                            name="pmp_dis_lrng" value="Case By Case"
                                            {{ $pmp->pmp_dis_lrng === 'Case By Case' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="casedis_lrng">Case By Case</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee and scholarship
                                        of
                                        PMP</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_fee_schlr"
                                        class="form-control form-control-sm txtOnly" value="{{$pmp->pmp_fee_schlr}}"
                                        maxlength="254" id="pmp_fee_schlr" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Courses For
                                        PMP</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_crs"
                                        class="form-control form-control-sm txtOnly" value="{{$pmp->pmp_crs}}"
                                        maxlength="254" id="pmp_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Progression for
                                        special
                                        Courses</label>
                                    <input style="height: 30px;width: 97%;" type="text" name="pmp_pro_crs"
                                        class="form-control form-control-sm txtOnly" value="{{$pmp->pmp_pro_crs}}"
                                        maxlength="254" id="pmp_pro_crs" required>
                                </div>
                            </div>
                    </div>
                    <div class="mb-2 mt-2">
                        <center>
                            <button type="submit" class="btn btn-sm btn-success" id="edit_feature_btn">Update</button>
                        </center>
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
    $(document).ready(function () {
        var selectedCampus = @json($selectedCampus ?? '');

        $('#uni_main_camp').on('change', function () {
            var instituteId = $(this).val();
            if (instituteId !== '') {
                $.ajax({
                    url: '/get-campuses/' + instituteId,
                    type: 'GET',
                    success: function (campuses) {
                        $('#uni_branch_camp').empty().append('<option value="">Please Select Campus</option>');
                        $.each(campuses, function (index, campus) {
                            var selected = (campus === selectedCampus) ? 'selected' : '';
                            $('#uni_branch_camp').append('<option value="' + campus + '" ' + selected + '>' + campus + '</option>');
                        });
                    },
                    error: function () {
                        $('#uni_branch_camp').html('<option value="">No Campuses Found</option>');
                    }
                });
            } else {
                $('#uni_branch_camp').html('<option value="">Please Select Campus</option>');
            }
        });

        // 🟡 Trigger change if value is already selected (for edit)
        if ($('#uni_main_camp').val()) {
            $('#uni_main_camp').trigger('change');
        }
    });

// dynamic dropdown
    $(document).ready(function() {

        let selectedCourse = @json($selectedCourseId); // Laravel se pass kiya gaya selected course ID

        function loadCourses() {
            var universityId = $('#uni_main_camp').val();
            var degreeLevel = $('#degree').val();

            if (universityId && degreeLevel) {
                $.ajax({
                    url: "{{url('fetchcoursedd')}}",
                    type: "POST",
                    data: {
                        university_id: universityId,
                        crs_deg: degreeLevel,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('.crs-dd').html('<option value="">Select Course</option>');
                        $.each(result.courses, function(key, value) {
                            let isSelected = (value.id == selectedCourse) ? 'selected' : '';
                            $('.crs-dd').append('<option value="' + value.id + '" ' + isSelected + '>' + value.crs_name + '</option>');
                        });
                    }
                });
            } else {
                $('.crs-dd').html('<option value="">Select Course</option>');
            }
        }

        // Load courses on page load if both values are already filled
        if ($('#uni_main_camp').val() && $('#degree').val()) {
            loadCourses();
        }

        $('#uni_main_camp').on('change', function() {
            loadCourses();
        });

        $('#degree').on('change', function() {
            loadCourses();
        });
    });

// step form hide n show
$(document).ready(function() {
    function disableAllInputs() {
        $('#sectionstep3 :input, #sectionstep4 :input, #sectionstep5 :input').prop('disabled', true);
    }

    function enableInputsInSection(sectionId) {
        $(sectionId + ' :input').prop('disabled', false);
    }

    $('#degree').on('change', function() {
        var selectedDegree = $(this).val();

        // Hide all and disable their inputs first
        $('#sectionstep3, #sectionstep4, #sectionstep5').hide();
        disableAllInputs();

        // Now show and enable only the relevant section
        if (selectedDegree === 'UG') {
            $('#sectionstep3').show();
            enableInputsInSection('#sectionstep3');
        } else if (selectedDegree === 'PG') {
            $('#sectionstep4').show();
            enableInputsInSection('#sectionstep4');
        } else if (selectedDegree === 'Intermediate') {
            $('#sectionstep5').show();
            enableInputsInSection('#sectionstep5');
        }
    });

    // Trigger once on page load (for edit pages)
    $('#degree').trigger('change');
});

$(document).ready(function() {
    function disableAllInputs() {
        $('#sectionstep0 :input, #sectionstep1 :input, #sectionstep2 :input').prop('disabled', true);
    }

    function enableInputsInSection(sectionId) {
        $(sectionId + ' :input').prop('disabled', false);
    }

    $('input[name="path_type"]').on('change', function() {
        var selectedValue = $(this).val();

        // Hide all sections and disable their inputs
        $('#sectionstep0, #sectionstep1, #sectionstep2').hide();
        disableAllInputs();

        // Show selected and enable inputs
        if (selectedValue === 'pathways') {
            $('#sectionstep0').show();
            enableInputsInSection('#sectionstep0');
        } else if (selectedValue === 'foundation') {
            $('#sectionstep1').show();
            enableInputsInSection('#sectionstep1');
        } else if (selectedValue === 'topup') {
            $('#sectionstep2').show();
            enableInputsInSection('#sectionstep2');
        }
    });

    // Trigger default selected radio on page load
    $('input[name="path_type"]:checked').trigger('change');
});

function toggleSection() {
    const selected = document.getElementById('sectionSelector').value;

    // Hide all sections
    document.getElementById('sectionstep0').style.display = 'none';
    document.getElementById('sectionstep1').style.display = 'none';
    document.getElementById('sectionstep2').style.display = 'none';

    // Disable all inputs
    $('#sectionstep0 :input, #sectionstep1 :input, #sectionstep2 :input').prop('disabled', true);

    // Show selected and enable inputs
    const selectedSectionId = '#sectionstep' + selected;
    document.getElementById('sectionstep' + selected).style.display = 'block';
    $(selectedSectionId + ' :input').prop('disabled', false);
}

document.addEventListener('DOMContentLoaded', function() {
    toggleSection();

    document.getElementById('sectionSelector').addEventListener('change', toggleSection);
});
</script>
<!-- Include Select2 CSS -->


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
</script>

@endsection