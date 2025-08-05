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
    <div class="bg-primary-gradient" style="height:60px;">
        <div class="card-body">
            <div class="row">
                <div class="card-title col-md-2 ml-4"><strong class="text-white">Point Of Sale</strong></div>
                <div class="col-md-1 ml-4"></div>
                <div class="col-md-1 ml-4">
                    <button class="btn btn-default btn-sm mb-2" onclick="myFunction()" style="width:100px">
                        <span class="btn-label">
                            <i class="fas fa-money-bill-alt"></i>
                        </span>
                        Payment
                    </button>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-sm mb-2" id="hold_invoice" style="background-color:#D3D3D3;width:100px">
                        <span class="btn-label">
                            <i class="fas fa-pause-circle"></i>
                        </span>
                        Hold
                    </button>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-sm mb-2" style="background-color:#FFA500;width:100px" data-toggle="modal"
                        data-target="#searchinvoicesmodal">
                        <span class="btn-label">
                            <i class="fas fa-print"></i>
                        </span>
                        View Invoice
                    </button>
                </div>
                <!--  </div>
                        <div class="row"> -->
                <div class="col-md-1">
                    <button class="btn btn-secondary btn-sm mb-2" data-toggle="modal" data-target="#cashregisterclose"
                        id="cashclosepos" style="width:100px">
                        <span class="btn-label">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </span>
                        Cash Register
                    </button>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-success btn-sm mb-2" id="refresh" style="width:100px">
                        <span class="btn-label">
                            <i class="fa fa-redo"></i>
                        </span>
                        Refresh
                    </button>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-sm mb-2" style="background-color:#90ee90;width:100px" id="btnholdinvoice"
                        data-toggle="modal" data-target="#hold_invoices_modal">
                        <span class="btn-label">
                            <i class="fas fa-file-invoice"></i>
                        </span>
                        Hold Invoice
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="{{route('invoices')}}" class="btn btn-danger btn-sm mb-2 btn btn-danger btn-sm delete_all"
                        onclick="emptycart();" style="width:100px">
                        <span class="btn-label">
                            <i class="fas fa-power-off"></i>
                        </span>
                        Close
                    </a>
                </div>
                <div class="col-md-1 pb-1">
                    <input type="text" class="form-control form-control-sm" id="invoice_no" readonly value="SL-1">
                </div>
            </div>
        </div>
    </div>
    <div class="page-inner mt--3">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- <div class="card-header p-1 pl-3 ">
                        <div class="card-head-row">
                            <div class="card-title"><strong>Point Of Sale</strong></div>
                            <div class="card-tools">

                            </div>
                        </div>
                    </div> -->
                    <div class="card-body p-1 pl-3">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card card-body" style="height: 210px;">
                                    <form id="posform">
                                        @csrf
                                        <div class="row mt-1">
                                            <div class="col-md-12 mb-2">
                                                <label for="title" class="control-block mb-0"
                                                    style="width: 350px;">Search
                                                    Product By Name/Barcode</label>
                                                <div class="input-group flex-grow-1">
                                                    <input type="text" class="form-control form-control-sm" required
                                                        tabindex="1" placeholder="Search Product ..." name="search_name"
                                                        id="productlist" autocomplete="on" autofocus>
                                                    <div class="input-group-append ml-3">
                                                        <span class="input-group-text"><i
                                                                class="fa fa-search"></i></span>
                                                    </div>
                                                    <a href="" data-toggle="modal" data-target="#addproductModal"
                                                        class="mx-1 text-success mt-2 fa fa-plus"></a>
                                                    <!-- <button type="button"
                                                class="btn btn-sm btn-success btn-link fa fa-plus ml-3"
                                                data-toggle="modal" data-target="#addproductModal"></button> -->
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="">Product</label>
                                                <input type="hidden" name="prod_id" id="prod_id">
                                                <input type="text" id="pro_name" tabindex="2" readonly
                                                    class="form-control form-control-sm">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="title" class="control-block">Stock</label>
                                                <input type="number" required tabindex="3" name="qty"
                                                    class="form-control form-control-sm" id="stock_qty" readonly>
                                            </div>
                                            <div class="col-md-4" id="div_subuom">
                                                <label for="title" class="control-block">UOM</label>
                                                <select class="form-control form-control-sm" tabindex="4" id="uom_id"
                                                    name="uom"></select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="title" class="control-block">Quantity</label>
                                                <input type="text" required readonly tabindex="5" name="qty"
                                                    class="form-control form-control-sm" value="1" id="prd_qty"
                                                    maxlength="7">
                                                <div id="quantity-error" style="display: none; color: red;">Quantity
                                                    must be greater than 0.</div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="title" class="control-block">Unit Price</label>
                                                <input required type="number" readonly id="saleprice" tabindex="6"
                                                    class="form-control form-control-sm unitprice" name="unitprice"
                                                    step="any">
                                            </div>
                                            <div class="col-md-4">
                                                <br>
                                                <input type="submit" value="Add" tabindex="7"
                                                    class="btn btn-success btn-sm form-control form-control-sm">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="title" class="control-block">Customer</label><br>
                                            <div class="d-flex mb-2">
                                                <select class="form-control form-control-sm search-dropdown"
                                                    style="width:100%" id="cust_data" onchange="fetchcust_info()">
                                                    <!-- ajax rendering -->
                                                </select>
                                                <a href="" id="pos_cust_name" data-toggle="modal"
                                                    data-target="#addcustomerModal"
                                                    class="mx-1 text-success mt-2 fa fa-plus"></a>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="title" class="control-block">Name</label>
                                            <input type="text" id="cust_name" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="title" class="control-block">Contact#</label>
                                            <input type="text" id="cust_contact" class="form-control form-control-sm"
                                                data-inputmask="'mask': '0399-9999999'" oninput="updateBuiltyContact()">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="title" class="control-block ">Address</label>
                                            <input type="text" id="cust_address" class="form-control form-control-sm"
                                                oninput="updateBuiltyAddress();">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card card-body" style="height: 210px;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="">Builty Address</label>
                                            <input type="text" id="builty_address" name="builty_address"
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Builty Contact#</label>
                                            <input type="text" id="builty_contact"
                                                data-inputmask="'mask': '0399-9999999'" name="builty_contact"
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Freight Charges&nbsp;<strong
                                                    class="text-danger">*</strong></label>
                                            <input type="number" id="freight_exp" name="freight_exp"
                                                class="form-control form-control-sm" value="0" step="any" required
                                                onkeyup="cal_netpayable();loadcart()">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Labour</label>
                                            <select id="labour_id" name="labour_id"
                                                class="form-control form-control-sm">
                                                <option value="">Please select</option>
                                                @foreach($labours as $list)
                                                <option value="{{$list->id}}">{{$list->labour_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Labour Expense</label>
                                            <input type="number" id="labour_exp" name="labour_exp"
                                                onkeyup="cal_netpayable();loadcart()"
                                                class="form-control form-control-sm" value="0" step="any">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt--3">
                            <div class="col-md-8">
                                <div class="div" id="cart_tbl">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="row">
                                    <div class="col-md-12 d-flex">
                                        <label class="control-block">Order Total:</label>
                                        <h3 class="mt--1" style="margin-left: 40px;"><strong
                                                id="order_total">00</strong></h3>
                                    </div>
                                    <div class="col-md-12 d-flex">
                                        <label class="control-block">Pre. Balance:</label>
                                        <h3 class="mt--1" style="margin-left: 37px;"><strong
                                                id="sal_prev_bal">00</strong>
                                        </h3>
                                    </div>
                                    <div class="col-md-12 d-flex">
                                        <label class="control-block"><b> Discount:&nbsp;&nbsp; </b></label>
                                        <input type="radio" name="type" class="" id="cashradio" checked="checked"><span
                                            class="mt-1">&nbsp;&nbsp;Cash&nbsp;&nbsp;</span>
                                        <input type="radio" name="type" class="" id="percentradio"><span class="mt-1">
                                        &nbsp;&nbsp;%age</span>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" id="discount_textbox" class="form-control form-control-sm"
                                            style="" name="" pattern="[0-9]*" onkeyup="cal_netpayable()">
                                    </div>
                                    <div class="col-md-6">
                                        <h3 class="text-info" style=""><strong id="discount_amount">00</strong></h3>
                                    </div>
                                    
                                <!-- </div> --><!-- 
                            </div>
                            <div class="col-md-2">
                                <div class="row"> -->
                                    <div class="col-md-12 d-flex">
                                        <label class="control-block">Net Payable:</label>
                                        <h3 class="text-info">
                                            <strong id="net_payable" style="margin-left: 42px;">00</strong>
                                        </h3>
                                    </div>
                                    <div class="col-md-12 d-flex">
                                        <label for="title" class="control-block">Paid:</label>
                                        <input type="number" id="pyment_amount"
                                            class="form-control form-control-sm text-danger h3" style="margin-left: 90px;" value="0" min="0"
                                            name="payment_amount" onkeyup="cal_change()">
                                            
                                    </div>
                                    <div class="col-md-12 d-flex">
                                        <label for="title" class="control-block">Balance:</label>
                                        <h3 class="text-primary h3"  style="margin-left: 67px;" name="chnage_amount">
                                            <strong id="change_amount">00</strong>
                                        </h3>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" id="btn_checkout"
                                            class="btn btn-primary btn-sm btn-block mt-3">Complete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        <div class="modal-footer" id="catmodal-footer">
                            <button type="submit" class="btn btn-sm btn-primary" id="add_category_btn">Add
                                Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- invoice modal -->
    <div class="modal fade bd-example-modal-lg" id="invoice" tabindex="-1" role="dialog" data-backdrop="static"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Sale Invoice :&nbsp;<small id="inv_no"></small>
                    </h5>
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
                    <button type="button" class="btn btn-sm btn-secondary" onclick="location.reload();"
                        data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.partials._modals')
    </div>
    @include('layouts.partials._footer-script')
    <script>
    /* / enbale and disable pos fields  / */
    $(document).ready(function() {

        $.ajax({
            url: "{{ route('getposconfig')}}",
            type: "get",
            dataType: 'json',

            success: function(result) {
                console.log(result);
                if (result.qty_pos != null) {
                    if (result.qty_pos === 'Y') {
                        $("#prd_qty").prop("readonly", false);
                    } else {
                        $("#prd_qty").prop("readonly", true);
                    }
                } else if (result.qty_pos == null) {
                    $("#prd_qty").prop("readonly", true);
                }
                if (result.price_pos != null) {
                    if (result.price_pos === 'Y') {
                        $("#saleprice").prop("readonly", false);
                    } else {
                        $("#saleprice").prop("readonly", true);
                    }
                } else if (result.price_pos == null) {
                    $("#saleprice").prop("readonly", true);
                }

            }
        });
    });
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
                output = '<option value="">--Please Select Customer Area--</option>';
                for (i = 0; i < res.length; i++) {
                    output += '<option value="' + res[i].id + '">' + res[i].area + '</option>';
                }
                $('.custarea').html(output);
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
                                <input type="text" name="product_name" id="prod_name"
                                    class="form-control form-control-sm" required>
                                <small class="text-danger" id="prod_name_message"></small>
                            </div>
                            <div class="col-lg">
                                <label for="email">Second Name</label>
                                <input type="text" name="generic_name" class="form-control form-control-sm"
                                    id="gen_name">
                            </div>
                        </div>
                        <div class="my-2 row">
                            <div class="col-lg">
                                <input type="checkbox" name="autobarcode" checked
                                    id="chkbarcode"><small>&nbsp;&nbsp;Generate Auto Barcode&nbsp;<strong
                                        class="text-danger">*</strong></small>
                                <input type="number" name="upc_ean" class="form-control form-control-sm" required
                                    id="upc_ean">
                                <small class="text-danger" id="prod_upc_message"></small>
                            </div>
                            <div class="col-lg">
                                <input type="checkbox" name="apply_expiry" id="apply_expiry"><small>&nbsp;&nbsp;Apply
                                    Expiry&nbsp;</small>
                                <input type="date" name="expiry_date" class="form-control form-control-sm" required
                                    readonly id="expiry_date">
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
                                        name="productuom_id" required>
                                        <option value="">Select UOM</option>

                                        <!-- ajax rendering -->
                                    </select>
                                    <a href="" id="addarea" data-toggle="modal" data-target="#adduomModal"
                                        class="mx-1 btn btn-success btn-sm btn-link fa fa-plus"></a>
                                </div>
                            </div>
                        </div><br>
                        <input type="checkbox" name="dont_stock_manage" class="my-2" id="stock_manage"
                            onchange="toggleSubUOM()"><small>&nbsp;&nbsp;Don't
                            Manage Stock</small>
                        <div class="row">
                            <div class="col-lg my-2">
                                <label for="contact">Opening Quantity</label>
                                <input type="number" name="opening_qty" id="opening_qty"
                                    class="form-control form-control-sm" step="any">
                                <small class="text-danger" id="qty_error_msg"
                                    style="display: none; color: red;">Quantity
                                    must be
                                    greater than 0.</small>
                            </div>
                            <div class="col-lg my-2">
                                <label for="contact" class="m-1">Re Order Level&nbsp;</label>
                                <input type="number" name="reorder_qty" id="reorder"
                                    class="form-control form-control-sm" step="any">
                                <small class="text-danger" id="reorder_error_msg"></small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg my-2">
                                <label for="phone">Cost Price&nbsp;<strong class="text-danger">*</strong></label>
                                <input type="number" name="cost_price" class="form-control form-control-sm"
                                    id="cost_price" step="any" required>
                                <small class="text-danger" id="cost_error_msg"></small>
                            </div>
                            <div class="col-lg my-2">
                                <label for="contact">Retail Price&nbsp;<strong class="text-danger">*</strong></label>
                                <input type="number" name="retail_price" id="retail_price"
                                    class="form-control form-control-sm" step="any" required>
                                <small class="text-danger" id="retail_error_msg"></small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg my-2">
                                <label for="phone">Discount(%)</label>
                                <input type="number" name="discount" id="discount" class="form-control form-control-sm"
                                    step="any">
                            </div>
                            <div class="col-lg my-2">
                                <label for="phone">Final Price</label>
                                <input type="number" name="final_price" id="final_price"
                                    class="form-control form-control-sm" step="any" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg">
                                <input type="checkbox" name="supplier" class="my-2"
                                    id="chk_supp"><small>&nbsp;&nbsp;Enable
                                    Supplier</small><br>
                                <select class="form-control form-control-sm" style="width:100%" id="supp-list"
                                    name="supp_id" disabled>
                                    <option value="">--Select Supplier--</option>
                                    <!-- ajax rendering -->
                                </select>
                            </div>
                            <div class="col-lg"></div>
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
                                <input type="number" name="equivalent" class="form-control form-control-sm"
                                    id="equivalent" step="any" required disabled="disabled">
                            </div>
                            <div class="col-md-6">
                                <label for="phone">Sale Price&nbsp;<strong class="text-danger">*</strong></label>
                                <input type="number" name="sub_price" class="form-control form-control-sm"
                                    id="sub_price" required disabled="disabled" step="any">
                            </div>
                        </div>
                        <!-- end sub uom card -->
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary btn-sm" id="add_product_btn">Add
                                Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- //cash register modal -->
    <div class="modal fade" id="cashregisterclose" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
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
                                            <input type="text" class="form-control form-control-sm mb-2" tabindex=1
                                                readonly value="{{Auth::user()->name}}" required name="user" id="user">
                                            <label for="cash_in_hand">Cash In hand</label>
                                            <input type="number" class="form-control form-control-sm mb-2" tabindex=1
                                                readonly value="" required name="cash_in_hand" id="cash_in_hand">
                                            <label for="cash_in_hand">Total Sales</label>
                                            <input type="text" class="form-control form-control-sm mb-2" tabindex=1
                                                readonly value="" required name="total_sales" id="total_sales">
                                            <label for="cash_in_hand">Cheques' Total</label>
                                            <input type="text" class="form-control form-control-sm mb-2" tabindex=1
                                                readonly value="0" required name="total_cheques" id="total_cheques">
                                            <label for="cash_in_hand">Total Return</label>
                                            <input type="number" class="form-control form-control-sm mb-2" tabindex=1
                                                readonly value=0 required name="total_return" id="total_return">
                                            <label for="cash_in_hand">Closing Amount</label>
                                            <input type="number" class="form-control form-control-sm mb-2" tabindex=1
                                                readonly required name="closing_amount" id="closing_amount">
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
                        <input type="text" class="form-control form-control-sm" required placeholder="Search Invoice..."
                            name="search_invoice" id="search_invoice" autocomplete="off">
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
    <div class="modal fade bd-example-modal-lg" id="holdinvoicelist" tabindex="-1" role="dialog" data-backdrop="static"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Sale Invoice</h5>
                    <a class="btn btn-light text-capitalize border-0" id="printbtn" data-mdb-ripple-color="dark"><i
                            class="fas fa-print text-primary"></i> Print
                    </a>
                </div>
                <div class="modal-body">
                    <div class="container" id="printholdinvoice">
                        <!-- rendring -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
</body>
<script>
fetchallcustcat()
loadcart();
generateinvoice();

//product
fillcatadd();
filluomadd();
loadsuppliers();
barcodecondition();
autogenbarcode();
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
/* add sub uom */
$(document).ready(function() {
    $('#have_sub_uom').change(function() {
        if ($(this).is(':checked')) {
            $('#addsubuom').closest('.row').show();
            $('#addsubuom').prop('disabled', false);

            $('#addmasteruom').closest('.row').show();
            $('#addmasteruom').prop('disabled', false);

            $('#equivalent').closest('.row').show();
            $('#equivalent').prop('disabled', false);

            $('#sub_price').closest('.row').show();
            $('#sub_price').prop('disabled', false);
        } else {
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
/* dynamically data fetched in the master uom field  */
$(document).ready(function() {
    // Assuming the dropdown has the id "adduom" and the input field has the id "otherInput"
    $('#adduom').change(function() {
        var selectedOption = $(this).find('option:selected'); // Get the selected option
        var selectedText = selectedOption.text(); // Get the text of the selected option
        $('#addmasteruom').val(selectedText); // Set the text in the input field
    });
});
var totalAmount = ''; // Assuming you have a variable named totalAmount that contains the order total value

// Check if totalAmount is a valid number before using toFixed
if (!isNaN(totalAmount)) {
    document.getElementById("order_total").textContent = parseFloat(totalAmount).toFixed(2);
} else {
    // Handle the case where totalAmount is not a valid number
    console.error("totalAmount is not a valid number");
}

document.getElementById('discount_textbox').addEventListener('input', function() {
    if (this.value.length > 5) {
        this.value = this.value.slice(0, 5);
    }
    cal_netpayable(); // Call your function here
});

function loadsuppliers() {
    $.ajax({
        url: "{{route('loadsuppliers')}}",
        method: 'get',
        success: function(res) {
            var s = '<option value="">--Select Supplier--</option>';
            for (var i = 0; i < res.length; i++) {
                s += '<option value="' + res[i].id + '" data-customvalue="' + res[i].id + '">' + res[i]
                    .supp_name + '</option>';
            }
            $("#supp-list").html(s);
            $("#edit_supp-list").html(s);
        }
    })
}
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
                output += '<option value="' + res[i].uom_name + '">' + res[i].uom_name + '</option>';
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

//add product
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

    if (cost <= 0) {
        $('#cost_error_msg').html('Cost Price cannot be less than 0 or negative.')
        checkcost = false;
    } else {
        $('#cost_error_msg').html('')
        checkcost = true;
    }
    if (retail <= 0) {
        $('#retail_error_msg').html('Retail Price cannot be less than 0 or negative.')
        checkretail = false;
    } else if (retail < cost) {
        $('#retail_error_msg').html('Cost Price cannot be less than retail price.')
        checkretail = false;
    } else {
        $('#retail_error_msg').html('')
        check = true;
    }
    if (reorder < 0) {
        $('#reorder_error_msg').html('Reorder quantity cannot be negative.');
        checkreorder = false;
    } else {
        $('#reorder_error_msg').html('')
        checkreorder = true;
    }

    if (checkqty && checkcost && checkretail && checkreorder) {
        const cd = new FormData(this);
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
                $('#prod_name_message').html('');
                $('#prod_upc_message').html('');
                if (res.status === 201) {
                    swal(
                        'Warning!',
                        'Opening quantity cannot be less than reorder quantity!',
                        'warning'
                    )
                } else if (res.status === 101) {
                    swal(
                        'Warning!',
                        'This product name already exists!',
                        'warning'
                    )
                } else if (res.status === 206) {
                    swal(
                        'Warning!',
                        'Sale price should be greater!',
                        'warning'
                    )
                } else if (res.status === 200) {
                    swal(
                        'Added!',
                        'Product has been added successfully',
                        'success'
                    )
                    $('#add_product_form')[0].reset();
                    $('#supp-list').val('').trigger('change');
                    $('#addCategory').val('').trigger('change');
                    $('#adduom').val('').trigger('change');
                    $("#dvPreview").html("");
                    $('#addproductModal').modal('hide');
                } else if (res.status === 102) $('#prod_upc_message').html(
                    'This barcode already exists');
                else if (res.status === 100) {
                    $('#prod_upc_message').html('This barcode already exists');
                    $('#prod_name_message').html('This product name already exists');
                }
                $('#add_product_btn').text('Add Product');
                $("#add_product_btn").prop('disabled', false);
                $("#opening_qty").prop('disabled', false);
                $("#reorder").prop('disabled', false);
            }
        })
    }
})

function reset_pro() {
    $("#add_product_form")[0].reset();
    $("#qty_error_msg").html('');
    $("#dvPreview").html('');
    filluomadd()
    fillcatadd();
    loadsuppliers()
}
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
// max length 

//-----------------------------------------------Print Work for A4-----------------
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
// enable sub uom with do not manage stock
function toggleSubUOM() {
    var stockManageCheckbox = document.getElementById("stock_manage");
    var subUOMSelect = document.getElementById("addsubuom");
    var masterUOMInput = document.getElementById("addmasteruom");
    var subUOMContainer = document.getElementById("equivalent");
    var subUOMContainer1 = document.getElementById("sub_price");
    var haveSubUOMCheckbox = document.getElementById("have_sub_uom");

    if (stockManageCheckbox.checked) {
        // Disable all fields
        subUOMSelect.value = "";
        subUOMSelect.disabled = true;
        masterUOMInput.value = "";
        subUOMContainer.style.pointerEvents = "none";
        subUOMContainer.style.opacity = "0.5";
        subUOMContainer1.style.pointerEvents = "none";
        subUOMContainer1.style.opacity = "0.5";

        // Disable the "Have Sub UOM?" checkbox
        haveSubUOMCheckbox.disabled = true;
    } else {
        // Enable all fields
        subUOMSelect.disabled = false;
        subUOMContainer.style.pointerEvents = "auto";
        subUOMContainer.style.opacity = "1";
        subUOMContainer1.style.pointerEvents = "auto";
        subUOMContainer1.style.opacity = "1";

        // Enable the "Have Sub UOM?" checkbox
        haveSubUOMCheckbox.disabled = false;
    }
}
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