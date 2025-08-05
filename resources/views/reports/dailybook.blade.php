@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Day Book</h4>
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
                    <a href="#">Day Book</a>
                </li>
            </ul>
        </div>
        <!-- <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 border-right">
                        <h3><b>Income</b></h3>
                    </div>
                    <div class="col-md-6">
                        <h3><b>Expense</b></h3>
                    </div>
                </div>
            </div>
        </div>-->
        <div class="container-fluid ">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card card-body card-outline border-right border-bottom" style="border-top: 3px solid #00BFFF">
                        <div class="card-body">
                            <div>
                                <div class="col-xl-12 mt-3 d-flex">
                                    <div class="mr-1">
                                        <label for="dtp-form"><b>Date :</b></label>
                                        <input type="date" value="{{$mytime}}" name="date" id="date" class="form-control form-control-sm">
                                    </div>         
                                </div>
                            </div>
                            <center>
                                <button class="btn btn-primary btn-sm mt-2" id="print_daybook_report">
                                    <i class="fa fa-file" aria-hidden="true"></i>&nbsp;
                                    Load Day Book
                                </button>
                            </center>
                        </div>
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.row -->
        </div>
    </div>
</div>
@endsection