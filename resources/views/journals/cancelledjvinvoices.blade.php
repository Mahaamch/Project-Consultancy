@extends('layouts.master')
@section('content')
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
<?php
use App\Models\TblBranch;
?>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Cancelled Payment Invoices List</h4>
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
                    <a href="#">Cancelled Payment Invoices List</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card  border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div id="progressBar" style="display: none;">
                        <div class="d-flex justify-content-center align-items-center"
                            style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5); z-index: 9999;">
                            <div class="progress-ring">
                                <div class="progress-circle"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row p-1">
                        
                        <div class="col-md-3 pt-1">
                            <label for=""><b>From</b></label>
                            <input type="date" id="from" value="{{$mytime}}" class="form-control form-control-sm"
                                onchange="fetchcancelledjvinvoiceslist();">

                        </div>
                        <div class="col-md-3 pt-1">
                            <label for=""><b>To</b></label>
                            <input type="date" value="{{$mytime}}" id="to" class="form-control form-control-sm"
                                onchange="fetchcancelledjvinvoiceslist();">
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive mt-2" id="show_all_cancelledinvoices">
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
    aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Payment Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <center>
                            <span><b id="branch_name"></b> | <span id="branch_address"></span></span><br>
                            <span id="branch_contact"></span>
                        </center>
                    </div>
                </div>
                <table class="table table-bordered">
                    <tr>
                        <th>Invoice#</th>
                        <td id="showinvoice_no"></td>
                    </tr>
                    <tr>
                        <th>Date</th>
                        <td id="date"></td>
                        <th>Voucher Type</th>
                        <td id="showtransaction_type"></td>
                    </tr>
                    <tr>
                        <th>Debit Account</th>
                        <td id="debit_account"></td>
                        <th>Depositer Name</th>
                        <td id="dep_name"></td>
                    </tr>
                    <tr>
                        <th>Depositer CNIC</th>
                        <td id="dep_cnic"></td>
                        <th>Credit Account</th>
                        <td id="credit_account"></td>
                    </tr>
                    <tr>
                        <th>Payment Type</th>
                        <td id="showpayment_type"></td>
                        <th>Depositer Contact#</th>
                        <td id="depositer_contact"></td>
                    </tr>
                    <tr>
                        <th>Bank</th>
                        <td id="bank"></td>
                        <th>Branch Code</th>
                        <td id="branch_code"></td>
                    </tr>
                    <tr>
                        <th>Amount</th>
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
<!-- Cancel Reason Modal -->

<div class="modal fade" id="cancelreason" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Cancelled Payment Invoice Detail</h5>
            </div>
            <div class="modal-body">
                <div class="container container1" id="Trade_view">
                    <div class="text-center">
                        <h4><b><u>Cancelled Payment Invoice Detail</u></b></h4>
                    </div>
                    <div id="header">
                        <center class="mt-3">
                            <span><b id="cancelbranch_name"></b> | <span id="cancelbranch_address"></span></span><br>
                            <span id="cancelbranch_contact"></span>
                        </center>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <small><strong>Payment Invoice Date :</strong>&nbsp;&nbsp;&nbsp;<span
                                    id="canceldate_show"></span></small>
                            <br>
                            <small><strong>Invoice# </strong>&nbsp;&nbsp;&nbsp;<span
                                    id="cancelinvoice_no"></span></small> <br>
                            <br>
                        </div>
                        <div class="col-md-6">
                            <small><strong>Cancelled Date :</strong>&nbsp;&nbsp;&nbsp;<span
                                    id="purchaseinvoicecanceldate"></span></small> <br>
                            <small><strong>Cancelled By :</strong>&nbsp;&nbsp;&nbsp;<span
                                    id="cancelledby"></span></small> <br>
                        </div>
                        <div class="col-md-12 mb-2">
                            <small><strong>Debiter :</strong>&nbsp;&nbsp;&nbsp;<span
                                    id="canceldebiter"></span></small>
                        </div>
                        <div class="col-md-12 mb-2">
                            <small><strong>Crediter :</strong>&nbsp;&nbsp;&nbsp;<span
                                    id="cancelcrediter"></span></small>
                        </div>
                        <div class="col-md-12">
                            <label><strong>Reason</strong></label>
                            <p id="reasom"></p>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
fetchcancelledjvinvoiceslist();

function fetchcancelledjvinvoiceslist() {
    // Show progress bar
    $('#progressBar').show();
    let from = $('#from').val();
    let to = $('#to').val();
    let branch_id = $('#branch_id').val();
    $.ajax({
        url: "{{route('fetchcancelledjvinvoiceslist')}}",
        method: 'get',
        data: {
            from: from,
            to: to,
            branch_id: branch_id,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            $('#progressBar').hide();
            $('#show_all_cancelledinvoices').html(res);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false, // Disable sorting
            });
        }
    })
}
$(document).on('click', '.showicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('journals.show')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            
            $("#showinvoice_no").html(res.journalvoucher.tempjv_invoice_no);
            // Assuming res.journalvoucher.orderrecord.date is in Y-m-d format
            var originalDate = res.journalvoucher.tempjv_date;
            var parts = originalDate.split("-");
            var formattedDate = parts[2] + "-" + parts[1] + "-" + parts[0];
            $("#date").html(formattedDate);
            $("#showtransaction_type").html(res.journalvoucher.tempjv_transaction_type);
            $("#debit_account").html(res.journalvoucher.tempjv_debiter);
            $("#credit_account").html(res.journalvoucher.tempjv_crediter);
            $("#showpayment_type").html(res.journalvoucher.tempjv_payment_type);
            $("#bank").html(res.journalvoucher.tempjv_bank);
            $("#dep_name").html(res.journalvoucher.tempjv_dep_name);
            $("#dep_cnic").html(res.journalvoucher.tempjv_dep_cnic);
            $("#depositer_contact").html(res.journalvoucher.tempjv_depositer_contact);
            $("#branch_code").html(res.journalvoucher.tempjv_branchcode);
            $("#amount").html(res.journalvoucher.tempjv_amount);
            $("#show_desc").html(res.journalvoucher.tempjv_description);
            if (res.journalvoucher.tempjv_expense_status === 'Y') {
                $("#invoice_detail").show();
                $("#invoice_detail").html(res.tempjv_invoice);
            } else {
                $("#invoice_detail").hide();
            }
        }
    });
});
// Cancel Invoice reason
$(document).on('click', '.showreasonIcon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showcanceljvinvoicereason')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#cancelinvoice_no").html(res.jvinvoice.tempjv_invoice_no);
            $("#reasom").html(res.jvinvoice.tempjv_cancel_reason);
            $("#cancelledby").html((res.usermaker.name ?? '--'));
            $("#canceldebiter").html(res.jvinvoice.tempjv_debiter);
            $("#cancelcrediter").html(res.jvinvoice.tempjv_crediter);

            // Assuming res.jvinvoice.date is in Y-m-d format
            var originalDate = res.jvinvoice.tempjv_date;
            var parts = originalDate.split("-");
            var formattedDate = parts[2] + "-" + parts[1] + "-" + parts[0];
            $("#canceldate_show").html(formattedDate);


            var canceloriginalDate = res.jvinvoice.tempjv_cancel_date;
            var cancelparts = canceloriginalDate.split("-");
            var cancelformattedDate = cancelparts[2] + "-" + cancelparts[1] + "-" + cancelparts[0];
            $("#purchaseinvoicecanceldate").html(cancelformattedDate);
            


        }
    });
});
</script>

@endsection