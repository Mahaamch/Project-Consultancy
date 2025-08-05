@extends('layouts.master')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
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

.form-check-label {
    margin-right: 2px;
    font-size: 14px;
}

.error-field {
    border: 2px solid red;
}
</style>
<div class="form-outer" style="margin-top:7%;">
    <form id="msform" novalidate>
        @csrf
        <div class="card">
            <div class="card-header  text-white" style="background-color: #6E11B0;">Main Features:</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label style="font-size:14px;" for="">Country <span style="color:red">*</span></label>
                        <select name="con_id" class="form-control form-control-sm con-dd" required id="con_name">
                            <option value="">Select Country</option>
                            @foreach($country as $list)
                            <option value="{{$list->id}}">{{$list->con_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="contact">Institute<strong class="text-danger">*</strong></label>
                        <select name="uni_main_camp" class="form-control form-control-sm uni-dd" required
                            id="uni_main_camp">
                            <option value="">Please Select Institute</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="contact">Campus</label>
                        <select name="uni_branch_camp" class="form-control form-control-sm" required
                            id="uni_branch_camp">
                            <option value="">Please Select Campus</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="degree">Degree Level&nbsp;<strong class="text-danger">*</strong></label>
                        <select name="crs_deg" id="degree" class="form-control form-control-sm deg-dd" required>
                            <option value="">Please Select Degree Level</option>
                            @foreach($level as $data)
                            <option value="{{$data->id}}">{{$data->deglvl_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="degree">Course&nbsp;<strong class="text-danger">*</strong></label>
                        <select name="crs_id" id="crs_name" class="form-control form-control-sm crs-dd" required>
                            <option value="">Select Course</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="email">Eligibility Criteria<strong class="text-danger">*</strong></label>
                        <input type="text" name="uni_criteria" id="inputpercent" class="form-control form-control-sm"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label for="contact">Key Rankings of the Institute</label>
                        <input type="text" name="uni_rank" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label for="contact">
                            Available Intakes
                        </label>
                        <select name="uni_intake[]" multiple class="form-control form-control-sm" id="intake" required>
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

                    <div class="col-md-6">
                        <label for="phone">Commercial Experience as Study
                            Gap?<strong class="text-danger">*</strong></label>
                        <div class="form-check">
                            &nbsp;&nbsp;&nbsp;
                            <input type="radio" class="form-check-input" checked id="yesCompExp" name="uni_comp_exp"
                                value="Yes" required>
                            <label class="form-check-label" for="yesCompExp">Yes</label>&nbsp;&nbsp;
                            <input type="radio" class="form-check-input" id="noCompExp" name="uni_comp_exp" value="No"
                                required>
                            <label class="form-check-label" for="noCompExp">No</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="phone">Do you allow spouses and dependents for PG
                            degrees?&nbsp;<strong class="text-danger">*</strong></label>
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
                </div>
            </div>
            <!-- Accordion Sections (2 to 7) -->
            <div class="accordion" id="formSections">

                <!-- Section 2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                            aria-controls="collapseTwo">
                            Paths:
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="radio" name="path_type" checked value="pathways" id="pathways">
                                    Pathways
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" name="path_type" value="foundation" id="foundation"> Foundation
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" name="path_type" value="topup" id="topup"> Topup
                                </div>
                            </div>
                            <div class="form-card" style="display:none;" id="sectionstep0">
                                <div class="row">
                                    <div class="col-md-7 col-sm-7">
                                        <div class="title fs-title"><span
                                                style="font-size:18px;text-transform:uppercase;"><i
                                                    class="fas fa-route"></i><u> Pathways:</u></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own pathway programmes or only through
                                            a pathway provider?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespwpro" name="pw_pro"
                                                value="Yes" required>
                                            <label class="form-check-label" for="yespwpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nopwpro"
                                                name="pw_pro" value="No" required>
                                            <label class="form-check-label" for="nopwpro">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">If Yes then do you accept
                                            SSC with more than 70% marks for your aown pathways?<strong
                                                class="text-danger">*</strong></label>
                                        <input style="height: 30px;font-size:12px;width: 137%;" type="text"
                                            name="pw_marks" class="form-control " maxlength="254" id="pw_marks"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for pathway programmes
                                            with UG?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="cas" name="pw_ug_pro"
                                                value="CAS" required>
                                            <label class="form-check-label" for="cas">CAS</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="icas"
                                                name="pw_ug_pro" value="ICAS" required>
                                            <label class="form-check-label" for="icas">ICAS</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespremstr"
                                                name="pw_pre_mstr" value="Yes" required>
                                            <label class="form-check-label"
                                                for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nopremstr"
                                                name="pw_pre_mstr" value="No" required>
                                            <label class="form-check-label" for="nopremstr">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for pathway programmes
                                            with PG?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespgpro" name="pw_pg_pro"
                                                value="Yes" required>
                                            <label class="form-check-label" for="yespgpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nopgpro"
                                                name="pw_pg_pro" value="No" required>
                                            <label class="form-check-label" for="nopgpro">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you accept ADP for your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yesadppremstr"
                                                name="pw_adppre_mstr" value="Yes" required>
                                            <label class="form-check-label"
                                                for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="noadppremstr"
                                                name="pw_adppre_mstr" value="No" required>
                                            <label class="form-check-label"
                                                for="noadppremstr">No</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="caseadppremstr"
                                                name="pw_adppre_mstr" value="Case By Case" required>
                                            <label class="form-check-label" for="caseadppremstr">Case By
                                                Case</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Do you accept DAE and two
                                            yeasr bachelors for pre-masters programmes?</label>
                                        <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                            name="pw_daepro" class="form-control " maxlength="254" id="pw_daepro"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Study gap accepted for
                                            pathway programmes</label>
                                        <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="pw_gap"
                                            class="form-control " maxlength="254" id="pw_gap" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you consider commercial experience as study
                                            gap?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yescomexp" name="pw_comexp"
                                                value="Yes" required>
                                            <label class="form-check-label"
                                                for="yescomexp">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nocomexp"
                                                name="pw_comexp" value="No" required>
                                            <label class="form-check-label" for="nocomexp">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-card" style="display:none;" id="sectionstep1">
                                <div class="row">
                                    <div class="col-md-7 col-sm-7">
                                        <div class="title fs-title"><span
                                                style="font-size:18px;text-transform:uppercase;"><i
                                                    class="fas fa-route"></i><u> Foundation:</u></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own foundation programmes or only
                                            through
                                            a foundation provider?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yesfdpro" name="fd_pro"
                                                value="Yes" required>
                                            <label class="form-check-label" for="yesfdpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nofdpro"
                                                name="fd_pro" value="No" required>
                                            <label class="form-check-label" for="nofdpro">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">If Yes then do you accept
                                            SSC with more than 70% marks for your own foundation?<strong
                                                class="text-danger">*</strong></label>
                                        <input style="height: 30px;font-size:12px;width: 137%;" type="text"
                                            name="fd_marks" class="form-control" maxlength="254" id="fd_marks" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for foundation programmes
                                            with UG?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="cas" name="fd_ug_pro"
                                                value="CAS" required>
                                            <label class="form-check-label" for="cas">CAS</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="icas"
                                                name="fd_ug_pro" value="ICAS" required>
                                            <label class="form-check-label" for="icas">ICAS</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespremstr"
                                                name="fd_pre_mstr" value="Yes" required>
                                            <label class="form-check-label"
                                                for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nopremstr"
                                                name="fd_pre_mstr" value="No" required>
                                            <label class="form-check-label" for="nopremstr">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for pathway programmes
                                            with PG?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespgpro" name="fd_pg_pro"
                                                value="Yes" required>
                                            <label class="form-check-label" for="yespgpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nopgpro"
                                                name="fd_pg_pro" value="No" required>
                                            <label class="form-check-label" for="nopgpro">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you accept ADP for your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yesadppremstr"
                                                name="fd_adppre_mstr" value="Yes" required>
                                            <label class="form-check-label"
                                                for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="noadppremstr"
                                                name="fd_adppre_mstr" value="No" required>
                                            <label class="form-check-label"
                                                for="noadppremstr">No</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="caseadppremstr"
                                                name="fd_adppre_mstr" value="Case By Case" required>
                                            <label class="form-check-label" for="caseadppremstr">Case By
                                                Case</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Do you accept DAE and two
                                            yeasr bachelors for pre-masters programmes?</label>
                                        <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                            name="fd_daepro" class="form-control " maxlength="254" id="fd_daepro"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Study gap accepted for
                                            pathway programmes</label>
                                        <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="fd_gap"
                                            class="form-control " maxlength="254" id="fd_gap" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you consider commercial experience as study
                                            gap?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yescomexp" name="fd_comexp"
                                                value="Yes" required>
                                            <label class="form-check-label"
                                                for="yescomexp">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nocomexp"
                                                name="fd_comexp" value="No" required>
                                            <label class="form-check-label" for="nocomexp">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-card" style="display:none;" id="sectionstep2">
                                <div class="row">
                                    <div class="col-md-7 col-sm-7">
                                        <div class="title fs-title"><span
                                                style="font-size:18px;text-transform:uppercase;"><i
                                                    class="fas fa-route"></i><u> Topup:</u></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own Topup programmes or only through
                                            a Topup provider?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yestopuppro"
                                                name="topup_pro" value="Yes" required>
                                            <label class="form-check-label"
                                                for="yestopuppro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="notopuppro"
                                                name="topup_pro" value="No" required>
                                            <label class="form-check-label" for="notopuppro">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">If Yes then do you accept
                                            SSC with more than 70% marks for your aown Topups?<strong
                                                class="text-danger">*</strong></label>
                                        <input style="height: 30px;font-size:12px;width: 137%;" type="text"
                                            name="topup_marks" class="form-control " maxlength="254" id="topup_marks"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for Topup programmes
                                            with UG?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="cas" name="topup_ug_pro"
                                                value="CAS" required>
                                            <label class="form-check-label" for="cas">CAS</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="icas"
                                                name="topup_ug_pro" value="ICAS" required>
                                            <label class="form-check-label" for="icas">ICAS</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespremstr"
                                                name="topup_pre_mstr" value="Yes" required>
                                            <label class="form-check-label"
                                                for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nopremstr"
                                                name="topup_pre_mstr" value="No" required>
                                            <label class="form-check-label" for="nopremstr">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you offer single CAS or ICAS for Topup programmes
                                            with PG?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yespgpro"
                                                name="topup_pg_pro" value="Yes" required>
                                            <label class="form-check-label" for="yespgpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nopgpro"
                                                name="topup_pg_pro" value="No" required>
                                            <label class="form-check-label" for="nopgpro">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Do you accept ADP for your own pre-masters?&nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yesadppremstr"
                                                name="topup_adppre_mstr" value="Yes" required>
                                            <label class="form-check-label"
                                                for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="noadppremstr"
                                                name="topup_adppre_mstr" value="No" required>
                                            <label class="form-check-label"
                                                for="noadppremstr">No</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="caseadppremstr"
                                                name="topup_adppre_mstr" value="Case By Case" required>
                                            <label class="form-check-label" for="caseadppremstr">Case By
                                                Case</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Do you accept DAE and two
                                            years bachelors for pre-masters programmes?</label>
                                        <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                            name="topup_daepro" class="form-control " maxlength="254" id="topup_daepro"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="font-size:14px;" class="fieldlabels">Study gap accepted for
                                            Topup programmes</label>
                                        <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                            name="topup_gap" class="form-control " maxlength="254" id="topup_gap"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone">Commercial experience as study
                                            gap?&nbsp;<strong class="text-danger">*</strong></label>
                                        <div class="form-check">
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input" id="yescomexp"
                                                name="topup_comexp" value="Yes" required>
                                            <label class="form-check-label"
                                                for="yescomexp">YES</label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" checked class="form-check-input" id="nocomexp"
                                                name="topup_comexp" value="No" required>
                                            <label class="form-check-label" for="nocomexp">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3 -->
                <div class="accordion-item" id="step3">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree"
                            aria-expanded="false" aria-controls="collapseThree">
                            Degree Level:
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="" id="sectionstep3">
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-md-7 col-sm-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-graduation-cap"></i><u>
                                                        Undergraduate:</u></span>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="phone">Do you aacept HSSC for direct UG
                                                programmes?&nbsp;<strong class="text-danger">*</strong></label>
                                            <div class="form-check">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="yeshssc" name="ug_hssc"
                                                    value="Yes" required>
                                                <label class="form-check-label"
                                                    for="yeshssc">YES</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" checked class="form-check-input" id="nohssc"
                                                    name="ug_hssc" value="No" required>
                                                <label class="form-check-label" for="nohssc">No</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">If Yes then minimum %
                                                required in HSSC for UG programmes.<strong
                                                    class="text-danger">*</strong></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="ug_marks" class="form-control " maxlength="254" id="ug_marks"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels"> Minimum % required
                                                in
                                                Bachelor degree (2 years) for UG programmes.<strong
                                                    class="text-danger">*</strong></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="ug_bach_deg" class="form-control " maxlength="254"
                                                id="ug_bach_deg" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Is DAE accepted for
                                                direct UG entry<strong class="text-danger">*</strong></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="ug_dae" class="form-control " maxlength="254" id="ug_dae"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Study Gap accepted
                                                for UG
                                                entry<strong class="text-danger">*</strong></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="ug_gap" class="form-control " maxlength="254" id="ug_gap"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Do you accept
                                                distance
                                                learning qualifications for UG entry?<strong
                                                    class="text-danger">*</strong></label>
                                            <div class="form-check">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="yesdislearn"
                                                    name="ug_dis_learn" value="Yes" required>
                                                <label class="form-check-label"
                                                    for="yesdislearn">YES</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" checked class="form-check-input" id="nodislearn"
                                                    name="ug_dis_learn" value="No" required>
                                                <label class="form-check-label" for="nodislearn">No</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Do you accept credits
                                                transfer for UG programmes and for which year of entry?<strong
                                                    class="text-danger">*</strong></label>
                                            <div class="form-check">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="yescredittrans"
                                                    name="ug_credit_trans" value="Yes" required>
                                                <label class="form-check-label"
                                                    for="yespremstr">YES</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="nocredittrans"
                                                    name="ug_credit_trans" value="No" required>
                                                <label class="form-check-label"
                                                    for="nocredittrans">No</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" checked class="form-check-input"
                                                    id="casecredittrans" name="ug_credit_trans" value="Case By Case"
                                                    required>
                                                <label class="form-check-label" for="casecredittrans">Case By
                                                    Case</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Do you accept
                                                students
                                                for UG top-up (final year entry)?<strong
                                                    class="text-danger">*</strong></label>
                                            <div class="form-check">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="yestopup"
                                                    name="ug_topup" value="Yes" required>
                                                <label class="form-check-label"
                                                    for="yestopup">YES</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" checked class="form-check-input" id="notopup"
                                                    name="ug_topup" value="No" required>
                                                <label class="form-check-label" for="notopup">No</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Top Up
                                                requirements<strong class="text-danger">*</strong></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="ug_topup_req" class="form-control " maxlength="254"
                                                id="ug_topup_req" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Do you offer
                                                placement
                                                with UG?<strong class="text-danger">*</strong></label>
                                            <div class="form-check">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="yesplacment"
                                                    name="ug_placment" value="Yes" required>
                                                <label class="form-check-label"
                                                    for="yesplacment">YES</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" checked class="form-check-input" id="noplacment"
                                                    name="ug_placment" value="No" required>
                                                <label class="form-check-label" for="noplacment">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="" id="sectionstep4">
                                <div class="form-card" style="margin-top:10%">
                                    <div class="row">
                                        <div class="col-md-7 col-sm-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-graduation-cap"></i><u>
                                                        Postgraduate:</u></span>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">How much percentage
                                                is
                                                required for PG programmes(Level 6)<strong
                                                    class="text-danger">*</strong></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="pg_lvl_six" class="form-control " maxlength="254" id="pg_lvl_six"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">How much percentage
                                                is
                                                required for PG programmes(Level 5)<strong
                                                    class="text-danger">*</strong></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="pg_lvl_five" class="form-control " maxlength="254"
                                                id="pg_lvl_five" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Do you accept 2 year
                                                bachelors and 2 years masters for PG programmes?<strong
                                                    class="text-danger">*</strong></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="pg_bachmas_pro" class="form-control " maxlength="254"
                                                id="pg_bachmas_pro" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Study gap accepted
                                                for PG
                                                entry<strong class="text-danger">*</strong></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="pg_gap" class="form-control " maxlength="254" id="pg_gap"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Do you accept
                                                distance
                                                learning qualifiations for PG entry?<strong
                                                    class="text-danger">*</strong></label>
                                            <div class="form-check">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="yesdislrng"
                                                    name="pg_dis_learn" value="Yes" required>
                                                <label class="form-check-label"
                                                    for="yesdislrng">YES</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" checked class="form-check-input" id="nodislrng"
                                                    name="pg_dis_learn" value="No" required>
                                                <label class="form-check-label"
                                                    for="nodislrng">No</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" checked class="form-check-input" id="casedislrng"
                                                    name="pg_dis_learn" value="Case By Case" required>
                                                <label class="form-check-label" for="casedislrng">Case By
                                                    Case</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label style="font-size:14px;" class="fieldlabels">Do you offer
                                                placement
                                                with PG entry?<strong class="text-danger">*</strong></label>
                                            <div class="form-check">
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="yesplcmnt"
                                                    name="pg_placment" value="Yes" required>
                                                <label class="form-check-label"
                                                    for="yesplcmnt">YES</label>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" checked class="form-check-input" id="noplcmnt"
                                                    name="pg_placment" value="No" required>
                                                <label class="form-check-label" for="noplcmnt">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- inter-->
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
                        </div>
                    </div>
                </div>
                <!-- Section 4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                            aria-controls="collapseFour">
                            Deadline:
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Pathway Applications
                                        Deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_pw"
                                        class="form-control " maxlength="254" id="dl_pw" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">UG Applications
                                        Deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_ug"
                                        class="form-control " maxlength="254" id="dl_ug" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">PG Applications
                                        Deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_pg"
                                        class="form-control " maxlength="254" id="dl_pg" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Defferal
                                        Deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_defrl"
                                        class="form-control " maxlength="254" id="dl_defrl" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Offer Acceptance
                                        Deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date"
                                        name="dl_offer_acc" class="form-control " maxlength="254" id="dl_offer_acc"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels"> Deadline to meet
                                        conditions<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_meetcon"
                                        class="form-control " maxlength="254" id="dl_meetcon" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Kira Interview<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_kira"
                                        class="form-control " maxlength="254" id="dl_kira" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Documents uploaded to the
                                        application/agent
                                        portal<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date"
                                        name="dl_agntportal" class="form-control " maxlength="254" id="dl_agntportal"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Compliance
                                        Interview<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date"
                                        name="dl_compliance" class="form-control " maxlength="254" id="dl_compliance"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee deposit
                                        deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_fee_dep"
                                        class="form-control " maxlength="254" id="dl_fee_dep" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Pre-CAS interview(PCI)
                                        and credibility interview deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date"
                                        name="dl_credible" class="form-control " maxlength="254" id="dl_credible"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS request
                                        deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_cas_req"
                                        class="form-control " maxlength="254" id="dl_cas_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Welcome Week<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_welcom"
                                        class="form-control " maxlength="254" id="dl_welcom" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS issuance
                                        deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date"
                                        name="dl_cas_issue" class="form-control " maxlength="254" id="dl_cas_issue"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS ready
                                        deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date"
                                        name="dl_cas_ready" class="form-control " maxlength="254" id="dl_cas_ready"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Enrollment
                                        deadline<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_enroll"
                                        class="form-control " maxlength="254" id="dl_enroll" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Orientation Week<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date" name="dl_orient"
                                        class="form-control " maxlength="254" id="dl_orient" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Start of Teaching<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date"
                                        name="dl_strt_teach" class="form-control " maxlength="254" id="dl_strt_teach"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Last Arrival<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="date"
                                        name="dl_lst_arivl" class="form-control " maxlength="254" id="dl_lst_arivl"
                                        required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFive">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                            aria-controls="collapseFive">
                            Application, processsing and Compliance:
                        </button>
                    </h2>
                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-cogs"></i><u>Application, processsing and
                                                Compliance:</u></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">What is your application
                                        method(email,applicant portal or agent portal)?<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="app_methd"
                                        class="form-control " maxlength="254" id="app_methd" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Can we make a direct UG
                                        application or only through UCAS?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="app_ug"
                                        class="form-control " maxlength="254" id="app_ug" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Application processing
                                        Time<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_pro_time" class="form-control " maxlength="254" id="app_pro_time"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">How does a student accept
                                        the offer?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_stu_ofr" class="form-control " maxlength="254" id="app_stu_ofr"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Confirmation
                                        Process<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_cnfrm_pro" class="form-control " maxlength="254" id="app_cnfrm_pro"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">At what stage do you take
                                        credibility or pre-CAS interview?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_crdblty" class="form-control " maxlength="254" id="app_crdblty"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Procedure of booking the
                                        interview<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_intrvw_pro" class="form-control " maxlength="254" id="app_intrvw_pro"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">How do yo conduct the
                                        interview?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_intrvw_cndct" class="form-control " maxlength="254"
                                        id="app_intrvw_cndct" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Number of credibility
                                        interview attempts<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_intrvw_attmpts" class="form-control " maxlength="254"
                                        id="app_intrvw_attmpts" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Interview outcomes
                                        time<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_intrvw_outcms" class="form-control " maxlength="254"
                                        id="app_intrvw_outcms" required>
                                </div>

                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Pre-CAS Procedure<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_cas_pro" class="form-control " maxlength="254" id="app_cas_pro"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS Amendment
                                        Procedure<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_amndmnt_pro" class="form-control " maxlength="254"
                                        id="app_amndmnt_pro" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do You require bank
                                        statement before the issuance of CAS?<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesbnkstmnt"
                                            name="app_bnk_stmnt" value="Yes" required>
                                        <label class="form-check-label" for="yesbnkstmnt">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nobnkstmnt"
                                            name="app_bnk_stmnt" value="No" required>
                                        <label class="form-check-label" for="nobnkstmnt">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">CAS Processing
                                        Time<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_cas_pro_time" class="form-control " maxlength="254"
                                        id="app_cas_pro_time" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Is Online enrollment
                                        possible if visa is still under process?<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesvisaundrpro"
                                            name="app_visa_undrpro" value="Yes" required>
                                        <label class="form-check-label"
                                            for="yesvisaundrpro">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="novisaundrpro"
                                            name="app_visa_undrpro" value="No" required>
                                        <label class="form-check-label" for="novisaundrpro">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Documents required for
                                        CAS issuance<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="app_doc_cas_issue" class="form-control " maxlength="254"
                                        id="app_doc_cas_issue" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Please provide your SOP
                                        guidlines<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="app_sop"
                                        class="form-control " maxlength="254" id="app_sop" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                            aria-controls="collapseSix">
                            Tagging and agent transfer guidlines:
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="phone">Do you accept tagging or agent transfer?&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yestagtrans" name="tag_trans"
                                            value="Yes" required>
                                        <label class="form-check-label" for="yestagtrans">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="notagtrans"
                                            name="tag_trans" value="No" required>
                                        <label class="form-check-label" for="notagtrans">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Till what stage we can tag applications or do an agent
                                        transfer?&nbsp;<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesagnttrans"
                                            name="tag_agnt_trans" value="Yes" required>
                                        <label class="form-check-label" for="yesagnttrans">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="noagnttrans"
                                            name="tag_agnt_trans" value="No" required>
                                        <label class="form-check-label" for="noagnttrans">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Do you have your own tagging or agent transfer form(if
                                        yes please
                                        attach)?&nbsp;<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesagntfrm"
                                            name="tag_trans_frm" value="Yes" required>
                                        <label class="form-check-label" for="yesagntfrm">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="noagntfrm"
                                            name="tag_trans_frm" value="No" required>
                                        <label class="form-check-label" for="noagntfrm">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Tagging and agent transfer guidlines&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yestransguide"
                                            name="tag_trans_gudlne" value="Yes" required>
                                        <label class="form-check-label"
                                            for="yestransguide">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="notransguide"
                                            name="tag_trans_gudlne" value="No" required>
                                        <label class="form-check-label" for="notransguide">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Tagging and agent transfer deadlines&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yestransdlne"
                                            name="tag_trans_dlne" value="Yes" required>
                                        <label class="form-check-label" for="yestransdlne">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="notransdlne"
                                            name="tag_trans_dlne" value="No" required>
                                        <label class="form-check-label" for="notransdlne">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Tagging and agent transfer processing time&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesprotime"
                                            name="tag_trans_time" value="Yes" required>
                                        <label class="form-check-label" for="yesprotime">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="noprotime"
                                            name="tag_trans_time" value="No" required>
                                        <label class="form-check-label" for="noprotime">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Do you require consent for student through his personal
                                        email
                                        address?&nbsp;<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesprsnlemail"
                                            name="tag_prsnl_email" value="Yes" required>
                                        <label class="form-check-label"
                                            for="yesprsnlemail">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="noprsnlemail"
                                            name="tag_prsnl_email" value="No" required>
                                        <label class="form-check-label" for="noprsnlemail">No</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Section 7 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSeven">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven"
                            aria-expanded="false" aria-controls="collapseSeven">
                            Fee and Scholarship:
                        </button>
                    </h2>
                    <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-money-bill-wave"></i><u>Fee and
                                                Scholarship:</u></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Initial Deposit<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_ini_depst" class="form-control " maxlength="254"
                                        id="feeschlr_ini_depst" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Payment Til CAS and or
                                        Enrollment<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_pymnt" class="form-control " maxlength="254" id="feeschlr_pymnt"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Foundation Courses
                                        Fee<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_crs" class="form-control " maxlength="254" id="feeschlr_crs"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Placement Fee<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_placment" class="form-control " maxlength="254"
                                        id="feeschlr_placment" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">AVG UG Courses
                                        Fee<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_ug_crs" class="form-control " maxlength="254"
                                        id="feeschlr_ug_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">AVG PG Courses
                                        Fee<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_pg_crs" class="form-control " maxlength="254"
                                        id="feeschlr_pg_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Scholarship For Pakistani
                                        students<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_pak_stu" class="form-control " maxlength="254"
                                        id="feeschlr_pak_stu" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee payment method from
                                        Pakistan<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_pak_mthd" class="form-control " maxlength="254"
                                        id="feeschlr_pak_mthd" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Installment Plan<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_intslmnt" class="form-control " maxlength="254"
                                        id="feeschlr_intslmnt" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Refund Policy on change
                                        of mind<strong class="text-danger">*</strong> </label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_refnd" class="form-control " maxlength="254" id="feeschlr_refnd"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee acknowledgement
                                        Time<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="feeschlr_ackndgmnt" class="form-control " maxlength="254"
                                        id="feeschlr_ackndgmnt" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 8 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingEight">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight"
                            aria-expanded="false" aria-controls="collapseEight">
                            English Language Tests Accepted other than SELT:
                        </button>
                    </h2>
                    <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">IELTS for UKVI
                                        Academic<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_ielts" class="form-control " maxlength="254" id="engtst_ielts"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">PTE Academic
                                        UKVI<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="engtst_pte"
                                        class="form-control " maxlength="254" id="engtst_pte" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Trinity College London
                                        ISE<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yestrntyclg"
                                            name="engtst_tri_clg" value="Yes" required>
                                        <label class="form-check-label" for="yestrntyclg">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="notrntyclg"
                                            name="engtst_tri_clg" value="No" required>
                                        <label class="form-check-label" for="notrntyclg">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">LanguageCert
                                        SELT<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_lngcrt" class="form-control " maxlength="254" id="engtst_lngcrt"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">English language
                                        level
                                        test<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yeslvltst" name="engtst_lvltst"
                                            value="Yes" required>
                                        <label class="form-check-label" for="yeslvltst">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nolvltst"
                                            name="engtst_lvltst" value="No" required>
                                        <label class="form-check-label" for="nolvltst">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">IELTS
                                        Academic/indicator<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_ieltsacdmc" class="form-control " maxlength="254"
                                        id="engtst_ieltsacdmc" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">PTE Academic (Online
                                        Version)<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_pteacdmc" class="form-control " maxlength="254"
                                        id="engtst_pteacdmc" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Oxford International
                                        (OIETC) ELLT<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesoxfrdellt"
                                            name="engtst_oxfrdellt" value="Yes" required>
                                        <label class="form-check-label" for="yesoxfrdellt">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nooxfrdellt"
                                            name="engtst_oxfrdellt" value="No" required>
                                        <label class="form-check-label" for="nooxfrdellt">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">OET<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="engtst_oet"
                                        class="form-control " maxlength="254" id="engtst_oet" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">TOEFL iBT (and TOEFL
                                        at
                                        home)<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_toefl" class="form-control " maxlength="254" id="engtst_toefl"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Doulingo<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_doulingo" class="form-control " maxlength="254"
                                        id="engtst_doulingo" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Password<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_pswrd" class="form-control " maxlength="254" id="engtst_pswrd"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Language Cert
                                        Internaltional ESOL Online<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_lngcert_esol" class="form-control " maxlength="254"
                                        id="engtst_lngcert_esol" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">MOI Acceptance and
                                        its
                                        conditions<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesmoiaccpt"
                                            name="engtst_moiaccpt" value="Yes" required>
                                        <label class="form-check-label" for="yesmoiaccpt">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nomoiaccpt"
                                            name="engtst_moiaccpt" value="No" required>
                                        <label class="form-check-label" for="nomoiaccpt">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you have your
                                        Institute own test?<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesunitst" name="engtst_unitst"
                                            value="Yes" required>
                                        <label class="form-check-label" for="yesunitst">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nounitst"
                                            name="engtst_unitst" value="No" required>
                                        <label class="form-check-label" for="nounitst">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Internal Test and
                                        method
                                        to book it<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_intrnltst" class="form-control " maxlength="254"
                                        id="engtst_intrnltst" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">International
                                        Baccalaureate(A or B Higher)<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_intrnlbch" class="form-control " maxlength="254"
                                        id="engtst_intrnlbch" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">International
                                        Baccalaureate(B Standard)<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_intrnlbch_b" class="form-control " maxlength="254"
                                        id="engtst_intrnlbch_b" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">GCSE/IGCSE English
                                        Language <strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_englng" class="form-control " maxlength="254" id="engtst_englng"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">OxfordAQA GCSE<strong
                                            class="text-danger">*</strong>
                                    </label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_oxfr_aqa" class="form-control " maxlength="254"
                                        id="engtst_oxfr_aqa" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Gatehouse
                                        International
                                        ESOL<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_gatehouse" class="form-control " maxlength="254"
                                        id="engtst_gatehouse" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer English
                                        Language exemption for students with more than 70% in their English
                                        Suject of HSSC?<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesenglng"
                                            name="engtst_englng_exmptn" value="Yes" required>
                                        <label class="form-check-label" for="yesenglng">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="noenglng"
                                            name="engtst_englng_exmptn" value="No" required>
                                        <label class="form-check-label" for="noenglng">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Any fee offers for
                                        the
                                        English test i.e some universities issue a free voucher for certain
                                        language tests?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_feeofr" class="form-control " maxlength="254" id="engtst_feeofr"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Any other English
                                        langauage test accepted?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_othrtst" class="form-control " maxlength="254" id="engtst_othrtst"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Student who is
                                        studying
                                        at a UK Institute qualifies for an IELTS exemption?<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_ieltsqlfy" class="form-control " maxlength="254"
                                        id="engtst_ieltsqlfy" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Minimum SELT score
                                        required for UG programmes<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_selt_ug" class="form-control " maxlength="254" id="engtst_selt_ug"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Minimum SELT score
                                        required for PG programmes<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="engtst_selt_pg" class="form-control " maxlength="254" id="engtst_selt_pg"
                                        required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 9-->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingnine">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapsenine" aria-expanded="false"
                            aria-controls="collapsenine">
                            Pre-Sessional:
                        </button>
                    </h2>
                    <div id="collapsenine" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">

                            <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-cogs"></i><u>Pre-Sessional:</u></span>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer
                                        pre-sessional for UG and PG entry<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yespresess"
                                            name="presess_ug_pg" value="Yes" required>
                                        <label class="form-check-label" for="yespresess">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nopresess"
                                            name="presess_ug_pg" value="No" required>
                                        <label class="form-check-label" for="nopresess">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Is pre-sessional
                                        offered
                                        for students who have takken non-SELT exams?<strong
                                            class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesnonselt"
                                            name="presess_non_selt" value="Yes" required>
                                        <label class="form-check-label" for="yesnonselt">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nononselt"
                                            name="presess_non_selt" value="No" required>
                                        <label class="form-check-label" for="nononselt">No</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-book"></i><u>Courses</u></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Hot Courses<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="crs_hot"
                                        class="form-control " maxlength="254" id="crs_hot" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Course List for
                                        Foundation and Pre-Masters<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="crs_pre_mstr" class="form-control " maxlength="254" id="crs_pre_mstr"
                                        required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 10 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingten">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseten" aria-expanded="false"
                            aria-controls="collapseten">
                            Key Support Contact details:
                        </button>
                    </h2>
                    <div id="collapseten" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Contact details of
                                        regional/country manager<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="cont_con_mngr" class="form-control " maxlength="254" id="cont_con_mngr"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">WhatsApp numbers of
                                        key
                                        Contacts<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="cont_whtsapp" class="form-control " maxlength="254" id="cont_whtsapp"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Admissions team
                                        Contact
                                        details<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="cont_admsn_team" class="form-control " maxlength="254"
                                        id="cont_admsn_team" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Finance department
                                        contact details<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="cont_fince_dprt" class="form-control " maxlength="254"
                                        id="cont_fince_dprt" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Compliance department
                                        contact details<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="cont_cmplnce_dprt" class="form-control " maxlength="254"
                                        id="cont_cmplnce_dprt" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Contact details for
                                        application tagging<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="cont_app_tag" class="form-control " maxlength="254" id="cont_app_tag"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Marketing team
                                        Contact
                                        details<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="cont_mrkt_team" class="form-control " maxlength="254" id="cont_mrkt_team"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Who to contact to be
                                        added on t the broadcasting list?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="cont_brdcst" class="form-control " maxlength="254" id="cont_brdcst"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-home"></i><u>Accommodation</u></span>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer
                                        your own student residence or through third party?<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="acmo_residnce" class="form-control " maxlength="254" id="acmo_residnce"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Contact detail of
                                        accommodation team<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="acmo_contact" class="form-control " maxlength="254" id="acmo_contact"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Accommodation cost
                                        range
                                        (per academic year)<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="acmo_cost_rng" class="form-control " maxlength="254" id="acmo_cost_rng"
                                        required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 11-->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading11">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false"
                            aria-controls="collapse11">
                            Additional Information:
                        </button>
                    </h2>
                    <div id="collapse11" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Other selling
                                        features
                                        such as free shuttle service airport meet and greet<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="addinfo_selng_feature" class="form-control " maxlength="254"
                                        id="addinfo_selng_feature" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">see some further
                                        information<strong class="text-danger">*</strong> </label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="addinfo_further_feature" class="form-control " maxlength="254"
                                        id="addinfo_further_feature" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Employee Rate<strong
                                            class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="addinfo_emp_rate" class="form-control " maxlength="254"
                                        id="addinfo_emp_rate" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="title fs-title"><span
                                            style="font-size:18px;text-transform:uppercase;"><i
                                                class="fas fa-map-signs"></i><u>Pathways related
                                                questions</u></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer single
                                        CAS
                                        or ICAS for IFY?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="pwqstn_ify"
                                        class="form-control " maxlength="254" id="pwqstn_ify" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirements
                                        of
                                        IFY on the basis of SSC<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pwqstn_acdmc_requirment" class="form-control " maxlength="254"
                                        id="pwqstn_acdmc_requirment" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Mimnimum Requirements
                                        of
                                        IELTS for SSC base<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pwqstn_min_req" class="form-control " maxlength="254" id="pwqstn_min_req"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirements
                                        of
                                        IFY on the basis of HSC<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pwqstn_acdmc_req_ify" class="form-control " maxlength="254"
                                        id="pwqstn_acdmc_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Minimum English
                                        requiremnts on HSC base<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pwqstn_acdmc_req" class="form-control " maxlength="254"
                                        id="pwqstn_acdmc_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Accepted gap for
                                        IFY<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pwqstn_gap_ify" class="form-control " maxlength="254" id="pwqstn_gap_ify"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Age limit for
                                        IFY<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pwqstn_age_ify" class="form-control " maxlength="254" id="pwqstn_age_ify"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Courses of
                                        IFY<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pwqstn_crs_ify" class="form-control " maxlength="254" id="pwqstn_crs_ify"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Progression for
                                        special
                                        courses<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pwqstn_pro_crs" class="form-control " maxlength="254" id="pwqstn_pro_crs"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee and scholarship
                                        of
                                        IFY<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pwqstn_fee_schlr_ify" class="form-control " maxlength="254"
                                        id="pwqstn_fee_schlr_ify" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept DAE
                                        diploma
                                        for IFY?<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesaccptdae"
                                            name="pwqstn_accpt_dae" value="Yes" required>
                                        <label class="form-check-label" for="yesaccptdae">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="noaccptdae"
                                            name="pwqstn_accpt_dae" value="No" required>
                                        <label class="form-check-label" for="noaccptdae">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you offer A-level
                                        or
                                        O-level entry for IFY?<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesentryify"
                                            name="pwqstn_entry_ify" value="Yes" required>
                                        <label class="form-check-label" for="yesentryify">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="noentryify"
                                            name="pwqstn_entry_ify" value="No" required>
                                        <label class="form-check-label" for="noentryify">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept
                                        distance
                                        learning?<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdislrng"
                                            name="pwqstn_distnce_learning" value="Yes" required>
                                        <label class="form-check-label" for="yesdislrng">YES</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nodislrng"
                                            name="pwqstn_distnce_learning" value="No" required>
                                        <label class="form-check-label" for="nodislrng">No</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 12-->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading12">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false"
                            aria-controls="collapse12">
                            IY1:
                        </button>
                    </h2>
                    <div id="collapse12" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirement
                                        of
                                        IY1<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="iy_acd_req"
                                        class="form-control " maxlength="254" id="iy_acd_req" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels"> Minimum English
                                        Requirements for IY1<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="iy_min_eng_req" class="form-control " maxlength="254" id="iy_min_eng_req"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirements
                                        for
                                        2 years Bachelor<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="iy_two_yrs_bach" class="form-control " maxlength="254"
                                        id="iy_two_yrs_bach" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept Two
                                        years
                                        Bachelor for IY1?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="iy_acc_two_yrs_bach" class="form-control " maxlength="254"
                                        id="iy_acc_two_yrs_bach" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Accepted gap for IFY
                                    </label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="iy_acc_gap"
                                        class="form-control " maxlength="254" id="iy_acc_gap" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Age limit for IFY<strong
                                            class="text-danger">*</strong>
                                    </label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="iy_age_lim"
                                        class="form-control " maxlength="254" id="iy_age_lim" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Courses of
                                        IFY<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="iy_crs"
                                        class="form-control " maxlength="254" id="iy_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Progression for
                                        special
                                        courses<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="iy_pro_crs"
                                        class="form-control " maxlength="254" id="iy_pro_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee and scholarship
                                        of
                                        IY1<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="iy_fee_schlr" class="form-control " maxlength="254" id="iy_fee_schlr"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you Offer A-level
                                        Entry<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesalvlentry"
                                            name="iy_a_lvl_entry" value="Yes" required>
                                        <label class="form-check-label" for="yesalvlentry">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="noalvlentry"
                                            name="iy_a_lvl_entry" value="No" required>
                                        <label class="form-check-label" for="noalvlentry">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept
                                        distance
                                        learning<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdis_learning"
                                            name="iy_dis_lrng" value="Yes" required>
                                        <label class="form-check-label"
                                            for="yesdis_learning">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nodis_learning"
                                            name="iy_dis_lrng" value="No" required>
                                        <label class="form-check-label" for="nodis_learning">No</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept DAE
                                        Diploma<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdae_diploma"
                                            name="iy_acc_dae" value="Yes" required>
                                        <label class="form-check-label"
                                            for="yesdae_diploma">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nodae_diploma"
                                            name="iy_acc_dae" value="No" required>
                                        <label class="form-check-label" for="nodae_diploma">No</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 13-->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading13">
                        <button class="accordion-button collapsed  text-white" style="background-color: #6E11B0;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse13" aria-expanded="false"
                            aria-controls="collapse13">
                            PMP:
                        </button>
                    </h2>
                    <div id="collapse13" class="accordion-collapse collapse" data-bs-parent="#formSections">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do You Offer single
                                        CAS
                                        or ICAS?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pmp_ofr_sngl" class="form-control " maxlength="254" id="pmp_ofr_sngl"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Academic requirements
                                        of
                                        PMP<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pmp_acdm_req" class="form-control " maxlength="254" id="pmp_acdm_req"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept 2 years
                                        bachelor and 2 year Master?<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pmp_two_yrs_bach_mstr" class="form-control " maxlength="254"
                                        id="pmp_two_yrs_bach_mstr" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Minimum English
                                        requirments for PMP<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pmp_min_req" class="form-control " maxlength="254" id="pmp_min_req"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Age limit of PMP
                                        students</label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pmp_age_lim" class="form-control " maxlength="254" id="pmp_age_lim"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Gap limit for
                                        PMP<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pmp_gap_lim" class="form-control " maxlength="254" id="pmp_gap_lim"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">English Accepted
                                        Tests<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pmp_eng_tst" class="form-control " maxlength="254" id="pmp_eng_tst"
                                        required>
                                </div>
                                <div class="col-md-3">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept level 7
                                        diplomas<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yessvnlvldiploma"
                                            name="pmp_svn_lvl_diploma" value="Yes">
                                        <label class="form-check-label"
                                            for="yessvnlvldiploma">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nosvnlvldiploma"
                                            name="pmp_svn_lvl_diploma" value="No">
                                        <label class="form-check-label"
                                            for="nosvnlvldiploma">No</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="casesvnlvldiploma"
                                            name="pmp_svn_lvl_diploma" value="Case By Case">
                                        <label class="form-check-label" for="casesvnlvldiploma">Case By
                                            Case</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label style="font-size:14px;" class="fieldlabels">Do you accept level 5
                                        or
                                        6 diplomas<strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesfivelvldiploma"
                                            name="pmp_five_lvl_diploma" value="Yes">
                                        <label class="form-check-label"
                                            for="yesfivelvldiploma">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nofivelvldiploma"
                                            name="pmp_five_lvl_diploma" value="No">
                                        <label class="form-check-label"
                                            for="nofivelvldiploma">No</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="casefivelvldiploma"
                                            name="pmp_five_lvl_diploma" value="Case By Case">
                                        <label class="form-check-label" for="casefivelvldiploma">Case By
                                            Case</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Distance learning is
                                        accepted for PMP <strong class="text-danger">*</strong></label>
                                    <div class="form-check">
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="yesdis_lrng"
                                            name="pmp_dis_lrng" value="Yes">
                                        <label class="form-check-label" for="yesdis_lrng">Yes</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="nodis_lrng"
                                            name="pmp_dis_lrng" value="No">
                                        <label class="form-check-label" for="nodis_lrng">No</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" checked class="form-check-input" id="casedis_lrng"
                                            name="pmp_dis_lrng" value="Case By Case">
                                        <label class="form-check-label" for="casedis_lrng">Case By
                                            Case</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Fee and scholarship
                                        of
                                        PMP<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pmp_fee_schlr" class="form-control " maxlength="254" id="pmp_fee_schlr"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Courses For
                                        PMP<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text" name="pmp_crs"
                                        class="form-control " maxlength="254" id="pmp_crs" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:14px;" class="fieldlabels">Progression for
                                        special
                                        Courses<strong class="text-danger">*</strong></label>
                                    <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                        name="pmp_pro_crs" class="form-control " maxlength="254" id="pmp_pro_crs"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4"></div>
                                <div class="col-md-3">
                                    <center>
                                        <input type="submit" id="btn_save" value="Submit Application"
                                            class="action-button btn btn-success btn-sm"
                                            style="width:120px;height:30px;font-size:12px;margin-top:10%;display:none;">
                                    </center>
                                </div>
                            </div>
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
<!-- Script for ajax -->
@endsection
@section('Scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
    $('#uni_main_camp').on('change', function () {
        var instituteId = $(this).val();
        if (instituteId !== '') {
            $.ajax({
                url: '/get-campuses/' + instituteId,
                type: 'GET',
                success: function (campuses) {
                    $('#uni_branch_camp').empty().append('<option value="">Please Select Campus</option>');
                    $.each(campuses, function (index, campus) {
                        $('#uni_branch_camp').append('<option value="' + campus + '">' + campus + '</option>');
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
});


// dynamic dropdown
$(document).ready(function() {

    // When university OR degree changes, trigger course load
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


// step form hide n show
$(document).ready(function() {
    $('#degree').on('change', function() {
        var selectedDegree = $(this).val();

        if (selectedDegree === 'UG') {
            $('#sectionstep4').hide(); // Hide Step 3
            $('#sectionstep5').hide(); // Hide Step 3
            $('#sectionstep3').show();
        } else if (selectedDegree === 'PG') {
            $('#sectionstep3').hide();
            $('#sectionstep4').show();
            $('#sectionstep5').hide(); // 
        } else if (selectedDegree === 'Intermediate') {
            $('#sectionstep3').hide();
            $('#sectionstep4').hide(); // Show Step 3
            $('#sectionstep5').show(); // Show Step 3
        }
    });

    // Trigger once on page load (for edit pages)
    $('#degree').trigger('change');
});
$(document).ready(function() {
    $('input[name="path_type"]').on('change', function() {
        var selectedValue = $(this).val();

        // Hide all sections first
        $('#sectionstep0, #sectionstep1, #sectionstep2').hide();

        // Show the selected one
        if (selectedValue === 'pathways') {
            $('#sectionstep0').show();
        } else if (selectedValue === 'foundation') {
            $('#sectionstep1').show();
        } else if (selectedValue === 'topup') {
            $('#sectionstep2').show();
        }
    });

    // Optional: trigger once if pre-filled (for edit pages)
    $('input[name="path_type"]:checked').trigger('change');
});
$(document).ready(function() {
    $('#btn_save').click(function(e) {
        e.preventDefault(); // Prevent the form from submitting immediately

        let hasError = false;
        let $accordionSection = $('#collapse15'); // Adjust this if you have multiple sections
        let $requiredFields = $accordionSection.find('[required]');

        $requiredFields.each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid'); // Bootstrap class to highlight invalid
                hasError = true;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (hasError) {
            // Collapse the section
            $accordionSection.collapse('hide');
            // Scroll to the accordion header
            $('html, body').animate({
                scrollTop: $('#heading15').offset().top - 100
            }, 500);
        } else {
            // If no error, you can submit the form (adjust this as needed)
            // e.g., $('form').submit();
            alert('Form is valid! Submitting...');
        }
    });
});
$(document).ready(function() {
    $('#btn_save').click(function(e) {
        e.preventDefault(); // Prevent the form from submitting immediately

        let hasError = false;
        let $accordionSection = $('#collapse14'); // Adjust this if you have multiple sections
        let $requiredFields = $accordionSection.find('[required]');

        $requiredFields.each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid'); // Bootstrap class to highlight invalid
                hasError = true;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (hasError) {
            // Collapse the section
            $accordionSection.collapse('hide');
            // Scroll to the accordion header
            $('html, body').animate({
                scrollTop: $('#heading14').offset().top - 100
            }, 500);
        } else {
            // If no error, you can submit the form (adjust this as needed)
            // e.g., $('form').submit();
            alert('Form is valid! Submitting...');
        }
    });
});
$(document).ready(function() {
    $('#btn_save').click(function(e) {
        e.preventDefault(); // Prevent the form from submitting immediately

        let hasError = false;
        let $accordionSection = $('#collapse15'); // Adjust this if you have multiple sections
        let $requiredFields = $accordionSection.find('[required]');

        $requiredFields.each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid'); // Bootstrap class to highlight invalid
                hasError = true;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (hasError) {
            // Collapse the section
            $accordionSection.collapse('hide');
            // Scroll to the accordion header
            $('html, body').animate({
                scrollTop: $('#heading15').offset().top - 100
            }, 500);
        } else {
            // If no error, you can submit the form (adjust this as needed)
            // e.g., $('form').submit();
            alert('Form is valid! Submitting...');
        }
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

    percentInput.addEventListener('input', function() {
        // Remove non-digit characters and % symbol
        let value = this.value.replace(/\D/g, '');

        // Limit value between 0–100
        let num = parseInt(value, 10);
        if (isNaN(num)) {
            this.value = '';
            return;
        }

        if (num > 100) num = 100;

        this.value = num + '%';
    });

    // Prevent typing % manually
    percentInput.addEventListener('keydown', function(e) {
        if (e.key === '%' || e.key === 'Shift') {
            e.preventDefault();
        }
    });

    // Prevent cursor from being set inside the % sign
    percentInput.addEventListener('click', function() {
        let val = this.value;
        if (val.endsWith('%')) {
            this.setSelectionRange(0, val.length - 1);
        }
    });
});
</script>

</script>
@endsection