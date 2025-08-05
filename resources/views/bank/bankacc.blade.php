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
            <h4 class="page-title">Bank Account List</h4>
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
                    <a href="#">Bank Account List</a>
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

                    <div class="row mt-2 p-1">
                        <div class="col-md-4">
                            <label for="dtp-form"><b>From :</b></label>
                            <input type="date" id="from" value="{{$mytime}}" class="form-control form-control-sm"
                                onchange="fetchallBanks()">
                        </div>
                        <div class="col-md-4">
                            <label for="dtp-form"><b>To :</b></label>
                            <input type="date" id="to" value="{{$mytime}}" class="form-control form-control-sm"
                                onchange="fetchallBanks()">
                        </div>
                        <div class="col-md-4">
                            <b class="mb-2"> Business Account Name : </b><br>
                            <select name="firstfilter" class="tcal form-control form-control-sm search-dropdown"
                                style="width:100%" id="bank_acc_id" onchange="fetchallBanks()">
                                <!-- rendering -->
                                <option value="">Please Select</option>
                                @foreach($bankprofiles as $list)
                                <option value="{{$list->id}}">{{$list->bankprf_act_name}}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br>
                    <div class="card-body p-1">

                        <div class="table-responsive mt-2" id="show_all_Banksacc">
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
fetchallBanks();

function fetchallBanks() {
    // Show progress bar
    $('#progressBar').show();
    var from = $('#from').val();
    var to = $('#to').val();
    var bank_acc_id = $('#bank_acc_id').val();
    var branch_id = $('#branch_id').val();
    $.ajax({
        url: "{{route('fetchbankacclist')}}",
        method: 'get',
        data: {
            from: from,
            to: to,
            bank_acc_id: bank_acc_id,
            branch_id: branch_id,
            _token: '{{csrf_token()}}'
        },
        success: function(res) {
            // Hide progress bar
            $('#progressBar').hide();
            $('#show_all_Banksacc').html(res);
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
        $("#bank_acc_id").html('');
        $.ajax({
            url: "{{url('fetchbranchwisebankprofiles')}}",
            type: "POST",
            data: {
                id: id,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {

                $('#bank_acc_id').html(
                    '<option value="">Please select</option>');
                $.each(result.bankprofiles, function(key, value) {
                    $("#bank_acc_id").append('<option value="' + value
                        .id + '">' + value.bankprf_act_name + '</option>');
                });
            }
        });
    });
});
</script>
@endsection