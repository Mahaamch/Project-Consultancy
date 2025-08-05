@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Attendance List</h4>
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
                    <a href="#">Attendance List</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="container">

                    </div>
                    <div class="card-body p-1">
                        <div class="table-responsive mt-2" id="show_all_attendancelist">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Employee Name</th>
                                        <th>Card No</th>
                                        <th>Time</th>
                                        <th>Event Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendanceRecords as $record)
                                    <tr>
                                        <td>{{ $record['id'] ?? 'N/A' }}</td>
                                        <td>{{ $record['name'] ?? 'Unknown' }}</td>
                                        <td>{{ $record['employeeNoString'] ?? 'N/A' }}</td>
                                        <td>{{ $record['time'] ?? 'N/A' }}</td>
                                        <td>{{ $record['eventType'] ?? 'N/A' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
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