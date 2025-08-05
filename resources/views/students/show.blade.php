@extends('layouts.master')
@section('content')
<style>
table.table-bordered.container1 td {
    padding: 4px;
    width: 33.3%;
    font-weight: normal !important;
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Show Student Data</h4>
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
                    <a href="#">Show Student Data</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Show Student Data</h4>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <p class="text-left" style="padding: 1px;font-size:20px;"><b>{{$cand->cand_form}}<b></p>
                                <div class="title fs-title">
                                    <span style="font-size:18px;text-transform:uppercase;">
                                        <i class="fas fa-user"></i><u> Candidate Information:</u>
                                    </span>
                                </div>

                                <table class="table table-bordered container1">
                                    <tr>
                                        <th class="text-left" style="padding: 4px;">Name</th>
                                        <th class="text-left" style="padding: 4px;">Gender</th>
                                        <th class="text-left" style="padding: 4px;">Mobile</th>
                                        <!-- Image column with rowspan -->
                                        <td rowspan="6"
                                            style="text-align: right; vertical-align: top; padding: 4px; width: 120px;">
                                            <img src="{{ $cand->cand_pic ? asset('storage/images/all_image/' . $cand->cand_pic) : asset('default_pic.png') }}"
                                                style="width: 100px; height: 120px; object-fit: cover; border: 1px solid #ccc;"
                                                alt="Student Image">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-left" style="padding: 1px;">{{ $cand->cand_name ?? 'Nill' }}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{ $gender ?? 'Nill' }}</td>
                                        <td class="text-left" style="padding: 1px;">{{ $cand->cand_mobile ?? 'Nill' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="text-left" style="padding: 4px;">Date of Birth</th>
                                        <th class="text-left" style="padding: 4px;">Age</th>
                                        <th class="text-left" style="padding: 4px;">Marital Status</th>
                                    </tr>

                                    <tr>
                                        <td class="text-left" style="padding: 1px;">{{ $cand->cand_dob ?? 'Nill' }}</td>
                                        <td class="text-left" style="padding: 1px;">{{ $cand->cand_age ?? 'Nill' }}</td>
                                        <td class="text-left" style="padding: 1px;">{{ $marital ?? 'Nill' }}</td>
                                    </tr>

                                    <tr>
                                        <th class="text-left" style="padding: 4px;">To Take Dependents Along</th>
                                        <th class="text-left" style="padding: 4px;">National ID</th>
                                        <th class="text-left" style="padding: 4px;">Email</th>
                                    </tr>

                                    <tr>
                                        <td class="text-left" style="padding: 1px;">{{ $cand->cand_take_dep ?? 'Nill' }}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{ $cand->cand_bform ?? 'Nill' }}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{ $cand->cand_email ?? 'Nill' }}
                                        </td>
                                    </tr>
                               

                                <tr style="padding: 4px;">
                                    <th class="text-left" style="padding: 4px;">Passport No.</th>
                                    <th class="text-left" style="padding: 4px;">Address</th>
                                    <th class="text-left" style="padding: 4px;"></th>
                                </tr>
                                <tr style="padding: 1px;">
                                    <td class="text-left" style="padding: 1px;">{{$cand->cand_passport}}</td>
                                    <td class="text-left" style="padding: 1px;">{{$cand->cand_address ?? 'Nill'}}
                                    </td>
                                    <td class="text-left" style="padding: 1px;"></td>
                                    <td class="text-left" style="padding: 1px;"></td>
                                </tr>
                                </table>
                                <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                            class="fas fa-book"></i><u> Educatonal Information:</u></span>
                                </div>
                                <table class="table table-bordered container1">
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Degree Level</th>
                                        <th class="text-left" style="padding: 4px;">Degree Name</th>
                                        <th class="text-left" style="padding: 4px;">Institute</th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$deg->deg_previous ?? 'Nill'}}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{$deg->deg_crs ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;">{{$deg->deg_institute ?? 'Nill'}}
                                        </td>
                                    </tr>
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Completion Year</th>
                                        <th class="text-left" style="padding: 4px;">Total Marks/ CGPA</th>
                                        <th class="text-left" style="padding: 4px;">Marks/ CGPA</th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$deg->deg_comp_year ?? 'Nill'}}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{$deg->deg_totalmarks ?? 'Nill'}}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{$deg->deg_marks ?? 'Nill'}}</td>
                                    </tr>
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Percentage</th>
                                        <th class="text-left" style="padding: 4px;">Gap Years</th>
                                        <th class="text-left" style="padding: 4px;"></th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">
                                            {{$deg->deg_pre_percentage ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;">{{$deg->deg_gap ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;"></td>

                                    </tr>
                                </table>
                                <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                            class="fas fa-book"></i><u> Languages:</u></span>
                                </div>
                                <table class="table table-bordered container1">
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">IELTS</th>
                                        <th class="text-left" style="padding: 4px;">PTE</th>
                                        <th class="text-left" style="padding: 4px;">Other Test</th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$lang->lang_ieltsRadio ?? 'Nill'}}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{$lang->lang_pteRadio ?? 'Nill'}}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{$lang->lang_otherRadio ?? 'Nill'}}
                                        </td>
                                    </tr>

                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">IELTS Bands</th>
                                        <th class="text-left" style="padding: 4px;">PTE Score</th>
                                        <th class="text-left" style="padding: 4px;">Test Name</th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">
                                            {{$lang->lang_ieltsBandsInput ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;">
                                            {{$lang->lang_pteScoreInput ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;">
                                            {{$lang->lang_otherTestName ?? 'Nill'}}</td>
                                    </tr>
                                </table>
                                <table class="table table-bordered container1">
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Oxford ELLT</th>
                                        <th class="text-left" style="padding: 4px;">Language Cert</th>
                                        <th class="text-left" style="padding: 4px;"></th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">
                                            {{$lang->lang_oxfordRadio ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;">
                                            {{$lang->lang_langcertRadio ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;"></td>
                                    </tr>
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Oxford ELLT Score</th>
                                        <th class="text-left" style="padding: 4px;">Language Cert Score</th>
                                        <th class="text-left" style="padding: 4px;"></th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">
                                            {{$lang->lang_oxfordScoreInput ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;">
                                            {{$lang->lang_langcertScoreInput ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;"></td>
                                    </tr>
                                </table>
                                <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                            class="fas fa-map"></i><u>General Information:</u></span>
                                </div>
                                <table class="table table-bordered container1">
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Total Fee Budget</th>
                                        <th class="text-left" style="padding: 4px;">Country</th>
                                        <th class="text-left" style="padding: 4px;">Intake you want</th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$fee->fee_total ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;">
                                            @if(!empty($country_names))
                                            <ul style="margin: 0; padding-left: 15px;">
                                                @foreach($country_names as $cname)
                                                <li>{{ $cname }}</li>
                                                @endforeach
                                            </ul>
                                            @else
                                            Nill
                                            @endif
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{$deg->deg_intake ?? 'Nill'}}</td>
                                    </tr>
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Applied Universities</th>
                                        <th class="text-left" style="padding: 4px;">Degree Level</th>
                                        <th class="text-left" style="padding: 4px;">Applied Courses Name</th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">
                                            @if(!empty($uni_names))
                                            <ul style="margin: 0; padding-left: 15px;">
                                                @foreach($uni_names as $uniname)
                                                <li>{{ $uniname }}</li>
                                                @endforeach
                                            </ul>
                                            @else
                                            Nill
                                            @endif
                                        </td>

                                        <td class="text-left" style="padding: 1px;">
                                            {{$level ?? 'Nill'}}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">
                                            @if(!empty($courses_names))
                                            <ul style="margin: 0; padding-left: 15px;">
                                                @foreach($courses_names as $crsname)
                                                <li>{{ $crsname }}</li>
                                                @endforeach
                                            </ul>
                                            @else
                                            Nill
                                            @endif
                                        </td>
                                    </tr>

                                </table>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Document Name</th>
                                            <th>File</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @for ($i = 1; $i <= 15; $i++) <tr>
                                            <td>{{ $doc->{'doc_name'.$i} ?? 'Nill' }}</td>
                                            <td>
                                                @if (!empty($doc->{'doc_file'.$i}))
                                                <a href="{{ asset('uploads/student_documents/' . $doc->{'doc_file'.$i}) }}"
                                                    target="_blank">View/Download</a>
                                                @else
                                                Nill
                                                @endif
                                            </td>
                                            </tr>
                                            @endfor
                                    </tbody>
                                </table>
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