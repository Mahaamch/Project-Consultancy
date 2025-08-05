@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Supervising Officers List</h4>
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
                    <a href="#">Supervising Officers List</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Supervising Officers List</h4>
                            <button class="btn btn-primary btn-round ml-auto p-1 pl-2 pr-2" id="addcustomer">
                                <i class="fa fa-plus"></i>
                                <a href="{{ route('supervisors.add')}}" class="text-white">New Supervising Officer</a>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_all_supervisors">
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
fetchallsupervisors();
function fetchallsupervisors() {
    $.ajax({
        url: "{{route('fetchsupervisor')}}",
        method: 'get',
        success: function(res) {
            $('#show_all_supervisors').html(res);
            $('#fetch-sup').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }
    })
}
//delete branch
$(document).on('click', '.deletesupicon', function(e) {
    e.preventDefault();
    let supervisorid = $(this).attr('id');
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
                url: "{{route('supervisordelete')}}",
                data: {
                    id: supervisorid,
                    _token: '{{csrf_token()}}'
                },
                success: function(res) {
                    if (res.status === 200) {
                        $('#successsound').trigger('play')
                        swal(
                            'Deleted!',
                            'Supervising officer has been deleted successfully.',
                            'success'
                        )
                        fetchallsupervisors();
                    }
                }
            })
        }
    })
})
</script>
@endsection