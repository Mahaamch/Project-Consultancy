@extends('layouts.master')
@section('content')
<style>
.custom-field {
    height: 30px;
    width: 250px;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.custom-select {
    height: 30px;
    width: 250px;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Student Account</h4>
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
                    <a href="#">Student Account</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card  border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <form id="customer_account">
                            <div class="row align-items-center ">
                                <div class="form-group form-inline  col-md-3">
                                    <h4 for="inlineinput" class="card-title">Student Account</h4>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-body">
                        <div class="col row">
                            <ul class="nav nav-pills nav-primary nav-pills-no-bd" id="pills-tab-without-border"
                                role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active p-1 pl-2 pr-2" id="pills-home-tab-nobd" data-toggle="pill"
                                        href="#pills-home-nobd" role="tab" aria-controls="pills-home-nobd"
                                        aria-selected="true">Single Student</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link p-1 pl-2 pr-2" id="pills-profile-tab-nobd" data-toggle="pill"
                                        href="#pills-profile-nobd" role="tab" aria-controls="pills-profile-nobd"
                                        aria-selected="false">All Student</a>
                                </li>
                            </ul>
                        </div><br>
                        <div class="" id="filters">
                            <div class="row container">
                                <div class="col-md-4">
                                    <label for="customer">Student:</label>
                                    <select name="customer_id"
                                        class="form-control form-control-sm search-dropdown customer-dd"
                                        onchange="getsingledata();" id="customer">
                                        <option value="">--Select Student--</option>
                                        <!-- ajax rendering -->
                                    </select>
                                </div>
                               
                                <div class="col-md-4">
                                    <label for="dtp-form">From:&nbsp;&nbsp;</label>
                                    <input type="date" name="dtp_from" value="{{$mytime}}" id="dtp-from" required
                                        class="form-control form-control-sm" onchange="getsingledata();">
                                </div>
                                <div class="col-md-4">
                                    <label for="dtp-to">&nbsp;&nbsp;To:&nbsp;&nbsp;</label>
                                    <input type="date" name="dtp_to" value="{{$mytime}}" id="dtp-to" required
                                        class="form-control form-control-sm" onchange="getsingledata();">
                                </div>
                                
                            </div>
                        </div>

                        <div class="tab-content mt-2 mb-3" id="pills-without-border-tabContent">
                            <div class="tab-pane fade show active" id="pills-home-nobd" role="tabpanel"
                                aria-labelledby="pills-home-tab-nobd">
                                <div class="table-responsive" id="single_customer_account">
                                    <h4 class="text-center text-secondary ">Select Student to load the account details.
                                    </h4>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-profile-nobd" role="tabpanel"
                                aria-labelledby="pills-profile-tab-nobd">
                                <div class="table-responsive" id="all_customer_account">
                                    <h6 class="text-center text-secondary ">Loading...</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- invoice modal  -->
<div class="modal fade bd-example-modal-lg" id="invoice" tabindex="-1" role="dialog" data-backdrop="static"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sale Invoice :&nbsp;<small id="inv_no"></small></h5>
                <a class="btn btn-light text-capitalize border-0 printsalereciptbtn" data-mdb-ripple-color="dark"><i
                        class="fas fa-print text-primary"></i> Print
                </a>
            </div>
            <div class="modal-body">
                <div id="printinvoice" class="printReciept">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" onclick="location.reload();"
                    data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- cheque clearance modal -->

<div class="modal fade bd-example-modal-lg" id="chequeclearancemodal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" id="cat_modal" role="document">
        <div class="modal-content">
            <div class="progress" style="height: 3px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                    aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                    data-original-title="78%"></div>
            </div>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Cheque Clearance</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label for="dtp-form">Student</label>
                        <select name="customer_id" class="form-control form-control-sm search-dropdown" required
                            id="customer_chqinfo">
                            <option value="">--Select Student--</option>
                            <!-- ajax rendring -->
                        </select>
                    </div>
                </div>
                <hr>
                <div class="table-responsive" id="load_cheques">
                    <h1 class="text-center text-secondary my-5">Select Student to load the unpaid cheques details.</h1>
                </div>
                <hr>
                <p class="small text-danger">Fields name with * are mendatory</p>
                <form method="POST" id="clear_cheque">
                    @csrf
                    <div class="row col-12">
                        <div class="col-md-7">
                            <input type="hidden" id="info_id" name="info_id">
                            <input type="hidden" id="cust_id" name="cust_id">
                            <div class="form-inline">
                                <label for="inlineinput" class="col-md-4" style="display: block;">Cheque Number
                                    &nbsp;<strong class="text-danger">*</strong></label>
                                <div class="col-md-8 p-0">
                                    <input type="text" class="form-control form-control-sm input-full" id="chq_number"
                                        placeholder="Cheque Number" required>
                                </div>
                            </div>
                            <div class="form-inline">
                                <label for="inlineinput" class="col-md-4 col-form-label" style="display: block;">Cheque
                                    Amount &nbsp;<strong class="text-danger">*</strong></label>
                                <div class="col-md-8 p-0">
                                    <input type="text" class="form-control form-control-sm input-full" id="chq_amount"
                                        name="amount" placeholder="Cheque Amount" required>
                                </div>
                            </div>
                            <div class="form-inline">
                                <label for="inlineinput" class="col-md-4 col-form-label" style="display: block;">Clear
                                    Date &nbsp;<strong class="text-danger">*</strong></label>
                                <div class="col-md-8 p-0">
                                    <input type="date" class="form-control form-control-sm mb-2 input-full"
                                        name="cust_clear_date" required id="cust_clear_date">
                                </div>
                            </div>
                            <div class="form-inline">
                                <label for="inlineinput" class="col-md-4 col-form-label" style="display: block;">Note
                                    &nbsp;<strong class="text-danger">*</strong></label>
                                <div class="col-md-8 p-0">
                                    <textarea type="text" class="form-control form-control-sm input-full"
                                        id="inlineinput" required placeholder="Note" name="clear_note"></textarea>
                                </div>
                            </div>
                            <div class="form-inline">
                                <small for="inlineinput" class="col-md-4 col-form-label" style="display: block;">Type
                                    &nbsp;<strong class="text-danger">*</strong></small>
                                <div class="col-md-8 p-0">
                                    <select name="pay_type" id="pay_type" required readonly
                                        class="form-control form-control-sm input-full">
                                        <option value="paid_by_company">Paid by Company</option>
                                        <option value="received_in_company">Received in Company</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm" id="chkpay"><i class="fa fa-check" tabindex="8"
                        aria-hidden="true"></i>&nbsp;&nbsp;Clear</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
$('#invoice-list').submit(function(e) {
    e.preventDefault();
    purchase_invoices();
})
/* var today = new Date();
document.getElementById("dtp-from").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' +
    ('0' + today.getDate()).slice(-2);
document.getElementById("dtp-to").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) + '-' + (
    '0' + today.getDate()).slice(-2);
document.getElementById("cust_clear_date").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-
    2) + '-' + ('0' + today.getDate()).slice(-2);
document.getElementById("dtp-to").min = document.getElementById("dtp-to").value;
 */
function daterange() {
    var x = document.getElementById("dtp-from").value;
    document.getElementById("dtp-to").min = x;
}

$(document).ready(function() {
    fetchcustomer();
    getsingledata();
    $('#chq_number').keypress(function(e) {
        e.preventDefault();
    });
    $('#chq_amount').keypress(function(e) {
        e.preventDefault();
    });
})

function fetchcustomer() {
    $.ajax({
        url: "{{route('fetchdropcustomer')}}",
        method: 'get',
        success: function(res) {
            $('#customer').html(res);
        }
    })
}
//single customer button click
$('#pills-home-tab-nobd').on('click', function() {
    $('#filters').fadeIn();
})
//all customer click
$('#pills-profile-tab-nobd').on('click', function() {
    $('#filters').fadeOut();
    allcustomeraccount();
})

//all customer accounts
function allcustomeraccount() {
    $.ajax({
        url: "{{route('allcustomeraccount')}}",
        method: 'get',
        success: function(res) {
            $('#all_customer_account').html(res);
            $('#fetch-all-customer-accounts').DataTable({
                "pageLength": 10,
                "ordering": false,
            });
        }
    })
}
//load customerdata
$('#customer').on('change', function() {
    var cust_id = this.value;

    fetchmodalcustomer(cust_id);
})

//get data
function getsingledata() {
    var customer_id = $('#customer').val();
    console.log(customer_id);
    var from = $('#dtp-from').val();
    var to = $('#dtp-to').val();
    var details_option = $('input[name="details_option"]:checked').val();

    var route = (details_option === 'with_details') ? "{{ route('singlecustomeraccount') }}" :
        "{{ route('singlecustomeraccountwithoutdetail') }}";

    $.ajax({
        url: route,
        method: 'post',
        data: {
            customer_id: customer_id,
            from: from,
            to: to,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            $('#single_customer_account').html(res);
            $('#fetch-customer-accounts').DataTable({
                "pageLength": 10,
                "ordering": false,
            });
        }
    });
}


//whatsapp message customer account
$(document).on('click', '.btncustwhatsapp', function() {
    var cust_id = $(this).attr('id');
    $.ajax({
        url: 'whatsappcustaccount',
        method: 'post',
        data: {
            customer_id: cust_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            console.log(res);
        }
    })
})

$('#date_filter').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $.ajax({
        url: "{{route('singledatecustomeraccount')}}",
        method: 'post',
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        success: function(res) {
            $('#single_customer_account').html(res);
            $('#fetch-customer-accounts').DataTable({
                "pageLength": 10,
            });
        }
    })
})


//checkclearance
$(document).ready(function() {
    $(document).on('dblclick', '#fetch_customer_cheques tbody tr', function() {
        var chq_number = $(this).find('td:eq(2)').text();
        var chq_amount = $(this).find('td:eq(3)').text();
        var method = $(this).find('td:eq(5)').text();
        var cust_id = $(this).find('td:eq(1)').attr('id');
        var id = $(this).attr('id');


        $('#chq_number').val(chq_number);
        $('#chq_amount').val(chq_amount);
        $('#pay_type').val(method);
        $('#info_id').val(id);
        $('#cust_id').val(cust_id);
    })
})


//
function fetchmodalcustomer(cust_id) {
    $.ajax({
        url: "{{route('fetchdropcustomer')}}",
        method: 'get',
        success: function(res) {
            $('#customer_chqinfo').html(res);

            $('#customer_chqinfo').val(cust_id);
            fetchcheques();
        }
    })
}
/* $('#customer_chqinfo').on('change', function() {
    fetchcheques();
}) */

function fetchcheques() {
    let cust_id = $('#customer_chqinfo').val();
    $.ajax({
        url: "{{route('fetchchequeinfo')}}",
        method: 'post',
        data: {
            cust_id: cust_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            $('#load_cheques').html(res)
            $('#fetch_customer_cheques').DataTable({
                "pageLength": 10,
            });
        }
    })
}
//clear cheque
$('#clear_cheque').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    swal({
        icon: "info",
        title: 'Are you sure?',
        text: "Do you really want to clear this cheque!",
        type: 'warning',
        buttons: {
            confirm: {
                text: 'Yes',
                className: 'btn btn-success'
            },
            cancel: {
                visible: true,
                className: 'btn btn-danger'
            },
        }
    }).then((clear) => {
        if (clear) {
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
                url: "{{route('clearcheque')}}",
                data: cd,
                cache: false,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".progress-bar").width('0%');
                },
                success: function(res) {
                    if (res.status === 200) {
                        $(".progress-bar").width('0%');
                        $('#successsound').trigger('play')
                        swal(
                            'Success!',
                            'Check has been cleared successfully.',
                            'success'
                        )
                        fetchcheques();
                        $('#clear_cheque')[0].reset();
                        getsingledata();
                    }
                }
            })
        }
    })
})

$(document).on('click', '.viewinvoice', function() {
    let invoice_no = $(this).attr('id');
    invoiceprint(invoice_no);
})

// fetch dynamic customer wise area
$('.customer-dd').on('change', function() {
    var idCustomer = this.value;

    $(".cust_father").html('');
    $.ajax({
        url: "{{route('fetchcustdata') }}",
        type: "POST",
        data: {
            id: idCustomer,
            _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(result) {
            if (result.customer != null) {
                $('#cust_father').val(result.customer.cand_bform);
            } else if (result.customer == null) {
                $('#cust_father').val('NILL');
            }
            if (result.customer != null) {
                $('#cust_address').val(result.customer.cand_address);
            } else if (result.customer == null) {
                $('#cust_address').val('NILL');
            }
            if (result.customer != null) {
                $('#cust_name').val(result.customer.cand_name);
            } else if (result.customer == null) {
                $('#cust_name').val('NILL');
            }
        }
    });
});
</script>
@endsection