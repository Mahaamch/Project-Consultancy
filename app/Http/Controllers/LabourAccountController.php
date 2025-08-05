<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblLabourAccount;
use App\Models\TblCashFlow;
use App\Models\InvoiceNo;
use App\Models\TblLabour;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LabourAccountController extends Controller
{
    public function labouraccount()
    {
        $labours = TblLabour::where('status','Y')->get();
        return view('labouraccount.account',compact('labours'));
    }
    public function singlelabouraccount(Request $request)
    {
        $output='';
        $total_bill_amount=0;
        $total_paid_amount=0;
        $total_balance=0;
        $pre_balance=0;
        $labour= $request->labour_id;
        $btn='';
        $account=[];
        $from = $request->from;
        $to = $request->to;
       
        if ($labour!="" && $from=="" && $to=="")
        {
            $account = TblLabourAccount::where('labour_id', '=', $labour)->get();
            
        }
        else if ($labour!="" && $from!="" && $to!="") 
        {
            $account = TblLabourAccount::where('labour_id', '=', $labour)
            ->where('labour_acc_date', '>=',$from)
            ->where('labour_acc_date', '<=',$to)
            ->get();
            
        }
            $output .='<table id="fetch-labour-accounts" class="display  table-bordered table-sm   example" style="width:100%">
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
                <th style="font-size:13px">Method</th>
                </tr>
            </thead>
            <tbody>';
            if(count($account) > 0)
            {
                foreach($account as $key=> $custdata)
                { 
                    $cust_acc=TblLabourAccount::
                    where('labour_id','=',$custdata->labour_id)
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
                    <td>'.$custdata->labour_invoice_no.'</td>
                    <td>'.Carbon::parse($custdata->labour_acc_date)->format('d-M-Y').'</td>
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
                <h5 class="mb-2"><strong>Total Payables : &nbsp; <small class="p-5">'.$total_bill_amount.'</small><strong></h5>
                <h5 class="mb-2"><strong>Total Paid &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp&nbsp;: &nbsp; <small class="p-5">'.$total_paid_amount.'</small><strong></h5>
                <h5 ><strong>Net Payables &nbsp;&nbsp;&nbsp;: &nbsp; <small class="p-5">'.$total_balance.'</small><strong></h5>
            </div>
            <br>';
        echo $output;
    }
    public function alllabouraccount()
    {
        $output='';
        $total_bill_amount=0;
        $total_paid_amount=0;
        $total_balance=0;
        $supp=DB::table('tbl_labour_accounts')
        ->join('tbl_labours','tbl_labours.id','=','tbl_labour_accounts.labour_id')
        ->select('tbl_labours.labour_name', DB::raw("SUM(tbl_labour_accounts.total_bill_amount) as total_bill_amount"), DB::raw("SUM(tbl_labour_accounts.paid_amount) as paid_amount"), DB::raw("SUM(tbl_labour_accounts.balance) as balance"))
        ->groupBy('tbl_labours.labour_name')
        ->get();
        $output .='<table id="fetch-all-labour-accounts" class="display table-sm table-bordered  " style="width:100%">
        <thead>
            <tr>
            <th>Sr#</th>
            <th>Labour name</th>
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
                <td>'.$suppdata->labour_name.'</td>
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
    public function addpayment()
    {
        $labours = TblLabour::where('status','Y')->get();
        return view('labouraccount.addpayment',compact('labours'));
    }

    // add payment 
    public function addlabourcashpayment(Request $request)
    {
        $name= TblLabour::select('labour_name')->find($request->labour_id);
        $prev_balance=DB::table('tbl_labour_accounts')
        ->select('id')
        ->where('labour_id','=',$request->labour_id)       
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
         $add_inv->labour_acc_invoice_no=1;
         $add_inv->save();
        }else if($count==1)
        {
         $add_inv=InvoiceNo::find(1);
         $add_inv->labour_acc_invoice_no=$add_inv->labour_acc_invoice_no+1;
         $add_inv->update();
        }
        $inv_no=InvoiceNo::select('labour_acc_invoice_no')->first();
        $invoice_no="LB-".$inv_no->labour_acc_invoice_no;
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
        $labour_account=new TblLabourAccount();
        $labour_account->labour_id=$request->labour_id;
        $labour_account->total_bill_amount=$total_bill;
        $labour_account->paid_amount=$paid_amount;
        $labour_account->labour_invoice_no=$invoice_no;
        $labour_account->payment_method="By Cash";
        $labour_account->payment_type=$type;
        $labour_account->labour_acc_date=$request->labour_acc_date;
        $labour_account->balance=$balance;
        $labour_account->save();

         // fetch from supplier
         $labour  = TblLabour::where('id','=',$request->labour_id)->latest('id')->first();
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
         
         $cashflow->party = $labour ->labour_name;
         $cashflow->type = 'Add Labour Payment';
         $cashflow->date = Carbon::now()->format('Y-m-d');
        
         $cashflow->save();
        $content=
        '<div class="col-md-12 mt-4">
            <div class="panel panel-default">
                <div class="panel-heading d-flex">
                    <h3 class="panel-title mx-auto"><strong><u id="rpt_name">Labour Payment</u></strong></h3>
                </div>
                <div class="col-lg mb-4">
                    <table class="table-sm table-condensed table-bordered mx-auto">
                        <tbody>
                            <tr>
                                <td><b>Date :</b></td>
                                <td class="text-right pl-4">'.Carbon::parse($request->labour_acc_date)->format('d-M-Y').'</td>
                            </tr>
                            <tr>
                                <td><b>Labour Name :</b></td>
                                <td class="text-right pl-4">'.$name->labour_name.'</td>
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
}
