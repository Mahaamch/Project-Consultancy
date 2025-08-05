@php
use App\Models\TblBusinessDetails;
$rpt_data=TblBusinessDetails::latest('id')->first();
@endphp
@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Customer Payables</h4>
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
                    <a href="#">Customer Payables</a>
                </li>
            </ul>
        </div>
        <div class="container-fluid ">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card card-body card-outline border-right border-bottom"
                        style="border-top: 3px solid #00BFFF">
                        <div class="card-body">
                            <div>
                                <div class="col-xl-12 mb-2">
                                    <b class="mb-2"> Customer : </b><br>
                                    <select name="firstfilter" class="tcal form-control form-control-sm search-dropdown"
                                        style="width:100%" id="cust_pay" disabled>
                                        <option value="">Please Select Customer</option>
                                        @foreach($cust as $data)
                                        <option value="{{$data->id}}">{{$data->cust_name}} s/o {{$data->fathername}} | {{$data->area ?? 'NILL'}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-xl-12 mb-2">
                                    <b class="mb-2"> Area : </b><br>
                                    <select name="firstfilter" class="tcal form-control form-control-sm search-dropdown"
                                        style="width:100%" id="area_id">
                                        <!-- rendering -->
                                        <option value="">Please Select</option>
                                        @foreach($areas as $data)
                                        <option value="{{$data->id}}">{{$data->area}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <hr>
                                <div class="col-xl-12 mb-2">
                                    <label class="form-radio-label">
                                        <input class="form-radio-input" type="radio" id="all_pay" value="all_pay"
                                            name="supplieraccount" checked>
                                        <span class="form-radio-sign">All Customer Payabels</span>
                                    </label>
                                    <br>
                                    <label class="form-radio-label">
                                        <input class="form-radio-input" type="radio" name="supplieraccount"
                                            id="sngl_pay" value="sngl_pay">
                                        <span class="form-radio-sign">Single Customer Payables</span>
                                    </label>
                                </div>
                                <hr>
                            </div>
                            <center>
                                <button class="btn btn-primary btn-sm mt-2" id="print_cust_pay">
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
<div class="modal fade bd-example-modal-lg" id="reportmodalpay" tabindex="-1" role="dialog" data-backdrop="static"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 90%;overflow-x: auto;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title modal_name" id="exampleModalLabel">Report</h5>
                <a class="btn btn-light text-capitalize border-0" id="printrptbtn" data-mdb-ripple-color="dark"><i
                        class="fas fa-print text-primary"></i> Print
                </a>
            </div>
            <div class="modal-body">
                <div id="printreport">
                    <!-- rendring -->
                    <center class="mt-3" id="header">
                        <h3 style="color: black; font-size: 38px;">
                            <strong>{{$rpt_data->Bus_Name ?? 'Technic Mentors'}}</strong></h3>
                        <h5 style="color: black; font-size: 22px;">
                            {{$rpt_data->Bus_Address ?? 'Mumtaz Market Gujranwala'}}</h4>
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
                                <!--  <div class="endpage">
                                    <center id="endpage">
                                    </center>
                                </div> -->
                            </div>
                        </div>
                    </div>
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
$(document).ready(function() {
    //fetching and conditions 
    $("input[type='radio']").change(function() {
        if ($(this).val() == "all_pay") {
            $("#cust_pay").prop('disabled', true);
            $("#area_id").prop('disabled', false);
            $("#cust_pay").val('').trigger('change');
        } else {
            $("#cust_pay").prop('disabled', false);
            $("#area_id").prop('disabled', true);
            $("#area_id").val('').trigger('change');
        }
    });
})
$('#print_cust_pay').on('click', function(e) {

    e.preventDefault();
    route_url = "fetchallpayables";
    var cust = null;
    var area = null;
    var cust_name = $("#cust_pay option:selected").text();
    var area_name = $("#area_id option:selected").text();

    if ($("#sngl_pay:checked").val()) {
        route_url = 'singlepayable';
        cust = $("#cust_pay").val();
        area = null;
    } else {
        area = $("#area_id").val();
    }

    $.ajax({
        url: route_url,
        method: 'post',
        data: {
            cust_id: cust,
            area_id: area,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(res) {
            $('#rpt_body').html(res.output);
            if (cust) {
                $('#rpt_param').html(
                    `<strong style="color: black; font-size:22px;">Customer : &nbsp;${cust_name}</strong>`
                    );
            } else if (area) {
                $('#rpt_param').html(
                    `<strong style="color: black; font-size:22px;">Area : &nbsp;${area_name}</strong>`
                    );
            } else {
                $('#rpt_param').html("");
            }
            $('#rpt_name').html(res.rpt_name);
            if (route_url === "fetchallpayables") {
                $('#rpt_footer').html(`
                <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
                <strong class="text-right" style="color: black; margin-left:48%;">${res.rpt_footer}</strong>`);
            } 
            else 
            {
                $('#rpt_footer').html('');
            }
            $('#reportmodalpay').modal('show');
        }
    })
})
$(document).on('click', '#printrptbtn', function() {
    const printCss = `
    @page {
      size: A4;
      margin: 0.6in;
    }
    body {
      font-size: 22px; 
    }
    
    .header2 {
      position: fixed;
      top: 0;
      width: 100%;
      text-align: center;
      font-size: 22px;
    }
    
    .page-break {
      page-break-before: always;
    }
    `;


    const printContents = document.getElementById("printreport").outerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = '<div>' + printContents + '</div>'
    endpage + '</center>' + '</div>'

    const printStyleElement = document.createElement("style");
    printStyleElement.type = "text/css";
    printStyleElement.appendChild(document.createTextNode(printCss));
    document.head.appendChild(printStyleElement);

    const recordsPerPage = 37;
    const recordElements = $('.record');

    for (let i = recordsPerPage; i < recordElements.length; i += recordsPerPage) {
        recordElements[i - 1].classList.add('page-break');
    }

    window.print();
    location.reload();

    window.onafterprint = function() {
        document.body.innerHTML = originalContents;
        document.head.removeChild(printStyleElement);
    };
})
/* function printDiv() {
  
    

    const printWidth = 1500; 
    const printHeight = 900; 
    const printCss = `
    @page {
      size: ${printWidth}px ${printHeight}px;
      margin-top: 0.3in;
    }
    body {
        font-size: 22px;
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
} */
</script>
@endsection