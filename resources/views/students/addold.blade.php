@extends('layouts.master')
@section('content')

<style>
.hidden {
    display: none;
}

* {
    margin: 0;
    padding: 0
}

html {
    height: 100%
}

p {
    color: grey
}

#heading {
    text-transform: uppercase;
    color: #28a745;
    font-weight: normal
}

.form-card {
    text-align: left
}

.fs-title {
    font-size: 18px;
    color: #000;
    margin-bottom: 4px;
    font-weight: normal;
    text-align: left
}

.purple-text {
    color: #28a745;
    font-weight: normal
}

.steps {
    font-size: 15px;
    color: gray;
    margin-bottom: 10px;
    font-weight: normal;
    text-align: right
}

.footer {
    position: fixed;
    bottom: 0;
    width: 84%;
    background-color: #ffffff;
    padding: 10px;
}

.fieldlabels {
    color: black;
    text-align: left
}

#progressbar {
    margin-bottom: 30px;
    overflow: hidden;
    color: lightgrey
}

#progressbar .active {
    color: #28a745
}

#progressbar li {
    list-style-type: none;
    font-size: 15px;
    width: 25%;
    float: left;
    position: relative;
    font-weight: 400
}

#progressbar #account:before {
    font-family: FontAwesome;
    content: "\f02d"
}

#progressbar #personal:before {
    font-family: FontAwesome;
    content: "\f007"
}

#progressbar #payment:before {
    font-family: FontAwesome;
    content: "\f19d"
}

#progressbar #key:before {
    font-family: FontAwesome;
    content: "\f084"
}

#progressbar #dec:before {
    font-family: FontAwesome;
    content: "\f028"
}

#progressbar #ref:before {
    font-family: FontAwesome;
    content: "\f2bb"
}

#progressbar #hel:before {
    font-family: FontAwesome;
    content: "\f0f8"
}

#progressbar #his:before {
    font-family: FontAwesome;
    content: "\f1da"
}

#progressbar #statement:before {
    font-family: FontAwesome;
    content: "\f15b"
}

#progressbar #dev:before {
    font-family: FontAwesome;
    font-size: fa-sm;
    content: "\f20e"
}

#progressbar #exp:before {
    font-family: FontAwesome;
    content: "\f0b1"
}

#progressbar #confirm:before {
    font-family: FontAwesome;
    content: "\f00c"
}

#progressbar li:before {
    width: 50px;
    height: 50px;
    line-height: 45px;
    display: block;
    font-size: 20px;
    color: #ffffff;
    background: lightgray;
    border-radius: 50%;
    margin: 0 auto 10px auto;
    padding: 2px
}

#progressbar li:after {
    content: '';
    width: 97%;
    height: 2px;
    background: lightgray;
    position: absolute;
    left: 0;
    top: 25px;
    z-index: -1
}

#progressbar li.active:before,
#progressbar li.active:after {
    background: #28a745
}

.progress {
    height: 30px
}

.progress-bar {
    background-color: #28a745
}

.fit-image {
    width: 97%;
    object-fit: cover
}

/* body {
    margin-top: 20px;
} */
body {
    overflow-y: scroll; /* Add a vertical scrollbar */
    overflow-x: hidden; /* Hide the horizontal scrollbar */
}

.page {
    height: 100vh;
    overflow-y: scroll;
    scrollbar-width: thin;
    /* Firefox */
    scrollbar-color: transparent transparent;
    /* Firefox */
}

.page::-webkit-scrollbar {
    width: 12px;
    /* Width of the scrollbar */
}

.page::-webkit-scrollbar-thumb {
    background-color: transparent;
    /* Color of the thumb */
}

.ribbon-inner {
    text-align: center;
    -webkit-transform: rotate(45deg);
    -moz-transform: rotate(45deg);
    -ms-transform: rotate(45deg);
    -o-transform: rotate(45deg);
    position: relative;
    padding: 7px 0;
    left: -5px;
    top: 11px;
    width: 120px;
    background-color: #66c591;
    font-size: 15px;
    color: #fff;
}

.ribbon-inner:before,
.ribbon-inner:after {
    content: "";
    position: absolute;
}

.ribbon-inner:before {
    left: 0;
}

.ribbon-inner:after {
    right: 0;
}

@media(max-width:575px) {

    .invoice .top-left,
    .invoice .top-right,
    .invoice .payment-details {
        text-align: center;
    }

    .invoice .from,
    .invoice .to,
    .invoice .payment-details {
        float: none;
        width: 97%;
        text-align: center;
        margin-bottom: 25px;
    }

    .invoice p.lead,
    .invoice .from p.lead,
    .invoice .to p.lead,
    .invoice .payment-details p.lead {
        font-size: 22px;
    }

    .invoice .btn {
        margin-top: 10px;
    }
}

@media print {
    .invoice {
        width: 900px;
        height: 800px;
    }
}

@media screen {
    #printSection {
        display: none;
    }
}

@media print {
    body * {
        visibility: hidden;
    }

    #printSection,
    #printSection * {
        visibility: visible;
    }

    #printSection {
        position: absolute;
        left: 0;
        top: 0;
    }
}

* {
    margin: 0;
    padding: 0;
    outline: none;
    font-family: "Poppins", sans-serif;
}

:root {
    --primary: #333;
    --secondary: #333;
    --errorColor: red;
    --stepNumber: 6;
    --containerwidth: 97%;
    --bgColor: #333;
    --inputBorderColor: lightgray;
}


::selection {
    color: #fff;
    background: var(--primary);
}

.container {
    width: var(--containerWidth);
    background: #fff;
    text-align: center;
    border-radius: 5px;
    padding: 50px 35px 10px 35px;
}

.container header {
    font-size: 35px;
    font-weight: 600;
    margin: 0 0 30px 0;
}

.container .form-outer {
    width: 97%;
    overflow: hidden;
}

.container .form-outer form {
    display: flex;
    width: calc(100% * var(--stepNumber));
}

.form-outer form .page {
    width: calc(100% / var(--stepNumber));
    transition: margin-left 0.3s ease-in-out;
}

.form-outer form .page .title {
    text-align: left;
    font-size: 25px;
    font-weight: 500;
}

.form-outer form .page .field {
    width: var(--containerWidth);
    /* height: 45px; */
    /* margin: 45px 0; */
    /* display: flex; */
    position: relative;
}

form .page .field .label {
    position: absolute;
    top: -30px;
    font-weight: 500;
}

form .page .field input {
    box-sizing: border-box;

    width: 97%;
    border: 1px solid var(--inputBorderColor);
    border-radius: 5px;
    padding-left: 15px;
    margin: 0 1px;
    font-size: 18px;
    transition: border-color 150ms ease;
}

form .page .field input.invalid-input {
    border-color: var(--errorColor);
}

form .page .field select {
    width: 97%;
    padding-left: 10px;
    font-size: 17px;
    font-weight: 500;
}

form .page .field button {
    width: 97%;
    height: calc(100% + 5px);
    border: none;
    background: var(--secondary);
    margin-top: -20px;
    border-radius: 5px;
    color: #fff;
    cursor: pointer;
    font-size: 18px;
    font-weight: 500;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: 0.5s ease;
}

form .page .field button:hover {
    background: #000;
}

form .page .btns button {
    margin-top: -20px !important;
}

form .page .btns button.prev {
    margin-right: 3px;
    font-size: 17px;
}

form .page .btns button.next {
    margin-left: 3px;
}

.container .progress-bar {
    display: flex;
    margin: 40px 0;
    user-select: none;
}

.container .progress-bar .step {
    text-align: center;
    width: 97%;
    position: relative;
}

.container .progress-bar .step p {
    font-weight: 500;
    font-size: 18px;
    color: #000;
    margin-bottom: 8px;
}

.progress-bar .step .bullet {
    height: 30px;
    width: 25px;
    border: 2px solid #000;
    display: inline-block;
    border-radius: 50%;
    position: relative;
    transition: 0.2s;
    font-weight: 500;
    font-size: 17px;
    line-height: 30px;
}

.progress-bar .step .bullet.active {
    border-color: var(--primary);
    background: var(--primary);
}

.progress-bar .step .bullet span {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
}

.progress-bar .step .bullet.active span {
    display: none;
}

.progress-bar .step .bullet:before,
.progress-bar .step .bullet:after {
    position: absolute;
    content: "";
    bottom: 11px;
    right: -51px;
    height: 3px;
    width: 44px;
    background: #262626;
}

.progress-bar .step .bullet.active:after {
    background: var(--primary);
    transform: scaleX(0);
    transform-origin: left;
    animation: animate 0.3s linear forwards;
}

@keyframes animate {
    100% {
        transform: scaleX(1);
    }
}

.progress-bar .step:last-child .bullet:before,
.progress-bar .step:last-child .bullet:after {
    display: none;
}

.progress-bar .step p.active {
    color: var(--primary);
    transition: 0.2s linear;
}

.progress-bar .step .check {
    position: absolute;
    left: 50%;
    top: 70%;
    font-size: 15px;
    transform: translate(-50%, -50%);
    display: none;
}

.progress-bar .step .check.active {
    display: block;
    color: #fff;
}

@media screen and (max-width: 660px) {
    :root {
        --containerWidth: 400px;
    }

    .progress-bar .step p {
        display: none;
    }

    .progress-bar .step .bullet::after,
    .progress-bar .step .bullet::before {
        display: none;
    }

    .progress-bar .step .bullet {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .progress-bar .step .check {
        position: absolute;
        left: 50%;
        top: 50%;
        font-size: 15px;
        transform: translate(-50%, -50%);
        display: none;
    }

    .step {
        display: flex;
        align-items: center;
        justify-content: center;
    }
}

@media screen and (max-width: 490px) {
    :root {
        --containerwidth: 97%;
    }

    .container {
        box-sizing: border-box;
        border-radius: 0;
    }
}
</style>
<div class="row" style="margin-top:-2%;margin-left:-2%">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <b>
                    <h5 id="" style="margin-top:7%;font-size:20px;"></h5>
                </b>
                <div class="container m-0 p-0 col">

                    <div class="form-outer">
                        <form id="candform">
                            @csrf
                            <input type="hidden" id="form_id" name="form_id">
                            <div class="step page slide-page" id="step1">
                                <div class="form-card" style="">
                                    <div class="row">
                                        <div class="col-md-7 col-sm-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-user"></i><u> Candidate Information:</u></span>
                                            </div>
                                        </div>
                                        <div class="col-md-5 col-sm-5">
                                            <h2 class="steps">Step 1 - 7</h2>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-10"></div>

                                        <div class="col-md-1">
                                            <label class="form-check-label" style="display: inline-block;">
                                                <input class="form-check-input" checked type="radio" name="cand_op"
                                                    value="B2B" onchange="toggleFields(this)"> B2B
                                            </label>
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-check-label" style="display: inline-block;">
                                                <input class="form-check-input" type="radio" name="cand_op" value="B2C"
                                                    onchange="toggleFields(this)"> B2C
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Full Name<span
                                                    style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                class="form-control txtOnly" maxlength="254"
                                                 name="cand_name" required>
                                            <!-- <p id="errorMessage" style="color: red; font-size: 12px; display: none;">
                                                Please fill this field</p> -->
                                        </div>

                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">First Name<span
                                                    style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                class="form-control txtOnly" 
                                                maxlength="254" name="cand_f_name" required>
                                            <p id="errorMessage3" style="color: red; font-size: 12px; display: none;">
                                                Please fill this field</p>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Last Name<span
                                                    style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                class="form-control txtOnly" maxlength="254" name="cand_l_name"
                                                required>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Gender <span
                                                    style="color:red">*</span></label>
                                            <select class="form-control" style="height: 30px;font-size:12px;width: 97%;"
                                                name="cand_gender" id="ddgender" required>
                                                <option value="">Select Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Transgender">Transgender</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Partner</label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                class="form-control txtOnly" maxlength="254" name="cand_partner">
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Counsellor/ PO</label>
                                            <select class="form-control" style="height: 30px;font-size:12px;width: 97%;"
                                                name="counsellor_id" id="counsellor_id" readonly>
                                                <option value="">Select Counsellor</option>
                                                @foreach($users as $list)
                                                <option value="{{$list->id}}">{{$list->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2 field">
                                            <label style="font-size:14px;" class="fieldlabels">Student Picture</label>
                                            <input style="height: 30px;font-size:12px;width: 97%;padding:2px"
                                                type="file" class="form-control" name="cand_pic" id="picture20">
                                        </div>
                                        <div class="col-md-2 field">
                                            <div id="preview_student_picture">
                                                <img src="{{asset('default_pic.png')}}" style="width:70px;height:60px"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Date of
                                                Birth <span style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="date" required
                                                class="form-control datepicker" onchange="calculateAge(this);"
                                                 name="cand_dob">
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Age</label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="number" min="1"
                                                id="age" class="form-control" name="cand_age" value="0" readonly>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Marital Status<span
                                                    style="color:red">*</span></label>
                                            <select class="form-control" style="height: 30px;font-size:12px;width: 97%;"
                                                name="cand_marital" required>
                                                <option value="">Select Marital Status</option>
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-check-label" for="dependentCheckbox">
                                                <input class="form-check-input" type="checkbox" id="dependentCheckbox"
                                                    style="margin-left:7px;" name="dependentsCheckbox">
                                                (To Take Dependents Along)
                                                <span class="text-danger">(If marital status M)</span>
                                            </label>
                                            <input style="height: 30px; font-size: 12px; width: 97%;" type="text" id=""
                                                class="form-control" name="cand_take_dep">
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">B-Form
                                                Number <span style="color:red">*</span></label>
                                            <input required style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                class="form-control" data-inputmask="'mask': '99999-9999999-9'" max="13"
                                                type="tel" pattern="^\d{5}-\d{7}-\d{1}$" name="cand_bform">
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Supervising Officer <span
                                                    style="color:red">*</span> </label>
                                            <select class="form-control" style="height: 30px;font-size:12px;width: 97%;"
                                                name="so_id" id="so_id" required>
                                                <<option value="">Select Supervising Officer</option>
                                                    @foreach($so as $list)
                                                    <option value="{{$list->id}}">{{$list->sup_name}}</option>
                                                    @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Branch </label>
                                            <select class="form-control" style="height: 30px;font-size:12px;width: 97%;"
                                                name="branch_id" id="branch_id" readonly>
                                                <option value="">Select Branch</option>
                                                @foreach($branch as $list)
                                                <option value="{{$list->id}}">{{$list->branch_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Home
                                                Address</label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="cand_address" class="form-control" maxlength="254">
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Mobile<span
                                                    style="color:red">*</span>
                                            </label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                data-inputmask="'mask': '9999-9999999'" name="cand_mobile" max="11"
                                                type="tel" pattern="^\d{4}-\d{7}$" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels"> Email<span
                                                    style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="email"
                                                name="cand_email" id="txt__email" class="form-control" required>
                                            <span id="error_email" style="display:none;color:red;">Enter a valid
                                                email</span>
                                            <span id="error_email_" style="display:none;color:red;">Email is </span>
                                        </div>
                                        <div class="col-md-4 field d-flex align-items-center">
                                            <label style="font-size: 14px; margin-top:20px;" class="fieldlabels">Visa
                                                Refusal<span style="color: red">*</span></label>

                                            <div class="col-md-2 d-flex">
                                                <input class="form-check-input"
                                                    style="font-size: 14px; margin-top: 22px;" type="radio"
                                                    name="cand_visarefusal" id="visaRefusalYes" value="Yes" required>
                                                <label class="form-check-label" style="margin-top: 22px;"
                                                    for="visaRefusalYes">Yes</label>
                                            </div>

                                            <div class="col-md-2 d-flex">
                                                <input class="form-check-input"
                                                    style="font-size: 14px; margin-top: 22px;" type="radio"
                                                    name="cand_visarefusal" id="visaRefusalNo" value="No" checked required>
                                                <label class="form-check-label"  style="margin-top: 22px;"
                                                    for="visaRefusalNo">No</label>
                                            </div>

                                            <div class="col-md-2 d-flex" style="margin-top:20px; font-size: 14px;">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="dependentCheckbox" name="cand_dep">
                                                <label class="form-check-label text-danger"
                                                    for="dependentCheckbox">UK</label>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="field mt-2 mr-2">
                                    <button class="firstNext next tab" type="button"
                                        style="background-color: #28a745;width:120px;height:30px;float: right;font-size:12px;margin-top:5px;"
                                        id="btnCheck" onclick="validateStep(1)">Next</button>
                                </div>
                            </div>
                            <div class="step page hidden" id="step2">
                                <div class="form-card" style="">
                                    <div class="row">
                                        <div class="col-md-7"></div>
                                        <div class="col-5">
                                            <h2 class="steps">Step 2 - 7</h2>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Degree Level<span
                                                    style="color:red">*</span> </label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="deg_lvl" class="form-control txtOnly" maxlength="254" id="degree"
                                                required>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Subjects<span
                                                    style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="deg_subj" class="form-control txtOnly" maxlength="254"
                                                id="subjects" required>
                                            <p id="mothernameerror" style="color: red; font-size: 12px; display: none;">
                                                Please fill this field</p>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Institute<span
                                                    style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="deg_institute" class="form-control txtOnly" maxlength="254"
                                                id="institute" required>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Completion Year<span
                                                    style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="deg_comp_year" class="form-control txtOnly" maxlength="254"
                                                id="comp_year" required>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Percentage/ CGPA<span
                                                    style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="deg_percentage" class="form-control txtOnly" maxlength="254"
                                                id="percentage" required>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Intake Applying<span
                                                    style="color:red">*</span></label>
                                            <select name="deg_intake" class="form-control"
                                                style="height: 30px;font-size:12px;width: 97%;" id="intake">
                                                <option value="">Please Select</option>
                                                <option value="January">January</option>
                                                <option value="Fabruary">Fabruary</option>
                                                <option value="March">March</option>
                                                <option value="April">April</option>
                                                <option value="May">May</option>
                                                <option value="june">june</option>
                                                <option value="July">July</option>
                                                <option value="August">August</option>
                                                <option value="September">September</option>
                                                <option value="October">October</option>
                                                <option value="November">November</option>
                                                <option value="December">December</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-check-label" for="recom_by">
                                                <input class="form-check-input" type="checkbox" value="1" id="recom_by"
                                                    style="margin-left:7px;" name="deg_recom">
                                                &nbsp;&nbsp;Recommended By
                                            </label>
                                            <input style="height: 30px; font-size: 12px; width: 97%;" type="text"
                                                id="recom" class="form-control" name="deg_recom_by" readonly>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Gap Year<span
                                                    style="color:red">*</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="deg_gap_year" class="form-control txtOnly" maxlength="254"
                                                id="deg_gap_year" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-7 col-sm-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-people-arrows"></i><u> Previous Degree:</u></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Degree Level<span
                                                    style="color:red">*</span> </label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="deg_previous" class="form-control txtOnly" maxlength="254"
                                                id="degree" required>
                                        </div>
                                        <div class="col-md-4 field">
                                            <label style="font-size:14px;" class="fieldlabels">Percentage/ CGPA<span
                                                    style="color:red">*(According to Program selected)</span></label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="deg_pre_percentage" class="form-control txtOnly" maxlength="254"
                                                id="percentage" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-check-label" for="recom_by">
                                                <input class="form-check-input" type="checkbox" value="1" id=""
                                                    style="margin-left:7px;" name="deg_chkbox"
                                                    onchange="toggleAdditionalRadios(this)">
                                                &nbsp;&nbsp;Program Apply As previous degree
                                            </label>
                                            <input style="height: 30px; font-size: 12px; width: 97%;" type="text"
                                                id="pro_apply" class="form-control" name="deg_pro_apply">
                                        </div>

                                        <!-- Additional Radios (initially hidden) -->
                                        <div class="col-md-4" id="additionalRadios"
                                            style="display: none; margin-top: 10px;margin-left: 20px;">
                                            <!-- Additional radios will be displayed here -->
                                        </div>
                                        <div class="col-md-4" id="nextadditionalRadios"
                                            style="display: none; margin-top: 10px;">
                                            <!-- Additional radios will be displayed here -->
                                        </div>
                                        <div class="col-md-4 field" id="universityField"
                                            style="display: none; margin-top:20px;">
                                            <label style="font-size:14px;" class="fieldlabels">University<span
                                                    style="color:red">*</span> </label>
                                            <select class="form-control"
                                                style="height: 30px; font-size:12px; width: 97%;" name="university_id"
                                                id="university_id">
                                                <<option value="">Select University</option>
                                                    @foreach($uni as $list)
                                                    <option value="{{$list->id}}">{{$list->uni_name}}</option>
                                                    @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <br><br><br><br>
                                </div>
                                <div class="field btns" style="margin-top: 45px">
                                    <button class="next-1 next tab" type="button"
                                        style="background-color: #28a745;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                        onclick="validateStep(2)">Next</button>
                                    <button class="prev-1 prev tab" type="button"
                                        style="background-color: #272e35;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                        onclick="goToPreviousStep(2)">Previous</button>
                                </div><!-- onclick="validateParentbox();" -->
                            </div>
                            <div class="step page hidden" id="step3">
                                <div class="form-card" style="">
                                    <div class="row">
                                        <div class="col-md-7 col-sm-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-users"></i><u> GAP:</u></span></div>
                                        </div>
                                        <div class="col-md-5 col-sm-5">
                                            <h2 class="steps">Step 3 - 7</h2>
                                        </div>
                                    </div>
                                    <div class="row" style="font-size:18px;margin-left: 60px;">
                                        <label style="margin-left: 60px;">
                                            <input type="radio" name="gap_lvl" value="UG"
                                                onchange="handleDegreeSelection(this)"><b> UNDERGRADUATE</b>
                                        </label>
                                        <label style="margin-left: 60px;">
                                            <input type="radio" name="gap_lvl" value="IPP"
                                                onchange="handleDegreeSelection(this)"><b> INTERNATIONAL PATHWAY
                                                PROGRAM</b>
                                        </label>
                                        <label style="margin-left: 60px;">
                                            <input type="radio" name="gap_lvl" checked value="PG"
                                                onchange="handleDegreeSelection(this)"><b> POST GRADUATE</b>
                                        </label>
                                    </div>

                                    <div id="ugOptions" style="font-size:16px; display: none; margin-left: 60px;">
                                        <ul
                                            style="list-style-type: none; padding: 0; margin: 0;  margin-left: 60px;  margin-top: 20px;">
                                            <li style="margin-top:10px;">
                                                <label>
                                                    <input type="radio" name="subgap_lvl" value="direct"><b> Direct</b>
                                                </label>
                                            </li>
                                            <li style="margin-top:10px;">
                                                <label>
                                                    <input type="radio" name="subgap_lvl" value="topup"><b> Top-Up </b>
                                                </label>
                                            </li>
                                            <li style="margin-top:10px;">
                                                <label>
                                                    <input type="radio" name="subgap_lvl" value="Accelerated"><b>
                                                        Accelerated</b>
                                                </label>
                                            </li>
                                        </ul>
                                    </div>

                                    <div id="ippOptions" style="display: none; margin-left: 60px;">
                                        <ul
                                            style="list-style-type: none; padding: 0; margin: 0; margin-left: 270px; margin-top: 20px;">
                                            <li style="margin-top:10px;">
                                                <label>
                                                    <input type="radio" name="subgap_lvl" value="IFY"
                                                        onchange="handleIPPSelection(this)"><b> IFY</b>
                                                </label>
                                            </li>
                                            <li style="margin-top:10px;">
                                                <label>
                                                    <input type="radio" name="subgap_lvl" value="1Y1"
                                                        onchange="handleIPPSelection(this)"> <b>1Y1</b>
                                                </label>
                                            </li>
                                            <li style="margin-top:10px;">
                                                <label>
                                                    <input type="radio" name="subgap_lvl" value="1PM"
                                                        onchange="handleIPPSelection(this)"> <b>1PM</b>
                                                </label>
                                            </li>
                                            <div id="ifyOptions" style="display: none; padding-left: 60px;">
                                                <ul style="list-style-type: none; padding: 0; margin: 0;">
                                                    <li style="margin-top:10px;">
                                                        <label>
                                                            <input type="radio" name="supsubgap_lvl" value="Joint">
                                                            Joint
                                                        </label>
                                                    </li>
                                                    <li style="margin-top:10px;">
                                                        <label>
                                                            <input type="radio" name="supsubgap_lvl" value="Single">
                                                            Single
                                                        </label>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div id="1y1Options" style="display: none; padding-left: 60px;">
                                                <ul style="list-style-type: none; padding: 0; margin: 0;">
                                                    <li style="margin-top:10px;">
                                                        <label>
                                                            <input type="radio" name="supsubgap_lvl"
                                                                value="InternalPathway"> Internal Pathway
                                                        </label>
                                                    </li>
                                                    <li style="margin-top:10px;">
                                                        <label>
                                                            <input type="radio" name="supsubgap_lvl" value="Group">
                                                            Group
                                                        </label>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div id="1pmOptions" style="display: none; padding-left: 60px;">
                                                <ul style="list-style-type: none; padding: 0; margin: 0;">
                                                    <li style="margin-top:10px;">
                                                        <label>
                                                            <input type="radio" name="supsubgap_lvl" value="Joint">
                                                            Joint
                                                        </label>
                                                    </li>
                                                    <li style="margin-top:10px;">
                                                        <label>
                                                            <input type="radio" name="supsubgap_lvl" value="Single">
                                                            Single
                                                        </label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </ul>
                                    </div>
                                </div>
                                <div class="field btns" style="margin-top: 45px">
                                    <button class="next-2 next tab" type="button"
                                        style="background-color: #28a745;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                        onclick="validateStep(3)">Next</button>
                                    <button class="prev-2 prev tab" type="button"
                                        style="background-color: #272e35;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                        onclick="goToPreviousStep(3)">Previous</button>
                                </div>
                            </div>
                            <div class="step page hidden" id="step4">
                                <div class="form-card" style="">
                                    <div class="row">
                                        <div class="col-md-7 col-sm-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-dollar-sign"></i><u> Fee:</u></span>
                                            </div>
                                        </div>
                                        <div class="col-md-5 col-sm-5">
                                            <h2 class="steps">Step 4 - 7</h2>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3 field">
                                            <label style="font-size:14px;" class="fieldlabels">Initial Deposit<span
                                                    style="color:red">*</span>
                                            </label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="fee_ini_deposit" class="form-control txtOnly" required
                                                maxlength="254">
                                        </div>
                                        <div class="col-md-3 field">
                                            <label style="font-size:14px;" class="fieldlabels">Total Fee<span
                                                    style="color:red">*</span>
                                            </label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="fee_total" class="form-control txtOnly" required maxlength="254">
                                        </div>
                                        <div class="col-md-3 field">
                                            <label style="font-size:14px;" class="fieldlabels">Fee<span
                                                    style="color:red">*</span>
                                                (Till Enrollment)</label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="fee_enroll" class="form-control txtOnly" required maxlength="254">
                                        </div>
                                        <div class="col-md-3 field">
                                            <label style="font-size:14px;" class="fieldlabels">Fee<span
                                                    style="color:red">*</span>
                                                (Till CAS)</label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="fee_tillcas" class="form-control txtOnly" required maxlength="99">
                                        </div>
                                        <div class="col-md-3 field">
                                            <label style="font-size:14px;" class="fieldlabels">Installment Plan<span
                                                    style="color:red">*</span> </label>
                                            <input style="height: 30px;font-size:12px;width: 97%;" type="text"
                                                name="fee_install_plan" placeholder="" required
                                                class="form-control txtOnly" maxlength="254">
                                        </div>
                                    </div><br>
                                    <div class="field btns" style="margin-top: 45px">
                                        <button class="next-2 next tab" type="button"
                                            style="background-color: #28a745;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                            onclick="validateStep(4)">Next</button>
                                        <button class="prev-3 prev tab" type="button"
                                            style="background-color: #272e35;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                            onclick="goToPreviousStep(4)">Previous</button>
                                    </div>
                                </div>
                            </div>
                            <div class="step page hidden" id="step5">
                                <div class="form-card" style="">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-book"></i><u> Scholarship:</u></span>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <h2 class="steps">Step 5 - 7</h2>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label style="font-size:18px;margin-left:50px; margin-top:10px;"
                                                class="fieldlabels"><b>Scholarship</b><span
                                                    style="color:red">*</span></label>
                                            <hr>
                                            @foreach($schlr as $list)
                                            <div class="form-check d-flex align-items-center" style="margin-left:60px;">
                                                <input class="form-check-input" checked style="margin-top:-16px;"
                                                    type="radio" name="scholarship_id" id="scholarship_{{ $list->id }}"
                                                    value="{{ $list->id }}">
                                                <label class="form-check-label" style="margin-top:-10px;"
                                                    for="scholarship_{{ $list->id }}">
                                                    &nbsp;&nbsp;{{ $list->schlr_name }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="field btns" style="margin-top: 45px">
                                        <button class="next-2 next tab" type="button"
                                            style="background-color: #28a745;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                            onclick="validateStep(5)">Next</button>
                                        <button class="prev-3 prev tab" type="button"
                                            style="background-color: #272e35;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                            onclick="goToPreviousStep(5)">Previous</button>

                                    </div>
                                </div>
                            </div>
                            <div class="step page hidden" id="step6">
                                <div class="form-card" style="">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-book"></i><u> Language requirement:</u></span>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <h2 class="steps">Step 6 - 7</h2>
                                        </div>
                                    </div>
                                    <div class="row" style="margin-left: 60px;">
                                        <label style="font-size:18px;margin-left:60px;">
                                            <input type="radio" name="lang_type" value="external"
                                                onchange="handleRadioSelection(this)">
                                            <b>External</b>
                                        </label>

                                        <label style="font-size:18px;margin-left: 60px;">
                                            <input type="radio" checked name="lang_type" value="internal"
                                                onchange="handleRadioSelection(this)">
                                            <b> Internal</b>
                                        </label>

                                        <label style="font-size:18px;margin-left: 60px;">
                                            <input type="radio" name="lang_type" value="exception"
                                                onchange="handleRadioSelection(this)">
                                            <b> Exception</b>
                                        </label>
                                        <br>
                                        <!-- Additional options for External -->
                                        <div id="externalOptions" style="display: none; margin-top: 20px;">
                                            <ul
                                                style="list-style-type: none; padding: 0; margin: 0; margin-left: -400px; margin-top: 20px;">
                                                <li style="margin-left: 60px;">
                                                    <label>
                                                        <input type="checkbox" name="sublang_crs" value="IELTS"
                                                            onchange="handleCheckboxSelection(this)">
                                                        IELTS
                                                    </label>
                                                </li>
                                                <li style="margin-left: 100px;">
                                                    <div id="ieltsOptions" style="display: none; margin-left: 20px;">
                                                        <label>
                                                            <input type="checkbox" name="supsublang_crs"
                                                                value="Academic UKVI online GT">
                                                            Academic UKVI online GT
                                                        </label>
                                                    </div>
                                                </li>
                                                <li style="margin-left: 60px;">
                                                    <label>
                                                        <input type="checkbox" name="sublang_crs" value="PTE"
                                                            onchange="handleCheckboxSelection(this)">
                                                        PTE
                                                    </label>
                                                </li>
                                                <li style="margin-left: 100px;">
                                                    <div id="pteOptions" style="display: none; margin-left: 20px;">
                                                        <label>
                                                            <input type="checkbox" name="supsublang_crs"
                                                                value="Academic UKVI online">
                                                            Academic UKVI Online
                                                        </label>
                                                    </div>
                                                </li>
                                                <li style="margin-left: 60px;">
                                                    <label>
                                                        <input type="checkbox" name="sublang_crs" value="Language CERT"
                                                            onchange="handleCheckboxSelection(this)">
                                                        Language CERT
                                                    </label>
                                                </li>
                                                <li style="margin-left: 100px;">
                                                    <div id="languageCertOptions"
                                                        style="display: none; margin-left: 20px;">
                                                        <label>
                                                            <input type="checkbox" name="supsublang_crs"
                                                                value="Online SELT Based">
                                                            Online SELT Based
                                                        </label>
                                                    </div>
                                                </li>
                                                <li style="margin-left: 60px;">
                                                    <label>
                                                        <input type="checkbox" name="sublang_crs" value="Oxford ELLT"
                                                            onchange="handleCheckboxSelection(this)">
                                                        Oxford ELLT
                                                    </label>
                                                </li>
                                                <li style="margin-left: 100px;">
                                                    <div id="oxfordElltOptions"
                                                        style="display: none; margin-left: 20px;">
                                                        <label>
                                                            <input type="checkbox" name="supsublang_crs"
                                                                value="Online center based">
                                                            Online center based
                                                        </label>
                                                    </div>
                                                </li>
                                                <li style="margin-left: 60px;">
                                                    <label>
                                                        <input type="checkbox" name="sublang_crs" value="TOEFL"
                                                            onchange="handleCheckboxSelection(this)">
                                                        TOEFL
                                                    </label>
                                                </li>
                                                <li style="margin-left: 100px;">
                                                    <div id="toeflOptions" style="display: none; margin-left: 20px;">
                                                        <label>
                                                            <input type="checkbox" name="supsublang_crs"
                                                                value="IBT Center At Home">
                                                            IBT Center At Home
                                                        </label>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <!-- Additional options for Exception -->
                                        <div id="exceptionOptions" style="display: none; margin-top: 20px;">
                                            <ul
                                                style="list-style-type: none; padding: 0; margin: 0; margin-left: -140px; margin-top: 20px;">
                                                <li style="margin-left: 60px;">
                                                    <label>
                                                        <input type="checkbox" name="sublang_crs" value="O level"
                                                            onchange="handleCheckboxSelection(this)">
                                                        O level
                                                    </label>
                                                </li>
                                                <li style="margin-left: 100px;">
                                                    <div id="olevelOptions" style="display: none; margin-left: 20px;">
                                                        <label>
                                                            <input type="checkbox" name="supsublang_crs"
                                                                value="English -C/B">
                                                            English -C/B
                                                        </label>
                                                    </div>
                                                </li>
                                                <li style="margin-left: 60px;">
                                                    <label>
                                                        <input type="checkbox" name="sublang_crs" value="A level"
                                                            onchange="handleCheckboxSelection(this)">
                                                        A level
                                                    </label>
                                                </li>
                                                <li style="margin-left: 100px;">
                                                    <div id="alevelOptions" style="display: none; margin-left: 20px;">
                                                        <label>
                                                            <input type="checkbox" name="supsublang_crs"
                                                                value="English -C/B">
                                                            English -C/B
                                                        </label>
                                                    </div>
                                                </li>
                                                <li style="margin-left: 60px;">
                                                    <label>
                                                        <input type="checkbox" name="sublang_crs" value="HSSC"
                                                            onchange="handleCheckboxSelection(this)">
                                                        HSSC
                                                    </label>
                                                </li>
                                                <li style="margin-left: 100px;">
                                                    <div id="hsscOptions" style="display: none; margin-left: 20px;">
                                                        <label>
                                                            <input type="checkbox" name="supsublang_crs"
                                                                value="English -C/B">
                                                            English -C/B
                                                        </label>
                                                    </div>
                                                </li>
                                                <li style="margin-left: 60px;">
                                                    <label>
                                                        <input type="checkbox" name="sublang_crs"
                                                            value="International Bachelorette"
                                                            onchange="handleCheckboxSelection(this)">
                                                        International Bachelorette
                                                    </label>
                                                </li>
                                                <li style="margin-left: 100px;">
                                                    <div id="ibOptions" style="display: none; margin-left: 20px;">
                                                        <label>
                                                            <input type="checkbox" name="supsublang_crs" value="70%/?">
                                                            70%/?
                                                        </label>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="field btns" style="margin-top: 45px">
                                        <button class="next-2 next tab" type="button"
                                            style="background-color: #28a745;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                            onclick="validateStep(6)">Next</button>
                                        <button class="prev-3 prev tab" type="button"
                                            style="background-color: #272e35;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                            onclick="goToPreviousStep(6)">Previous</button>

                                    </div>
                                </div>
                            </div>
                            <div class="step page hidden" id="step7">
                                <div class="form-card" style="">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="title fs-title"><span
                                                    style="font-size:18px;text-transform:uppercase;"><i
                                                        class="fas fa-map"></i><u> Study Loaction:</u></span>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <h2 class="steps">Step 7 - 7</h2>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3 field">
                                            <label style="font-size:14px;" for="">Country <span
                                                    style="color:red">*</span></label>
                                            <select name="con_id" class="form-control form-control-sm con-dd" required
                                                id="con_name">
                                                <option value="">Select Country</option>
                                                @foreach($country as $list)
                                                <option value="{{$list->id}}">{{$list->con_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3 field">
                                            <label style="font-size:14px;" for="">State <span
                                                    style="color:red">*</span></label>
                                            <select name="state_id" class="form-control form-control-sm state-dd"
                                                required id="st_name">
                                                <option value="">Please Select Country First</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 field">
                                            <label style="font-size:14px;" for="">City <span
                                                    style="color:red">*</span></label>
                                            <select name="city_id" class="form-control form-control-sm city-dd" required
                                                id="ct_name">
                                                <option value="">Please Select State First</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 field">
                                            <label style="font-size:14px;" for="">Town <span
                                                    style="color:red">*</span></label>
                                            <select name="town_id" class="form-control form-control-sm town-dd" required
                                                id="town_name">
                                                <option value="">Please Select City First</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4"></div>
                                        <div class="col-md-3">
                                            <center>
                                                <input type="submit" id="btn_save" value="Submit Application"
                                                    class="action-button btn btn-success btn-sm"
                                                    style="width:120px;height:30px;font-size:12px;margin-top:10%;">
                                            </center>
                                        </div>
                                    </div>
                                    <div class="field btns" style="margin-top: 45px">
                                        <button class="prev-3 prev tab" type="button"
                                            style="background-color: #272e35;width:120px;height:30px;float: right;font-size:12px;margin-right:15px;"
                                            onclick="goToPreviousStep(7)">Previous</button>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
<script>
function validateStep(stepNumber) {
    var currentStep = document.getElementById('step' + stepNumber);
    var inputFields = currentStep.querySelectorAll('input[required]');

    for (var i = 0; i < inputFields.length; i++) {
        if (!inputFields[i].value.trim()) {
            alert('Please fill in all required fields.');
            return;
        }
    }

    // If all required fields are filled, proceed to the next step
    var nextStep = document.getElementById('step' + (stepNumber + 1));
    if (nextStep) {
        currentStep.classList.add('hidden');
        nextStep.classList.remove('hidden');
    } else {
        alert('Form submitted successfully!');
    }
}

function goToPreviousStep(stepNumber) {
    var currentStep = document.getElementById('step' + stepNumber);
    var previousStep = document.getElementById('step' + (stepNumber - 1));

    if (previousStep) {
        currentStep.classList.add('hidden');
        previousStep.classList.remove('hidden');
    }
}
/* generateformno();
function generateformno() {
    $.ajax({
        url: "generateformno",
        method: 'get',
        success: function(res) {
            $('#form_no').html("FR#0" + res.stu_form_no);
            $('#form_id').val("FR#0" + res.stu_form_no);
        }
    })
    return true;
} */

$(document).ready(function() {
    $('#candform').on('submit', function(e) {
        e.preventDefault();
        const fd = new FormData(this);

        $('#btn_save').text('Adding...');
        $("#btn_save").prop('disabled', false);
        $.ajax({

            method: 'POST',
            url: "{{route('storecand')}}",
            data: fd,
            cache: false,
            processData: false,
            contentType: false,

            success: function(res) {
                if (res.status === 200) {
                    swal(
                        'Added!',
                        'Candidate Data has been added successfully',
                        'success'
                    )
                    window.location.href = res.url;
                    $('#btn_save').text('Add Data');
                    $("#btn_save").prop('disabled', false);
                    $('#candform')[0].reset();

                    /*  $('#addscholarshipModal').modal('hide'); */
                } else if (res.status === 404) {
                    swal(
                        'Warning!',
                        'This Email already exist!',
                        'warning'
                    )
                } else if (res.status === 405) {
                    swal(
                        'Warning!',
                        'This Contact Number already exist!',
                        'warning'
                    )
                } else if (res.status === 409) {
                    swal(
                        'Warning!',
                        'This CNIC already exist!',
                        'warning'
                    )
                }
            }
        })
    })
});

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
</script>

<!-- <script>
$(document).ready(function() {
    var current_fs, next_fs, previous_fs; // fieldsets
    var opacity;
    var current = 1;
    var steps = $(".page").length;

    setProgressBar(current);

    $(".next").click(function() {
        current_fs = $(this).closest(".page");
        next_fs = current_fs.next();

        // Add Class Active
        $(".step").eq(current).addClass("active");

        // Show the next fieldset
        next_fs.show();
        // Hide the current fieldset with style
        current_fs.animate({
            opacity: 0
        }, {
            step: function(now) {
                // For making fieldset appear animation
                opacity = 1 - now;

                current_fs.css({
                    'display': 'none',
                    'position': 'relative'
                });
                next_fs.css({
                    'opacity': opacity
                });
            },
            duration: 500
        });
        setProgressBar(++current);
    });

    $(".prev").click(function() {
        current_fs = $(this).closest(".page");
        previous_fs = current_fs.prev();

        // Remove class active
        $(".step").eq(current - 1).removeClass("active");

        // Show the previous fieldset
        previous_fs.show();

        // Hide the current fieldset with style
        current_fs.animate({
            opacity: 0
        }, {
            step: function(now) {
                // For making fieldset appear animation
                opacity = 1 - now;

                current_fs.css({
                    'display': 'none',
                    'position': 'relative'
                });
                previous_fs.css({
                    'opacity': opacity
                });
            },
            duration: 500
        });
        setProgressBar(--current);
    });

    function setProgressBar(curStep) {
        var percent = parseFloat(100 / steps) * curStep;
        percent = percent.toFixed();
        $(".progress-bar").css("width", percent + "%");
    }

    $(".submit").click(function() {
        return false;
    });
});
/* document.addEventListener("DOMContentLoaded", function() {
    initMultiStepForm();
}); */

/* function initMultiStepForm() {
    const progressNumber = document.querySelectorAll(".step").length;
    const slidePage = document.querySelector(".slide-page");
    const submitBtn = document.querySelector(".submit");
    const progressText = document.querySelectorAll(".step p");
    const progressCheck = document.querySelectorAll(".step .check");
    const bullet = document.querySelectorAll(".step .bullet");
    const pages = document.querySelectorAll(".page");
    const nextButtons = document.querySelectorAll(".next");
    const prevButtons = document.querySelectorAll(".prev");
    const stepsNumber = pages.length;

    if (progressNumber !== stepsNumber) {
        console.warn("Error, number of steps in progress bar do not match number of pages");
    }

    document.documentElement.style.setProperty("--stepNumber", stepsNumber);

    let current = 1;

    for (let i = 0; i < nextButtons.length; i++) {
        nextButtons[i].addEventListener("click", function(event) {
            event.preventDefault();

            const inputsValid = validateInputs(this);

            if (inputsValid) {
                slidePage.style.marginLeft = `-${(100 / stepsNumber) * current}%`;
                bullet[current - 1].classList.add("active");
                progressCheck[current - 1].classList.add("active");
                progressText[current - 1].classList.add("active");
                current += 1;
            }
        });
    }

    for (let i = 0; i < prevButtons.length; i++) {
        prevButtons[i].addEventListener("click", function(event) {
            event.preventDefault();

            if (current > 1) {
                slidePage.style.marginLeft = `-${(100 / stepsNumber) * (current - 2)}%`;

                if (bullet[current - 2]) {
                    bullet[current - 2].classList.remove("active");
                }

                if (progressCheck[current - 2]) {
                    progressCheck[current - 2].classList.remove("active");
                }

                if (progressText[current - 2]) {
                    progressText[current - 2].classList.remove("active");
                }

                current -= 1;
            }
        });
    }

    function validateInputs(ths) {
        let inputsValid = true;

        const inputs = ths.parentElement.parentElement.querySelectorAll("input");
        for (let i = 0; i < inputs.length; i++) {
            const valid = inputs[i].checkValidity();
            if (!valid) {
                inputsValid = false;
                inputs[i].classList.add("invalid-input");
            } else {
                inputs[i].classList.remove("invalid-input");
            }
        }
        return inputsValid;
    }
} */
</script> -->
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
//Text Only 
/* $('.txtOnly').keypress(function(e) {
    var regex = /^[a-zA-Z ]*$/;
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {

        return true;
    } else {
        e.preventDefault();
        alert('Please enter alphabets only')
        return false;
    }
}); */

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
</script>
<script>
function toggleAdditionalRadios(checkbox) {
    var additionalRadiosContainer = document.getElementById('additionalRadios');
    var nextAdditionalRadiosContainer = document.getElementById('nextadditionalRadios');
    var universityField = document.getElementById('universityField');

    if (checkbox.checked) {
        const additionalRadioLabels = [
            'Internal',
            'Group',
            'Research',
            'Taught',
            'UG 1',
            'UG 2',
            'UG 3'
        ];

        additionalRadiosContainer.innerHTML = '';
        universityField.style.display = 'none';

        for (let i = 0; i < additionalRadioLabels.length; i++) {
            let additionalRadio = document.createElement('div');
            additionalRadio.innerHTML = `
                <label class="form-check-label">
                    <input class="form-check-input" type="radio" name="additionalRadios" value="${additionalRadioLabels[i]}" id="additionalRadio${i + 1}" onchange="handleAdditionalRadioSelection(this)">
                    ${additionalRadioLabels[i]}
                </label>
            `;
            additionalRadiosContainer.appendChild(additionalRadio);
        }

        additionalRadiosContainer.style.display = 'block';
        nextAdditionalRadiosContainer.style.display = 'none';
    } else {
        additionalRadiosContainer.innerHTML = '';
        additionalRadiosContainer.style.display = 'none';
        nextAdditionalRadiosContainer.innerHTML = '';
        nextAdditionalRadiosContainer.style.display = 'none';
        universityField.style.display = 'none';
    }
}

function handleAdditionalRadioSelection(radio) {
    var nextAdditionalRadiosContainer = document.getElementById('nextadditionalRadios');
    var universityField = document.getElementById('universityField');

    if (radio.value === 'Internal' || radio.value === 'Group') {
        // Show 'Single' and 'Tarif' on separate lines
        nextAdditionalRadiosContainer.innerHTML = `
            <label class="form-check-label" style="display: block;">
                <input class="form-check-input" type="radio" name="additionalRadiosNext" value="Single" id="additionalRadioSingle" onchange="handleUniversityFieldDisplay(this)">
                Single
            </label>
            <label class="form-check-label" style="display: block;">
                <input class="form-check-input" type="radio" name="additionalRadiosNext" value="Tarif" id="additionalRadioTarif" onchange="handleUniversityFieldDisplay(this)">
                Tarif
            </label>
        `;
        nextAdditionalRadiosContainer.style.display = 'block';
        universityField.style.display = 'none'; // Initially hide the university field
    } else {
        // Hide the nextAdditionalRadiosContainer and universityField if a different radio button is selected
        nextAdditionalRadiosContainer.innerHTML = '';
        nextAdditionalRadiosContainer.style.display = 'none';
        universityField.style.display = 'none';
    }
}

function handleUniversityFieldDisplay(radio) {
    var universityField = document.getElementById('universityField');

    if (radio.value === 'Single' || radio.value === 'Tarif') {
        universityField.style.display = 'block';
    } else {
        universityField.style.display = 'none';
    }
}
</script>

<script>
function handleDegreeSelection(radio) {
    var ugOptions = document.getElementById('ugOptions');
    var ippOptions = document.getElementById('ippOptions');

    // Reset all options
    ugOptions.style.display = 'none';
    ippOptions.style.display = 'none';

    if (radio.value === 'UG') {
        ugOptions.style.display = 'block';
    } else if (radio.value === 'IPP') {
        ippOptions.style.display = 'block';
    }
}

function handleIPPSelection(radio) {
    var ifyOptions = document.getElementById('ifyOptions');
    var oneYOneOptions = document.getElementById('1y1Options');
    var onePMOptions = document.getElementById('1pmOptions');

    // Reset all sub-options
    ifyOptions.style.display = 'none';
    oneYOneOptions.style.display = 'none';
    onePMOptions.style.display = 'none';

    // Show sub-options based on the selected IPP option
    if (radio.value === 'IFY') {
        ifyOptions.style.display = 'block';
    } else if (radio.value === '1Y1') {
        oneYOneOptions.style.display = 'block';
    } else if (radio.value === '1PM') {
        onePMOptions.style.display = 'block';
    }
}
</script>
<script>
function handleCheckboxSelection(checkbox) {
    var checkboxValue = checkbox.value;
    var subOptionsContainer = document.getElementById(checkboxValue.toLowerCase() + 'Options');

    // Clear previous sub-options
    if (subOptionsContainer) {
        subOptionsContainer.style.display = checkbox.checked ? 'block' : 'none';
    }

    // Handle specific sub-options visibility based on the checkbox value
    switch (checkboxValue) {
        case 'IELTS':
            document.getElementById('ieltsOptions').style.display = checkbox.checked ? 'block' : 'none';
            break;
        case 'PTE':
            document.getElementById('pteOptions').style.display = checkbox.checked ? 'block' : 'none';
            break;
        case 'Language CERT':
            document.getElementById('languageCertOptions').style.display = checkbox.checked ? 'block' : 'none';
            break;
        case 'Oxford ELLT':
            document.getElementById('oxfordElltOptions').style.display = checkbox.checked ? 'block' : 'none';
            break;
        case 'TOEFL':
            document.getElementById('toeflOptions').style.display = checkbox.checked ? 'block' : 'none';
            break;
        case 'O level':
            document.getElementById('olevelOptions').style.display = checkbox.checked ? 'block' : 'none';
            break;
        case 'A level':
            document.getElementById('alevelOptions').style.display = checkbox.checked ? 'block' : 'none';
            break;
        case 'HSSC':
            document.getElementById('hsscOptions').style.display = checkbox.checked ? 'block' : 'none';
            break;
        case 'International Bachelorette':
            document.getElementById('ibOptions').style.display = checkbox.checked ? 'block' : 'none';
            break;
        default:
            console.error('Unknown checkbox value:', checkboxValue);
            break;
    }
}

function handleRadioSelection(radio) {
    var externalOptions = document.getElementById('externalOptions');
    var exceptionOptions = document.getElementById('exceptionOptions');

    // Hide all options first
    externalOptions.style.display = 'none';
    exceptionOptions.style.display = 'none';

    // Show options based on the selected radio button
    if (radio.value === 'external') {
        externalOptions.style.display = 'block';
    } else if (radio.value === 'exception') {
        exceptionOptions.style.display = 'block';
    }
}
</script>

<script>
function toggleFields(radio) {
    var counsellorField = document.getElementById('counsellor_id');
    var recomCheckbox = document.getElementById('recom_by');
    var recomInput = document.getElementById('recom');
    var branchField = document.getElementById('branch_id');

    if (radio.value === 'B2C') {
        // Enable fields for B2C
        counsellorField.removeAttribute('readonly');
        recomCheckbox.removeAttribute('disabled');
        recomInput.removeAttribute('readonly');
        branchField.removeAttribute('readonly');
    } else {
        // Disable fields for B2B
        counsellorField.setAttribute('readonly', true);
        recomCheckbox.setAttribute('disabled', true);
        recomInput.setAttribute('readonly', true);
        branchField.setAttribute('readonly', true);
    }
}


</script>

@endsection