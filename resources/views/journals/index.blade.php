@extends('layouts.master')
@section('content')
<?php
use App\Models\TblBranch;
?>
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

.equal-btn {
    flex: 1;
    display: flex;
    justify-content: center;
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Payments List</h4>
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
                    <a href="#">Payments List</a>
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

                        <div class="row">
                            <div class="col-md-3">
                                <label for="dtp-form">From </label>
                                <input type="date" id="from" class="form-control form-control-sm"
                                    value="{{$firstDayOfMonth}}" onchange="fetchjournalvouchlist();">
                            </div>
                            <div class="col-md-3">
                                <label for="dtp-to">To </label>
                                <input type="date" id="to" class="form-control form-control-sm" value="{{$mytime}}"
                                    onchange="fetchjournalvouchlist();">
                            </div>

                            <div class="col-md-3">
                                <label for="dtp-form">Status</label>
                                <select class="form-control form-control-sm" id="status"
                                    onchange="fetchjournalvouchlist();">
                                    <option value="N">Not Finalized</option>
                                    <option value="Y">Finalized</option>
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="">Voucher Type: </label>
                                <select name="" id="type" onchange="fetchjournalvouchlist();"
                                    class="form-control form-control-sm search-dropdown">
                                    <option value="">Please Select</option>
                                    <option value="JV">JV</option>
                                    <option value="Cash Paid">Cash Paid</option>
                                    <option value="Cash Received">Cash Received</option>
                                    <option value="Bank Received">Bank Received</option>
                                    <option value="Bank Paid">Bank Paid</option>
                                    <option value="Expense">Expense</option>
                                    <option value="JV Adjustment">JV Adjustment</option>
                                </select>
                            </div>
                            <div class="col-md-9"></div>



                            
                            <div class="col-md-3">
                                <a href="{{route('journals.transferpayment')}}"
                                    class="btn btn-sm btn-primary btn-round float-right mt-4 p-1 pl-2 pr-2"
                                    id="transferpayment">Add Journal Voucher</a>
                            </div>
                            
                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive mt-2" id="show_all_journalvoucher">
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
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">JV Detail</h5>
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
<!-- JV Approval modal -->
<div class="modal fade" id="jvapproval" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">JV Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- <div class="col-md-12">
                        <center>
                            <span><b id="approvalbranch_name"></b> | <span
                                    id="approvalbranch_address"></span></span><br>
                            <span id="approvalbranch_contact"></span>
                        </center>
                    </div> -->
                </div>
                <table class="table table-bordered">
                    <tr>
                        <th>Invoice#</th>
                        <td id="approvalinvoice_no"></td>

                    </tr>
                    <tr>
                        <th>Date</th>
                        <td id="approvaldate"></td>
                        <th>Voucher Type</th>
                        <td id="approvaltransaction_type"></td>

                    </tr>
                    <tr>
                        <th>Debit Account</th>
                        <td id="approvaldebit_account"></td>
                        <th>Depositer Name</th>
                        <td id="approvaldep_name"></td>

                    </tr>
                    <tr>
                        <th>Depositer CNIC</th>
                        <td id="approvaldep_cnic"></td>
                        <th>Credit Account</th>
                        <td id="approvalcredit_account"></td>

                    </tr>
                    <tr>
                        <th>Payment Type</th>
                        <td id="approvalpayment_type"></td>
                        <th>Depositer Contact#</th>
                        <td id="approvaldepositer_contact"></td>

                    </tr>
                    <tr>
                        <th> Bank</th>
                        <td id="approvalbank"></td>
                        <th>Branch Code</th>
                        <td id="approvalbranch_code"></td>

                    </tr>
                    <tr>
                        <th> Amount</th>
                        <td id="approvalamount" class="bold-text" style="font-size:18px;"></td>

                    </tr>

                </table>
                <div class="table-responsive mb-1" id="approvedinvoice_detail">
                    <h4 class="text-center">Loading...</h4>
                </div>
                <table class="table table-bordered">
                    <tr>
                        <th>Description</th>
                    </tr>
                    <tr>
                        <td class="text-left text-wrap" style="white-space: normal" id="approval_desc"></td>
                    </tr>
                </table>
                <div class="row">
                    <div class="col-md-12">
                        <input type="hidden" id="approval_invoice_no">
                        <input type="hidden" id="crediterrole">
                        <input type="hidden" id="debiterrole">
                        <input type="hidden" id="approval_amount">
                        <input type="hidden" id="approvalcrediterid">
                        <input type="hidden" id="approvaldebiterid">
                        <input type="hidden" id="currentdate">
                    </div>
                    <div class="col-md-12">
                        <center>
                            <br>
                            <button type="button" class="btn btn-sm btn-success" id="approved">Approved</button>
                            <button type="button" class="btn btn-sm btn-success" id="expenseapproved"
                                style="display:none">Approved</button>

                            <a href="{{ route('editjv', ['id' => '__jv_id__']) }}" class="btn btn-sm btn-primary"
                                id="editid">Edit</a>

                            <a href="{{ route('editjvexpense', ['id' => '__jv_id__']) }}" class="btn btn-sm btn-primary"
                                style="display:none" id="editexpenseid">Edit</a>


                        </center>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- invoice modal -->
<div class="modal fade" id="showinvoicemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true" data-backdrop="static">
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
<!-- Cancel Journal Voucher Invoice Modal -->
<div class="modal fade" id="cancelinvoice" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Cancel Journal Voucher Invoice</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container container1" id="Trade_view">
                    <div class="text-center">
                        <h4><b><u>Cancel Journal Voucher Invoice</u></b></h4>
                    </div>
                    <!-- <div id="header">
                        <center class="mt-3">
                            <span><b id="cancelbranch_name"></b> | <span id="cancelbranch_address"></span></span><br>
                            <span id="cancelbranch_contact"></span>
                        </center>
                    </div> -->
                    <div class="row">
                        <div class="col-md-12">
                            <small><strong>Invoice Date :</strong>&nbsp;&nbsp;&nbsp;<span
                                    id="canceldate_show"></span></small> <br>
                            <small><strong>Invoice# </strong>&nbsp;&nbsp;&nbsp;<span
                                    id="cancelinvoice_no"></span></small> <br>
                            <small><strong>Debiter Account :</strong>&nbsp;&nbsp;&nbsp;<span
                                    id="canceldebiteraccount_name"></span></small> <br>
                            <small><strong>Crediter Account :</strong>&nbsp;&nbsp;&nbsp;<span
                                    id="cancelcrediteraccount_name"></span></small> <br>
                        </div>

                    </div>
                    <form id="cancelinvoiceform">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <input type="hidden" name="journalvoucherinvoice_no" id="journalvoucherinvoice_no">
                                <label for="">Reason <span class="text-danger">*</span></label>
                                <textarea rows="3" cols="3" required name="cancel_reason" id="cancel_reason"
                                    class="form-control form-control-sm" maxlength="255"></textarea>
                            </div>
                            <div class="col-md-12">
                                <center>
                                    <br>
                                    <button type="submit" class="btn btn-sm btn-danger mr-2" id="add_btn">Cancel
                                        Journal Voucher
                                        Invoice
                                    </button>
                                </center>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="directfinalizeshowmodal" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static">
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
                <div id="printeditjvinvoice" class="printReciept">
                    <!-- rendering -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<!-- Include Select2 library -->
<script>
fetchjournalvouchlist();

function fetchjournalvouchlist() {
    // Show progress bar
    $('#progressBar').show();
    let from = $('#from').val();
    let to = $('#to').val();
    let status = $('#status').val();
    let branch_id = $('#branch_id').val();
    let type = $('#type').val();
    $.ajax({
        url: "{{route('fetchjournalvouchlist')}}",
        method: 'get',
        data: {
            from: from,
            to: to,
            status: status,
            branch_id: branch_id,
            type: type,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            // Hide progress bar
            $('#progressBar').hide();
            $('#show_all_journalvoucher').html(res);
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
/* JV Approval data */
$(document).on('click', '.jvapproval', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('journals.jvapprovaldetail')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            
            $("#approvalinvoice_no").html(res.journalvoucher.tempjv_invoice_no);
            $("#approval_invoice_no").val(res.journalvoucher.tempjv_invoice_no);
            $("#crediterrole").val(res.journalvoucher.tempjv_cred_role ?? 'Nill');
            $("#debiterrole").val(res.journalvoucher.tempjv_deb_role ?? 'Nill');
            $("#approvalcrediterid").val(res.journalvoucher.tempjv_cred_id ?? 'Nill');
            $("#approvaldebiterid").val(res.journalvoucher.tempjv_deb_id ?? 'Nill');
            // Get the current date and time
            var currentDate = new Date();

            // Format the date as needed (in this case, assuming "YYYY-MM-DD" format)
            var formattedDate = currentDate.toISOString().split('T')[0];

            var jvId = res.journalvoucher.id;

            // Update the href with the JV ID
            var newHref = $("#editid").attr("href").replace('__jv_id__', jvId);
            $("#editid").attr("href", newHref);
            // Update the href with the JV ID
            var newexpenseHref = $("#editexpenseid").attr("href").replace('__jv_id__', jvId);
            $("#editexpenseid").attr("href", newexpenseHref);

            // Set the value of #currentdate element to the current date
            $("#currentdate").val(formattedDate);
            var originalDate = res.journalvoucher.tempjv_date;
            var parts = originalDate.split("-");
            var formattedDateapproval = parts[2] + "-" + parts[1] + "-" + parts[0];
            $("#approvaldate").html(formattedDateapproval);
            $("#approvaltransaction_type").html(res.journalvoucher.tempjv_transaction_type);
            $("#approvaldebit_account").html(res.journalvoucher.tempjv_debiter);
            $("#approvalcredit_account").html(res.journalvoucher.tempjv_crediter);
            $("#approvalpayment_type").html(res.journalvoucher.tempjv_payment_type);
            $("#approvalbank").html(res.journalvoucher.tempjv_bank);
            if (res.journalvoucher.tempjv_dep_name) {
                $("#approvaldep_name").html(res.journalvoucher.tempjv_dep_name);
            } else {
                $("#approvaldep_name").html('--');
            }
            if (res.journalvoucher.tempjv_dep_cnic) {
                $("#approvaldep_cnic").html(res.journalvoucher.tempjv_dep_cnic);
            } else {
                $("#approvaldep_cnic").html('--');
            }
            if (res.journalvoucher.tempjv_depositer_contact) {
                $("#approvaldepositer_contact").html(res.journalvoucher.tempjv_depositer_contact);
            } else {
                $("#approvaldepositer_contact").html('NIILL');
            }
            $("#approvalamount").html(res.journalvoucher.tempjv_amount);
            $("#approval_amount").val(res.journalvoucher.tempjv_amount);
            if (res.journalvoucher.tempjv_description) {
                $("#approval_desc").html(res.journalvoucher.tempjv_description);
            } else {
                $("#approval_desc").html('--');
            }
            if (res.journalvoucher.tempjv_expense_status === 'Y') {
                $("#editexpenseid").show();
                $("#approved").hide();
                $("#expenseapproved").show();
                $("#editid").hide();
                $("#approvedinvoice_detail").show();
                $("#approvedinvoice_detail").html(res.tempjv_invoice);
            } else {
                $("#approvedinvoice_detail").hide();
                $("#approved").show();
                $("#editexpenseid").hide();
                $("#expenseapproved").hide();
                $("#editid").show();
            }
        }
    });
});
// jv approved
$(document).on('click', '#approved', function(e) {
    e.preventDefault();
    $("#approved").prop('disabled', true);
    var invoice_no = $("#approval_invoice_no").val();
    var cred_role = $("#crediterrole").val();
    var deb_role = $("#debiterrole").val();
    var amount = $("#approval_amount").val();
    var cred_id = $("#approvalcrediterid").val();
    var deb_id = $("#approvaldebiterid").val();
    var date = $("#currentdate").val();
    $.ajax({
        url: "{{route('journals.jvapproved')}}",
        method: 'post',
        data: {
            invoice_no: invoice_no,
            cred_role: cred_role,
            deb_role: deb_role,
            amount: amount,
            cred_id: cred_id,
            deb_id: deb_id,
            date: date,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            if (res.status === 200) {
                $('#jvapproval').modal('hide');

                fetchjournalvouchlist();
                $('#directfinalizeshowmodal').modal('show');
                $('#printeditjvinvoice').html(res.invoice);
            } else if (res.status === 204) {
                $('#approved').attr('disabled', false);
                swal(
                    'Warning',
                    'The invoice data already exist!',
                    'warning'
                )
            } else if (res.status === 205) {
                $('#approved').attr('disabled', false);
                swal(
                    'Warning',
                    'The amount cannot be greater than the Daily Cash Account balance!',
                    'warning'
                )
            } else if (res.status === 206) {
                $('#approved').attr('disabled', false);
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
            $("#approved").prop('disabled', false);
        }
    })

})
//jv expense direct approved
$(document).on('click', '#expenseapproved', function(e) {
    $("#expenseapproved").prop('disabled', true);
    e.preventDefault();
    var invoice_no = $("#approval_invoice_no").val();
    var cred_role = $("#crediterrole").val();
    var deb_role = $("#debiterrole").val();
    var amount = $("#approval_amount").val();
    var cred_id = $("#approvalcrediterid").val();
    var deb_id = $("#approvaldebiterid").val();
    var date = $("#currentdate").val();
    $.ajax({
        url: "{{route('jvexpensedirectapproved')}}",
        method: 'post',
        data: {
            invoice_no: invoice_no,
            cred_role: cred_role,
            deb_role: deb_role,
            amount: amount,
            cred_id: cred_id,
            deb_id: deb_id,
            date: date,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            if (res.status === 200) {
                $('#jvapproval').modal('hide');

                fetchjournalvouchlist();
                $('#directfinalizeshowmodal').modal('show');
                $('#printeditjvinvoice').html(res.invoice);
            } else if (res.status === 204) {
                $('#expenseapproved').attr('disabled', false);
                swal(
                    'Warning',
                    'The invoice data already exist!',
                    'warning'
                )
            } else if (res.status === 205) {
                $('#expenseapproved').attr('disabled', false);
                swal(
                    'Warning',
                    'The amount cannot be greater than the Credit/Petty Cash Account balance!',
                    'warning'
                )
            }

        },
        error: function(error) {
            console.log(error)
            alert('Something went wrong, Please contact to development team');
            $("#expenseapproved").prop('disabled', false);
        }
    })

})
/* Show invoice data */
$(document).on('click', '.showinvoiceicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showprepostjvinvoice')}}",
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
$(document).on('click', '.cancelicon', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('canceljournalvoucherinvoicedata')}}",
        data: {
            id: id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {

            $("#cancelinvoice_no").html(res.journalvoucher.tempjv_invoice_no);
            $("#journalvoucherinvoice_no").val(res.journalvoucher.tempjv_invoice_no);
            $("#canceldebiteraccount_name").html(res.journalvoucher.tempjv_debiter);
            $("#cancelcrediteraccount_name").html(res.journalvoucher.tempjv_crediter);

            // Assuming res.purchaseinvoice.date is in Y-m-d format
            var originalDate = res.journalvoucher.tempjv_date;
            var parts = originalDate.split("-");
            var formattedDate = parts[2] + "-" + parts[1] + "-" + parts[0];

            $("#canceldate_show").html(formattedDate);


        }
    });
});
$(document).on('click', '#add_btn', function(e) {
    e.preventDefault();
    let journalvoucherinvoice_no = $('#journalvoucherinvoice_no')
.val(); // Get the invoice number from the hidden input
    let reason = $('textarea[name="cancel_reason"]').val(); // Get the reason from the textarea

    swal({
        icon: "info",
        title: 'Are you sure?',
        text: "Do you really want to cancel this journal voucher invoice!",
        type: 'warning',
        buttons: {
            cancel: {
                text: 'No', // Change the text from "Cancel" to "No"
                visible: true,
                className: 'btn btn-danger'
            },
            confirm: {
                text: 'Yes, Cancel it!',
                className: 'btn btn-success'
            }
        }
    }).then((Delete) => {
        if (Delete) {
            $.ajax({
                method: 'post',
                url: "{{route('storecanceljournalvoucherinvoice')}}",
                data: {
                    journalvoucherinvoice_no: journalvoucherinvoice_no,
                    reason: reason, // Include the reason in the data
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        swal(
                            'Cancelled!',
                            'Journal voucher invoice has been cancelled successfully.',
                            'success'
                        );
                        $("#cancelinvoice").modal('hide');
                        $("#cancel_reason").val('');

                        fetchjournalvouchlist();
                    } else if (res.status === 201) {
                        swal(
                            'Warning',
                            'Please enter reason first...!',
                            'warning'
                        );
                    }
                }
            });
        }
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