@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Take Order</h4>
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
                    <a href="#"> Order</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <h3 class="ml-3 mt-3"><b>Add Order</b></h3><br>
                    <form method="POST" id="add_temp_form">
                        @csrf
                        <div class="row container">
                            <div class="col-md-12">
                                <label for="search_name">Product &nbsp;<strong class="text-danger">*</strong></label>
                                <div class="input-icon" style="width:80%">
                                    <input type="text" class="form-control form-control-sm" required
                                        placeholder="Search Product..." name="search_name" id="productlist"
                                        autocomplete="off">
                                    <span class="input-icon-addon">
                                        <i class="fa fa-search"></i>
                                    </span>
                                </div>
                                {{-- <button type="button" class="btn btn-sm btn-success btn-link fa fa-plus"
                                    data-toggle="modal" data-target="#addproductModal"></button> --}}
                            </div>
                            <div class="col-md-12">
                                <label for="search_name">Item name</label>
                                <input type="hidden" name="product_id" id="prod_id">
                                <input type="hidden" name="cond_type" id="purchasecondition" value="Add">
                                <input type="text" class="form-control form-control-sm" tabindex="1" readonly
                                    id="prod_name">
                            </div>
                            <div class="col-md-12">
                                <label for="search_name">Barcode</label>
                                <input type="text" class="form-control form-control-sm" tabindex="2" readonly
                                    id="barcode">
                            </div>


                            <div class="col-md-12">
                                <label for="contact">Quantity&nbsp;<strong class="text-danger">*</strong></label>
                                <input type="text" name="qty" id="purchase_qty" class="form-control form-control-sm"
                                    placeholder="Quantity" required>
                                <small class="text-danger" id="qty_error_msg_new"
                                    style="display: none; color: red;">Quantity
                                    must be greater than 0.</small>
                            </div>
                            <div class="col-md-12">
                                <br>
                                <center>
                                    <button type="submit" class="btn btn-success btn-sm"
                                        id="add_btn_prod">Submit</button>
                                </center>
                            </div>
                        </div><br>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form id="tradecheckoutform">
                            @csrf
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group d-flex align-items-center">
                                        <label for="invoice_no" class="mr-2 mt-2">Invoice
                                            No.</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <input type="text" readonly id="invoice_no" name="invoice_no"
                                            class="form-control form-control-sm" placeholder="TR-00" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                {{-- <div class="col-md-6">
                                    <label for="emp_name"> Order Booker  &nbsp;<strong class="text-danger">*</strong></label>
                                    <select class="form-control form-control-sm"  style="width:100%" name="order_bok_id"  required aria-placeholder="Select Customer">
                                   <option>Select Order Booker</option>
                                   @foreach($orderbooker as $list)
                                   <option value="{{$list->id}}">{{$list->name}}</option>
                                @endforeach
                                </select>
                            </div> --}}
                            <div class="col-md-4">

                                <label for="emp_name">Customer &nbsp;<strong
                                        class="text-danger">*</strong></label>
                                <select class="form-control form-control-sm customer-dd search-dropdown" aria-required="true" required
                                    style="width:100%" name="customer_id" placeholder="select customer">
                                    <option>Please Select Customer</option>
                                    @foreach($customer as $list)
                                    <option value="{{$list->id}}">{{$list->cust_name}}</option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="col-md-4">

                                <label for="phone">Area &nbsp;<strong class="text-danger">*</strong></label>
                                <select class="form-control form-control-sm area-dd" style="width:100%" name="area_id"
                                    required>
                                    <option>Select Area</option>
                                </select>

                            </div>
                            <div class="col-md-4">

                                <label for="phone">Customer Name &nbsp;<strong class="text-danger">*</strong></label>
                                <input type="text" readonly id="" name="" class="form-control form-control-sm name-dd"
                                    placeholder="-__________" required>

                            </div>
                            <div class="col-md-4">

                                <label for="phone">Customer Number &nbsp;<strong class="text-danger">*</strong></label>
                                <input type="text" readonly id="" name="" class="form-control form-control-sm no-dd"
                                    placeholder="-__________" required>

                            </div>
                            <div class="col-md-4">

                                <label for="phone">Customer Address &nbsp;<strong class="text-danger">*</strong></label>
                                <input type="text" readonly id="invoice_no" name=""
                                    class="form-control form-control-sm address-dd" placeholder="address__" required>

                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="dtp-form">Date </label>
                                <input type="date" name="date" class="form-control form-control-sm mb-2" id=""
                                    value="{{$mytime}}">
                            </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>cost Price</th>
                                        <th>Retail Price</th>
                                        <th>Total Price</th>
                                        <th>sub total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="product_cart_tbl">
                                    <div>

                                    </div>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12 text-right"><br>
                            <button type="submit" class="btn btn-primary btn-sm">Order Complete</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

{{-- update modal product --}}
<div class="modal fade" id="editmodal" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="edituserModalLongTitle">User Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <h3 class="ml-3 mt-3"><b>Add Order</b></h3><br>
                <form method="POST" id="update_temp_form">
                    @csrf
                    <div class="row container">
                        <div class="col-md-12">
                            <label for="search_name">Product &nbsp;<strong class="text-danger">*</strong></label>
                            <div class="input-icon" style="width:80%">
                                <input type="text" class="form-control form-control-sm" required
                                    placeholder="Search Product..." name="search_name" id="e_productlist"
                                    autocomplete="off">
                                <span class="input-icon-addon">
                                    <i class="fa fa-search"></i>
                                </span>
                            </div>
                            {{-- <button type="button" class="btn btn-sm btn-success btn-link fa fa-plus"
                                    data-toggle="modal" data-target="#addproductModal"></button> --}}
                        </div>
                        <div class="col-md-12">
                            <label for="search_name">Item name</label>
                            <input type="hidden" name="product_id" id="e_prod_id">
                            <input type="hidden" name="order_id" id="e_order_id">
                            <input type="hidden" name="cond_type" id="purchasecondition" value="Add">
                            <input type="text" class="form-control form-control-sm" tabindex="1" readonly
                                id="e_prod_name">
                        </div>
                        <div class="col-md-12">
                            <label for="search_name">Barcode</label>
                            <input type="text" class="form-control form-control-sm" tabindex="2" readonly
                                id="e_barcode">
                        </div>


                        <div class="col-md-12">
                            <label for="contact">Quantity&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="qty" id="e_purchase_qty" class="form-control form-control-sm"
                                placeholder="Quantity" required>
                            <small class="text-danger" id="qty_error_msg_new"
                                style="display: none; color: red;">Quantity
                                must be greater than 0.</small>
                        </div>
                        <div class="col-md-12">
                            <br>
                            <center>
                                <button type="submit" class="btn btn-success btn-sm" id="add_btn_prod">Submit</button>
                            </center>
                        </div>
                    </div><br>
                </form>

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
                            <input type="text" name="product_name" id="product_name"
                                class="form-control form-control-sm" placeholder="Product Name" required
                                onkeyup="secondNametd()">
                            <small class="text-danger" id="prod_name_message"></small>
                        </div>
                        <div class="col-lg">
                            <label for="email">Second Name</label>
                            <input type="text" name="generic_name" class="form-control form-control-sm" id="gen_name_td"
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
                                    <!-- ajax rendering -->
                                </select>
                                <a href="" id="adduom" data-toggle="modal" data-target="#adduomModal"
                                    class="mx-1 btn btn-success btn-sm btn-link fa fa-plus"></a>
                            </div>
                        </div>
                    </div>
                    <input type="checkbox" name="dont_stock_manage" class="my-2"
                        id="stock_manage"><small>&nbsp;&nbsp;Don't Manage Stock</small>
                    <div class="row">
                        <div class="col-lg my-2">
                            <label for="contact">Opening Quantity&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="opening_qty" id="opening_qty" class="form-control form-control-sm"
                                placeholder="Opening Quantity" required>
                            <small class="text-danger" id="qty_error_msg" style="display: none; color: red;">Quantity
                                must be greater than 0.</small>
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
                            <input type="number" name="retail_price" id="productretail_price"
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
                            <label for="contact" class="m-1">Re Order Level&nbsp;<strong
                                    class="text-danger">*</strong></label>
                            <input type="number" name="reorder_qty" id="reorder" class="form-control form-control-sm"
                                placeholder="Opening Quantity" required>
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
<!--Add Supplier Modal -->
<div class="modal fade bd-example-modal-lg" id="addsupplierModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%">
                </div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Supplier</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" id="add_supplier_form" enctype="multipart/form-data">
                <div class="modal-body">
                    <p class="small text-danger">Field names with * are mandatory</p>
                    @csrf
                    <div class="my-2">
                        <input type="checkbox" name="alsocust"><strong class="mx-2">Also a Customer</strong>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="emp_name">Company Name&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="comp_name" id="comp_name" class="form-control form-control-sm"
                                placeholder="Company Name" required>
                        </div>
                        <div class="col-lg">
                            <label for="email">Agency Name</label>
                            <input type="text" name="agencyname" class="form-control form-control-sm"
                                placeholder="Agency Name">
                        </div>
                    </div>
                    <div class="my-2">
                        <label for="email">Supplier Name&nbsp;<strong class="text-danger">*</strong></label>
                        <input type="text" name="supp_name" class="form-control form-control-sm"
                            placeholder="Supplier name" required id="add_supp_name">
                        <small class="text-danger" id="supp_name_message"></small>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="contact">Contact&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" minlength="11"
                                class="form-control form-control-sm" placeholder="Contact" required id="supp_contact">
                            <small class="text-danger" id="supp_contact_message"></small>
                        </div>
                        <div class="col-lg">
                            <label for="phone">E-mail</label>
                            <input type="email" name="email" class="form-control form-control-sm" placeholder="E-mail"
                                id="supp_email">
                            <small class="text-danger" id="supp_email_message"></small>
                        </div>
                    </div>
                    <div class="my-2">
                        <label for="phone">Address&nbsp;<strong class="text-danger">*</strong></label>
                        <input type="text" name="address" class="form-control form-control-sm" placeholder="Address"
                            required>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="squareSelect">Supplier Area</label>
                            <div class="form-group d-flex">
                                <select class="form-control form-control-sm input-square" style="width:100%"
                                    id="areacombobox" name="supp_area">
                                    <<option value="">Please Select Area</option>
                                        @foreach($area as $list)
                                        <option value="{{$list->id}}">{{$list->area}}</option>
                                        @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Select Image</label>
                            <input type="file" name="supp_image" class="form-control form-control-sm" id="fileupload">
                        </div>
                        <div class="col-lg">
                            <div id="dvPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="submit" class="btn btn-sm btn-primary" id="add_supplier_btn">Add Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--Add Customer Modal -->
<div class="modal fade bd-example-modal-lg" id="addcustomerModal" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Customer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are Mandatory</p>
                <form method="POST" id="add_customer_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg" id="div_cust_name">
                            <label for="emp_name">Customer Name &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" autofocus name="cust_name" class="form-control form-control-sm"
                                placeholder="Customer Name" id="customer_name" required>
                            <small id="cust_name_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg">
                            <label for="email">Father Name</label>
                            <input type="text" name="fathername" class="form-control form-control-sm"
                                placeholder="Father Name">
                        </div>
                    </div>
                    <div class="my-2">
                        <label for="email">E-mail</label>
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="E-mail"
                            id="cust_email">
                        <small id="cust_email_message" class="form-text text-danger"></small>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Contact 1&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact" required id="cust_contact">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg">
                            <label for="contact">Contact 2&nbsp;</label>
                            <input type="tel" name="sec_contact" id="" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="contact">Contact 3&nbsp;</label>
                            <input type="tel" name="third_contact" id="" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact">
                        </div>
                        <div class="col-lg" id="div_cust_cnic">
                            <label for="phone">CNIC</label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                class="form-control form-control-sm" placeholder="CNIC" id="cust_cnic">
                            <small id="cust_cnic_message" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="my-2">
                        <label for="phone">Address &nbsp;<strong class="text-danger">*</strong></label>
                        <input type="text" name="address" class="form-control form-control-sm" placeholder="Address"
                            required>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="squareSelect">Customer Type</label>
                            <div class="form-group d-flex">
                                <select class="form-control form-control-sm" style="width:100%" id="typecombobox"
                                    name="cust_type">
                                    <option value="">Please Select Customer Type</option>
                                    @foreach($type as $list)
                                    <option value="{{$list->id}}">{{$list->type}}</option>
                                    @endforeach
                                </select>
                                <!-- <a href="" id="addtype" data-toggle="modal" data-target="#addtypeModal"
                                    class="mx-1 btn btn-sm btn-success btn-link fa fa-plus"></a> -->
                            </div>
                        </div>
                        <div class="col-lg">
                            <label for="squareSelect">Customer Area</label>
                            <div class="form-group d-flex">
                                <select class="form-control form-control-sm" style="width:100%" id="areacombobox"
                                    name="cust_area">
                                    <option value="">Please Select Area</option>
                                    @foreach($area as $list)
                                    <option value="{{$list->id}}">{{$list->area}}</option>
                                    @endforeach
                                </select>
                                <!--  <a href="" id="addarea" data-toggle="modal" data-target="#addareaModal"
                                    class="mx-1 btn btn-sm btn-success btn-link fa fa-plus"></a> -->
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Select Image</label>
                            <input type="file" name="cust_image" class="form-control form-control-sm" id="fileupload">
                        </div>
                        <div class="col-lg">
                            <div id="dvPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-sm btn-primary" id="add_customer_btn">Add Customer</button>
            </div>
            </form>
        </div>
    </div>
</div>


@endsection
@section('Scripts')
<script>
loadcart();
filluomadd();
barcodecondition();
fillcatadd();
loadsuppliers();
generateinvoice();

function generateinvoice() {
    $.ajax({
        url: "{{route('orderinvoice_generator')}}",
        method: 'get',
        success: function(res) {
            console.log(res);
            $('#invoice_no').val("ORD-" + res.order_no)
        }
    })
}
$(document).ready(function() {
    // Call the function to populate the dropdown
    loadsuppliers();
    //calculate discount
    $("#discount").on('keyup', function() {
        var retail = $("#productretail_price").val();
        var discount = $("#discount").val();
        (retail === "" || retail === 0) ? retail = 0: retail = parseInt(retail);
        (discount === "" || discount === 0) ? discount = 0: discount = parseInt(discount);
        discount = ((discount / 100) * retail);
        var finalprice = retail - discount;
        $("#final_price").val(finalprice);
    })

    $("#productretail_price").on('keyup', function() {
        var retail = $("#productretail_price").val();

        var discount = $("#discount").val();
        (retail === "" || retail === 0) ? retail = 0: retail = parseInt(retail);
        (discount === "" || discount === 0) ? discount = 0: discount = parseInt(discount);
        discount = ((discount / 100) * retail);
        var finalprice = retail - discount;
        $("#final_price").val(finalprice);
    })
});

function loadsuppliers() {
    $.ajax({
        url: "{{ route('loadsuppliers') }}",
        method: 'get',
        success: function(res) {
            var s = '<option value="">--Select Supplier--</option>';
            for (var i = 0; i < res.length; i++) {
                s += '<option value="' + res[i].id + '" data-customvalue="' + res[i].id + '">' + res[i]
                    .supp_name + '__' + res[i].company_name + '</option>';
            }
            $("#supplier").html(s);
        }
    });
}

//Add order
$(document).ready(function() {
    $("#add_temp_form").on("submit", function(e) {

        e.preventDefault();
        var data_order = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{route('order.store')}}",
            data: data_order,
            cache: false,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                if (response.status === 400) {
                    swal(
                        'Warning',
                        'Product must be greater than 0',
                        'warning'
                    )

                } else if (response.status === 200) {

                    swal(
                        'Success',
                        'Order  has been added successfully',
                        'success'
                    )
                    $("#addtakeorder").modal('hide');
                    $('#add_temp_form')[0].reset();
                    loadproductcart();
                } else if (response.status === 404) {
                    swal(
                        'Warning',
                        'Quantity should be not greater than product!',
                        'warning'
                    )
                }

            },
            error: function(error) {
                console.log(error)
                alert('Data not Saved');
            }
        });
    });
});

//Add to cart
$('#tradecheckoutform').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this); {
        $.ajax({
            method: 'POST',
            url: "{{route('ordercomplete')}}",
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
                    $('#tradecheckoutform')[0].reset();
                    generateinvoice();
                    loadproductcart();
                    swal(
                        'Added!',
                        'Order detail add successfully',
                        'success'
                    )
                } else if (res.status === 400) {
                    swal(
                        'Warning!',
                        'Please add Customer!',
                        'warning'
                    )
                } else if (res.status === 202) {
                    swal(
                        'Warning!',
                        'Please add some product!',
                        'warning'
                    )
                }
            }
        })
    }
})

//edit product
$(document).on('click', '.editicon', function(e) {
    e.preventDefault();
    let prodid = $(this).attr('id');

    $.ajax({
        method: 'get',
        url: "{{ route('takeorder.edit') }}",
        data: {
            id: prodid,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            console.log(res);
            $("#e_order_id").val(res.takeorder.id);
            $("#e_prod_id").val(res.product.id);
            $("#e_productlist").val(res.product.UPC_EAN);
            $("#e_prod_name").val(res.product.product_name);
            $("#e_barcode").val(res.product.UPC_EAN);
            $("#e_purchase_qty").val(res.takeorder.qty);

            /* console.log(res); */
        }
    });
});


//Update product
$('#update_temp_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#update').attr('disabled', true);
    $.ajax({
        method: 'post',
        url: "{{ route('order.update') }}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === 200) {
                $('#update_temp_form')[0].reset();
                $('#editmodal').modal('hide');
                swal(
                    'Updated!',
                    'Order has been Updated successfully',
                    'success'
                )
                loadproductcart();
                $('#update').attr('disabled', false);


            } else if (res.status === 404) {
                swal(
                    'warning',
                    'Cnic Already Exist',
                    'warning'
                )
                $('#update').attr('disabled', false);
            } else if (res.status === 405) {
                swal(
                    'warning',
                    'Contact Number Already Exist',
                    'warning'
                )
                $('#update').attr('disabled', false);
            }
        }
    })
})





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
                url: "{{route('order.delete')}}",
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
                        loadproductcart();
                    }
                }
            })
        }
    })
})
//autocomplete
loadproductcart();
$(document).ready(function() {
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


//edit auto load
$(document).ready(function() {
    $('#e_productlist').autocomplete({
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
            $('#e_productlist').val(ui.item.value);
            $('#e_barcode').val(ui.item.value);
            $('#e_prod_name').val(ui.item.prod_name);
            $('#e_prod_id').val(ui.item.prod_id);
            $('#e_purchase_qty').focus();
            return false;
        }
    })
    $('.ui-autocomplete').css('z-index', '9999');
});

function loadproductcart() {
    $.ajax({
        url: "{{route('order.fetchorder')}}",
        method: 'get',
        success: function(res) {
            console.log(res);
            $('#product_cart_tbl').html(res.output);

        }
    })
}
// add product 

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

$("#addCategoryModal").on('shown.bs.modal', function() {
    $("#addproductModal").css({
        opacity: 0
    });
    $("#editproductModal").css({
        opacity: 0
    });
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
    $('#catmodal-footer').removeClass('bg-grey2');
    $('#catmodal-header').removeClass('bg-grey2');
    $('#cat_modal').addClass('modal-lg');
    $('#cat_modal').removeClass('modal-dialog-centered');
});
//type
$("#adduomModal").on('shown.bs.modal', function() {
    $("#addproductModal").css({
        opacity: 0
    });
    $("#editproductModal").css({
        opacity: 0
    });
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
    $('#uommodal-footer').removeClass('bg-grey2');
    $('#uommodal-header').removeClass('bg-grey2');
    $('#uom-modal').addClass('modal-lg');
    $('#uom-modal').removeClass('modal-dialog-centered');
});


//category dropdown fill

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
            $('#edituom').html(output);
        }
    })
}
//add UOM
$('#add_uom_form').submit(function(e) {
    e.preventDefault();
    if (uniqueuom($('#prod_uom_name').val())) {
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
    } else {
        $('#uom_name_message').html('This uom already exist in record')
    }
})

//add categories
$('#add_category_form').submit(function(e) {
    e.preventDefault();
    $('#cat_name_message').html('');
    const cd = new FormData(this);
    if (uniquecat($('#prod_category_name').val())) {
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
                    $('#cat_name_message').html('');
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
                } else if (res.status === 'non-unique') {
                    $('#cat_name_message').html(res.msg);
                }
            }
        })
    } else {
        $('#cat_name_message').html('This category already exists in record');
    }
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
//barcode condtion on edit
function barcodeonedit() {
    if ($('#edit_chkbarcode').is(':checked')) {
        autogenbarcode();
        $(".edit_upc_ean").prop('readonly', true);
    } else if (!$('#edit_chkbarcode').is(':checked')) {
        $(".edit_upc_ean").prop('readonly', false);
        $(".edit_upc_ean").val("");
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
//check autobarcode
$('#edit_chkbarcode').click(function() {
    barcodeonedit();
})
// function auto_gen_barcode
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
//expiry edit check
$('#edit_apply_expiry').click(function() {
    //If the checkbox is checked.
    if ($(this).is(':checked')) {
        //Enable the Expiry date field
        $('#edit_expiry_date').attr("readonly", false);
        document.getElementById("edit_expiry_date").value = today.getFullYear() + '-' + ('0' + (today
            .getMonth() + 1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
        document.getElementById("edit_expiry_date").min = today.getFullYear() + '-' + ('0' + (today.getMonth() +
            1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
    } else {
        //If it is not checked
        $('#edit_expiry_date').attr("readonly", true);
        document.getElementById("edit_expiry_date").value = "";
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
//edit supplier check
$('#edit_chk_supp').click(function() {
    //If the checkbox is checked.
    if ($(this).is(':checked')) {
        //Enable the Expiry date field
        $('#edit_supp-list').attr("disabled", false);
    } else {
        //If it is not checked
        $('#edit_supp-list').attr("disabled", true);
        document.getElementById("edit_supp-list").value = "";
    }
});

//manage stock
$('#stock_manage').click(function() {
    //If the checkbox is checked.
    managestock();
});
//edit manage stock
$('#edit_stock_manage').click(function() {
    //If the checkbox is checked.
    editmanagestock();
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

function editmanagestock() {
    if ($('#edit_stock_manage').is(':checked')) {
        //Enable the Expiry date field
        $('#edit_opening_qty').attr("disabled", true);
        $('#edit_reorder').attr("disabled", true);
        $('#edit_opening_qty').val(0);
        $('#edit_reorder').val(0);
    } else {
        //If it is not checked
        $('#edit_opening_qty').attr("disabled", false);
        $('#edit_reorder').attr("disabled", false);
    }
}


// fetchproducts
fetchproducts();

function fetchproducts() {
    $.ajax({
        url: "{{route('fetchproductlist')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_products').html(res);
            $('#add-row').DataTable({
                "pageLength": 10,
            });
        }
    })
}
//delete Product
$(document).on('click', '.deleteproducticon', function(e) {
    e.preventDefault();
    $('#warningsound').trigger('play');
    let proid = $(this).attr('id');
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
                method: 'post',
                url: "{{route('productdelete')}}",
                data: {
                    id: proid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Product has been deleted successfully.',
                            'success'
                        )
                        fetchproducts();
                    }
                }
            })
        }
    })
})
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
                } else if (res.status === 200) {
                    swal(
                        'Added!',
                        'Product has been added successfully',
                        'success'
                    )
                    fetchproducts();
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
                $('#fileupload').val('');
                $('#dvPreview').html('');
            }
        } else {
            alert("Please upload a valid image file.");
            $('#fileupload').val('');
            $('#dvPreview').html('');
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
                $("#fileeditupload").val('');
                $('#dveditPreview').html('');
            }
        } else {
            alert("Please upload a valid image file.");
            $("#fileeditupload").val('');
            $('#dveditPreview').html('');
        }
    });
});
// Get the checkbox and the update button elements


function secondNametd() {
    $('#gen_name_td').val('_' + $('#product_name').val());
}

// quantity 

// Get references to the input field and the save button
const openingQty = document.getElementById("opening_qty");
const addProductBtn = document.getElementById("add_product_btn");

// Disable the save button initially
addProductBtn.disabled = true;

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

$(document).ready(function() {
    // Call the function to populate the dropdown
    fetchmodalcustomer();
});

function fetchmodalcustomer() {
    $.ajax({
        url: "{{ route('fetchdropcustomers') }}",
        method: 'get',
        success: function(res) {
            // Replace the HTML of the dropdown with the received data
            $("#customer").html(res);
        }
    });
}
//add Suppliers
$('#add_supplier_form').submit(function(e) {
    e.preventDefault();
    let unq_contact = true;
    let unq_mail = true;
    let unq_cust = true;
    e.preventDefault();
    const fd = new FormData(this);

    $('#add_supplier_btn').text('Adding...');
    $("#add_supplier_btn").prop('disabled', false);
    $.ajax({
        method: 'POST',
        url: "{{route('addsupplier')}}",
        data: fd,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $(".progress-bar").width('0%');
        },
        success: function(res) {
            $(".progress-bar").width('0%');
            if (res.status === 200) {
                swal(
                    'Added!',
                    'Supplier record has been added successfully',
                    'success'
                )
                loadsuppliers();
                $('#areacombobox').val('');
                $('#add_supplier_btn').text('Add Supplier');
                $("#add_supplier_btn").prop('disabled', false);
                $('#add_supplier_form')[0].reset();
                $('#dvPreview').html("");
                $('#addsupplierModal').modal('hide');
            } else if (res.status === 201) {
                swal(
                    'Warning!',
                    'Email already exist!',
                    'warning'
                )
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'Contact already exist!',
                    'warning'
                )
            }
        }
    })
})

function reset() {
    $("#add_category_form")[0].reset();
    $("#cat_name_message").html('');
}

function reset_form() {
    $("#add_uom_form")[0].reset();
    $("#uom_name_message").html('');
}

function reset_pro() {
    $("#add_product_form")[0].reset();
    $("#qty_error_msg").html('');
    $("#dvPreview").html('');
    filluomadd()
    fillcatadd();
}


// fetch dynamic customer wise area
$('.customer-dd').on('change', function() {
    var idCustomer = this.value;

    $(".area-dd").html('');
    $.ajax({
        url: "{{ route('fetch-area') }}",
        type: "POST",
        data: {
            id: idCustomer,
            _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(result) {
            console.log(result);
            $('.no-dd').val(result.customer.contact);
            $('.address-dd').val(result.customer.address);
            $('.name-dd').val(result.customer.cust_name);
            $.each(result.data, function(key, value) {
                $(".area-dd").append('<option value="' + value.id + '">' + value.area +
                    '</option>');

            });
        }
    });
});
</script>
@endsection