@extends('layouts.master')
@section('content')

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Add Labour payment</h4>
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
                    <a href="#">Add Labour payment</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="progress" style="height: 0px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 0%" aria-valuenow="78"
                            aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title=""
                            data-original-title="78%"></div>
                    </div>
                    <div class="card-header p-1 pl-2 ">
                        <h4 class="card-title">Add Labour payment</h4>
                    </div>
                    <div class="card-body">
                        <div class="tab-content mt-2 mb-3" id="">
                            <div class="tab-pane fade show active" id="" role="tabpanel"
                                aria-labelledby="pills-home-tab-nobd">
                                <form id="frm_cash_payment">
                                    @csrf
                                    <label for="customer">Labour &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="labour_id" class="custom-select labour-dd" required id="labour">
                                    <option value="" >--Select Labour--</option>
                                    @foreach($labours as $list)
                                    <option value="{{$list->id}}">{{$list->labour_name}}</option>
                                    @endforeach
                                    </select>
                                    <label for="cust_name">Labour Name</label>
                                    <input type="text" id="labour_name" readonly
                                        class="form-control form-control-sm labour_name">

                                    <label for="labour_cnic">CNIC</label>
                                    <input type="text" id="labour_cnic" readonly
                                        class="form-control form-control-sm labour_cnic">

                                    <label for="supp_address">Address</label>
                                    <input type="text" id="labour_address" readonly
                                        class="form-control form-control-sm labour_address">

                                    <label for="amount">Amount &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="number" class="form-control form-control-sm mb-2" name="amount"
                                        required id="amount">

                                    <label for="date">Date &nbsp;<strong class="text-danger">*</strong></label>
                                    <input type="date" class="form-control form-control-sm mb-2" name="labour_acc_date"
                                        required id="labour_acc_date">

                                    <label for="pay_type">Type &nbsp;<strong class="text-danger">*</strong></label>
                                    <select name="pay_type" id="pay_type"
                                        class="form-control form-control-sm mb-2 pay_type" required>
                                        <option value="received_in_company">Received in Company</option>
                                        <option value="paid_by_company">Paid by Company</option>
                                    </select>
                                    <button class="btn btn-xs btn-success pull-right mt-2" type="submit" id="cashpay"><i
                                            class="fa fa-check" tabindex="8" aria-hidden="true"></i>&nbsp;&nbsp;Submit
                                    </button>
                                </form>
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
var today = new Date();
document.getElementById("labour_acc_date").value = today.getFullYear() + '-' + ('0' + (today.getMonth() + 1)).slice(-2) +
    '-' + ('0' + today.getDate()).slice(-2);

//add payment amount to account
$('#frm_cash_payment').submit(function(e) {
    e.preventDefault();
    const cd = new FormData(this);
    $('#cashpay').prop('disabled', true);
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
        url: '{{route("addlabourcashpayment")}}',
        method: 'post',
        data: cd,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $(".progress-bar").width('0%');
        },
        success: function(res) {
            $(".progress-bar").width('0%');
            $('#successsound').trigger('play')

            if (res.status === 200) {
                $('#successsound').trigger('play')
                swal(
                    'Added!',
                    'Payment has been added successfully',
                    'success'
                )

                $("#cashpay").prop('disabled', false);
                $('#frm_cash_payment')[0].reset();
                document.getElementById("labour_acc_date").value = today.getFullYear() + '-' + ('0' +
                    (today.getMonth() + 1)).slice(-2) + '-' + ('0' + today.getDate()).slice(-2);
                $('#pay_receipt').html(res.content);
                $('#account_payments_modal').modal('show');

                // Reset the "supplier" input field to its default value
                $('#labour').val('');
            }
        }
    });
});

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
<!-- <script>
document.getElementByClass('pay_type').addEventListener('mousedown', function(e) {
    e.preventDefault(); // Prevent the default behavior of mousedown on the select element
});
</script> -->
@endsection