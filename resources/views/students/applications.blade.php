@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Student Application List</h4>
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
                    <a href="#">Student Application List</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_applications">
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
fetchallapplications();
function fetchallapplications() {
    $.ajax({
        url: "{{route('fetchallapplications')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_applications').html(res);
            $('#fetch-cand').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: 
                [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
</script>
@endsection