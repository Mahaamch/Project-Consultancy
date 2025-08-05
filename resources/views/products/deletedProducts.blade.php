@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
        <h4 class="page-title">Deleted Products</h4>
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
                    <a href="#">Deleted Products</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                                <h4 class="card-title">Deleted Products</h4>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive" id="show_deleted_products">	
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
    $(document).ready(()=>{
        fetchDeletedProducts();
    })
    const fetchDeletedProducts=()=>{
        $.ajax({
            url:'fetchDeletedProducts',
            method:'get',
            success:(res)=>{
                $('#show_deleted_products').html(res);
                $('#deletedProductsTable').DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            }
        })
    }
    $(document).on('click','.activateProduct',function(e){
        e.preventDefault();
        const prodId=$(this).attr('id');
        swal({
        icon: "info",
        title: 'Are you sure?',
        text: "Do you realy want to activate this product ?",
        type: 'warning',
        buttons: {
            cancel: {
                visible: true,
                className: 'btn btn-danger'
            },
            confirm: {
                text: 'Yes, activate it!',
                className: 'btn btn-success'
            }
        }
        }).then((Delete) => {
            if (Delete) {
                activateProduct(prodId);
            }
        })
    })
    const activateProduct=(id)=>{
        $.ajax({
            url:'activateProduct/'+id,
            get:'get',
            success:(res)=>{
                console.log(res)
                if(res.status===200){
                    swal(
                    'Activated!',
                    'Product has been activated successfully.',
                    'success'
                    )
                    fetchDeletedProducts();
                }
            }
        })
    }
</script>
@endsection