@extends('layouts.master')

@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Institute</h4>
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
                    <a href="#">Institute</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-2 px-3">
                        <h4 class="card-title mb-0 text-white">Institute Detail</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th>Country</th>
                                    <td id="show_con_name">{{ $country_name ?? 'Nill' }}</td>
                                    <th>State</th>
                                    <td id="show_state_name">{{ $state_name ?? 'Nill' }}</td>
                                </tr>
                                <tr>
                                    <th>City</th>
                                    <td id="show_city_name">{{ $city_name ?? 'Nill' }}</td>
                                    <th>Town</th>
                                    <td id="show_town_name">{{ $town_name ?? 'Nill' }}</td>
                                </tr>
                                <tr>
                                    <th>Institute Name</th>
                                    <td id="show_uni_name">{{ $univeristy->uni_name ?? 'Nill' }}</td>
                                    <th>Institute Address</th>
                                    <td id="show_uni_address">{{ $univeristy->uni_address ?? 'Nill' }}</td>
                                </tr>
                                <tr>
                                    <th>Have Campus</th>
                                    <td id="show_uni_main_camp">{{ $univeristy->uni_haveCampus ?? 'Nill' }}</td>
                                    <th>Ranking</th>
                                    <td id="show_uni_rank">{{ $univeristy->uni_rank ?? 'Nill' }}</td>
                                </tr>
                                @php
                                    $campuses = json_decode($univeristy->uni_branch_camp, true);
                                @endphp
                                <tr>
                                    <th>Campuses</th>
                                    <td colspan="3">
                                        @if (!empty($campuses) && is_array($campuses))
                                            <ul class="list-unstyled mb-0 pl-3">
                                                @foreach ($campuses as $campus)
                                                    <li>• {{ $campus }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            Nill
                                        @endif
                                    </td>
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
