@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3 ">
        <div class="page-header m-0">
            <h4 class="page-title">Dispatch List</h4>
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
                    <a href="#">Dispatch List</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Dispatch List</h4>
                            <div class="ml-auto">
                                <form id="invoice-list">
                                    <div class="d-flex">
                                        <div class="mx-1">
                                            <label for="dtp-form">From :</label>
                                            <input type="date" name="dtp-from" id="dtp-from"
                                                class="form-control form-control-sm"
                                                onchange="daterange();fetchalldispatch();">
                                        </div>
                                        <div class="mx-1">
                                            <label for="dtp-to">To :</label>
                                            <input type="date" name="dtp-to" id="dtp-to"
                                                class="form-control form-control-sm" onchange="fetchalldispatch();">
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_dispatch">
                            <h6 class="text-center text-secondary ">Loading...</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- sale dispatch modal invoice -->
<div class="modal fade bd-example-modal-lg" id="viewdispatchdetail" tabindex="-1" role="dialog" data-backdrop="static"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sale Dispatch Invoice :&nbsp;<small id="inv_no"></small>
                </h5>
                <a class="btn btn-light text-capitalize border-0 printsalereciptbtn" data-mdb-ripple-color="dark"><i
                        class="fas fa-print text-primary"></i> Print
                </a>
            </div>
            <div class="modal-body">

                <div id="viewdispatchprintinvoice" class="printReciept">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                <!--  <button type="submit" class="btn btn-sm btn-primary" id="add_dispatch_btn">Dispatch</button> -->
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
var today = new Date();
document.getElementById("dtp-from").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' +
    ('0' + today.getDate()).slice(-2);
document.getElementById("dtp-to").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' + (
    '0' + today.getDate()).slice(-2);

function daterange() {
    var x = document.getElementById("dtp-from").value;
    document.getElementById("dtp-to").min = x;
    //document.getElementById("dtp-to").value=x;
}

fetchalldispatch();

function fetchalldispatch() {
    let from = $('#dtp-from').val();
    let to = $('#dtp-to').val();
    $.ajax({
        url: "{{route('fetchdispatch')}}",
        method: 'get',
        data: {
            from: from,
            to: to,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            $('#show_all_dispatch').html(res);
            $('#dispatched').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
$(document).on('click', '.viewdispatchdetail', function() {
    let invoice_no = $(this).attr('id');
    $.ajax({
        method: 'post',
        url: "{{route('viewdispatchdetail')}}",
        data: {
            invoice: invoice_no,
            _token: '{{csrf_token()}}',
        },
        success: function(res) {
            $('#viewdispatchprintinvoice').html(res.data);
            $('#viewdispatchdetail').modal('show');
            //console.log(res)

        }
    })
})
$(document).on('click', '#printsalereciptbtn', function() {
    $('#viewdispatchprintinvoice').printThis();
})
</script>
@endsection