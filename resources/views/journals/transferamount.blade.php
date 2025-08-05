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
            <h4 class="page-title">Transfer Payment</h4>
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
                    <a href="#">Transfer Payment</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <form method="POST" id="addform">
                    @csrf
                    <input type="hidden" value="Both" name="cash_type" class="form-control form-control-sm">
                    <div class="row">
                        <input type="hidden" name="transaction_type" value="Transfer Payment">
                        <input type="hidden" name="payment_type" value="Transfer Payment">
                        <input type="hidden" name="paymentinstrumentnumber" value="Transfer Payment">
                        <input type="hidden" name="bank" value="Transfer Payment">
                        <input type="hidden" name="branchcode" value="Transfer Payment">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">

                                        <div class="col-md-6">
                                            <label for="invoice_no">Invoice
                                                No.</label>
                                            <input type="text" readonly value="New INV"
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Date &nbsp;<span class="text-danger">*</span></label>
                                            <input type="date" name="date" value="{{$mytime}}"
                                                class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-md-12">
                                            <b>Account Details</b>
                                            <hr>
                                        </div>


                                        @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' ||
                                        Auth::user()->role === 'Manager')
                                        <div class="col-md-6">
                                            <label for="">From Branch</label>
                                            <select name="frombranch_id" id="frombranch_id"
                                                class="form-control form-control-sm search-dropdown branch-dd"
                                                style="width:100%">
                                                <option value="">Main Head Office</option>
                                                @foreach($branches as $list)
                                                <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">To Branch</label>
                                            <select name="tobranch_id" id="tobranch_id"
                                                class="form-control form-control-sm search-dropdown branch-dd"
                                                style="width:100%">
                                                <option value="">Main Head Office</option>
                                                @foreach($branches as $list)
                                                <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <!-- Cash Credit Account -->
                                        <div class="col-md-6" id="credit_dailycash">
                                            <label for="fname">Credit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select readonly name="cashcred_user_id" id=""
                                                class="form-control form-control-sm">
                                                <option value="Daily Cash Account">Daily Cash Account | Cash Account
                                                </option>
                                            </select>
                                            <input type="hidden" name="cashcredit_id" id="" value="1">
                                            <input type="hidden" name="cashcredit_role" id="" value="Cash Account">
                                        </div>
                                        <div class="col-md-6" id="debit_dailycash">
                                            <label for="fname">Debit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="cashdeb_user_id" id="" class="form-control form-control-sm"
                                                readonly>
                                                <option value="Daily Cash Account">Daily Cash Account | Cash Account
                                                </option>
                                            </select>
                                            <input type="hidden" name="cashdebiter_id" id="" value="1">
                                            <input type="hidden" name="cashdebiter_role" id="" value="Cash Account">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Crediter Balance </label>
                                            <input type="text" class="form-control form-control-sm"
                                                name="crediter_balance" id="creditsalepoint" readonly value="{{$dailycashaccount}}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Debiter Balance </label>
                                            <input type="text" class="form-control form-control-sm"
                                                name="debiter_balance" id="debitsalepoint" readonly value="{{$dailycashaccount}}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Crediter New Balance </label>
                                            <input type="text" class="form-control form-control-sm"
                                                id="crediternewbalance" readonly value="0">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Debiter New Balance </label>
                                            <input type="text" class="form-control form-control-sm"
                                                id="debiternewbalance" readonly value="0">
                                        </div>
                                        
                                        @else
                                        <div class="col-md-6">
                                            <label for="branchLabel">From Branch</label>
                                            <input type="hidden" name="frombranch_id" id="frombranch_id"
                                                value="{{$branch_name->id}}">
                                            <input type="text" value="{{$branch_name->bran_name}}" readonly
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="branchLabel">To Branch</label>
                                            <input type="hidden" name="tobranch_id" id="tobranch_id"
                                                value="{{$branch_name->id}}">
                                            <input type="text" value="{{$branch_name->bran_name}}" readonly
                                                class="form-control form-control-sm">
                                        </div>
                                        
                                        <!-- Cash Credit Account -->
                                        <div class="col-md-6" id="credit_dailycash">
                                            <label for="fname">Credit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select readonly name="cashcred_user_id" id=""
                                                class="form-control form-control-sm">
                                                <option value="Daily Cash Account">Daily Cash Account | Cash Account
                                                </option>
                                            </select>
                                            <input type="hidden" name="cashcredit_id" id="" value="1">
                                            <input type="hidden" name="cashcredit_role" id="" value="Cash Account">
                                        </div>
                                        <!-- All Debit Account -->
                                        <div class="col-md-6" id="debit_dailycash">
                                            <label for="fname">Debit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="cashdeb_user_id" id="" class="form-control form-control-sm"
                                                readonly>
                                                <option value="Daily Cash Account">Daily Cash Account | Cash Account
                                                </option>
                                            </select>
                                            <input type="hidden" name="cashdebiter_id" id="" value="1">
                                            <input type="hidden" name="cashdebiter_role" id="" value="Cash Account">
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="fname">Crediter Balance </label>
                                            <input type="text" class="form-control form-control-sm"
                                                name="crediter_balance" value="{{$dailycashaccount}}"
                                                value="0" id="creditsalepoint" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Debiter Balance </label>
                                            <input type="text" class="form-control form-control-sm"
                                                name="debiter_balance" value="{{$dailycashaccount}}" id="debitsalepoint"
                                                value="0"  readonly>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="fname">Crediter New Balance </label>
                                            <input type="text" class="form-control form-control-sm"
                                                id="crediternewbalance" readonly value="0">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Debiter New Balance </label>
                                            <input type="text" class="form-control form-control-sm"
                                                id="debiternewbalance" readonly value="0">
                                        </div>
                                        @endif


                                        <div class="col-md-12">
                                            <label for="fname">Amount <span class="text-danger">*</span></label>
                                            <input type="text" name="amount" id="amount" class="bold-text"
                                                style="font-size:18px;width:100%;height:30px" required maxlength="14"
                                                oninput="calculateCrediterNewBalance();calculateDebiterNewBalance();restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Description </label>
                                            <textarea class="form-control form-control-sm" maxlength="255" col="3"
                                                rows="3" name="description"></textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <center>
                                                <br>
                                                <div class="modal-footer" id="addpaymentmodal-footer">
                                                    <div class="d-flex float-right">
                                                        <button type="submit" class="btn btn-sm btn-primary mr-2"
                                                            id="add_btn">Transfer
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
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Invoice</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="modalCloseButton"
                    onclick="redirect_back()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="printjvinvoice" class="printReciept">
                    <!-- rendring -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
$(document).ready(function() {
    $('#frombranch_id').on('change', function() {
        var branch_id = this.value;

        $.ajax({
            url: "{{ route('fetchdailycashaccountbalancebranchwise') }}",
            type: "post",
            data: {
                branch_id: branch_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#debitsalepoint').val(result.dailycashaccount.toFixed(2));

            }
        });
    });
    $('#tobranch_id').on('change', function() {
        var branch_id = this.value;

        $.ajax({
            url: "{{ route('fetchdailycashaccountbalancebranchwise') }}",
            type: "post",
            data: {
                branch_id: branch_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#creditsalepoint').val(result.dailycashaccount.toFixed(2));
            }
        });
    });
});

function redirect_back() {
    window.location.href = '{{ route("transferamount") }}';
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

function printA4() {
    const printWidth = 794; // A4 paper width in pixels at 96 DPI
    const printHeight = 1123; // A4 paper height in pixels at 96 DPI
    const printCss = `
    @page {
      size: ${printWidth}px ${printHeight}px;
      margin: 1in;
    }
    #myDiv {
      width: ${printWidth}px;
      height: ${printHeight}px;
      justify-content: center;
      align-items: center;
    }
    .footer {
      padding-top: 500px;
    }
    .row {
      display: flex;
      flex-wrap: nowrap;
    }

    /* Define column sizes for various col-md-* classes */
    .col-md-6 {
      flex: 0 0 50%;
      max-width: 50%;
      box-sizing: border-box;
    }
    .col-md-5 {
      flex: 0 0 41.666667%;
      max-width: 41.666667%;
      box-sizing: border-box;
    }
    .col-md-1 {
      flex: 0 0 8.333333%;
      max-width: 8.333333%;
      box-sizing: border-box;
    }
    .col-md-10 {
      flex: 0 0 83.333333%;
      max-width: 83.333333%;
      box-sizing: border-box;
    }
    .col-md-2 {
      flex: 0 0 16.666667%;
      max-width: 16.666667%;
      box-sizing: border-box;
    }
  `;

    // Get the element with class "myDiv"
    const myDiv = document.getElementsByClassName("myDiv")[0];

    if (!myDiv) {
        console.error("Element with class 'myDiv' not found.");
        return;
    }

    // Save the original contents and create a print-friendly version
    const originalContents = document.body.innerHTML;
    document.body.innerHTML = myDiv.innerHTML;

    // Add the print styles
    const printStyleElement = document.createElement("style");
    printStyleElement.type = "text/css";
    printStyleElement.appendChild(document.createTextNode(printCss));
    document.head.appendChild(printStyleElement);

    // Print the page and restore the original contents
    window.print();
    location.reload();
    document.body.innerHTML = originalContents;
    document.head.removeChild(printStyleElement);
}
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
//add payment
$('#addform').on('submit', function(e) {
    $('#add_btn').attr('disabled', true);
    e.preventDefault();

    const fd = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ route('storetransferamount') }}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.status === 200) {
                $('#addform')[0].reset();
                $('#showmodal').modal('show');
                $('#printjvinvoice').html(response.invoice);
                $('#cashdeb_user_id').val('').trigger('change'); // Reset #deb_user_id
                $('#cashcred_user_id').val('').trigger('change');


            } else if (response.status === 201) {
                $('#add_btn').attr('disabled', false);
                swal(
                    'Warning',
                    'The Amount cannot be transfer between same branches!',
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
            } else if (response.status === 204) {
                $('#add_btn').attr('disabled', false);
                swal(
                    'Warning',
                    'The invoice data already exist!',
                    'warning'
                )
            } else if (response.status === 205) {
                $('#add_btn').attr('disabled', false);
                swal(
                    'Warning',
                    'The transfer amount cannot be greater than debiter balance!',
                    'warning'
                )
            }
            else if (response.status === 206) {
                $('#add_btn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select one of the branch From Branch OR To Branch!',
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

function calculateDebiterNewBalance() {
    // Get the value of the debiter balance
    const debiterBalance = parseFloat(document.getElementById('debitsalepoint').value) || 0;

    // Get the amount input value
    const amount = parseFloat(document.getElementById('amount').value) || 0;

    // Calculate the new debiter balance
    const newBalance = debiterBalance + amount;

    // Display the new balance in the debiternewbalance field
    document.getElementById('debiternewbalance').value = newBalance.toFixed(2);
}
function calculateCrediterNewBalance() {
    // Get the value of the debiter balance
    const crediterBalance = parseFloat(document.getElementById('creditsalepoint').value) || 0;

    // Get the amount input value
    const amount = parseFloat(document.getElementById('amount').value) || 0;

    // Calculate the new debiter balance
    const newBalance = crediterBalance - amount;

    // Display the new balance in the debiternewbalance field
    document.getElementById('crediternewbalance').value = newBalance.toFixed(2);
}
</script>

@endsection