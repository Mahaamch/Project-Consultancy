@php
use App\Models\ClientDetails;
$rpt_data=ClientDetails::latest('id')->first();
@endphp
@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Single User Sales</h4>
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
                    <a href="#">Single User Sales</a>
                </li>
            </ul>
        </div>
        <div class="container-fluid ">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card card-body card-outline border-left border-right border-bottom"
                        style="border-top: 3px solid #00BFFF">
                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <label class="form-radio-label">
                                            <input class="form-radio-input" type="radio" id="single_sale" value="sale"
                                                name="supplieraccount" checked>
                                            <span class="form-radio-sign">Sale Report</span>
                                        </label>&nbsp; &nbsp;
                                        <label class="form-radio-label">
                                            <input class="form-radio-input" type="radio" name="supplieraccount"
                                                id="single_sale_detail" value="sale_detail">
                                            <span class="form-radio-sign">Detailed Sale Report</span>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <label for=""><b> User:</b></label>
                                        <select name="firstfilter" class="tcal form-control form-control-sm select2bs4"
                                            id="single_sale_user_id">
                                            <!-- rendering -->
                                            @foreach($users as $data)
                                            <option value="{{$data->id}}">{{$data->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">

                                    <div class="col-md-4">
                                        <label for="dtp-form"><b>From :</b></label>
                                        <input type="date" name="dtp-from" id="single_sale_dtp_from"
                                            class="form-control form-control-sm" onchange="daterange()">
                                    </div>
                                    <div class="col-md-3"></div>
                                    <div class="col-md-4">
                                        <label for="dtp-to"><b>To :</b></label>
                                        <input type="date" name="dtp-to" id="single_sale_dtp_to"
                                            class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-1"></div>
                                    <div class="col-md-4">
                                        <label for="dtp-form"><b>Category :</b></label>
                                        <select class="form-control form-control-sm" disabled="disabled"
                                            id="single_category">
                                            <option value="">Select Category</option>
                                            @foreach($category as $list)
                                            <option value="{{$list->id}}">{{$list->cat_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3"></div>
                                    <div class="col-md-4">
                                        <label for="dtp-form"><b>Product :</b></label>
                                        <select class="form-control form-control-sm select2bs4" disabled="disabled"
                                            id="single_product">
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
                                <button class="btn btn-primary btn-sm mt-2" id="print_sngl_user_sale_report">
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
<!-- report modal -->
<div class="modal fade bd-example-modal-lg" id="reportmodal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 90%;overflow-x: auto;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title modal_name" id="exampleModalLabel">Report</h5>
                <a class="btn btn-light text-capitalize border-0" onclick="printDiv();" id="" data-mdb-ripple-color="dark"><i
                        class="fas fa-print text-primary"></i> Print
                </a>
            </div>
            <div class="modal-body">
                <div id="printreport">
                    <!-- rendring -->
                    <center class="mt-3" id="header">
                        <h3 style="color: black; font-size: 24px;"><strong>{{$rpt_data->Bus_Name ?? 'Technic Mentors'}}</strong></h3>
                        <h5 style="color: black; font-size: 24px;">{{$rpt_data->Bus_Address ?? 'Mumtaz Market Gujranwala'}}</h5>
                    </center>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            <div class="panel panel-default">
                                <div class="panel-heading d-flex">
                                    <h3 class="panel-title mx-auto" style="color: black; font-size: 22px;"><strong><u
                                                id="rpt_name">Report
                                                Name</u></strong></h3>
                                </div>
                                <div class="d-flex">
                                    <p><strong id="rpt_param"></strong></p>
                                    <p class="ml-auto">
                                        <strong id="rpt_from" class="mx-3"></strong>
                                        <strong id="rpt_to" class="mx-3"></strong>
                                    </p>
                                </div>
                                <div class="panel-body mt--3">
                                    <div class="table-responsive" id="rpt_body">

                                    </div>
                                </div>
                                <div id="rpt_footer" class="my-4 d-flex">
                                    <!-- //rendring footer info  -->
                                </div>
                                <div class="col-md-6 ml-auto mr-auto text-center mb-4" id="bus_msg">

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
               <!--  <div class="endpage">
                   <center id="endpage">

                   </center>
                </div> -->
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
$(document).ready(function() {
    var today = new Date();
    //date picker
    document.getElementById("single_sale_dtp_from").value = today.getFullYear() + '-' + ('0' + (today
        .getMonth() + 1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
    document.getElementById("single_sale_dtp_to").value = today.getFullYear() + '-' + ('0' + (today.getMonth() +
        1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
    var x = document.getElementById("single_sale_dtp_from").value;
    document.getElementById("single_sale_dtp_to").min = x;
})

function daterange() {
    var x = document.getElementById("single_sale_dtp_from").value;
    document.getElementById("single_sale_dtp_to").min = x;
    //document.getElementById("dtp-to").value=x;
}
//Enabled DD
// Get the radio button and the two dropdowns
const saleDetailRadio = document.querySelector('input[id="single_sale_detail"]');
const sale = document.querySelector('input[id="single_sale"]');
const categoryDropdown = document.querySelector('#single_category');
const productDropdown = document.querySelector('#single_product');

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
//searchable dropdown
$(document).ready(function() {
    $('#single_category').select2();
});
$(document).ready(function() {
    $('#single_product').select2();
});
$('#print_sngl_user_sale_report').on('click',function(e){

e.preventDefault();
route_url="fetchsinglesales";
var from=$('#single_sale_dtp_from').val();
var to=$('#single_sale_dtp_to').val();
var user=$("#single_sale_user_id").val();
var category=$("#single_category").val();
var product=$("#single_product").val();
var user_name=$("#single_sale_user_id option:selected").text();

if($("#single_sale_detail:checked").val()) 
{
    route_url='fetchsinglesaledetails';
}

$.ajax
({
    url:route_url,
    method:'post',
    data:
    {
        from:from,
        to:to,
        user:user,
        category:category,
        product:product,
        _token:$('meta[name="csrf-token"]').attr('content'),
    },
    success:function(res)
    {
        $('#rpt_body').html(res.output);
        $('#rpt_param').html(`<strong style="color: black; font-size: 21px;">User : &nbsp;${user_name}</strong>`);
        $('#rpt_from').html(`<strong style="color: black; font-size: 21px;">From : &nbsp;${moment(from).format('DD-MMM-YYYY')}</strong>`);
        $('#rpt_to').html(`<strong style="color: black; font-size: 21px;">To : &nbsp;${moment(to).format('DD-MMM-YYYY')}</strong>`);
        $('#rpt_name').html(res.rpt_name);
        $('#rpt_footer').html(`
        <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
        <strong class="text-right" style="color: black; margin-left:48%">${res.rpt_footer}</strong>
        `);
        $('#reportmodal').modal('show');
    }
})
})
function printDiv() {
    // Add class to the container element to include header and footer
    

    const printWidth = 1400; // 2 inches  96 DPI
    const printHeight = 900; // 1 inch  96 DPI
    const printCss = `
    @page {
      size: ${printWidth}px ${printHeight}px;
      margin-top: 0.3in; / Add margin here /
    }
    body {
        font-size: 24px; /* Add your desired font size here */
      }
      .header {
      position: fixed;
      top: 0;
      width: 100%;
      text-align: center;
      font-size: 16px;
    }
  `;
    const printContents = document.getElementById("printreport").outerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = '<div>' + printContents + '</div>'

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