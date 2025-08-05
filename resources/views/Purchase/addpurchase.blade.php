@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Purchase</h4>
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
                    <a href="#">Add Purchase Stock</a>
                </li>
            </ul>
        </div>
        <div class="card">
            <!-- <div class="card-header border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Add / Purchase Stock & Supplier's Information</h4>
                    </div>
                </div> -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <form id="purchase_form">
                                    @csrf
                                    <div class="row">
                                        <!-- <div class="col-md-12">
                                                <label for="search_name">Product &nbsp;<strong
                                                        class="text-danger">*</strong></label>
                                                <div class="input-icon" style="width:100%">
                                                    <input type="text" class="form-control form-control-sm" required
                                                        placeholder="Search Product..." name="search_name"
                                                        id="productlist" autocomplete="off">
                                                    <span class="input-icon-addon">
                                                        <i class="fa fa-search"></i>
                                                    </span>
                                                </div> -->
                                        <div class="col-md-12">
                                            <label for="title" class="control-block mb-0" style="width: 350px;">Search
                                                Product By Name/Barcode</label>
                                            <div class="input-group flex-grow-1">
                                                <input type="text" class="form-control form-control-sm" required
                                                    tabindex="1" placeholder="Search Product ..." name="search_name"
                                                    id="productlist" autocomplete="on" autofocus>
                                                <div class="input-group-append ml-3">
                                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                                </div>
                                                <a href="" data-toggle="modal" data-target="#addproductModal"
                                                    class="mx-1 text-success mt-2 fa fa-plus"></a>
                                                <!-- <button type="button"
                                                class="btn btn-sm btn-success btn-link fa fa-plus ml-3"
                                                data-toggle="modal" data-target="#addproductModal"></button> -->
                                            </div>
                                        </div>
                                    </div>
                                    <!--  <div class="col-md-6">
                                                <label for="search_name">Item name</label>
                                                <input type="hidden" name="prod_id" id="prod_id">
                                                <input type="hidden" name="cond_type" id="purchasecondition"
                                                    value="Add">
                                                <input type="text" class="form-control form-control-sm" tabindex="1"
                                                    readonly id="prod_name">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="search_name">Barcode</label>
                                                <input type="text" class="form-control form-control-sm" tabindex="2"
                                                    readonly id="barcode">
                                            </div> -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="search_name">Qty &nbsp;<strong
                                                    class="text-danger">*</strong></label>
                                            <input type="number" class="form-control form-control-sm" required
                                                tabindex="3" name="purchase_qty" id="purchase_qty" autocomplete="off"
                                                min="1" step="any">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="search_name">Purchase Price &nbsp;<strong
                                                    class="text-danger">*</strong></label>
                                            <input type="number" class="form-control form-control-sm" required
                                                tabindex="4" name="cost_price" id="cost_price" step="any">
                                        </div>
                                        <div class="col-md-6 mt-2">
                                            <label for="search_name">Retail Price &nbsp;<strong
                                                    class="text-danger">*</strong></label>
                                            <input type="number" class="form-control form-control-sm " required
                                                tabindex="5" name="retail_price" id="retail_price" step="any">
                                        </div>
                                        <div class="col-md-6 form-check mt--2">
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="checkbox" tabindex="6"
                                                    id="apply_expiry">
                                                <span class="form-check-sign">Apply Expiry</span>
                                            </label>
                                            <input type="date" class="form-control form-control-sm" readonly
                                                tabindex="7" name="expiry_date" id="expiry_date">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6" style="margin-top: 40px;">
                                            <button class="btn btn-xs btn-success" style="display:none;"><i
                                                    class="fa fa-check" tabindex="8"
                                                    aria-hidden="true"></i>&nbsp;&nbsp;<span id="btn_text">Submit</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="dtp-form">Supplier &nbsp;<strong
                                                class="text-danger">*</strong></label>
                                        <select name="supplier_id"
                                            class="form-control form-control-sm supp-dd search-dropdown"
                                            style="width:100%" id="supp_list">
                                            <option value="">--Select Supplier--</option>
                                            <!-- ajax rendering -->
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="dtp-form">Refrence # </label>
                                        <input type="text" placeholder="Ref-01" name="refrence_no" Required
                                            class="form-control form-control-sm" id="refrence_no">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="dtp-form">Date </label>
                                        <input type="date" name="purchase_date" class="form-control form-control-sm"
                                            id="dtp_purchase">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="dtp-form">Invoice # </label>
                                        <input type="text" name="invoice_no" readonly
                                            class="form-control form-control-sm" placeholder="PU-1" id="invoice_no">
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <label for="cust_name">Supplier Name</label>
                                        <input type="text" id="supp_name" readonly class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="company_name">Company Name</label>
                                        <input type="text" id="company_name" readonly
                                            class="form-control form-control-sm company_name">
                                    </div>
                                    <!-- <div class="col-md-6">
                                            <label for="supp_address">Address</label>
                                            <input type="text" id="supp_address" readonly
                                                class="form-control form-control">
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row ml-1 mr-1">
                <div class="col-md-12">
                    <!-- <div class="d-flex align-items-center mb-3">
                        <h4 class="card-title">Purchase Detail</h4>
                        <div class="ml-auto">
                            <button id='btn-empty' class="btn btn-sm btn-primary  btn-border btn-round">
                                <i class="fa fa-undo" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div> -->
                    <div class="table-responsive">
                        <table class="table-sm table-bordered w-100" id="purchase_cart">
                            <thead>
                                <tr>
                                    <th class="text-left">Item Name</th>
                                    <!-- <th class="text-center">Barcode</th>
                                        <th class="text-center">Qty &nbsp;<small class="text-danger">(In Stock)</small>
                                        </th> -->
                                    <th class="text-left">New Qty</th>
                                    <th class="text-left">Purchase Price</th>
                                    <th class="text-left">Retail Price</th>
                                    <th class="text-left">Total Price</th>
                                    <th class="text-left">Expiry Date</th>
                                    <th class="text-left">Action</th>
                                </tr>
                            </thead>
                            <tbody id="purchase_cart_tbl">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Total</label>&nbsp;&nbsp;&nbsp;
                            <input type="number" class="form-control form-control-sm text-primary" readonly
                                name="purchase_total" id="purchase_total" placeholder="0">
                        </div>
                        <div class="col-md-4">
                            <label>Paid Amount <span class="text-danger">*</span>&nbsp;<span class="text-danger"
                                    id="amount_msg"></span></label>
                            <input type="number" class="form-control form-control-sm text-primary" name="paid_amount"
                                id="paid_amount" value="0">
                        </div>
                        <div class="col-md-4" style="margin-top:28px;">
                            <button class="btn btn-xs btn-primary" id="purchase_checkout"><i class="fa fa-check"
                                    tabindex="8" aria-hidden="true"></i>&nbsp;&nbsp;Checkout</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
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
                                required>
                            <small class="text-danger" id="prod_name_message"></small>
                        </div>
                        <div class="col-lg">
                            <label for="email">Second Name</label>
                            <input type="text" name="generic_name" class="form-control form-control-sm" id="gen_name">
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
                            <input type="checkbox" name="apply_expiry" id="proapply_expiry"><small>&nbsp;&nbsp;Apply
                                Expiry&nbsp;</small>
                            <input type="date" name="expiry_date" class="form-control form-control-sm" required readonly
                                id="proexpiry_date">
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
                            <small class="text-danger" id="qty_error_msg" style="display: none; color: red;">Quantity
                                must be
                                greater than 0.</small>
                        </div>
                        <div class="col-lg my-2">
                            <label for="contact" class="m-1">Re Order Level&nbsp;</label>
                            <input type="number" name="reorder_qty" id="reorder" class="form-control form-control-sm"
                                step="any">
                            <small class="text-danger" id="reorder_error_msg"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg my-2">
                            <label for="phone">Cost Price&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="number" name="cost_price" class="form-control form-control-sm" id="cost_price"
                                step="any" required>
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
                            <input type="number" name="pro_final_price" id="pro_final_price"
                                class="form-control form-control-sm" step="any" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <input type="checkbox" name="supplier" class="my-2" id="chk_supp"><small>&nbsp;&nbsp;Enable
                                Supplier</small><br>
                            <select class="form-control form-control-sm supplier_list" style="width:100%"
                                id="supplier_list" name="supp_id" disabled>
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
                            <input type="number" name="equivalent" class="form-control form-control-sm" id="equivalent"
                                step="any" required disabled="disabled">
                        </div>
                        <div class="col-md-6">
                            <label for="phone">Sale Price&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="number" name="sub_price" class="form-control form-control-sm" id="sub_price"
                                required disabled="disabled" step="any">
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
<!-- uom modal -->
<div class="modal fade bd-example-modal-lg" id="adduomModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" id="uom-modal">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="uommodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New UOM</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset_form();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Mandatory fields are labled with *</p>
                <form method="POST" id="add_uom_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg" id="uom_name_div">
                            <label for="fname">UOM Name</label>
                            <input type="text" name="uom_name" class="form-control form-control-sm"
                                placeholder="UOM Name" required id="prod_uom_name">
                            <small id="uom_name_message" class="form-text text-danger"></small>
                        </div>
                    </div>
            </div>
            <div class="modal-footer" id="uommodal-footer">
                <button type="submit" class="btn btn-sm btn-primary" id="add_uom_btn">Add UOM</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
//generate invoice
generateinvoice();
var today = new Date();
//expry check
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
//autocomplete product
$(document).ready(function() {

    if ($('#btn_text').html() != 'Add') {
        $('#purch_barcode').keypress(function(e) {
            e.preventDefault();
        })
    }

    // clickevent on paid mount
    $('#paid_amount').keypress(function(e) {
        if (e.which === 13) {
            $('#purchase_checkout').click();
        }
    })

    // editing in purchase
    $('#purchase_cart').on('dblclick', 'tbody tr', function() {
        let prod_name = $(this).find('td:eq(0)').text();
        let barcode = $(this).find('td:eq(1)').text();
        let qty = $(this).find('td:eq(3)').text();
        let cost_price = $(this).find('td:eq(4)').text();
        let retail_price = $(this).find('td:eq(5)').text();
        let exp_date = $(this).find('td:eq(7)').text();
        let prod_id = $(this).attr('id');
        let btn = $('#btn_add_purchase').text();
        $('#productlist').val(barcode);
        $('#prod_id').val(prod_id);
        $('#prod_name').val(prod_name);
        $('#barcode').val(barcode);
        $('#purchase_qty').val(parseInt(qty));
        $('#cost_price').val(cost_price);
        $('#retail_price').val(retail_price);
        $('#purchasecondition').val('update');
        if (exp_date !== '') {
            $('#apply_expiry').attr("checked", true);
            $('#expiry_date').attr("readonly", false);
            $('#expiry_date').val(exp_date);
        } else {
            $('#apply_expiry').attr("checked", false);
            $('#expiry_date').attr("readonly", true);
            $('#expiry_date').val(exp_date);
        }

    })

    //empty cart
    $("#btn-empty").click(function() {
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
    //load purchase cart
    loadpurchasecart();
    //autocomplete
    $('#productlist').autocomplete({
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
            $('#productlist').val(ui.item.value);
            $('#barcode').val(ui.item.value);
            $('#prod_name').val(ui.item.prod_name);
            $('#retail_price').val(ui.item.prod_price);
            $('#cost_price').val(ui.item.cost_price);
            $('#prod_id').val(ui.item.prod_id);
            $('#purchase_qty').focus();
            return false;
        }
    })
});
$('#productlist').keyup(function() {
    // Fetch unit price based on the entered product name or UPC_EAN
    $.ajax({
        url: 'autocomplete',
        type: 'post',
        dataType: "json",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            term: $(this).val()
        },
        success: function(data) {
            if (data.length > 0) {
                // Display unit price in the saleprice input field
                $('#retail_price').val(data[0].prod_price);
                $('#cost_price').val(data[0].cost_price);
                $('#prod_id').val(data[0].prod_id);
                // Pre-select uom_id in the select box
                /* var selectedUomId = data[0].uom_id;
                $("#uom_id").html('');
                if (data[0].sub_uom != null) {
                    $("#uom_id").append('<option value="' + data[0].uom_id + '" data-type="uom_id" selected>' + data[0].uom_name + '</option><option value="' + data[0].sub_uom + '" data-type="sub_uom">' + data[0].sub_uom + '</option>');
                } else {
                    $("#uom_id").append('<option value="' + data[0].uom_id + '" data-type="uom_id" selected>' + data[0].uom_name + '</option>');
                } */
            } else {
                // Clear the saleprice and uom_id input fields if no matching product is found
                $('#cost_price').val('');
                $('#retail_price').val('');
                /* $("#uom_id").html(''); */
            }
        }
    });
});
function emptycart() {
    $.ajax({
        url: "{{route('emptypurchasecart')}}",
        method: 'get',
        success: function() {
            loadpurchasecart();
        }
    })
}
//
$(document).ready(function() {
    //load suppliers
    loadsuppliers();
    //load date
    document.getElementById("dtp_purchase").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1))
        .slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
    document.getElementById("dtp_purchase").min = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1))
        .slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
})

function loadexpiry() {
    var today = new Date();
    document.getElementById("dtp_purchase").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-
        2) + '-' + ('0' + today.getDate()).slice(-2);
    document.getElementById("dtp_purchase").min = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) +
        '-' + ('0' + today.getDate()).slice(-2);
}
//load supplier
function loadsuppliers() {
    $.ajax({
        url: "{{route('loadsuppliers')}}",
        method: 'get',
        success: function(res) {
            var s = '<option value="">--Select Supplier--</option>';

            for (var i = 0; i < res.length; i++) {
                s += '<option value="' + res[i].id + '" data-customvalue="' + res[i].id + '">' + res[i]
                    .supp_name + '__' + res[i].company_name + '</option>';

            }
            $("#supp_list").html(s);
        }
    })
}

//add to purchase cart
$('#purchase_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $.ajax({
        method: 'post',
        url: "{{route('addtopurchasecart')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                $('#purchase_form')[0].reset();
                $('#productlist').focus();
                loadpurchasecart();
            }
            $('#prod_id').val("");
            $(".ui-autocomplete").hide();
        }
    })
})

function generateinvoice() {
    $.ajax({
        url: "{{route('purchaseinvoice')}}",
        method: 'get',
        success: function(res) {
            $('#invoice_no').val("PU-" + res.purchase_invoice_no)
        }
    })
}
$(document).on('click', '.delfrompurchasecarticon', function(e) {
    e.preventDefault();
    let prod_id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('removefrompurchasecart')}}",
        data: {
            id: prod_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            if (res.status === 200) {
                loadpurchasecart();
            }
            $('#prod_id').val("");

        }

    })

})
//load purchase cart
function loadpurchasecart() {
    $.ajax({
        url: "{{route('loadpurchasecart')}}",
        method: 'get',
        success: function(res) {
            $('#purchase_cart_tbl').html(res.cart);
            $("#purchase_total").val(res.order_total)
        }
    })
}
// warning before leaving the page
// $(window).on('beforeunload',function(){
// 	var c=confirm();
// 	if(c){
//         $.ajax({
// 			url:'{{route('emptypurchasecart')}}',
// 			method:'get',
// 			success:function(){
// 				return true;
// 			}
// 		})
// 	}
// 	else{
// 		return false;
// 	}
// })

// purchase checkout
$(document).on('click', '#purchase_checkout', function(e) {
    $("#purchase_checkout").prop('disabled', true);
    var supp_id = $("#supp_list").val();
    var refrence_no = $("#refrence_no").val();
    var date = $("#dtp_purchase").val();
    var invoice_no = $("#invoice_no").val();
    var paid_amount = $("#paid_amount").val();
    if ($('#paid_amount').val() && parseInt($('#paid_amount').val()) >= 0) {
        $.ajax({
            url: "{{route('completepurchase')}}",
            method: 'post',
            data: {
                supp_id: supp_id,
                refrence_no: refrence_no,
                date: date,
                invoice_no: invoice_no,
                paid_amount: paid_amount,
                _token: '{{csrf_token()}}',
            },
            success: function(res) {
                if (res === 200) {
                    emptycart();
                    $("#supp_list").val('');
                    $('#amount_msg').html('');
                    $('#paid_amount').val(0);
                    generateinvoice();
                    swal("Success!", "Stock has been added successfully!", {
                        icon: "success",
                        buttons: {
                            confirm: {
                                className: 'btn btn-success'
                            }
                        },
                    });
                } else if (res === 202) {
                    swal("Warning!", "Please Select Supplier!", {
                        icon: "warning",
                        buttons: {
                            confirm: {
                                className: 'btn btn-warning'
                            }
                        },
                    });
                } else if (res === 404) {
                    swal("Warning!", "Cart is empty,please add some products!", {
                        icon: "warning",
                        buttons: {
                            confirm: {
                                className: 'btn btn-warning'
                            }
                        },
                    });
                }
                $("#purchase_checkout").prop('disabled', false);
            }
        })
    } else {
        $('#amount_msg').html('(Please enter a valid amount)');
        $('#paid_amount').focus().select();
        $("#purchase_checkout").prop('disabled', false);
    }
})
// dynamic 
// fetch dynamic customer wise area
$('.supp-dd').on('change', function() {
    var idCustomer = this.value;

    $(".company_name").html('');
    $.ajax({
        url: "{{route('fetchsuppdata')}}",
        type: "POST",
        data: {
            id: idCustomer,
            _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(result) {
            if (result.supplier != null) {
                $('#company_name').val(result.supplier.company_name);
            } else if (result.supplier == null) {
                $('#company_name').val('NILL');
            }
            if (result.supplier != null) {
                $('#supp_address').val(result.supplier.address);
            } else if (result.supplier == null) {
                $('#supp_address').val('NILL');
            }
            if (result.supplier != null) {
                $('#supp_name').val(result.supplier.supp_name);
            } else if (result.supplier == null) {
                $('#supp_name').val('NILL');
            }
        }
    });
});
// product ajax
fillcatadd();
filluomadd();
loadsuppliers();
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
//calculate discount
$("#discount").on('keyup', function() {
    var retail = $("#retail_price").val();
    var discount = $("#discount").val();
    (retail === "" || retail === 0) ? retail = 0: retail = parseInt(retail);
    (discount === "" || discount === 0) ? discount = 0: discount = parseInt(discount);
    discount = ((discount / 100) * retail);
    var finalprice = retail - discount;
    $("#pro_final_price").val(finalprice);
})

$("#retail_price").on('keyup', function() {
    var retail = $("#retail_price").val();
    var discount = $("#discount").val();
    (retail === "" || retail === 0) ? retail = 0: retail = parseInt(retail);
    (discount === "" || discount === 0) ? discount = 0: discount = parseInt(discount);
    discount = ((discount / 100) * retail);
    var finalprice = retail - discount;
    $("#pro_final_price").val(finalprice);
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
$('#chkbarcode').click(function() {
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

var today = new Date();
//expiry check
$('#proapply_expiry').click(function() {
    //If the checkbox is checked.
    if ($(this).is(':checked')) {
        //Enable the Expiry date field
        $('#proexpiry_date').attr("readonly", false);
        document.getElementById("proexpiry_date").value = today.getFullYear() + '-' + ('0' + (today
            .getMonth() +
            1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
        document.getElementById("proexpiry_date").min = today.getFullYear() + '-' + ('0' + (today.getMonth() +
                1))
            .slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
    } else {
        //If it is not checked
        $('#proexpiry_date').attr("readonly", true);
        document.getElementById("proexpiry_date").value = "";
    }
});

$('#chk_supp').click(function() {
    //If the checkbox is checked.
    if ($(this).is(':checked')) {
        //Enable the Expiry date field
        $('#supplier_list').attr("disabled", false);
    } else {
        //If it is not checked
        $('#supplier_list').attr("disabled", true);
        document.getElementById("supplier_list").value = "";
    }
});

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
                    $('#supp_list').val('').trigger('change');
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
// Get references to the input field and the save button
const openingQty = document.getElementById("opening_qty");
const addProductBtn = document.getElementById("add_product_btn");

// Disable the save button initially
addProductBtn.disabled = false;

// Attach an event listener to the input field
openingQty.addEventListener("input", function() {
    // Check if the input field contains a valid number
    if (isNaN(openingQty.value) || openingQty.value <= 0) {
        // If the input is not valid, disable the save button
        addProductBtn.disabled = true;
        document.getElementById("qty_error_msg").style.display = "block";
    } else {
        // If the input is valid, enable the save button
        addProductBtn.disabled = false;
        document.getElementById("qty_error_msg").style.display = "none";
    }
});


// Get the checkbox and the add button elements
const checkbox = document.getElementById('stock_manage');
const addButton = document.getElementById('add_product_btn');

// Add an event listener to the checkbox
checkbox.addEventListener('change', function() {
    // If the checkbox is checked, enable the add button
    if (this.checked) {
        addButton.disabled = false;
    } else {
        addButton.disabled = true;
    }
});
// Add event listener to the input field
/* inputField.addEventListener('input', function() {
    const inputValue = this.value.trim();

    if (/^[0-9]+(\.[0-9]+)?$/.test(inputValue)) {
        const floatValue = parseFloat(inputValue);

        if (floatValue > 0) {
            errorMsg.style.display = 'none';
            inputField.classList.remove('is-invalid');
            updateBtnState();
        } else {
            errorMsg.textContent = 'Quantity must be greater than 0.';
            errorMsg.style.display = 'block';
            inputField.classList.add('is-invalid');
            updateBtn.disabled = true;
        }
    } else {
        errorMsg.textContent = 'Please enter a valid number.';
        errorMsg.style.display = 'block';
        inputField.classList.add('is-invalid');
        updateBtn.disabled = true;
    }

    if (inputValue < 0) {
        errorMsg.textContent = 'Quantity cannot be negative.';
        errorMsg.style.display = 'block';
        inputField.classList.add('is-invalid');
        updateBtn.disabled = true;
    }
}); */
// Function to enable/disable the update button
function updateBtnState() {
    const quantity = parseFloat(inputField.value.trim());
    const isQuantityValid = quantity > 0 && !isNaN(quantity);
    const isCheckboxChecked = checkBox.checked;

    if ((isQuantityValid && !isCheckboxChecked) || (!isQuantityValid && isCheckboxChecked && inputField.value
            .trim() ===
            "0")) {
        updateBtn.disabled = false;
    } else {
        updateBtn.disabled = true;
    }
}
// Add event listener to the checkbox
/* checkBox.addEventListener('change', function() {
    updateBtnState();
});
 */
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
        } else {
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

function reset_pro() {
    $("#add_product_form")[0].reset();
    $("#qty_error_msg").html('');
    $("#dvPreview").html('');
    filluomadd()
    fillcatadd();
    loadsuppliers()
}
</script>
@endsection