@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">City List</h4>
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
                    <a href="#">City List</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Cities List</h4>
                            <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addcustomer">
                                <i class="fa fa-plus"></i>
                                <a href="{{ route('cities.index')}}" class="text-white">New City</a>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_cities">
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
fetchallcity();
function fetchallcity() {
    $.ajax({
        url: "{{route('fetchcities')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_cities').html(res);
            $('#fetch-cities').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
//delete city
$(document).on('click', '.deletecityicon', function(e) {
    e.preventDefault();
    let cityid = $(this).attr('id');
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
                url: "{{route('citydelete')}}",
                data: {
                    id: cityid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'city has been deleted successfully.',
                            'success'
                        )
                        fetchallcity();
                    }
                }
            })
        }
    })
})
</script>
@endsection