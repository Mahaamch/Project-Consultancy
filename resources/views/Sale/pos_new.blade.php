<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.partials._head')
    <style>
    .ui-autocomplete {
        z-index: 2147483647;
    }

    .modal-body {
        max-height: calc(100vh - 210px);
        overflow-y: auto;
    }

    #cart_tbl {
        display: block;
        max-height: 500px;
        /* set your desired max height */
        overflow-y: auto;
    }

    .row {
        margin-bottom: 5px;
    }

    .col-3 {
        padding-right: 1;
        padding-left: 0;
    }

    .card-body.t1 {
        overflow-y: scroll;
        max-height: 680px;
        /* Set a fixed height for the scrollbar to appear */
    }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="panel-header bg-primary-gradient">
            <br>
            <div class="page-inner  mt--4">
                <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                    <div>
                        <h2 class="text-white pb-2 fw-bold">Technors Point of Sale</h2>
                        <h5 class="text-white op-7 mb-2">Accurate | Reliable | Trusted</h5>
                    </div>
                    <div class="ml-md-auto py-2 py-md-0">
                        <div class="row">
                            <div class="col-3">
                                <button class="btn btn-default btn-sm mb-2" onclick="myFunction()" style="width:100px">
                                    <span class="btn-label">
                                        <i class="fas fa-money-bill-alt"></i>
                                    </span>
                                    Payment
                                </button>
                            </div>
                            <div class="col-3">
                                <button class="btn btn-sm mb-2" id="hold_invoice"
                                    style="background-color:#D3D3D3;width:100px">
                                    <span class="btn-label">
                                        <i class="fas fa-pause-circle"></i>
                                    </span>
                                    Hold
                                </button>
                            </div>
                            <div class="col-3">
                                <button class="btn btn-sm mb-2" style="background-color:#FFA500;width:100px"
                                    data-toggle="modal" data-target="#searchinvoicesmodal">
                                    <span class="btn-label">
                                        <i class="fas fa-print"></i>
                                    </span>
                                    View Invoice
                                </button>
                            </div>

                            <div class="col-3">
                                <a href="{{route('dashboard')}}"
                                    class="btn btn-danger btn-sm mb-2 btn btn-danger btn-sm delete_all"
                                    onclick="emptycart();" style="width:100px">
                                    <span class="btn-label">
                                        <i class="fas fa-power-off"></i>
                                    </span>
                                    Close
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <button class="btn btn-secondary btn-sm mb-2" data-toggle="modal"
                                    data-target="#cashregisterclose" id="cashclosepos" style="width:100px">
                                    <span class="btn-label">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                    </span>
                                    Cash Register
                                </button>
                            </div>
                            <div class="col-3">
                                <button class="btn btn-success btn-sm mb-2" id="refresh" style="width:100px">
                                    <span class="btn-label">
                                        <i class="fa fa-redo"></i>
                                    </span>
                                    Refresh
                                </button>
                            </div>
                            <div class="col-3">
                                <button class="btn btn-sm mb-2" style="background-color:#90ee90;width:100px"
                                    id="btnholdinvoice" data-toggle="modal" data-target="#hold_invoices_modal">
                                    <span class="btn-label">
                                        <i class="fas fa-file-invoice"></i>
                                    </span>
                                    Hold Invoice
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="page-inner mt-5">
            <div class="row">
                <div class="col-md-8">
                    <div class="card ">
                        <div class="card-header p-1 pl-3 ">
                            <div class="card-head-row">
                                <div class="card-title"><strong>Point Of Sale</strong></div>
                                <div class="card-tools">
                                    <div class="row">
                                        <div class="col-3">
                                            <label for="title" class="control-block pl-2 mt-1">Invoice# </label>
                                        </div>
                                        <div class="col-9">
                                            <input type="text" class="form-control form-control-sm" id="invoice_no"
                                                readonly value="SL-1"  name="invc">
                                                <input type="hidden" class="form-control form-control-sm" id="invc_no"
                                                readonly  value="{{$invoice}}">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="card-body p-1 pl-3 ">
                            <form id="prod_processpos">
                                @csrf
                                <input type="hidden" class="form-control form-control-sm" name="invc_no" id="invc_no"
                                readonly  value="{{$invoice}}">
                                <div class="col">
                                    <div class="row">
                                        <div class="col-12 mb-3 d-flex align-items-center">
                                            <label for="title" class="control-block mb-0" style="width: 350px;">Search
                                                Product By Name/Barcode</label>
                                            <div class="input-group flex-grow-1">
                                                <input type="text" class="form-control form-control-sm" required
                                                    tabindex="1" placeholder="Search Product ..." name="search_name"
                                                    id="productlist" autocomplete="on" autofocus>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                                </div>
                                            </div>
                                            <button type="button"
                                                class="btn btn-sm btn-success btn-link fa fa-plus ml-3"
                                                data-toggle="modal" data-target="#addproductModal"></button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="">Product</label>
                                            <input type="hidden" name="prod_id" id="prod_id">
                                            <input type="text" id="pro_name" tabindex="2" readonly
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-2">
                                            <label for="title" class="control-block">Stock</label>
                                            <input type="number" required tabindex="3" name="qty"
                                                class="form-control form-control-sm" id="stock_qty" readonly>
                                        </div>
                                        <div class="col-md-2" id="div_subuom">
                                            <label for="title" class="control-block">UOM</label>
                                            <select class="form-control form-control-sm" style="width:100%" id="uom_id"
                                                name="uom">
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="title" class="control-block">Quantity</label>
                                            <input type="text" required tabindex="3" name="qty"
                                                class="form-control form-control-sm" id="prd_qty" maxlength="7">
                                            <div id="quantity-error" style="display: none; color: red;">Quantity must be
                                                greater than 0.</div>
                                        </div>

                                        <div class="col-md-2">
                                            <label for="title" class="control-block">Unit Price</label>
                                            <input required type="number" id="saleprice" tabindex="4"
                                                class="form-control form-control-sm" name="unitprice" readonly>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-md-10"></div>
                                        <div class="col-md-2 text-right">
                                            <!-- Added "text-right" class -->
                                            <div class="ml-3">
                                                <input type="submit" style="margin-top:10%" value="Add To Cart"
                                                    tabIndex="5" class="btn btn-success btn-sm">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <hr>
                            <span id="purchase_cart_tbl"></span>
                        </div>
                    </div>
                    <input type="hidden" id="userid" value="{{$user_id}}">
                    <div class="card">
                        <div class="card-header p-1 pl-3">
                            <div class="card-head-row">
                                <div class="card-title">Builty Information</div>
                            </div>
                        </div>
                        <div class="card-body p-1 pl-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="enable_builty"><input type="checkbox" name="enable_builty" id="enable_builty" onchange="updateValue();"> Enable Builty</label>
                                    <input type="hidden" id="checkboxvalue" value="No">
                                </div>
                                <div class="col-md-6">
                                    <label for="">Builty#</label>
                                    <input disabled="disabled" type="text" id="builty_no" name="builty_no" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label for="">Vehicle#</label>
                                    <input disabled="disabled" type="text" id="vehicle_no" name="vehicle_no" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-12">
                                    <label for="">Adress</label>
                                    <textarea name="address" class="form-control form-control-sm" id="address" cols="2" rows="2" disabled="disabled"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header p-1 pl-3">
                            <div class="card-head-row">
                                <div class="card-title">Customer Information & Checkout</div>
                            </div>
                        </div>
                        <div class="card-body p-1">
                            <div class="col-12 row">
                                <div class="col-xl-4">
                                    <label for="title" class="control-block">Customer</label><br> 
                                     <div class="d-flex mb-2">
                                        <select class="form-control form-control-sm" style="width:100%"
                                            id="cust_data" onchange="fetchcust_info()">
                                      
                                            <!-- ajax rendring -->
                                        </select>
                                        <a href="" id="pos_cust_name" data-toggle="modal"
                                            data-target="#addcustomerModal"
                                            class="mx-1 text-success mt-2 fa fa-plus"></a>
                                    </div>
                                    <div class="mb-2 ">
                                        <label for="title" class="control-block">Customer Name</label>
                                        <input readonly type="text" id="customer_name" class="form-control form-control-sm">
                                        <input type="hidden" id="cust_id" >
                                    </div>
                                    <div class="mb-2">
                                        <label for="title" class="control-block">Contact#</label>
                                        <input readonly type="text" id="customer_contact"
                                            class="form-control form-control-sm">
                                    </div>
                                </div>
                                <div class="col-xl-4">
                                    <div class="row">
                                        <label class="control-block mt-0">Order Total:</label>&nbsp;&nbsp;&nbsp;
                                        <h3 class="mt-0" style="margin-left:25px;"><strong id="posorder_total">00</strong>
                                        </h3>
                                    </div>
                                    <div class="row">
                                        <label class="control-block mt--1">Prv. Balance:</label>&nbsp;&nbsp;&nbsp;
                                        <h3 class="mt--1" style="margin-left:20px;"><strong
                                                id="sal_prev_bal">00</strong>
                                        </h3>
                                    </div>
                                    <div class="row">
                                        <label class="control-block mt-2"><b> Discount: </b></label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" name="type" id="cashradio" class="mt-2"
                                            checked="checked"><span class="mt-2">
                                            &nbsp;&nbsp;&nbsp;Cash</span>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" name="type" id="percentradio" class="mt-2"><span
                                            class="mt-2">
                                            &nbsp; &nbsp;Percentage</span>
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="number" id="discount_textbox"
                                                class="form-control form-control-sm mt-2" style="margin-left:-15px;"
                                                name="" onkeyup="cal_netpayable()">
                                        </div>
                                        <div class="col-md-4">
                                            <h3 class="text-info mt-2" style="margin-left:-25px;"><strong
                                                    id="discount_amount">00</strong></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4">
                                    <div class="mb-2 row">
                                        <div class="col-md-6">
                                            <label class="control-block">Net Payable:</label>
                                        </div>
                                        <div class="col-md-6">
                                            <h3 class="text-info" style="margin-left:-15px;"><strong
                                                    id="sale_netpayable">00</strong></h3>
                                        </div>
                                    </div>
                                    <div class="mb-2 row">
                                        <div class="col-md-6">
                                            <label for="title" class="control-block">Pmt. Amount:</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" id="pyment_amount"
                                                class="form-control form-control-sm text-danger h3"
                                                style="margin-left:-15px;" value="0" min="0" name="payment_amount"
                                                onkeyup="cal_change()">
                                        </div>
                                    </div>
                                    <div class="mb-2 row">
                                        <div class="col-md-6">
                                            <label for="title" class="control-block mt--2">Balance:</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" id="sale_changeamount"
                                                class="form-control form-control-sm text-primary h3 mt--2"
                                                style="margin-left:-15px;" name="chnage_amount" readonly value="0">
                                        </div>
                                    </div>
                                    <button type="submit" id="btn_checkout_complete"
                                        class="btn btn-primary btn-sm btn-block mt-3">Complete
                                    </button>
                                </div>
                            </div>
                            <hr>
                        </div>
                    </div>
                </div>
              
                <div class="col-md-4">
                    <div class="card full-height">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="col-md-12">
                                    <select id="prod_cat" class="form-control form-control-sm" onchange="filterprods()">
                                        <!-- rendering the dropdown -->
                                    </select>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="invoiceno" id="invoiceno" value="{{$invoice}}">
                        <div class="card-body t1">
                            <div class="row" id="prod_data">
                            </div>
                        </div>
                    </div>
                </div>
                <!--Add Category Modal -->
<div class="modal fade bd-example-modal-lg" id="addCategoryModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%">
                </div>
            </div>
            <div class="modal-header" id="catmodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Mandatory fields name are labled with *</p>
                <form method="POST" id="add_category_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg" id="cat_name_div">
                            <label for="fname">Category Name&nbsp;<span class="text-danger">*</span></label>
                            <input type="text" name="cat_name" class="form-control form-control-sm"
                                placeholder="Category Name" required id="prod_category_name">
                            <small id="cat_name_message" class="form-text text-danger"></small>
                        </div>
                    </div>
            </div>
            <div class="modal-footer" id="catmodal-footer">
                <button type="submit" class="btn btn-sm btn-primary" id="add_category_btn">Add Category</button>
            </div>
            </form>
        </div>
    </div>
</div>
                <!-- invoice modal -->
                <div class="modal fade bd-example-modal-lg" id="invoice" tabindex="-1" role="dialog"
                    data-backdrop="static" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Sale Invoice :&nbsp;<small
                                        id="inv_no"></small></h5>
                                <!--  <a class="btn btn-light text-capitalize border-0 printsalereciptbtn"
                                    data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print
                                </a> -->
                            </div>
                            <div class="modal-body">
                                <div id="printinvoice" class="printReciept">
                                    <!-- rendring -->
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-sm btn-secondary" id="redirect_orderlist" 
                                    data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                @include('layouts.partials._modals')
            </div>
            @include('layouts.partials._footer-script')
            <script>
            //  area
            $("#addareaModal").on('shown.bs.modal', function() {
                $("#addcustomerModal").css({
                    opacity: 0.3
                });
                $('#addcustomerModal').css('z-index', 1039);
                $("#editcustomerModal").css({
                    opacity: 0.3
                });
                $('#areamodal-footer').addClass('bg-grey2');
                $('#areamodal-header').addClass('bg-grey2');
                $('#area_modal').removeClass('modal-lg');
                $('#area_modal').addClass('modal-dialog-centered');
                $('input[name=area_name]').focus();
            });
            $('#addareaModal').on('hidden.bs.modal', function() {
                $("#addcustomerModal").css({
                    opacity: 1
                });
                $("#editcustomerModal").css({
                    opacity: 1
                });
                $('#addcustomerModal').css('z-index', 1041);
                $('#modal-footer').removeClass('bg-grey2');
                $('#modal-header').removeClass('bg-grey2');
                $('#area_modal').addClass('modal-lg');
                $('#area_modal').removeClass('modal-dialog-centered');
            });
            //type
            $("#addtypeModal").on('shown.bs.modal', function() {
                $("#addcustomerModal").css({
                    opacity: 0.3
                });
                $("#editcustomerModal").css({
                    opacity: 0.3
                });
                $('#addcustomerModal').css('z-index', 1039);
                $('#typemodal-footer').addClass('bg-grey2');
                $('#typemodal-header').addClass('bg-grey2');
                $('#type_modal').removeClass('modal-lg');
                $('#type_modal').addClass('modal-dialog-centered');
                $('input[name=type_name]').focus();
            });
            $('#addtypeModal').on('hidden.bs.modal', function() {
                $("#addcustomerModal").css({
                    opacity: 1
                });
                $("#editcustomerModal").css({
                    opacity: 1
                });
                $('#addcustomerModal').css('z-index', 1041);
                $('#typemodal-footer').removeClass('bg-grey2');
                $('#typemodal-header').removeClass('bg-grey2');
                $('#type_modal').addClass('modal-lg');
                $('#type_modal').removeClass('modal-dialog-centered');
            });
            //add Customers
            $('#add_customer_form').submit(function(e) {
                e.preventDefault();
                const cd = new FormData(this);
                $('#add_customer_btn').text('Adding...');
                $("#add_customer_btn").prop('disabled', true);
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt.total) * 100);
                                $(".progress-bar").width(percentComplete + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    method: 'POST',
                    url: "{{route('addcustomer')}}",
                    data: cd,
                    cache: false,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $(".progress-bar").width('0%');
                    },
                    success: function(res) {
                        $(".progress-bar").width('0%');
                        if (res.status === 200) {
                            $('#successsound').trigger('play')
                            swal(
                                'Added!',
                                'Customer record has been added successfully',
                                'success'
                            )
                            fetchmodalcustomer();
                            $('#add_customer_btn').text('Add Customer');
                            $("#add_customer_btn").prop('disabled', false);
                            $('#add_customer_form')[0].reset();
                            $('#dvPreview').html("")
                            $('#addcustomerModal').modal('hide');
                        }
                    }

                })
            })

            function fetchmodalcustomer() {
                $.ajax({
                    url: "{{route('fetchdropcustomer')}}",
                    method: 'get',
                    success: function(res) {
                        $('#cust_data').html(res);
                    }
                })
            }
            //area modal
            filltypeadd();
            fillareadd();
            //area dropdown fill
            function fillareadd() {
                $.ajax({
                    url: "{{route('fetchareadata')}}",
                    method: 'get',
                    success: function(res) {
                        output = '<option value="">--Please select Customer type--</option>';
                        for (i = 0; i < res.length; i++) {
                            output += '<option value="' + res[i].id + '">' + res[i].area + '</option>';
                        }
                        $('#areacombobox').html(output);
                        $('#editareacombobox').html(output);
                    }
                })
            }

            //type dropdown fill
            function filltypeadd() {
                $.ajax({
                    url: "{{route('fetchtypedata')}}",
                    method: 'get',
                    success: function(res) {
                        output = '<option value="">--Please select Customer type--</option>';
                        for (i = 0; i < res.length; i++) {
                            output += '<option value="' + res[i].id + '">' + res[i].type + '</option>';
                        }
                        $('#typecombobox').html(output);
                        $('#edittypecombobox').html(output);
                    }

                })
            }
            </script>
            <script language="javascript" type="text/javascript">
            $(function() {
                $("#fileupload").change(function() {
                    $("#dvPreview").html("");
                    var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.jpg|.jpeg|.gif|.png|.bmp)$/;
                    if (regex.test($(this).val().toLowerCase())) {

                        if (typeof(FileReader) != "undefined") {
                            $("#dvPreview").show();
                            $("#dvPreview").html("<img />");
                            $("#dvPreview img").addClass('avatar-img rounded');
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                $("#dvPreview img").attr("src", e.target.result);
                            }
                            reader.readAsDataURL($(this)[0].files[0]);
                        } else {
                            alert("This browser does not support FileReader.");
                        }

                    } else {
                        alert("Please upload a valid image file.");
                    }
                });
            });
            </script>
            <script language="javascript" type="text/javascript">
            $(function() {
                $("#fileeditupload").change(function() {
                    $("#dveditPreview").html("");
                    var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.jpg|.jpeg|.gif|.png|.bmp)$/;
                    if (regex.test($(this).val().toLowerCase())) {

                        if (typeof(FileReader) != "undefined") {
                            $("#dveditPreview").show();
                            $("#dveditPreview").html("<img />");
                            $("#dveditPreview img").addClass('avatar-img rounded');
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                $("#dveditPreview img").attr("src", e.target.result);
                            }
                            reader.readAsDataURL($(this)[0].files[0]);
                        } else {
                            alert("This browser does not support FileReader.");
                        }

                    } else {
                        alert("Please upload a valid image file.");
                    }
                });
            });


            //add area
            $('#add_area_form').submit(function(e) {
                e.preventDefault();
                const cd = new FormData(this);
                $('#add_area_btn').text('Adding...');
                $("#add_area_btn").prop('disabled', true);
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt.total) * 100);
                                $(".progress-bar").width(percentComplete + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    method: 'POST',
                    url: "{{route('addarea')}}",
                    data: cd,
                    cache: false,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $(".progress-bar").width('0%');
                    },
                    success: function(res) {
                        $(".progress-bar").width('0%');
                        if (res.status === 200) {
                            $('#successsound').trigger('play')
                            swal(
                                'Added!',
                                'Area has been added successfully',
                                'success'
                            )
                            fillareadd();
                            $('#add_area_btn').text('Add Area');
                            $("#add_area_btn").prop('disabled', false);
                            $('#add_area_form')[0].reset();
                            $('#addareaModal').modal('hide');
                        }

                    }

                })
            })
            //add Type
            $('#add_type_form').submit(function(e) {
                e.preventDefault();
                const cd = new FormData(this);
                $('#add_Type_btn').text('Adding...');
                $("#add_Type_btn").prop('disabled', true);
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt.total) * 100);
                                $(".progress-bar").width(percentComplete + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    method: 'POST',
                    url: "{{route('addtype')}}",
                    data: cd,
                    cache: false,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $(".progress-bar").width('0%');
                    },
                    success: function(res) {
                        $(".progress-bar").width('0%');
                        if (res.status === 200) {
                            $('#successsound').trigger('play')
                            swal(
                                'Added!',
                                'Area has been added successfully',
                                'success'
                            )
                            filltypeadd();
                            $('#add_type_btn').text('Add Type');
                            $("#add_type_btn").prop('disabled', false);
                            $('#add_type_form')[0].reset();
                            $('#addtypeModal').modal('hide');
                        }

                    }

                })
            })
            $(document).ready(function() {
                var input_id = '#cust_cnic';
                var route = 'uniquecustomercnic';
                var div_id = "#div_cust_cnic";
                var message_id = "#cust_cnic_message";
                var form_btn_id = "#add_customer_btn"
                uniquevalidation(input_id, route, div_id, message_id, form_btn_id);
            })

            $(document).ready(function() {
                var input_id = '#cust_contact';
                var route = 'uniquecustomercontact';
                var div_id = "#div_cust_contact";
                var message_id = "#cust_contact_message";
                var form_btn_id = "#add_customer_btn"
                uniquevalidation(input_id, route, div_id, message_id, form_btn_id);
            })
            </script>
            <!-- add productmodal -->
           <!--Add Product Modal -->
<div class="modal fade bd-example-modal-lg" id="addproductModal" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Product</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset_pro();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Fields Name with * are mandatory</p>
                <form id="add_product_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg">
                            <label for="emp_name">Product Name&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="product_name" id="prod_name" class="form-control form-control-sm"
                                placeholder="Product Name" required>
                            <small class="text-danger" id="prod_name_message"></small>
                        </div>
                        <div class="col-lg">
                            <label for="email">Second Name</label>
                            <input type="text" name="generic_name" class="form-control form-control-sm" id="gen_name"
                                placeholder="Second Name">
                        </div>
                    </div>
                    <div class="my-2 row">
                        <div class="col-lg">
                            <input type="checkbox" name="autobarcode" checked
                                id="chkbarcode"><small>&nbsp;&nbsp;Generate Auto Barcode&nbsp;<strong
                                    class="text-danger">*</strong></small>
                            <input type="number" name="upc_ean" class="form-control form-control-sm" required
                                placeholder="Barcode" id="upc_ean">
                            <small class="text-danger" id="prod_upc_message"></small>
                        </div>
                        <div class="col-lg">
                            <input type="checkbox" name="apply_expiry" id="apply_expiry"><small>&nbsp;&nbsp;Apply
                                Expiry&nbsp;</small>
                            <input type="date" name="expiry_date" class="form-control form-control-sm" required readonly
                                id="expiry_date">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="squareSelect">Category&nbsp;<strong class="text-danger">*</strong></label>
                            <div class="d-flex">
                                <select class="form-control form-control-sm" style="width:100%" id="addCategory"
                                    required name="cat_id">
                                    <!-- ajax rendering -->
                                </select>
                                <a href="" id="addtype" data-toggle="modal" data-target="#addCategoryModal"
                                    class="mx-1 btn btn-success btn-sm btn-link fa fa-plus"></a>
                            </div>
                        </div>
                        <div class="col-lg">
                            <label for="squareSelect">UOM&nbsp;<strong class="text-danger">*</strong></label>
                            <div class="d-flex">
                                <select class="form-control form-control-sm" style="width:100%" id="adduom"
                                    name="uom_id" required>
                                    <option value="">Select UOM</option>

                                    <!-- ajax rendering -->
                                </select>
                                <a href="" id="addarea" data-toggle="modal" data-target="#adduomModal"
                                    class="mx-1 btn btn-success btn-sm btn-link fa fa-plus"></a>
                            </div>
                        </div>
                    </div><br>

                    <input type="checkbox" name="dont_stock_manage" class="my-2"
                        id="stock_manage"><small>&nbsp;&nbsp;Don't
                        Manage Stock</small>
                    <div class="row">
                        <div class="col-lg my-2">
                            <label for="contact">Opening Quantity&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="opening_qty" id="opening_qty" class="form-control form-control-sm"
                                placeholder="Opening Quantity" required>
                            <small class="text-danger" id="qty_error_msg" style="display: none; color: red;">Quantity
                                must be
                                greater than 0.</small>
                        </div>
                        <div class="col-lg my-2">
                            <label for="phone">Cost Price&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="cost_price" class="form-control form-control-sm" id="cost_price"
                                placeholder="Cost price" required>
                            <small class="text-danger" id="cost_error_msg"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg my-2">
                            <label for="contact">Retail Price&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="number" name="retail_price" id="retail_price"
                                class="form-control form-control-sm" placeholder="Retail Price" required>
                            <small class="text-danger" id="retail_error_msg"></small>
                        </div>
                        <div class="col-lg my-2">
                            <label for="phone">Discount(%)</label>
                            <input type="number" name="discount" id="discount" class="form-control form-control-sm"
                                placeholder="Discount(%)">
                        </div>
                        <div class="col-lg my-2">
                            <label for="phone">Final Price</label>
                            <input type="number" name="final_price" id="final_price"
                                class="form-control form-control-sm" placeholder="Final price" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg my-2">
                            <label for="contact" class="m-1">Re Order Level&nbsp;</label>
                            <input type="number" name="reorder_qty" id="reorder" class="form-control form-control-sm"
                                placeholder="Opening Quantity">
                            <small class="text-danger" id="reorder_error_msg"></small>
                        </div>
                        <div class="col-lg my-2">
                            <input type="checkbox" name="supplier" class="my-2" id="chk_supp"><small>&nbsp;&nbsp;Enable
                                Supplier</small><br>
                            <select class="form-control form-control-sm" style="width:100%" id="supp-list"
                                name="supp_id" disabled>
                                <option value="">--Select Supplier--</option>
                                <!-- ajax rendering -->
                            </select>
                        </div>
                    </div>
                    <div class="row my-2">
                        <div class="col-lg">
                            <label for="avatar">Select Image</label>
                            <input type="file" name="product_image" class="form-control" id="fileupload">
                        </div>
                        <div class="col-lg">
                            <div id="dvPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
                    <!-- sub uom card -->
                    <div class="row">
                        <div class="col-md-12">
                            <input type="checkbox" name="have_sub_uom" id="have_sub_uom">&nbsp;&nbsp;<b>Have Sub
                                UOM?</b>
                            <small class="text-danger">&nbsp;&nbsp;(If you sell this product in loose
                                quantity.)</small>
                        </div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="squareSelect">Sub UOM&nbsp;<strong class="text-danger">*</strong></label>
                            <div class="d-flex">
                                <select disabled="disabled" class="form-control form-control-sm" style="width:100%"
                                    id="addsubuom" name="sub_uom" required>
                                    <option value="">--Select Sub UOM--</option>
                                    <!-- ajax rendering -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="squareSelect">Master UOM&nbsp;</label>
                            <div class="d-flex">
                                <input type="text" name="master_uom" class="form-control form-control-sm"
                                    id="addmasteruom" readonly>
                            </div>
                        </div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="phone">Sub To Master UOM Equivalence&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="text" name="equivalent" class="form-control form-control-sm" id="equivalent"
                                placeholder="Equivalent" required disabled="disabled">
                        </div>
                        <div class="col-md-6">
                            <label for="phone">Sale Price&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="sub_price" class="form-control form-control-sm" id="sub_price"
                                placeholder="Sub UOM Price" required disabled="disabled">
                        </div>
                    </div>
                    <!-- end sub uom card -->
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="add_product_btn">Add Product</button>
            </div>
            </form>
        </div>
    </div>
</div>
            <!-- //cash register modal -->
            <div class="modal fade" id="cashregisterclose" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Cash Register</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mx-auto">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="card-title">Cash Close</div>
                                        </div>
                                        <form id="pos_cash_close">
                                            @csrf
                                            <div class="">
                                                <div class="col">
                                                    <label for="cash_in_hand">User</label>
                                                    <input type="text" class="form-control form-control-sm mb-2"
                                                        tabindex=1 readonly value="{{Auth::user()->name}}" required
                                                        name="user" id="user">
                                                    <label for="cash_in_hand">Cash In hand</label>
                                                    <input type="number" class="form-control form-control-sm mb-2"
                                                        tabindex=1 readonly value="" required name="cash_in_hand"
                                                        id="cash_in_hand">
                                                    <label for="cash_in_hand">Total Sales</label>
                                                    <input type="text" class="form-control form-control-sm mb-2"
                                                        tabindex=1 readonly value="" required name="total_sales"
                                                        id="total_sales">
                                                    <label for="cash_in_hand">Cheques' Total</label>
                                                    <input type="text" class="form-control form-control-sm mb-2"
                                                        tabindex=1 readonly value="0" required name="total_cheques"
                                                        id="total_cheques">
                                                    <label for="cash_in_hand">Total Return</label>
                                                    <input type="number" class="form-control form-control-sm mb-2"
                                                        tabindex=1 readonly value=0 required name="total_return"
                                                        id="total_return">
                                                    <label for="cash_in_hand">Closing Amount</label>
                                                    <input type="number" class="form-control form-control-sm mb-2"
                                                        tabindex=1 readonly required name="closing_amount"
                                                        id="closing_amount">
                                                </div>
                                            </div>
                                            <div class="card-action ">
                                                <button type="submit" class="btn btn-sm btn-danger float-right mt--3"
                                                    id="btn_close">Close</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--                 <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div> -->

                    </div>
                </div>
            </div>

            <!--Invoice Modal -->
            <div class="modal fade" id="searchinvoicesmodal" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Search Invoice</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="input-icon mx-3 mb-2">
                                <!--                     <input type="hidden" name="prod_id" id="invoice_id"> -->
                                <input type="text" class="form-control form-control-sm" required
                                    placeholder="Search Invoice..." name="search_invoice" id="search_invoice"
                                    autocomplete="off">
                                <span class="input-icon-addon">
                                    <i class="fa fa-search"></i>
                                </span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" id="btn_search" class="btn btn-sm btn-primary">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Hold Invoices -->
            <div class="modal fade bd-example-modal-lg" id="hold_invoices_modal" tabindex="-1" role="dialog"
                data-backdrop="static" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Hold Invoices</h5>
                        </div>
                        <div class="modal-body ">
                            <div class="container">
                                <div class="table-responsive" id="show_hold_invoices">
                                    <h6 class="text-center text-secondary ">Loading...</h6>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- hold invoice modal -->
            <div class="modal fade bd-example-modal-lg" id="holdinvoicelist" tabindex="-1" role="dialog"
                data-backdrop="static" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Sale Invoice</h5>
                            <a class="btn btn-light text-capitalize border-0" id="printbtn"
                                data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print
                            </a>
                        </div>
                        <div class="modal-body">
                            <div class="container" id="printholdinvoice">
                                <!-- rendring -->
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button"  class="btn btn-sm btn-secondary" data-dismiss="modal" >Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
generateinvoice();
fetchallcustcat();
loadpurchasecart();
fetchcustinfo();
//product
fillcatadd();
filluomadd();
barcodecondition();
$("#addCategoryModal").on('shown.bs.modal', function() {
    $("#addproductModal").css({
        opacity: 0.3
    });
    $("#editproductModal").css({
        opacity: 0.3
    });
    $('#addproductModal').css('z-index', 1039);

    $('#catmodal-footer').addClass('bg-grey2');
    $('#catmodal-header').addClass('bg-grey2');
    $('#cat_modal').removeClass('modal-lg');
    $('#cat_modal').addClass('modal-dialog-centered');
    $('input[name=cat_name]').focus();
});
$('#addCategoryModal').on('hidden.bs.modal', function() {
    $("#addproductModal").css({
        opacity: 1
    });
    $("#editproductModal").css({
        opacity: 1
    });
    $('#addproductModal').css('z-index', 1041);

    $('#catmodal-footer').removeClass('bg-grey2');
    $('#catmodal-header').removeClass('bg-grey2');
    $('#cat_modal').addClass('modal-lg');
    $('#cat_modal').removeClass('modal-dialog-centered');
});
//type
$("#adduomModal").on('shown.bs.modal', function() {
    $("#addproductModal").css({
        opacity: 0.3
    });
    $("#editproductModal").css({
        opacity: 0.3
    });
    $('#addproductModal').css('z-index', 1039);

    $('#uommodal-footer').addClass('bg-grey2');
    $('#uommodal-header').addClass('bg-grey2');
    $('#uom-modal').removeClass('modal-lg');
    $('#uom-modal').addClass('modal-dialog-centered');
    $('input[name=uom_name]').focus();
});
$('#adduomModal').on('hidden.bs.modal', function() {
    $("#addproductModal").css({
        opacity: 1
    });
    $("#editproductModal").css({
        opacity: 1
    });
    $('#addproductModal').css('z-index', 1041);
    $('#uommodal-footer').removeClass('bg-grey2');
    $('#uommodal-header').removeClass('bg-grey2');
    $('#uom-modal').addClass('modal-lg');
    $('#uom-modal').removeClass('modal-dialog-centered');
});
//category dropdown fill
function fillcatadd() {
    $.ajax({
        url: "{{route('fetchcombocat')}}",
        method: 'get',
        success: function(res) {
            output = '<option value="">--Please select Category--</option>';
            for (i = 0; i < res.length; i++) {
                output += '<option value="' + res[i].id + '">' + res[i].cat_name + '</option>';
            }
            $('#addCategory').html(output);
            $('#editCategory').html(output);
        }
    })
}

function filluomadd() {
    $.ajax({
        url: "{{route('fetchcombouom')}}",
        method: 'get',
        success: function(res) {
            output = '<option value="">--Please select UOM--</option>';
            for (i = 0; i < res.length; i++) {
                output += '<option value="' + res[i].id + '">' + res[i].uom_name + '</option>';
            }
            $('#adduom').html(output);
            $('#addsubuom').html(output);
            $('#edituom').html(output);
        }
    })
}
//add UOM
$('#add_uom_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $('#add_uom_btn').text('Adding...');
    $("#add_uom_btn").prop('disabled', true);
    $.ajax({
        xhr: function() {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    var percentComplete = ((evt.loaded / evt.total) * 100);
                    $(".progress-bar").width(percentComplete + '%');
                }
            }, false);
            return xhr;
        },
        method: 'POST',
        url: "{{route('adduom')}}",
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $(".progress-bar").width('0%');
        },
        success: function(res) {
            $(".progress-bar").width('0%');
            if (res.status === 200) {
                $('#successsound').trigger('play')
                swal(
                    'Added!',
                    'UOM has been added successfully',
                    'success'
                )
                filluomadd()
                $('#add_uom_btn').text('Add Category');
                $("#add_uom_btn").prop('disabled', false);
                $('#add_uom_form')[0].reset();
                $('#adduomModal').modal('hide');
            }

        }
    })
})

//add categories
$('#add_category_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $('#add_category_btn').text('Adding...');
    $("#add_category_btn").prop('disabled', true);
    $.ajax({
        xhr: function() {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    var percentComplete = ((evt.loaded / evt.total) * 100);
                    $(".progress-bar").width(percentComplete + '%');
                }
            }, false);
            return xhr;
        },
        method: 'POST',
        url: "{{route('addcategory')}}",
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $(".progress-bar").width('0%');
        },
        success: function(res) {
            $(".progress-bar").width('0%');
            if (res.status === 200) {
                $('#successsound').trigger('play')
                swal(
                    'Added!',
                    'Category has been added successfully',
                    'success'
                )
                fillcatadd();
                $('#add_category_btn').text('Add Category');
                $("#add_category_btn").prop('disabled', false);
                $('#add_category_form')[0].reset();
                $('#addCategoryModal').modal('hide');
            }

        }

    })
})

function barcodecondition() {
    if ($('#chkbarcode').is(':checked')) {
        autogenbarcode();
        $("#upc_ean").prop('readonly', true);
    } else {
        $("#upc_ean").prop('readonly', false);
        $("#upc_ean").val("");
    }
}

//check autobarcode
$('#chkbarcode').click(function() {
    barcodecondition();
})
//check autobarcode on modal open
$('#addcustomer').click(function() {
    barcodecondition();
})

function autogenbarcode() {
    $.ajax({
        url: "{{route('auto_gen_barcode')}}",
        method: 'get',
        success: function(res) {
            $('#upc_ean').val(res);
            $('.edit_upc_ean').val(res);
        }
    })
}

var today = new Date();
//expiry check
$('#apply_expiry').click(function() {
    //If the checkbox is checked.
    if ($(this).is(':checked')) {
        //Enable the Expiry date field
        $('#expiry_date').attr("readonly", false);
        document.getElementById("expiry_date").value = today.getFullYear() + '-' + ('0' + (today.getMonth() +
            1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
        document.getElementById("expiry_date").min = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1))
            .slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
    } else {
        //If it is not checked
        $('#expiry_date').attr("readonly", true);
        document.getElementById("expiry_date").value = "";
    }
});
$('#chk_supp').click(function() {
    //If the checkbox is checked.
    if ($(this).is(':checked')) {
        //Enable the Expiry date field
        $('#supp-list').attr("disabled", false);
    } else {
        //If it is not checked
        $('#supp-list').attr("disabled", true);
        document.getElementById("supp-list").value = "";
    }
});
//calculate discount
$("#discount").on('keyup', function() {
    var retail = $("#retail_price").val();
    var discount = $("#discount").val();
    (retail === "" || retail === 0) ? retail = 0: retail = parseInt(retail);
    (discount === "" || discount === 0) ? discount = 0: discount = parseInt(discount);
    discount = ((discount / 100) * retail);
    var finalprice = retail - discount;
    $("#final_price").val(finalprice);
})

$("#retail_price").on('keyup', function() {
    var retail = $("#retail_price").val();
    var discount = $("#discount").val();
    (retail === "" || retail === 0) ? retail = 0: retail = parseInt(retail);
    (discount === "" || discount === 0) ? discount = 0: discount = parseInt(discount);
    discount = ((discount / 100) * retail);
    var finalprice = retail - discount;
    $("#final_price").val(finalprice);
})

$('#add_product_form').submit(function(e) {
    e.preventDefault();
    let checkqty = true;
    let checkcost = true;
    let checkretail = true;
    let checkreorder = true;
    let qty = parseInt($('#opening_qty').val())
    let cost = parseInt($('#cost_price').val())
    let retail = parseInt($('#retail_price').val())
    let reorder = parseInt($('#reorder').val())
    if (qty <= 0) {
        $('#qty_error_msg').html('Quantity cannot be less than 1')
        checkqty = false;
    } else {
        $('#qty_error_msg').html('')
        checkqty = true;
    }
    if (cost <= 0) {
        $('#cost_error_msg').html('Cost Price cannot be less than 0 or negative')
        checkcost = false;
    } else {
        $('#cost_error_msg').html('')
        checkcost = true;
    }
    if (retail <= 0) {
        $('#retail_error_msg').html('Retail Price cannot be less than 0 or negative')
        checkretail = false;
    } else if (retail < cost) {
        $('#retail_error_msg').html('Cost Price cannot be less than retail price')
        checkretail = false;
    } else {
        $('#retail_error_msg').html('')
        check = true;
    }
    if (reorder < 0) {
        $('#reorder_error_msg').html('Reorder quantity cannot be negative');
        checkreorder = false;
    } else {
        $('#reorder_error_msg').html('')
        checkreorder = true;
    }
    if (checkqty && checkcost && checkretail && checkreorder) {
        const cd = new FormData(this);
        $('#add_product_btn').text('Adding...');
        $("#add_product_btn").prop('disabled', true);
        $.ajax({
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = ((evt.loaded / evt.total) * 100);
                        $(".progress-bar").width(percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            method: 'POST',
            url: "{{route('addproducts')}}",
            data: cd,
            cache: false,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $(".progress-bar").width('0%');
            },
            success: function(res) {
                $(".progress-bar").width('0%');
                $('#successsound').trigger('play')
                swal(
                    'Added!',
                    'Product has been added successfully',
                    'success'
                )
                $('#add_product_btn').text('Add Product');
                $("#add_product_btn").prop('disabled', false);
                $('#add_product_form')[0].reset();
                $("#dvPreview").html("");
                $('#addproductModal').modal('hide');

            }

        })
    }
})
$(function() {
    $("#fileimgupload").change(function() {
        $("#dvimgPreview").html("");
        var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.jpg|.jpeg|.gif|.png|.bmp)$/;
        if (regex.test($(this).val().toLowerCase())) {

            if (typeof(FileReader) != "undefined") {
                $("#dvimgPreview").show();
                $("#dvimgPreview").html("<img />");
                $("#dvimgPreview img").addClass('avatar-img rounded');
                var reader = new FileReader();
                reader.onload = function(e) {
                    $("#dvimgPreview img").attr("src", e.target.result);
                }
                reader.readAsDataURL($(this)[0].files[0]);
            } else {
                alert("This browser does not support FileReader.");
            }

        } else {
            alert("Please upload a valid image file.");
        }
    });
});

function secondName() {
    $('#gen_name').val('_' + $('#prod_name').val())
}

function editsecondName() {
    $('#generic_name').val('_' + $('#product_name').val())
}
//manage stock
$('#stock_manage').click(function() {
    //If the checkbox is checked.
    managestock();
});

//managestock function
function managestock() {
    if ($('#stock_manage').is(':checked')) {
        //Enable the Expiry date field
        $('#opening_qty').attr("disabled", true);
        $('#reorder').attr("disabled", true);
        $('#opening_qty').val(0);
        $('#reorder').val(0);
    } else {
        //If it is not checked
        $('#opening_qty').attr("disabled", false);
        $('#reorder').attr("disabled", false);
    }
}
// f2 shortcut key
document.addEventListener('keydown', function(event) {
    if (event.code === 'F2') {
        event.preventDefault(); // prevent default F2 functionality
        document.getElementById('pyment_amount').focus(); // move cursor to payment_amount input field
    }
});

// autofocus on searchbar
function addProductToGrid(product) {
    // code to add the product to the grid goes here

    // set focus to the search bar
    document.getElementById("productlist").focus();

    // optionally, you can clear the search bar value after adding a product
    document.getElementById("productlist").value = "";
}

function validateQuantity() {
    var quantityInput = document.getElementById("prd_qty");
    var quantity = quantityInput.value;

    // Remove any non-digit characters
    quantity = quantity.replace(/[^\d]/g, '');

    // Limit the number of digits to 4
    if (quantity.length > 4) {
        quantity = quantity.substring(0, 4);
    }

    // Concatenate a decimal point
    if (quantity.length > 0) {
        quantity = quantity.substring(0, quantity.length - 2) + '.' + quantity.substring(quantity.length - 2);
    }

    // Update the input value
    quantityInput.value = quantity;

    if (isNaN(quantity) || quantity <= 0) {
        document.getElementById("quantity-error").style.display = "block";
        quantityInput.setCustomValidity("Please enter a valid quantity");
    } else {
        document.getElementById("quantity-error").style.display = "none";
        quantityInput.setCustomValidity("");
    }
}




// Get the "prod_data" element
var prodData = document.getElementById("prod_data");

// Get the "productlist" input field
var productList = document.getElementById("productlist");

// Add an event listener to the "prod_data" element
prodData.addEventListener("click", function() {
    // Move the focus to the "productlist" input field
    productList.focus();
});
$(document).ready(function() {
    $('#uom_id').on('change', function() {
        var selectedOption = $("#uom_id option:selected");
        if (selectedOption.data("type") === "uom_id") {
            var uom = this.value;

            // Your code for uom_name goes here
        } else if (selectedOption.data("type") === "sub_uom") {
            var sub_uom = this.value;
            // Your code for sub_uom goes here
        }
        $.ajax({
            url: "{{ route('fetchsubuomdata') }}",

            type: "POST",
            data: {
                uom: uom,
                sub_uom: sub_uom,
                product_id: $('#prod_id').val(),
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {

                if (result.uom) {
                    $("#stock_qty").val(result.uom.qty);
                    $("#saleprice").val(result.uom.fretailprice);
                } else if (result.subuoms) {

                    $("#stock_qty").val(result.subuoms.f_equivalent);
                    $("#saleprice").val(result.subuoms.sub_price);
                }
            }
        });
    });
});
/* enbale and disable pos fields  */
$(document).ready(function() {

    $.ajax({
        url: "{{ route('getposconfig')}}",
        type: "get",
        dataType: 'json',

        success: function(result) {
            if (result.qty_pos != null) {
                if (result.qty_pos === 'Y') {
                    $("#prd_qty").prop("readonly", false);
                }
            }

            if (result.price_pos === 'Y') {
                $("#saleprice").prop("readonly", false);
            } else {
                $("#saleprice").prop("readonly", true);
            }

        }
    });
});
$(document).ready(function() {
    $('form').submit(function(event) {
        var quantity = parseFloat($('#prd_qty').val());
        if (quantity <= 0 || isNaN(quantity)) {
            event.preventDefault(); // Prevent form submission
            $('#quantity-error').show();
        }
    });

    $('#prd_qty').on('input', function() {
        var quantity = parseFloat($(this).val());
        if (quantity > 0 || isNaN(quantity)) {
            $('#quantity-error').hide();
        } else {
            $('#quantity-error').show();
        }
    });
});
/* add sub uom */
$(document).ready(function() {
    // Assuming the checkbox has the id "have_sub_uom"
    $('#have_sub_uom').change(function() {
        if ($(this).is(':checked')) {
            // Checkbox is checked, show and enable the fields
            $('#addsubuom').closest('.row').show();
            $('#addsubuom').prop('disabled', false);

            $('#addmasteruom').closest('.row').show();
            $('#addmasteruom').prop('disabled', false);

            $('#equivalent').closest('.row').show();
            $('#equivalent').prop('disabled', false);

            $('#sub_price').closest('.row').show();
            $('#sub_price').prop('disabled', false);
        } 
        else 
        {
            // Checkbox is unchecked, hide and disable the fields
            $('#addsubuom').closest('.row').hide();
            $('#addsubuom').prop('disabled', true);

            $('#addmasteruom').closest('.row').hide();
            $('#addmasteruom').prop('disabled', true);

            $('#equivalent').closest('.row').hide();
            $('#equivalent').prop('disabled', true);

            $('#sub_price').closest('.row').hide();
            $('#sub_price').prop('disabled', true);
        }
    });

    // Initially hide and disable the fields
    $('#addsubuom').closest('.row').hide();
    $('#addsubuom').prop('disabled', true);

    $('#addmasteruom').closest('.row').hide();
    $('#addmasteruom').prop('disabled', true);

    $('#equivalent').closest('.row').hide();
    $('#equivalent').prop('disabled', true);

    $('#sub_price').closest('.row').hide();
    $('#sub_price').prop('disabled', true);
});
/* dynamically data fetched in the master uom field  */
$(document).ready(function() {
    // Assuming the dropdown has the id "adduom" and the input field has the id "otherInput"
    $('#adduom').change(function() {
        var selectedOption = $(this).find('option:selected'); // Get the selected option
        var selectedText = selectedOption.text(); // Get the text of the selected option
        $('#addmasteruom').val(selectedText); // Set the text in the input field
    });
});

 /// New pos functionality

 $(document).on('click', '.deleteicon', function(e) {
    e.preventDefault();
    let tempid = $(this).attr('id');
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
                text: 'Yes, delete it!',
                className: 'btn btn-success'
            }
        }
    }).then((Delete) => {
        if (Delete) {
            $.ajax({
                method: 'get',
                url: "{{route('loadorderprocess.delete')}}",
                data: {
                    id: tempid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        swal(
                            'Deleted!',
                            'Product has been deleted successfully.',
                            'success'
                        )
                        loadpurchasecart();
                    }
                }
            })
        }
    })
})

function loadpurchasecart() {
 let invc_no=$('#invc_no').val();
 
$.ajax({
    url: "{{route('loadorderprocess.pos')}}",
    method: 'get',
    data: {
        id: invc_no,
        _token: '{{csrf_token()}}'
    },
    success: function(res) {
      
        $('#purchase_cart_tbl').html(res.output);
        $('#posorder_total').html(res.payable);
        $('#sale_netpayable').html(res.payable);
        $('#sale_changeamount').val(res.payable);
    }
})
}

//addto cart
$('#prod_processpos').submit(function(e){
    e.preventDefault();
    const fd=new FormData(this);
    $.ajax({
        method:'post',
        url:'searchorderprocess',
        data:fd,
        cache:false,
        processData:false,
        contentType:false,
        success:function(res)
        {   
            if(res.status===200)
            {
                $('#prod_processpos')[0].reset();
                loadpurchasecart();       
            }
            else if(res.status===100)
                swal("Warning!", "Product has been expired!", {
                    icon : "error",
                    buttons: {
                        confirm: {
                            className : 'btn btn-danger'
                        }
                    },
                });
            else if(res.status===201)
            {
                swal("Warning!", "The require quantity is not available!", {
                    icon : "error",
                    buttons: {
                        confirm: {
                            className : 'btn btn-danger'
                        }
                    },
                });
            }
            else if(res.status===202)
            {
                swal("Warning!", "The require quantity is not available anymore!", {
                    icon : "error",
                    buttons: {
                        confirm: {
                            className : 'btn btn-danger'
                        }
                    },
                });
            }
            else if(res.status===203)
            {
                swal("Warning!", "Quantity cannot be les than 1!", {
                    icon : "error",
                    buttons: {
                        confirm: {
                            className : 'btn btn-danger'
                        }
                    },
                });
            }
            $('#prod_id').val("");
            $(".ui-autocomplete").hide();
            $("#productlist").focus();

        }
    })
})
//load process product add in cart
$(document).on('click','.plus-card',function(e){
    e.preventDefault();
    let prod_id=$(this).attr('id');
    $.ajax({
        method:'get',
        url:'plusincard',
        data:
        {
            id:prod_id,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            if(res.status===200)
            {
                loadpurchasecart();
            } 
            else if(res.status===202)
            {
                swal("Warning!", "The require quantity is not available anymore!", {
                    icon : "error",
                    buttons: {
                        confirm: {
                            className : 'btn btn-danger'
                        }
                    },
                });
            }
            else if(res.status === 203){
                    swal(
                        'Warning',
                        'Quantity should be not greater than product!',
                        'warning'
                    )
                }
            $('#prod_id').val("");
            

        }

    })

})
//load process product minus in cart
$(document).on('click','.minus-card',function(e){
    e.preventDefault();
    let prod_id=$(this).attr('id');
    $.ajax({
        method:'get',
        url:'minusfromcard',
        data:
        {
            id:prod_id,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            if(res.status===200)
            {
                loadpurchasecart();
            }
            else if(res.status===202)
            {
                swal("Warning!", "The quantity should be greater than 0!", {
                    icon : "error",
                    buttons: {
                        confirm: {
                            className : 'btn btn-danger'
                        }
                    },
                });
            }
            $('#prod_id').val("");

        }

    })

})
//fwtch customer information
function fetchcustinfo()
{
    var invcid=$('#invc_no').val();
    $.ajax({
    method:'get',
    url:'fetchcustomer_info',
    data:{
    id:invcid,
    _token:'{{csrf_token()}}'
    },
    success:function(res){
        $('#cust_id').val(res.customer_id);
      $('#customer_name').val(res.cust_name);
      $('#customer_contact').val(res.contact);
      $('#cust_data').val(res.customer_id);
      $('#sal_prev_bal').html(res.balance);
      
    }
})
return true;
}

//calculate discount
function cal_netpayable()
{
    var order_total=parseInt($("#posorder_total").text());
    var discount=$('#discount_textbox').val();
    var payables=0;
    var prev_balance=parseInt($('#sal_prev_bal').text());
    if ($("#percentradio").prop("checked"))
    { discount!=="" ? discount=(parseInt(discount)*(order_total+prev_balance))/100 : discount=0;}
      
    (discount!=="" || discount!==0)? payables=(order_total+prev_balance-discount):payables=(order_total+prev_balance-0);
    (discount==="" || discount===0) ?  $('#discount_amount').html('00') : $('#discount_amount').html(discount); 
    payables!==0 ? $('#sale_netpayable').html(payables) : $('#sale_netpayable').html('00');
    cal_change();
}
//calculate change
function cal_change() {
    var change = 0;
    var order_total = parseInt($("#sale_netpayable").text());
    var payment = $('#pyment_amount').val();
    payment = payment !== "" ? parseInt(payment) : 0;

    if (!isNaN(order_total) && !isNaN(payment)) {
        change = payment - order_total;
    }

    $('#sale_changeamount').val(change);
}


$('#pyment_amount').on('focus',function(){
    $('#pyment_amount').select();
})

/// btn checkout

$(document).on('click','#btn_checkout_complete',function(e){
    // $("#btn_checkout_complete").prop('disabled', true);

    var cust_id=$('#cust_id').val();
    var order_total=parseInt($("#posorder_total").text());
    var sale_netpayable=parseInt($("#sale_netpayable").text());
    var prev_balance=parseInt($("#sal_prev_bal").text());
  
    var discount_amount=parseInt($("#discount_amount").text());
    var payment_amount=parseInt($("#pyment_amount").val());
    var sale_changeamount=parseInt($("#sale_changeamount").val());
    var invoice_no=$('#invoice_no').val();
    var invc_no=$('#invc_no').val();
    var user_id=$('#userid').val();
    var builty_no=$('#builty_no').val();
    var vehicle_no=$('#vehicle_no').val();
    var address=$('#address').val();
    var checkboxvalue=$('#checkboxvalue').val();
   
    $.ajax({
        url:'salecheckoutcomplete',
        method:'post',
        data:{
            cust_id:cust_id,
            order_total:order_total,
            net_payable:sale_netpayable,
            discount_amount:discount_amount,
            payment_amount:payment_amount,
            change_amount:sale_changeamount,
            invoice_no:invoice_no,
            hidden_invoice_no:invc_no,
            prev_balance:prev_balance,
            user_id:user_id,
            builty_no:builty_no,
            vehicle_no:vehicle_no,
            address:address,
            checkboxvalue:checkboxvalue,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            if(res.status==200)
            {        
                if(reset()){
                    if(generateinvoice())
                    {
                        invoiceprint(invoice_no)
                    }
                }
            }else if(res.status==201){
                swal("Information!", "'Payment Amount' cannot be less than 'Net Payables'", {
                    icon : "info",
                    buttons: {
                        confirm: {
                            className : 'btn btn-info'
                        }
                    },
                });
            }else if(res.status==202)
            {
                swal("Warning!", "For the transaction please add some product in cart. ", {
                    icon : "warning",
                    buttons: {
                        confirm: {
                            className : 'btn btn-warning'
                        }
                    },
                });
            }
            else if(res.status==203)
            {
                swal("Warning!", "Please enter builty Information!.", {
                    icon : "warning",
                    buttons: {
                        confirm: {
                            className : 'btn btn-warning'
                        }
                    },
                });
            }
          
            $("#btn_checkout_complete").prop('disabled', false);

        }

    })
})
//pos invoice generator
function generateinvoice()
{
    $.ajax({
        url:'invoice_generator',
        method:'get',
        success:function(res){
           $('#invoice_no').val("SL-"+res.invoice_no)
        }
    })
    return true;
}
//fwtch customer information
function fetchcust_info()
{
    var custid=$('#cust_data').children("option:selected").val();
    $.ajax({
    method:'get',
    url:'fetchcust',
    data:{
    id:custid,
    _token:'{{csrf_token()}}'
    },
    success:function(res){
    $('#cust_id').val(res.id);
    $('#customer_name').val(res.cust_name);
    $('#cust_data').val(res.id);
    $('#customer_contact').val(res.contact);
    }
})
return true;
}

function invoiceprint(invoice)
{
    var invoice_no=invoice
    $.ajax({
        method:'post',
        url:'invoiceprint',
        data:{
            invoice:invoice_no,
            _token:$('meta[name="csrf-token"]').attr('content'),
        },
        cache:false,
        success:function(res)
        {
          $('#printinvoice').html(res);
          $('#invoice').modal('show');
          //console.log(res)

        }
    })
}

//category wise filter
function filterprods()
{
    var catid=$('#prod_cat').val();
$.ajax({
    method:'get',
    url:'fetch_prods',
    data:{
    id:catid,
    _token:'{{csrf_token()}}'
    },
    success:function(res){
     ($('#prod_data').html(res))
    }
})
}

    //fetchcustomer & categories
    function fetchallcustcat(){
    $.ajax({
        url:'fetch_all',
        method:'get',
        success:function(res){
            $('#prod_cat').html(res.categories)      
            $('#cust_data').html(res.customers); 
            $('#prod_data').html(res.products)
           
            previousbalance($('#cust_data').val());
        }
    })
    return true;
}

$(document).on('click','.addgridcard',function(e){
   e.preventDefault();
   let pro_id=$(this).attr('id');
   let invc_no=$('#invoiceno').val();
   let cust_id=$('#cust_id').val();
   $.ajax({
        method:'post',
        url:'addtocard_list_prod',
        data:{
        id:pro_id,
        invc_no:invc_no,
        cust_id:cust_id,
        _token:$('meta[name="csrf-token"]').attr('content'),
        },
        success:function(res)
        {
            if(res.status===200)
            {
                loadpurchasecart();
            }
            else if(res.status===201)
            {
                swal("Warning!", "The require quantity is not available!", {
                    icon : "error",
                    buttons: {
                        confirm: {
                            className : 'btn btn-danger'
                        }
                    },
                });
            }
            else if(res.status===202)
            {
                swal("Warning!", "The require quantity is not available anymore!", {
                    icon : "error",
                    buttons: {
                        confirm: {
                            className : 'btn btn-danger'
                        }
                    },
                });
            }
        }
   })
})
$(document).on('click','#redirect_orderlist',function(e){
    $.ajax({
    url: 'redirect_orderlist',
    type: 'GET',
    success: function(response) {
        if (response.redirect) {
            window.location.href = response.redirect;
        }
    }
});
})
</script>
<footer class="footer">
    <div class="container-fluid">
        <nav class="pull-left">
            <ul class="nav">
                <li class="nav-item">
                    <!-- Developed with &nbsp;<i class="fa fa-heart heart text-danger"></i>&nbsp; by &nbsp;<a href="https://technicmentors.com/" target="_blank">Technic Mentors</a>	 -->
                </li>
                <!-- <li class="nav-item">
				<a class="nav-link" href="#">
					Help
				</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="#">
						Licenses
					</a>
				</li> -->
            </ul>
        </nav>
        <div class="copyright ml-auto">
            Developed with &nbsp;<i class="fa fa-heart heart text-danger"></i>&nbsp; by &nbsp;<a
                href="https://technicmentors.com/" target="_blank">Technic Mentors</a>
        </div>
    </div>
</footer>

</html>