@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Recommended Institutes</h4>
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
                    <a href="#">Recommended Institutes</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-3">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Recommended Institutes</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="card-body p-1">
                                <div class="table-responsive">
                                    
                                    @if($features->count()>0)
                                    
                                    <table id="example" class="display table-bordered table-sm"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Sr#</th>
                                                <th>Country</th>
                                                <th>University</th>
                                                <th>Fee</th>
                                                <th>Age Limit IY1</th>
                                                <th>Age Limit PW</th>
                                                <th>Age Limit PMP</th>
                                                <th>Dependents</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($features as $key=> $featuresdata)
                                            <?php
                                                $sr=$key+1;
                                            ?>
                                           
                                            <tr>
                                                <td>{{$sr}}</td>
                                                <td>{{$featuresdata->uni_intake}}</td>
                                                <td>{{$featuresdata->uni_name}}</td>
                                                <td>{{$featuresdata->feeschlr_ini_depst}}</td>
                                                <td>{{$featuresdata->iy_age_lim}}</td>
                                                <td>{{$featuresdata->pwqstn_age_ify}}</td>
                                                <td>{{$featuresdata->pmp_age_lim}}</td>
                                                <td>{{$featuresdata->uni_pg_deg}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    
                                    @else
                                    <h4 class="text-center text-secondary my-5">No Recommended Institute for you...!
                                    </h4>';
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('Scripts')

@endsection