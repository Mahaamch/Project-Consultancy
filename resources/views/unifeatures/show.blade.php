@extends('layouts.master')
@section('content')
<style>
table.table-bordered.container1 {
    width: 100%;
}

table.table-bordered.container1 th,
table.table-bordered.container1 td {
    padding: 4px;
    width: 50%;
}
</style>
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Show Degree Programs</h4>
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
                    <a href="#">Show Degree Programs</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Show Degree Programs</h4>
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                            class="fas fa-star"></i><u>Degree Program Detail:</u></span>
                                </div>
                                <table class="table table-bordered container1">
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Institute</th>
                                        <th class="text-left" style="padding: 4px;">Branch Campus</th>
                                    </tr>
                                    <!-- First row with data -->
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$university->uni_name ?? 'Nill'}}
                                        <td class="text-left" style="padding: 1px;">{{$uni->uni_branch_camp ?? 'Nill'}}
                                    </tr>
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Degree Level</th>
                                        <th class="text-left" style="padding: 4px;">Course Name</th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$level->deglvl_name  ?? 'Nill'}}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{$uni_crs->crs_name ?? 'Nill'}}
                                        </td>
                                    </tr>
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Degree Type</th>
                                        <th class="text-left" style="padding: 4px;">Scholarship</th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$type->type_name  ?? 'Nill'}}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{$schlr->schlr_name ?? 'Nill'}}
                                        </td>
                                    </tr>
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;"> Study Gap</th>
                                        <th class="text-left" style="padding: 4px;">Eligibilty Criteria</th>
                                    </tr>
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$uni->uni_comp_exp ?? 'Nill'}}
                                        <td class="text-left" style="padding: 1px;">{{$uni->uni_criteria ?? 'Nill'}}
                                        </td>
                                    </tr>
                                    <tr style="padding: 4px;">

                                        <th class="text-left" style="padding: 4px;">Intakes Offer
                                        </th>
                                        <th class="text-left" style="padding: 4px;">Intake Deadline</th>
                                    </tr>
                                    @forelse($deadline as $list)
                                    <tr>
                                        <td class="text-left" style="padding: 1px;">{{ $list->ddl_month ?? 'Nill' }}
                                        </td>
                                        <td class="text-left" style="padding: 1px;">{{ $list->ddl_date ?? 'Nill' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td class="text-left" style="padding: 1px;">Nill</td>
                                        <td class="text-left" style="padding: 1px;">Nill</td>
                                    </tr>
                                    @endforelse

                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">MOI Accepted</th>
                                        <th class="text-left" style="padding: 4px;">Is allowed spouses?</th>

                                    </tr>
                                    <!-- First row with data -->
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$moi->moi_type ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;">{{ $uni->uni_pg_deg ?? 'Nill'}}</td>

                                    </tr>
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Initial Deposit</th>
                                        <th class="text-left" style="padding: 4px;">Total Fee</th>
                                    </tr>
                                    <!-- First row with data -->
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$fee->feeschlr_ini_depst ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;">{{$fee->feeschlr_crs ?? 'Nill'}}</td>
                                    </tr>
                                    <tr style="padding: 4px;">
                                        <th class="text-left" style="padding: 4px;">Financial Term</th>
                                        <th class="text-left" style="padding: 4px;"></th>
                                    </tr>
                                    <!-- First row with data -->
                                    <tr style="padding: 1px;">
                                        <td class="text-left" style="padding: 1px;">{{$fee->feeschlr_finan_term ?? 'Nill'}}</td>
                                        <td class="text-left" style="padding: 1px;"></td>
                                    </tr>
                                </table>
                                <div class="title fs-title"><span style="font-size:18px;text-transform:uppercase;"><i
                                            class="fas fa-book"></i><u>English Language Test:</u></span>
                                </div>
                                <table class="table table-bordered container1">
                                    <tr>
                                        <th class="text-left">IELTS</th>
                                        <th class="text-left">PTE</th>
                                    </tr>
                                    <tr>
                                        <td class="text-left">{{ $lang->engtst_ieltsRadio ?? 'Nill' }}</td>
                                        <td class="text-left">{{ $lang->engtst_pteRadio ?? 'Nill' }}</td>
                                    </tr>

                                    <tr>
                                        <th class="text-left">IELTS Bands</th>
                                        <th class="text-left">PTE Score</th>
                                    </tr>
                                    <tr>
                                        <td class="text-left">{{ $lang->engtst_ieltsBandsInput ?? 'Nill' }}</td>
                                        <td class="text-left">{{ $lang->engtst_pteScoreInput ?? 'Nill' }}</td>

                                    </tr>

                                    <tr>
                                        <th class="text-left">Oxford ELLT</th>
                                        <th class="text-left">Language Cert</th>
                                    </tr>
                                    <tr>
                                        <td class="text-left">{{ $lang->engtst_oxfordRadio ?? 'Nill' }}</td>
                                        <td class="text-left">{{ $lang->engtst_langcertRadio ?? 'Nill' }}</td>
                                    </tr>

                                    <tr>
                                        <th class="text-left">Oxford ELLT Score</th>
                                        <th class="text-left">Language Cert Score</th>
                                    </tr>
                                    <tr>
                                        <td class="text-left">{{ $lang->engtst_oxfordScoreInput ?? 'Nill' }}</td>
                                        <td class="text-left">{{ $lang->engtst_langcertScoreInput ?? 'Nill' }}</td>
                                    </tr>

                                </table>

                                <table class="table table-bordered container1">
                                    <tr>
                                        <th class="text-left">Other Test</th>
                                        <th class="text-left"></th>
                                    </tr>
                                    <tr>
                                        <td class="text-left mr-2">{{ $lang->engtst_otherTestName ?? 'Nill' }}</td>
                                        <td class="text-left"></td>
                                    </tr>
                                </table>
                                
                                <center>
                                    <button class="btn btn-success btn-sm" id="print"><i class="fa fa-download"
                                            aria-hidden="true"></i>
                                        Download</button>
                                </center>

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/printThis/1.15.0/printThis.min.js"
    integrity="sha512-d5Jr3NflEZmFDdFHZtxeJtBzk0eB+kkRXWFQqEc1EKmolXjHm2IKCA7kTvXBNjIYzjXfD5XzIjaaErpkZHCkBg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endsection