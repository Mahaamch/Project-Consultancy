@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Student Application Process View</h4>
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
                    <a href="#">Student Application Process View</a>
                </li>
            </ul>
        </div><br>
        <div class="container">
            <h4>View Process Details</h4>
            <div class="row">
                <div class="col-md-4">
                    <label>Student Name</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $cand->cand_name }}" readonly>
                </div>
                <div class="col-md-4">
                    <label>Passport #</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $cand->cand_passport }}" readonly>
                </div>
                <div class="col-md-4">
                    <label>Course</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $course->crs_name ?? '' }}"
                        readonly>
                </div>
                <div class="col-md-4">
                    <label>University</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $university->uni_name ?? '' }}"
                        readonly>
                </div>
                <div class="col-md-4">
                    <label>Country</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $country->con_name ?? '' }}"
                        readonly>
                </div>
                <div class="col-md-4">
                    <label>Status</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $process->process_status }}"
                        readonly>
                </div>
                <div class="col-md-12">
                    <label>Notes</label>
                    <textarea class="form-control form-control-sm" readonly>{{ $process->process_notes }}</textarea>
                </div>
            </div>

            <h5 class="mt-4">Uploaded Documents</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Document Name</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    @if($studentDoc->doc_file16)
                    <tr>
                        <td>{{ $studentDoc->doc_name16 }}</td>
                        <td>
                            <a href="{{ asset('uploads/documents/' . $studentDoc->doc_file16) }}" target="_blank"
                                class="btn btn-sm btn-primary">
                                View File
                            </a>
                        </td>
                    </tr>
                    @endif

                    @if($studentDoc->doc_file17)
                    <tr>
                        <td>{{ $studentDoc->doc_name17 }}</td>
                        <td>
                            <a href="{{ asset('uploads/documents/' . $studentDoc->doc_file17) }}" target="_blank"
                                class="btn btn-sm btn-primary">
                                View File
                            </a>
                        </td>
                    </tr>
                    @endif

                    @if($studentDoc->doc_file18)
                    <tr>
                        <td>{{ $studentDoc->doc_name18 }}</td>
                        <td>
                            <a href="{{ asset('uploads/documents/' . $studentDoc->doc_file18) }}" target="_blank"
                                class="btn btn-sm btn-primary">
                                View File
                            </a>
                        </td>
                    </tr>
                    @endif

                    @if($studentDoc->doc_file19)
                    <tr>
                        <td>{{ $studentDoc->doc_name19 }}</td>
                        <td>
                            <a href="{{ asset('uploads/documents/' . $studentDoc->doc_file19) }}" target="_blank"
                                class="btn btn-sm btn-primary">
                                View File
                            </a>
                        </td>
                    </tr>
                    @endif

                    @if($studentDoc->doc_file20)
                    <tr>
                        <td>{{ $studentDoc->doc_name20 }}</td>
                        <td>
                            <a href="{{ asset('uploads/documents/' . $studentDoc->doc_file20) }}" target="_blank"
                                class="btn btn-sm btn-primary">
                                View File
                            </a>
                        </td>
                    </tr>
                    @endif

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@section('Scripts')
<script>
</script>
@endsection