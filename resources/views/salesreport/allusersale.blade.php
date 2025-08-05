@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">All User Sales</h4>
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
                    <a href="#">All User Sales</a>
                </li>
            </ul>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card card-body card-outline border-left border-right border-bottom"
                        style="border-top: 3px solid #00BFFF">
                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="col-md-9">
                                        <label class="form-radio-label">
                                            <input class="form-radio-input" type="radio" id="sale" value="sale"
                                                name="supplieraccount" checked>
                                            <span class="form-radio-sign">Sale Report</span>
                                        </label>&nbsp; &nbsp;
                                        <label class="form-radio-label">
                                            <input class="form-radio-input" type="radio" name="supplieraccount"
                                                id="sale_detail" value="sale_detail">
                                            <span class="form-radio-sign">Detailed Sale Report</span>
                                        </label>
                                    </div>
                                    <div class="col-md-3"></div>

                                    <div class="col-md-4">
                                        <label for="dtp-form"><b>From :</b></label>
                                        <input type="date" name="dtp-from" id="sale_dtp_from"
                                            class="form-control form-control-sm" onchange="daterange()">
                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4">
                                        <label for="dtp-to"><b>To :</b></label>
                                        <input type="date" name="dtp-to" id="sale_dtp_to"
                                            class="form-control form-control-sm">
                                    </div><div class="col-md-2"></div>
                                    <div class="col-md-4">
                                        <label for="dtp-form"><b>Category :</b></label>
                                        <select class="form-control form-control-sm select2bs4" disabled="disabled" id="category">
                                            <option value="">Select Category</option>
                                            @foreach($category as $list)
                                            <option value="{{$list->id}}">{{$list->cat_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-4">
                                        <label for="dtp-form"><b>Product :</b></label>
                                        <select class="form-control form-control-sm select2bs4" disabled="disabled" id="product">
                                            <option value="">Select Product</option>
                                            @foreach($products as $list)
                                            <option value="{{$list->id}}">{{$list->product_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <hr>
                            </div>
                            <center>
                                <button class="btn btn-primary btn-sm mt-2" id="print_all_user_sale_report">
                                    <i class="fa fa-file" aria-hidden="true"></i>&nbsp;
                                    Load Report
                                </button>
                            </center>
                        </div>
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.row -->
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
//Dynamic DD
/* $(document).ready(function () {
    $('#category').on('change', function () {
        var idCategory = this.value;
        $("#product").html('');
        $.ajax({
            url: "{{url('categorywiseproducts')}}",
            type: "POST",
            data: {
                cat_id: idCategory,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                $('#product').html('<option value="">Select Product</option>');
                $.each(result.products, function (key, value) {
                    $("#product").append('<option value="' + value
                        .id + '">' + value.product_name + '</option>');
                });
            }
        });
    });
    
}); */
//-------------------
$(document).ready(function() {
    var today = new Date();
    //date picker
    document.getElementById("sale_dtp_from").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1))
        .slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
    document.getElementById("sale_dtp_to").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1))
        .slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
    var x = document.getElementById("sale_dtp_from").value;
    document.getElementById("sale_dtp_to").min = x;
})

function daterange() {
    var x = document.getElementById("sale_dtp_from").value;
    document.getElementById("sale_dtp_to").min = x;
    //document.getElementById("dtp-to").value=x;
}
//Enabled DD
// Get the radio button and the two dropdowns
const saleDetailRadio = document.querySelector('input[id="sale_detail"]');
const sale = document.querySelector('input[id="sale"]');
const categoryDropdown = document.querySelector('#category');
const productDropdown = document.querySelector('#product');

// Add an event listener to the radio button
saleDetailRadio.addEventListener('change', function() {
    // If the radio button is checked
    if (this.checked) {
        // Enable the two dropdowns
        categoryDropdown.disabled = false;
        productDropdown.disabled = false;
    } else {
        // Otherwise, disable the two dropdowns
        categoryDropdown.disabled = true;
        productDropdown.disabled = true;
    }
});
// Not Add an event listener to the radio button
sale.addEventListener('change', function() {
    // If the radio button is checked
    if (this.checked) {
        // Enable the two dropdowns
        categoryDropdown.disabled = true;
        productDropdown.disabled = true;
    } else {
        // Otherwise, disable the two dropdowns
        categoryDropdown.disabled = false;
        productDropdown.disabled = false;
    }
});
$(document).ready(function() {
    $('#category').select2();
});
$(document).ready(function() {
    $('#product').select2();
});
</script>
@endsection