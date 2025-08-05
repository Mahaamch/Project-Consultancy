@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Expired Products</h4>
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
                    <a href="#">Expired Products</a>
                </li>        
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Expired Products</h4>
                            <!-- <button class="btn btn-primary btn-round ml-auto" id="addcat" data-toggle="modal" data-target="#addCategoryModal">
                                <i class="fa fa-plus"></i>
                                New Category
                            </button> -->
                            <div class="ml-auto pr-2">
                                <label for="product_category">Category :</label>
                                <select name="product_category" class="form-control form-control-sm" id="product_category" onchange="loadexpired()">
                                    <option value="">--Select Category--</option>
                                    @foreach($cat as $cat_data)
                                    <option value="{{$cat_data->id}}">{{$cat_data->cat_name}}</option>
                                    @endforeach
                                </select>
                            </div>    
                        </div>
                    </div>
                    <div class="card-body p-1">   
                        <div class="table-responsive" id="show_all_products">	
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
    loadexpired();
    function loadexpired(){
        var cat_id=$("#product_category").val();
        $.ajax({
            url:'{{route('loadexpired')}}',
            method:'post',
            data:{
               cat_id:cat_id,
               _token:'{{csrf_token()}}'
            },
            success:function(res){
                $('#show_all_products').html(res);
                $('#current_stock').DataTable({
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