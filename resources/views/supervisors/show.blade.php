@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Supervising Officer </h4>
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
                    <a href="#">Supervising Officer </a>
                </li>

            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-left border-right border-bottom" style="border-top: 3px solid #00BFFF">
                    <div class="card-header p-1 pl-2">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"> Supervising Officer Detail</h4>
                        </div>
                    </div>
                    <div class="card-body container">
                    <table class="table table-bordered">
                    <tr>
                        <th>Supervising Officer Name</th>
                        <td id="show_sup_name"> {{$sup->sup_name}}</td>
                        <th>Contact</th>
                        <td id="show_contact">{{$sup->sup_contact}}</td>
                    </tr>
                    <tr>
                        <th>CNIC</th>
                        <td id="show_cnic">{{$sup->sup_cnic}}</td>
                        <th>E-mail</th>
                        <td id="show_email">{{$sup->sup_email}}</td>
                    </tr>
                    <tr>
                        <th>Contact Person 1</th>
                        <td id="show_contact_person_one">{{$sup->sup_contact_person_one}}</td>
                        <th>Contact 1</th>
                        <td id="show_sec_contact">{{$sup->sup_sec_contact}}</td>

                    </tr>
                    <tr>
                        <th>Contact Person 2</th>
                        <td id="show_contact_person_two">{{$sup->sup_contact_person_two}}</td>
                        <th>Contact 2</th>
                        <td id="show_third_contact">{{$sup->sup_third_contact}}</td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td id="show_address">{{$sup->sup_address}}</td>
                    </tr>
                    <tr>
                        <th>Supervising Officer Picture</th>
                        <td id="show_sup_image">{{$sup->sup_image}}</td>
                    </tr>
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