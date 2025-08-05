@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Customer Balance</h4>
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
                    <a href="#">Customer Balance</a>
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
                                        style="width:100%" id="cust_bal" disabled>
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
                                        <option value="">Please Select</option>
                                        @foreach($areas as $data)
                                        <option value="{{$data->id}}">{{$data->area}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-xl-12 mb-2">
                                    <label class="form-radio-label">
                                        <input class="form-radio-input" type="radio" id="all_bal" value="all_bal"
                                            name="supplieraccount" checked>
                                        <span class="form-radio-sign">All Customer Balance</span>
                                    </label>
                                    <br>
                                    <label class="form-radio-label">
                                        <input class="form-radio-input" type="radio" name="supplieraccount"
                                            id="sngl_bal" value="sngl_bal">
                                        <span class="form-radio-sign">Single Customer Balance</span>
                                    </label>
                                </div>
                                <hr>
                            </div>
                            <center>
                                <button class="btn btn-primary btn-sm mt-2" id="print_cust_bal">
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
@endsection
@section('Scripts')
<script>
$(document).ready(function() {
    //fetching and conditions 
    $("input[type='radio']").change(function() {
        if ($(this).val() == "all_bal") {
            $("#cust_bal").prop('disabled', true);
            $("#area_id").prop('disabled', false);
            $("#cust_bal").val('').trigger('change');
        } else {
            $("#cust_bal").prop('disabled', false);
            $("#area_id").prop('disabled', true);
            $("#area_id").val('').trigger('change');
        }
    });
})
$('#print_cust_bal').on('click', function(e) {
    e.preventDefault();
    route_url = "fetchbalances";
    var cust = null;
    var area = null;
    var cust_name = $("#cust_bal option:selected").text();
    var area_name = $("#area_id option:selected").text();

    if ($("#sngl_bal:checked").val()) {
        route_url = 'fetchcustbalances';
        cust = $("#cust_bal").val();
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
                    `<strong style="color: black; font-size: 21px;">Customer :&nbsp;${cust_name}</strong>`
                    );
            } else if (area) {
                $('#rpt_param').html(
                    `<strong style="color: black; font-size:22px;">Area : &nbsp;${area_name}</strong>`
                    );
            } else {
                $('#rpt_param').html("");
            }
            $('#rpt_name').html(res.rpt_name);
            if (route_url === "fetchbalances") {
                $('#rpt_footer').html(`
                <strong class="text-left" style="color: black;">Total Records:&nbsp;${res.total}</strong>
                <strong class="text-right" style="color: black; margin-left:48%;">${res.rpt_footer}</strong>
                `);
            } else {
                $('#rpt_footer').html('');
            }
            $('#reportmodal').modal('show');
        }
    });
});
</script>
@endsection