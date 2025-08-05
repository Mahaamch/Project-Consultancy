<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupplierAccount;
use App\Models\CashFlow;
use App\Models\InvoiceNo;
use App\Models\ChequeInfo;
use App\Models\TblCashFlow;
use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DB;
class SupplieraccountController extends Controller
{
    public function supplieraccount()
    {
        return view('supplieraccount.account');
    }
    public function supplieraddpayview()
    {
        return view('supplieraccount.addpayment');
    }
    public function addsuppcashpayment(Request $request)
    {
        $name=Supplier::select('supp_name')->find($request->supplier);
        $prev_balance=DB::table('supplier_accounts')
        ->select('id')
        ->where('supp_id','=',$request->supplier)       
        ->sum('balance');
        $type="Payment Received";
        if($request->pay_type=="paid_by_company")
        {
            $type="Payment Withdraw";
        }
        $count=InvoiceNo::count();
        if($count==0)
        { 
         $add_inv=new InvoiceNo;
         $add_inv->supp_acc_invoice_no=1;
         $add_inv->save();
        }else if($count==1)
        {
         $add_inv=InvoiceNo::find(1);
         $add_inv->supp_acc_invoice_no=$add_inv->supp_acc_invoice_no+1;
         $add_inv->update();
        }
        $inv_no=InvoiceNo::select('supp_acc_invoice_no')->first();
        $invoice_no="SP-".$inv_no->supp_acc_invoice_no;
        $paid_amount=0;
        $total_bill=0;
        $balance=0;
        if($request->pay_type=="received_in_company")
        {$total_bill=$request->amount;
         $balance=$request->amount;
        }
        else if($request->pay_type=="paid_by_company")
        {$paid_amount=$request->amount;
         $balance=0-$request->amount;
        }
        $supp_account=new SupplierAccount();
        $supp_account->total_bill_amount=$total_bill;
        $supp_account->paid_amount=$paid_amount;
        $supp_account->supp_invoice_no=$invoice_no;
        $supp_account->supp_id=$request->supplier;
        $supp_account->payment_method="By Cash";
        $supp_account->payment_type=$type;
        $supp_account->supp_acc_date=$request->supp_acc_date;
        $supp_account->balance=$balance;
        $supp_account->save();

         // fetch from supplier
         $supplier  = Supplier::where('id','=',$request->supplier)->latest('id')->first();
         // add data into tblcashflow 
         $cashflow = new TblCashFlow();
         $cashflow->invoice_no = $invoice_no;
        
         if ($request->pay_type == 'received_in_company') 
         {
             $cashflow->total = $total_bill;
             $cashflow->cash_in = $total_bill;
             $cashflow->cash_out = 0;
             $cashflow->balance =$total_bill - $total_bill;
         }
         else
         {
             $cashflow->total =   $paid_amount;
             $cashflow->cash_in = 0;
             $cashflow->cash_out =   $paid_amount;
             $cashflow->balance = $paid_amount - $paid_amount;
         }
         
         $cashflow->party = $supplier ->supp_name;
         $cashflow->type = 'Add Supplier Payemnt';
         $cashflow->date = Carbon::now()->format('Y-m-d');
        
         $cashflow->save();
        $content=
        '<div class="col-md-12 mt-4">
            <div class="panel panel-default">
                <div class="panel-heading d-flex">
                    <h3 class="panel-title mx-auto"><strong><u id="rpt_name">Supplier Payment</u></strong></h3>
                </div>
                <div class="col-lg mb-4">
                    <table class="table-sm table-condensed table-bordered mx-auto">
                        <tbody>
                            <tr>
                                <td><b>Date :</b></td>
                                <td class="text-right pl-4">'.Carbon::parse($request->supp_acc_date)->format('d-M-Y').'</td>
                            </tr>
                            <tr>
                                <td><b>Supplier Name :</b></td>
                                <td class="text-right pl-4">'.$name->supp_name.'</td>
                            </tr>
                            <tr>
                                <td><b>Payment :</b></td>
                                <td class="text-right pl-4">'.$request->amount.'</td>
                            </tr>
                            <tr>
                                <td><b>Previous Balance :</b></td>
                                <td class="text-right pl-4">'.$prev_balance.'</td>
                            </tr>
                            <tr>
                                <td><b>Net Balance :</b></td>
                                <td class="text-right pl-4">'.$prev_balance+$balance.'</td>
                            </tr>
                            <tr>
                                <td><b>Payment Type :</b></td>
                                <td class="text-right pl-4">'.$type.'</td>
                            </tr>
                            <tr>
                                <td><b>Payment Method :</b></td>
                                <td class="text-right pl-4">By Cash</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <footer style="bottom:0;height:100%">
                    <center>
                        <strong> Software Developed </strong><small>with love by</small><strong>Technic Mentors</strong>&nbsp;|&nbsp; 0300-4900046
                    </center>
                </footer>
            </div>
        </div>';
        return response()->json(['status'=>200,'content'=>$content]);  
    }
    //cheque payment
    public function addsuppchqpayment(Request $request)
    {

        $name=Supplier::select('supp_name')->find($request->supplier);
        $prev_balance=DB::table('supplier_accounts')
        ->select('id')
        ->where('supp_id','=',$request->supplier)       
        ->sum('balance');
        $type="Received In Company";
        if($request->pay_type=="paid_by_company")
        {
            $type="Paid by Company";
        }

        $count=InvoiceNo::count();
        if($count==0)
        { 
         $add_inv=new InvoiceNo;
         $add_inv->supp_acc_invoice_no=1;
         $add_inv->save();
        }else if($count==1)
        {
         $add_inv=InvoiceNo::find(1);
         $add_inv->supp_acc_invoice_no=$add_inv->supp_acc_invoice_no+1;
         $add_inv->update();
        }
        $inv_no=InvoiceNo::select('supp_acc_invoice_no')->first();
        $invoice_no="CHP-".$inv_no->supp_acc_invoice_no;
        $paid_amount=0;
        $total_bill=0;
        $balance=0;
        if($request->pay_type=="paid_by_company")
        {$paid_amount=$request->amount;
         $balance=0-$request->amount;
        }
        else if($request->pay_type=="received_in_company")
        {$total_bill=$request->amount;
         $balance=$request->amount;
        }
        $chq_info=new ChequeInfo();
        $chq_info->supp_id=$request->supplier;
        $chq_info->user_id=Auth::user()->id;
        $chq_info->chq_number=$request->chq_number;
        $chq_info->chq_amount=$request->amount;
        $chq_info->status='Due';
        $chq_info->note=$request->note;
        $chq_info->chq_date=$request->supp_chq_date;
        $chq_info->payment_method=$request->pay_type;
        $chq_info->save();

       // fetch from supplier
       $supplier  = Supplier::where('id','=',$request->supplier)->latest('id')->first();
       // add data into tblcashflow 
       $cashflow = new TblCashFlow();
       $cashflow->invoice_no = $invoice_no;
      
       if ($request->pay_type == 'received_in_company') 
       {
           $cashflow->total = $total_bill;
           $cashflow->cash_in = $total_bill;
           $cashflow->cash_out = 0;
           $cashflow->balance =$total_bill - $total_bill;
       }
       else
       {
           $cashflow->total =   $paid_amount;
           $cashflow->cash_in = 0;
           $cashflow->cash_out =   $paid_amount;
           $cashflow->balance = $paid_amount - $paid_amount;
       }
       
       $cashflow->party = $supplier ->supp_name;
       $cashflow->type = 'Supplier Cheque';
       $cashflow->date = Carbon::now()->format('Y-m-d');
      
       $cashflow->save();
        
        $content='<div class="col-md-12 mt-4">
            <div class="panel panel-default">
                <div class="panel-heading d-flex">
                    <h3 class="panel-title mx-auto"><strong><u id="rpt_name">Customer Payment</u></strong></h3>
                </div>
                <div class="col-lg mb-4">
                    <table class="table-sm table-bordered table-condensed mx-auto">
                        <tbody>
                            <tr>
                                <td><b>Date :</b></td>
                                <td class="text-right pl-4">'.Carbon::parse($request->supp_chq_date)->format('d-M-Y').'</td>
                            </tr>
                            <tr>
                                <td><b>Cheque Number :</b></td>
                                <td class="text-right pl-4">'.$request->chq_number.'</td>
                            </tr>
                            <tr>
                                <td><b>Customer Name :</b></td>
                                <td class="text-right pl-4">'.$name->supp_name.'</td>
                            </tr>
                            <tr>
                                <td><b>Payment :</b></td>
                                <td class="text-right pl-4">'.$request->amount.'</td>
                            </tr>
                            <tr>
                                <td><b>Previous Balance :</b></td>
                                <td class="text-right pl-4">'.$prev_balance.'</td>
                            </tr>
                            <tr>
                                <td><b>Check Status :</b></td>
                                <td class="text-right pl-4">Unpaid</td>
                            </tr>
                            <tr>
                                <td><b>Payment Type :</b></td>
                                <td class="text-right pl-4">'.$type.'</td>
                            </tr>
                            <tr>
                                <td><b>Payment Method :</b></td>
                                <td class="text-right pl-4">By Cheque</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <footer style="bottom:0;height:100%">
                    <center>
                        <strong> Software Developed </strong><small>with love by</small><strong>Technic Mentors</strong>&nbsp;|&nbsp; 0300-4900046
                    </center>
                </footer>
            </div>
        </div>';
        return response()->json(['status'=>200,'content'=>$content]);  
    }
    public function singlesupplieraccountwithoutdetail(Request $request)
    {
        $output='';
        $total_bill_amount=0;
        $total_paid_amount=0;
        $total_balance=0;
        $chq_total=0;
        $pre_balance=0;
        //count the unpaid cheques
        $from = $request->from;
        $to = $request->to;
        $supplier = $request->supplier_id;
        if (!empty($supplier)) 
        {
            $no_of_chqs = DB::table('cheque_infos')
                ->where('supp_id', '=', $supplier)
                ->where('status', '=', 'Due')
                ->count();
        
            $chq = DB::table('cheque_infos')
                ->select(DB::raw("SUM(chq_amount) as chq_amount"))
                ->where('supp_id', '=', $supplier)
                ->where('status', '=', 'Due')
                ->get();
        
            if ($chq[0]->chq_amount) {
                $chq_total = $chq[0]->chq_amount;
            }
        
            // single customer
            $cust = SupplierAccount::where('supp_id', '=', $supplier)
                ->get();
        }
        if (!empty($from) && !empty($to) && !empty($supplier))  
        {
            $no_of_chqs = DB::table('cheque_infos')
            ->where('supp_id', '=', $supplier)
            ->where('created_at', '>=', $from)
            ->where('created_at', '<=',$to)
            ->where('status', '=', 'Due')
            ->count();
    
            $chq = DB::table('cheque_infos')
            ->select(DB::raw("SUM(chq_amount) as chq_amount"))
            ->where('supp_id', '=', $supplier)
            ->where('created_at', '>=', $from)
            ->where('created_at', '<=',$to)
            ->where('status', '=', 'Due')
            ->get();
    
            if ($chq[0]->chq_amount) {
                $chq_total = $chq[0]->chq_amount;
            }
    
            // single customer
            $cust = SupplierAccount::where('supp_id', '=', $supplier)
            ->where('created_at', '>=', $from)
            ->where('created_at', '<=',$to)
            ->get();
        }
            $output .='<table id="fetch-supplier-accounts" class="display   table-bordered table-sm   example" style="width:100%">
            <thead>
                <tr>
                <th style="font-size:13px">Sr#</th>
                <th style="font-size:13px">Invoice#</th>
                <th style="font-size:13px">Date</th>
                <th style="font-size:13px">Payable</th>
                <th style="font-size:13px">Paid</th>
                <th style="font-size:13px">Balance</th>
                <th style="font-size:13px">Pre Balance</th>
                <th style="font-size:13px">Total</th>
                <th style="font-size:13px">Type</th>
                <th style="font-size:13px"> Method</th>
                </tr>
            </thead>
            <tbody>';
            if($cust->count()>0)
            {
                foreach($cust as $key=> $custdata)
                { 
                    $cust_acc=SupplierAccount::
                    where('supp_id','=',$custdata->supp_id)
                    ->where('id','<',$custdata->id)
                    ->sum('balance');
                    
                    $pre_balance=$cust_acc;
                    $type="Payment Received";
                    if($custdata->payment_type=="paid_by_company")
                    {
                        $type="Payment Withdraw";
                    }
                    
                    
                    $total_bill_amount+=$custdata->total_bill_amount;
                    $total_paid_amount+=$custdata->paid_amount;
                    $total_balance+=$custdata->balance;
                    $output .='<tr>
                    <td>'.($key+1).'</td>
                    <td>'.$custdata->supp_invoice_no.'</td>
                    <td>'.Carbon::parse($custdata->supp_acc_date)->format('d-M-Y').'</td>
                    <td>'.$custdata->total_bill_amount.'</td>
                    <td>'.$custdata->paid_amount.'</td>
                    <td>'.$custdata->balance.'</td>
                    <td>'.$pre_balance.'</td>
                    <td>'.($custdata->balance+$pre_balance).'</td>
                    <td>'.$custdata->payment_type.'</td>
                    <td>'.$custdata->payment_method.'</td>
                    </tr>';
                }
            }
            $output .='</tbody></table>
            <hr>
            <div class="ml-4 ">
                <h5 class="mb-2"><strong>No of Unpaid Cheques : &nbsp; <small class="p-4">'.$no_of_chqs.'</small><strong></h5>
                <div class="d-flex">
                    <h5 class="mb-2"><strong>Unpaid Cheques Amount : &nbsp;&nbsp;&nbsp; <small>'.$chq_total.'</small><strong></h5>
                    <button class="btn btn-primary btn-xs mt--2 ml-4" id="addcat" data-toggle="modal" data-target="#chequeclearancemodal">View Detail</button>
                </div>
                <h5 class="mb-2"><strong>Total Receiveables : &nbsp; <small class="p-5">'.$total_bill_amount.'</small><strong></h5>
                <h5 class="mb-2"><strong>Total Received &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp&nbsp;: &nbsp; <small class="p-5">'.$total_paid_amount.'</small><strong></h5>
                <h5 ><strong>Net Receiveables &nbsp;&nbsp;&nbsp;: &nbsp; <small class="p-5">'.$total_balance.'</small><strong></h5>
            </div>
            <br>';
        echo $output;
    }
    //fetch accounts data 
    public function singlesupplieraccount(Request $request)
    {
        $output = '';
        $total_bill_amount = 0;
        $total_paid_amount = 0;
        $total_balance = 0;
        $chq_total = 0;
        $pre_balance = 0;
        $from = $request->from;
        $to = $request->to;
        $supplier = $request->supplier_id;
        if (!empty($supplier)) 
        {
            $no_of_chqs = DB::table('cheque_infos')
                ->where('supp_id', '=', $request->supplier_id)
                ->where('status', '=', 'Due')
                ->count();
        
            $chq = DB::table('cheque_infos')
                ->select(DB::raw("SUM(chq_amount) as chq_amount"))
                ->where('supp_id', '=', $request->supplier_id)
                ->where('status', '=', 'Due')
                ->get();
        
            if ($chq[0]->chq_amount) {
                $chq_total = $chq[0]->chq_amount;
            }
        
            // single customer
            $account = SupplierAccount::where('supp_id', '=', $request->supplier_id)
                ->get();
        }
        if (!empty($from) && !empty($to) && !empty($supplier))  
        {
            $no_of_chqs = DB::table('cheque_infos')
            ->where('supp_id', '=', $request->supplier_id)
            ->where('created_at', '>=', Carbon::parse($request->from)->startOfDay())
            ->where('created_at', '<=', Carbon::parse($request->to)->endOfDay())
            ->where('status', '=', 'Due')
            ->count();
    
            $chq = DB::table('cheque_infos')
            ->select(DB::raw("SUM(chq_amount) as chq_amount"))
            ->where('supp_id', '=', $request->supplier_id)
            ->where('created_at', '>=', Carbon::parse($request->from)->startOfDay())
            ->where('created_at', '<=', Carbon::parse($request->to)->endOfDay())
            ->where('status', '=', 'Due')
            ->get();
    
            if ($chq[0]->chq_amount) {
                $chq_total = $chq[0]->chq_amount;
            }
    
            // single customer
            $account = SupplierAccount::where('supp_id', '=', $request->supplier_id)
            ->where('created_at', '>=', Carbon::parse($request->from)->startOfDay())
            ->where('created_at', '<=', Carbon::parse($request->to)->endOfDay())
            ->get();
        }
    
        $output .= '<table id="fetch-supplier-account" class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">';
    
        if ($account->count() > 0) {
            foreach ($account as $key => $list) {
                $sr = $key + 1;
                $invoice_no = $list->supp_invoice_no;
                $total_bill_amount += $list->total_bill_amount;
                $total_paid_amount += $list->paid_amount;
                $total_balance += $list->balance;
                $substring = substr($invoice_no, 0, 2);
                $cust_acc = SupplierAccount::where('supp_id', '=', $list->supp_id)
                    ->where('id', '<', $list->id)
                    ->sum('balance');
                if ($cust_acc) {
                    $pre_balance = $cust_acc;
                }
    
                $output .= '<thead>
                    <tr style="background-color:gray;color:black; border: 2px solid black;">
                        <th class="text-left" style="border: 2px solid black;"><strong>Invoice #</strong></th>
                        <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                        <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                        <th class="text-left" style="border: 2px solid black;"><strong>Date</strong></th>
                        <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border: 2px solid black;">
                        <td class="text-left" style="border: 2px solid black;">' . $list->supp_invoice_no . '</td>
                        <td class="text-left" style="border: 2px solid black;">' . $list->total_bill_amount . '</td>
                        <td class="text-left" style="border: 2px solid black;">' . $list->paid_amount . '</td>
                        <td class="text-left" style="border: 2px solid black;">' . Carbon::parse($list->created_at)->format('d-M-Y') . '</td>
                        <td class="text-right" style="border: 2px solid black;">' . $list->balance . '</td>
                    </tr>';
    
                if ($substring == "PU" || $substring == "PR") {
                    $output .= '<tr style="background-color:lightgray;color:black; border: 2px solid black;" >
                        <td class="text-left" style="border: 2px solid black; width: 150px;"><b>Sr#</b></td>
                        <td class="text-left" style="border: 2px solid black;"><b>Product</b></td>
                        <td class="text-left" style="border: 2px solid black;"><b>Qty</b></td>
                        <td class="text-left" style="border: 2px solid black; width: 150px;"><b>Unit Price</b></td>
                        <td class="text-left" style="border: 2px solid black;"><b>Total Price</b></td>
                    </tr>';
                }
    
                $purchasedetails = DB::table('supplier_accounts')
                    ->leftjoin('purchase_details', 'purchase_details.Invoice_no', '=', 'supplier_accounts.supp_invoice_no')
                    ->leftjoin('purchase_return_details', 'purchase_return_details.invoice', '=', 'supplier_accounts.supp_invoice_no')
                    ->select('purchase_details.prod_name', 'purchase_details.QTY', 'purchase_details.total_cost', 'purchase_details.cost_price',
                        'purchase_return_details.prod_name as produ_name', 'purchase_return_details.invoice as inv', 'purchase_return_details.price as c_price', 'purchase_return_details.total_price as t_price', 'purchase_return_details.return_qty as r_qty', 'supplier_accounts.supp_invoice_no as invoice_no')
                    ->where('purchase_details.Invoice_no', '=', $invoice_no)
                    ->orWhere('purchase_return_details.invoice', '=', $invoice_no)
                    ->get();
    
                foreach ($purchasedetails as $key => $delist) {
                    if ($substring == "PU" || $substring == "PR") {
                        if ($substring == 'PU') {
                            $unitprice = $delist->cost_price;
                            $quantity = $delist->QTY;
                            $totalprice = $delist->cost_price * $delist->QTY;
                            $product = $delist->prod_name;
                            $invoiceno = $invoice_no;
                        } else if ($substring == 'PR') {
                            $unitprice = $delist->c_price;
                            $quantity = $delist->r_qty;
                            $totalprice = $delist->t_price;
                            $product = $delist->produ_name;
                            $invoiceno = $delist->inv;
                        }
    
                        $output .= '
                        <tr style="border: 2px solid black;">
                            <td class="text-left" style="border: 2px solid black; width: 150px;">' . ($key + 1) . '</td>
                            <td class="text-left" style="border: 2px solid black;">' . $product . '</td>
                            <td class="text-left" style="border: 2px solid black;">' . $quantity . '</td>
                            <td class="text-left" style="border: 2px solid black;width: 150px;">' . $unitprice . '</td>
                            <td class="text-left" style="border: 2px solid black;">' . $totalprice . '</td>
                        </tr>';
                    }
                }
            }
        } else {
            $output .= '<tr><td colspan="10" class="text-center">No record present in database.</td></tr>';
        }
    
        $output .= '</tbody></table>
                    <hr>
                    <div class="ml-4 ">
                        <h5 class="mb-2"><strong>No of Unpaid Cheques : &nbsp; <small class="p-4">' . $no_of_chqs . '</small><strong></h5>
                        <div class="row">
                            <div class="col-md-3">
                                <h5 class="mb-2"><strong>Unpaid Cheques Amount : &nbsp;&nbsp;&nbsp; <small>' . $chq_total . '</small><strong></h5> 
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-primary btn-xs mt--2 ml-4" id="addcat" data-toggle="modal" data-target="#chequeclearancemodal">View Detail</button>
                            </div>
                        </div>
                        <h5 class="mb-2"><strong>Total Payables : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <small class="p-5">' . $total_bill_amount . '</small><strong></h5>
                        <h5 class="mb-2"><strong>Total Paid &nbsp;: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <small class="p-5">' . $total_paid_amount . '</small><strong></h5>
                        <h5 ><strong>Net Payables &nbsp;&nbsp;&nbsp;: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <small class="p-5">' . $total_balance . '</small><strong></h5>
                    </div>
                    <br>';
        echo $output;
    }
    

    public function allsupplieraccount()
    {
        $output='';
        $total_bill_amount=0;
        $total_paid_amount=0;
        $total_balance=0;
        $supp=DB::table('supplier_accounts')
        ->select('suppliers.supp_name', DB::raw("SUM(supplier_accounts.total_bill_amount) as total_bill_amount"), DB::raw("SUM(supplier_accounts.paid_amount) as paid_amount"), DB::raw("SUM(supplier_accounts.balance) as balance"))
        ->join('suppliers','suppliers.id','=','supplier_accounts.supp_id')
        ->groupBy('suppliers.supp_name')
        ->get();
        $output .='<table id="fetch-all-supplier-accounts" class="display table-sm table-bordered " style="width:100%">
        <thead>
            <tr>
            <th>Sr#</th>
            <th>Supplier name</th>
            <th>Total Bill Amount</th>
            <th>Paid amount</th>
            <th>Balance</th>
            </tr>
        </thead>
        <tbody>';
        if($supp->count()>0)
        {
            foreach($supp as $key=> $suppdata)
            {   $sr=$key+1;
                $total_bill_amount+=$suppdata->total_bill_amount;
                $total_paid_amount+=$suppdata->paid_amount;
                $total_balance+=$suppdata->balance;
                $output .='<tr>
                <td>'.$sr.'</td>
                <td>'.$suppdata->supp_name.'</td>
                <td>'.$suppdata->total_bill_amount.'</td>
                <td>'.$suppdata->paid_amount.'</td>
                <td>'.$suppdata->balance.'</td>
                </tr>';
            }
        }
        $output .='</tbody>
        </table>
        <hr>
        <h5 class="mb-2"><strong>Total Payables : &nbsp; <small>'.$total_bill_amount.'</small><strong></h5>
        <h5 class="mb-2"><strong>Total Paid &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp&nbsp;: &nbsp; <small>'.$total_paid_amount.'</small><strong></h5>
        <h5 ><strong>Net Payables &nbsp;&nbsp;&nbsp;: &nbsp; <small>'.$total_balance.'</small><strong></h5>
        ';
        echo $output;
    }
    public function singledatesupplieraccount(Request $request)
    {
        $output='';
        $total_bill_amount=0;
        $total_paid_amount=0;
        $total_balance=0;
        $chq_total=0;
        $pre_balance=0;
        //count the unpaid cheques
        $no_of_chqs=DB::table('cheque_infos')
        ->where('supp_id','=',$request->supplier_id)
        ->wheredate('chq_date','>=',$request->dtp_from)
        ->wheredate('chq_date','<=',$request->dtp_to)
        ->where('status','=','Due')
        ->count();
        $chq=DB::table('cheque_infos')
        ->select(DB::raw("SUM(chq_amount) as chq_amount"))
        ->where('supp_id','=',$request->supplier_id)
        ->where('status','=','Due')
        ->wheredate('chq_date','>=',$request->dtp_from)
        ->wheredate('chq_date','<=',$request->dtp_to)
        ->get();
        if($chq[0]->chq_amount)
        {
            $chq_total=$chq[0]->chq_amount;
        }
        //single customer   
        $cust=SupplierAccount::where('supp_id','=',$request->supplier_id)
        ->wheredate('supp_acc_date','>=',$request->dtp_from)
        ->wheredate('supp_acc_date','<=',$request->dtp_to)
        ->orderBy('id','asc')->get();
        $output .='<table id="fetch_supplier_data" class="display table-sm    example" style="width:100%">
        <thead>
            <tr>
                <th style="font-size:13px">Sr#</th>
                <th style="font-size:13px">Invoice #</th>
                <th style="font-size:13px">Date</th>
                <th style="font-size:13px">Total Bill Amount</th>
                <th style="font-size:13px">Paid amount</th>
                <th style="font-size:13px">Balance</th>
                <th style="font-size:13px">Pre Balance</th>
                <th style="font-size:13px">Total</th>
                <th style="font-size:13px">Payment Type</th>
                <th style="font-size:13px">Paymant Method</th>
            </tr>
        </thead>
        <tbody>';
        if($cust->count()>0)
        {
            foreach($cust as $key=> $custdata)
            { 
                $cust_acc=SupplierAccount::
                    where('supp_id','=',$custdata->supp_id)
                    ->where('id','<',$custdata->id)
                    ->sum('balance');
                $type="Received In Company";
                if($custdata->payment_type=="paid_by_company")
                {
                    $type="Paid by Company";
                }
                if($cust_acc)
                {
                    $pre_balance=$cust_acc;
                }
                $total_bill_amount+=$custdata->total_bill_amount;
                $total_paid_amount+=$custdata->paid_amount;
                $total_balance+=$custdata->balance;
                $output .='<tr>
                <td>'.($key+1).'</td>
                <td>'.$custdata->supp_invoice_no.'</td>
                <td>'.Carbon::parse($custdata->supp_acc_date)->format('d-M-Y').'</td>
                <td>'.$custdata->total_bill_amount.'</td>
                <td>'.$custdata->paid_amount.'</td>
                <td>'.$custdata->balance.'</td>
                <td>'.$pre_balance.'</td>
                <td>'.($custdata->balance+$pre_balance).'</td>
                <td>'.$type.'</td>
                <td>'.$custdata->payment_method.'</td>
                </tr>';
            }
        }
        $output .='</tbody></table>
        <hr>
        <div class="ml-4 ">
            <h5 class="mb-2"><strong>No of Unpaid Cheques : &nbsp; <small class="p-4">'.$no_of_chqs.'</small><strong></h5>
            <div class="d-flex">
                <h5 class="mb-2"><strong>Unpaid Cheques Amount : &nbsp;&nbsp;&nbsp; <small>'.$chq_total.'</small><strong></h5>
                <button class="btn btn-primary btn-xs mt--2 ml-4" id="addcat" data-toggle="modal" data-target="#chequeclearancemodal">View Detail</button>
            </div>
            <h5 class="mb-2"><strong>Total Receiveables : &nbsp; <small class="p-5">'.$total_bill_amount.'</small><strong></h5>
            <h5 class="mb-2"><strong>Total Received &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp&nbsp;: &nbsp; <small class="p-5">'.$total_paid_amount.'</small><strong></h5>
            <h5 ><strong>Net Receiveables &nbsp;&nbsp;&nbsp;: &nbsp; <small class="p-5">'.$total_balance.'</small><strong></h5>
        </div>
        <br>';
        echo $output;
    }
    // cheque clearance view 
    public function suppchqclearanceview()
    {
        return view('supplieraccount.chequeclearance');
    }
    //fetch cheque info
    public function fetchsuppchequeinfo(Request $request)
    {
        $output='';
        $supp_id=$request->supp_id;
        $chque_info=DB::table('cheque_infos')
        ->select('suppliers.supp_name','cheque_infos.supp_id', 'cheque_infos.id','cheque_infos.chq_number', 'cheque_infos.chq_amount', 'cheque_infos.status', 'cheque_infos.payment_method', 'cheque_infos.chq_date')
        ->join('suppliers','cheque_infos.supp_id','=','suppliers.id')
        ->where('cheque_infos.status','=','Due')
        ->where('cheque_infos.supp_id','=',$supp_id)
        ->get();
        $output .='<table id="fetch_supplier_cheques" class="display table-bordered table-sm   example" style="width:100%">
        <thead>
            <tr>
                <th>Sr #</th>
                <th>Supplier</th>
                <th>Cheque Number</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Paymant Method</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>';
        if($chque_info->count()>0)
        {
            foreach($chque_info as $key=> $custdata)
            { 
                $sr=$key+1;
                $output .='<tr id="'.$custdata->id.'">
                <td>'.$sr.'</td>
                <td id="'.$custdata->supp_id.'">'.$custdata->supp_name.'</td>
                <td>'.$custdata->chq_number.'</td>
                <td>'.$custdata->chq_amount.'</td>
                <td>'.$custdata->status.'</td>
                <td>'.$custdata->payment_method.'</td>
                <td>'.Carbon::parse($custdata->chq_date)->format('d-M-Y').'</td>
                </tr>';
            }
        }
        $output .='</tbody></table>';
        echo $output;


    }
    //clear cheque
    public function clearsuppcheque(Request $request)
    {
        $paid_amount=0;
        $total_bill=0;
        $balance=0;
        $count=InvoiceNo::count();
        if($count==0)
        { 
         $add_inv=new InvoiceNo;
         $add_inv->supp_acc_invoice_no=1;
         $add_inv->save();
        }else if($count==1)
        {
         $add_inv=InvoiceNo::find(1);
         $add_inv->supp_acc_invoice_no=$add_inv->supp_acc_invoice_no+1;
         $add_inv->update();
        }
        $inv_no=InvoiceNo::select('supp_acc_invoice_no')->first();
        $invoice_no="SCH-".$inv_no->supp_acc_invoice_no;
        //update cheque
        $id=$request->info_id;
        $cheque_Info=ChequeInfo::find($id);
        $cheque_Info->status='Cleared';
        $cheque_Info->clear_date=$request->supp_clear_date;
        $cheque_Info->clear_note=$request->clear_note;
        //add to customer account
        if($request->pay_type=="paid_by_company")
        {$paid_amount=$request->amount;
         $balance=0-$request->amount;
        }
        else if($request->pay_type=="received_in_company")
        {$total_bill=$request->amount;
         $balance=$request->amount;
        }
        $cust_account=new SupplierAccount();
        $cust_account->total_bill_amount=$total_bill;
        $cust_account->paid_amount=$paid_amount;
        $cust_account->supp_invoice_no=$invoice_no;
        $cust_account->supp_id=$request->supp_id;
        $cust_account->payment_method="By Cheque";
        $cust_account->payment_type=$request->pay_type;
        $cust_account->supp_acc_date=$cheque_Info->chq_date;
        $cust_account->balance=$balance;
        $cheque_Info->save();
        $cust_account->save();
        // fetch from supplier
        $supplier  = Supplier::where('id','=',$request->supp_id)->latest('id')->first();
        // add data into tblcashflow 
        $cashflow = new TblCashFlow();
        $cashflow->invoice_no = $invoice_no;

        if ($request->pay_type == 'received_in_company') 
        {
            $cashflow->total = $total_bill;
            $cashflow->cash_in = $total_bill;
            $cashflow->cash_out = 0;
            $cashflow->balance =$total_bill - $total_bill;
        }
        else
        {
            $cashflow->total =   $paid_amount;
            $cashflow->cash_in = 0;
            $cashflow->cash_out =   $paid_amount;
            $cashflow->balance = $paid_amount - $paid_amount;
        }
        
        $cashflow->party = $supplier ->supp_name;
        $cashflow->type = 'Supplier Cheque Clearance';
        $cashflow->date = Carbon::now()->format('Y-m-d');

        $cashflow->save();

        return response()->json([
            'status'=>200
        ]);
       
    }
    public function receivables()
    {
        return view('supplieraccount.allreceivables');
    }
}
