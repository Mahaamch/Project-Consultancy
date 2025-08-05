@extends('layouts.master')
@section('content')
<style>
/* Define a CSS style for printing the specific div and its contents */


</style>

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Sales Return</h4>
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
                    <a href="#">Sales Return</a>
                </li>
            </ul>
        </div>
        <div class="col-lg">
            <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                <div class="card-header p-1 pl-2">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Sales Return</h4>
                        <div class="ml-auto">
                            <input type="text" id="return_invoice_no" readonly
                                class="form-control form-control-sm ml-auto">
                        </div>
                    </div>
                </div>
                <div class="card-body p-1">
                    <ul class="nav nav-pills nav-primary nav-pills-no-bd " id="pills-tab-without-border" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active show p-1 pl-2 pr-2" id="pills-home-tab-nobd" data-toggle="pill"
                                href="#pills-home-nobd" role="tab" aria-controls="pills-home-nobd"
                                aria-selected="false">Return without Invoice</a>
                        </li>
                        <li class="nav-item submenu">
                            <a class="nav-link p-1 pl-2 pr-2" id="pills-profile-tab-nobd" data-toggle="pill"
                                href="#pills-profile-nobd" role="tab" aria-controls="pills-profile-nobd"
                                aria-selected="false">Return with invoice</a>
                        </li>
                        <!-- <li class="nav-item submenu">
                            <a class="nav-link" id="pills-contact-tab-nobd" data-toggle="pill" href="#pills-contact-nobd" role="tab" aria-controls="pills-contact-nobd" aria-selected="true">Return List</a>
                        </li> -->
                    </ul>
                    <div class="tab-content mt-2 mb-3" id="pills-without-border-tabContent">
                        <div class="tab-pane fade active show" id="pills-home-nobd" role="tabpanel"
                            aria-labelledby="pills-home-tab-nobd">
                            <form id="form_return_only">
                                @csrf
                                <div class="col row ">
                                    <div class="input-icon mx-3 mb-2" style="width:40%">
                                        <input type="hidden" name="prod_id" id="prod_id">
                                        <label for=""></label>
                                        <input type="text" class="form-control form-control-sm" required
                                            placeholder="Search Product..." name="search_name" id="returnproductlist"
                                            autocomplete="off">
                                        <span class="input-icon-addon">
                                            <i class="fa fa-search mt-4"></i>
                                        </span>
                                    </div>
                                    <div class="ml-3">
                                        <label for="">Quantity</label>
                                        <input type="number" class="form-control form-control-sm" min=0 value="0"
                                            name="return_qty" id="return_qty">
                                    </div>
                                    <div class="ml-3">
                                        <label for="">Sub Quantity</label>
                                        <input type="number" class="form-control form-control-sm" min=0 value="0"
                                            name="return_subqty" id="return_subqty">
                                    </div>
                                    <!-- <div>
                                        <button type="submit" value="Add" class="btn btn-link btn-sm mx-2 text-success">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div> -->
                                    <div class="ml-auto">
                                        <button id='' class="btn btn-sm btn-primary btn-border btn-round mt-4">
                                            <i class="fa fa-undo" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <hr>
                            <div class="table-responsive">
                                <table class="display table-sm table-bordered" style="width:100%" id="productreturn">
                                    <thead>
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Return QTY</th>
                                            <th>Return Sub QTY</th>
                                            <th>Sub QTY Price</th>
                                            <th>Price</th>
                                            <th>Total Price</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="return_cart_tbl">
                                    </tbody>
                                </table>
                                <br>
                                <div class="d-flex align-items-center">
                                    <div class="d-flex">
                                        <strong class="mt-1">Total </strong>&nbsp;&nbsp;&nbsp;
                                        <input type="number" class="form-control form-control-sm text-primary" readonly
                                            name="return_total" id="return_total" placeholder="0">
                                    </div>
                                    <div class="ml-auto">
                                        <button class="btn btn-xs btn-primary" id="return_checkout"><i
                                                class="fa fa-check" tabindex="8"
                                                aria-hidden="true"></i>&nbsp;&nbsp;Complete</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-profile-nobd" role="tabpanel"
                            aria-labelledby="pills-profile-tab-nobd">
                            <form id="form_invoice_return">
                                @csrf
                                <div class="col row my-4">
                                    <div class="input-icon mx-3 mb-2">
                                        <input type="hidden" name="prod_id" id="prod_id">
                                        <input type="text" class="form-control form-control-sm" required
                                            placeholder="Search Invoice..." name="search_invoice" id="returninvoice"
                                            autocomplete="off">
                                        <span class="input-icon-addon">
                                            <i class="fa fa-search"></i>
                                        </span>
                                    </div>
                                    <input type="hidden" id="returninvoice_no">

                                    <div>
                                        <button type="submit" style="display:none" value="Add"
                                            class="btn btn-link btn-sm mx-2 text-success">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    <div class="ml-auto">
                                        <button id='' class="btn btn-sm btn-primary btn-border btn-round">
                                            <i class="fa fa-undo" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <input type="hidden" id="cust_id">
                                    <div class="col-md-3">
                                        <label for="cust_name">Customer Name:</label>
                                        <input type="text" id="cust_name" readonly
                                            class="form-control form-control-sm cust_name"
                                            style="background-color: lightgray;">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="cust_father">Father Name:</label>
                                        <input type="text" id="cust_father" readonly
                                            class="form-control form-control-sm cust_father"
                                            style="background-color: lightgray;">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="cust_address">Address:</label>
                                        <input type="text" id="cust_address" readonly
                                            class="form-control form-control-sm cust_address"
                                            style="background-color: lightgray;">
                                    </div>
                                </div>
                            </form>
                            <hr>
                            <div class="table-responsive">
                                <table class="display table-sm table-bordered" style="width:100%" id="invoicereturn">
                                    <thead>
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Sold QTY</th>
                                            <th>Return QTY</th>
                                            <th>Return Sub QTY</th>
                                            <th>Transaction QTY</th>
                                            <th>Price</th>
                                            <th>Total Price</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="invoice_cart_tbl">
                                    </tbody>
                                </table>
                                <br>
                                <div class="d-flex align-items-center">
                                    <div class="d-flex">
                                        <strong class="mt-1">Total </strong>&nbsp;&nbsp;&nbsp;
                                        <input type="number" class="form-control form-control-sm text-primary" readonly
                                            name="invoice_total" id="invoice_total" placeholder="0">
                                    </div>
                                    <div class="ml-auto">
                                        <button class="btn btn-xs btn-primary" id="invoice_checkout"><i
                                                class="fa fa-check" tabindex="8"
                                                aria-hidden="true"></i>&nbsp;&nbsp;Complete</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-contact-nobd" role="tabpanel"
                            aria-labelledby="pills-contact-tab-nobd">
                            return list
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  modal for edit the sub qty and qty for return with invoice -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Return with Invoice</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" id="edit_subqty_form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="pro_id" id="pro_id">
                        <div class="row">
                            <div class="col-lg">
                                <label for="">Item Name&nbsp;</label>
                                <input type="text" name="product_name" id="edit_product_name"
                                    class="form-control form-control-sm" required readonly>
                            </div>
                            <div class="col-lg">
                                <label for="">Sold Qty</label>
                                <input type="text" name="sold_qty" id="edit_sold_qty"
                                    class="form-control form-control-sm" readonly>
                            </div>
                        </div>
                        <input type="hidden" name="uom_id" id="uom_id">
                        <input type="hidden" name="sub_uom" id="sub_uom">
                        <div class="row">
                            <div class="col-lg">
                                <label for="">Return QTY&nbsp;</label>
                                <input type="text" name="return_qty" id="edit_return_qty"
                                    class="form-control form-control-sm">
                            </div>
                            <div class="col-lg">
                                <label for="">Return Sub QTY </label>
                                <input type="text" name="return_subqty" id="edit_return_subqty"
                                    class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg">
                                <label for="">Price</label>
                                <input type="text" name="price" id="edit_price" class="form-control form-control-sm"
                                    readonly>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <center class="text-center">
                            <button type="submit" class="btn btn-sm btn-success" id="edit_subqty_btn">Update</button>
                        </center>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Sale return invoice -->
<div class="modal fade bd-example-modal-lg" id="salereturninvoice" tabindex="-1" role="dialog" data-backdrop="static"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Return Receipt</h5>
                <a class="btn btn-light text-capitalize border-0" id="print" data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print</a>
            </div>
            <div class="modal-body">
                <div class="container container1" id="return_detail_view">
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
// generate invoice
generateinvoice();
loadreturncart();
$(document).ready(function() {
    loadsaleinvoicecart();
})
//autocomplete
$('#returnproductlist').autocomplete({
    source: function(request, response) {
        // Fetch data
        $.ajax({
            url: "{{route('autocomplete')}}",
            type: 'post',
            dataType: "json",
            data: {
                _token: '{{csrf_token()}}',
                term: request.term
            },
            success: function(data) {
                response(data);
                //console.log(data)
            }
        });
    },
    select: function(event, ui) {
        if (ui.item.expiry_date) {
            $('#apply_expiry').prop('checked', true);
            $('#expiry_date').attr("readonly", false);
            $('#expiry_date').val(ui.item.expiry_date);
        } else {
            $('#apply_expiry').prop('checked', false);
            $('#expiry_date').attr("readonly", true);
            $('#expiry_date').val("");
        }
        $('#returnproductlist').val(ui.item.value);
        $('#prod_id').val(ui.item.prod_id);
        $('#return_qty').focus();
        $('#return_qty').select();
        return false;
    }
})
//invoice autocomplete
$('#returninvoice').autocomplete({
    source: function(request, response) {
        // Fetch data
        $.ajax({
            url: "{{route('srinvautocomplete')}}",
            type: 'post',
            dataType: "json",
            data: {
                _token: '{{csrf_token()}}',
                term: request.term
            },
            success: function(data) {
                response(data);
                //console.log(data)
            }
        });
    },
    select: function(event, ui) {
        $('#returninvoice').val(ui.item.value);
        $('#returninvoice_no').val(ui.item.value);
        return false;
    }
})

//add to return invoice cart
$('#form_invoice_return').submit(function(e) {
    $('#returninvoice_no').val($('#returninvoice').val())
    e.preventDefault();
    const fd = new FormData(this);
    $.ajax({
        method: 'post',
        url: "{{route('addtoinvoicecart')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                $('#returninvoice').val("")
                loadsaleinvoicecart();
            }
            else{
                swal("Warning!", "This invoice cannot be return anymore!. ", {
                    icon: "error",
                    buttons: {
                        confirm: {
                            className: 'btn btn-danger'
                        }
                    },
                });
            }
            $(".ui-autocomplete").hide();
        }
    })
})

//add to return cart
$('#form_return_only').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $.ajax({
        method: 'post',
        url: "{{route('addtoreturncart')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                $('#form_return_only')[0].reset();
                $('#returnproductlist').focus();
                loadreturncart();
            }
            $('#prod_id').val("");
            $(".ui-autocomplete").hide();
        }
    })
})

//load return cart
function loadreturncart() {
    $.ajax({
        url: "{{route('loadreturncart')}}",
        method: 'get',
        success: function(res) {
            $('#return_cart_tbl').html(res.cart);
            $("#return_total").val(res.order_total)
        }
    })
}

//load return cart
function loadsaleinvoicecart() {
    $.ajax({
        url: "{{route('loadinvoicereturncart')}}",
        method: 'get',
        success: function(res) {
            $('#invoice_cart_tbl').html(res.cart);
            $("#invoice_total").val(res.order_total)
            $("#cust_name").val(res.cust_name)
            $("#cust_address").val(res.address)
            $("#cust_father").val(res.fathername)
        }
    })
}

//remove return items
$(document).on('click', '.delreturnitem', function(e) {
    e.preventDefault();
    let prod_id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('removesalereturn')}}",
        data: {
            id: prod_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            if (res.status === 200) {
                loadreturncart();
            }
            $('#prod_id').val("");

        }

    })

})
//remove invoice return items
$(document).on('click', '.delinvoiceitem', function(e) {
    e.preventDefault();
    let prod_id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('removesaleinvoicereturn')}}",
        data: {
            id: prod_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            if (res.status === 200) {
                loadsaleinvoicecart();
            }

        }

    })
})
//inline changing in the table
$(document).on('dblclick', '#productreturn tbody tr', function() {
    var id = $(this).attr('id');
    var return_qty = $(this).find('td:eq(1)');
    var $input = $('<input>', {
        value: return_qty.text(),
        min: 1,
        type: 'number',
        blur: function() {
            var qty = this.value;
            if (qty < 0) {
                swal("Warning!", "Return quantity cannot negative.", {
                    icon: "error",
                    buttons: {
                        confirm: {
                            className: 'btn btn-danger'
                        }
                    },
                });
                $input.value = return_qty.text();
            } else {
                $.ajax({
                    url: "{{route('inlinechange')}}",
                    method: 'post',
                    data: {
                        id: id,
                        qty: qty,
                        _token: '{{csrf_token()}}',
                    },
                    success: function(res) {
                        loadreturncart();
                    }
                })
                // return_qty.text(this.value);
            }
        },
        keyup: function(e) {
            if (e.which === 13) $input.blur();
        }
    }).appendTo(return_qty.empty()).focus().select();
})

$(document).on('click', '.edititem', function(e) {

    e.preventDefault();
    let pid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('editsalewithinvoicereturn')}}",
        data: {
            pid: pid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            console.log(res);
            if (res.length > 0) {
                let product = res[0]; // Assuming you only need the first matching product

                $("#pro_id").val(product.prod_id);
                $("#edit_product_name").val(product.product_name);
                $("#edit_sold_qty").val(product.sold_qty);

                $("#edit_price").val(product.price);
                $("#uom_id").val(product.uom_id);
                $("#sub_uom").val(product.sub_uom);

                if (product.uom_id != null && product.sub_uom == null) {
                    $("#edit_return_qty").attr('readonly', false);
                    $("#edit_return_subqty").attr('readonly', true);
                } else if (product.uom_id == null && product.sub_uom != null) {
                    $("#edit_return_qty").attr('readonly', true);
                    $("#edit_return_subqty").attr('readonly', false);
                }
            }
        }

    });
})
// update 
$('#edit_subqty_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_subqty_btn').text('Updating...');
    $("#edit_subqty_btn").prop('disabled', false);
    $.ajax({

        method: 'post',
        url: "{{route('updatesalewithinvoicereturn')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,

        success: function(res) {

            if (res.status === 200) {
                loadsaleinvoicecart();

                $('#edit_subqty_btn').text('Update');
                $("#edit_subqty_btn").prop('disabled', false);
                /*  $('#edit_supplier_form')[0].reset();
                 $('#dveditPreview').html(""); */
                $('#editModal').modal('hide');
            } else if (res.status === 201) {
                $('#edit_subqty_btn').text('Update');
                $("#edit_subqty_btn").prop('disabled', false);
                swal("Warning!", "Return quantity cannot be greater than sold quantity!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });

            }
        }
    })
})
//empty cart
$(document).ready(function() {
    //empty cart
    $("#btn-return-empty").click(function() {
        swal({
            icon: "info",
            title: 'Are you sure?',
            text: "You won't be able to revert this record!",
            type: 'warning',
            buttons: {
                cancel: {
                    visible: true,
                    className: 'btn btn-danger'
                },
                confirm: {
                    text: 'Yes, remove all !',
                    className: 'btn btn-success'
                }
            }
        }).then((Delete) => {
            if (Delete) {
                emptycart();
            }
        })
    });
});
//empty return cart
function emptycart() {
    $.ajax({
        url: "{{route('emptyreturncart')}}",
        method: 'get',
        success: function() {
            loadreturncart();
        }
    })
}
//invoice cart
function emptyinvoicecart() {
    $.ajax({
        url: "{{route('emptyinvoicecart')}}",
        method: 'get',
        success: function() {
            loadsaleinvoicecart();
        }
    })
}
//invoice
function generateinvoice() {
    $.ajax({
        url: "{{route('salereturninvoice')}}",
        method: 'get',
        success: function(res) {
            $('#return_invoice_no').val("SR-" + res.sale_return_invoice)
        }
    })
}

//product return checkout
$(document).on('click', '#return_checkout', function(e) {
    e.preventDefault();
    // $("#return_checkout").prop('disabled', true);
    var invoice_no = $('#return_invoice_no').val();
    var sale_return = $('#return_total').val();
    $.ajax({
        url: "{{route('productreturn')}}",
        method: 'post',
        data: {
            invoice_no: invoice_no,
            sale_return: sale_return,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            if (res.status == 200) {
                emptycart();
                $('#return_detail_view').html(res.data);
                $('#salereturninvoice').modal('show');

                $("#supp-list").val("");
                generateinvoice();
                swal("Success!", "Products have been returned successfully!", {
                    icon: "success",
                    buttons: {
                        confirm: {
                            className: 'btn btn-success'
                        }
                    },
                });
            } else if (res.status == 202) {
                swal("Warning!", "Please select some product to return!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } else if (res.status == 203) {
                swal("Warning!", "Return quantity should not be less than 0!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } else if (res.status == 207) {
                swal("Warning!", "Return quantity cannot be greater than sold quantity!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } else if (res.status == 206) {
                swal("Warning!", "Both quantity and sub quantity cannot be 0!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            }
        }
    })
})
//product invoice return checkout
$(document).on('click', '#invoice_checkout', function(e) {
    e.preventDefault();
    // $("#return_checkout").prop('disabled', true);
    var return_invoice_no = $('#return_invoice_no').val();
    var cust_id = $('#cust_id').val();
    var invoice_no = $('#returninvoice_no').val();
    var sale_return = $('#invoice_total').val();
    $.ajax({
        url: "{{route('productinvoicereturn')}}",
        method: 'post',
        data: {
            invoice_no: invoice_no,
            cust_id: cust_id,
            return_invoice_no: return_invoice_no,
            sale_return: sale_return,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            if (res.status == 200) {
                emptyinvoicecart();
                $('#return_detail_view').html(res.data);
                $('#salereturninvoice').modal('show');
                generateinvoice();
                swal("Success!", "Products have been returned successfully!", {
                    icon: "success",
                    buttons: {
                        confirm: {
                            className: 'btn btn-success'
                        }
                    },
                });
                /* location.reload(); */
                $('#returninvoice_no').val("");
            } else if (res.status == 202) {
                swal("Warning!", "Please select some product to return!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            } else if (res.status == 203) {
                swal("Warning!", "Return quantity should be greater than 0!", {
                    icon: "warning",
                    buttons: {
                        confirm: {
                            className: 'btn btn-warning'
                        }
                    },
                });
            }
        }
    })
})
//empty invoice cart
$(document).ready(function() {
    //empty cart
    $("#btn-invoice-empty").click(function() {
        swal({
            icon: "info",
            title: 'Are you sure?',
            text: "You won't be able to revert this record!",
            type: 'warning',
            buttons: {
                cancel: {
                    visible: true,
                    className: 'btn btn-danger'
                },
                confirm: {
                    text: 'Yes, remove all !',
                    className: 'btn btn-success'
                }
            }
        }).then((Delete) => {
            if (Delete) {
                emptyinvoicecart();
            }
        })
    });
});
</script>
@endsection