@extends('layouts.master')
@section('content')
<?php
use Carbon\Carbon;
$currentDateTime = Carbon::now('Asia/Karachi')->format('d-m-Y h:i A');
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
            <h4 class="page-title">Expense Account Report</h4>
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
                    <a href="#">Expense Account Report</a>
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
                        <div class="card-body ml-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-radio-label">
                                        <input class="form-radio-input" type="radio" id="all_expense_account"
                                            value="all_expense_account" name="expenseaccount" checked onchange="expenseaccountreport()"
                                            >
                                        <span class="form-radio-sign">All Expense Account</span>
                                    </label>
                                    <br>
                                    <label class="form-radio-label">
                                        <input class="form-radio-input" type="radio" name="expenseaccount"
                                            id="sngl_expense_account" value="sngl_expense_account" onchange="expenseaccountreport()"
                                            >
                                        <span class="form-radio-sign">Single Account</span>
                                    </label>
                                </div>
                                @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' ||
                                Auth::user()->role === 'Manager')
                                <!-- <div class="col-md-3" id="branch_div">
                                    <label for=""><b>Branch:</b></label>
                                    <select class="form-control form-control-sm" id="branch_id"
                                        >
                                        <option value="">Main Head Office</option>
                                        @foreach($branches as $list)
                                        <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                        @endforeach
                                    </select>
                                </div> -->
                                <div class="col-md-9">
                                    <b class="mb-2"> Business Account Name : </b><br>
                                    <select name="firstfilter" class="tcal form-control form-control-sm search-dropdown"
                                        style="width:100%" id="expense_acc_id" disabled
                                        >
                                        <option value="">Please Select</option>
                                        @foreach($expenseaccount as $list)
                                        <option value="{{$list->id}}">{{$list->bussiness_name}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                @else
                                <div class="col-md-9">
                                    <b class="mb-2"> Business Account Name : </b><br>
                                    <select name="firstfilter" class="tcal form-control form-control-sm search-dropdown"
                                        style="width:100%" id="expense_acc_id" disabled
                                        >
                                        <!-- rendering -->
                                        <option value="">Please Select</option>
                                        @foreach($expenseaccount as $list)
                                        <option value="{{$list->id}}">{{$list->bussiness_name}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif

                                <div class="col-md-3">
                                    <label for="dtp-form"><b>From :</b></label>
                                    <input type="date" name="dtp-from" id="expense_acc_dtp_from" disabled
                                        class="form-control form-control-sm" 
                                        value="{{$mytime}}">
                                </div>
                                <div class="col-md-3">
                                    <label for="dtp-to"><b>To :</b></label>
                                    <input type="date" name="dtp-to" id="expense_acc_dtp_to" disabled
                                        class="form-control form-control-sm" 
                                        value="{{$mytime}}">
                                </div>
                                <div class="col-md-2" id="singlesuppliersearch_div">
                                    <button class="btn btn-sm btn-primary mt-4" onclick="expenseaccountreport();">
                                        Search
                                        <i class="fa fa-search"></i></button>
                                </div>

                            </div>
                            <div id="header">
                                <center class="mt-2">
                                    <h3 class="panel-title mx-auto">
                                        <strong><u>{{$rpt_data->Bus_Name ?? 'Technic Mentors'}}</u></strong>
                                    </h3>
                                    <span><b id="branch_name">{{$rpt_data->Bus_Name ?? 'Technic Mentors'}}</b> | <span
                                            id="branch_address">{{$rpt_data->Bus_Address ?? 'Mumtaz Market Gujranwala'}}</span></span><br>
                                    <span id="branch_contact">{{$rpt_data->Bus_Contact1 ?? '+923 111 122 144'}}</span>
                                    <h3 class="panel-title mx-auto"><strong><u id="rpt_name">Report
                                                Name</u></strong></h3>
                                </center>
                            </div>
                            <div id="myDiv">
                                <div class="row" id="expenseaccountdata">
                                    <div class="col-md-3">
                                        <table class="table-sm table-condensed w-100 lnies">
                                            <tr class="lines">
                                                <th class="lines">Party Code:</th>
                                                <th class="lines" id="partycode"></th>
                                            </tr>
                                            <tr class="lines">
                                                <th class="lines">Expense Account:</th>
                                                <th class="lines" id="expenseaccountname"></th>
                                            </tr>
                                            <tr class="lines">
                                                <td class="lines">Sale Point:</td>
                                                <td class="lines" id="salespoint"></td>
                                            </tr>
                                        </table>
                                        <br>
                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-3">
                                        <table class="table-sm table-condensed w-100 lnies">
                                            <tr class="lines">
                                                <th class="lines">C/Balance:</th>
                                                <th class="lines" id="closingbalance"></th>
                                            </tr>
                                            <tr class="lines">
                                                <td class="lines">From:</td>
                                                <td class="lines" id="fromdate"></td>
                                            </tr>
                                            <tr class="lines">
                                                <td class="lines">To:</td>
                                                <td class="lines" id="todate"></td>
                                            </tr>
                                        </table>
                                        <br>
                                    </div>
                                </div>

                                <div class="row" id="parameterDiv">
                                    <div class="col-md-7">
                                        <b>Branch : <span id="branchname"></span></b>
                                    </div>
                                    <div class="col-md-5">
                                        <b class="float-right mr-1" style="text-align:right">Report Generated At</b><br>
                                        <b class="float-right mr-1" style="text-align:right">{{$currentDateTime}}</b>
                                    </div>
                                </div>
                                <div class="table-responsive mt-2" id="show_all_fetchexpenseaccountreport">
                                    <h6 class="text-center text-secondary ">Loading...</h6>
                                </div>
                            </div>
                            <div id="footer"></div>

                            <center>
                                <br>
                                <button class="btn btn-success btn-sm" id="allprint" onclick="printallDiv()"><i
                                        class="fa fa-print" aria-hidden="true"></i>
                                    Print</button>
                                <button class="btn btn-success btn-sm" id="singleprint" style="display: none;"
                                    onclick="printexpenseaccountDiv()"><i class="fa fa-print" aria-hidden="true"></i>
                                    Print</button>
                                <!-- <button class="btn btn-primary btn-sm" onclick="downloadPDF()"><i class="fa fa-download"
                                        aria-hidden="true"></i>
                                    Download PDF</button> -->
                            </center>
                        </div>
                    </div><!-- /.card -->
                </div>

            </div>
            <!-- /.row -->
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
$(document).ready(function() {


    //fetching and conditions 
    $("input[type='radio']").change(function() {
        if ($(this).val() == "all_expense_account") {
            $("#expense_acc_id").prop('disabled', true);
            $("#expense_acc_dtp_from").prop('disabled', true);
            $("#expense_acc_dtp_to").prop('disabled', true);
        } else {
            $("#expense_acc_id").prop('disabled', false);
            $("#expense_acc_dtp_from").prop('disabled', false);
            $("#expense_acc_dtp_to").prop('disabled', false);
        }
    });
})


$(document).ready(function() {
    $('#example').DataTable();
});
expenseaccountreport();

function expenseaccountreport() {
    var expenseaccount = null;
    var expenseaccount_name = 'All Expense Account';
    // Show progress bar
    $('#progressBar').show();
    var route_url = 'fetchexpenditureaccountreport';
    var from = $('#expense_acc_dtp_from').val();
    var to = $('#expense_acc_dtp_to').val();
    var branch_id = $('#branch_id').val();
    if ($("#sngl_expense_account:checked").val()) {
        route_url = 'fetchsingleexpenseaccount';
        expenseaccount = $('#expense_acc_id').val();
        expenseaccount_name = $("#expense_acc_id option:selected").text();
    } else {
        expenseaccount = null;
        from = "";
        to = "";
    }
    $.ajax({
        url: route_url,
        method: 'post',
        data: {
            expenseaccount_id: expenseaccount,
            from: from,
            to: to,
            branch_id: branch_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            // Hide progress bar
            $('#progressBar').hide();
            if (res.role === 'Super Admin' || res.role === 'Admin' || res.role === 'Manager') {
                if (branch_id) {
                    $("#branch_name").html(res.branch.bran_name);
                    $("#branch_address").html(res.branch.bran_address);
                    $("#branch_contact").html(res.branch.bran_contact);
                } else {
                    if (res.rpt_data) {
                        $("#branch_name").html(res.rpt_data.Bus_Name);
                        $("#branch_address").html(res.rpt_data.Bus_Address);
                        $("#branch_contact").html(res.rpt_data.Bus_Contact1);
                    } else {
                        $("#branch_name").html('Technic Mentors');
                        $("#branch_address").html('Mumtaz Market Gujranwala');
                        $("#branch_contact").html('+923 111 122 144');
                    }
                }
            } else {
                $("#branch_name").html(res.branch.bran_name);
                $("#branch_address").html(res.branch.bran_address);
                $("#branch_contact").html(res.branch.bran_contact);
            }
            $('#show_all_fetchexpenseaccountreport').html(res.output);

            if (expenseaccount != null) {

                $('#fromdate').html(`${moment(from).format('DD-MMM-YYYY')}`);
                $('#todate').html(`${moment(to).format('DD-MMM-YYYY')}`);
                $('#expenseaccountdata').show(); // Show the table if transporter is truthy
                $('#parameterDiv').hide(); // Show the table if transporter is truthy
                $('#allprint').hide(); // Show the table if transporter is truthy
                $('#singleprint').show(); // Show the table if transporter is truthy
                $('#rpt_param').hide(); // Show the table if transporter is truthy
                $('#rpt_from').hide();
                $('#rpt_to').hide();
                $('#closingbalance').html(res.closingbalance.toFixed(2));
                $('#expenseaccountname').html(expenseaccount_name);
                $.ajax({
                    url: "{{ url('expenseaccountledgerdata') }}",
                    type: "get",
                    data: {
                        id: expenseaccount,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#partycode').html(result
                            .registeration_no); // Assuming registeration_no is the Party Code
                        $('#salespoint').html(result.area); // Assuming area is the Sale Point
                    }
                });
            } else {
                $('#rpt_from').html("");
                $('#rpt_to').html("");
                $('#rpt_param').show();
                $('#rpt_from').show();
                $('#rpt_to').show();
                $('#expenseaccountdata').hide(); // hide the table if customer is truthy
                $('#parameterDiv').show(); // hide the table if customer is truthy
                $('#allprint').show(); // hide the table if customer is truthy
                $('#singleprint').hide(); // hide the table if customer is truthy
            }
            $('#rpt_name').html(res.rpt_name);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false,
            });
            $('#branchname').html(res.branch.bran_name ?? 'All Branches');
        },
        error: function(xhr, status, error) {
            // Hide progress bar on error
            $('#progressBar').hide();
            // Handle error
            console.error(xhr.responseText);
        }
    })
}

function downloadPDF() {
    var expenseaccount_id = null;
    var expenseaccount_name = 'All Expense Account';
    // Show progress bar
    $('#progressBar').show();
    var route_url = 'downloadallexpenseaccountreportPDF';
    var from = $('#expense_acc_dtp_from').val();
    var to = $('#expense_acc_dtp_to').val();
    var branch_id = $('#branch_id').val();
    if ($("#sngl_expense_account:checked").val()) {
        route_url = 'downloadsingleexpenseaccountreportPDF';
        expenseaccount_id = $('#expense_acc_id').val();
        expenseaccount_name = $("#expense_acc_id option:selected").text();
    } else {
        expenseaccount_id = null;
        from = "";
        to = "";
    }

    // Add the filters to the URL
    var url = route_url + "?expenseaccount_id=" + expenseaccount_id + "&from=" + from +
        "&to=" + to +
        "&branch_id=" + branch_id;
    if ($("#sngl_expense_account:checked").val()) {
        // Make an AJAX request to download the PDF file
        $.ajax({
            url: url,
            type: 'GET',
            xhrFields: {
                responseType: 'blob' // Set the response type to blob to handle binary data
            },
            success: function(response, status, xhr) {
                // Hide progress bar
                $('#progressBar').hide();

                // Create a Blob object from the binary data
                var blob = new Blob([response], {
                    type: 'application/pdf'
                });

                // Create a temporary URL for the Blob object
                var url = window.URL.createObjectURL(blob);

                // Create a link element to trigger the download
                var a = document.createElement('a');
                a.href = url;
                a.download = 'singleexpenseaccountreport.pdf';

                // Append the link element to the document body and trigger the download
                document.body.appendChild(a);
                a.click();

                // Cleanup
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
            },
            error: function(xhr, status, error) {
                // Hide progress bar
                $('#progressBar').hide();
                // Handle error
                console.error('Error downloading PDF:', error);
            }
        });
    } else {
        // Make an AJAX request to download the PDF file
        $.ajax({
            url: url,
            type: 'GET',
            xhrFields: {
                responseType: 'blob' // Set the response type to blob to handle binary data
            },
            success: function(response, status, xhr) {
                // Hide progress bar
                $('#progressBar').hide();

                // Create a Blob object from the binary data
                var blob = new Blob([response], {
                    type: 'application/pdf'
                });

                // Create a temporary URL for the Blob object
                var url = window.URL.createObjectURL(blob);

                // Create a link element to trigger the download
                var a = document.createElement('a');
                a.href = url;
                a.download = 'allexpenseaccountreport.pdf';

                // Append the link element to the document body and trigger the download
                document.body.appendChild(a);
                a.click();

                // Cleanup
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
            },
            error: function(xhr, status, error) {
                // Hide progress bar
                $('#progressBar').hide();
                // Handle error
                console.error('Error downloading PDF:', error);
            }
        });
    }
}

function printexpenseaccountDiv() {
    // Add class to the container element to include header and footer
    $('.newprint').addClass('with-header-footer');

    const printWidth = 1500; // 2 inches 96 DPI
    const printHeight = 900; // 1 inch 96 DPI
    const printCss = `
    @page {
      size: ${printWidth}px ${printHeight}px;
      margin-top: -0.5in; /* Add margin here */
    }
    .with-header-footer {
      width: ${printWidth}px;
      height: 1310px;
      justify-content: center;
      align-items: center;
      position:absolute;
      bottom:10px;
    }
    
    .header {
      position: fixed;
      top:0;
      width: 100%;
      text-align: center;
    }
    .footer {
      position: fixed;
      bottom:0;
      width: 100%;
      text-align: center;
    }
    
    
    .row {
  display: flex;
  flex-wrap: wrap;
}

.col-md-3,
.col-md-6 {
  flex: 1;
  min-width: 0;
}
    
    @media print {
      thead {
        border: 1px solid black;
        background-color: gray;
        color: black;
      }
    }
  `;


    // Remove DataTable functionality
    const table = $('#example').DataTable();
    table.destroy();
    const printContents = document.getElementById("myDiv").outerHTML;
    const header = document.getElementById("header").outerHTML;
    const footer = document.getElementById("footer").outerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = '<br><div class="">' + header + '</div>' + '<div>' + printContents + '</div>';

    const printStyleElement = document.createElement("style");
    printStyleElement.type = "text/css";
    printStyleElement.appendChild(document.createTextNode(printCss));
    document.head.appendChild(printStyleElement);

    window.print();
    location.reload();

    window.onafterprint = function() {
        document.body.innerHTML = originalContents;
        document.head.removeChild(printStyleElement);
    };
}
$(document).ready(function() {
    $('#branch_id').on('change', function() {
        var id = this.value;
        $("#expense_acc_id").html('');
        $.ajax({
            url: "{{url('fetchbranchwiseexpense')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('#expense_acc_id').html(
                    '<option value="">Please select</option>');
                $.each(result.expenses, function(key, value) {
                    $("#expense_acc_id").append('<option value="' + value
                        .id + '">' + value.bussiness_name + '</option>');
                });
            }
        });
    });
});

function printallDiv() {
    // Add class to the container element to include header and footer
    $('.newprint').addClass('with-header-footer');

    const printWidth = 1000; // 2 inches 96 DPI
    const printHeight = 1300; // 1 inch 96 DPI
    const printCss = `
    @page {
      size: ${printWidth}px ${printHeight}px;
      margin-top: -0.5in; /* Add margin here */
    }
    .with-header-footer {
      width: ${printWidth}px;
      height: 1310px;
      justify-content: center;
      align-items: center;
      position:absolute;
      bottom:10px;
    }
    
    .header {
      position: fixed;
      top:0;
      width: 100%;
      text-align: center;
    }
    .footer {
      position: fixed;
      bottom:0;
      width: 100%;
      text-align: center;
    }
    
    @media print {
      thead {
        border: 1px solid black;
        background-color: gray;
        color: black;
      }
    }
      @media print {
  thead {
    border: 1px solid black;
    background-color: gray;
    color: black;
  }
  .row {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .col-md-7, .col-md-5 {
    flex: 1;
    padding: 5px; /* Adjust as needed */
  }
  .col-md-7 {
    margin-right: 10px; /* Adjust spacing between columns */
     margin-left: 2px; 
  }
  .col-md-5 {
    text-align: right; /* Align text to the right in this column */
     margin-right: 5px; 
  }
}
  `;


    // Remove DataTable functionality
    const table = $('#example').DataTable();
    table.destroy();
    const printContents = document.getElementById("myDiv").outerHTML;
    const header = document.getElementById("header").outerHTML;
    const footer = document.getElementById("footer").outerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = '<br><div class="">' + header + '</div>' + '<div>' + printContents + '</div>' +
        '<div class="footer">' + footer + '</div>';

    const printStyleElement = document.createElement("style");
    printStyleElement.type = "text/css";
    printStyleElement.appendChild(document.createTextNode(printCss));
    document.head.appendChild(printStyleElement);

    window.print();
    location.reload();

    window.onafterprint = function() {
        document.body.innerHTML = originalContents;
        document.head.removeChild(printStyleElement);
    };
}
</script>

@endsection