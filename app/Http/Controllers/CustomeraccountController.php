<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblCustomerAccount;
use App\Models\TblCashFlow;
use App\Models\TblInvoiceNo;
use App\Models\ChequeInfo;
use App\Models\TblCustomer;
use App\Models\TblCandidate;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class CustomeraccountController extends Controller
{
    public function customeraccount()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        return view('customeraccount.account',compact('mytime'));
    }
    public function customeraddpayview()
    {
        return view('customeraccount.addpayment');
    }
    public function addcashpayment(Request $request)
    {
        // report calculation
        $name=TblCandidate::select('cust_name')->find($request->customer);
        $prev_balance=DB::table('tbl_customer_accounts')
        ->select('id')
        ->where('custac_cust_id','=',$request->customer)       
        ->sum('custac_balance');
        $type="Payment Received";
        if($request->pay_type=="paid_by_company")
        {
            $type="Payment Withdraw";
        }
        //addpaymrnt code
        $count=TblInvoiceNo::count();
        if($count==0)
        { 
         $add_inv=new TblInvoiceNo;
         $add_inv->inv_custac_invoice_no=1;
         $add_inv->save();
        }else if($count==1)
        {
         $add_inv=TblInvoiceNo::find(1);
         $add_inv->inv_custac_invoice_no=$add_inv->inv_custac_invoice_no+1;
         $add_inv->update();
        }
        $inv_no=TblInvoiceNo::select('inv_custac_invoice_no')->first();
        $invoice_no="CP-".$inv_no->inv_custac_invoice_no;
        $custac_paid_amount=0;
        $total_bill=0;
        $balance=0;
        if($request->pay_type=="received_in_company")
        {$custac_paid_amount=$request->amount;
         $balance=0-$request->amount;
        }
        else if($request->pay_type=="paid_by_company")
        {$total_bill=$request->amount;
         $balance=$request->amount;
        }
        $cust_account=new TblCustomerAccount();
        $cust_account->custac_total_bill_amount=$total_bill;
        $cust_account->custac_paid_amount=$custac_paid_amount;
        $cust_account->custac_invoice_no=$invoice_no;
        $cust_account->custac_cust_id=$request->customer;
        $cust_account->custac_payment_method="By Cash";
        $cust_account->custac_payment_type=$type;
        $cust_account->custac_date=$request->cust_acc_date;
        $cust_account->custac_balance=$balance;
        $cust_account->save();
        // fetch from customer
        $customer  = TblCandidate::where('id','=',$request->customer)->latest('id')->first();
        // add data into tblcashflow 
        $cashflow = new TblCashFlow();
        $cashflow->cf_invoice_no = $invoice_no;
       
        if ($request->pay_type == 'received_in_company') 
        {
            $cashflow->cf_total = $custac_paid_amount;
            $cashflow->cf_cash_in = $custac_paid_amount;
            $cashflow->cf_cash_out = 0;
            $cashflow->cf_balance =$custac_paid_amount - $custac_paid_amount;
        }
        else
        {
            $cashflow->cf_total =   $total_bill;
            $cashflow->cf_cash_in = 0;
            $cashflow->cf_cash_out =   $total_bill;
            $cashflow->cf_balance = $total_bill - $total_bill;
        }
        
        $cashflow->cf_party = $customer ->cand_name;
        $cashflow->cf_type = 'Add Student Payemnt';
        $cashflow->cf_date = Carbon::now()->format('Y-m-d');
       
        $cashflow->save();
      

        $content='<div class="col-md-12 mt-4">
        <div class="panel panel-default">
            <div class="panel-heading d-flex">
                <h3 class="panel-title mx-auto"><strong><u id="rpt_name">Student Payment</u></strong></h3>
            </div>
            <div class="col-lg mb-4">
                <table class="table-sm table-condensed mx-auto table-bordered">
                    <tbody>
                        <tr>
                            <td><b>Date :</b></td>
                            <td class="text-right pl-4">'.Carbon::parse($request->custac_date)->format('d-M-Y').'</td>
                        </tr>
                        <tr>
                            <td><b>Student Name :</b></td>
                            <td class="text-right pl-4">'.$name->cand_name.'</td>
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
   
    //fetch accounts data 
    public function allcustomeraccount()
    {
        $output='';
        $custac_total_bill_amount=0;
        $total_custac_paid_amount=0;
        $total_balance=0;
        $cust=DB::table('tbl_customer_accounts')
        ->select('tbl_candidates.cand_name', 
        DB::raw("SUM(tbl_customer_accounts.custac_total_bill_amount) as custac_total_bill_amount"), 
        DB::raw("SUM(tbl_customer_accounts.custac_paid_amount) as custac_paid_amount"), 
        DB::raw("SUM(tbl_customer_accounts.custac_balance) as custac_balance"))
        ->join('tbl_candidates','tbl_candidates.id','=','tbl_customer_accounts.custac_cust_id')
        ->groupBy('tbl_customer_accounts.custac_cust_id')
        ->get();
        $output .='<table id="fetch-all-customer-accounts" class="display table-sm t table-bordered " style="width:100%">
        <thead>
            <tr>
            <th>Sr#</th>
            <th>Student name</th>
            <th>Bill Amount</th>
            <th>Paid amount</th>
            <th>Balance</th>
            </tr>
        </thead>
        <tbody>';
        if($cust->count()>0)
        {
            foreach($cust as $key=> $custdata)
            {   $sr=$key+1;
                $custac_total_bill_amount+=$custdata->custac_total_bill_amount;
                $total_custac_paid_amount+=$custdata->custac_paid_amount;
                $total_balance+=$custdata->custac_balance;
                $output .='<tr>
                <td>'.$sr.'</td>
                <td>'.$custdata->cand_name.'</td>
                <td>'.$custdata->custac_total_bill_amount.'</td>
                <td>'.$custdata->custac_paid_amount.'</td>
                <td>'.$custdata->custac_balance.'</td>
                </tr>';
            }
        }
        $output .='<tr>
            <th>Total</th>
            <th></th>
            <th>'.$custac_total_bill_amount.'</th>
            <th>'.$total_custac_paid_amount.'</th>
            <th>'.$total_balance.'</th>
            </tr>
        </tbody>
        </table>
        ';
        echo $output;
    }
    /* public function singledatecustomeraccount(Request $request)
    {
        $output='';
        $custac_total_bill_amount=0;
        $total_custac_paid_amount=0;
        $total_balance=0;
        $chq_total=0;
        $pre_balance=0;
        $customer = $request->customer_id;
        $from = $request->dtp_from;
        $to = $request->dtp_to;
        //count the unpaid cheques
        if ($request->customer_id && $request->dtp_from && $request->dtp_to)
        {
          
            $cust=TblCustomerAccount::where('custac_cust_id','=',$request->customer_id)
            ->wheredate('custac_date','>=',$request->dtp_from)
            ->wheredate('custac_date','<=',$request->dtp_to)
            ->orderBy('id','asc')->get();
        }
        elseif ($request->customer_id)
        {

            $cust=TblCustomerAccount::where('custac_cust_id','=',$request->customer_id)
            ->orderBy('id','asc')->get();
        }
        
        $output .='<table id="fetch-customer-accounts" class="display table-sm  table-bordered  example" style="width:100%">
        <thead>
            <tr>
                <th style="font-size:13px>Sr#</th>
                <th style="font-size:13px>Invoice #</th>
                <th style="font-size:13px>Date</th>
                <th style="font-size:13px>Bill Amount</th>
                <th style="font-size:13px>Paid amount</th>
                <th style="font-size:13px>Balance</th>
                <th style="font-size:13px>Pre Balance</th>
                <th style="font-size:13px>Total</th>
                <th style="font-size:13px>Type</th>
                <th style="font-size:13px>Method</th>
            </tr>
        </thead>
        <tbody>';
        if($cust->count()>0)
        {

            foreach($cust as $key=> $custdata)
            { 
                $cust_acc=TblCustomerAccount::
                where('custac_cust_id','=',$custdata->custac_cust_id)
                ->where('id','<',$custdata->id)
                ->sum('custac_balance');
                $type="Received In Company";
                if($custdata->custac_payment_type=="paid_by_company")
                {
                    $type="Paid by Company";
                }
                if($cust_acc)
                {
                    $pre_balance=$cust_acc;
                }
                $custac_total_bill_amount+=$custdata->custac_total_bill_amount;
                $total_custac_paid_amount+=$custdata->custac_paid_amount;
                $total_balance+=$custdata->custac_balance;
                $output .='<tr>
                <td>'.($key+1).'</td>
                <td>'.$custdata->custac_invoice_no.'</td>
                <td>'.Carbon::parse($custdata->custac_date)->format('d-M-Y').'</td>
                <td>'.$custdata->custac_total_bill_amount.'</td>
                <td>'.$custdata->custac_paid_amount.'</td>
                <td>'.$custdata->custac_balance.'</td>
                <td>'.$pre_balance.'</td>
                <td>'.($custdata->custac_balance+$pre_balance).'</td>
                <td>'.$custdata->custac_payment_type.'</td>
                <td>'.$custdata->custac_payment_method.'</td>
                </tr>';
            }
        }
        $output .='</tbody></table>
        <hr>
        <div class="ml-4 ">
            <h5 class="mb-2"><strong>No of Unpaid Cheques : &nbsp; <small class="p-4">'.$no_of_chqs.'</small><strong></h5>
            <div class="d-flex">
                <h5 class="mb-2"><strong>Unpaid Cheques Amount : &nbsp;&nbsp;&nbsp; <small>'.$chq.'</small><strong></h5>
                <button class="btn btn-primary btn-xs mt--2 ml-4" id="addcat" data-toggle="modal" data-target="#chequeclearancemodal">View Detail</button>
            </div>
            <h5 class="mb-2"><strong>Total Receivables : &nbsp; <small class="p-5">'.$custac_total_bill_amount.'</small><strong></h5>
            <h5 class="mb-2"><strong>Total Received &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp&nbsp;: &nbsp; <small class="p-5">'.$total_custac_paid_amount.'</small><strong></h5>
            <h5 ><strong>Net Receiveables &nbsp;&nbsp;&nbsp;: &nbsp; <small class="p-5">'.$total_balance.'</small><strong></h5>
        </div>
        <br>';
        echo $output;
    } */
    // cheque clearance view 
    public function chqclearanceview()
    {
        return view('customeraccount.chequeclearance');
    }
    //fetch cheque info
   
    //clear cheque
    
    public function fetchcustdata(request $request)
    {
        $customer=TblCandidate::where('id','=',$request->id)->latest('id')->first();
        $customer_acc_balance = TblCustomerAccount::where('custac_cust_id', $customer->id)->sum('custac_balance');
        return response()->json([
        'customer'=>$customer,
        'customer_acc_balance'=>$customer_acc_balance,
        ]);

    }
     public function singlecustomeraccountwithoutdetail(Request $request)
    {
        $output='';
        $custac_total_bill_amount=0;
        $total_custac_paid_amount=0;
        $total_balance=0;
        $chq_total=0;
        $pre_balance=0;
        $nettotal=0;
        $from=$request->from;
        $to=$request->to;
        $customer= $request->customer_id;
        $btn='';
        $cust = collect(); 
        // Initialize variables
        $no_of_chqs = 0;
        $chq = 0;
        //count the unpaid cheques
        if (!empty($customer)) {
            
            $cust = TblCustomerAccount::where('custac_cust_id', '=', $request->customer_id)
                ->orderBy('id', 'asc')
                ->get();
        }
       
        // Retrieve customer data
        if (!empty($from) && !empty($to) && !empty($customer)) 
        {
          
    
            $cust = TblCustomerAccount::where('custac_cust_id', '=', $request->customer_id)
            ->whereDate('custac_date', '>=', $from)
            ->whereDate('custac_date', '<=', $to)
            ->orderBy('id', 'asc')
            ->get();
        }
        $output .=''.$btn.'<table id="fetch-customer-accounts" class="display table-bordered table-sm  example" style="width:100%">
        <thead>
            <tr>
            <th style="font-size:13px">Sr#</th>
            <th style="font-size:13px">Invoice#</th>
            <th style="font-size:13px">Date</th>
            <th style="font-size:13px">Debit</th>
            <th style="font-size:13px">Credit</th>
            <th style="font-size:13px">Balance</th>
            <th style="font-size:13px">Net Balance</th>
            </tr>
        </thead>
        <tbody>';
        if($cust->count()>0)
        {
            foreach($cust as $key=> $custdata)
            { 
                $cust_acc=TblCustomerAccount::where('custac_cust_id','=',$custdata->custac_cust_id)
                ->where('id','<',$custdata->id)
                ->sum('custac_balance');
                $pre_balance=$cust_acc;
                
                $type="Payment Received";
                if($custdata->custac_payment_type=="paid_by_company")
                {
                    $type="Payment Withdraw";
                }
                $custac_total_bill_amount+=$custdata->custac_total_bill_amount;
                $total_custac_paid_amount+=$custdata->custac_paid_amount;
                $total_balance+=$custdata->custac_balance;
                $nettotal += ($custdata->custac_balance+$pre_balance);
                $output .='<tr>
                    <td>'.($key+1).'</td>
                    <td>'.$custdata->custac_invoice_no.'</td>
                    <td>'.Carbon::parse($custdata->custac_date)->format('d-M-Y').'</td>
                    <td>'.$custdata->custac_total_bill_amount.'</td>
                    <td>'.$custdata->custac_paid_amount.'</td>
                    <td>'.$custdata->custac_balance.'</td>
                    <td>'.($custdata->custac_balance+$pre_balance).'</td>
                </tr>';
            }
        }
        $output .='
        <tr>
            <th style="font-size:13px">Totals</th>
            <th style="font-size:13px"></th>
            <th style="font-size:13px"></th>
            <th style="font-size:13px">'.$custac_total_bill_amount.'</th>
            <th style="font-size:13px">'.$total_custac_paid_amount.'</th>
            <th style="font-size:13px">'.$total_balance.'</th>
            <th style="font-size:13px"></th>
            </tr>
        </tbody></table>';
         echo $output;
    }
    public function singlecustomeraccount(Request $request)
    {   
    $output = '';
    $custac_total_bill_amount = 0;
    $total_custac_paid_amount = 0;
    $total_balance = 0;
    $chq_total = 0;
    $pre_balance = 0;
    $from = $request->from;
    $to = $request->to;
    $customer = $request->customer_id;
    $btn = '';
    $cust = collect(); // Initialize $cust as an empty collection

    // Initialize variables
    $no_of_chqs = 0;
    $chq = 0;

    // Count the unpaid cheques
    if (!empty($customer)) {
       /*  $no_of_chqs = DB::table('cheque_infos')
            ->where('cust_id', '=', $request->customer_id)
            ->where('status', '=', 'Due')
            ->count();

        $chq = DB::table('cheque_infos')
            ->where('cust_id', '=', $request->customer_id)
            ->where('status', '=', 'Due')
            ->sum('chq_amount'); */

        $cust = TblCustomerAccount::where('custac_cust_id', '=', $request->customer_id)
            ->orderBy('id', 'asc')
            ->get();
    }

    // Retrieve customer data
    if (!empty($from) && !empty($to) && !empty($customer)) 
    {
        /* $no_of_chqs = DB::table('cheque_infos')
        ->where('cust_id', '=', $request->customer_id)
        ->whereDate('chq_date', '>=', $from)
        ->whereDate('chq_date', '<=', $to)
        ->where('status', '=', 'Due')
        ->count();

        $chq = DB::table('cheque_infos')
        ->where('cust_id', '=', $request->customer_id)
        ->whereDate('chq_date', '>=', $from)
        ->whereDate('chq_date', '<=', $to)
        ->where('status', '=', 'Due')
        ->sum('chq_amount'); */

        $cust = TblCustomerAccount::where('custac_cust_id', '=', $request->customer_id)
        ->whereDate('custac_date', '>=', $from)
        ->whereDate('custac_date', '<=', $to)
        ->orderBy('id', 'asc')
        ->get();
    }

    $balance = 0;        
    $output='
        <table id="fetch-customer-accounts1" class="table-sm table-condensed w-100" style="color: black; border: 2px solid black;">';
        if($cust->count()>0)
        {
            foreach($cust as $key=> $list)
            {  
                $invoice_no=$list->custac_invoice_no;
                $custac_total_bill_amount+=$list->custac_total_bill_amount;
                $total_custac_paid_amount+=$list->custac_paid_amount;
                $balance +=$list->custac_balance;
                $total_balance+=$list->custac_balance;
                $substring = substr($invoice_no, 0, 2);
                $cust_acc=TblCustomerAccount::
                where('custac_cust_id','=',$list->custac_cust_id)
                ->where('id','<',$list->id)
                ->sum('custac_balance');
                if($cust_acc)
                {
                    $pre_balance=$cust_acc;
                }

                $output.=' 
                <thead>
                <tr style="background-color:darkgray;color:black; border: 2px solid black;">
                    <th class="text-left" style="border: 2px solid black;"><strong>Invoice #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Balance</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Date</strong></th> 
                </tr>
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$list->custac_invoice_no.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->custac_total_bill_amount.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->custac_paid_amount.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$balance.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                </tr>
            </thead>
            <tbody>';
                    /*<th class="text-left"><strong>Pre Balance</strong></th>
                    <th class="text-left"><strong>Total</strong></th>
                    <td class="text-left" style="padding: 1px;">'.$pre_balance.'</td>
                    <td class="text-left" style="padding: 1px;">'.($list->balance + $pre_balance).'</td> */
            if($substring == "SL" || $substring == "SR")
            {
                $output.='<tr style="background-color:lightgray;color:black; border: 2px solid black;">
                <td class="text-left" style="border: 2px solid black;"><b>Sr#</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Product</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Qty</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Unit Price</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Total Price</b></td>
            </tr>';
          
            $details=DB::table('tbl_customer_accounts')
                ->leftjoin('sale_details','sale_details.invoice_no','=','tbl_customer_accounts.custac_invoice_no')
                ->leftjoin('sale_return_details','sale_return_details.invoice','=','tbl_customer_accounts.custac_invoice_no')
                ->select('sale_details.product_name','sale_details.qty','sale_details.fretail_price','sale_details.total_fretailprice',
                'sale_return_details.prod_name as produ_name','sale_return_details.invoice as inv','sale_return_details.price as c_price','sale_return_details.total_price as t_price','sale_return_details.return_qty as r_qty','tbl_customer_accounts.custac_invoice_no as invoice_no')
                ->where('sale_details.invoice_no', '=', $invoice_no)
                ->orWhere('sale_return_details.invoice', '=', $invoice_no)
                ->get();
                
                foreach($details as $key=>$delist)
                {
                    if ($substring == "SL" || $substring == "SR")
                    {
                        if ($substring=='SL') 
                        {
                            $unitprice=$delist->fretail_price;
                            $quantity=$delist->qty;
                            $totalprice=$delist->total_fretailprice;
                            $product=$delist->product_name;
                            $invoiceno=$delist->invoice_no;
                        }
                        else if ( $substring=='SR') 
                        {
                            $unitprice=$delist->c_price;
                            $quantity=$delist->r_qty;
                            $totalprice=$delist->t_price;
                            $product=$delist->produ_name;
                            $invoiceno=$delist->inv;
                        }
                       
                        $output.='
                            <tr>
                                <td class="text-left" style="color: black;border: 2px solid black;">'.$delist->invoice_no.'</td>
                                <td class="text-left" style="color: black;border: 2px solid black;">'.$product.'</td>
                                <td class="text-left" style="color: black;border: 2px solid black;">'.$quantity.'</td>
                                <td class="text-left" style="color: black;border: 2px solid black;">'.$unitprice.'</td>
                                <td class="text-left" style="color: black;border: 2px solid black;">'.$totalprice.'</td>
                            </tr>';
                    }
                }
            }
            }
        }
        else
        {
            $output .='<tr><td colspan="10" class="text-left">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>
        <hr>
        <div class="ml-4 ">
            <h5 class="mb-2"><strong>No of Unpaid Cheques : &nbsp; <small class="p-4">'.$no_of_chqs.'</small><strong></h5>
            <div class="row">
                <div class="col-md-3">
                    <h5 class="mb-2"><strong>Unpaid Cheques Amount : &nbsp;&nbsp;&nbsp; <small>'.$chq.'</small><strong></h5>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-primary btn-xs mt--2 ml-4" id="addcat" data-toggle="modal" data-target="#chequeclearancemodal">View Detail</button>
                </div>
            </div>
            <h5 class="mb-2"><strong>Total Receiveables : &nbsp; <small class="p-5">'.$custac_total_bill_amount.'</small><strong></h5>
            <h5 class="mb-2"><strong>Total Received &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp&nbsp;: &nbsp; <small class="p-5">'.$total_custac_paid_amount.'</small><strong></h5>
            <h5 ><strong>Net Receiveables &nbsp;&nbsp;&nbsp;: &nbsp; <small class="p-5">'.$total_balance.'</small><strong></h5>
        </div>
        <br>';
         echo $output;
    }
}
