@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title" style="color:black;">Customers</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="{{route('dashboard')}}">
                        <i class="flaticon-home" style="color:black;"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="#" style="color:black;">Customer</a>
                </li>
            </ul>
        </div>
        <div class="row  ">
            <div class="col-md-12 ">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 ">
                        <div class="d-flex align-items-center ">
                            <h4 class="card-title" style="color:black;">Add New Customer</h4>
                            <button class="btn btn-sm btn-primary btn-round ml-auto p-1 pr-2 pl-2" id="addcustomer"
                                data-toggle="modal" data-target="#addcustomerModal">
                                <i class="fa fa-plus"></i>
                                New Customer
                            </button>
                        </div>
                    </div>

                    <div class="card-body p-1 pl-2 ">
                        <div class="table-responsive  " id="show_all_customers">
                            <h6 class="text-center " style="color:black;">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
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
            <div class="modal-header" style="color:black;">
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
                    <div class="row">
                        <div class="col-lg" id="div_cust_contact">
                            <label for="contact">Customer Contact&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact" required id="cust_contact">
                            <small id="cust_contact_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg">
                            <label for="email">E-mail</label>
                            <input type="email" name="email" class="form-control form-control-sm" placeholder="E-mail"
                                id="cust_email">
                            <small id="cust_email_message" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="">
                            <label for="emp_name">Contact Person One </label>
                            <input type="text" name="contact_person_one" class="form-control form-control-sm">
                        </div>
                        <div class="col-lg" id="">
                            <label for="contact">Contact#&nbsp;</label>
                            <input type="tel" name="sec_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact" id="sec_contact">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="">
                            <label for="emp_name">Contact Person Two </label>
                            <input type="text" name="contact_person_two" class="form-control form-control-sm">
                        </div>
                        <div class="col-lg" id="">
                            <label for="contact">Contact#&nbsp;</label>
                            <input type="tel" name="third_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact" id="third_contact">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="div_cust_cnic">
                            <label for="phone">CNIC</label>
                            <input type="text" name="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                class="form-control form-control-sm" placeholder="CNIC" id="cust_cnic">
                            <small id="cust_cnic_message" class="form-text text-danger"></small>
                        </div>
                        <div class="col-lg">

                            <label for="phone">Address &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="address" class="form-control form-control-sm" placeholder="Address"
                                required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="squareSelect">Customer Type</label>
                            <div class="form-group d-flex">
                                <select class="form-control form-control-sm" style="width:100%" id="typecombobox"
                                    name="cust_type">
                                    <!-- ajax rendering -->
                                </select>
                                <a href="" id="addtype" data-toggle="modal" data-target="#addtypeModal"
                                    class="mx-1 btn btn-sm btn-success btn-link fa fa-plus"></a>
                            </div>
                        </div>
                        <div class="col-lg">
                            <label for="squareSelect">Customer Area</label>
                            <div class="form-group d-flex">
                                <select class="form-control form-control-sm" style="width:100%" id="areacombobox"
                                    name="cust_area">
                                    <!-- ajax rendering -->
                                </select>
                                <a href="" id="addarea" data-toggle="modal" data-target="#addareaModal"
                                    class="mx-1 btn btn-sm btn-success btn-link fa fa-plus"></a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Customer Image</label>
                            <input type="file" name="cust_image" class="form-control form-control-sm" id="fileupload">
                        </div>
                        <div class="col-lg">
                            <div id="dvPreview" class="avatar avatar-xxl">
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
</div>
<!--Edit Customer Modal -->
<div class="modal fade bd-example-modal-lg" id="editcustomerModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Customer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-danger">Field names with * are mandatory</p>
                <form method="POST" id="edit_customer_form">
                    @csrf
                    <input type="hidden" name="cust_id" id="cust_id">
                    <input type="hidden" name="customer_image" id="customer_image">
                    <div class="row">
                        <div class="col-lg">
                            <label for="emp_name">Customer Name&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="cust_name" id="cust_name" class="form-control form-control-sm"
                                placeholder="Customer Name" required>
                        </div>
                        <div class="col-lg">
                            <label for="email">Father Name &nbsp;</label>
                            <input type="text" name="fathername" id="fathername" class="form-control form-control-sm"
                                placeholder="Father Name">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="email">E-mail</label>
                            <input type="email" name="email" id="email" class="form-control form-control-sm"
                                placeholder="E-mail">
                        </div>
                        <div class="col-lg">
                            <label for="contact">Customer Contact&nbsp;<strong class="text-danger">*</strong></label>
                            <input type="tel" name="contact" id="contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="">
                            <label for="emp_name">Contact Person One </label>
                            <input type="text" name="contact_person_one" id="edit_contact_person_one"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-lg">
                            <label for="contact">Contact#&nbsp;</label>
                            <input type="tel" name="sec_contact" id="edit_sec_contact" max="11" pattern="^\d{4}-\d{7}$"
                                data-inputmask="'mask': '0399-9999999'" class="form-control form-control-sm"
                                placeholder="Contact">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg" id="">
                            <label for="emp_name">Contact Person Two </label>
                            <input type="text" name="contact_person_two" id="edit_contact_person_two"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-lg">
                            <label for="contact">Contact#&nbsp;</label>
                            <input type="tel" name="third_contact" id="edit_third_contact" max="11"
                                pattern="^\d{4}-\d{7}$" data-inputmask="'mask': '0399-9999999'"
                                class="form-control form-control-sm" placeholder="Contact">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="phone">CNIC</label>
                            <input type="text" name="cnic" id="cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                class="form-control form-control-sm" placeholder="CNIC">
                        </div>
                        <div class="col-lg">
                            <label for="phone">Address &nbsp;<strong class="text-danger">*</strong></label>
                            <input type="text" name="address" id="address" class="form-control form-control-sm"
                                placeholder="Address" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="squareSelect">Customer Type</label>
                            <div class="form-group d-flex">
                                <select class="form-control form-control-sm search-dropdown" style="width:100%"
                                    id="edittypecombobox" name="cust_type">
                                    <!-- ajax rendering -->
                                </select>
                                <a href="" id="addtype" data-toggle="modal" data-target="#addtypeModal"
                                    class="mx-1 btn btn-sm btn-success btn-link fa fa-plus"></a>
                            </div>
                        </div>
                        <div class="col-lg">
                            <label for="squareSelect">Customer Area</label>
                            <div class="form-group d-flex">
                                <select class="form-control form-control-sm search-dropdown" style="width:100%"
                                    id="editareacombobox" name="cust_area">
                                    <!-- ajax rendering -->
                                </select>
                                <a href="" id="addarea" data-toggle="modal" data-target="#addareaModal"
                                    class="mx-1 btn btn-sm btn-success btn-link fa fa-plus"></a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg">
                            <label for="avatar">Customer Image</label>
                            <input type="file" name="cust_image" class="form-control form-control-sm"
                                id="fileeditupload">
                        </div>
                        <div class="col-lg">
                            <div id="dveditPreview" class="avatar avatar-xxl">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-success" id="edit_customer_btn">Update
                            Customer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- show modal -->
<div class="modal fade" id="showcustmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Customer's Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Customer Name</th>
                        <td id="show_cust_name"></td>
                        <th>Father Name</th>
                        <td id="show_fathername"></td>
                    </tr>
                    <tr>
                        <th>E-mail</th>
                        <td id="show_email"></td>
                        <th>Customer Contact</th>
                        <td id="show_contact"></td>
                    </tr>
                    <tr>
                        <th>Contact Person One</th>
                        <td id="contact_person_one"></td>
                        <th>Contact#</th>
                        <td id="show_sec_contact"></td>
                    </tr>
                    <tr>
                        <th>Contact Person Two</th>
                        <td id="contact_person_two"></td>
                        <th>Contact#</th>
                        <td id="show_third_contact"></td>
                    </tr>
                    <tr>
                        <th>CNIC</th>
                        <td id="show_cnic"></td>
                        <th>Address</th>
                        <td id="show_address"></td>
                    </tr>
                    <tr>
                        <th>Customer Area</th>
                        <td id="show_editareacombobox"></td>
                        <th>Customer Type</th>
                        <td id="show_edittypecombobox">
                        </td>
                    </tr>
                    <tr>
                        <th>Customer Picture</th>
                        <td id="show_cust_image">
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<!--Add Area Modal -->
<div class="modal fade bd-example-modal-lg" id="addareaModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="area_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="areamodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Area</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset_form();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <p class="small text-danger">Mandatory fields are labled with *</p>
                <form method="POST" id="add_area_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg" id="cat_area_div">
                            <label for="fname">Area Name &nbsp;<span class="text-danger">*</span></label>
                            <input type="text" id="add_area_name" name="area_name" class="form-control form-control-sm"
                                placeholder="Area Name" required id="area_name">
                            <small id="area_name_message" class="form-text text-danger"></small>
                        </div>
                    </div>
            </div>
            <div class="modal-footer" id="areamodal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal"
                    onclick="reset_form();">Close</button>
                <button type="submit" class="btn btn-sm btn-primary" id="add_area_btn">Add Area</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!--Add Type Modal -->
<div class="modal fade bd-example-modal-lg" id="addtypeModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="type_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header" id="typemodal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Type</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="reset_form1();">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small">Make sure you fill them all</p>
                <form method="POST" id="add_type_form">
                    @csrf
                    <div class="row">
                        <div class="col-lg">
                            <label for="fname">Type</label>
                            <input type="text" id="add_type_name" name="type_name" class="form-control form-control-sm"
                                placeholder="Type" required>
                            <small id="type_name_message" class="form-text text-danger"></small>
                        </div>
                    </div>
            </div>
            <div class="modal-footer" id="typemodal-footer">
                <button type="submit" class="btn btn-sm btn-primary" id="add_type_btn">Add Type</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
$('#customer_name').focus();
$(document).ready(function() {
    //add Customers
    $('#add_customer_form').submit(function(e) {
        clearerrormessage();
        let unq_cnic = true;
        let unq_contact = true;
        let unq_mail = true;
        let unq_cust = true;
        e.preventDefault();
        const cd = new FormData(this);
        if (!uniquecontact($('#cust_contact').val())) {
            $('#cust_contact_message').html('This contact already exists in the record')
            unq_contact = false;
        }
        if ($('#cust_email').val()) {
            if (!uniquemail($('#cust_email').val())) {
                $('#cust_email_message').html('This email already exists in the record')
                unq_mail = false;
            }
        }
        if ($('#cust_cnic').val()) {
            if (!uniquecnic($('#cust_cnic').val())) {
                $('#cust_cnic_message').html('This cnic already exists in the record')
                unq_cnic = false;
            }
        }
        if (unq_cust && unq_mail && unq_contact && unq_cnic) {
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
                        $('#areacombobox').val('');
                        $('#typecombobox').val('');
                        fetchallcustomers();
                        $('#add_customer_btn').text('Add Customer');
                        $("#add_customer_btn").prop('disabled', false);
                        clearerrormessage();
                        $('#add_customer_form')[0].reset();
                        $('#dvPreview').html("");
                        $('#addcustomerModal').modal('hide');
                    }
                }
            })
        }
    })
});
//  area
$("#addareaModal").on('shown.bs.modal', function() {
    $("#addcustomerModal").css({
        opacity: 0.3
    });
    $("#editcustomerModal").css({
        opacity: 0.3
    });
    $('#addcustomerModal').css('z-index', 1039);
    $('#editcustomerModal').css('z-index', 1039);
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
    $('#editcustomerModal').css('z-index', 1041);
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
    $('#editcustomerModal').css('z-index', 1039);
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
    $('#editcustomerModal').css('z-index', 1041);
    $('#typemodal-footer').removeClass('bg-grey2');
    $('#typemodal-header').removeClass('bg-grey2');
    $('#type_modal').addClass('modal-lg');
    $('#type_modal').removeClass('modal-dialog-centered');
});
//modal open sound
$(document).on('click', '#addcustomer', function(e) {
    $('#modelopen').trigger('play')
});
// fetchemployees
fetchallcustomers();
fillareadd();
filltypeadd();

function fetchallcustomers() {
    $.ajax({
        url: "{{route('fetchcustomersdata')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_customers').html(res);
            $('#example1').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
//area dropdown fill
function fillareadd() {
    $.ajax({
        url: "{{route('fetchareadata')}}",
        method: 'get',
        success: function(res) {
            output = '<option value="">--Please select Customer area--</option>';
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

//edit area dropdown fill
function fillareaedit(addid) {
    $.ajax({
        url: "{{route('fetchareadata')}}",
        method: 'get',
        success: function(res) {
            output = '<option value="">--Please select Customer Area--</option>';
            for (i = 0; i < res.length; i++) {
                if (res[i].id === addid) {
                    output += '<option value="' + res[i].id + '" selected>' + res[i].area + '</option>';
                } else {
                    output += '<option value="' + res[i].id + '">' + res[i].area + '</option>';
                }
            }
            $('#editareacombobox').html(output);
        }
    })
}

//edit type dropdown fill
function filltypeedit(ddid) {
    $.ajax({
        url: "{{route('fetchtypedata')}}",
        method: 'get',
        success: function(res) {
            output = '<option value="">--Please select Customer type--</option>';
            for (i = 0; i < res.length; i++) {
                if (res[i].id === ddid) {
                    output += '<option value="' + res[i].id + '" selected>' + res[i].type + '</option>';
                } else {
                    output += '<option value="' + res[i].id + '">' + res[i].type + '</option>';
                }
            }
            $('#edittypecombobox').html(output);
        }

    })
}
//edit Customers
$(document).on('click', '.editcustomericon', function(e) {
    $('#modelopen').trigger('play')
    e.preventDefault();
    let custid = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('editcustomer')}}",
        data: {
            id: custid,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#cust_name").val(res.cust_name);
            $("#fathername").val(res.fathername);
            $("#address").val(res.address);
            $("#contact").val(res.contact);
            $("#edit_contact_person_one").val(res.contact_person_one);
            $("#edit_contact_person_two").val(res.contact_person_two);
            $("#edit_sec_contact").val(res.sec_contact);
            $("#edit_third_contact").val(res.third_contact);
            $("#cnic").val(res.cnic);
            $("#email").val(res.email);
            filltypeedit(res.type_id);
            fillareaedit(res.area_id);
            if (res.cust_image) {
                $("#dveditPreview").html(`<a href="#" class="text-danger m-2 fa fa-times float-right remove_cust_img" id="${res.id}"></a><br><img src="storage/images/cust_supplier_images/${res.cust_image}" 
            class="avatar-img rounded mb-2"/>`);
            } else {
                $("#dveditPreview").html(`<img src="{{asset('user.webp')}}" 
            class="avatar-img rounded mb-2 "/>`);
            }
            $('#cust_id').val(res.id);
            $('#customer_image').val(res.cust_image);

        }
    });
})
//delete employee
$(document).on('click', '.deletecustomericon', function(e) {
    e.preventDefault();
    $('#warningsound').trigger('play');
    let custid = $(this).attr('id');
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
                url: "{{route('customerdelete')}}",
                data: {
                    id: custid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Customer Record has been deleted successfully.',
                            'success'
                        )
                        fetchallcustomers();
                    }
                }

            })
        }
    })
})

//update customers data
$('#edit_customer_form').submit(function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    $('#edit_customer_btn').text('Update');
    $("#edit_customer_btn").prop('disabled', false);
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
        url: "{{route('updatecustomer')}}",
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
                $('#successsound').trigger('play')
                swal(
                    'Updated!',
                    'Customer record has been Updated successfully',
                    'success'
                )
                fetchallcustomers();
                $('#edit_customer_btn').text('Update Customer');
                $("#edit_customer_btn").prop('disabled', false);
                $('#dveditPreview').html("");
                $('#editcustomerModal').modal('hide');
                location.reload();
            } else if (res.status === 202) {
                swal(
                    'Warning!',
                    'Contact number already exist!',
                    'warning'
                )
            } else if (res.status === 203) {
                swal(
                    'Warning!',
                    'CNIC number already exist!',
                    'warning'
                )
            } else if (res.status === 204) {
                swal(
                    'Warning!',
                    'Email already exist!',
                    'warning'
                )
            }
        }
    })
})

//function clearerrormessage
function clearerrormessage() {
    $('#cust_cnic_message').html('')
    $('#cust_contact_message').html('')
    $('#cust_email_message').html('')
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
                $('#fileupload').val('');
                alert("This browser does not support FileReader.");
                $('#dvPreview').html('');

            }
        } else {
            alert("Please upload a valid image format.");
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
            }
        } else {
            alert("Please upload a valid image file.");
            $("#fileeditupload").val('');
            $('#dveditPreview').html('');

        }
    });
});
//add area
$('#add_area_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $.ajax({
        method: 'post',
        url: 'uniquearea',
        data: {
            area: $('#add_area_name').val(),
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            if (res.status == 1) {
                $('#add_area_btn').text('Adding...');
                $("#add_area_btn").prop('disabled', true);
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt
                                    .total) * 100);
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
                            $('#area_name_message').html("")
                            $('#addareaModal').modal('hide');
                        }

                    }
                })
            } else {
                $('#area_name_message').html("This area already exists in record")
            }
        }
    })
})

//add Type
$('#add_type_form').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    if (uniquetype($('#add_type_name').val())) {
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
                        'Type has been added successfully',
                        'success'
                    )
                    filltypeadd();
                    $('#add_type_btn').text('Add Type');
                    $("#add_type_btn").prop('disabled', false);
                    $('#type_name_message').html('')
                    $('#add_type_form')[0].reset();
                    $('#addtypeModal').modal('hide');
                }
            }
        })
    } else {
        $('#type_name_message').html('This type already exists')
    }
})

function uniquetype(unique_type) {
    var unique;
    $.ajax({
        method: 'post',
        url: 'uniquetype',
        async: false,
        data: {
            type: unique_type,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            if (res.status == 'unique') {
                unique = JSON.parse(true)
            } else if (res.status == 'non-unique') {
                unique = JSON.parse(false)
            }
        }
    });
    return unique;
}

//remove imge
$(document).on('click', '.remove_cust_img', function(e) {
    e.preventDefault();
    let id = $(this).attr('id');
    swal({
        icon: "info",
        title: 'Are you sure?',
        text: "Image will be permanently deleted.",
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
                url: 'remove_cut_img',
                method: 'post',
                data: {
                    id: id,
                    _token: '{{csrf_token()}}',
                },
                success: function(res) {
                    if (res.status == 200) {
                        swal(
                            'Success!',
                            'Image has been removed successfully',
                            'success'
                        )
                        fetchallcustomers();
                        $('#dveditPreview').html("");
                        $('#editcustomerModal').modal('hide');
                    }
                }
            })
        }
    })
})
/* Show data  */
$(document).on('click', '.showIcon', function(e) {
    e.preventDefault();
    let cust_id = $(this).attr('id');
    $.ajax({
        method: 'get',
        url: "{{route('show')}}",
        data: {
            id: cust_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $("#show_cust_name").html(res.cust.cust_name);
            $("#show_fathername").html(res.cust.fathername);
            $("#show_email").html(res.cust.email);
            $("#show_contact").html(res.cust.contact);
            $("#contact_person_one").html(res.cust.contact_person_one);
            $("#contact_person_two").html(res.cust.contact_person_two);
            $("#show_sec_contact").html(res.cust.sec_contact);
            $("#show_third_contact").html(res.cust.third_contact);
            $("#show_cnic").html(res.cust.cnic);
            $("#show_address").html(res.cust.address);
            $("#show_editareacombobox").html(res.area.area);
            $("#show_edittypecombobox").html(res.type.type);
            $("#show_cust_image").html(`<img src="storage/images/cust_supplier_images/${res.cust.cust_image}"
            class="rounded" width="100px" height="100px"/>`);

        }
    });
});

function reset() {
    $("#add_customer_form")[0].reset();
    $("#cust_name_message").html('');
    $("#dvPreview").html('');
    $("#cust_email_message").html('');
    $("#cust_cnic_message").html('');
    $("#cust_contact_message").html('');
}

function reset_form() {
    $("#add_area_form")[0].reset();
    $("#area_name_message").html('');
}

function reset_form1() {
    $("#add_type_form")[0].reset();
    $("#type_name_message").html('');
}
</script>
@endsection