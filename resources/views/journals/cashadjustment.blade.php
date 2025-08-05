@extends('layouts.master')
@section('content')
<?php
use App\Models\TblBranch;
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
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Cash Adjustment</h4>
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
                    <a href="#">Cash Adjustment</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">


                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="dtp-form">From </label>
                                <input type="date" id="from" class="form-control form-control-sm"
                                    value="{{$mytime}}" onchange="fetchcashadjustmentlist();">
                            </div>
                            <div class="col-md-3">
                                <label for="dtp-to">To </label>
                                <input type="date" id="to" class="form-control form-control-sm" value="{{$mytime}}"
                                    onchange="fetchcashadjustmentlist();">
                            </div>
                           
                            <div class="col-md-3 float-right">
                                <br>
                                <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2 float-right"
                                    data-toggle="modal" data-target="#addModal">

                                    Add Cash Adjustment
                                </button>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive mt-2" id="show_all_cashadjustmentlist">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Cash Adjustment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="addform">
                    @csrf
                    <div class="row">

                       
                        <div class="col-md-12">
                            <label for="">Business Account</label>
                            <input type="text" readonly class="form-control form-control-sm" value="Daily Cash Account">
                        </div>
                        <input type="hidden" value="1" name="cashaccount_id">
                        <input type="hidden" value="Cash Account" name="role">
                        
                        <div class="col-md-12">
                            <label for="">Current Balance</label>
                            <input type="text" readonly class="form-control form-control-sm"
                                value="{{$singlebranchdailycashaccount}}" id="currentbalance">
                        </div>
                        
                        <div class="col-md-12">
                            <label for="">Date &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{$mytime}}"
                                required max="{{$mytime}}">
                        </div>
                        <div class="col-md-12">
                            <label for="">Transaction Type &nbsp;&nbsp;<strong
                                    class="text-danger">*</strong></label><br>
                            <label for="accesspayment"><input checked type="radio" id="accesspayment"
                                    name="transaction_type" value="Access Payment">&nbsp;Access Payment</label>
                            &nbsp;&nbsp;&nbsp;
                            <label for="shortagepayment"><input type="radio" id="shortagepayment"
                                    name="transaction_type" value="Shortage Payment">&nbsp;Shortage Payment</label>
                        </div>
                        <div class="col-md-12">
                            <label for="">Adjusted Amount &nbsp;&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" class="form-control form-control-sm" name="amount" value="0"
                                maxlength="14"
                                oninput="restrictDecimalPlaces(this, 11, 2); handleInput(this);handleInputChange(this);"
                                onkeyup="if (/[^0-9.]/g.test(this.value)) this.value = this.value.replace(/[^0-9.]/g,'')">
                        </div>
                        <div class="col-md-12">
                            <label for="">Remarks</label>
                            <textarea name="remarks" maxlength="250" cols="3" rows="3"
                                class="form-control form-control-sm"></textarea>
                        </div>


                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="addbtn">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showinvoiceicon" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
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
                <div id="printinvoice" class="printReciept">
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
    $('#branch_id').on('change', function() {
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
                $('#currentbalance').val(parseFloat(result.dailycashaccount).toFixed(2));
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
    // Initialize Select2 on the modal dropdown //for add
    $('.modalsearch-dropdown').select2({
        dropdownParent: $('#addModal') // Attach dropdown to the modal
    });

    // Optionally reinitialize when modal is shown
    $('#addModal').on('shown.bs.modal', function() {
        $('.modalsearch-dropdown').select2({
            dropdownParent: $('#addModal') // Ensure dropdown stays within modal
        });
    });
});
$('#addform').submit(function(e) {
    e.preventDefault();
    $("#addbtn").prop('disabled', true);
    const cd = new FormData(this);

    $.ajax({
        method: 'POST',
        url: "{{route('storecashadjustment')}}",
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                $("#branch_id").val('').trigger('change');
                cashadjustmentinvoice(res.invoice_no);
                $('#addform')[0].reset();
                $('#addModal').modal('hide');
                fetchcashadjustmentlist();
            } else if (res.status === 201) {
                swal({
                    title: 'Warning!',
                    text: 'Adjustment amount cannot be zero.',
                    icon: 'error'
                });
                $("#addbtn").prop('disabled', false);
            }
        },
        error: function() {
            swal({
                title: 'Error!',
                text: 'Something went wrong, Please contact to development team.',
                icon: 'error'
            });
            $("#addbtn").prop('disabled', false);
        }
    });
});
$(document).on('click', '.showinvoiceicon', function() {
    let invoice_no = $(this).attr('id');
    cashadjustmentinvoice(invoice_no)
})
function cashadjustmentinvoice(invoice_no) {
    var invoice_no = invoice_no
    $.ajax({
        method: 'get',
        url: "{{route('cashadjustmentinvoice')}}",
        data: {
            invoice_no: invoice_no,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            $('#printinvoice').html(res);
            $('#showinvoiceicon').modal('show');

        }
    })
}
fetchcashadjustmentlist();
//fetch table data
function fetchcashadjustmentlist() {
    let from = $('#from').val();
    let to = $('#to').val();
    let branch_id = $('#filterbranch_id').val();
    $.ajax({
        url: "{{route('fetchcashadjustmentlist')}}",
        method: 'get',
        data: {
            from: from,
            to: to,
            branch_id: branch_id,
            status: status,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            $('#show_all_cashadjustmentlist').html(res);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false, // Disable sorting
            });
        }
    })
}
function redirect_back() {
    window.location.href = '{{ route("cashadjustment") }}';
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