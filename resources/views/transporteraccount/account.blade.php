@extends('layouts.master')
@section('content')
<style>
.custom-width {
    width: 250px;
    /* Adjust the width as per your requirements */
}

.custom-field {
    height: 30px;
    width: 250px;
    /* Adjust the width as needed */
    /* Rest of the styles */
}

.custom-select {
    height: 30px;
    width: 250px;
    
}

#addcat:hover {
    cursor: pointer;
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Transporter Account</h4>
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
                    <a href="#">Transporter Account</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #6E11B0">
                    <div class="card-header p-1 pl-2">
                        <form id="customer_account">
                            <div class="row align-items-center ">
                                <div class="form-group form-inline  col-md-4">
                                    <h6 for="inlineinput" class="card-title">Transporter Account</h6>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-body p-1 p-2">
                        <div class="col row">
                            <ul class="nav nav-pills nav-primary nav-pills-no-bd " id="pills-tab-without-border"
                                role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active p-1 pl-2 pr-2 " id="pills-home-tab-nobd"
                                        data-toggle="pill" href="#pills-home-nobd" role="tab"
                                        aria-controls="pills-home-nobd" aria-selected="true">Single Transporter</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link p-1 pl-2 pr-2" id="pills-profile-tab-nobd" data-toggle="pill"
                                        href="#pills-profile-nobd" role="tab" aria-controls="pills-profile-nobd"
                                        aria-selected="false">All Transporters</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="" id="filters">
                        <div class="row container">
                            <div class="col-md-4">
                                <label for="Transporter">Transporter</label>
                                <select name="trans_id" class="form-control form-control-sm trans-dd" required id="transporter" onchange="getsingledata()">
                                    <option value="">Select Transporter</option>
                                    @foreach($transporters as $list)
                                    <option value="{{$list->id}}">{{$list->trans_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 ">
                                <label for="dtp-form"> &nbsp;&nbsp;&nbsp;From:</label>
                                <input type="date" name="dtp_from" id="dtp-from" required
                                    class="form-control form-control-sm" onchange="daterange();getsingledata();">
                            </div>
                            <div class="col-md-4 ">
                                <label for="dtp-to">To:</label>
                                <input type="date" name="dtp_to" id="dtp-to" required
                                    class="form-control form-control-sm" onchange="daterange();getsingledata();">
                            </div>
                            <div class="col-md-4">
                                <label for="trans_name">Transporter Name</label>
                                <input type="text" id="trans_name" readonly class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4 ">
                                <label for="trans_cnic">CNIC</label>
                                <input type="text" id="trans_cnic" readonly
                                    class="form-control form-control-sm trans_cnic">
                            </div>
                            <div class="col-md-4 ">
                                <label for="trans_address">Address</label>
                                <input type="text" id="trans_address" readonly class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="tab-content  mb-3" id="pills-without-border-tabContent">
                    <div class="tab-pane fade show active" id="pills-home-nobd" role="tabpanel"
                        aria-labelledby="pills-home-tab-nobd">
                        <div class="table-responsive p-1" id="single_transporter_account">
                            <h4 class="text-center text-secondary ">Select transporter to load the account details.
                            </h4>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-profile-nobd" role="tabpanel"
                        aria-labelledby="pills-profile-tab-nobd">
                        <div class="table-responsive" id="all_transporter_account">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
/* var today = new Date();
document.getElementById("dtp-from").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' +
    ('0' + today.getDate()).slice(-2);
document.getElementById("dtp-to").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' + (
    '0' + today.getDate()).slice(-2);
document.getElementById("supp_clear_date").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-
    2) + '-' + ('0' + today.getDate()).slice(-2);
document.getElementById("dtp-to").min = document.getElementById("dtp-to").value; */

function daterange() {
    var x = document.getElementById("dtp-from").value;
    document.getElementById("dtp-to").min = x;
    //document.getElementById("dtp-to").value=x;
}

//single customer button click
$('#pills-home-tab-nobd').on('click', function() {
    $('#filters').fadeIn();
})
//all customer click
$('#pills-profile-tab-nobd').on('click', function() {
    $('#filters').fadeOut();
    alltransporteraccount();
})

//all customer accounts
function alltransporteraccount() {
    $.ajax({
        url: "{{route('alltransporteraccount')}}",
        method: 'get',
        success: function(res) {
            $('#all_transporter_account').html(res);
            $('#fetch-all-transporter-accounts').DataTable({
                "pageLength": 10,
            });
        }
    })
}


//get data
function getsingledata() {
    var transporter_id = $('#transporter').val();
    var from = $('#dtp-from').val();
    var to = $('#dtp-to').val();

    // Set the route based on the selected radio button
    var route = "{{route('singletransporteraccount') }}";

    $.ajax({
        url: route,
        method: 'post',
        data: {
            transporter_id: transporter_id,
            from: from,
            to: to,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            $('#single_transporter_account').html(res);
            $('#fetch-transporter-accounts').DataTable({
                "pageLength": 10,
                "ordering": false,
            });
        }
    });
}

function printData() {
    var divToPrint = document.getElementById("printTable");
    newWin = window.open("");
    newWin.document.write(divToPrint.outerHTML);
    newWin.print();
    newWin.close();
}

$('#button').on('click', function() {
    printData();
})
// dynamic 
// fetch dynamic customer wise area
$('.trans-dd').on('change', function() {
    var idtransporter = this.value;

    $(".trans_cnic").html('');
    $.ajax({
        url: "{{route('fetchtransporterdata')}}",
        type: "POST",
        data: {
            id: idtransporter,
            _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(result) {
            if (result.transporter != null) {
                $('#trans_cnic').val(result.transporter.cnic);
            } else if (result.transporter == null) {
                $('#trans_cnic').val('NILL');
            }
            if (result.transporter != null) {
                $('#trans_address').val(result.transporter.address);
            } else if (result.transporter == null) {
                $('#trans_address').val('NILL');
            }
            if (result.transporter != null) {
                $('#trans_name').val(result.transporter.trans_name);
            } else if (result.transporter == null) {
                $('#trans_name').val('NILL');
            }
        }
    });
});
</script>
@endsection