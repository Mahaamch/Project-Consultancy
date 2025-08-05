@php
use App\Models\TblBusinessDetails;
$rpt_data=TblBusinessDetails::latest('id')->first();
@endphp
@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Customer Area Report</h4>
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
                    <a href="#">Customer Area Report</a>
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
                                    <b class="mb-2"> Customer Area : </b><br>
                                    <select name="firstfilter" class="tcal form-control form-control-sm search-dropdown"
                                        style="width:100%" id="cust_area">
                                        <option value="">Please Select Area</option>
                                        @foreach($area as $data)
                                        <option value="{{$data->id}}">{{$data->area}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- <hr>
                                <div class="col-xl-12 mb-2">
                                    <label class="form-radio-label">
                                        <input class="form-radio-input" type="radio" id="all_bal" value="all_bal" name="supplieraccount" checked>
                                        <span class="form-radio-sign">All Customer Balance</span>
                                    </label>
                                    <br>
                                    <label class="form-radio-label">
                                        <input class="form-radio-input" type="radio" name="supplieraccount" id="sngl_bal" value="sngl_bal">
                                        <span class="form-radio-sign">Single Customer Balance</span>
                                    </label>
                                </div>
                                <hr> -->
                            </div>

                            <center>
                                <button class="btn btn-primary btn-sm mt-2" id="print_cust_area_report">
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

@endsection
@section('Scripts')
<script>
$(document).on('click', '#printrptbtn', function() {
    /*  $('#printreport').printThis(); */
    const printCss = `
    @page {
      size: A4;
      margin: 0.6in;
    }
    
    
    .header {
      position: fixed;
      top: 0;
      width: 100%;
      text-align: center;
      font-size: 16px;
    }
   
    .page-break {
      page-break-before: always;
    }
    `;

/*  .endpage {
      position: fixed;
      bottom: -40%;
      width: 100%;
      text-align: center;
      margin-left:20%;
    }
    .endpage::after {
      content: "Software Developed with love by Technic Mentors | +923 111 122 144";
      color: black;
    font-size: 14px;
    } 
    .with-header-endpage {
      width: 100%;
    }*/

    const printContents = document.getElementById("printreport").outerHTML;
    /* const endpage = document.getElementById("endpage").outerHTML; */
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = '<div>' + printContents + '</div>' /* + '<div class="endpage">' + '<center>' +
        endpage + '</center>' + '</div>' */

    const printStyleElement = document.createElement("style");
    printStyleElement.type = "text/css";
    printStyleElement.appendChild(document.createTextNode(printCss));
    document.head.appendChild(printStyleElement);

    // Calculate the number of records per page (adjust as needed)
    const recordsPerPage = 44;
    const recordElements = $('.record'); // Assuming each record has a class 'record'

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
</script>
@endsection