@extends('layouts.master')
@section('content')
<style>
.bold-text {
    font-weight: bold;

}
</style>
<?php
use App\Models\TblBranch;
$branchcount = TblBranch::where('bran_status','Y')->count();
?>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Bank Paid</h4>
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
                    <a href="#">Bank Paid</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <form method="POST" id="addform">
                    @csrf
                    <input type="hidden" value="Both" name="cash_type" class="form-control form-control-sm">
                    <div class="row">
                        <input type="hidden" name="transaction_type" value="Bank Paid">
                        <input type="hidden" name="cashpayment_type" value="Bank Paid">
                        <input type="hidden" name="cashpaymentinstrumentnumber" value="Bank Paid">
                        <input type="hidden" name="cashbank" value="Bank Paid">
                        <input type="hidden" name="cashbranchcode" value="Bank Paid">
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
                                            <input type="date" name="date" value="{{$mytime}}" max="{{$mytime}}"
                                                class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-md-12">
                                            <b>Account Details</b>
                                            <hr>
                                        </div>


                                        @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' ||
                                        Auth::user()->role === 'Manager')
                                        @if($branchcount > 1)
                                        <div class="col-md-6">
                                            <label for="branchLabel">Branch</label>
                                            <select name="branch_id" id="branch_id"
                                                class="form-control form-control-sm search-dropdown branch-dd"
                                                style="width:100%" required>
                                                <option value="">Please select</option>
                                                @foreach($branches as $list)
                                                <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @else
                                        <div class="col-md-6">
                                            <label for="branchLabel">Branch</label>
                                            <input type="text" readonly value="{{$branchname->bran_name}}" class="form-control form-control-sm">
                                            <input type="hidden" name="branch_id" value="{{$branchname->id}}">
                                        </div>
                                        @endif
                                        <div class="col-md-6"></div>
                                        <!-- All Debit Account any business account-->
                                        <div class="col-md-6" id="debitaccount">
                                            <label for="fname">Debit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="deb_user_id" id="deb_user_id"
                                                class="form-control form-control-sm modalsearch-dropdown users-dd">
                                                <option value="">Please Select</option>
                                                @foreach($user as $list)
                                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                                @endforeach

                                            </select>
                                            <input type="hidden" name="debiter_id" id="debiter_id">
                                            <input type="hidden" name="debiter_role" id="debiter_role">
                                        </div>
                                        <!-- Cash Credit Account all banks-->
                                        <div class="col-md-6" id="credit_dailycash">
                                            <label for="fname">Credit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="bankcred_user_id" id="cred_user_id"
                                                class="form-control form-control-sm search-dropdown">
                                                <option value="">Please Select</option>
                                                @foreach($bankuser as $list)
                                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="bankcredit_id" id="credit_id">
                                            <input type="hidden" name="bankcredit_role" id="credit_role">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Balance </label>
                                            <input type="text" class="form-control form-control-sm" id="debitsalepoint"
                                                readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Balance </label>
                                            <input type="text" class="form-control form-control-sm" name="crediterbalance" id="creditsalepoint"
                                                readonly>
                                        </div>
                                        @else
                                        <div class="col-md-6">
                                            <label for="branchLabel">Branch</label>
                                            <input type="hidden" name="branch_id" id="branch_id" value="{{$branch_name->id}}">
                                            <input type="text" value="{{$branch_name->bran_name}}" readonly
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-6"></div>
                                        <!-- All Debit Account -->
                                        <div class="col-md-6" id="debitaccount">
                                            <label for="fname">Debit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="deb_user_id" id="deb_user_id"
                                                class="form-control form-control-sm modalsearch-dropdown">
                                                <option value="">Please Select</option>
                                                @foreach($user as $list)
                                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="debiter_id" id="debiter_id">
                                            <input type="hidden" name="debiter_role" id="debiter_role">
                                        </div>
                                        <!-- Cash Credit Account -->
                                        <div class="col-md-6" id="credit_dailycash">
                                            <label for="fname">Credit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="bankcred_user_id" id="cred_user_id"
                                                class="form-control form-control-sm search-dropdown">
                                                <option value="">Please Select</option>
                                                @foreach($bankuser as $list)
                                                <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="bankcredit_id" id="credit_id">
                                            <input type="hidden" name="bankcredit_role" id="credit_role">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Balance </label>
                                            <input type="text" class="form-control form-control-sm" id="debitsalepoint"
                                                readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Balance </label>
                                            <input type="text" class="form-control form-control-sm" name="crediterbalance" id="creditsalepoint"
                                                readonly>
                                        </div>
                                        @endif
                                        

                                        <div class="col-md-12">
                                            <label for="fname">Amount <span class="text-danger">*</span></label>
                                            <input type="text" name="amount" class="bold-text"
                                                style="font-size:18px;width:100%;height:30px" required maxlength="14"
                                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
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
                                                            id="add_btn">Add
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

    //Dynamic Dropdown
    $('#deb_user_id').on('change', function() {
        var deb_user_id = this.value;
        var branch_id = $('#branch_id').val();
        $.ajax({
            url: "{{ url('fetchdebiterdata') }}",
            type: "POST",
            data: {
                deb_user_id: deb_user_id,
                branch_id: branch_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                // Set the values for debiter_id and debiter_role inputs
                $('#debiter_id').val(result.type_id);
                $('#debiter_role').val(result.role);

                // Now make the second AJAX call
                $.ajax({
                    url: "{{ url('fetchdebitaccounterdata') }}",
                    type: "POST",
                    data: {
                        id: deb_user_id,
                        branch_id: branch_id,
                        debiter_id: result
                            .type_id, // Use the value obtained from the first call
                        debiter_role: result
                            .role, // Use the value obtained from the first call
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        if (result.debiter_area && result.debiter_balance) {
                            $('#debitsalepoint').val(result.debiter_balance.toFixed(2));
                        } else if (result.debiter_balance) {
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
                $('#credit_id').val(result.type_id);
                $('#credit_role').val(result.role);
                // Now make the second AJAX call
                $.ajax({
                    url: "{{ url('fetchcreditaccounterdata') }}",
                    type: "POST",
                    data: {
                        id: cred_user_id,
                        branch_id: branch_id,
                        credit_id: result
                            .type_id, // Use the value obtained from the first call
                        credit_role: result
                            .role, // Use the value obtained from the first call
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                       
                        if (result.crediter_area && result.crediter_balance) {
                            $('#creditsalepoint').val(result.crediter_balance
                                .toFixed(2));
                        } else if (result.crediter_balance) {
                            $('#creditsalepoint').val(result
                                .crediter_balance.toFixed(2));
                                
                        } else {
                            $('#creditsalepoint').val('0');
                        }
                    }
                });

            }
        });
    });

    //add payment
    $('#addform').on('submit', function(e) {
        $('#add_btn').attr('disabled', true);
        e.preventDefault();

        const fd = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{ route('journals.store') }}",
            data: fd,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 200) {
                    $('#addform')[0].reset();
                    $('#showmodal').modal('show');
                    $('#printjvinvoice').html(response.invoice);
                    $('#paymentypedd').val('').trigger('change'); // Reset #paymentypedd
                    $('#bankdd').val('').trigger('change'); // Reset #bankdd
                    $('#deb_user_id').val('').trigger('change'); // Reset #deb_user_id
                    $('#cred_user_id').val('').trigger('change');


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
                } else if (response.status === 204) {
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
                        'The amount cannot be greater than the credit Account balance!',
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


$(document).ready(function() {
    $('#transaction_type').on('change', function() {
        $('#debitsalepoint').val('0');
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
                            $('#creditsalepoint').val(result.dailycash.toFixed(
                                2));
                        } else {
                            $('#creditsalepoint').val('0');
                        }
                    } else {
                        $('#creditsalepoint').val('0');
                    }

                }
            });
        } else {
            $('#debitsalepoint').val('0');
        }

    });
});

$(document).ready(function() {
    $('#transaction_type').on('change', function() {
        $('#creditsalepoint').val('0');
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
                            $('#debitsalepoint').val(result.dailycash.toFixed(
                                2));
                        } else {
                            $('#debitsalepoint').val('0');
                        }
                    } else {
                        $('#debitsalepoint').val('0');
                    }

                }
            });
        } else {
            $('#creditsalepoint').val('0');
        }

    });
});
$(document).ready(function() {
    $('.modalsearch-dropdown').select2({
        // Add any options you need
    });
});

$(document).ready(function() {

    $('#branch_id').on('change', function() {
        var id = this.value;
        $("#cred_user_id").html('');
        $.ajax({
            url: "{{url('fetchbrancheusersbankaccounts')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('#cred_user_id').html(
                    '<option value="">Please select</option>');
                $.each(result.users, function(key, value) {
                    $("#cred_user_id").append('<option value="' + value
                        .id + '">' + value.name + ' | ' + value.role +
                        '</option>');
                });
            }
        });
    });

    $('#branch_id').on('change', function() {
        var id = this.value;
        $("#deb_user_id").html('');
        $.ajax({
            url: "{{url('fetchbrancheusers')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('#deb_user_id').html(
                    '<option value="">Please select</option>');
                $.each(result.users, function(key, value) {
                    $("#deb_user_id").append('<option value="' + value
                        .id + '">' + value.name + ' | ' + value.role +
                        '</option>');
                });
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

function redirect_back() {
    window.location.href = '{{ route("bankpaid") }}';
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