@php
use App\Models\ClientDetails;
$rpt_data=ClientDetails::latest('id')->first();
@endphp
@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">All Orders Details</h4>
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
                    <a href="#">All Orders Details</a>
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




                                    <div class="col-md-6">
                                        <label for="dtp-form"><b>From :</b></label>
                                        <input type="date" name="dtp-from" id="order_date_from"
                                            class="form-control form-control-sm" value="{{$mytime}}">
                                    </div>

                                    <div class="col-md-6">
                                        <label for="dtp-to"><b>To :</b></label>
                                        <input type="date" name="dtp-to" id="order_date_to"
                                            class="form-control form-control-sm" value="{{$mytime}}">
                                    </div>




                                    <hr>
                                </div>
                                <center>
                                    <button class="btn btn-primary btn-sm mt-2" id="print_all_reports">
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
</div>
<!-- report modal -->
<div class="modal fade bd-example-modal-lg" id="order_detail_modal" tabindex="-1" role="dialog" data-backdrop="static"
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
                <!-- <div class="endpage">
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
// order reports
$('#print_all_reports').on('click', function(e) {
    var from = $('#order_date_from').val();
    var to = $('#order_date_to').val();
    $.ajax({
        url: 'getOrderList',
        method: 'get',
        data: {
            from: from,
            to: to,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: (res) => {
            $('#order_detail_modal').modal('show');
            $('#rpt_name').html(res.rpt_name);
            $('#rpt_footer').html(`<strong style="color: black;">Total Orders :&nbsp;${res.total}</strong>`);
            $('#rpt_body').html(res.output);

        }
    })

})
$(document).on('click','#printrptbtn',function(){
   /*  $('#printreport').printThis(); */
     const printCss = `
    @page {
      size: A4;
      margin: 0.6in;
    }
    body {
      font-size: 22px; /* Add your desired font size here */
    }
    
    .header {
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

    /* .endpage {
      position: fixed;
      bottom: -45%;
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
    } */
    const printContents = document.getElementById("printreport").outerHTML;
    /* const endpage = document.getElementById("endpage").outerHTML; */
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = '<div>' + printContents + '</div>'/*  + '<div class="endpage">' +'<center>' + endpage+'</center>' + '</div>' */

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