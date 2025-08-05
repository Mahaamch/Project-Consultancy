@extends('layouts.master')
@section('content')
<style>
.bold-text {
    font-weight: bold;
}

<style>
/* body {
    overflow-y: hidden;
    /* Hide scrollbar */
height: 100vh;
/* Fix screen height to 100% of viewport height */
margin: 0;
/* Remove default margin */
padding: 0;
/* Remove default padding */
}

*/ #expense_cart {
    display: block;
    max-height: 500px;
    /* set your desired max height */
    overflow-y: auto;
}
</style>
<?php
use App\Models\TblBranch;
$branchcount = TblBranch::where('bran_status','Y')->count();
?>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Add Expense</h4>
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
                    <a href="#">Add Expense</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">

                <input type="hidden" value="Both" name="cash_type" class="form-control form-control-sm">
                <input type="hidden" name="transaction_type" value="Cash Received">
                <input type="hidden" name="cashpayment_type" value="Cash Received">
                <input type="hidden" name="cashpaymentinstrumentnumber" value="Cash Received">
                <input type="hidden" name="cashbank" value="Cash Received">
                <input type="hidden" name="cashbranchcode" value="Cash Received">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <center>
                                            <h2 id="typeheading">
                                            </h2>
                                            <hr>
                                        </center>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="invoice_no">Invoice
                                            No.</label>
                                        <input type="text" readonly value="New INV"
                                            class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="fname">Date &nbsp;<span class="text-danger">*</span></label>
                                        <input type="date" name="date" id="date" value="{{$mytime}}" max="{{$mytime}}"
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
                                        <input type="hidden" name="branch_id" id="branch_id" value="{{$branchname->id}}">
                                    </div>
                                    @endif
                                    <!-- Cash Received Debit Account will be daily cash -->

                                    <div class="col-md-6" id="debitaccount">
                                        <label for="fname">Credit Account Name<span class="text-danger">*</span></label>
                                        <select name="deb_user_id" id="deb_user_id"
                                            class="form-control form-control-sm modalsearch-dropdown users-dd">
                                            <option value="">Please Select</option>
                                            @foreach($userdebit as $list)
                                            <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                            @endforeach

                                        </select>
                                        <input type="hidden" name="debiter_id" id="debiter_id">
                                        <input type="hidden" name="debiter_role" id="debiter_role">
                                    </div>

                                    @else
                                    <div class="col-md-6">
                                        <label for="branchLabel">Branch</label>
                                        <input type="hidden" name="branch_id" id="branch_id"
                                            value="{{$branch_name->id}}">
                                        <input type="text" value="{{$branch_name->bran_name}}" readonly
                                            class="form-control form-control-sm">
                                    </div>
                                    <!-- Cash Received Debit Account will be daily cash -->
                                    <div class="col-md-6" id="debitaccount">
                                        <label for="fname">Credit Account Name<span class="text-danger">*</span></label>
                                        <select name="deb_user_id" id="deb_user_id"
                                            class="form-control form-control-sm modalsearch-dropdown users-dd">
                                            <option value="">Please Select</option>
                                            @foreach($userdebit as $list)
                                            <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="debiter_id" id="debiter_id">
                                        <input type="hidden" name="debiter_role" id="debiter_role">
                                    </div>

                                    @endif
                                    <div class="col-md-12">
                                        <label for="fname">Current Balance </label>
                                        <input type="text" class="form-control form-control-sm" id="debitsalepoint"
                                            value="0" readonly>
                                        <input type="hidden" name="debiter_balance" id="debiter_balance">
                                    </div>
                                   <!--  <div class="col-md-6">
                                        <label for="fname">Current Balance </label>
                                        <input type="text" class="form-control form-control-sm" id="creditsalepoint"
                                            readonly>
                                    </div> -->

                                    <div class="col-md-12">
                                        <label for="fname">Total Amount <span class="text-danger">*</span></label>
                                        <input type="text" name="amount" id="amount" class="bold-text" readonly
                                            style="font-size:18px;width:100%;height:30px;background-color: #e0e0e0;"
                                            required maxlength="14"
                                            oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                            onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                                    </div>
                                    <div class="col-md-12">
                                        <center>
                                            <br>
                                            <h4><strong><u>Expense Detail</u></strong></h4>
                                        </center>
                                        <form id="addtocartform">
                                            @csrf
                                            <div class="row">
                                                @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super
                                                Admin' ||
                                                Auth::user()->role === 'Manager')
                                                <!-- All Credit Account -->
                                                <div class="col-md-12" id="creditaccount">
                                                    <label for="fname">Debit Account Name<span
                                                            class="text-danger">*</span></label>
                                                    <select name="cred_user_id" id="cred_user_id"
                                                        class="form-control form-control-sm modalsearch-dropdown users-dd">
                                                        <option value="">Please Select</option>
                                                        @foreach($user as $list)
                                                        <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}
                                                        </option>
                                                        @endforeach

                                                    </select>
                                                    <input type="hidden" name="credit_id" id="credit_id">
                                                    <input type="hidden" name="credit_role" id="credit_role">
                                                </div>
                                                @else
                                                <!-- All Credit Account -->
                                                <div class="col-md-12" id="creditaccount">
                                                    <label for="fname">Debit Account Name<span
                                                            class="text-danger">*</span></label>
                                                    <select name="cred_user_id" id="cred_user_id"
                                                        class="form-control form-control-sm modalsearch-dropdown">
                                                        <option value="">Please Select</option>
                                                        @foreach($user as $list)
                                                        <option value="{{$list->id}}">{{$list->name}} | {{$list->role}}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" name="credit_id" id="credit_id">
                                                    <input type="hidden" name="credit_role" id="credit_role">
                                                </div>
                                                @endif
                                                <div class="col-md-6">
                                                    <label for="">Narration </label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="expense_description" id="expense_description" maxlength="254">
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">Amount <span class="text-danger">*</span></label>
                                                    <input type="text" name="expense_amount" id="expense_amount"
                                                        style="font-weight: bold;" class="form-control form-control-sm"
                                                        required maxlength="14" value="0"
                                                        oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                                        onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                                                </div>
                                                <div class="col-md-3">
                                                    <br>
                                                    <button type="submit" class="btn btn-sm btn-success ml-3"
                                                        id="addtocartbtn">Add
                                                    </button>
                                                </div>

                                            </div>
                                        </form>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <br>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="table-responsive mt-2">
                                                    <table class="table-bordered w-100"
                                                        style="max-height: 200px; overflow-y: auto; width: 100%; border: 1px solid black;"
                                                        id="expense_cart">
                                                        <thead style="border: 1px solid black;">
                                                            <tr style="border: 1px solid black;">
                                                                <th class="text-left" style="border: 1px solid black;">
                                                                    Sr#</th>
                                                                <th class="text-left" style="border: 1px solid black;">
                                                                    Expense Account</th>
                                                                <th class="text-left" style="border: 1px solid black;">
                                                                    Narration</th>
                                                                <th class="text-right" style="border: 1px solid black;">
                                                                    Amount
                                                                </th>
                                                                <th class="text-right" style="border: 1px solid black;">
                                                                    Action
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="expense_cart_tbl" style="border: 1px solid black;">
                                                        </tbody>
                                                    </table>


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Description </label>
                                        <textarea class="form-control form-control-sm" maxlength="255" col="3" rows="3"
                                            name="description" id="description"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <center>
                                            <br>
                                            <div class="modal-footer" id="addpaymentmodal-footer">
                                                <div class="d-flex float-right">
                                                    <button type="button" class="btn btn-sm btn-primary mr-2"
                                                        id="add_btn">Add
                                                        Expense</button>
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

                // Now make the second AJAX call
                $.ajax({
                    url: "{{ url('fetchdebitaccounterdata') }}",
                    type: "POST",
                    data: {
                        id: deb_user_id,
                        branch_id: $('#branch_id').val(),
                        debiter_id: result
                            .type_id, // Use the value obtained from the first call
                        debiter_role: result
                            .role, // Use the value obtained from the first call
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        if (result.debiter_balance) {
                            $('#debitsalepoint').val(result.debiter_balance
                                .toFixed(2));
                                $('#debiter_balance').val(result.debiter_balance);
                        } else if (result.debiter_balance) {
                            $('#debitsalepoint').val(result.debiter_balance
                                .toFixed(2));
                                $('#debiter_balance').val(result.debiter_balance);
                        } else {
                            $('#debitsalepoint').val('0');
                            $('#debiter_balance').val(result.debiter_balance);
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
});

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
    $('.modalsearch-dropdown').select2({
        // Add any options you need
    });
});

$(document).ready(function() {
    $('#branch_id').on('change', function() {
        var id = this.value;
        $("#deb_user_id").html('');
        $.ajax({
            url: "{{url('fetchbranchexpenseusers')}}",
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
    $('#branch_id').on('change', function() {
        var id = this.value;
        $("#cred_user_id").html('');
        $.ajax({
            url: "{{url('fetchbranchpettyexpenseusers')}}",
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
    /* $('#branch_id').on('change', function() {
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
                $('#debitsalepoint').val(result.dailycashaccount);

            }
        });
    }); */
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
$('#addtocartform').submit(function(e) {
    e.preventDefault();
    $('#addtocartbtn').attr('disabled', true);
    const fd = new FormData(this);
    $.ajax({
        method: 'post',
        url: "{{route('jvexpenseaddtocart')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 201) {
                swal("Warning!",
                    "Amount cannot be zero!", {
                        icon: "error",
                        buttons: {
                            confirm: {
                                className: 'btn btn-danger'
                            }
                        },
                    });
                $('#addtocartbtn').attr('disabled', false);
            } else if (res.status === 202) {
                swal("Warning!",
                    "Expense with the same account already exists in the cart", {
                        icon: "error",
                        buttons: {
                            confirm: {
                                className: 'btn btn-danger'
                            }
                        },
                    });
                $('#addtocartbtn').attr('disabled', false);
            } else if (res.status === 200) {
                $('#addtocartform')[0].reset();
                $('#cred_user_id').val('').trigger('change');
                $('#cred_user_id').focus();
                loadjvexpensecart();
                $('#addtocartbtn').attr('disabled', false);
            }
        },
        error: function(error) {
            console.log(error)
            alert('Something went wrong, Please contact to development team');
            $('#addtocartbtn').attr('disabled', false);
        }

    })
})
loadjvexpensecart();
//load purchase cart
function loadjvexpensecart() {
    $.ajax({
        url: "{{route('loadjvexpensecart')}}",
        method: 'get',
        success: function(res) {
            $('#expense_cart_tbl').html(res.cart);
            $("#amount").val(res.totalamount);
        }
    })
}
$(document).on('click', '.delete-expense', function() {
    const credit_id = $(this).data('credit_id');

    $.ajax({
        url: "{{ route('jvexpensedeletefromcart') }}",
        method: 'post',
        data: {
            credit_id: credit_id,
            _token: "{{ csrf_token() }}"
        },
        success: function(res) {
            if (res.status === 200) {
                loadjvexpensecart(); // Refresh the cart
            } else {
                swal("Error!", "Something went wrong. Please try again.", {
                    icon: "error",
                    buttons: {
                        confirm: {
                            className: 'btn btn-danger'
                        }
                    },
                });
            }
        },
        error: function(error) {
            console.log(error);
            swal("Error!", "Something went wrong. Please contact the development team.", {
                icon: "error",
                buttons: {
                    confirm: {
                        className: 'btn btn-danger'
                    }
                },
            });
        }
    });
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
    .col-md-6 {
      flex: 0 0 50%;
      max-width: 50%;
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
//add payment
$(document).on('click', '#add_btn', function(e) {
    e.preventDefault();
    $('#add_btn').attr('disabled', true);

    var date = $("#date").val();
    var debiter_id = $("#debiter_id").val();
    var debiter_role = $("#debiter_role").val();
    var branch_id = $("#branch_id").val();
    var amount = $("#amount").val();
    var description = $("#description").val();
    var debiter_balance = $("#debiter_balance").val();
    $.ajax({
        type: "POST",
        url: "{{ route('jvexpensecheckout') }}",
        data: {
            date: date,
            debiter_id: debiter_id,
            debiter_role: debiter_role,
            branch_id: branch_id,
            amount: amount,
            description: description,
            debiter_balance: debiter_balance,
            _token: '{{csrf_token()}}',
        },
        success: function(response) {
            if (response.status === 200) {
                $('#showmodal').modal('show');
                $('#printjvinvoice').html(response.invoice);
                jvexepnseemptycart();

            } else if (response.status === 201) {
                $('#add_btn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please add some expense to grid!',
                    'warning'
                )
            } else if (response.status === 202) {
                $('#add_btn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select branch first!',
                    'warning'
                )
            } else if (response.status === 203) {
                $('#add_btn').attr('disabled', false);
                swal(
                    'Warning',
                    'Please select credit account first!',
                    'warning'
                )
            }
            else if (response.status === 205) {
                $('#add_btn').attr('disabled', false);
                swal(
                    'Warning',
                    'The amount cannot be greater than the credit/petty cash Account balance!',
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

function jvexepnseemptycart() {
    $.ajax({
        url: "{{route('jvexepnseemptycart')}}",
        method: 'get',
        success: function() {
            loadjvexpensecart();
        }
    })
}
</script>

@endsection