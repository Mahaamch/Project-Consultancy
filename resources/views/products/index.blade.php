@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pl-3 pt-1">
        <div class="page-header m-0">
            <h4 class="page-title">Products</h4>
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
                    <a href="#">Products</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Add New Product</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addcustomer"
                                data-toggle="modal" data-target="#addproductModal">
                                <i class="fa fa-plus"></i>
                                New Product
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_products">
                            <h6 class="text-center text-secondary ">Loading...</h6>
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
                            <input type="number" name="final_price" id="final_price"
                                class="form-control form-control-sm" step="any" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <input type="checkbox" name="supplier" class="my-2" id="chk_supp"><small>&nbsp;&nbsp;Enable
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
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-sm" id="add_product_btn">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Edit Product Modal -->
<div class="modal fade bd-example-modal-lg" id="editproductModal" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Product</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Fields Name with * are Mandatory</p>
                <form id="edit_product_form">
                    @csrf
                    <input type="hidden" name="pro_id" id="pro_id">
                    <div class="row">
                        <div class="col-lg">
                            <label for="emp_name">Product Name&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="product_name" id="product_name"
                                class="form-control form-control-sm" placeholder="Product Name" required>
                            <small class="text-danger" id="edit_prod_name_message"></small>
                        </div>
                        <div class="col-lg">
                            <label for="email">Second Name</label>
                            <input type="text" name="generic_name" id="generic_name"
                                class="form-control form-control-sm" placeholder="Second Name">
                        </div>
                    </div>
                    <div class="my-2 row">
                        <div class="col-lg">
                            <input type="checkbox" name="autobarcode" checked
                                id="edit_chkbarcode"><small>&nbsp;&nbsp;Generate Auto Barcode&nbsp;<strong
                                    class="text-danger">*</strong></small>
                            <input type="number" name="upc_ean" class="form-control form-control-sm edit_upc_ean"
                                required placeholder="Barcode">
                            <small class="text-danger" id="edit_prod_upc_message"></small>
                        </div>
                        <div class="col-lg">
                            <input type="checkbox" name="apply_expiry" id="edit_apply_expiry">
                            <small>&nbsp;&nbsp;Apply Expiry&nbsp;<strong class="text-danger">*</strong></small>
                            <input type="date" name="expiry_date" id="edit_expiry_date"
                                class="form-control form-control-sm" required readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="squareSelect">Category&nbsp;<strong class="text-danger">*</strong></label>
                            <div class="d-flex">
                                <select class="form-control form-control-sm " style="width:100%" id="editCategory"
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
                                <select class="form-control form-control-sm " style="width:100%" id="edituom" required
                                    name="uom_id">
                                    <option value="">Select UOM</option>

                                </select>
                                <a href="" id="addarea" data-toggle="modal" data-target="#adduomModal"
                                    class="mx-1 btn btn-success btn-sm btn-link fa fa-plus"></a>
                            </div>
                        </div>
                    </div>
                    <input type="checkbox" name="dont_stock_manage" class="my-2" id="edit_stock_manage"
                        onchange="toggleSubUOMEdit()"><small>&nbsp;&nbsp;Don't Manage Stock</small>
                    <div class="row">
                        <div class="col-lg my-2">
                            <label for="contact">Opening Quantity</label>
                            <input type="number" name="opening_qty" id="edit_opening_qty"
                                class="form-control form-control-sm" step="any">
                            <small class="text-danger" id="qty_error_msg" style="display: none; color: red;">Quantity
                                must be
                                greater than 0.</small>
                        </div>
                        <div class="col-lg my-2">
                            <label for="contact" class="m-1">Re Order Level&nbsp;</label>
                            <input type="number" name="reorder_qty" id="edit_reorder"
                                class="form-control form-control-sm" step="any">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg my-2">
                            <label for="phone">Cost Price&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="number" name="cost_price" class="form-control form-control-sm"
                                id="edit_cost_price" required step="any">
                            <small class="text-danger" id="cost_error_msg"></small>
                        </div>
                        <div class="col-lg my-2">
                            <label for="contact">Retail Price&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="number" name="retail_price" id="edit_retail_price"
                                class="form-control form-control-sm" required step="any">
                            <small class="text-danger" id="edit_retail_error_msg"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg my-2">
                            <label for="phone">Discount(%)</label>
                            <input type="number" name="discount" id="edit_discount" class="form-control form-control-sm"
                                step="any">
                        </div>
                        <div class="col-lg my-2">
                            <label for="phone">Final Price</label>
                            <input type="number" name="final_price" id="edit_final_price"
                                class="form-control form-control-sm" readonly step="any">
                            <small class="text-danger" id="edit_reorder_error_msg"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <input type="checkbox" name="supplier" class="my-2"
                                id="edit_chk_supp"><small>&nbsp;&nbsp;Enable Supplier</small><br>
                            <select class="form-control form-control-sm " style="width:100%" id="edit_supp-list"
                                name="supp_id" disabled>
                                <option value="">--Select Supplier--</option>
                                <!-- ajax rendering -->
                            </select>
                        </div>
                        <div class="col-lg"></div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Select Image</label>
                            <input type="file" name="product_image" class="form-control" id="fileeditupload">
                        </div>
                        <div class="col-lg">
                            <div id="dveditPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
                    <!-- sub uom card -->
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="checkbox" name="have_sub_uom"
                                        id="edit_have_sub_uom">&nbsp;&nbsp;<b>Have Sub UOM?</b>
                                    <small class="text-danger">&nbsp;&nbsp;(If you sell this product in loose
                                        quantity.)</small>
                                </div>
                            </div><br>
                            <div class="row" id="diveditsubuom">
                                <div class="col-md-6">
                                    <label for="squareSelect">Sub UOM&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <div class="d-flex">
                                        <select disabled="disabled" class="form-control form-control-sm"
                                            style="width:100%" id="editsubuom" name="sub_uom" required>
                                            <!-- ajax rendering -->
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="squareSelect">Master UOM&nbsp;</label>
                                    <div class="d-flex">
                                        <input type="text" name="master_uom" readonly
                                            class="form-control form-control-sm" id="editmasteruom">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Sub To Master UOM Equivalence&nbsp;<strong
                                            class="text-danger">*</strong></label>
                                    <input type="number" name="equivalent" class="form-control form-control-sm"
                                        id="edit_equivalent" disabled required step="any">
                                </div>
                                <div class="col-md-6">
                                    <label for="phone">Sale Price&nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="number" name="sub_price" class="form-control form-control-sm"
                                        id="edit_sub_price" required disabled step="any">
                                </div>
                            </div><br>
                        </div>
                    </div>
                    <!-- end sub uom card -->
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm" id="edit_product_btn">Update
                    Product</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showpromodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Product's Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Product Name</th>
                        <td id="show_product_name"></td>
                        <th>Second Name</th>
                        <td id="show_generic_name"></td>
                    </tr>
                    <tr>
                        <th>UPC_EAN</th>
                        <td id="show_UPC_EAN"></td>
                        <th>Expiry Date</th>
                        <td id="show_expirydate"></td>
                    </tr>
                    <tr>
                        <th>Category</th>
                        <td id="show_cat_id"></td>
                        <th>UOM</th>
                        <td id="show_uom_id"></td>
                    </tr>
                    <tr>
                        <th>Sub UOM</th>
                        <td id="show_sub_uom"></td>
                        <th>Master UOM</th>
                        <td id="show_master_uom"></td>
                    </tr>
                    <tr>
                        <th>Sub to Master UOM Equivalent</th>
                        <td id="show_equivalent"></td>
                        <th>Sub UOM Price</th>
                        <td id="show_sub_price"></td>
                    </tr>
                    <tr>
                        <th>Opening Quantity</th>
                        <td id="show_qty"></td>
                        <th>Cost Price</th>
                        <td id="show_costprice"></td>
                    </tr>
                    <tr>
                        <th>Retail Price</th>
                        <td id="show_retailprice"></td>
                        <th>Discount</th>
                        <td id="show_discount"></td>
                    </tr>
                    <tr>
                        <th>Final Price</th>
                        <td id="show_fretailprice"></td>
                        <th>Supplier Name</th>
                        <td id="show_supp_id"></td>
                    </tr>
                    <tr>
                        <th>Picture</th>
                        <td id="show_product_image">
                        </td>
                    </tr>
                </table>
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
fillcatadd();
filluomadd();
loadsuppliers();
barcodecondition();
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
            $('#addmasteruom').html(output);
            $('#editsubuom').html(output);
            $('#editmasteruom').html(output);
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
        document.getElementById("expiry_date").value = today.getFullYear() + '-' + ('0' + (today
            .getMonth() +
            1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
        document.getElementById("expiry_date").min = today.getFullYear() + '-' + ('0' + (today.getMonth() +
                1))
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
        document.getElementById("edit_expiry_date").min = today.getFullYear() + '-' + ('0' + (today
            .getMonth() +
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
// discount count on edit
$("#edit_discount").on('keyup', function() {
    var retail = $("#edit_retail_price").val();
    var discount = $("#edit_discount").val();
    (retail === "" || retail === 0) ? retail = 0: retail = parseInt(retail);
    (discount === "" || discount === 0) ? discount = 0: discount = parseInt(discount);
    discount = ((discount / 100) * retail);
    var finalprice = retail - discount;
    $("#edit_final_price").val(finalprice);
})

$("#edit_retail_price").on('keyup', function() {
    var retail = $("#edit_retail_price").val();
    var discount = $("#edit_discount").val();
    (retail === "" || retail === 0) ? retail = 0: retail = parseInt(retail);
    (discount === "" || discount === 0) ? discount = 0: discount = parseInt(discount);
    discount = ((discount / 100) * retail);
    var finalprice = retail - discount;
    $("#edit_final_price").val(finalprice);
})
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
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
// show 
$(document).on('click', '.showproduct', function(e) {

    e.preventDefault();
    let pro_id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('showproduct')}}",
        data: {
            id: pro_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#show_product_image").html(`<img src="storage/images/product_images/${res.pro.product_image}"
            class="rounded" width="100px" height="100px"/>`);
            $("#show_product_name").html(res.pro.product_name);
            $("#show_UPC_EAN").html(res.pro.UPC_EAN);
            $("#show_generic_name").html(res.pro.generic_name);
            $("#show_product_type").html(res.pro.product_type);
            $("#show_manage_stock").html(res.pro.manage_stock);
            $("#show_costprice").html(res.pro.costprice);
            $("#show_retailprice").html(res.pro.retailprice);
            $("#show_fretailprice").html(res.pro.fretailprice);
            $("#show_discount").html(res.pro.discount);
            $("#show_qty").html(res.pro.qty);
            $("#show_expirydate").html(res.pro.expirydate);
            $("#show_cat_id").html(res.cat.cat_name);
            $("#show_uom_id").html(res.uom.uom_name);
            $("#show_sub_price").html(res.pro.sub_price);
            $("#show_sub_uom").html(res.pro.sub_uom);
            $("#show_master_uom").html(res.pro.master_uom);
            $("#show_equivalent").html(res.pro.equivalent);
            $("#show_supp_id").html(res.supp.supp_name);
        }
    });
});
//edit product
$(document).on('click', '.editproducticon', function(e) {

    $('#edit_cost_error_msg').html('');
    $('#edit_retail_error_msg').html('');
    $('#edit_reorder_error_msg').html('');
    e.preventDefault();
    let proid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('editproduct')}}",
        data: {
            id: proid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#pro_id').val(res.pro.id);
            $('#product_name').val(res.pro.product_name);
            $('#generic_name').val(res.pro.generic_name);
            $('#edituom').val(res.uom.uom_name);
            if (res.pro.expirydate != null) {
                $('#edit_apply_expiry').prop('checked', true);
                $('#edit_expiry_date').val(res.pro.expirydate);
                $('#edit_expiry_date').attr("readonly", false);
            } else if (res.pro.expirydate == null) {
                $('#edit_apply_expiry').prop('checked', false);
                $('#edit_expiry_date').attr("readonly", true);
            }
            $('#editCategory').val(res.pro.cat_id);

            if (res.pro.UPC_EAN) {
                $('#edit_chkbarcode').prop('checked', true)
                $('.edit_upc_ean').val(res.pro.UPC_EAN);
                $(".edit_upc_ean").prop('readonly', true);
            }
            if (res.pro.sub_uom != null) {

                $('#diveditsubuom').show();
                $('#editsubuom').val(res.pro.sub_uom);
                $('#editmasteruom').val(res.pro.master_uom);
                $('#edit_equivalent').val(res.pro.equivalent);
                $('#edit_sub_price').val(res.pro.sub_price);
                $("#editsubuom").prop('disabled', false);
                $("#editmasteruom").prop('disabled', false);
                $("#edit_equivalent").prop('disabled', false);
                $("#edit_sub_price").prop('disabled', false);
                $('#edit_have_sub_uom').prop('checked', true);

            } else if (res.pro.sub_uom == null) {
                $('#diveditsubuom').hide();
                $('#editsubuom').val("");
                $('#editmasteruom').val("");
                $('#edit_equivalent').val("");
                $('#edit_sub_price').val("");
                $("#editsubuom").prop('disabled', true);
                $("#editmasteruom").prop('disabled', true);
                $("#edit_equivalent").prop('disabled', true);
                $("#edit_sub_price").prop('disabled', true);
                $('#edit_have_sub_uom').prop('checked', false);
            }
            if (res.pro.manage_stock === "N") {
                $('#edit_stock_manage').prop('checked', true)
                editmanagestock();
            }
            $('#edit_opening_qty').val(res.pro.qty);
            $('#edit_cost_price').val(res.pro.costprice);
            $('#edit_retail_price').val(res.pro.retailprice);
            $('#edit_discount').val(res.pro.discount);
            $('#edit_final_price').val(res.pro.fretailprice);
            $('#edit_reorder').val(res.pro.reorder_qty);
            if (res.pro.supp_id != null) {
                $('#edit_chk_supp').prop('checked', true);
                $('#edit_supp-list').attr("disabled", false);
                $('#edit_supp-list').val(res.pro.supp_id);
            } else {
                $('#edit_chk_supp').prop('checked', false);
                $('#edit_supp-list').val("");
                $('#edit_supp-list').attr("disabled", true);
            }
            $("#dveditPreview").html(
                '<img src="/assets/img/default.png" class="avatar-img rounded"/>');
            if (res.pro.product_image) {
                $("#dveditPreview").html(`<img src="storage/images/product_images/${res.pro.product_image}" 
            class="avatar-img rounded"/>`);
            }
        }
    });
})
//update Product data
$('#edit_product_form').submit(function(e) {
    e.preventDefault();
    let checkqty = true;
    let checkcost = true;
    let checkretail = true;
    let checkreorder = true;
    let qty = parseInt($('#edit_opening_qty').val())
    let cost = parseInt($('#edit_cost_price').val())
    let retail = parseInt($('#edit_retail_price').val())
    let reorder = parseInt($('#edit_reorder').val())
    /*  if(qty<=0)
     {
       $('#edit_qty_error_msg').html('Quantity cannot be less than 1')
       checkqty=false;
     }
     else{
       $('#edit_qty_error_msg').html('')
       checkqty=true;
     } */
    if (cost <= 0) {
        $('#edit_cost_error_msg').html('Cost Price cannot be less than 0 or negative')
        checkcost = false;
    } else {
        $('#edit_cost_error_msg').html('')
        checkcost = true;
    }
    if (retail <= 0) {
        $('#edit_retail_error_msg').html('Retail Price cannot be less than 0 or negative')
        checkretail = false;
    } else if (retail < cost) {
        $('#edit_retail_error_msg').html('Cost Price cannot be less than retail price')
        checkretail = false;
    } else {
        $('#edit_retail_error_msg').html('')
        checkretail = true;
    }
    if (reorder < 0) {
        $('#edit_reorder_error_msg').html('Reorder quantity cannot be negative')
        checkreorder = false;
    } else {
        $('#edit_reorder_error_msg').html('')
        checkreorder = true;
    }
    if (checkqty && checkcost && checkretail && checkreorder) {
        const fd = new FormData(this);
        $('#edit_product_btn').text('Updating...');
        $("#edit_product_btn").prop('disabled', false);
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
            method: 'post',
            url: "{{route('updateproduct')}}",
            data: fd,
            cache: false,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $(".progress-bar").width('0%');
            },
            success: function(res) {
                $('#edit_prod_upc_message').html('');
                $('#edit_prod_name_message').html('');
                $(".progress-bar").width('0%');
                if (res.status === 200) {
                    $('#successsound').trigger('play')
                    swal(
                        'Updated!',
                        'Product has been Updated successfully',
                        'success'
                    )
                    fetchproducts();
                    $('#edit_product_form')[0].reset();
                    $('#edit_supp-list').val('').trigger('change');
                    $('#editCategory').val('').trigger('change');
                    $('#edituom').val('').trigger('change');
                    $("#dveditPreview").html("");
                    $('#editproductModal').modal('hide');
                } else if (res.status === 101) $('#edit_prod_name_message').html(
                    'This product name already exists');
                else if (res.status === 102) $('#edit_prod_upc_message').html(
                    'This barcode already exists');
                else if (res.status === 100) {
                    $('#edit_prod_upc_message').html('This barcode already exists');
                    $('#edit_prod_name_message').html('This product name already exists');
                } else if (res.status === 206) {
                    swal(
                        'Warning!',
                        'Sale price should be greater!',
                        'warning'
                    )
                }
                $('#edit_product_btn').text('Update Product');
                $("#edit_product_btn").prop('disabled', false);
            }
        })
    }
})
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


function secondName() {
    $('#gen_name').val('_' + $('#prod_name').val())
}

function editsecondName() {
    $('#generic_name').val('_' + $('#product_name').val())
}
// quantity 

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

const inputField = document.getElementById('edit_opening_qty');
const checkBox = document.getElementById('edit_stock_manage');
const updateBtn = document.getElementById('edit_product_btn');
const errorMsg = document.getElementById('edit_qty_error_msg');

// Function to enable/disable the update button
function updateBtnState() {
    if (checkBox.checked || inputField.value.trim() === '' || errorMsg.style.display === 'block') {
        updateBtn.disabled = true;
    } else {
        updateBtn.disabled = false;
    }
}

// Add event listener to the input field
inputField.addEventListener('input', function() {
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
});
// Function to enable/disable the update button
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
checkBox.addEventListener('change', function() {
    updateBtnState();
});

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
    loadsuppliers()
}
</script>
<script>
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
//----------------------------------------------------//
/* edit sub uom fields  */
$(document).ready(function() {
    // Assuming the checkbox has the id "edit_have_sub_uom"
    $('#edit_have_sub_uom').change(function() {
        if ($(this).is(':checked')) {
            // Checkbox is checked, show and enable the fields if there is no data or if the fields are hidden
            if (checkIfNoData() || areFieldsHidden()) {
                showFields();
            }
        } else {
            // Checkbox is unchecked, hide the fields
            hideFields();
        }
    });

    // Initially hide the fields if there is no data
    if (checkIfNoData()) {
        hideFields();
    }
});

// Function to check if there is no data in any of the fields
function checkIfNoData() {
    var subUOM = $('#editsubuom').val().trim();
    var masterUOM = $('#editmasteruom').val().trim();
    var equivalent = $('#edit_equivalent').val().trim();
    var subPrice = $('#edit_sub_price').val().trim();

    return (subUOM === '' && masterUOM === '' && equivalent === '' && subPrice === '');
}

// Function to check if the fields are hidden
function areFieldsHidden() {
    return $('#diveditsubuom').is(':hidden');
}

// Function to show the fields
function showFields() {
    $('#diveditsubuom').show();
    $('#editsubuom').prop('disabled', false);
    $('#editmasteruom').prop('disabled', false);
    $('#edit_equivalent').prop('disabled', false);
    $('#edit_sub_price').prop('disabled', false);
}

// Function to hide the fields
function hideFields() {
    $('#diveditsubuom').hide();
    $('#editsubuom').prop('disabled', true);
    $('#editmasteruom').prop('disabled', true);
    $('#edit_equivalent').prop('disabled', true);
    $('#edit_sub_price').prop('disabled', true);
}
/* dynamically data fetched in the master uom field  */
$(document).ready(function() {
    // Assuming the dropdown has the id "adduom" and the input field has the id "otherInput"
    $('#adduom').change(function() {
        var selectedOption = $(this).find('option:selected'); // Get the selected option
        var selectedText = selectedOption.text(); // Get the text of the selected option
        $('#addmasteruom').val(selectedText); // Set the text in the input field
    });
});
/* edit  */
$(document).ready(function() {
    // Assuming the dropdown has the id "adduom" and the input field has the id "otherInput"
    $('#edituom').change(function() {
        var selectedOption = $(this).find('option:selected'); // Get the selected option
        var selectedText = selectedOption.text(); // Get the text of the selected option
        $('#editmasteruom').val(selectedText); // Set the text in the input field
    });
});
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


function toggleSubUOMEdit() {
    var stockManageCheckbox = document.getElementById("edit_stock_manage");
    var subUOMCheckbox = document.getElementById("edit_have_sub_uom");
    var subUOMContainer = document.getElementById("diveditsubuom");

    if (stockManageCheckbox.checked) {
        subUOMCheckbox.checked = false;
        subUOMCheckbox.disabled = true;
        subUOMContainer.style.pointerEvents = "none";
        subUOMContainer.style.opacity = "0.5";
    } else {
        subUOMCheckbox.disabled = false;
        subUOMContainer.style.pointerEvents = "auto";
        subUOMContainer.style.opacity = "1";
    }
}
</script>
@endsection