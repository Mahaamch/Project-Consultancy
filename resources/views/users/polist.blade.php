@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Processing Officers</h4>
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
                    <a href="#">Processing Officers</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #6E11B0">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Processing Officers List</h4>
                            <!--  <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="adduser"
                                data-toggle="modal" data-target="#adduserModal">
                                <i class="fa fa-plus"></i>
                                New User
                            </button> -->
                        </div>
                    </div>
                    <div class="card-body p-1">

                        <div class="table-responsive" id="show_all_po">
                            <h6 class="text-center text-secondary ">Loading...</h6>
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
//modal open sound
$(document).on('click', '#adduser', function(e) {
    $('#modelopen').trigger('play')
});
// fetchusers
fetchallusers();

function fetchallusers() {
    $.ajax({
        url: "{{route('fetchpo')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_po').html(res);
            $('#add-po').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
</script>
@endsection