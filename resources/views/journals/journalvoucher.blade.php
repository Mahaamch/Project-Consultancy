@extends('layouts.master')
@section('content')
<div class="content">
    <div class="page-inner pt-1 pl-3">
        <div class="page-header m-0">
            <h4 class="page-title">Journal Voucher</h4>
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
                    <a href="#">Journal Voucher</a>
                </li>

            </ul>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" id="addform">
                    @csrf
                    <input type="hidden" value="Both" name="cash_type" class="form-control form-control-sm">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <label for="fname">Voucher Type &nbsp;<span class="text-danger">*</span></label>
                                        <select name="transaction_type" id="transaction_type"
                                            class="form-control form-control-sm" required>
                                            <option value="">Please Select</option>
                                            <option value="JV">JV</option>
                                            <option value="Cash Paid">Cash Paid</option>
                                            <option value="Cash Received">Cash Received</option>
                                            <option value="Bank Received">Bank Received</option>
                                            <option value="Bank Paid">Bank Paid</option>
                                            <option value="Expense">Expense</option>

                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="fname">Payment Type<span class="text-danger">*</span></label>
                                        <select name="payment_type" class="form-control form-control-sm" required>
                                            <option value="">Please Select</option>
                                            @foreach($payment_type as $list)
                                            <option value="{{$list->type_name}}">{{$list->type_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="fname">Payment Instrument#<span class="text-danger">*</span></label>
                                        <input type="text" name="paymentinstrumentnumber"
                                            class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="fname">Bank<span class="text-danger">*</span></label>
                                        <select name="bank" class="form-control form-control-sm" required>
                                            <option value="">Please Select</option>
                                            @foreach($bank as $list)
                                            <option value="{{$list->short_name}}">{{$list->short_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Branch Code/Area <span class="text-danger">*</span></label>
                                        <input type="text" name="branchcode" class="form-control form-control-sm"
                                            required>
                                    </div>
                                    <div class="col-md-12">
                                        <hr>
                                        <b>Depositer Details</b>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Depositer Name <span class="text-danger">*</span></label>
                                        <input type="text" name="dep_name" class="form-control form-control-sm"
                                            required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Depositer CNIC# <span class="text-danger">*</span></label>
                                        <input type="text" name="dep_cnic" max="13" pattern="^\d{5}-\d{7}-\d{1}$"
                                            data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X"
                                            class="form-control form-control-sm" placeholder="Depositer CNIC" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Depositer Contact# <span class="text-danger">*</span></label>
                                        <input type="text" name="depositer_contact"
                                            data-inputmask="'mask': '9999-9999999'" class="form-control form-control-sm"
                                            placeholder="Depositer Contact" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="invoice_no">Invoice
                                                No.</label>
                                            <input type="text" readonly id="invoice_no" name="invoice_no"
                                                class="form-control form-control-sm" placeholder="JV-00" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="fname">Date &nbsp;<span class="text-danger">*</span></label>
                                            <input type="date" name="date" value="{{$mytime}}"
                                                class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-md-4"></div>
                                        <div class="col-md-12">
                                            <b>Account Details</b>
                                            <hr>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Debit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="deb_user_id" id="deb_user_id"
                                                class="form-control form-control-sm" required>
                                                <option value="">Please Select</option>
                                                @foreach($user as $list)
                                                <option value="{{$list->id}}">{{$list->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <input type="hidden" name="debiter_id" id="debiter_id">
                                        <input type="hidden" name="debiter_role" id="debiter_role">
                                        <div class="col-md-6">
                                            <label for="fname">Credit Account Name<span
                                                    class="text-danger">*</span></label>
                                            <select name="cred_user_id" id="cred_user_id"
                                                class="form-control form-control-sm" required>
                                                <option value="">Please Select</option>
                                                @foreach($user as $list)
                                                <option value="{{$list->id}}">{{$list->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <input type="hidden" name="credit_id" id="credit_id">
                                        <input type="hidden" name="credit_role" id="credit_role">
                                        <div class="col-md-6">
                                            <label for="fname">Sale Point + Balance </label>
                                            <input type="text" class="form-control form-control-sm" id="debitsalepoint"
                                                readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Sale Point + Balance </label>
                                            <input type="text" class="form-control form-control-sm" id="creditsalepoint"
                                                readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Description </label>
                                            <input type="text" class="form-control form-control-sm" name="description">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="fname">Amount <span class="text-danger">*</span></label>
                                            <input type="text" name="amount" class="form-control form-control-sm"
                                                required>
                                        </div>
                                        <div class="col-md-12">
                                            <center>
                                                <br>
                                                <div class="modal-footer" id="addpaymentmodal-footer">
                                                    <button type="submit" class="btn btn-sm btn-primary"
                                                        id="add_btn">Add
                                                        Payment</button>
                                                </div>
                                            </center>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="row">
                    <div class="col-md-12">
                        <table class=" table-sm table-bordered  " style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr#</th>
                                    <th>Debit Account</th>
                                    <th>Credit Account</th>
                                    <th>Payment Type</th>
                                    <th>Payment Instrument#</th>
                                    <th>Bank</th>
                                    <th>Branch Code/Area</th>
                                    <th>Description</th>
                                    <th>Debit Amount</th>
                                    <th>Credit Amount</th>
                                </tr>
                            </thead>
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