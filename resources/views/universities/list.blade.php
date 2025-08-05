@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Institute List</h4>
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
                    <a href="#">Institute List</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #6E11B0">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Institutes List</h4>
                            <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addcustomer">
                                <i class="fa fa-plus"></i>
                                <a href="{{ route('universities.index')}}" class="text-white">New Institute</a>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_universities">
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
fetchallUniversities();
function fetchallUniversities() {
    $.ajax({
        url: "{{route('fetchalluniversities')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_universities').html(res);
            $('#fetch-univeristies').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
//delete transporter
$(document).on('click', '.deleteuniicon', function(e) {
    e.preventDefault();
    let transporterid = $(this).attr('id');
    swal({
        icon: "info",
        title: 'Are you sure?',
        text: "You won't be able to revert this record!",
        type: 'warning',
        buttons: {
            cancel: {
                visible: true,
                className: 'btn btn-danger'
            },
            confirm: {
                text: 'Yes, delete it!',
                className: 'btn btn-success'
            }
        }
    }).then((Delete) => {
        if (Delete) {
            $.ajax({
                method: 'post',
                url: "{{route('universitydelete')}}",
                data: {
                    id: transporterid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Institute Record has been deleted successfully.',
                            'success'
                        )
                        fetchallUniversities();
                    }
                }
            })
        }
    })
})
</script>
@endsection