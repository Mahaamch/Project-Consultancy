@extends('layouts.master')

@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Course</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="{{ route('dashboard') }}">
                        <i class="flaticon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Course</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-2 px-3">
                        <h4 class="card-title mb-0 text-white">Course Detail</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th>Institute Name</th>
                                    <td>{{ $university ?? 'Nill' }}</td>
                                    <th>Degree Type</th>
                                    <td>{{ $degree_type ?? 'Nill' }}</td>
                                </tr>
                                <tr>
                                    <th>Degree Level</th>
                                    <td>{{ $degree_level ?? 'Nill' }}</td>
                                    <th>Course Name</th>
                                    <td>{{ $crs->crs_name ?? 'Nill' }}</td>
                                </tr>
                                <tr>
                                    <th>Course Fee</th>
                                    <td>{{ $crs->crs_fee ?? 'Nill' }}</td>
                                    <th>Course Duration</th>
                                    <td>{{ $crs->crs_duration ?? 'Nill' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('Scripts')
@endsection
