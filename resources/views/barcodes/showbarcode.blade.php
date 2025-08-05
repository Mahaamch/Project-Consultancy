@extends('layouts.master')
@section('content')

<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Print Barcode</h4>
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
                    <a href="#">Print Barcode</a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-body">

                        <form action="{{route('barcodes.printbarcode')}}" method="get">

                            <div class="row">
                                <div class="col-md-4">
                                    <select name="product_id" required class="form-control select2bs4" id="selUser"
                                        autofocus>
                                        <option value="">Search Product</option>
                                        @foreach($products as $list)
                                        <option value="{{$list->id}}">{{$list->product_name}} | {{$list->UPC_EAN}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-success btn-sm">Barcode With Price</button>
                                </div>
                            </div>

                        </form>

                    </div>
                </div><!-- /.card -->
            </div>
        </div>
    </div>
</div>



@endsection
@section('Scripts')

@endsection