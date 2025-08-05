@php
use App\Models\ClientDetails;
$rpt_data=ClientDetails::latest('id')->first();
@endphp
@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Trade Report</h4>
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
                    <a href="#">Trade Report</a>
                </li>
            </ul>
        </div>
        <div class="container-fluid ">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card card-body card-outline border-left border-right border-bottom"
                        style="border-top: 3px solid #6E11B0">
                        <div class="card-body">
                            <div class="row">
                                    <div class="col-md-4">
                                        <label for="dtp-form"><b>From :</b></label>
                                        <input type="date" name="dtp-from" id="trade_dtp_from"
                                            class="form-control form-control-sm" value="{{$mytime}}">
                                    </div>
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <div class="ml-auto">
                                            <label for="dtp-to"><b>To :</b></label>
                                            <input type="date" value="{{$mytime1}}" name="dtp-to" id="trade_dtp_to"
                                                class="form-control form-control-sm">
                                 
                                    </div>
                                </div>
                            </div>
                            <center>
                                <button class="btn btn-primary btn-sm mt-4" id="print_trade_report">
                                    <i class="fa fa-file" aria-hidden="true"></i>&nbsp;
                                    Load Report
                                </button>
                            </center>
                        </div>
                    </div><!-- /.card -->
                </div>
            </div>
            <!-- /.row -->
        </div>
    </div>
</div>

@endsection
@section('Scripts')
<script>
    $(document).on('click','#printrptbtn',function(){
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
      font-size: 14px;
    }
    
    .page-break {
      page-break-before: always;
    }
    `;

    /* .endpage {
      position: fixed;
      bottom: -45%;
      width: 100%;
      text-align: center;
      margin-left:20%;
    }
    .endpage::after {
      content: "Software Developed with love by Technic Mentors | 0300-4900046";
      color: black;
      
    }
    .with-header-endpage {
      width: 100%;
    } */

    const printContents = document.getElementById("printreport").outerHTML;
   /*  const endpage = document.getElementById("endpage").outerHTML; */
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = '<div>' + printContents + '</div>' /* + '<div class="endpage">' +'<center>' + endpage+'</center>' + '</div>' */

    const printStyleElement = document.createElement("style");
    printStyleElement.type = "text/css";
    printStyleElement.appendChild(document.createTextNode(printCss));
    document.head.appendChild(printStyleElement);

    // Calculate the number of records per page (adjust as needed)
    const recordsPerPage = 43;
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