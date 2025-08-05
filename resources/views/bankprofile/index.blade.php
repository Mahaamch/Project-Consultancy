@extends('layouts.master')
@section('content')
<?php
use App\Models\User;
use Illuminate\Support\Facades\Auth;

// Get the store_id attribute
$storeIds = Auth::user()->store_id;
// Split the store_id string by commas to get an array of store IDs
$storeIdArray = explode(',', $storeIds);

// Count the elements in the array
$storeCount = count($storeIdArray);
?>

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Bank Account Profile</h4>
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
                    <a href="#">Bank Account Profile</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" data-toggle="modal"
                                data-target="#addmodal" id="bankprofile" onclick="">

                                Add Bank Account
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive mt-2" id="show_all_bank_profile">
                            <h6 class="text-center text-secondary">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add Expense Account Modal -->

<div class="modal fade bd-example-modal-lg" id="addmodal" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Bank Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>

                <form method="POST" id="addform">
                    @csrf

                    <div class="row">

                        <div class="col-md-6">
                            <label for="phone">Bank Name</label>
                            <input type="text" maxlength="100" name="bank_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="phone">Business Account Name &nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" name="act_name" required
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6" id="div_cust_name">
                            <label for="emp_name">Student/Contact Person Name &nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" autofocus name="person_name"
                                class="form-control form-control-sm" id="" required>
                            <small id="cust_name_message" class="form-text text-danger"></small>
                        </div>

                        <div class="col-md-6">
                            <label for="email">Short Name</label>
                            <input type="text" maxlength="100" name="short_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="phone">Business Address &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" maxlength="250" name="address" class="form-control form-control-sm"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone">Tehsil </label>
                            <input type="text" maxlength="50" name="tehsile" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="email">District</label>
                            <input type="text" maxlength="50" name="district" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6" id="div_cust_contact">
                            <label for="contact">PTCL 1</label>
                            <input type="tel" name="ptcl_no1" max="10" pattern="^\d{3}-\d{7}$"
                                data-inputmask="'mask': '099-9999999'" class="form-control form-control-sm" id="">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-md-6" id="">
                            <label for="contact">PTCL 2&nbsp;</label>
                            <input type="tel" name="ptcl_no2" max="10" pattern="^\d{3}-\d{7}$"
                                data-inputmask="'mask': '099-9999999'" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6" id="div_cust_contact">
                            <label for="contact">Mobile 1&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm" required
                                id="">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-md-6" id="">
                            <label for="contact">Mobile 2&nbsp;</label>
                            <input type="tel" name="sec_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6" id="div_cust_cnic">
                            <label for="phone">CNIC #</label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" class="form-control form-control-sm" id="">
                            <small id="cust_cnic_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-md-6" id="">
                            <label for="contact">FBR Status&nbsp;</label>
                            <div class="d-flex">
                                <label for="" class="mr-1">Yes</label> <input type="radio" value="Yes" name="fbr_status"
                                    max="11" class="mr-2" placeholder="Filer/Non Filer">
                                <label for="" class="mr-1">No</label> <input type="radio" checked value="No"
                                    name="fbr_status" max="11" class="mr-2" placeholder="Filer/Non Filer">
                            </div>
                        </div>
                        <div class="col-md-6" id="">
                            <label for="contact">NTN #&nbsp;</label>
                            <input type="text" name="ntn" maxlength="20" id="addntn"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="email">Sales Tax Number</label>
                            <input type="text" name="sales_tax" maxlength="20" id="addsales_tax"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="email">E-mail</label>
                            <input type="email" name="email" maxlength="50" class="form-control form-control-sm"
                                id="addbankprofile_email">
                            <span id="email_message" style="color:#FF0000"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="email">Registration Date</label>
                            <input type="date" name="reg_date" value="{{$mytime}}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-12" id="">
                            <label for="contact">Reference Remarks&nbsp;</label>
                            <textarea name="ref_note" id="" maxlength="50" cols="5" rows="5"
                                class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="opening_balancechechboc">
                                <input type="checkbox" name="opening_balancechechboc" id="opening_balancechechboc">
                                Enable Opening Balance
                            </label>
                        </div>
                        <div class="col-md-4">
                            <label for="">Opening Balance</label>
                            <input type="text" readonly class="form-control form-control-sm" name="opening_balance"
                                id="opening_balance" value="0" maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-4">
                            <label for="">Payment Type</label>
                            <select class="form-control form-control-sm" name="transfer_type" id="transfer_type"
                                disabled="disabled">
                                <option value="">Please select</option>
                                <option value="receivable">Receivable</option>
                                <option value="payable">Payable</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <br>
                            <input type="text" readonly class="form-control form-control-sm" name="transaction_type"
                                id="balance_type">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="add_bank_btn">Add Bank
                            Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- show modal -->
<div class="modal fade" id="showmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Bank Profile Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">

                    <tr>
                        <th>Business Account Name</th>
                        <td id="show_businessaccount_name"></td>
                        <th>Registration Date</th>
                        <td id="show_reg_date">
                    </tr>
                    <tr>
                        <th>Student/Contact Person Name</th>
                        <td id="show_person_name"></td>
                        <th>Short Name</th>
                        <td id="show_shortname"></td>
                    </tr>
                    <tr>
                        <th>CNIC</th>
                        <td id="show_cnic"></td>
                        <th>E-mail</th>
                        <td id="show_email"></td>
                    </tr>
                    <tr>
                        <th>Contact 1</th>
                        <td id="show_contact"></td>
                        <th>Contact 2</th>
                        <td id="show_sec_contact"></td>

                    </tr>
                    <tr>
                        <th>Ptcl 1</th>
                        <td id="show_ptcl_no1"></td>
                        <th>Ptcl 2</th>
                        <td id="show_ptcl_no2"></td>
                    </tr>
                    <tr>
                        <th>Sale Tax Number</th>
                        <td id="show_sales_tax"></td>
                        <th>District</th>
                        <td id="show_district"></td>
                    </tr>
                    <tr>
                        <th>Tehsil</th>
                        <td id="show_tehsile"></td>
                        <th>bank Name</th>
                        <td id="show_bank_name">

                    </tr>


                    <tr>
                        <th>Address</th>
                        <td id="show_address"></td>
                        <th>FBR Status</th>
                        <td id="show_fbr_status">

                    </tr>
                    <tr>

                        <th>NTN</th>
                        <td id="show_ntn">
                        <th>Reference Note</th>
                        <td id="show_ref_note">

                    </tr>
                    <tr>

                        <th>Opening Balance</th>
                        <td id="show_opening_balance">
                        <th>Payment Type</th>
                        <td id="show_payment_type">

                    </tr>
                    <tr>

                        <th>Transaction type</th>
                        <td id="show_transaction_type">

                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<!--Edit Expense Account Modal -->
<div class="modal fade bd-example-modal-lg" id="editmodal" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Bank Account Profile</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>

                <form method="POST" id="edit_form">
                    @csrf

                    <div class="row">
                        <input type="hidden" name="cashprofile_id" id="cashprofile_id">

                        <div class="col-md-6">
                            <label for="phone">Bank Name</label>
                            <input type="text" maxlength="100" name="bank_name" id="bank_name"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="phone">Business Account Name &nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" name="act_name" id="act_name"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6" id="div_cust_name">
                            <label for="emp_name">Student/Contact Person Name &nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" autofocus name="person_name"
                                class="form-control form-control-sm" id="person_name" required>
                            <small id="cust_name_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-md-6">
                            <label for="email">Short Name</label>
                            <input type="text" maxlength="100" name="short_name" id="short_name"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="phone">Business Address &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" maxlength="250" name="address" id="address"
                                class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone">Tehsil </label>
                            <input type="text" maxlength="50" name="tehsile" id="tehsile"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="email">District</label>
                            <input type="text" maxlength="50" name="district" id="district"
                                class="form-control form-control-sm">
                        </div>

                        <div class="col-md-6" id="div_cust_contact">
                            <label for="contact">PTCL 1</label>
                            <input type="tel" name="ptcl_no1" max="10" pattern="^\d{3}-\d{7}$"
                                data-inputmask="'mask': '099-9999999'" class="form-control form-control-sm"
                                id="ptcl_no1">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-md-6" id="">
                            <label for="contact">PTCL 2&nbsp;</label>
                            <input type="tel" name="ptcl_no2" max="10" pattern="^\d{3}-\d{7}$"
                                data-inputmask="'mask': '099-9999999'" class="form-control form-control-sm"
                                id="ptcl_no2">
                        </div>

                        <div class="col-md-6" id="div_cust_contact">
                            <label for="contact">Mobile 1&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm" required
                                id="contact">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-md-6" id="">
                            <label for="contact">Mobile 2&nbsp;</label>
                            <input type="tel" name="sec_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                id="sec_contact">
                        </div>

                        <div class="col-md-6" id="div_cust_cnic">
                            <label for="phone">CNIC #</label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" class="form-control form-control-sm"
                                id="cnic">
                            <small id="cust_cnic_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-md-6" id="">
                            <label for="contact">FBR Status&nbsp;</label>
                            <div class="d-flex">
                                <label for="" class="mr-1">Yes</label> <input type="radio" value="Yes" name="fbr_status"
                                    max="11" class="mr-2" placeholder="Filer/Non Filer" id="fbr_status_yes">
                                <label for="" class="mr-1">No</label> <input type="radio" value="No" name="fbr_status"
                                    max="11" class="mr-2" placeholder="Filer/Non Filer" id="fbr_status_no">
                            </div>
                        </div>

                        <div class="col-md-6" id="">
                            <label for="contact">NTN #&nbsp;</label>
                            <input type="text" maxlength="20" name="ntn" class="form-control form-control-sm" id="ntn">
                        </div>
                        <div class="col-md-6">
                            <label for="email">Sales Tax Number</label>
                            <input type="text" maxlength="20" name="sales_tax" class="form-control form-control-sm"
                                id="sales_tax">
                        </div>

                        <div class="col-md-6">
                            <label for="email">E-mail</label>
                            <input type="email" maxlength="50" name="email" class="form-control form-control-sm"
                                id="email">
                            <span id="editemail_message" style="color:#FF0000"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="email">Registration Date</label>
                            <input type="date" name="reg_date" class="form-control form-control-sm" id="reg_date">
                        </div>

                        <div class="col-md-12" id="">
                            <label for="contact">Reference Remarks&nbsp;</label>
                            <textarea name="ref_note" maxlength="50" id="ref_note" cols="5" rows="5"
                                class="form-control form-control-sm"></textarea>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-sm btn-primary" id="edit_bank_btn">Update Bank Account
                    Profile</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
fetchbankprofile();

function fillareadd() {

    $.ajax({
        url: "{{route('fetchareadata')}}",
        method: 'get',

        success: function(res) {
            output = '<option value="">Please select</option>';
            for (i = 0; i < res.length; i++) {
                output += '<option value="' + res[i].id + '">' + res[i].area + '</option>';
            }
            $('#areacombobox').html(output);
            $('#editareacombobox').html(output);
        }
    })
}



function fetchbankprofile() {
    var branch_id = $('#filterbranch_id').val();
    $.ajax({
        url: "{{route('fetchbankprofile')}}",
        method: 'get',
        data: {
            branch_id: branch_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#show_all_bank_profile').html(res);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false, // Disable sorting
            });
        }
    })
}

//Add bankprofile
$(document).ready(function() {
    $("#addform").on("submit", function(e) {
        e.preventDefault();
        $('#add_bank_btn').prop('disabled', true);
        var data = new FormData(this);
        // Validate email format
        if ($('#addbankprofile_email').val() && !validateEmail($('#addbankprofile_email').val())) {
            $('#email_message').html('Invalid email format. Please enter a valid email address.');
            $('#add_bank_btn').attr('disabled', false);
            return; // Stop form submission if email format is invalid
        }
        $.ajax({
            type: "POST",
            url: "{{route('bankprofile.store')}}",
            data: data,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 201) {
                    swal(
                        'Warning',
                        'Business account name already exist...!',
                        'warning'
                    )
                    $('#add_bank_btn').prop('disabled', false);
                } else if (response.status === 203) {
                    swal(
                        'Warning!',
                        'Email already exist!',
                        'warning'
                    )
                    $("#add_bank_btn").prop('disabled', false);
                } else if (response.status === 204) {
                    swal(
                        'Warning!',
                        'Contact already exist!',
                        'warning'
                    )
                    $("#add_bank_btn").prop('disabled', false);
                } else if (response.status === 202) {
                    swal(
                        'Warning!',
                        'CNIC already exist!',
                        'warning'
                    )
                    $("#add_bank_btn").prop('disabled', false);
                } else if (response.status === 207) { // Corrected the typo here
                    swal(
                        'Warning!',
                        'This account number already exist!',
                        'warning'
                    )
                    $('#add_bank_btn').prop('disabled', false);
                } else if (response.status === 211) {
                    swal(
                        'Warning!',
                        'NTN & Sales Tax can not be same!',
                        'warning'
                    )
                    $("#add_bank_btn").prop('disabled', false);
                } else if (response.status === 200) {
                    $("#addmodal").modal('hide');
                    $('#addform')[0].reset();
                    $("#branch_id").val('').trigger('change');
                    $("#store_id").val('').trigger('change');
                    swal(
                        'Success',
                        'Bank account has been added successfully',
                        'success'
                    )
                    fetchbankprofile();
                    $('#add_bank_btn').prop('disabled', false);
                }

            },
            error: function(error) {
                console.log(error)
                alert('Something went wrong, Please contact to development team');
                $('#add_bank_btn').prop('disabled', false);
            }
        });
    });
});


/* Show data */
$(document).on('click', '.showicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('bankprofile.show')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {

            $("#show_businessaccount_name").html(res.bankprofile.bankprf_act_name ?? 'Nill');
            $("#show_bank_name").html(res.bankprofile.bankprf_bank_name ?? 'Nill');
            $("#show_person_name").html(res.bankprofile.bankprf_person_name ?? 'Nill');
            $("#show_email").html(res.bankprofile.bankprf_email ?? 'Nill');
            $("#show_contact").html(res.bankprofile.bankprf_contact ?? 'Nill');
            $("#show_shortname").html(res.bankprofile.bankprf_short_name ?? 'Nill');
            $("#show_tehsile").html(res.bankprofile.bankprf_tehsile ?? 'Nill');
            $("#show_district").html(res.bankprofile.bankprf_district ?? 'Nill');
            $("#show_sales_tax").html(res.bankprofile.bankprf_sales_tax ?? 'Nill');
            $("#show_sec_contact").html(res.bankprofile.bankprf_sec_contact ?? 'Nill');
            $("#show_cnic").html(res.bankprofile.bankprf_cnic ?? 'Nill');
            $("#show_address").html(res.bankprofile.bankprf_address ?? 'Nill');
            $("#show_bank_name").html(res.bankprofile.bankprf_bank_name ?? 'Nill');
            $("#show_ptcl_no1").html(res.bankprofile.bankprf_ptcl_no1 ?? 'Nill');
            $("#show_ptcl_no2").html(res.bankprofile.bankprf_ptcl_no2 ?? 'Nill');
            $("#show_reg_date").html(res.bankprofile.bankprf_reg_date ?? 'Nill');
            $("#show_ntn").html(res.bankprofile.bankprf_ntn ?? 'Nill');
            $("#show_fbr_status").html(res.bankprofile.bankprf_fbr_status ?? 'Nill');
            $("#show_ref_note").html(res.bankprofile.bankprf_ref_note ?? 'Nill');
            $("#show_opening_balance").html(res.bankprofile.bankprf_opening_balance ?? 'Nill');
            $("#show_payment_type").html(res.bankprofile.bankprf_payment_type ?? 'Nill');
            $("#show_transaction_type").html(res.bankprofile.bankprf_transaction_type ?? 'Nill');
        }
    });
});

function reset() {
    $('#addform')[0].reset();
    $("#branch_id").val('').trigger('change');
    $("#store_id").val('').trigger('change');
}

//edit data
$(document).on('click', '.editicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('bankprofile.edit')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#act_name").val(res.bankprofile.bankprf_act_name);
            $("#person_name").val(res.bankprofile.bankprf_person_name);
            $("#address").val(res.bankprofile.bankprf_address);
            $("#contact").val(res.bankprofile.bankprf_contact);
            $("#short_name").val(res.bankprofile.bankprf_short_name);
            $("#bank_name").val(res.bankprofile.bankprf_bank_name);
            $("#tehsile").val(res.bankprofile.bankprf_tehsile);
            $("#district").val(res.bankprofile.bankprf_district);
            $("#sales_tax").val(res.bankprofile.bankprf_sales_tax);
            $("#sec_contact").val(res.bankprofile.bankprf_sec_contact);
            $("#ptcl_no1").val(res.bankprofile.bankprf_ptcl_no1);
            $("#ptcl_no2").val(res.bankprofile.bankprf_ptcl_no2);
            $("#reg_date").val(res.bankprofile.bankprf_reg_date);


            $("#ntn").val(res.bankprofile.bankprf_ntn);
            $("#ref_note").val(res.bankprofile.bankprf_ref_note);
            $("#cnic").val(res.bankprofile.bankprf_cnic);
            $("#email").val(res.bankprofile.bankprf_email);
            $('#cashprofile_id').val(res.bankprofile.id);
            if (res.bankprofile.bankprf_fbr_status == "Yes") {

                $("#fbr_status_yes").prop("checked", true);
            } else if (res.bankprofile.bankprf_fbr_status == 'No') {
                $("#fbr_status_no").prop("checked", true);
            }


        }
    });
});

function selected(branch_id, store_id) {

    var idBranch = branch_id;
    var idStore = store_id;
    //Store
    $.ajax({
        url: "{{url('fetchbranchessalesstores')}}",
        type: "POST",
        data: {
            id: idBranch,
            _token: '{{csrf_token()}}'
        },
        dataType: 'json',
        success: function(result) {

            $('.store-dd').html('<option value="">Select Store</option>');
            $.each(result.stores, function(key, value) {
                $(".store-dd").append('<option value="' + value
                    .id + '">' + value.name + '</option>');
            });
            $('#editstore_id').val(idStore);
        }
    });


}

//Update expenditure
$('#edit_form').submit(function(e) {
    $('#edit_bank_btn').attr('disabled', true);
    e.preventDefault();
    const fd = new FormData(this);
    // Validate email format
    if ($('#email').val() && !editvalidateEmail($('#email').val())) {
        $('#editemail_message').html('Invalid email format. Please enter a valid email address.');
        $('#edit_bank_btn').attr('disabled', false);
        return; // Stop form submission if email format is invalid
    }
    $.ajax({
        method: 'post',
        url: "{{route('bankprofile.update')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Bank Account has been Updated successfully',
                    'success'
                )
                fetchbankprofile();
                $('#editmodal').modal('hide');
                $('#edit_bank_btn').attr('disabled', false);
            } else if (res.status === 201) {
                swal(
                    'Warning',
                    'Business account name already exist...!',
                    'warning'
                )
                $('#edit_bank_btn').prop('disabled', false);
            } else if (res.status === 203) {
                swal(
                    'Warning!',
                    'Email already exist!',
                    'warning'
                )
                $("#edit_bank_btn").prop('disabled', false);
            } else if (res.status === 204) {
                swal(
                    'Warning!',
                    'Contact already exist!',
                    'warning'
                )
                $("#edit_bank_btn").prop('disabled', false);
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'CNIC already exist!',
                    'warning'
                )
                $("#edit_bank_btn").prop('disabled', false);
            } else if (res.status === 207) {
                swal(
                    'Warning!',
                    'This Account number already exists',
                    'warning'
                )
                $("#edit_bank_btn").prop('disabled', false);
            } else if (res.status === 211) {
                swal(
                    'Warning!',
                    'NTN & Sales Tax can not be same!',
                    'warning'
                )
                $("#edit_bank_btn").prop('disabled', false);
            }

        },
        error: function(error) {
            console.log(error)
            alert('Somthing went wrong, Please contact to development team!');
            $("#edit_bank_btn").prop('disabled', false);
        }
    })
})

//delete Expendituree
$(document).on('click', '.deleteicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    swal({
        icon: "info",
        title: 'Are you sure?',
        text: "You won't be able to revert this record!",
        type: 'warning',
        buttons: {
            cancel: {
                visible: true,
                className: 'btn btn-danger'
            },
            confirm: {
                text: 'Yes, delete it!',
                className: 'btn btn-success'
            }
        }
    }).then((Delete) => {
        if (Delete) {
            $.ajax({
                method: 'post',
                url: "{{route('bankprofile.delete')}}",
                data: {
                    id: id,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        swal(
                            'Deleted!',
                            'Bank Account has been deleted successfully.',
                            'success'
                        )
                        fetchbankprofile();
                    }
                }


            })
        }
    })
})


//bank_de_active
$(document).on('click', '.bank_de_active', function(e) {

    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'post',
        url: "{{route('bank_de_active')}}",
        data: {
            id: id,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Bank Account Profile De Active Successfully',
                    'success'
                )
                fetchbankprofile();
            }
        }
    });
});

//cash active
$(document).on('click', '.bank_active', function(e) {

    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'post',
        url: "{{route('bank_active')}}",
        data: {
            id: id,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Bank Accoutn Profile Active Successfully',
                    'success'
                )
                fetchbankprofile();
            }
        }
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('opening_balancechechboc');
    const openingBalanceField = document.getElementById('opening_balance');
    const transferTypeDropdown = document.getElementById('transfer_type');

    checkbox.addEventListener('change', function() {
        if (checkbox.checked) {
            openingBalanceField.removeAttribute('readonly');
            transferTypeDropdown.removeAttribute('disabled');
        } else {
            openingBalanceField.setAttribute('readonly', 'readonly');
            transferTypeDropdown.setAttribute('disabled', 'disabled');
        }
    });
});
const checkbox = document.getElementById('opening_balancechechboc');
const openingBalanceInput = document.getElementById('opening_balance');
const transferTypeSelect = document.getElementById('transfer_type');
const balanceTypeInput = document.getElementById('balance_type');

// Add event listener to the checkbox
checkbox.addEventListener('change', function() {
    if (this.checked) {
        // If checkbox is checked, enable fields and set default values
        openingBalanceInput.value = '0';
        transferTypeSelect.disabled = false;
        transferTypeSelect.value = '';
        balanceTypeInput.value = '';
    } else {
        // If checkbox is unchecked, disable fields and clear values
        openingBalanceInput.value = '0';
        transferTypeSelect.disabled = true;
        transferTypeSelect.value = '';
        balanceTypeInput.value = '';
    }
});
document.addEventListener('DOMContentLoaded', function() {
    const transferTypeDropdown = document.getElementById('transfer_type');
    const balanceTypeInput = document.getElementById('balance_type');

    transferTypeDropdown.addEventListener('change', function() {
        const selectedOption = transferTypeDropdown.value;
        if (selectedOption === 'receivable') {
            balanceTypeInput.value = 'Debit Amount';
        } else if (selectedOption === 'payable') {
            balanceTypeInput.value = 'Credit Amount';
        }
    });
});

function bankprofiledelete() {
    swal(
        'Warning!',
        'This bank profile cannot be deleted, Because its balance is not zero!',
        'warning'
    )
}
//-=--------------------------------Add Email Validations----------------------------------------------------------
// Function to validate email format for add data
function validateEmail(email) {
    // Regular expression for email format validation
    var emailRegex = /^[^\s@]{2,}@([^\s@]{2,}\.)+[^\s@]{2,}$/;
    return emailRegex.test(email);
}
// Event listener for input change
document.getElementById('addbankprofile_email').addEventListener('input', function(event) {
    var email = event.target.value;
    var errorMessage = '';

    // Check if email is empty
    /* if (email.trim() === '') {
        errorMessage = 'Email address is required.';
    }
    // Check if email format is invalid
    else */
    if (email !== '') {
        if (!validateEmail(email)) {
            errorMessage =
                'Invalid email format. Email should contain at least 2 characters before and after "@" and ".".';
        }
    }

    // Update error message
    document.getElementById('email_message').textContent = errorMessage;
});
//-=--------------------------------Update Email Validations----------------------------------------------------------
// Function to validate email format for update data
function editvalidateEmail(email) {
    // Regular expression for email format validation
    var emailRegex = /^[^\s@]{2,}@([^\s@]{2,}\.)+[^\s@]{2,}$/;
    return emailRegex.test(email);
}
// Event listener for input change
document.getElementById('email').addEventListener('input', function(event) {
    var email = event.target.value;
    var errorMessage = '';

    // Check if email is empty
    /* if (email.trim() === '') {
        errorMessage = 'Email address is required.';
    }
    // Check if email format is invalid
    else */
    if (email !== '') {
        if (!validateEmail(email)) {
            errorMessage =
                'Invalid email format. Email should contain at least 2 characters before and after "@" and ".".';
        }
    }

    // Update error message
    document.getElementById('editemail_message').textContent = errorMessage;
});
//---------------------------Dynamic Dropdowns------------------------------------------------------------------------------
$(document).ready(function() {
    $('.branch-dd').on('change', function() {
        var id = this.value;
        $(".store-dd").html('');
        $.ajax({
            url: "{{url('fetchbranchessalesstores')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('.store-dd').html('<option value="">Select Store</option>');
                $.each(result.stores, function(key, value) {
                    $(".store-dd").append('<option value="' + value
                        .id + '">' + value.name + '</option>');
                });
            }
        });
    });

});
//-----------------------------------Input field validation------------------------------------------
function filterInput(event) {
    const input = event.target;
    const value = input.value;
    // Regular expression to allow only letters and symbols
    const regex = /^[a-zA-Z\s\.\,\-\!\@\#\$\%\^\&\*\(\)\_\+\=\[\]\{\}\;\:\'\"\\\/\?\>\<\~\`\|]*$/;
    if (!regex.test(value)) {
        input.value = value.slice(0, -1); // Remove the last character if it doesn't match the regex
    }
}
//------------------------------------Amount Validation------------------------------------------------------------
// Limit the number of digits before and after the decimal point
function restrictDecimalPlaces(inputElement, maxDigitsBeforeDecimal, maxDigitsAfterDecimal) {
    const value = inputElement.value;

    // Check if the value contains more than the maximum allowed digits before the decimal point
    const decimalPointIndex = value.indexOf('.');
    if (decimalPointIndex !== -1) {
        const digitsBeforeDecimal = value.substring(0, decimalPointIndex);
        if (digitsBeforeDecimal.length > maxDigitsBeforeDecimal) {
            // Truncate the value to allow only the maximum allowed digits before the decimal point
            inputElement.value = value.substring(0, maxDigitsBeforeDecimal) + value.substring(decimalPointIndex);
        }
    } else {
        // Check if the value contains more than the maximum allowed digits
        if (value.length > maxDigitsBeforeDecimal) {
            // Truncate the value to allow only the maximum allowed digits before the decimal point
            inputElement.value = value.substring(0, maxDigitsBeforeDecimal);
        }
    }

    // Check if the value contains more than the maximum allowed digits after the decimal point
    if (decimalPointIndex !== -1) {
        const decimalPlaces = value.substring(decimalPointIndex + 1);
        if (decimalPlaces.length > maxDigitsAfterDecimal) {
            // Truncate the value to allow only the maximum allowed digits after the decimal point
            inputElement.value = value.substring(0, decimalPointIndex + maxDigitsAfterDecimal + 1);
        }
    }
}

function handleInput(input) {
    // Check if the input is empty or contains only whitespace
    if (input.value.trim() === '') {
        input.value = '0';
    }

    // Check if the input value is '0' and select the text
    if (input.value === '0') {
        input.select();
    }
}

function handleInputChange(element) {
    // Remove all non-digit characters
    element.value = element.value.replace(/[^\d.]/g, '');

    // Remove leading zero if present
    if (element.value.length > 1 && element.value.startsWith('0')) {
        element.value = element.value.substring(1);
    }
}
$(document).ready(function() {
    function toggleFBRFields() {
        if ($('input[name="fbr_status"]:checked').val() === "Yes") {
            $('#addntn, #addsales_tax').prop('disabled', false).attr('required', true);
        } else {
            $('#addntn, #addsales_tax').prop('disabled', true).removeAttr('required');
        }
    }

    // Bind change event
    $('input[name="fbr_status"]').on('change', toggleFBRFields);

    // Trigger on page load
    toggleFBRFields();
});
$(document).ready(function() {
    function toggleFields() {
        // Check if 'fbr_status_yes' is checked
        if ($('#fbr_status_yes').is(':checked')) {
            $('#ntn, #sales_tax').prop('disabled', false).prop('required', true);
        } else {
            // If radio is unchecked, check if fields contain 'dafa'
            if ($('#ntn').val() === 'dafa' || $('#sales_tax').val() === 'dafa') {
                $('#ntn, #sales_tax').prop('disabled', false).prop('required', true);
            } else {
                // Disable and clear the fields if 'dafa' is not present
                $('#ntn, #sales_tax').prop('disabled', true).prop('required', false).val('');
            }
        }
    }

    // Call function on page load in case an option is pre-selected
    toggleFields();

    // Attach event listener to radio buttons
    $('input[name="fbr_status"]').on('change', toggleFields);
});
</script>
@endsection