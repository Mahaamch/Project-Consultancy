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
    /* Adjust the width as needed */
    /* Rest of the sty
    les */
}

#addcat:hover {
    cursor: pointer;
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Labour Account</h4>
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
                    <a href="#">Labour Account</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <form id="customer_account">
                            <div class="row align-items-center ">
                                <div class="form-group form-inline  col-md-4">
                                    <h6 for="inlineinput" class="card-title">Labour Account</h6>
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
                                        aria-controls="pills-home-nobd" aria-selected="true">Single Labour</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link p-1 pl-2 pr-2" id="pills-profile-tab-nobd" data-toggle="pill"
                                        href="#pills-profile-nobd" role="tab" aria-controls="pills-profile-nobd"
                                        aria-selected="false">All Labours</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="" id="filters">
                        <div class="row container">
                            <div class="col-md-4 ">
                                <label for="labour">&nbsp;&nbsp;&nbsp;Labour</label>
                                <select name="labour_id" class="form-control form-control-sm  labour-dd" required
                                    id="labour" onchange="getsingledata();">
                                    <option value="">Select Labour</option>
                                    @foreach($labours as $list)
                                    <option value="{{$list->id}}">{{$list->labour_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 ">
                                <label for="dtp-form"> &nbsp;&nbsp;&nbsp;From:</label>
                                <input type="date" name="dtp_from" id="from" required
                                    class="form-control form-control-sm" onchange="daterange();getsingledata();">
                            </div>
                            <div class="col-md-4 ">
                                <label for="to">To:</label>
                                <input type="date" name="dtp_to" id="to" required class="form-control form-control-sm"
                                    onchange="daterange();getsingledata();">
                            </div>
                            <div class="col-md-4 ">
                                <label for="labour_name">Labour Name</label>
                                <input type="text" id="labour_name" readonly class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4 ">
                                <label for="labour_cnic">CNIC</label>
                                <input type="text" id="labour_cnic" readonly
                                    class="form-control form-control-sm labour_cnic">
                            </div>
                            <div class="col-md-4 ">
                                <label for="labour_address">Address</label>
                                <input type="text" id="labour_address" readonly class="form-control form-control-sm">
                            </div>
                        </div>
                        <br>
                    </div>
                    <div class="tab-content" id="pills-without-border-tabContent">
                        <div class="tab-pane fade show active " id="pills-home-nobd" role="tabpanel"
                            aria-labelledby="pills-home-tab-nobd">
                            <div class="table-responsive p-1" id="single_labour_account">
                                <h4 class="text-center text-secondary ">Select Labour to load the account details.
                                </h4>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-profile-nobd" role="tabpanel"
                            aria-labelledby="pills-profile-tab-nobd">
                            <div class="table-responsive" id="all_labour_account">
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
document.getElementById("from").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' +
    ('0' + today.getDate()).slice(-2);
document.getElementById("to").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' + (
    '0' + today.getDate()).slice(-2);
document.getElementById("supp_clear_date").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-
    2) + '-' + ('0' + today.getDate()).slice(-2);
document.getElementById("to").min = document.getElementById("to").value; */

function daterange() {
    var x = document.getElementById("from").value;
    document.getElementById("to").min = x;
    //document.getElementById("to").value=x;
}

//single customer button click
$('#pills-home-tab-nobd').on('click', function() {
    $('#filters').fadeIn();
})
//all customer click
$('#pills-profile-tab-nobd').on('click', function() {
    $('#filters').fadeOut();
    alllabouraccount();
})

//all customer accounts
function alllabouraccount() {
    $.ajax({
        url: "{{route('alllabouraccount')}}",
        method: 'get',
        success: function(res) {
            $('#all_labour_account').html(res);
            $('#fetch-all-labour-accounts').DataTable({
                "pageLength": 10,
            });
        }
    })
}


//get data
function getsingledata() {
    var labour_id = $('#labour').val();
    var from = $('#from').val();
    var to = $('#to').val();

    // Set the route based on the selected radio button
    var route = "{{route('singlelabouraccount') }}";

    $.ajax({
        url: route,
        method: 'post',
        data: {
            labour_id: labour_id,
            from: from,
            to: to,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            $('#single_labour_account').html(res);
            $('#fetch-labour-accounts').DataTable({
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
$('.labour-dd').on('change', function() {
    var idlabour = this.value;

    $(".labour_cnic").html('');
    $.ajax({
        url: "{{route('fetchlabourdata')}}",
        type: "POST",
        data: {
            id: idlabour,
            _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(result) {
            if (result.labour != null) {
                $('#labour_cnic').val(result.labour.cnic);
            } else if (result.labour == null) {
                $('#labour_cnic').val('NILL');
            }
            if (result.labour != null) {
                $('#labour_address').val(result.labour.address);
            } else if (result.labour == null) {
                $('#labour_address').val('NILL');
            }
            if (result.labour != null) {
                $('#labour_name').val(result.labour.labour_name);
            } else if (result.labour == null) {
                $('#labour_name').val('NILL');
            }
        }
    });
});
</script>
@endsection