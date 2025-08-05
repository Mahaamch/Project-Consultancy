@extends('layouts.master')
@section('content')
<style>
.bold-text {
    font-weight: bold;

}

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
<?php
use App\Models\TblBranch;
?>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Approved Payments List</h4>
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
                    <a href="#">Approved Payments List</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div id="progressBar" style="display: none;">
                    <div class="d-flex justify-content-center align-items-center"
                        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5); z-index: 9999;">
                        <div class="progress-ring">
                            <div class="progress-circle"></div>
                        </div>
                    </div>
                </div>
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 l-3">

                        <div class="d-flex align-items-center">
                            
                            <div class="mx-1">
                                <label for="dtp-form">From :</label>
                                <input type="date" id="from" class="form-control form-control-sm" value="{{$firstDayOfMonth}}"
                                    onchange="fetchapprovedpaymentlist();">
                            </div>
                            <div class="mx-1">
                                <label for="dtp-to">To :</label>
                                <input type="date" id="to" class="form-control form-control-sm" value="{{$mytime}}"
                                    onchange="fetchapprovedpaymentlist();">
                            </div>

                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive mt-2" id="show_all_approvedpayments">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Approved Payment Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- <div class="col-md-12">
                        <center>
                            <span><b id="branch_name"></b> | <span id="branch_address"></span></span><br>
                            <span id="branch_contact"></span>
                        </center>
                    </div> -->
                </div>
                <table class="table table-bordered">

                    <tr>
                        <th></th>
                        <td></td>
                    </tr>
                    <tr>
                        <th>Invoice#</th>
                        <td id="showinvoice_no"></td>
                        <th>Date</th>
                        <td id="date"></td>
                    </tr>
                    <tr>
                        <th>Voucher Type</th>
                        <td id="showtransaction_type"></td>
                        <th>Debit Account</th>
                        <td id="debit_account"></td>
                    </tr>
                    <tr>
                        <th>Depositer Name</th>
                        <td id="dep_name"></td>
                        <th>Depositer CNIC</th>
                        <td id="dep_cnic"></td>
                    </tr>
                    <tr>
                        <th>Credit Account</th>
                        <td id="credit_account"></td>
                        <th>Payment Type</th>
                        <td id="showpayment_type"></td>
                    </tr>
                    <tr>
                        <th>Depositer Contact#</th>
                        <td id="depositer_contact"></td>
                        <th> Bank</th>
                        <td id="bank"></td>
                    </tr>
                    <tr>
                        <!-- <th>Branch Code</th>
                        <td id="branch_code"></td> -->
                        <th></th>
                        <td></td>
                        <th> Amount</th>
                        <td id="amount" class="bold-text" style="font-size:18px;"></td>
                    </tr>
                </table>
                <div class="table-responsive mb-1" id="invoice_detail">
                    <h4 class="text-center">Loading...</h4>
                </div>
                <table class="table table-bordered">
                    <tr>
                        <th>Description</th>
                    </tr>
                    <tr>
                        <td class="text-left text-wrap" style="white-space: normal" id="show_desc"></td>
                    </tr>
                </table>

            </div>
        </div>
    </div>
</div>
<!-- invoice modal -->
<div class="modal fade" id="showinvoicemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Invoice</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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
fetchapprovedpaymentlist();

function fetchapprovedpaymentlist() {
    // Show progress bar
    $('#progressBar').show();
    let from = $('#from').val();
    let to = $('#to').val();
    let branch_id = $('#branch_id').val();
    $.ajax({
        url: "{{route('fetchapprovedpaymentlist')}}",
        method: 'get',
        data: {
            from: from,
            to: to,
            branch_id: branch_id,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            // Hide progress bar
            $('#progressBar').hide();
            $('#show_all_approvedpayments').html(res);
            $('#example').DataTable({
        "pageLength": 10,
        "ordering": false, // Disable sorting
    });
        }
    })
}
/* Show data */
$(document).on('click', '.showicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showapprovedpayment')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            
            $("#showinvoice_no").html(res.approvedpayment.jv_invoice_no);
            $("#date").html(res.approvedpayment.jv_date);
            $("#showtransaction_type").html(res.approvedpayment.jv_transaction_type);
            $("#debit_account").html(res.approvedpayment.jv_debiter);
            $("#credit_account").html(res.approvedpayment.jv_crediter);
            $("#showpayment_type").html(res.approvedpayment.jv_payment_type);
            $("#bank").html(res.approvedpayment.jv_bank);
            if (res.approvedpayment.jv_dep_name) {
                $("#dep_name").html(res.approvedpayment.jv_dep_name);
            } else {
                $("#dep_name").html('--');
            }
            if (res.approvedpayment.jv_dep_cnic) {
                $("#dep_cnic").html(res.approvedpayment.jv_dep_cnic);
            } else {
                $("#dep_cnic").html('--');
            }
            if (res.approvedpayment.jv_depositer_contact) {
                $("#depositer_contact").html(res.approvedpayment.jv_depositer_contact);
            } else {
                $("#depositer_contact").html('--');
            }
            $("#amount").html(res.approvedpayment.jv_amount);
            if (res.approvedpayment.description) {
                $("#show_desc").html(res.approvedpayment.jv_description);
            } else {
                $("#show_desc").html('--');
            }
            if (res.approvedpayment.jv_expense_status === 'Y') {
                $("#invoice_detail").show();
                $("#invoice_detail").html(res.jv_invoice);
            } else {
                $("#invoice_detail").hide();
            }
        }
    });
});
/* Show invoice data */
$(document).on('click', '.showinvoiceicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showpostjvinvoice')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#printjvinvoice').html(res.invoice);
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
</script>
@endsection