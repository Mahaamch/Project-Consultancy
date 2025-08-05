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
            <h4 class="page-title">Expense Account</h4>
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
                    <a href="#">Expense Account</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" data-toggle="modal"
                                data-target="#addexpendituremodal" id="expendituer" onclick="">

                                Add Expense Account
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive mt-2" id="show_all_expenseaccounts">
                            <h6 class="text-center text-secondary">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Add Expense Account Modal -->
<div class="modal fade bd-example-modal-lg" id="addexpendituremodal" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Expenditure</h5>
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
                            <label for="phone">Business Account Name &nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" name="bussiness_name"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6" id="div_cust_name">
                            <label for="emp_name">Student/Contact Person Name &nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" autofocus name="name"
                                class="form-control form-control-sm" id="customer_name" required>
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

                        <div class="col-md-6">
                            <label for="email">E-mail</label>
                            <input type="email" maxlength="50" name="email" class="form-control form-control-sm"
                                id="addexpenseaccount_email">
                            <span id="email_message" style="color:#FF0000"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="email">Registration Date</label>
                            <input type="date" name="reg_date" class="form-control form-control-sm" value="{{$mytime}}">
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
                                <label for="" class="mr-1">Yes</label> <input value="Yes" type="radio" name="fbr_status"
                                    max="11" class="mr-2" placeholder="Filer/Non Filer">
                                <label for="" class="mr-1">No</label> <input value="No" checked type="radio" name="fbr_status"
                                    max="11" class="mr-2" placeholder="Filer/Non Filer">
                            </div>
                        </div>
                        <div class="col-md-6" id="">
                            <label for="contact">NTN #&nbsp;</label>
                            <input type="text" maxlength="14" name="ntn" id="addntn" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="email">Sales Tax Number</label>
                            <input type="text" maxlength="20" name="sales_tax" id="addsales_tax" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-12" id="">
                            <label for="contact">Reference Remarks&nbsp;</label>
                            <textarea name="ref_note" maxlength="50" id="" cols="5" rows="5"
                                class="form-control form-control-sm"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="add_exp_btn">Add Expenditure</button>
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
                <h5 class="modal-title" id="exampleModalLongTitle">Expenditure's Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    
                    <tr>
                        <th>Business Account Name</th>
                        <td id="show_bussiness_name">
                        <th>Registration Date</th>
                        <td id="show_reg_date">
                    </tr>
                    <tr>
                        <th>Student/Contact Person Name</th>
                        <td id="show_cust_name"></td>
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
                        <th>ptcl 1</th>
                        <td id="show_ptcl_no1"></td>
                        <th>ptcl 2</th>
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
                        <th>FBR Status</th>
                        <td id="show_fbr_status">


                    <tr>

                        <th>NTN</th>
                        <td id="show_ntn">
                        <th>Reference Note</th>
                        <td id="show_ref_note">

                    </tr>
                    <tr>

                        <th>Address</th>
                        <td id="show_address"></td>
                        <th></th>
                        <td></td>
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
                <h5 class="modal-title" id="exampleModalLabel">Update Expense Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>

                <form method="POST" id="edit_form">
                    @csrf

                    <div class="row">

                      
                        <input type="hidden" name="expenditure_id" id="expenditure_id">
                        <div class="col-md-6">
                            <label for="phone">Business Account Name&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" name="bussiness_name" id="bussiness_name"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6" id="div_cust_name">
                            <label for="emp_name">Student/Contact Person Name &nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" maxlength="100" autofocus name="name"
                                class="form-control form-control-sm" id="editcust_name" required>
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
                                <label for="" class="mr-1">Yes</label> <input type="radio" name="fbr_status" value="Yes"
                                    max="11" class="mr-2" placeholder="Filer/Non Filer" id="fbr_status_yes">
                                <label for="" class="mr-1">No</label> <input type="radio" name="fbr_status" value="No"
                                    max="11" class="mr-2" placeholder="Filer/Non Filer" id="fbr_status_no">
                            </div>
                        </div>
                        <div class="col-md-6" id="">
                            <label for="contact">NTN #&nbsp;</label>
                            <input type="text" maxlength="14" name="ntn"  class="form-control form-control-sm" id="ntn">
                        </div>
                        <div class="col-md-6">
                            <label for="email">Sales Tax Number</label>
                            <input type="text" maxlength="20" name="sales_tax"  class="form-control form-control-sm"
                                id="sales_tax">
                        </div>
                        <div class="col-md-12" id="">
                            <label for="contact">Reference Remarks&nbsp;</label>
                            <textarea name="ref_note" maxlength="50" id="ref_note" cols="5" rows="5"
                                class="form-control form-control-sm"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-primary" id="edit_exp_btn">Update Expenditure</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
/* Fetch expenditures */
fetchexpenditures();

function fetchexpenditures() {
    var branch_id = $('#filterbranch_id').val();
    $.ajax({
        url: "{{route('expenditures.fetchexpenditures')}}",
        method: 'get',
        data: {
            branch_id: branch_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#show_all_expenseaccounts').html(res);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false, // Disable sorting
            });
        }
    })
}

//Add Expenditure
$(document).ready(function() {
    $("#addform").on("submit", function(e) {
        e.preventDefault();
        $('#add_exp_btn').prop('disabled', true);
        var data = new FormData(this);
        // Validate email format
        if ($('#addexpenseaccount_email').val() && !validateEmail($('#addexpenseaccount_email')
                .val())) {
            $('#email_message').html('Invalid email format. Please enter a valid email address.');
            $('#add_exp_btn').attr('disabled', false);
            return; // Stop form submission if email format is invalid
        }
        $.ajax({
            type: "POST",
            url: "{{route('expenditures.store')}}",
            data: data,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 201) {
                    swal(
                        'Warning',
                        'Business account name already exist in this branch...!',
                        'warning'
                    )

                    $('#add_exp_btn').prop('disabled', false);
                } else if (response.status === 204) {
                    swal(
                        'Warning!',
                        'Contact already exist!',
                        'warning'
                    )
                    $("#add_exp_btn").prop('disabled', false);
                } else if (response.status === 202) {
                    swal(
                        'Warning!',
                        'CNIC already exist!',
                        'warning'
                    )
                    $("#add_exp_btn").prop('disabled', false);
                } else if (response.status === 203) {
                    swal(
                        'Warning!',
                        'Email already exist!',
                        'warning'
                    )
                    $("#add_exp_btn").prop('disabled', false);
                } else if (response.status === 211) {
                    swal(
                        'Warning!',
                        'NTN and Sales Tax number cannot be same!',
                        'warning'
                    )
                    $("#add_exp_btn").prop('disabled', false);
                }
                else if (response.status === 219) {
                    swal(
                        'Warning!',
                        'NTN Already exists!',
                        'warning'
                    )
                    $("#add_exp_btn").prop('disabled', false);
                }
                else if (response.status === 220) {
                    swal(
                        'Warning!',
                        'Sales Tax number already exists!',
                        'warning'
                    )
                    $("#add_exp_btn").prop('disabled', false);
                }
                else if (response.status === 200) {
                    $("#addexpendituremodal").modal('hide');
                    $('#addform')[0].reset();
                    swal(
                        'Success',
                        'Expense Account has been added successfully',
                        'success'
                    )
                    $('#add_exp_btn').prop('disabled', false);
                    fetchexpenditures();
                    $("#branch_id").val('').trigger('change');
                    $("#store_id").val('').trigger('change');
                }


            },
            error: function(error) {
                console.log(error)
                alert('Something went wrong, Please contact to development team');
                $('#add_exp_btn').prop('disabled', false);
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
        url: "{{route('expenditures.show')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            if (res.expenditure.branch_id) {
                $("#show_branch").html(res.branch.bran_name);
            } else {
                $("#show_branch").html('--');
            }
            if (res.expenditure.store_id) {
                $("#show_store").html(res.store.name);
            } else {
                $("#show_store").html('--');
            }
            $("#show_cust_name").html(res.expenditure.expd_title ?? 'Nill');
            $("#show_email").html(res.expenditure.expd_email ?? 'Nill');
            $("#show_contact").html(res.expenditure.expd_contact ?? 'Nill');
            $("#show_shortname").html(res.expenditure.expd_short_name ?? 'Nill');
            $("#show_tehsile").html(res.expenditure.expd_tehsile ?? 'Nill');
            $("#show_district").html(res.expenditure.expd_district ?? 'Nill');
            $("#show_sales_tax").html(res.expenditure.expd_sales_tax ?? 'Nill');
            $("#show_sec_contact").html(res.expenditure.expd_sec_contact ?? 'Nill');
            $("#show_cnic").html(res.expenditure.expd_cnic ?? 'Nill');
            $("#show_address").html(res.expenditure.expd_address ?? 'Nill');
            $("#show_bussiness_name").html(res.expenditure.expd_bussiness_name ?? 'Nill');
            $("#show_ptcl_no1").html(res.expenditure.expd_ptcl_no1 ?? 'Nill');
            $("#show_ptcl_no2").html(res.expenditure.expd_ptcl_no2 ?? 'Nill');
            $("#show_reg_date").html(res.expenditure.expd_reg_date ?? 'Nill');
            $("#show_ntn").html(res.expenditure.expd_ntn ?? 'Nill');
            $("#show_fbr_status").html(res.expenditure.expd_fbr_status ?? 'Nill');
            $("#show_ref_note").html(res.expenditure.expd_ref_note ?? 'Nill');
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
        url: "{{route('expenditures.edit')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#editcust_name").val(res.expenditure.expd_title);
            $("#address").val(res.expenditure.expd_address);
            $("#contact").val(res.expenditure.expd_contact);
            $("#short_name").val(res.expenditure.expd_short_name);
            $("#bussiness_name").val(res.expenditure.expd_bussiness_name);
            $("#tehsile").val(res.expenditure.expd_tehsile);
            $("#district").val(res.expenditure.expd_district);
            $("#sales_tax").val(res.expenditure.expd_sales_tax);
            $("#sec_contact").val(res.expenditure.expd_sec_contact);
            $("#ptcl_no1").val(res.expenditure.expd_ptcl_no1);
            $("#ptcl_no2").val(res.expenditure.expd_ptcl_no2);
            $("#reg_date").val(res.expenditure.expd_reg_date);
            if (res.expenditure.expd_fbr_status == "Yes") {
                $("#fbr_status_yes").prop("checked", true);
            } else if (res.expenditure.expd_fbr_status == "No") {
                $("#fbr_status_no").prop("checked", true);
            }



            $("#ntn").val(res.expenditure.expd_ntn);
            $("#ref_note").val(res.expenditure.expd_ref_note);
            $("#cnic").val(res.expenditure.expd_cnic);
            $("#email").val(res.expenditure.expd_email);
            $('#expenditure_id').val(res.expenditure.id);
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
    $('#edit_exp_btn').attr('disabled', true);
    e.preventDefault();
    const fd = new FormData(this);
    // Validate email format
    if ($('#email').val() && !editvalidateEmail($('#email').val())) {
        $('#editemail_message').html('Invalid email format. Please enter a valid email address.');
        $('#edit_exp_btn').attr('disabled', false);
        return; // Stop form submission if email format is invalid
    }
    $.ajax({
        method: 'post',
        url: "{{route('expenditures.update')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Expense Account has been Updated successfully',
                    'success'
                )
                fetchexpenditures();
                $('#editmodal').modal('hide');
                $('#edit_exp_btn').attr('disabled', false);
            } else if (res.status === 201) {
                swal(
                    'Warning',
                    'Business account name already exist in this branch...!',
                    'warning'
                )
                $('#edit_exp_btn').text('Update');
                $('#edit_exp_btn').prop('disabled', false);
            } else if (res.status === 203) {
                swal(
                    'Warning!',
                    'Email already exist!',
                    'warning'
                )
                $("#edit_exp_btn").prop('disabled', false);
            } else if (res.status === 204) {
                swal(
                    'Warning!',
                    'Contact already exist!',
                    'warning'
                )
                $("#edit_exp_btn").prop('disabled', false);
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'CNIC already exist!',
                    'warning'
                )
                $("#edit_exp_btn").prop('disabled', false);
            }
            else if (res.status === 211) {
                    swal(
                        'Warning!',
                        'NTN and Sales Tax number cannot be same!',
                        'warning'
                    )
                    $("#edit_exp_btn").prop('disabled', false);
                }
                else if (res.status === 219) {
                    swal(
                        'Warning!',
                        'NTN Already exists!',
                        'warning'
                    )
                    $("#edit_exp_btn").prop('disabled', false);
                }
                else if (res.status === 220) {
                    swal(
                        'Warning!',
                        'Sales Tax number already exists!',
                        'warning'
                    )
                    $("#edit_exp_btn").prop('disabled', false);
                }

        },
        error: function(error) {
            console.log(error)
            alert('Somthing went wrong, Please contact to development team!');
            $("#edit_exp_btn").prop('disabled', false);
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
                method: 'get',
                url: "{{route('expenditures.delete')}}",
                data: {
                    id: id,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        swal(
                            'Deleted!',
                            'Expense Account has been deleted successfully.',
                            'success'
                        )
                        fetchexpenditures();
                    }
                }


            })
        }
    })
})


//exp_de_active
$(document).on('click', '.exp_de_active', function(e) {

    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'post',
        url: "{{route('exp_de_active')}}",
        data: {
            id: id,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Expense De Active Successfully',
                    'success'
                )
                fetchexpenditures();
            }
        }
    });
});

//exp active
$(document).on('click', '.exp_active', function(e) {

    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'post',
        url: "{{route('exp_active')}}",
        data: {
            id: id,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            if (res.status === 200) {
                swal(
                    'Updated!',
                    'Expense Active Successfully',
                    'success'
                )
                fetchexpenditures();
            }
        }
    });
});


function expendituestatusupdate() {
    swal(
        'Warning!',
        'You have not permission to update status of this account.',
        'warning'
    )
}

function updaterecord() {
    swal(
        'Warning!',
        'You have not permission to update this account.',
        'warning'
    )
}

function deleterecord() {
    swal(
        'Warning!',
        'You have not permission to delete this account.',
        'warning'
    )
}

function expenseaccountdelete() {
    swal(
        'Warning!',
        'This expense account cannot be deleted, Because its balance is not zero!',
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
document.getElementById('addexpenseaccount_email').addEventListener('input', function(event) {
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
$(document).ready(function () {
    function toggleFields() {
        var fbrYes = $('#fbr_status_yes').is(':checked');
        var ntnVal = $('#ntn').val();
        var salesTaxVal = $('#sales_tax').val();

        if (fbrYes) {
            // If "Yes" is selected, enable and make required
            $('#ntn, #sales_tax').prop('disabled', false).prop('readonly', false).prop('required', true);
        } else {
            // If "No" is selected
            if (ntnVal === 'dafa' || salesTaxVal === 'dafa') {
                // If value is "dafa", enable and make required
                $('#ntn, #sales_tax').prop('disabled', false).prop('readonly', false).prop('required', true);
            } else {
                // Otherwise disable, make not required, and clear values
                $('#ntn, #sales_tax')
                    .prop('disabled', true)
                    .prop('readonly', true)
                    .prop('required', false);
                // Optional: clear values
                // .val('');
            }
        }
    }

    // Initial call
    toggleFields();

    // Trigger on change
    $('input[name="fbr_status"]').on('change', toggleFields);
});


</script>
@endsection