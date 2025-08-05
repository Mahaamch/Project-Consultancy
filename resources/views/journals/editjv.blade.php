@extends('layouts.master')
@section('content')
<style>
.bold-text {
    font-weight: bold;

}
</style>

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Update Payment</h4>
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
                    <a href="#">Update Payment</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <p class="small text-danger">Mandatory fields are labled with *</p>
                <form method="POST" id="addform">
                    @csrf
                    <input type="hidden" value="Both" name="cash_type" class="form-control form-control-sm">
                    <div class="row">
                        <div class="col-md-4" style="display:none;">
                            <div class="card">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <label for="fname">Voucher Type&nbsp;<span class="text-danger">*</span></label>
                                        <select name="transaction_type" id="transaction_type"
                                            class="form-control form-control-sm"
                                            onchange="gettransactionvalue();toggleDropdowns();toggleDropdownsdebit();">
                                            <option value="" {{ $tempjv->tempjv_transaction_type == '' ? 'selected' : '' }}>
                                                Please Select</option>
                                                <option value="JV"
                                                {{ $tempjv->tempjv_transaction_type == 'JV' ? 'selected' : '' }}>JV</option>

                                            <option value="Cash Paid"
                                                {{ $tempjv->tempjv_transaction_type == 'Cash Paid' ? 'selected' : '' }}>Cash
                                                Paid</option>
                                            <option value="Cash Received"
                                                {{ $tempjv->tempjv_transaction_type == 'Cash Received' ? 'selected' : '' }}>
                                                Cash Received</option>
                                            <option value="Bank Received"
                                                {{ $tempjv->tempjv_transaction_type == 'Bank Received' ? 'selected' : '' }}>
                                                Bank Received</option>
                                            <option value="Bank Paid"
                                                {{ $tempjv->tempjv_transaction_type == 'Bank Paid' ? 'selected' : '' }}>
                                                Bank Paid</option>
                                            <option value="JV Adjustment"
                                                {{ $tempjv->tempjv_transaction_type == 'JV Adjustment' ? 'selected' : '' }}>
                                                JV Adjustment</option>
                                        </select>

                                    </div>

                                    <!-- Cash Paid/ Cash Received -->

                                    <div class="col-md-12" id="paycashFields">
                                        <label for="fname">Payment Type<span class="text-danger">*</span></label>
                                        <input type="text" readonly name="cashpayment_type"
                                            class="form-control form-control-sm" id="paymenttype"
                                            value="{{$tempjv->tempjv_payment_type}}">
                                    </div>
                                    <div class="col-md-12" id="inscashFields">
                                        <label for="fname">Payment Instrument#<span class="text-danger">*</span></label>
                                        <input type="text" readonly name="cashpaymentinstrumentnumber"
                                            class="form-control form-control-sm" id="paymentinstrumentnumber"
                                            value="{{$tempjv->tempjv_paymentinstrumentno}}">
                                    </div>
                                    <div class="col-md-12" id="bankcashFields">
                                        <label for="fname">Bank<span class="text-danger">*</span></label>
                                        <input type="text" name="cashbank" readonly class="form-control form-control-sm"
                                            id="cashbank" value="{{$tempjv->tempjv_bank}}">
                                    </div>
                                    <div class="col-md-12" id="branchcashFields">
                                        <label for="">Branch Code/Area <span class="text-danger">*</span></label>
                                        <input type="text" name="cashbranchcode" readonly id="branchcode"
                                            class="form-control form-control-sm" value="{{$tempjv->tempjv_branchcode}}">
                                    </div>

                                    <!-- /Cash Paid/ Cash Received -->
                                    @if($tempjv->tempjv_transaction_type == 'JV')
                                    <div class="col-md-12" id="payjvFields">
                                        <label for="fname">Payment Type<span class="text-danger">*</span></label>
                                        <select name="payment_type"
                                            class="form-control form-control-sm search-dropdown">
                                            <option value="">Please Select</option>
                                            @foreach($payment_type as $list)
                                            <option value="{{ $list->type_name }}"
                                                {{ $tempjv->tempjv_payment_type == $list->type_name ? 'selected' : '' }}>
                                                {{ $list->type_name }}
                                            </option>
                                            @endforeach
                                        </select>

                                    </div>
                                    <div class="col-md-12" id="insjvFields">
                                        <label for="fname">Payment Instrument#<span class="text-danger">*</span></label>
                                        <input type="text" name="paymentinstrumentnumber"
                                            class="form-control form-control-sm"
                                            value="{{$tempjv->tempjv_paymentinstrumentno}}">
                                    </div>
                                    <div class="col-md-12" id="bankjvFields">
                                        <label for="fname">Bank<span class="text-danger">*</span></label>
                                        <select name="bank" class="form-control form-control-sm search-dropdown">
                                            <option value="">Please Select</option>
                                            @foreach($bank as $list)
                                            <option value="{{$list->bank_short_name}}"
                                                {{ $tempjv->tempjv_bank == $list->bank_short_name ? 'selected' : '' }}>
                                                {{$list->bank_short_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="branchjvFields">
                                        <label for="">Branch Code/Area <span class="text-danger">*</span></label>
                                        <input type="text" name="branchcode" class="form-control form-control-sm"
                                            value="{{$tempjv->tempjv_branchcode}}">
                                    </div>
                                    @endif
                                    <div class="col-md-12">
                                        <hr>
                                        <b>Depositer Details</b>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Depositer Name </label>
                                        <input type="text" name="dep_name" class="form-control form-control-sm"
                                            value="{{$tempjv->tempjv_dep_name}}">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Depositer CNIC# </label>
                                        <input type="text" name="dep_cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                            data-inputmask="'mask': '99999-9999999-9'"
                                            class="form-control form-control-sm" value="{{$tempjv->tempjv_dep_cnic}}">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Depositer Contact# </label>
                                        <input type="text" name="depositer_contact"
                                            data-inputmask="'mask': '9999-9999999'" class="form-control form-control-sm"
                                            value="{{$tempjv->tempjv_depositer_contact}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <center>
                                                <h2 id="typeheading">
                                                    {{$tempjv->tempjv_transaction_type}}
                                                </h2>
                                                <hr>
                                            </center>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="invoice_no">Invoice
                                                No.</label>
                                            <input type="text" readonly id="invoice_no" name="invoice_no"
                                                class="form-control form-control-sm" placeholder="JV-00"
                                                value="{{$tempjv->tempjv_invoice_no}}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Date &nbsp;<span class="text-danger">*</span></label>
                                            <input type="date" name="date" value="{{$tempjv->tempjv_date}}" max="{{$mytime}}"
                                                class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-md-4"></div>
                                        <div class="col-md-12">
                                            <b>Account Details</b>
                                            <hr>
                                        </div>
                                    
                                        <!-- Cash Received Debit Account will be daily cash -->
                                        <div class="col-md-6" style="display:none" id="debit_dailycash">
                                            <label for="fname">Debit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="cashdeb_user_id" id="" class="form-control form-control-sm"
                                                readonly>
                                                <option value="Daily Cash Account">Daily Cash Account | Cash Account</option>
                                            </select>
                                            <input type="hidden" name="cashdebiter_id" id="" value="1">
                                            <input type="hidden" name="cashdebiter_role" id="" value="Cash Account">
                                        </div>
                                        <!-- All Debit Account -->
                                        <div class="col-md-6" id="debitaccount">
                                            <label for="fname">Debit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="deb_user_id" id="deb_user_id"
                                                class="form-control form-control-sm search-dropdown users-dd">
                                                <option value="">Please Select</option>
                                                @foreach($user as $list)
                                                <option value="{{$list->id}}"
                                                    {{$tempjv->tempjv_deb_id == $list->usrprf_type_id && $tempjv->tempjv_deb_role == $list->usrprf_role  ? 'selected' : '' }}>
                                                    {{$list->usrprf_name}} | {{$list->usrprf_role}}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="debiter_id" value="{{$tempjv->tempjv_deb_id}}"
                                                id="debiter_id">
                                            <input type="hidden" name="debiter_role" id="debiter_role"
                                                value="{{$tempjv->tempjv_deb_role}}">
                                        </div>

                                        <!-- Cash Credit Account -->
                                        <div class="col-md-6" style="display: none;" id="credit_dailycash">
                                            <label for="fname">Credit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select readonly name="cashcred_user_id" id=""
                                                class="form-control form-control-sm">
                                                <option value="Daily Cash Account">Daily Cash Account | Cash Account</option>
                                            </select>
                                            <input type="hidden" name="cashcredit_id" id="" value="1">
                                            <input type="hidden" name="cashcredit_role" id="" value="Cash Account">
                                        </div>
                                        <!-- All Credit Account -->
                                        <div class="col-md-6" id="creditaccount">
                                            <label for="fname">Credit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="cred_user_id" id="cred_user_id"
                                                class="form-control form-control-sm search-dropdown users-dd">
                                                <option value="">Please Select</option>
                                                @foreach($user as $list)
                                                <option value="{{$list->id}}"
                                                    {{$tempjv->tempjv_cred_id == $list->usrprf_type_id && $tempjv->tempjv_cred_role == $list->usrprf_role  ? 'selected' : '' }}>
                                                    {{$list->usrprf_name}} | {{$list->usrprf_role}}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" value="{{$tempjv->tempjv_cred_id}}" name="credit_id"
                                                id="credit_id">
                                            <input type="hidden" value="{{$tempjv->tempjv_cred_role}}" name="credit_role"
                                                id="credit_role">
                                        </div>

                                        <div class="col-md-6">
                                            <label for="fname">Sale Point + Balance </label>
                                            <input type="text" class="form-control form-control-sm" id="debitsalepoint"
                                                readonly value="{{ $debiter_data ?? '--' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Sale Point + Balance </label>
                                            <input type="text" class="form-control form-control-sm" id="creditsalepoint"
                                                readonly value="{{ $crediter_data ?? '--' }}">
                                        </div>

                                        <div class="col-md-12">
                                            <label for="fname">Amount <span class="text-danger">*</span></label>
                                            <input type="text" name="amount" class="bold-text"
                                                style="font-size:18px;width:100%;height:30px" required
                                                value="{{ $tempjv->tempjv_amount }}" maxlength="14"
                                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Description </label>
                                            <textarea class="form-control form-control-sm" maxlength="255" col="3"
                                                rows="3" name="description">{{ $tempjv->tempjv_description }}</textarea>

                                        </div>


                                        <div class="col-md-12">
                                            <center>
                                                <br>
                                                <div class="modal-footer" id="addpaymentmodal-footer">
                                                    <div class="d-flex float-right">
                                                        <button type="submit" class="btn btn-sm btn-primary mr-2"
                                                            id="add_btn">Approved
                                                            Payment</button>
                                                        <a href="{{ route('journals.index') }}"
                                                            class="btn btn-xs btn-danger float-right">&nbsp;&nbsp;Close</a>
                                                    </div>
                                                </div>
                                            </center>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Invoice</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="modalCloseButton" onclick="redirect_back()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="printeditjvinvoice" class="printReciept">
                    <!-- rendering -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('Scripts')
<script>
document.getElementById('transaction_type').addEventListener('change', function() {
    var selectedValue = this.options[this.selectedIndex].value;
    var headingElement = document.getElementById('typeheading');

    if (selectedValue) {
        headingElement.innerText = this.options[this.selectedIndex].text;
    } else {
        headingElement.innerText = ''; // Clear the heading if "Please select" is chosen
    }
});

function gettransactionvalue() {
    var paymenttransfertype = $('#transaction_type').val();
    var paymenttype = $('#paymenttype').val();
    var paymentinstrumentnumber = $('#paymentinstrumentnumber').val();
    var cashbank = $('#cashbank').val();
    var branchcode = $('#branchcode').val();
    if (paymenttransfertype == 'Cash Paid' || paymenttransfertype == 'Cash Received') {
        $('#paymenttype').val(paymenttransfertype);
        $('#paymentinstrumentnumber').val(paymenttransfertype);
        $('#cashbank').val(paymenttransfertype);
        $('#branchcode').val(paymenttransfertype);
    }

}
//Display and   nmn display of fields
document.addEventListener("DOMContentLoaded", function() {
    const transactionTypeSelect = document.getElementById("transaction_type");
    const inscashFields = document.getElementById("inscashFields");
    const paycashFields = document.getElementById("paycashFields");
    const bankcashFields = document.getElementById("bankcashFields");
    const branchcashFields = document.getElementById("branchcashFields");

    const insjvFields = document.getElementById("insjvFields");
    const payjvFields = document.getElementById("payjvFields");
    const bankjvFields = document.getElementById("bankjvFields");
    const branchjvFields = document.getElementById("branchjvFields");

    // Add an event listener to the "Voucher Type" select input
    transactionTypeSelect.addEventListener("change", function() {

        if (transactionTypeSelect.value === "Cash Paid" || transactionTypeSelect.value ===
            "Cash Received") {
            // If "Cash Paid" or "Cash Received" is selected, show the Cash fields
            inscashFields.style.display = "block";
            paycashFields.style.display = "block";
            bankcashFields.style.display = "block";
            branchcashFields.style.display = "block";

            insjvFields.style.display = "none";
            payjvFields.style.display = "none";
            bankjvFields.style.display = "none";
            branchjvFields.style.display = "none";

        } else {
            // If any other option is selected, hide the Cash fields
            inscashFields.style.display = "none";
            paycashFields.style.display = "none";
            bankcashFields.style.display = "none";
            branchcashFields.style.display = "none";

            insjvFields.style.display = "block";
            payjvFields.style.display = "block";
            bankjvFields.style.display = "block";
            branchjvFields.style.display = "block";
        }
    });
});
//Function for cash paid to get daily cash and so on
function toggleDropdowns() {
    var transactionType = document.getElementById("transaction_type").value;
    var creditDailycash = document.getElementById("credit_dailycash");
    var creditAccount = document.getElementById("creditaccount");

    if (transactionType === "Cash Paid") {
        creditDailycash.style.display = "block";
        creditAccount.style.display = "none";
    } else {
        creditDailycash.style.display = "none";
        creditAccount.style.display = "block";
    }
}

// Call toggleDropdowns initially to set the initial state
toggleDropdowns();
$(document).ready(function() {
    $('#transaction_type').on('change', function() {
        $('#debitsalepoint').val('--' + '|' + '0');
        var type = this.value;
        if (type === 'Cash Paid') {
            $.ajax({
                url: "{{ url('fethcdailycashdata') }}",
                type: "POST",
                data: {
                    type: type,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    if (type === 'Cash Paid') {
                        if (result.dailycash) {
                            $('#creditsalepoint').val('--' + '|' + result.dailycash.toFixed(
                                2));
                        } else {
                            $('#creditsalepoint').val('--' + '|' + '0');
                        }
                    } else {
                        $('#creditsalepoint').val('--' + '|' + '0');
                    }

                }
            });
        } else {
            $('#debitsalepoint').val('--' + '|' + '0');
        }

    });
});
//Function for cash received to get daily cash and so on
function toggleDropdownsdebit() {
    var transactionType = document.getElementById("transaction_type").value;
    var debitDailycash = document.getElementById("debit_dailycash");
    var debitAccount = document.getElementById("debitaccount");

    if (transactionType === "Cash Received") {
        debitDailycash.style.display = "block";
        debitAccount.style.display = "none";
    } else {
        debitDailycash.style.display = "none";
        debitAccount.style.display = "block";
    }
}

// Call toggleDropdowns initially to set the initial state
toggleDropdownsdebit();
$(document).ready(function() {
    $('#transaction_type').on('change', function() {
        $('#creditsalepoint').val('--' + '|' + '0');
        var type = this.value;
        if (type === 'Cash Received') {
            $.ajax({
                url: "{{ url('fethcdailycashdatafordebit') }}",
                type: "POST",
                data: {
                    type: type,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    if (type === 'Cash Received') {
                        if (result.dailycash) {
                            $('#debitsalepoint').val('--' + '|' + result.dailycash.toFixed(
                                2));
                        } else {
                            $('#debitsalepoint').val('--' + '|' + '0');
                        }
                    } else {
                        $('#debitsalepoint').val('--' + '|' + '0');
                    }

                }
            });
        } else {
            $('#creditsalepoint').val('--' + '|' + '0');
        }

    });
});
$(document).ready(function() {
    //Dynamic Dropdown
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
                $('#debiter_id').val(result.usrprf_type_id);
                $('#debiter_role').val(result.usrprf_role);

                // Now make the second AJAX call
                $.ajax({
                    url: "{{ url('fetchdebitaccounterdata') }}",
                    type: "POST",
                    data: {
                        id: deb_user_id,
                        debiter_id: result.usrprf_type_id, // Use the value obtained from the first call
                        debiter_role: result.usrprf_role, // Use the value obtained from the first call
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        if (result.debiter_area.area) {
                            $('#debitsalepoint').val(result.debiter_balance.toFixed(2));
                        } else {
                            $('#debitsalepoint').val('0');
                        }
                    }
                });
            }
        });
    });

    $('#cred_user_id').on('change', function() {
        var cred_user_id = this.value;
        var branch_id = $('#branch_id').val();
        $.ajax({
            url: "{{ url('fetchcrediterdata') }}",
            type: "POST",
            data: {
                cred_user_id: cred_user_id,
                branch_id: branch_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#credit_id').val(result.usrprf_type_id);
                $('#credit_role').val(result.usrprf_role);
                // Now make the second AJAX call
                $.ajax({
                    url: "{{ url('fetchcreditaccounterdata') }}",
                    type: "POST",
                    data: {
                        branch_id: branch_id,
                        id: cred_user_id,
                        credit_id: result.usrprf_type_id, // Use the value obtained from the first call
                        credit_role: result.usrprf_role, // Use the value obtained from the first call
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        if (result.crediter_area.area) {
                            $('#creditsalepoint').val(result.crediter_balance
                                .toFixed(2));
                        } else {
                            $('#creditsalepoint').val('0');
                        }
                    }
                });

            }
        });
    });
    //finalize payment
    $('#addform').on('submit', function(e) {
        $('#add_btn').attr('disabled', true);
        e.preventDefault();

        const fd = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{ route('updatejv') }}",
            data: fd,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 200) {
                    $('#showmodal').modal('show');
                    $('#printeditjvinvoice').html(response.invoice);
                    $('#addform')[0].reset();
                } else if (response.status === 201) {
                    $('#add_btn').attr('disabled', false);
                    swal(
                        'Warning',
                        'The Amount cannot be add between same account!',
                        'warning'
                    )
                } else if (response.status === 202) {
                    $('#add_btn').attr('disabled', false);
                    swal(
                        'Warning',
                        'Please select debiter first!',
                        'warning'
                    )
                } else if (response.status === 203) {
                    $('#add_btn').attr('disabled', false);
                    swal(
                        'Warning',
                        'Please select crediter first!',
                        'warning'
                    )
                }
                else if (response.status === 204) {
                    $('#add_btn').attr('disabled', false);
                    swal(
                        'Warning',
                        'The invoice data already exist!',
                        'warning'
                    )
                }
                else if (response.status === 205) {
                $('#add_btn').attr('disabled', false);
                swal(
                    'Warning',
                    'The amount cannot be greater than the Daily Cash Account balance!',
                    'warning'
                )
            }
            else if (response.status === 206) {
                $('#add_btn').attr('disabled', false);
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
                $('#add_btn').attr('disabled', false);
            }
        });
    });
});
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
    $('#branch_id').on('change', function() {
        var id = this.value;
        $(".users-dd").html('');
        $.ajax({
            url: "{{url('fetchbrancheusers')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('.users-dd').html(
                    '<option value="">Please select</option>');
                $.each(result.users, function(key, value) {
                    $(".users-dd").append('<option value="' + value
                        .id + '">' + value.name + ' | ' +value.role + '</option>');
                });
            }
        });
    });
});

function redirect_back() {
    window.location.href = '{{ route("journals.index") }}';
}
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        // Find the close button by its ID and trigger a click event
        var closeButton = document.getElementById('modalCloseButton');
        if (closeButton) {
            closeButton.click();
        }
    }
});
</script>
@endsection