@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Invoice List</h4>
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
                    <a href="#">Invoice List</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Invoices</h4>
                            <div class="ml-auto">
                                <form id="invoice-list">
                                    <div class="d-flex">
                                        <div class="mx-1">
                                            <label for="dtp-form">From :</label>
                                            <input type="date" name="dtp-from" id="dtp-from"
                                                class="form-control form-control-sm" onchange="daterange();invoices();">
                                        </div>
                                        <div class="mx-1">
                                            <label for="dtp-to">To :</label>
                                            <input type="date" name="dtp-to" id="dtp-to"
                                                class="form-control form-control-sm" onchange="invoices();">
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="show_all_invoices">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Sale return invoice -->
<div class="modal fade bd-example-modal-lg" id="saledispatchinvoice" tabindex="-1" role="dialog" data-backdrop="static"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Dispatch Invoice</h5>
                <a class="btn btn-light text-capitalize border-0" id="print" data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print</a>
            </div>
            <div class="modal-body">
                <div class="container container1" id="invoice_detail_view">
                    <!-- rendring -->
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
invoices();
var today = new Date();
document.getElementById("dtp-from").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' +
    ('0' + today.getDate()).slice(-2);
document.getElementById("dtp-to").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' + (
    '0' + today.getDate()).slice(-2);

function daterange() {
    var x = document.getElementById("dtp-from").value;
    document.getElementById("dtp-to").min = x;
    //document.getElementById("dtp-to").value=x;
}

function invoices() {
    let from = $('#dtp-from').val();
    let to = $('#dtp-to').val();
    $.ajax({
        url: "{{route('getinvoices')}}",
        method: 'post',
        data: {
            from: from,
            to: to,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            // console.log(res);
            $('#show_all_invoices').html(res);
            $('#inv_lists').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}

// invoices
$(document).on('click', '.viewinvoice', function() {
    let invoice_no = $(this).attr('id');
    invoiceprint(invoice_no);
})

function invoiceprint(invoice) {
    var invoice_no = invoice
    $.ajax({
        method: 'post',
        url: "{{route('invoiceprint')}}",
        data: {
            invoice: invoice_no,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            $('#printinvoice').html(res);
            $('#invoice').modal('show');
            //console.log(res)

        }
    })
}

$(document).on('click', '.viewdispatch', function() {
    let invoice_no = $(this).attr('id');
    $.ajax({
        method: 'post',
        url: "{{route('dispatchdetail')}}",
        data: {
            invoice: invoice_no,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            $('#dispatchprintinvoice').html(res.data);
            $('#dispatchdata').html(res.dataout);
            $('#dispatch').modal('show');
            //console.log(res)

        }
    })
})

//inline changing in the table
$(document).ready(function() {
    $(document).on('click', '#saledispatchtable tbody tr', function() {
        var id = $(this).attr('id');
        var product_id = $(this).attr('product_id');
        var qty = $(this).find('td:eq(3)');
        var $input = $('<input>', {
            value: qty.text(),
            min: 1,
            type: 'number',
            blur: function() {
                var qtyValue = this.value;
                var dispatchinvoice_no = $('#dispatchinvoice_no').val();
                if (qtyValue < 0) {
                    swal("Warning!", "Dispatch quantity cannot be negative.", {
                        icon: "error",
                        buttons: {
                            confirm: {
                                className: 'btn btn-danger'
                            }
                        },
                    });
                    $input.value = qty.text();
                } else {
                    $.ajax({
                        url: "{{route('inlinesaledispatchchange')}}",
                        method: 'post',
                        data: {
                            id: id,
                            product_id: product_id,
                            qty: qtyValue, // Use qtyValue instead of qty
                            dispatchinvoice_no: dispatchinvoice_no,
                            _token: '{{csrf_token()}}',
                        },
                        success: function(res) {
                            if (res.status === 200) {
                                // Handle success
                            } else if (res.status === 202) {
                                swal("Warning!",
                                    "Dispatch quantity cannot be zero. ", {
                                        icon: "warning",
                                        buttons: {
                                            confirm: {
                                                className: 'btn btn-warning'
                                            }
                                        },
                                    });
                            } else {
                                swal("Warning!",
                                    "Dispatch quantity cannot be greater than Remaining Quantity. ", {
                                        icon: "warning",
                                        buttons: {
                                            confirm: {
                                                className: 'btn btn-warning'
                                            }
                                        },
                                    });
                                qty.val(''); // Clear the qty field
                            }
                        }
                    });
                }
            },
            keyup: function(e) {
                if (e.which === 13) $input.blur();
            }
        }).appendTo(qty.empty()).focus().select();
    });
});


$(document).on('click', '#printbtn', function() {
    $('#printinvoice').printThis();
})
$(document).on('click', '#printbtn', function() {
    $('#dispatchprintinvoice').printThis();
})
$(document).on('click', '#add_dispatch_btn', function(e) {
    $("#add_dispatch_btn").prop('disabled', true);
    var invoice_no = $('#invoice_no').val();
    var transporterSelect = $('#transporterSelect').val();
    var freight_charge = $('#freight_charge').val();
    var vehicle_no = $('#dispatchvehicle_no').val();
    var freight_exp = $('#freight_exp').val();
    var dispatchinvoice_no = $('#dispatchinvoice_no').val();

    $.ajax({
        url: 'storedispatch',
        method: 'post',
        data: {

            invoice_no: invoice_no,
            transporterSelect: transporterSelect,
            freight_exp: freight_exp,
            freight_charge: freight_charge,
            vehicle_no: vehicle_no,
            dispatchinvoice_no: dispatchinvoice_no,

            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {
            if (res.status == 200) {
                swal(
                    'Added!',
                    'Dispatching data has been added successfully',
                    'success'
                )
                $('#dispatch').modal('hide');
                generateinvoice();
                invoices();
                emptycart();
                $('#invoice_detail_view').html(res.data);
                $('#saledispatchinvoice').modal('show');

            }
            else if(res.status === 201)
            {
                swal("Warning!", "Please select transporter first!. ", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } 
            else if(res.status === 202)
            {
                swal("Warning!", "Please eneter vehicle number!. ", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } 
            else if(res.status === 203)
            {
                swal("Warning!", "Please eneter freight charges!. ", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } 
            else if(res.status === 204)
            {
                swal("Warning!", "Freight charges cannot be greater than Total Freight!. ", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } 
            else if (res.status == 404) {
                swal("Warning!", "Dispatch quantity can not greater than Quanity. ", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            }
            $("#add_dispatch_btn").prop('disabled', false);

        }

    })
})
function updateBalanceFreight() {
        var totalFreight = parseFloat($('#freight_exp').val()) || 0;
        var freightCharge = parseFloat($('#freight_charge').val()) || 0;
        var balanceFreight = totalFreight - freightCharge;

        // Update the Balance Freight input field
        $('#freight_balance').val(balanceFreight);
    }
    generateinvoice();
function generateinvoice()
{
    $.ajax({
        url:'saledispatchinvoice_generator',
        method:'get',
        success:function(res){
           $('#dispatchinvoice_no').val("DIS-"+res.dispatch_no)
        }
    })
    return true;
}
function emptycart()
{
    $.ajax({
        method:'get',
        url:'emptydispatchcart',
        success:function()
        {
            /* loadcart(); */
        }
    })
}
// print
function printA4() {
    const printWidth = 1000; // 2 inches 96 DPI
    const printHeight = 1300; // 1 inch 96 DPI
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
//--------------------------------------Print work for A5--------------------------
function printA5() {
    const printWidth = 1000; // 2 inches 96 DPI
    const printHeight = 1300; // 1 inch 96 DPI
    const printCss = `
  @page {
      size: ${printWidth}px ${printHeight}px;
      margin: 1in;
    }
    
    #myDiv1 {
        width: ${printWidth}px;
      height: ${printHeight}px;
      justify-content: center;
      align-items: center;
    }
  `;

    // Get the element with class "myDiv"
    const myDiv = document.getElementsByClassName("myDiv1")[0];

    if (!myDiv) {
        console.error("Element with class 'myDiv1' not found.");
        return;
    }

    // Save the original contents and create a print-friendly version
    const originalContents = document.body.innerHTML;
    document.body.innerHTML = myDiv.innerHTML;
    // Remove the print button
    const printButton = document.getElementById("printButton1");
    if (printButton) {
        printButton.remove();
    }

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
//---------------------------------------Print work for Reciept Size----------------
function printReceipt() {
    const printWidth = 350; // Set the desired width for the thermal print page in pixels
    const printHeight = 600; // Set the desired height for the thermal print page in pixels

    const printCss = `
    @page {
      size: ${printWidth}px ${printHeight}px;
      margin-top: -1in;
    }
    #myDiv2 {
      width: ${printWidth}px;
      height: ${printHeight}px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      align-items: center;
      padding: 10px;
    }
    #invoice_logo img {
      max-width: 100px;
      max-height: 100px;
    }
    .table {
      font-size: 12px;
    }
    /* Add any additional CSS adjustments here */
  `;

    const printContents = document.getElementById("myDiv2").outerHTML;
    const originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;

    // Remove the print button
    const printButton = document.getElementById("printButton");
    if (printButton) {
        printButton.remove();
    }

    const printStyleElement = document.createElement("style");
    printStyleElement.type = "text/css";
    printStyleElement.appendChild(document.createTextNode(printCss));
    document.head.appendChild(printStyleElement);

    window.print();

    document.body.innerHTML = originalContents;
    document.head.removeChild(printStyleElement);
}
</script>
@endsection