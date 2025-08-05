<?php
use App\Models\User;
use App\Models\TblAccessControl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$pass = null;

if (Auth::check()) {
    $id = Auth::user()->id;
    $pass = User::findOrFail($id);
}

session()->flash('salereturncart', []);
session()->flash('invoicereturncart', []);
session()->flash('purchasecart', []);
session()->flash('purchasereturncart', []);
session()->flash('invoicepreturncart', []);
session()->flash('cart', []);
//Access Control Work
$moduleaccess = collect(); // default empty collection

if (Auth::check()) {
    $userRole = Auth::user()->role;

    $moduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_modules', 'tbl_modules.id', '=', 'tbl_access_controls.acs_mod_id')
        ->where('tbl_access_controls.acs_role', $userRole)
        ->whereIn('tbl_modules.id', [1,6,5,4,2,8,9,10,11,12,7])
        ->distinct()
        ->select(
            'tbl_access_controls.acs_status',
            'tbl_modules.mod_name',
            'tbl_modules.mod_status',
            'tbl_access_controls.acs_role',
            'tbl_modules.id'
        )
        ->orderByRaw('FIELD(tbl_modules.id, 1,6,5,4,2,8,9,10,11,12,7)')
        ->get();
}


$submoduleaccess = collect(); // empty collection to prevent further errors

if (Auth::check()) {
    $userRole = Auth::user()->role;

    $submoduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_sub_modules', 'tbl_sub_modules.id', '=', 'tbl_access_controls.acs_smod_id')
        ->where('tbl_access_controls.acs_role', $userRole)
        ->distinct()
        ->select(
            'tbl_access_controls.acs_status',
            'tbl_sub_modules.smod_name',
            'tbl_sub_modules.smod_status',
            'tbl_access_controls.acs_role'
        )
        ->get();
}
?>


@php
$userId = Auth::id(); // Or use auth()->user()->id
@endphp
<!-- Sidebar -->
<div class="sidebar sidebar-style-2">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">

            <ul class="nav nav-primary">
                <li class="nav-item {{(request()->is('dashboard*')) ? 'active' :''}}">
                    <a href="{{route('dashboard')}}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-home" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px; font-size:16px;">DASHBOARD</p>
                    </a>
                </li>
                @if(Auth::check() && (Auth::user()->role == 'Super Admin' || Auth::user()->id === 2))

                <li
                    class="nav-item  {{(request()->is('indexstudent*')) || (request()->is('addpage*')) ||  (request()->is('candshow*')) || (request()->is('candedit*')) || (request()->is('bankprofile*')) || (request()->is('expendituresindex*'))   || (request()->is('cashprofielindex*')) ? 'active':''}} ">
                    <a data-toggle="collapse" href="#base0" class="lightblue dropdown-content1 ">
                        <i class="fas fa-user-friends" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">PROFILE</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{(request()->is('indexstudent*')) || (request()->is('addpage*')) || (request()->is('candshow*')) || (request()->is('candedit*')) || (request()->is('bankprofile*')) || (request()->is('expendituresindex*'))   ||  (request()->is('cashprofielindex*')) ? 'show':''}}"
                        id="base0">
                        <ul class="nav nav-collapse">
                            <li
                                class="{{(request()->is('indexstudent*')) || (request()->is('addpage*')) || (request()->is('candshow*')) || (request()->is('candedit*')) ? 'active' :''}}">
                                <a href="{{route('students.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Students</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('expendituresindex*')) ? 'active' :''}}">
                                <a href="{{route('expenditures.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Expense Account</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('cashprofielindex*')) ? 'active' :''}}">
                                <a href="{{route('cashprofielindex')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Cash Account </span>
                                </a>
                            </li>

                            <li class="{{(request()->is('bankprofile*')) ? 'active' :''}}">
                                <a href="{{route('bankprofile.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Bank Account</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <li
                    class="nav-item  {{ (request()->is('employees*')) || (request()->is('indexemployeewithdraw*'))    ? 'active':''}} ">
                    <a data-toggle="collapse" href="#base" class="lightblue dropdown-content1 ">
                        <i class="fas fa-user-friends" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">HUMAN RESOURSE</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('employees*')) || (request()->is('indexemployeewithdraw*'))    ? 'show':''}}"
                        id="base">
                        <ul class="nav nav-collapse">

                            <li class="{{(request()->is('employees*')) ? 'active' :''}}">
                                <a href="{{route('employees')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Employees</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('indexemployeewithdraw*')) ? 'active' :''}}">
                                <a href="{{route('indexemployeewithdraw')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Employee Withdraw</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li
                    class="nav-item  {{ (request()->is('allemployeeattendance*')) || (request()->is('indexemployeeattendance*')) ? 'active':''}} ">
                    <a data-toggle="collapse" href="#attendance" class="lightblue dropdown-content1 ">
                        <i class="fas fa-fingerprint" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">ATTENDANCE</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('allemployeeattendance*')) || (request()->is('indexemployeeattendance*')) ? 'show':''}}"
                        id="attendance">
                        <ul class="nav nav-collapse">

                            <li class="{{(request()->is('allemployeeattendance*')) ? 'active' :''}}">
                                <a href="{{route('allemployeeattendance')}}" class="lightblue_inner dropdown-content1">
                                    <span class="sub-item" style="color:black; font-size:16px;">All Employee
                                        Attendance</span>
                                </a>
                            </li>

                            <li class="{{(request()->is('indexemployeeattendance*')) ? 'active' :''}}">
                                <a href="{{route('indexemployeeattendance')}}"
                                    class="lightblue_inner dropdown-content1">
                                    <span class="sub-item" style="color:black; font-size:16px;">Employee Attendance
                                        List</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li
                    class="nav-item {{(request()->is('applicationstudent*'))  || (request()->is('processlist*')) ? 'active' :''}}">
                    <a data-toggle="collapse" href="#maps22" class="lightblue dropdown-content1 ">
                        <i class="fas fa-clipboard" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">APPLICATIONS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{(request()->is('applicationstudent*')) || (request()->is('processlist*')) ? 'show' :''}}"
                        id="maps22">
                        <ul class="nav nav-collapse">
                            <li
                                class="{{(request()->is('applicationstudent*')) || (request()->is('processlist*')) ? 'active' :''}}">
                                <a href="{{route('students.application')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Student
                                        Application</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('processlist*')) ? 'active' :''}}">
                                <a href="{{route('students.processlist')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Application Process
                                        List</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li
                    class="nav-item {{(request()->is('indexconfiguresalary*')) || (request()->is('indexemployeeloan*')) || (request()->is('indexcalendars*')) || (request()->is('indexsalarycycle*')) || (request()->is('receiveloan*')) ? 'active' :''}}">
                    <a data-toggle="collapse" href="#maps11" class="lightblue dropdown-content1 ">
                        <i class="fas fa-cart-plus" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">PAYROLL</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{(request()->is('indexconfiguresalary*')) || (request()->is('indexemployeeloan*')) || (request()->is('indexcalendars*')) || (request()->is('indexsalarycycle*')) || (request()->is('receiveloan*')) ? 'show' :''}}"
                        id="maps11">
                        <ul class="nav nav-collapse">
                            <li class="{{(request()->is('indexconfiguresalary*')) ? 'active' :''}}">
                                <a href="{{route('indexconfiguresalary')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Configure Salary</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('indexcalendars*')) ? 'active' :''}}">
                                <a href="{{route('indexcalendars')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Calendar</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('indexsalarycycle*')) ? 'active' :''}}">
                                <a href="{{route('indexsalarycycle')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Salary Cycle</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li
                    class="nav-item {{ (request()->is('featuresshow*')) || (request()->is('courselist*')) || (request()->is('addcourses*')) || (request()->is('featuresedit*')) || (request()->is('schlrlist*')) || (request()->is('editschlr*')) || (request()->is('editcrs*')) || (request()->is('list*')) || (request()->is('editbranch*')) || (request()->is('courselist*')) || (request()->is('editdeg*')) ||  (request()->is('degreelist*')) || (request()->is('branchadd*')) || (request()->is('indexbranch*')) || (request()->is('showuni*')) || (request()->is('edituni*')) || (request()->is('unifeatureslist*')) || (request()->is('matchindex*')) || (request()->is('university*')) ? 'active':''}}">
                    <a data-toggle="collapse" href="#formss" class="lightblue dropdown-content1">
                        <i class="fas fa-clock" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">INSTITUTIONS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('unifeaturesadd*')) || (request()->is('courselist*')) || (request()->is('featuresshow*')) || (request()->is('featuresedit*'))  || (request()->is('addcourses*')) || (request()->is('schlrlist*')) || (request()->is('editschlr*')) || (request()->is('editcrs*')) || (request()->is('editbranch*')) || (request()->is('courselist*')) || (request()->is('list*')) || (request()->is('editdeg*')) ||(request()->is('degreelist*')) || (request()->is('branchadd*')) || (request()->is('indexbranch*')) || (request()->is('showuni*')) || (request()->is('edituni*')) || (request()->is('unifeatureslist*')) ||  (request()->is('matchindex*')) || (request()->is('university*')) ? 'show':''}}"
                        id="formss">
                        <ul class="nav nav-collapse">
                            <li class="{{(request()->is('matchindex*')) ? 'active' :''}}">
                                <a href="{{route('matches.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Search
                                        Institutions</span>
                                </a>
                            </li>
                            <li
                                class="{{(request()->is('unifeatureslist*')) || (request()->is('featuresedit*')) || (request()->is('featuresshow*')) || (request()->is('unifeaturesadd*')) ? 'active' :''}}">
                                <a href="{{route('unifeatures.index')}}"
                                    class="pos-reg lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Degree Programs</span>
                                </a>
                            </li>
                            <li
                                class="{{(request()->is('list*')) || (request()->is('university*')) || (request()->is('edituni*')) || (request()->is('showuni*')) ? 'active' :''}}">
                                <a href="{{route('universities.list')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Institutes</span>
                                </a>
                            </li>
                            <li
                                class="{{(request()->is('courselist*')) || (request()->is('editcrs*')) ? 'active' :''}}">
                                <a href="{{route('courses.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Course</span>
                                </a>
                            </li>
                            <li
                                class="{{(request()->is('schlrlist*')) || (request()->is('editschlr*')) ? 'active' :''}}">
                                <a href="{{route('scholarships.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Scholarship</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ (request()->is('expensecategories*')) ||  (request()->is('expenses*'))
                            ? 'active':''}}">
                    <a data-toggle="collapse" href="#maps1" class="lightblue dropdown-content1">
                        <i class="fas fa-line-chart" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">EXPENSES</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('expensecategories*')) ||  (request()->is('expenses*'))
                            ? 'show':''}}" id="maps1">
                        <ul class="nav nav-collapse">
                            <li class="{{(request()->is('expensecategories*')) ? 'active' :''}}">
                                <a href="{{route('expensecategories')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Expense
                                        Categories</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('expenses*')) ? 'active' :''}}">
                                <a href="{{route('expenses')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Manage Expenses</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{request()->is('customeraccount*') && (!request()->is('customeraccountreport*')) ||  request()->is('customeraddpayview*') 
                            || request()->is('cancelledjvinvoices*') ||  request()->is('journalindex*')
                            || request()->is('supplieraddpayview*') ||  (request()->is('empaccount*')) || request()->is('approvedpaymentlist*') 
                            || request()->is('transporteraccount*') && (!request()->is('transporteraccountreport*')) ||  request()->is('transporteraccountaddpayment*') 
                            || request()->is('transferpayment*') ||  request()->is('addpayment*') 
                            || request()->is('empaccount*') || (request()->is('cashacc*')) ? 'active' : ''}}">
                    <a data-toggle="collapse" href="#maps" class="lightblue dropdown-content1">
                        <i class="fas fa-file-invoice-dollar" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">ACCOUNTS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{((request()->is('customeraccount*') && !request()->is('customeraccountreport*')) ||
                            request()->is('customeraddpayview*') ||
                            request()->is('cancelledjvinvoices*') ||
                            request()->is('empaccount*') ||
                            request()->is('approvedpaymentlist*') ||
                            request()->is('journalindex*') ||
                            request()->is('transferpayment*') ||
                            request()->is('addpayment*') ||
                            request()->is('cashacc*') ) ? 'show' : ''}}" id="maps">
                        <ul class="nav nav-collapse">
                            <li
                                class="{{(request()->is('customeraccount*')) && (!request()->is('customeraccountreport*')) || (request()->is('customeraddpayview*')) || (request()->is('chqclearanceview*')) ? 'active' :''}}">
                                <a data-toggle="collapse" href="#custaccount"
                                    class="lightblue_inner  dropdown-content1">
                                    <span class="sub-item" style="color:black; font-size:16px;">Student</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse {{(request()->is('customeraccount*')) && (!request()->is('customeraccountreport*')) ||  (request()->is('customeraddpayview*')) || (request()->is('chqclearanceview*')) ? 'show' :''}}"
                                    id="custaccount">
                                    <ul class="nav nav-collapse subnav">
                                        <li
                                            class="{{(request()->is('customeraccount*')) && (!request()->is('customeraccountreport*'))? 'active' :''}}">
                                            <a href="{{route('customeraccount')}}"
                                                class="lightblue_inner  dropdown-content1">
                                                <span class="sub-item"
                                                    style="color:black; font-size:16px;">Account</span>
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </li>
                            <li class="{{(request()->is('empaccount*')) ? 'active' :''}}">
                                <a href="{{route('empaccount')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Employee</span>
                                </a>
                                <!-- <a href="{{route('combines')}}" class="lightblue_inner  dropdown-content1">
                                                <span class="sub-item" style="color:black; font-size:16px;">COMBINE</span>
                                            </a> -->
                            </li>
                            <li
                                class="{{(request()->is('cashacc*')) && (!request()->is('cashaccountprofilereport*')) && (!request()->is('cashaccountreport*')) ? 'active' :''}}">
                                <a href="{{route('cashprofile.cashacc')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Cash Account</span>
                                </a>
                            </li>
                            <li
                                class="{{(request()->is('bankacc*')) && (!request()->is('bankaccountprofilereport*')) && (!request()->is('bankaccountreport*')) ? 'active' :''}}">
                                <a href="{{route('bank.bankacc')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Bank Account</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('transferpayment*')) ? 'active' :''}}">
                                <a href="{{route('journals.transferpayment')}}"
                                    class="lightblue_inner  dropdown-content1" style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Payment</span>
                                </a>
                            </li>

                            <li class="{{(request()->is('journalindex*')) ? 'active' :''}}">
                                <a href="{{route('journals.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Payments List</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('cancelledjvinvoices*')) ? 'active' :''}}">
                                <a href="{{route('cancelledjvinvoices')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Cancelled
                                        Payments</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('approvedpaymentlist*')) ? 'active' :''}}">
                                <a href="{{route('approvedpaymentlist')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Approved Payments</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{(request()->is('fetchcustList*')) || (request()->is('custtype*')) || (request()->is('areawisecust*')) 
                    || (request()->is('stockreport*')) || (request()->is('fetchinactivecust*'))
                    || (request()->is('fetchsuppliers*')) || (request()->is('fetchemployees*'))
                    || (request()->is('productlist*')) || (request()->is('fetchreorder*'))
                    || (request()->is('fetchexpire*')) || (request()->is('customeraccountreport*'))
                    || (request()->is('supplieraccountreport*')) || (request()->is('transporteraccountreport*'))
                    || (request()->is('labouraccountreport*')) || (request()->is('empaccountreport*'))
                    || (request()->is('allusersale*')) || (request()->is('singleusersale*'))
                    || (request()->is('salereturnreport*')) || (request()->is('chequelistreport*'))
                    || (request()->is('profitlossreport*')) || (request()->is('expensereport*'))
                    || (request()->is('fetchcapital*')) || (request()->is('allcustreports*'))
                    || (request()->is('supp_payables*')) || (request()->is('cashregister*'))
                    || (request()->is('fetchalltradereport*')) || (request()->is('ledger*'))
                    || (request()->is('orderreports*')) || (request()->is('fetchalltradereport*'))
                    || (request()->is('dailybook*'))
                    ? 'active' :''}}">
                    <a data-toggle="collapse" href="#submenu" class="lightblue dropdown-content1"
                        style="color:black; font-size:16px;">
                        <i class="fas fa-copy" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">REPORTS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{(request()->is('fetchcustList*')) || (request()->is('custtype*')) || (request()->is('areawisecust*')) 
                        || (request()->is('stockreport*')) || (request()->is('fetchinactivecust*'))
                        || (request()->is('fetchsuppliers*')) || (request()->is('fetchemployees*'))
                        || (request()->is('productlist*')) || (request()->is('fetchreorder*'))
                        || (request()->is('fetchexpire*')) || (request()->is('customeraccountreport*'))
                        || (request()->is('supplieraccountreport*')) || (request()->is('transporteraccountreport*'))
                        || (request()->is('labouraccountreport*')) || (request()->is('empaccountreport*'))
                        || (request()->is('allusersale*')) || (request()->is('singleusersale*'))
                        || (request()->is('salereturnreport*')) || (request()->is('chequelistreport*'))
                        || (request()->is('profitlossreport*')) || (request()->is('expensereport*'))
                        || (request()->is('fetchcapital*')) || (request()->is('allcustreports*'))
                        || (request()->is('supp_payables*')) || (request()->is('cashregister*'))
                        || (request()->is('fetchalltradereport*')) || (request()->is('ledger*'))
                        || (request()->is('orderreports*')) || (request()->is('fetchalltradereport*'))
                        || (request()->is('dailybook*')) ? 'show' :''}}" id="submenu">
                        <ul class="nav nav-collapse">
                            <li
                                class="{{(request()->is('fetchcustList*')) || (request()->is('areawisecust*'))
                                || (request()->is('custtype*')) || (request()->is('fetchinactivecust*')) 
                                || (request()->is('fetchsuppliers*')) || (request()->is('fetchemployees*')) ? 'active' :''}}">
                                <a data-toggle="collapse" href="#subnav1" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">People</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse {{(request()->is('fetchcustList*')) || (request()->is('areawisecust*'))
                                    || (request()->is('custtype*')) || (request()->is('fetchinactivecust*')) 
                                    || (request()->is('fetchsuppliers*')) || (request()->is('fetchemployees*')) ? 'show' :''}}"
                                    id="subnav1">
                                    <ul class="nav nav-collapse subnav">
                                        <li class="{{(request()->is('fetchcustList*')) ? 'active' :''}}">
                                            <a href="#" id="print_cust_report"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">Student
                                                    List</span>
                                            </a>
                                        </li>
                                        <!-- <li class="{{(request()->is('areawisecust*')) ? 'active' :''}}">
                                            <a href="{{route('reports.areawisecust')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">AREA WISE
                                                    CUSTOMER</span>
                                            </a>
                                        </li>
                                        <li class="{{(request()->is('custtype*')) ? 'active' :''}}">
                                            <a href="{{route('reports.typewisecust')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">TYPE WISE
                                                    CUSTOMER</span>
                                            </a>
                                        </li> -->
                                        <!-- <li class="{{(request()->is('fetchinactivecust*')) ? 'active' :''}}">
                                            <a href="#" id="inactive" class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">INACTIVE
                                                    CUSTOMERS</span>
                                            </a>
                                        </li> -->
                                        <!--  <li class="{{(request()->is('fetchsuppliers*')) ? 'active' :''}}">
                                            <a href="#" id="print_supp_report"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">SUPPLIER
                                                    LIST</span>
                                            </a>
                                        </li> -->
                                        <li class="{{(request()->is('fetchemployees*')) ? 'active' :''}}">
                                            <a href="#" id="print_emp_report" class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">Employee
                                                    List</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <!-- <li
                                class="{{(request()->is('productlist*')) || (request()->is('stockreport*')) 
                                || (request()->is('fetchreorder*')) || (request()->is('fetchexpire*')) ? 'active' :''}}">
                                <a data-toggle="collapse" href="#subnav2" class="lightblue_inner dropdown-content1">
                                    <span class="sub-item" style="color:black; font-size:16px;">PRODUCTS</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse {{(request()->is('productlist*')) || (request()->is('stockreport*')) 
                                    || (request()->is('fetchreorder*')) || (request()->is('fetchexpire*')) ? 'show' :''}}"
                                    id="subnav2">
                                    <ul class="nav nav-collapse subnav">
                                        <li class="{{(request()->is('productlist*')) ? 'active' :''}}">
                                            <a href="{{route('productlist')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">LIST OF
                                                    ITEMS</span>
                                            </a>
                                        </li>
                                        <li class="{{(request()->is('stockreport*')) ? 'active' :''}}">
                                            <a href="{{route('stockreport')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">PURCHASE /
                                                    RETURN STOCK</span>
                                            </a>
                                        </li>
                                        <li class="{{(request()->is('fetchreorder*')) ? 'active' :''}}">
                                            <a href="#" id="blw_order_btn" class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">BELOW
                                                    REORDER PRODUCTS</span>
                                            </a>
                                        </li>
                                        <li class="{{(request()->is('fetchexpire*')) ? 'active' :''}}">
                                            <a href="#" id="expr_products_btn"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">EXPIRE
                                                    PRODUCTS</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> -->
                            <li
                                class="{{(request()->is('customeraccountreport*'))
                                || (request()->is('supplieraccountreport*')) || (request()->is('transporteraccountreport*'))
                                || (request()->is('labouraccountreport*')) || (request()->is('empaccountreport*')) ? 'active' :''}}">
                                <a data-toggle="collapse" href="#subnav3" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Accounts</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse {{(request()->is('customeraccountreport*'))
                                || (request()->is('supplieraccountreport*')) || (request()->is('transporteraccountreport*'))
                                || (request()->is('labouraccountreport*')) || (request()->is('empaccountreport*')) ? 'show' :''}}"
                                    id="subnav3">
                                    <ul class="nav nav-collapse subnav">
                                        <li class="{{(request()->is('customeraccountreport*')) ? 'active' :''}}">
                                            <a href="{{route('customeraccountreport')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">Student
                                                    Account</span>
                                            </a>
                                        </li>
                                        <!--  <li class="{{(request()->is('supplieraccountreport*')) ? 'active' :''}}">
                                            <a href="{{route('supplieraccountreport')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">SUPPLIER
                                                    ACCOUNT</span>
                                            </a>
                                        </li>
                                        <li class="{{(request()->is('transporteraccountreport*')) ? 'active' :''}}">
                                            <a href="{{route('accountreports.transporteraccountreport')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">TRANSPORTER
                                                    ACCOUNT</span>
                                            </a>
                                        </li>
                                        <li class="{{(request()->is('labouraccountreport*')) ? 'active' :''}}">
                                            <a href="{{route('accountreports.labouraccountreport')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">LABOUR
                                                    ACCOUNT</span>
                                            </a>
                                        </li> -->
                                        <li class="{{(request()->is('empaccountreport*')) ? 'active' :''}}">
                                            <a href="{{route('empaccountreport')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">Employee
                                                    Account</span>
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </li>
                            <!-- <li class="{{(request()->is('allusersale*')) || (request()->is('singleusersale*'))
                                || (request()->is('salereturnreport*')) ? 'active' :''}}">
                                <a data-toggle="collapse" href="#subnav4" class="lightblue_inner  dropdown-content1">
                                    <span class="sub-item" style="color:black; font-size:16px;">SALES REPORTS</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse {{(request()->is('allusersale*')) || (request()->is('singleusersale*'))
                                    || (request()->is('salereturnreport*')) ? 'show' :''}}" id="subnav4">
                                    <ul class="nav nav-collapse subnav">
                                        <li class="{{(request()->is('allusersale*')) ? 'active' :''}}">
                                            <a href="{{route('allusersale')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">ALL USER
                                                    SALES</span>
                                            </a>
                                        </li>
                                        <li class="{{(request()->is('singleusersale*')) ? 'active' :''}}">
                                            <a href="{{route('singleusersale')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">SINGLE USER
                                                    SALES</span>
                                            </a>
                                        </li>
                                        <li class="{{(request()->is('salereturnreport*')) ? 'active' :''}}">
                                            <a href="{{route('salereturnreport')}}"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">SALE RETURN
                                                    REPORT</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="{{(request()->is('chequelistreport*')) ? 'active' :''}}">
                                <a href="{{route('chequelistreport')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">CHEQUE LIST</span>
                                </a>
                            </li> -->

                            <li class="{{(request()->is('profitlossreport*')) ? 'active' :''}}">
                                <a href="{{route('profitlossreport')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Profit Loss
                                        Report</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('expensereport*')) ? 'active' :''}}">
                                <a href="{{route('expensereport')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Expense Report</span>
                                </a>
                            </li>
                            <!-- <li class="{{(request()->is('fetchcapital*')) ? 'active' :''}}">
                                <a href="#" id="b_capital" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Business Capital Report</span>
                                </a>
                            </li> -->

                            <li class="{{(request()->is('allcustreports*')) ? 'active' :''}}">
                                <a href="{{route('reports.allcustreports')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Student Balances</span>
                                </a>
                            </li>

                            <!-- <li class="{{(request()->is('supp_payables*')) ? 'active' :''}}"
                                style="color:black; font-size:16px;">
                                <a href="{{route('supp_payables')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">SUPPLIER PAYABLES</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('cashregister*')) ? 'active' :''}}">
                                <a href="{{route('cashregister')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">CASH REGISTER</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('fetchalltradereport*')) ? 'active' :''}}">
                                <a href="#" id="print_trade_report" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">TRADE</span>
                                </a>
                            </li> -->
                            <li class="{{(request()->is('ledger*')) ? 'active' :''}}">
                                <a href="{{route('reports.ledger')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">General ledger</span>
                                </a>
                            </li>
                            <!-- <li class="{{(request()->is('orderreports*')) ? 'active' :''}}">
                                <a href="{{route('reports.orderreports')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">ORDER REPORTS</span>
                                </a>
                            </li> -->
                            <!-- <li class="{{(request()->is('dailybook*')) ? 'active' :''}}">
                                <a href="{{route('reports.dailybook')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">DAY BOOK</span>
                                </a>
                            </li> -->
                        </ul>
                    </div>
                </li>
                <li
                    class="nav-item 
                            {{ (request()->is('users*')) ||  (request()->is('rolesindex*')) || (request()->is('polist*')) || (request()->is('counsellorlist*')) ? 'active':''}}">
                    <a data-toggle="collapse" href="#manageusers" class="lightblue dropdown-content1"
                        style="color:black; font-size:16px;">
                        <i class="fa fa-users" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">SYSTEM USERS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('users*')) ||  (request()->is('rolesindex*')) || (request()->is('polist*')) || (request()->is('counsellorlist*'))
                            ? 'show':''}}" id="manageusers">
                        <ul class="nav nav-collapse">
                            <li class="{{(request()->is('users*')) ? 'active' :''}}">
                                <a href="{{route('users')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Users</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('rolesindex*')) ? 'active' :''}}">
                                <a href="{{route('roles.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Roles</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item 
                            {{ (request()->is('companies*')) || (request()->is('indexaccesscontrol*')) || (request()->is('cityedit*')) || (request()->is('towns*'))
                            ||   (request()->is('towns*')) || (request()->is('townlist*')) || (request()->is('statesedit*')) || (request()->is('cities*')) || (request()->is('townsedit*'))
                            || (request()->is('country*')) || (request()->is('editcountry*')) || (request()->is('countrylist*')) || (request()->is('state*'))
                            || (request()->is('indexgender*'))
                            || (request()->is('citieslist*')) || (request()->is('indexmarital*')) || (request()->is('indexlevels*')) || (request()->is('intake*')) || (request()->is('types*')) || (request()->is('indexdesignations*'))
                            ? 'active':''}}">
                    <a data-toggle="collapse" href="#maps2" class="lightblue dropdown-content1"
                        style="color:black; font-size:16px;">
                        <i class="fa fa-cog" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">CONFIGURATION</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('companies*')) || (request()->is('indexaccesscontrol*'))
                            ||  (request()->is('towns*')) || (request()->is('townlist*')) || (request()->is('cityedit*')) || (request()->is('towns*')) || (request()->is('cities*')) || (request()->is('townsedit*'))
                            || (request()->is('country*')) || (request()->is('editcountry*')) || (request()->is('statesedit*')) || (request()->is('countrylist*')) || (request()->is('state*'))
                            || (request()->is('indexgender*'))
                            || (request()->is('citieslist*')) || (request()->is('intake*')) || (request()->is('indexlevels*')) || (request()->is('indexmarital*')) || (request()->is('types*')) || (request()->is('indexdesignations*'))
                            ? 'show':''}}" id="maps2">
                        <ul class="nav nav-collapse">

                            <li class="{{(request()->is('companies*')) ? 'active' :''}}">
                                <a href="{{route('companies')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Business
                                        Variables</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('indexaccesscontrol*')) ? 'active' :''}}">
                                <a href="{{route('accesscontrols.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Access Control</span>
                                </a>
                            </li>
                            <li
                                class="{{(request()->is('countrylist*')) || (request()->is('country*')) || (request()->is('editcountry*'))? 'active' :''}}">
                                <a href="{{route('countries.countrylist')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Country</span>
                                </a>
                            </li>
                            <li
                                class="{{(request()->is('statelist*')) || (request()->is('statesedit*')) || (request()->is('state*'))? 'active' :''}}">
                                <a href="{{route('states.statelist')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">State</span>
                                </a>
                            </li>
                            <li
                                class="{{(request()->is('citieslist*')) || (request()->is('cityedit*')) || (request()->is('cities*')) ? 'active' :''}}">
                                <a href="{{route('cities.citieslist')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">City</span>
                                </a>
                            </li>
                            <li
                                class="{{(request()->is('townlist*')) || (request()->is('townsedit*')) || (request()->is('towns*')) ? 'active' :''}}">
                                <a href="{{route('townlist')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Town</span>
                                </a>
                            </li>
                            <li class="{{ (request()->is('indexdesignations*')) ? 'active':''}}">
                                <a href="{{route('indexdesignations')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Designation</span>
                                </a>
                            </li>
                            <li class="{{ (request()->is('intake*')) ? 'active':''}}">
                                <a href="{{route('intakes.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Intake</span>
                                </a>
                            </li>
                            <li class="{{ (request()->is('indexlevels*')) ? 'active':''}}">
                                <a href="{{route('levels.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Degree Level</span>
                                </a>
                            </li>
                            <li class="{{ (request()->is('indexmarital*')) ? 'active':''}}">
                                <a href="{{route('maritals.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Marital Status</span>
                                </a>
                            </li>
                            <li class="{{ (request()->is('indexgender*')) ? 'active':''}}">
                                <a href="{{route('genders.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Gender</span>
                                </a>
                            </li>
                            <li class="{{ (request()->is('types*')) ? 'active':''}}">
                                <a href="{{route('Type.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Degree Type</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li
                    class="nav-item 
                            {{  request()->is('editprofile/'.$userId) ||  (request()->is('passwords*')) || (request()->is('polist*')) || (request()->is('counsellorlist*')) ? 'active':''}}">
                    <a data-toggle="collapse" href="#settings" class="lightblue dropdown-content1"
                        style="color:black; font-size:16px;">
                        <i class="fas fa-gear" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">SETTINGS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{  request()->is('editprofile/'.$userId) ||  (request()->is('passwords*')) || (request()->is('polist*')) || (request()->is('counsellorlist*'))
                            ? 'show':''}}" id="settings">
                        <ul class="nav nav-collapse">
                            <li class="{{ request()->is('editprofile/'.$userId) ? 'active' :''}}">
                                <a href="{{ route('users.editprofile', ['id' => $userId])}}"
                                    class="lightblue_inner  dropdown-content1" style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Edit Profile</span>
                                </a>
                            </li>
                            <li class="{{(request()->is('passwords*')) ? 'active' :''}}">
                                <a href="{{route('passwords.edit', $pass->id)}}"
                                    class="lightblue_inner  dropdown-content1" style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Password Reset</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                @else
                @foreach($moduleaccess as $module)
                @if($module->mod_name == 'Profile' && $module->mod_status == 'Active')
                <li
                    class="nav-item  {{ (request()->is('expendituresindex*')) ||  (request()->is('indexstudent*')) || (request()->is('addpage*')) || (request()->is('candshow*')) || (request()->is('candedit*')) || (request()->is('bankprofile*')) || (request()->is('cashprofielindex*')) ? 'active':''}} ">
                    <a data-toggle="collapse" href="#base0" class="lightblue dropdown-content1 ">
                        <i class="fas fa-user-friends" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">PROFILE</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('expendituresindex*')) ||  (request()->is('indexstudent*')) || (request()->is('addpage*')) || (request()->is('candshow*')) || (request()->is('candedit*')) || (request()->is('bankprofile*')) || (request()->is('cashprofielindex*')) ? 'show':''}}"
                        id="base0">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Students' && $submodule->smod_status == 'Active')
                            <li
                                class="{{(request()->is('indexstudent*')) || (request()->is('addpage*')) || (request()->is('candshow*')) || (request()->is('candedit*')) ? 'active' :''}}">
                                <a href="{{route('students.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Students</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Expense Account' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('expendituresindex*')) ? 'active' :''}}">
                                <a href="{{route('expenditures.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Expense Account</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Cash Account' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('cashprofielindex*')) ? 'active' :''}}">
                                <a href="{{route('cashprofielindex')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Cash Account</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Bank Account' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('bankprofile*')) ? 'active' :''}}">
                                <a href="{{route('bankprofile.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Bank Account</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Human Resource' && $module->mod_status == 'Active')
                <li
                    class="nav-item  {{ (request()->is('indexemployeewithdraw*')) ||  (request()->is('employees*'))  ? 'active':''}} ">
                    <a data-toggle="collapse" href="#base" class="lightblue dropdown-content1 ">
                        <i class="fas fa-user-friends" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">HUMAN RESOURCE</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('indexemployeewithdraw*')) ||  (request()->is('employees*'))  ? 'show':''}}"
                        id="base">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Employees' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('employees*')) ? 'active' :''}}">
                                <a href="{{route('employees')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Employees</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Employee Withdraw' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('indexemployeewithdraw*')) ? 'active' :''}}">
                                <a href="{{route('indexemployeewithdraw')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Employee Withdraw</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Attendance' && $module->mod_status == 'Active')
                <li
                    class="nav-item  {{ (request()->is('allemployeeattendance*')) || (request()->is('indexemployeeattendance*')) ? 'active':''}} ">
                    <a data-toggle="collapse" href="#attendance" class="lightblue dropdown-content1 ">
                        <i class="fas fa-fingerprint" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">ATTENDANCE</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('allemployeeattendance*')) || (request()->is('indexemployeeattendance*')) ? 'show':''}}"
                        id="attendance">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'All Employee Attendance' && $submodule->smod_status ==
                            'Active')
                            <li class="{{(request()->is('allemployeeattendance*')) ? 'active' :''}}">
                                <a href="{{route('allemployeeattendance')}}" class="lightblue_inner dropdown-content1">
                                    <span class="sub-item" style="color:black; font-size:16px;">All Employee
                                        Attendance</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Employee Attendance List' && $submodule->smod_status ==
                            'Active')
                            <li class="{{(request()->is('indexemployeeattendance*')) ? 'active' :''}}">
                                <a href="{{route('indexemployeeattendance')}}"
                                    class="lightblue_inner dropdown-content1">
                                    <span class="sub-item" style="color:black; font-size:16px;">Employee Attendance
                                        List</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Applications' && $module->mod_status == 'Active')
                <li
                    class="nav-item  {{ (request()->is('applicationstudent*')) || (request()->is('processlist*'))? 'active':''}} ">
                    <a data-toggle="collapse" href="#maps22" class="lightblue dropdown-content1 ">
                        <i class="fas fa-clipboard" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">APPLICATIONS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('applicationstudent*')) || (request()->is('processlist*'))? 'show':''}}"
                        id="maps22">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Student Applications' && $submodule->smod_status == 'Active')
                            <li
                                class="{{(request()->is('applicationstudent*')) || (request()->is('processlist*'))? 'active' :''}}">
                                <a href="{{route('students.application')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Student
                                        Applications</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Application Process List' && $submodule->smod_status ==
                            'Active')
                            <li class="{{(request()->is('processlist*')) ? 'active' :''}}">
                                <a href="{{route('students.processlist')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Application
                                        Process List</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Payroll' && $module->mod_status == 'Active')
                <li
                    class="nav-item {{(request()->is('indexconfiguresalary*')) || (request()->is('indexemployeeloan*')) || (request()->is('indexcalendars*')) || (request()->is('indexsalarycycle*')) || (request()->is('receiveloan*')) ? 'active' :''}}">
                    <a data-toggle="collapse" href="#maps11" class="lightblue dropdown-content1 ">
                        <i class="fas fa-cart-plus" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">PAYROLL</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{(request()->is('indexconfiguresalary*')) || (request()->is('indexemployeeloan*')) || (request()->is('indexcalendars*')) || (request()->is('indexsalarycycle*')) || (request()->is('receiveloan*')) ? 'show' :''}}"
                        id="maps11">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Configure Salary' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('indexconfiguresalary*')) ? 'active' :''}}">
                                <a href="{{route('indexconfiguresalary')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Configure Salary</span>
                                </a>
                            </li>
                            @endif

                            @endforeach
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Calendar' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('indexcalendars*')) ? 'active' :''}}">
                                <a href="{{route('indexcalendars')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Calendar</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Salary Cycle' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('indexsalarycycle*')) ? 'active' :''}}">
                                <a href="{{route('indexsalarycycle')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Salary Cycle</span>
                                </a>
                            </li>
                            @endif

                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Institutions' && $module->mod_status == 'Active')
                <li
                    class="nav-item {{ (request()->is('unifeaturesadd*')) || (request()->is('featuresshow*')) || (request()->is('degreelist*')) || (request()->is('edituni*')) || (request()->is('showuni*')) || (request()->is('university*')) || (request()->is('unifeatureslist*'))  ||  (request()->is('list*')) ||  (request()->is('indexbranch*')) ||  (request()->is('unifeatureslist*')) ||  (request()->is('matchindex*'))||  (request()->is('schlrlist*'))||  (request()->is('courselist*')) ? 'active':''}}">
                    <a data-toggle="collapse" href="#formss" class="lightblue dropdown-content1">
                        <i class="fas fa-clock" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">INSTITUTIONS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('unifeaturesadd*')) || (request()->is('featuresshow*')) || (request()->is('degreelist*')) || (request()->is('edituni*')) || (request()->is('showuni*')) || (request()->is('university*')) || (request()->is('unifeatureslist*'))  ||  (request()->is('list*')) ||  (request()->is('indexbranch*')) ||  (request()->is('unifeatureslist*')) ||  (request()->is('matchindex*')) ||  (request()->is('schlrlist*')) ||  (request()->is('courselist*')) ? 'show':''}}"
                        id="formss">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Search Institutions' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('matchindex*')) ? 'active' :''}}">
                                <a href="{{route('matches.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Search
                                        Institutions</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Degree Programs List' && $submodule->smod_status
                            =='Active')
                            <li
                                class="{{(request()->is('unifeatureslist*')) || (request()->is('featuresshow*')) ? 'active' :''}}">
                                <a href="{{route('unifeatures.index')}}"
                                    class="pos-reg lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Degree Programs</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Institutes' && $submodule->smod_status == 'Active')
                            <li
                                class="{{(request()->is('list*')) || (request()->is('university*')) || (request()->is('edituni*')) || (request()->is('showuni*'))  ? 'active' :''}}">
                                <a href="{{route('universities.list')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Institutes</span>
                                </a>
                            </li>
                            @endif
                            <!-- @if($submodule->smod_name == 'Branch' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('indexbranch*')) ? 'active' :''}}">
                                <a href="{{route('branches.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Branch</span>
                                </a>
                            </li>
                            @endif -->
                            <!-- @if($submodule->smod_name == 'Degree' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('degreelist*')) ? 'active' :''}}">
                                <a href="{{route('degrees.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Degree</span>
                                </a>
                            </li>
                            @endif -->
                            @if($submodule->smod_name == 'Course' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('courselist*')) ? 'active' :''}}">
                                <a href="{{route('courses.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Course</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Scholarship' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('schlrlist*')) ? 'active' :''}}">
                                <a href="{{route('scholarships.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Scholarship</span>
                                </a>
                            </li>
                            @endif

                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Expenses' && $module->mod_status == 'Active')
                <li class="nav-item {{ (request()->is('expensecategories*')) ||  (request()->is('expenses*'))
                            ? 'active':''}}">
                    <a data-toggle="collapse" href="#maps1" class="lightblue dropdown-content1">
                        <i class="fas fa-line-chart" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">EXPENSES</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('expensecategories*')) ||  (request()->is('expenses*'))
                            ? 'show':''}}" id="maps1">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Expense Categories' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('expensecategories*')) ? 'active' :''}}">
                                <a href="{{route('expensecategories')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Expense
                                        Categories</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Manage Expenses' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('expenses*')) ? 'active' :''}}">
                                <a href="{{route('expenses')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Manage Expenses</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Accounts' && $module->mod_status == 'Active')
                <li class="nav-item {{
                    (request()->is('customeraccount*') 
                    || request()->is('customeraddpayview*')
                    || request()->is('bankacc*') 
                    || (request()->is('supplieraccount*') && !request()->is('supplieraccountreport*'))
                    || request()->is('journalindex*') 
                    || request()->is('cancelledjvinvoices*') 
                    || request()->is('transferpayment*') 
                    || request()->is('addpayment*') 
                    || request()->is('empaccount*')) ? 'active' : '' }}">

                    <a data-toggle="collapse" href="#maps" class="lightblue dropdown-content1">
                        <i class="fas fa-file-invoice-dollar" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">ACCOUNTS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ 
                            (request()->is('customeraccount*')  || request()->is('customeraddpayview*') 
                            || request()->is('bankacc*') 
                            || request()->is('supplieraccount*')
                            || request()->is('journalindex*') 
                            || request()->is('cancelledjvinvoices*') 
                            || request()->is('transferpayment*') 
                            || request()->is('labouraccount*') && (!request()->is('labouraccountreport*')) ||  
                            request()->is('addpayment*') ||  
                            request()->is('empaccount*')) ? 'show' : '' 
                        }}" id="maps">

                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Student Account' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('customeraccount*')  || request()->is('customeraddpayview*') 
                            || request()->is('bankacc*') 
                            || request()->is('supplieraccount*')
                            || request()->is('journalindex*') 
                            || request()->is('cancelledjvinvoices*') 
                            || request()->is('transferpayment*') 
                            || request()->is('labouraccount*') && (!request()->is('labouraccountreport*')) ||  
                            request()->is('addpayment*') ||  
                            request()->is('empaccount*')) ? 'active' :''}}">
                                <a data-toggle="collapse" href="#custaccount"
                                    class="lightblue_inner  dropdown-content1">
                                    <span class="sub-item" style="color:black; font-size:16px;">Student</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse {{(request()->is('customeraccount*')  || request()->is('customeraddpayview*') 
                            || request()->is('bankacc*') 
                            || request()->is('supplieraccount*')
                            || request()->is('journalindex*') 
                            || request()->is('cancelledjvinvoices*') 
                            || request()->is('transferpayment*') 
                            || request()->is('labouraccount*') && (!request()->is('labouraccountreport*')) ||  
                            request()->is('addpayment*') ||  
                            request()->is('empaccount*')) ? 'show' :''}}" id="custaccount">
                                    <ul class="nav nav-collapse subnav">
                                        <li
                                            class="{{(request()->is('customeraccount*')) && (!request()->is('customeraccountreport*')) ? 'active' :''}}">
                                            <a href="{{route('customeraccount')}}"
                                                class="lightblue_inner  dropdown-content1">
                                                <span class="sub-item"
                                                    style="color:black; font-size:16px;">Account</span>
                                            </a>
                                        </li>
                                        <!-- <li class="{{(request()->is('customeraddpayview*')) ? 'active' :''}}">
                                            <a href="{{route('customeraddpayview')}}"
                                                class="lightblue_inner  dropdown-content1">
                                                <span class="sub-item" style="color:black; font-size:16px;">ADD
                                                    PAYMENT</span>
                                            </a>
                                        </li> -->
                                        <!-- <li class="{{(request()->is('chqclearanceview*'))  ? 'active' :''}}">
                                            <a href="{{route('chqclearanceview')}}"
                                                class="lightblue_inner  dropdown-content1">
                                                <span class="sub-item" style="color:black; font-size:16px;">CHEQUE
                                                    CLEARANCE</span>
                                            </a>
                                        </li> -->
                                    </ul>
                                </div>
                            </li>
                            @endif

                            @if($submodule->smod_name == 'Employee Account' && $submodule->smod_status == 'Active')
                            <li
                                class="{{(request()->is('empaccount*')) && (!request()->is('empaccount*')) ? 'active' :''}}">
                                <a href="{{route('empaccount')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Employee</span>
                                </a>
                                <!-- <a href="{{route('combines')}}" class="lightblue_inner  dropdown-content1">
                                                <span class="sub-item" style="color:black; font-size:16px;">COMBINE</span>
                                            </a> -->
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Cash Account' && $submodule->smod_status == 'Active')
                            <li
                                class="{{(request()->is('cashacc*')) && (!request()->is('cashaccountprofilereport*')) && (!request()->is('cashaccountreport*')) ? 'active' :''}}">
                                <a href="{{route('cashprofile.cashacc')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Cash Account</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Bank Account' && $submodule->smod_status == 'Active')
                            <li
                                class="{{(request()->is('bankacc*')) && (!request()->is('bankaccountprofilereport*')) && (!request()->is('bankaccountreport*')) ? 'active' :''}}">
                                <a href="{{route('bank.bankacc')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Bank Account</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Payment' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('transferpayment*')) ? 'active' :''}}">
                                <a href="{{route('journals.transferpayment')}}"
                                    class="lightblue_inner  dropdown-content1" style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Payment</span>
                                </a>
                            </li>
                            @endif
                            @endforeach

                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Payments List' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('journalindex*')) ? 'active' :''}}">
                                <a href="{{route('journals.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Payment List</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Cancelled Payments' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('cancelledjvinvoices*')) ? 'active' :''}}">
                                <a href="{{route('cancelledjvinvoices')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Cancelled
                                        Payments</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Approved Payments' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('approvedpaymentlist*')) ? 'active' :''}}">
                                <a href="{{route('approvedpaymentlist')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Approved Payments</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Reports' && $module->mod_status == 'Active')
                <li class="nav-item {{(request()->is('fetchcustList*')) || (request()->is('custtype*')) || (request()->is('areawisecust*')) 
                    || (request()->is('stockreport*')) || (request()->is('fetchinactivecust*'))
                    || (request()->is('fetchsuppliers*')) || (request()->is('fetchemployees*'))
                    || (request()->is('productlist*')) || (request()->is('fetchreorder*'))
                    || (request()->is('fetchexpire*')) || (request()->is('customeraccountreport*'))
                    || (request()->is('supplieraccountreport*')) || (request()->is('transporteraccountreport*'))
                    || (request()->is('labouraccountreport*')) || (request()->is('empaccountreport*'))
                    || (request()->is('allusersale*')) || (request()->is('singleusersale*'))
                    || (request()->is('salereturnreport*')) || (request()->is('chequelistreport*'))
                    || (request()->is('profitlossreport*')) || (request()->is('expensereport*'))
                    || (request()->is('fetchcapital*')) || (request()->is('allcustreports*'))
                    || (request()->is('supp_payables*')) || (request()->is('cashregister*'))
                    || (request()->is('fetchalltradereport*')) || (request()->is('ledger*'))
                    || (request()->is('orderreports*')) || (request()->is('fetchalltradereport*'))
                    || (request()->is('dailybook*'))
                    ? 'active' :''}}">
                    <a data-toggle="collapse" href="#submenu" class="lightblue dropdown-content1"
                        style="color:black; font-size:16px;">
                        <i class="fas fa-copy" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">REPORTS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{(request()->is('fetchcustList*')) || (request()->is('custtype*')) || (request()->is('areawisecust*')) 
                        || (request()->is('stockreport*')) || (request()->is('fetchinactivecust*'))
                        || (request()->is('fetchsuppliers*')) || (request()->is('fetchemployees*'))
                        || (request()->is('productlist*')) || (request()->is('fetchreorder*'))
                        || (request()->is('fetchexpire*')) || (request()->is('customeraccountreport*'))
                        || (request()->is('supplieraccountreport*')) || (request()->is('transporteraccountreport*'))
                        || (request()->is('labouraccountreport*')) || (request()->is('empaccountreport*'))
                        || (request()->is('allusersale*')) || (request()->is('singleusersale*'))
                        || (request()->is('salereturnreport*')) || (request()->is('chequelistreport*'))
                        || (request()->is('profitlossreport*')) || (request()->is('expensereport*'))
                        || (request()->is('fetchcapital*')) || (request()->is('allcustreports*'))
                        || (request()->is('supp_payables*')) || (request()->is('cashregister*'))
                        || (request()->is('fetchalltradereport*')) || (request()->is('ledger*'))
                        || (request()->is('orderreports*')) || (request()->is('fetchalltradereport*'))
                        || (request()->is('dailybook*')) ? 'show' :''}}" id="submenu">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Profile' && $submodule->smod_status == 'Active')
                            <li
                                class="{{(request()->is('fetchcustList*')) || (request()->is('areawisecust*'))
                                || (request()->is('custtype*')) || (request()->is('fetchinactivecust*')) 
                                || (request()->is('fetchsuppliers*')) || (request()->is('fetchemployees*')) ? 'active' :''}}">
                                <a data-toggle="collapse" href="#subnav1" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">PROFILE</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse {{(request()->is('fetchcustList*')) || (request()->is('areawisecust*'))
                                    || (request()->is('custtype*')) || (request()->is('fetchinactivecust*')) 
                                    || (request()->is('fetchsuppliers*')) || (request()->is('fetchemployees*')) ? 'show' :''}}"
                                    id="subnav1">
                                    <ul class="nav nav-collapse subnav">
                                        <li class="{{(request()->is('fetchcustList*')) ? 'active' :''}}">
                                            <a href="#" id="print_cust_report"
                                                class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">STUDENT
                                                    LIST</span>
                                            </a>
                                        </li>

                                        <li class="{{(request()->is('fetchemployees*')) ? 'active' :''}}">
                                            <a href="#" id="print_emp_report" class="lightblue_inner  dropdown-content1"
                                                style="color:black; font-size:16px;">
                                                <span class="sub-item" style="color:black; font-size:16px;">EMPLOYEE
                                                    LIST</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            @endif

                            @if($submodule->smod_name == 'Profit Loss Report' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('profitlossreport*')) ? 'active' :''}}">
                                <a href="{{route('profitlossreport')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">PROFIT LOSS
                                        REPORT</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Expense Report' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('expensereport*')) ? 'active' :''}}">
                                <a href="{{route('expensereport')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">EXPENSE REPORT</span>
                                </a>
                            </li>
                            @endif

                            @if($submodule->smod_name == 'Student Balances' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('allcustreports*')) ? 'active' :''}}">
                                <a href="{{route('reports.allcustreports')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">STUDENT BALANCES</span>
                                </a>
                            </li>
                            @endif

                            @if($submodule->smod_name == 'General Ledger' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('ledger*')) ? 'active' :''}}">
                                <a href="{{route('reports.ledger')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">GENERAL LEDGER</span>
                                </a>
                            </li>
                            @endif

                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'System Users' && $module->mod_status == 'Active')
                <li
                    class="nav-item 
                            {{ (request()->is('users*')) ||  (request()->is('rolesindex*')) || (request()->is('polist*')) || (request()->is('counsellorlist*')) ? 'active':''}}">
                    <a data-toggle="collapse" href="#manageusers" class="lightblue dropdown-content1"
                        style="color:black; font-size:16px;">
                        <i class="fa fa-users" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">SYSTEM USERS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('users*')) ||  (request()->is('rolesindex*')) || (request()->is('polist*')) || (request()->is('counsellorlist*'))
                            ? 'show':''}}" id="manageusers">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Users' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('users*')) ? 'active' :''}}">
                                <a href="{{route('users')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Users</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Roles' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('rolesindex*')) ? 'active' :''}}">
                                <a href="{{route('roles.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Roles</span>
                                </a>
                            </li>
                            @endif

                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Configurations' && $module->mod_status == 'Active')
                <li class="nav-item 
                            {{  (request()->is('companies*')) || (request()->is('indexaccesscontrol*')) 
                            ||  (request()->is('towns*')) || (request()->is('townlist*'))
                            || (request()->is('country*')) || (request()->is('indexmarital*')) || (request()->is('indexlevels*')) || (request()->is('countrylist*')) || (request()->is('state*'))
                            || (request()->is('indexgender*'))
                            || (request()->is('addschlr*')) || (request()->is('intake*')) || (request()->is('indexdesignations*')) || (request()->is('types*'))
                            ? 'active':''}}">
                    <a data-toggle="collapse" href="#maps2" class="lightblue dropdown-content1"
                        style="color:black; font-size:16px;">
                        <i class="fa fa-cog" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">CONFIGURATION</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('indexaccesscontrol*'))
                            ||  (request()->is('towns*')) || (request()->is('townlist*'))
                            || (request()->is('country*')) || (request()->is('countrylist*')) || (request()->is('state*'))
                            || (request()->is('indexgender*'))
                            || (request()->is('addschlr*')) || (request()->is('intake*')) || (request()->is('types*')) || (request()->is('indexmarital*')) || (request()->is('indexlevels*')) || (request()->is('indexdesignations*'))
                            ? 'show':''}}" id="maps2">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)

                            @if($submodule->smod_name == 'Business Variables' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('companies*')) ? 'active' :''}}">
                                <a href="{{route('companies')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Business
                                        Variables</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Access Control' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('indexaccesscontrol*')) ? 'active' :''}}">
                                <a href="{{route('accesscontrols.index')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Access Control</span>
                                </a>
                            </li>
                            @endif

                            @if($submodule->smod_name == 'Country' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('countrylist*')) ? 'active' :''}}">
                                <a href="{{route('countries.countrylist')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Country</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'State' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('statelist*')) ? 'active' :''}}">
                                <a href="{{route('states.statelist')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">State</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'City' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('citieslist*')) ? 'active' :''}}">
                                <a href="{{route('cities.citieslist')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">City</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Town' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('townlist*')) ? 'active' :''}}">
                                <a href="{{route('townlist')}}" class="lightblue_inner dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Town</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Designation' && $submodule->smod_status == 'Active')
                            <li class="{{ (request()->is('indexdesignations*')) ? 'active':''}}">
                                <a href="{{route('indexdesignations')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Designation</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Intake' && $submodule->smod_status == 'Active')
                            <li class="{{ (request()->is('intake*')) ? 'active':''}}">
                                <a href="{{route('intakes.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Intake</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Degree Level' && $submodule->smod_status == 'Active')
                            <li class="{{ (request()->is('indexlevels*')) ? 'active':''}}">
                                <a href="{{route('levels.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Degree Level</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Marital Status' && $submodule->smod_status == 'Active')
                            <li class="{{ (request()->is('indexmarital*')) ? 'active':''}}">
                                <a href="{{route('maritals.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Marital Status</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Gender' && $submodule->smod_status == 'Active')
                            <li class="{{ (request()->is('indexgender*')) ? 'active':''}}">
                                <a href="{{route('genders.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Gender</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Degree Type' && $submodule->smod_status == 'Active')
                            <li class="{{ (request()->is('types*')) ? 'active':''}}">
                                <a href="{{route('Type.index')}}" class="lightblue_inner  dropdown-content1"
                                    style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Degree Type</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @if($module->mod_name == 'Settings' && $module->mod_status == 'Active')
                <li
                    class="nav-item 
                            {{ (request()->is('editprofile*')) ||  (request()->is('passwords*')) || (request()->is('polist*')) || (request()->is('counsellorlist*')) ? 'active':''}}">
                    <a data-toggle="collapse" href="#settings" class="lightblue dropdown-content1"
                        style="color:black; font-size:16px;">
                        <i class="fa fa-cog" style="color:black; font-size:16px;"></i>
                        <p style="color:black; font-size:16px;">SETTINGS</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ (request()->is('editprofile*')) ||  (request()->is('passwords*')) || (request()->is('polist*')) || (request()->is('counsellorlist*'))
                            ? 'show':''}}" id="settings">
                        <ul class="nav nav-collapse">
                            @foreach($submoduleaccess as $submodule)
                            @if($submodule->smod_name == 'Edit Profile' && $submodule->smod_status == 'Active')
                            <li class="{{ request()->is('editprofile/'.$userId) ? 'active' :''}}">
                                <a href="{{ route('users.editprofile', ['id' => $userId])}}"
                                    class="lightblue_inner  dropdown-content1" style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Edit Profile</span>
                                </a>
                            </li>
                            @endif
                            @if($submodule->smod_name == 'Password Reset' && $submodule->smod_status == 'Active')
                            <li class="{{(request()->is('passwords*')) ? 'active' :''}}">
                                <a href="{{route('passwords.edit', $pass->id)}}"
                                    class="lightblue_inner  dropdown-content1" style="color:black; font-size:16px;">
                                    <span class="sub-item" style="color:black; font-size:16px;">Password Reset</span>
                                </a>
                            </li>
                            @endif

                            @endforeach
                        </ul>
                    </div>
                </li>
                @endif
                @endforeach
                @endif

                <!-- <li class="mx-4 mt-2">
					<a href="http://themekita.com/atlantis-bootstrap-dashboard.html" class="btn btn-primary btn-block"><span class="btn-label mr-2"> <i class="fa fa-heart"></i> </span>Buy Pro</a> 
				</li> -->
            </ul>

        </div>
        <div class="copyright text-center font-weight-bold" style="color:black; font-weight: bold;">
            Developed with &nbsp;<i class="fa fa-heart heart text-danger"></i>&nbsp; by &nbsp;
            <a href="https://technicmentors.com/" target="_blank" style="font-weight: bold;">Technic Mentors</a>
        </div>
        <br>
    </div>
</div>
<style>
.nav-item::after {
    content: '';
    display: block;
    width: 0px;
    height: 2px;
    /* lightsteelblue */
    background: #000;
    transition: 0.4s
}

.nav-item:hover::after {
    width: 100%
}

.navbar .navbar-nav .nav-link {
    color: solid black;
    font-size: 1.1em;

}

.lightblue1 {
    background-color: rgb(203, 218, 238);
    color: solid black;
    border-left: 2px solid black;
}

.dropdown-content1 {


    margin: 0px;
    box-shadow: 0px 1px 1px 0px rgba(0, 0, 0, 0.1);
    z-index: 1;
}

.lightblue:hover {

    background-color: rgb(234, 237, 241);
    color: solid black;
    /* border-left:2px solid #6E11B0; */

}

.lightblue_inner:hover {

    background-color: rgb(234, 237, 241);
    color: solid black;
    border-left: 2px solid black;

}

/* --- ACCORDION FIXES --- */
.sidebar a,
.sidebar .nav-link,
.sidebar .nav-link:hover,
.sidebar .nav-link:focus,
.sidebar .nav-link:active {
  text-decoration: none !important;
  border: none !important;
  outline: none !important;
  box-shadow: none !important;
}


</style>
<!-- End Sidebar -->