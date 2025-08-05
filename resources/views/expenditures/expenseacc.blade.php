@extends('layouts.master')
@section('content')
<style>
.progress-ring {
    width: 120px;
    /* Adjust the width to increase the size */
    height: 120px;
    /* Adjust the height to increase the size */
    position: relative;
}

.progress-circle {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 8px solid rgba(0, 0, 0, 0.1);
    border-top-color: #333;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Expense Account List</h4>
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
                    <a href="#">Expense Account List</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div id="progressBar" style="display: none;">
                    <div class="d-flex justify-content-center align-items-center"
                        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5); z-index: 9999;">
                        <div class="progress-ring">
                            <div class="progress-circle"></div>
                        </div>
                    </div>
                </div>
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">

                    <div class="card-body p-1">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="dtp-form"><b>From :</b></label>
                                <input type="date" id="from" value="{{$mytime}}" class="form-control form-control-sm"
                                    onchange="fetchexpenditures()">
                            </div>
                            <div class="col-md-4">
                                <label for="dtp-form"><b>To :</b></label>
                                <input type="date" id="to" value="{{$mytime}}" class="form-control form-control-sm"
                                    onchange="fetchexpenditures()">
                            </div>
                            <!-- <div class="col-md-4">
                                <label for=""><b>Branch:</b></label>
                                <select class="form-control form-control-sm" id="branch_id"
                                    onchange="fetchexpenditures();">
                                    <option value="">Please Select Branch</option>
                                    @foreach($branches as $list)
                                    <option value="{{$list->id}}">{{$list->bran_name}}</option>
                                    @endforeach
                                </select>
                            </div> -->
                            <div class="col-md-4">
                                <label for="dtp-form"><b>Business Account Name :</b></label>
                                <select id="account_id" class="form-control form-control-sm search-dropdown"
                                    onchange="fetchexpenditures()">
                                    <option value="">Please Select</option>
                                    @foreach($accounts as $list)
                                    <option value="{{$list->id}}">{{$list->bussiness_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="table-responsive mt-3" id="show_all_expenseaccounts">
                            <h6 class="text-center text-secondary">Loading...</h6>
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
fetchexpenditures();

function fetchexpenditures() {
    // Show progress bar
    $('#progressBar').show();
    var from = $('#from').val();
    var to = $('#to').val();
    var account_id = $('#account_id').val();
    $.ajax({
        url: "{{route('expenditures.fetchexpenditureslist')}}",
        method: 'get',
        data: {
            from: from,
            to: to,
            account_id: account_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            // Hide progress bar
            $('#progressBar').hide();
            $('#show_all_expenseaccounts').html(res);
            $('#example').DataTable({
                "pageLength": 10,
                "ordering": false, // Disable sorting
            });
        }
    })
}
$(document).ready(function() {
    $('#branch_id').on('change', function() {
        var id = this.value;
        $("#account_id").html('');
        $.ajax({
            url: "{{url('fetchbranchwiseexpense')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('#account_id').html(
                    '<option value="">Please select</option>');
                $.each(result.expenses, function(key, value) {
                    $("#account_id").append('<option value="' + value
                        .id + '">' + value.bussiness_name + '</option>');
                });
            }
        });
    });
});
</script>
@endsection