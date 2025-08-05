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

<style>
.progress-ring {
    width: 120px;
    /* Adjust the width to increase the size */
    height: 120px;
    /* Adjust the height to increase the size */
    position: relative;
}

.progress-circle {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 8px solid rgba(0, 0, 0, 0.1);
    border-top-color: #333;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

.bold-text {
    font-weight: bold;

}

.equal-box {
    min-width: 300px;
    /* Adjust width as per your design */
    text-align: right;
}

/* Remove hover effect for the buttons */
.btn-no-hover {
    background-color: #00BFFF;
    /* You can adjust the background color */
    color: white;
    /* Text color */
}

.btn-no-hover:hover {
    background-color: #00BFFF;
    /* Same color as normal state */
    color: white;
    /* Same text color as normal state */
}

.label-column {
    width: 70%;
    /* Adjust width based on your layout */
    text-align: right;
    padding-right: 10px;
}

.amount-column {
    width: 30%;
    /* Adjust width based on your layout */
    text-align: right;
}
</style>

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Daily Main Cash Book</h4>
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
                    <a href="#">Daily Main Cash Book</a>
                </li>
            </ul>
        </div>
        <div class="container-fluid">
            <div id="progressBar" style="display: none;">
                <div class="d-flex justify-content-center align-items-center"
                    style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5); z-index: 9999;">
                    <div class="progress-ring">
                        <div class="progress-circle"></div>
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="col-md-12">


                    <div class="card card-outline border-right border-bottom" style="border-top: 3px solid #00BFFF">
                        <div class="card-body pl-0 pr-0">
                            @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' ||
                            Auth::user()->role === 'Manager')
                            <div class="col-md-3" style="display: none;">
                                <label for="">Branch</label>
                                <select class="form-control form-control-sm branch-dd"
                                    onchange="fetchdailycashreport();fetchdailycashdebitreport();fetchdailycashwithoutbranchreport();fetchdailycashdebitwithoutreport();"
                                    id="branch_id" style="display: none;">
                                    <option value="">Please select</option>
                                    @foreach($branches as $list)
                                    <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div class="row ml-1 mr-1">
                                <div class="col-md-3">
                                    <label for="">Date</label>
                                    <input type="date" value="{{$mytime}}" id="from"
                                        class="form-control form-control-sm"
                                        onchange="fetchdailycashreport();fetchdailycashdebitreport();fetchdailycashwithoutbranchreport();fetchdailycashdebitwithoutreport();fetchdailycashtransferamountreport();">
                                </div>
                                <div class="col-md-9 d-flex justify-content-end">
                                    <button data-toggle="modal" data-target="#addjvpayment"
                                        class="btn btn-sm btn-primary btn-round mt-4 p-1 flex-grow-1 mx-1 text-center equal-btn btn-no-hover">
                                        JV Payment
                                    </button>
                                    <button data-toggle="modal" data-target="#addbankreceivedmodal"
                                        class="btn btn-sm btn-primary btn-round mt-4 p-1 flex-grow-1 mx-1 text-center equal-btn btn-no-hover">
                                        Bank Received
                                    </button>
                                    <button data-toggle="modal" data-target="#addbankpaidmodal"
                                        class="btn btn-sm btn-primary btn-round mt-4 p-1 flex-grow-1 mx-1 text-center equal-btn btn-no-hover">
                                        Bank Paid
                                    </button>
                                    <button data-toggle="modal" data-target="#addcashreceivepayment"
                                        class="btn btn-sm btn-primary btn-round mt-4 p-1 flex-grow-1 mx-1 text-center equal-btn btn-no-hover">
                                        Cash Received
                                    </button>
                                    <button data-toggle="modal" data-target="#addcashpaidpayment"
                                        class="btn btn-sm btn-primary btn-round mt-4 p-1 flex-grow-1 mx-1 text-center equal-btn btn-no-hover">
                                        Cash Paid
                                    </button>
                                </div>
                            </div>

                            <br>


                            <div id="myDiv">

                                <div class="row ml-1 mr-1">

                                    <div class="col-md-12">
                                        <div style="border: 2px solid black; padding: 1px;">
                                            <center>
                                                <b>Main Head Office</b>
                                            </center>
                                        </div>

                                    </div>
                                    <div class="col-md-12">
                                        <br>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="table-responsive mt-2" id="show_all_dailycashwithoutreport">
                                            <h6 class="text-center text-secondary">Loading...</h6>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="table-responsive mt-2" id="show_all_debitdailycashwithoutreport">
                                            <h6 class="text-center text-secondary">Loading...</h6>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <br>
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Total Cash Received:</strong>
                                        <span class="amount-column" id="totalcashreceived">0</span>
                                    </div>


                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Total Cash Paid:</strong>
                                        <span class="amount-column" id="totalcashpaid"></span>
                                        <!-- No amount here -->
                                    </div>

                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Total Online | Bank Received:</strong>
                                        <span class="amount-column" id="totalbankreceived">0</span>
                                    </div>


                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Total Online | Bank Paid:</strong>
                                        <span class="amount-column" id="totalbankpaid"></span>
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Total JV Received:</strong>
                                        <span class="amount-column" id="totaljvreceived">0</span>
                                    </div>


                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Total JV Paid:</strong>
                                        <span class="amount-column" id="totaljvpaid"></span>
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Grand Total Received:</strong>
                                        <span class="amount-column" id="grandtotalreceived">0</span>
                                    </div>


                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Grand Total Paid:</strong>
                                        <span class="amount-column" id="grandtotalpaid"></span>
                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Total Cash In
                                            Hand:</strong>
                                        <span class="amount-column" id="totalcashinhand"></span>

                                    </div>
                                    <div class="col-md-12">
                                        <br>
                                    </div>
                                    <div class="col-md-12 ">
                                        <div style="border: 2px solid black; padding: 1px;">
                                            <center>
                                                <b>Transferred Cash</b>
                                            </center>
                                        </div>

                                    </div>
                                    <div class="col-md-12">
                                        <br>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="table-responsive mt-2" id="show_all_transferpayment">
                                            <h6 class="text-center text-secondary">Loading...</h6>
                                        </div>
                                    </div>

                                    <div class="col-md-6"></div>
                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Received Cash:</strong>
                                        <span class="amount-column" id="receivedcashamount"></span>

                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Transferred Cash:</strong>
                                        <span class="amount-column" id="transferredcashamount"></span>

                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6 d-flex">
                                        <strong class="label-column">Closing Cash In
                                            Hand:</strong>
                                        <span class="amount-column" id="closingcashinhand"></span>

                                    </div>


                                    <div class="col-md-12">
                                        <br>
                                    </div>
                                    <div class="col-md-12">
                                        <div style="border: 2px solid black; padding: 1px;">
                                            <center>
                                                <b> All Branches </b>
                                            </center>
                                        </div>

                                    </div>
                                    <div class="col-md-12">
                                        <br>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="table-responsive mt-2" id="show_all_dailycashreport">
                                            <h6 class="text-center text-secondary">Loading...</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="table-responsive mt-2" id="show_all_dailycashdebitreport">
                                            <h6 class="text-center text-secondary">Loading...</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <br>
                                    </div>



                                </div>


                            </div>
                            <div id="footer"></div>


                        </div>
                    </div><!-- /.card -->
                </div>

            </div>
            <!-- /.row -->
        </div>
    </div>
</div>
<!--Add Cash received Modal -->
<div class="modal fade" id="addcashreceivepayment" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="area_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Cash Received</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                    onclick="resetcashreceived()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <form id="add_cashreceive_form">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <label for="">Date &nbsp;<span class="text-danger">*</span></label>
                            <input type="date" name="date" value="{{$mytime}}" max="{{$mytime}}"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-12">
                            <label for="">Business Account Name &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select name="cred_user_id" id="cred_user_id" required
                                class="form-control form-control-sm modalsearch-dropdown" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($cashusers as $list)
                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="transaction_type" value="Cash Received">
                        <input type="hidden" name="cashpayment_type" value="Cash Received">
                        <input type="hidden" name="cashpaymentinstrumentnumber" value="Cash Received">
                        <input type="hidden" name="cashbank" value="Cash Received">
                        <input type="hidden" name="branchcode" value="Cash Received">
                        <input type="hidden" name="branch_id" id="cashreceivedbranchid">
                        <input type="hidden" name="credit_role" id="credit_role">
                        <input type="hidden" name="credit_id" id="credit_id">
                        <input type="hidden" name="cashdebiter_id" value="1">
                        <input type="hidden" name="cashdebiter_role" value="Cash Account">

                        <div class="col-md-12">
                            <label for="">Amount <span class="text-danger">*</span></label>
                            <input type="text" name="amount" class="bold-text"
                                style="font-size:18px;width:100%;height:30px" required maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-12">
                            <label for="">Description </label>
                            <textarea class="form-control form-control-sm" maxlength="255" col="3" rows="3"
                                name="description"></textarea>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <br>
                                <button type="submit" class="btn btn-sm btn-success"
                                    id="paymentreceivedbtn">Save</button>
                            </center>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Add Cash paid Modal -->
<div class="modal fade" id="addcashpaidpayment" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="area_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Cash Paid</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="resetcashpaid()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <form id="add_cashpaid_form">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <label for="">Date &nbsp;<span class="text-danger">*</span></label>
                            <input type="date" name="date" value="{{$mytime}}" max="{{$mytime}}"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-12">
                            <label for="">Business Account Name &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select name="deb_user_id" id="deb_user_id" required
                                class="form-control form-control-sm modalsearch-dropdown" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($cashusers as $list)
                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="transaction_type" value="Cash Paid">
                        <input type="hidden" name="cashpayment_type" value="Cash Paid">
                        <input type="hidden" name="cashpaymentinstrumentnumber" value="Cash Paid">
                        <input type="hidden" name="cashbank" value="Cash Paid">
                        <input type="hidden" name="branchcode" value="Cash Paid">
                        <input type="hidden" name="branch_id" id="cashpaidbranchid">
                        <input type="hidden" name="debiter_role" id="debiter_role">
                        <input type="hidden" name="debiter_id" id="debiter_id">
                        <input type="hidden" name="cashcredit_id" value="1">
                        <input type="hidden" name="cashcredit_role" value="Cash Account">

                        <div class="col-md-12">
                            <label for="">Amount <span class="text-danger">*</span></label>
                            <input type="text" name="amount" class="bold-text"
                                style="font-size:18px;width:100%;height:30px" required maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-12">
                            <label for="">Description </label>
                            <textarea class="form-control form-control-sm" maxlength="255" col="3" rows="3"
                                name="description"></textarea>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <br>
                                <button type="submit" class="btn btn-sm btn-success" id="paymentpaidbtn">Save</button>
                            </center>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Add JV Modal -->
<div class="modal fade" id="addjvpayment" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="area_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">JV Payment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="resetjv()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <form id="add_jv_form">
                    @csrf
                    <div class="row">

                        <div class="col-md-12">
                            <label for="">Date &nbsp;<span class="text-danger">*</span></label>
                            <input type="date" name="date" value="{{$mytime}}" max="{{$mytime}}"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-12">
                            <label for="">Business Account Name | Debiter &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select name="deb_user_id" id="jvdeb_user_id" required
                                class="form-control form-control-sm modalsearch-dropdown" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($users as $list)
                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label for="">Business Account Name | Crediter &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select name="cred_user_id" id="jvcred_user_id" required
                                class="form-control form-control-sm modalsearch-dropdown" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($users as $list)
                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="transaction_type" value="JV">
                        <input type="hidden" name="cashpayment_type" value="JV">
                        <input type="hidden" name="cashpaymentinstrumentnumber" value="JV">
                        <input type="hidden" name="cashbank" value="JV">
                        <input type="hidden" name="branchcode" value="JV">
                        <input type="hidden" name="branch_id" id="jvbranchid">
                        <input type="hidden" name="credit_role" id="jvcredit_role">
                        <input type="hidden" name="credit_id" id="jvcredit_id">
                        <input type="hidden" name="debiter_role" id="jvdebiter_role">
                        <input type="hidden" name="debiter_id" id="jvdebiter_id">
                        <div class="col-md-12">
                            <label for="">Amount <span class="text-danger">*</span></label>
                            <input type="text" name="amount" class="bold-text"
                                style="font-size:18px;width:100%;height:30px" required maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-12">
                            <label for="">Description </label>
                            <textarea class="form-control form-control-sm" maxlength="255" col="3" rows="3"
                                name="description"></textarea>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <br>
                                <button type="submit" class="btn btn-sm btn-success" id="jvbtn">Save</button>
                            </center>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Add Bank received Modal -->
<div class="modal fade" id="addbankreceivedmodal" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="area_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Bank Received</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                    onclick="resetbankreceived()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <form id="add_bankreceive_form">
                    @csrf
                    <input type="hidden" name="transaction_type" value="Bank Received">
                    <input type="hidden" name="cashpayment_type" value="Bank Received">
                    <input type="hidden" name="cashpaymentinstrumentnumber" value="Bank Received">
                    <input type="hidden" name="cashbank" value="Bank Received">
                    <input type="hidden" name="branchcode" value="Bank Received">
                    <input type="hidden" name="branch_id" id="bankreceivedbranchid">

                    <div class="row">
                        <div class="col-md-12">
                            <label for="">Date &nbsp;<span class="text-danger">*</span></label>
                            <input type="date" name="date" value="{{$mytime}}" max="{{$mytime}}"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-12">
                            <label for="">Business Account Name | Debiter &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select name="deb_user_id" id="bankreceiveddeb_user_id" required
                                class="form-control form-control-sm modalsearch-dropdown" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($bankusers as $list)
                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="cashdebiter_id" id="bankreceiveddebiter_id">
                        <input type="hidden" name="cashdebiter_role" id="bankreceiveddebiter_role">


                        <div class="col-md-12">
                            <label for="">Business Account Name | Crediter &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select name="cred_user_id" id="bankreceivedcred_user_id" required
                                class="form-control form-control-sm modalsearch-dropdown" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($users as $list)
                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                @endforeach
                            </select>
                        </div>

                        <input type="hidden" name="credit_role" id="bankreceivedcredit_role">
                        <input type="hidden" name="credit_id" id="bankreceivedcredit_id">

                        <div class="col-md-12">
                            <label for="">Amount <span class="text-danger">*</span></label>
                            <input type="text" name="amount" class="bold-text"
                                style="font-size:18px;width:100%;height:30px" required maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-12">
                            <label for="">Description </label>
                            <textarea class="form-control form-control-sm" maxlength="255" col="3" rows="3"
                                name="description"></textarea>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <br>
                                <button type="submit" class="btn btn-sm btn-success" id="bankreceivedbtn">Save</button>
                            </center>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Add Bank paid Modal -->
<div class="modal fade" id="addbankpaidmodal" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="area_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Bank Paid</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="resetbankpaid()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <form id="add_bankpaid_form">
                    @csrf
                    <div class="row">
                        <input type="hidden" name="transaction_type" value="Bank Paid">
                        <input type="hidden" name="cashpayment_type" value="Bank Paid">
                        <input type="hidden" name="cashpaymentinstrumentnumber" value="Bank Paid">
                        <input type="hidden" name="cashbank" value="Bank Paid">
                        <input type="hidden" name="branchcode" value="Bank Paid">
                        <input type="hidden" name="branch_id" id="bankpaidbranchid">
                        <div class="col-md-12">
                            <label for="">Date &nbsp;<span class="text-danger">*</span></label>
                            <input type="date" name="date" value="{{$mytime}}" max="{{$mytime}}"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-12">
                            <label for="">Business Account Name | Debiter&nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select name="deb_user_id" id="bankpaiddeb_user_id" required
                                class="form-control form-control-sm modalsearch-dropdown" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($users as $list)
                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="debiter_role" id="bankpaiddebiter_role">
                        <input type="hidden" name="debiter_id" id="bankpaiddebiter_id">
                        <div class="col-md-12">
                            <label for="">Business Account Name | Crediter &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <select name="cred_user_id" id="bankpaidcred_user_id" required
                                class="form-control form-control-sm modalsearch-dropdown" style="width:100%">
                                <option value="">Please select</option>
                                @foreach($bankusers as $list)
                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="cashpaidcrediter_id" id="bankpaidcred_id">
                        <input type="hidden" name="cashpaidcrediter_role" id="bankpaidcred_role">

                        <div class="col-md-12">
                            <label for="">Amount <span class="text-danger">*</span></label>
                            <input type="text" name="amount" class="bold-text"
                                style="font-size:18px;width:100%;height:30px" required maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-12">
                            <label for="">Description </label>
                            <textarea class="form-control form-control-sm" maxlength="255" col="3" rows="3"
                                name="description"></textarea>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <br>
                                <button type="submit" class="btn btn-sm btn-success" id="bankpaidbtn">Save</button>
                            </center>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@section('Scripts')
<script>
fetchdailycashreport();

function fetchdailycashreport() {

    var from = $('#from').val();
    var branch_id = $('#branch_id').val();
    $.ajax({
        url: 'fetchdailycashreport',
        method: 'get',
        data: {
            from: from,
            branch_id: branch_id,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {

            $('#show_all_dailycashreport').html(res.output);


            // Updates elements with data from the response
            // Total cash
            $('#totalcashreceived').html(res.totalcashreceived);
            $('#totalcashpaid').html(res.totalcashpaid);

            // Total Banks
            $('#totalbankreceived').html(res.banktotalcashreceived);
            $('#totalbankpaid').html(res.banktotalcashpaid);

            //total jv
            $('#totaljvreceived').html(res.totaljvreceived);
            $('#totaljvpaid').html(res.totaljvpaid);

            // Grand Total
            $('#grandtotalreceived').html(res.grandtotalreceived);
            $('#grandtotalpaid').html(res.grandtotalpaid);

            // Update the total cash in hand
            $('#totalcashinhand').html(res.closingcashinhand);



            $('#totalcashinbank').html(res.withbankclosingcashinhand);

            $('#receivedcashamount').html(res.transfercashamount);
            $('#transferredcashamount').html(res.transferpaidcashamount);
            $('#closingcashinhand').html(res.finalclosingbalance);

        },
        error: function(xhr, status, error) {
            // Hide progress bar on error
            // Handle error
            console.error(xhr.responseText);
        }
    });
}
fetchdailycashdebitreport();

function fetchdailycashdebitreport() {

    var from = $('#from').val();
    var branch_id = $('#branch_id').val();
    $.ajax({
        url: 'fetchdailycashdebitreport',
        method: 'get',
        data: {
            from: from,
            branch_id: branch_id,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {

            $('#show_all_dailycashdebitreport').html(res.output);



        },
        error: function(xhr, status, error) {
            // Hide progress bar on error
            // Handle error
            console.error(xhr.responseText);
        }
    });
}
fetchdailycashreport();
fetchdailycashwithoutbranchreport();

function fetchdailycashwithoutbranchreport() {

    var from = $('#from').val();
    var branch_id = $('#branch_id').val();
    $.ajax({
        url: 'fetchdailycashwithoutbranchreport',
        method: 'get',
        data: {
            from: from,
            branch_id: branch_id,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {

            $('#show_all_dailycashwithoutreport').html(res.output);




        },
        error: function(xhr, status, error) {
            // Hide progress bar on error
            // Handle error
            console.error(xhr.responseText);
        }
    });
}
fetchdailycashdebitwithoutreport();

function fetchdailycashdebitwithoutreport() {

    var from = $('#from').val();
    var branch_id = $('#branch_id').val();
    $.ajax({
        url: 'fetchdailycashdebitwithoutreport',
        method: 'get',
        data: {
            from: from,
            branch_id: branch_id,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {

            $('#show_all_debitdailycashwithoutreport').html(res.output);




        },
        error: function(xhr, status, error) {
            // Hide progress bar on error
            // Handle error
            console.error(xhr.responseText);
        }
    });
}
fetchdailycashtransferamountreport();

function fetchdailycashtransferamountreport() {

    var from = $('#from').val();
    $.ajax({
        url: 'fetchdailycashtransferamountreport',
        method: 'get',
        data: {
            from: from,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {

            $('#show_all_transferpayment').html(res);




        },
        error: function(xhr, status, error) {
            // Hide progress bar on error
            // Handle error
            console.error(xhr.responseText);
        }
    });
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

function resetcashreceived() {
    $('#add_cashreceive_form')[0].reset();
    $('#cred_user_id').val('').trigger('change');
}

function resetbankreceived() {
    $('#add_bankreceive_form')[0].reset();
    $('#bankreceivedcred_user_id').val('').trigger('change');
    $('#bankreceiveddeb_user_id').val('').trigger('change');
}

function resetcashpaid() {
    $('#add_cashpaid_form')[0].reset();
    $('#deb_user_id').val('').trigger('change');
}

function resetbankpaid() {
    $('#add_bankpaid_form')[0].reset();
    $('#bankpaiddeb_user_id').val('').trigger('change');
    $('#bankpaidcred_user_id').val('').trigger('change');
}

function resetjv() {
    $('#add_cashpaid_form')[0].reset();
    $('#jvdeb_user_id').val('').trigger('change');
    $('#jvcred_user_id').val('').trigger('change');
}
$(document).ready(function() {
    //cash payments
    $('#cred_user_id').on('change', function() {
        var cred_user_id = this.value;
        $.ajax({
            url: "{{ url('fetchcrediterdata') }}",
            type: "POST",
            data: {
                cred_user_id: cred_user_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#credit_id').val(result.type_id);
                $('#credit_role').val(result.role);
                if (result.branch_id) {
                    $('#cashreceivedbranchid').val(result.branch_id);
                } else {
                    $('#cashreceivedbranchid').val(0);
                }
            }
        });
    });
    $('#jvcred_user_id').on('change', function() {
        var cred_user_id = this.value;
        $.ajax({
            url: "{{ url('fetchcrediterdata') }}",
            type: "POST",
            data: {
                cred_user_id: cred_user_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#jvcredit_id').val(result.type_id);
                $('#jvcredit_role').val(result.role);
                if (result.branch_id) {
                    $('#jvbranchid').val(result.branch_id);
                } else {
                    $('#jvbranchid').val(0);
                }
            }
        });
    });
    //bank payments
    $('#bankreceivedcred_user_id').on('change', function() {
        var cred_user_id = this.value;
        $.ajax({
            url: "{{ url('fetchcrediterdata') }}",
            type: "POST",
            data: {
                cred_user_id: cred_user_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#bankreceivedcredit_id').val(result.type_id);
                $('#bankreceivedcredit_role').val(result.role);
            }
        });
    });
    $('#bankpaidcred_user_id').on('change', function() {
        var cred_user_id = this.value;
        $.ajax({
            url: "{{ url('fetchcrediterdata') }}",
            type: "POST",
            data: {
                cred_user_id: cred_user_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#bankpaidcred_id').val(result.type_id);
                $('#bankpaidcred_role').val(result.role);
            }
        });
    });

});
//cash receive
$('#add_cashreceive_form').on('submit', function(e) {
    $('#paymentreceivedbtn').attr('disabled', true);
    e.preventDefault();

    const fd = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ route('storecashreceivedpayment') }}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status === 200) {
                fetchdailycashreport();
                fetchdailycashwithoutbranchreport();
                fetchdailycashdebitwithoutreport();
                $('#add_cashreceive_form')[0].reset();
                $("#addcashreceivepayment").modal('hide');
                $('#cred_user_id').val('').trigger('change');
                $('#paymentreceivedbtn').attr('disabled', false);


            } else if (response.status === 201) {
                $('#paymentreceivedbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The Amount cannot be add between same account!',
                    'warning'
                )
            } else if (response.status === 202) {
                $('#paymentreceivedbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select debiter first!',
                    'warning'
                )
            } else if (response.status === 203) {
                $('#paymentreceivedbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select crediter first!',
                    'warning'
                )
            } else if (response.status === 204) {
                $('#paymentreceivedbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The invoice data already exist!',
                    'warning'
                )
            }
        },
        error: function(error) {
            console.log(error)
            alert('Something went wrong, Please contact to development team');
            $('#paymentreceivedbtn').attr('disabled', false);
        }
    });
});
//bank receive
$('#add_bankreceive_form').on('submit', function(e) {
    $('#bankreceivedbtn').attr('disabled', true);
    e.preventDefault();

    const fd = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ route('storebankreceivedpayment') }}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status === 200) {
                fetchdailycashreport();
                fetchdailycashwithoutbranchreport();
                fetchdailycashdebitwithoutreport();
                $('#add_bankreceive_form')[0].reset();
                $("#addbankreceivedmodal").modal('hide');
                $('#bankreceivedcred_user_id').val('').trigger('change');
                $('#bankreceiveddeb_user_id').val('').trigger('change');
                $('#bankreceivedbtn').attr('disabled', false);


            } else if (response.status === 201) {
                $('#bankreceivedbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The Amount cannot be add between same account!',
                    'warning'
                )
            } else if (response.status === 202) {
                $('#bankreceivedbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select debiter first!',
                    'warning'
                )
            } else if (response.status === 203) {
                $('#bankreceivedbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select crediter first!',
                    'warning'
                )
            } else if (response.status === 204) {
                $('#bankreceivedbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The invoice data already exist!',
                    'warning'
                )
            }
        },
        error: function(error) {
            console.log(error)
            alert('Something went wrong, Please contact to development team');
            $('#bankreceivedbtn').attr('disabled', false);
        }
    });
});
$(document).ready(function() {
    // Initialize Select2 on the modal dropdown
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#addcashreceivepayment') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#addcashreceivepayment').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addcashreceivepayment') // Ensure dropdown stays within modal
        });
    });

    // Initialize Select2 on the modal dropdown
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#addcashpaidpayment') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#addcashpaidpayment').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addcashpaidpayment') // Ensure dropdown stays within modal
        });
    });
    // Initialize Select2 on the modal dropdown
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#addjvpayment') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#addjvpayment').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addjvpayment') // Ensure dropdown stays within modal
        });
    });
    $('#addbankreceivedmodal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addbankreceivedmodal') // Ensure dropdown stays within modal
        });
    });
    $('#addbankpaidmodal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addbankpaidmodal') // Ensure dropdown stays within modal
        });
    });
});

$(document).ready(function() {
    //cash payment
    $('#deb_user_id').on('change', function() {
        var deb_user_id = this.value;
        $.ajax({
            url: "{{ url('fetchdebiterdata') }}",
            type: "POST",
            data: {
                deb_user_id: deb_user_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                // Set the values for debiter_id and debiter_role inputs
                $('#debiter_id').val(result.type_id);
                $('#debiter_role').val(result.role);
                if (result.branch_id) {
                    $('#cashpaidbranchid').val(result.branch_id);
                } else {
                    $('#cashpaidbranchid').val(0);
                }

            }
        });
    });
    $('#jvdeb_user_id').on('change', function() {
        var deb_user_id = this.value;
        $.ajax({
            url: "{{ url('fetchdebiterdata') }}",
            type: "POST",
            data: {
                deb_user_id: deb_user_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                // Set the values for debiter_id and debiter_role inputs
                $('#jvdebiter_id').val(result.type_id);
                $('#jvdebiter_role').val(result.role);
                if (result.branch_id) {
                    $('#jvbranchid').val(result.branch_id);
                } else {
                    $('#jvbranchid').val(0);
                }

            }
        });
    });
    //bank payment
    $('#bankreceiveddeb_user_id').on('change', function() {
        var deb_user_id = this.value;
        $.ajax({
            url: "{{ url('fetchdebiterdata') }}",
            type: "POST",
            data: {
                deb_user_id: deb_user_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                // Set the values for debiter_id and debiter_role inputs
                $('#bankreceiveddebiter_id').val(result.type_id);
                $('#bankreceiveddebiter_role').val(result.role);
            }
        });
    });
    $('#bankpaiddeb_user_id').on('change', function() {
        var deb_user_id = this.value;
        $.ajax({
            url: "{{ url('fetchdebiterdata') }}",
            type: "POST",
            data: {
                deb_user_id: deb_user_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                // Set the values for debiter_id and debiter_role inputs
                $('#bankpaiddebiter_id').val(result.type_id);
                $('#bankpaiddebiter_role').val(result.role);
            }
        });
    });
});
//cash paid
$('#add_cashpaid_form').on('submit', function(e) {
    $('#paymentpaidbtn').attr('disabled', true);
    e.preventDefault();

    const fd = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ route('storecashpaidpayment') }}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status === 200) {
                fetchdailycashreport();
                fetchdailycashwithoutbranchreport();
                fetchdailycashdebitwithoutreport();
                $('#add_cashpaid_form')[0].reset();
                $("#addcashpaidpayment").modal('hide');
                $('#deb_user_id').val('').trigger('change');
                $('#paymentpaidbtn').attr('disabled', false);


            } else if (response.status === 201) {
                $('#paymentpaidbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The Amount cannot be add between same account!',
                    'warning'
                )
            } else if (response.status === 202) {
                $('#paymentpaidbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select debiter first!',
                    'warning'
                )
            } else if (response.status === 203) {
                $('#paymentpaidbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select crediter first!',
                    'warning'
                )
            } else if (response.status === 204) {
                $('#paymentpaidbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The invoice data already exist!',
                    'warning'
                )
            }
        },
        error: function(error) {
            console.log(error)
            alert('Something went wrong, Please contact to development team');
            $('#paymentpaidbtn').attr('disabled', false);
        }
    });
});
//bank paid
$('#add_bankpaid_form').on('submit', function(e) {
    $('#bankpaidbtn').attr('disabled', true);
    e.preventDefault();

    const fd = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ route('storebankpaidpayment') }}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status === 200) {
                fetchdailycashreport();
                fetchdailycashwithoutbranchreport();
                fetchdailycashdebitwithoutreport();
                $('#add_bankpaid_form')[0].reset();
                $("#addbankpaidmodal").modal('hide');
                $('#bankpaiddeb_user_id').val('').trigger('change');
                $('#bankpaidcred_user_id').val('').trigger('change');
                $('#bankpaidbtn').attr('disabled', false);


            } else if (response.status === 201) {
                $('#bankpaidbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The Amount cannot be add between same account!',
                    'warning'
                )
            } else if (response.status === 202) {
                $('#bankpaidbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select debiter first!',
                    'warning'
                )
            } else if (response.status === 203) {
                $('#bankpaidbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select crediter first!',
                    'warning'
                )
            } else if (response.status === 204) {
                $('#bankpaidbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The invoice data already exist!',
                    'warning'
                )
            }
        },
        error: function(error) {
            console.log(error)
            alert('Something went wrong, Please contact to development team');
            $('#bankpaidbtn').attr('disabled', false);
        }
    });
});
//JV payment store
$('#add_jv_form').on('submit', function(e) {
    $('#jvbtn').attr('disabled', true);
    e.preventDefault();

    const fd = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ route('storejvpayment') }}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status === 200) {
                fetchdailycashreport();
                fetchdailycashwithoutbranchreport();
                fetchdailycashdebitreport();
                fetchdailycashdebitwithoutreport();
                $('#add_jv_form')[0].reset();
                $("#addjvpayment").modal('hide');
                $('#jvdeb_user_id').val('').trigger('change');
                $('#jvcred_user_id').val('').trigger('change');
                $('#jvbtn').attr('disabled', false);


            } else if (response.status === 201) {
                $('#jvbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The Amount cannot be add between same account!',
                    'warning'
                )
            } else if (response.status === 202) {
                $('#jvbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select debiter first!',
                    'warning'
                )
            } else if (response.status === 203) {
                $('#jvbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select crediter first!',
                    'warning'
                )
            } else if (response.status === 204) {
                $('#jvbtn').attr('disabled', false);
                swal(
                    'Warning',
                    'The invoice data already exist!',
                    'warning'
                )
            }
        },
        error: function(error) {
            console.log(error)
            alert('Something went wrong, Please contact to development team');
            $('#jvbtn').attr('disabled', false);
        }
    });
});
</script>

@endsection