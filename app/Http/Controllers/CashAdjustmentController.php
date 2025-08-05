<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblBranch;
use App\Models\TblCashAccount;
use App\Models\TblCashAccountProfile;
use App\Models\TblCashAdjustment;
use App\Models\TblGeneralLedger;
use Carbon\Carbon;
use App\Models\TblInvoiceNo;
use App\Models\TblBusinessDetails;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Milon\Barcode\DNS1D;

class CashAdjustmentController extends Controller
{
    public function cashadjustment()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $cashaccountbalance = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        
        $singlebranchdailycashaccount = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        return view('journals.cashadjustment',compact('mytime','cashaccountbalance','singlebranchdailycashaccount'));
    }
    public function storecashadjustment(Request $request)
    {
        if($request->amount == 0)
        {
            return response()->json(['status'=>201]);
        }
        else
        {
           
            $invoiceNo = TblInvoiceNo::first();
            if (is_null($invoiceNo)) {
                // No existing invoice number for this branch, create a new one
                $invoiceNo = new TblInvoiceNo();
                $invoiceNo->inv_cashadjustment_no = 1;
                $invoiceNo->save();
            } else {
                // Increment the existing invoice number for the branch
                $invoiceNo->inv_cashadjustment_no++;
                $invoiceNo->save();
            }

            $invoice_no =   'CA-' . $invoiceNo->inv_cashadjustment_no;
            $cashadjustment = new TblCashAdjustment();
            $cashadjustment->user_id = Auth::user()->id;
            $cashadjustment->branch_id = $request->branch_id;
            $cashadjustment->account_id = $request->cashaccount_id;
            $cashadjustment->role = $request->role;
            $cashadjustment->invoice_no = $invoice_no;
            $cashadjustment->date = $request->date;
            $cashadjustment->amount = number_format($request->amount, 2, '.', '');
            $cashadjustment->transaction_type = $request->transaction_type;
            $cashadjustment->remarks = $request->remarks;
            $cashadjustment->status = 'Y';
            $cashadjustment->save();
            //insert data into tbl cash account
            
            $cashaccount = new TblCashAccount();
            $cashaccount->cashac_user_id = Auth::user()->id;
            $cashaccount->cashac_invoice_no = $invoice_no;
            if($request->transaction_type === 'Access Payment')
            {
                $cashaccount->cashac_total_bill_amount = number_format($request->amount, 2, '.', '');
                $cashaccount->cashac_paid_amount = 0;
                $cashaccount->cashac_balance = number_format($request->amount, 2, '.', '');
                $cashaccount->cashac_payment_type = 'Debit';
            }
            else
            {
                $cashaccount->cashac_total_bill_amount = 0;
                $cashaccount->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cashaccount->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cashaccount->cashac_payment_type = 'Credit';   
            }
            $cashaccount->cashac_cashprf_id = 1;
            $cashaccount->cashac_payment_method = 'Cash';
            $cashaccount->cashac_date = $request->date;
            $cashaccount->cashac_description = 'Cash Adjustment';
            $cashaccount->save();
            //insert into general ledger
            $general_ledger = new TblGeneralLedger();
            $general_ledger->user_id = Auth::user()->id;
            $general_ledger->branch_id = $request->branch_id;
            $general_ledger->account_id = 1;
            $general_ledger->role = 'Cash Account';
            $general_ledger->invoice_no = $invoice_no;
            $general_ledger->date = $request->date;
            $general_ledger->type = 'Cash Adjustment';
            $general_ledger->transaction_type = $request->transaction_type;
            $general_ledger->freight = 0;
            if($request->transaction_type === 'Access Payment')
            {
                $general_ledger->debit = number_format($request->amount, 2, '.', '');
                $general_ledger->credit = 0;
                $general_ledger->balance = number_format($request->amount, 2, '.', '');
            }
            else
            {
                $general_ledger->debit = 0;
                $general_ledger->credit = number_format($request->amount, 2, '.', '');
                $general_ledger->balance = 0 - number_format($request->amount, 2, '.', '');
            }
            $general_ledger->save();
            return response()->json([
                "status"=>200,
                "invoice_no"=>$invoice_no,
            ]);
        }
    }
    public function cashadjustmentinvoice(Request $request)
    {
        $invoice_no = $request->invoice_no;
        $cashadjustment = TblCashAdjustment::where('invoice_no',$invoice_no)->first();
        $cashaccount = TblCashAccountProfile::where('id',$cashadjustment->account_id)->first();
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $enteryuser = User::where('id',$cashadjustment->user_id)->first();
        $invoice="";
        $invoice = '
                <div class="container printreceipt">
                    <div class="myDiv">
                        <center>
                            <div class="mb-3">
                                <div id="comp_logo_name">
                                    <h2 class="pt-0 mt-3"><strong>' . ( $rpt_data->Bus_Name ?? 'Technic Mentors')  . '</strong></h2>
                                </div>
                                <div id="comp_logo_name">';
                                    $invoice .= '<h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>Cash Adjustment Invoice</strong></h4>';
                                    
                                    
                                $invoice .= '</div>
                            </div>
                        </center>
                        <hr>
                            <div class="row" style="height: 100%;">
                            <div class="col-md-6" style="border-right: 1px solid black; height: 100%;">
                                <p class="d-flex n">
                                    <span><b>Invoice#&nbsp;&nbsp;</b></span>
                                    <span>' . $cashadjustment->invoice_no . '</span>
                                </p>
                                <p class="d-flex n" style="margin-top:-20px">
                                    <span><b>Entry User:&nbsp;&nbsp;</b></span>
                                    <span>' . ($enteryuser->name ?? '--') . '</span>
                                </p>
                                <p class="d-flex n" style="margin-top:-20px">
                                    <span><b>Amount:&nbsp;&nbsp;</b></span>
                                    <span>' . ($cashadjustment->amount ?? '--') . '</span>
                                </p>
                                
                                
                                
                            </div>
                            <div class="col-md-5">
                                <p class="d-flex n" >
                                    <span><b>Transaction Type:&nbsp;&nbsp;</b></span>
                                    <span>' . ($cashadjustment->transaction_type ?? '--') . '</span>
                                </p>
                            
                                
                                <p class="d-flex n" style="margin-top:-20px">
                                    <span><b>Date:&nbsp;&nbsp;</b></span>
                                    <span>' . Carbon::parse($cashadjustment->date)->format('d-M-Y') . '</span>
                                </p>
                                 <p class="d-flex" style="margin-top:-20px">
                                    <span><b>Account Name:&nbsp;&nbsp;</b></span>
                                    <span>' . $cashaccount->bussiness_name . '</span>
                                </p>
                            </div>
                        </div><br>



                        <table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Remarks</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">
                            <tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' . ($cashadjustment->remarks ?? '--') . '</td>
                    </tr>';
                    $invoice .= '</tbody>
                    </table>
                    <hr>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>' . DNS1D::getBarcodeSVG($cashadjustment->invoice_no, "C128", 1.4, 50) . '</center>
                    </div>
                    <center>
                        <div class="col-xl-12 mx-auto mt-2">
                            <h5 class="m-0">Thank you for your visit</h5>
                            <h6 class="m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="m-0">Technic Mentors | +923111122144</h6>
                        </div>
                    </center>
                </div>
                <br>
                <center>
                    <a class="btn btn-light text-capitalize border-0" onclick="printA4();" data-mdb-ripple-color="dark">
                        <i class="fas fa-print text-primary"></i> Print
                    </a>
                </center>
            </div>';
            return response()->json($invoice);
    }
    public function fetchcashadjustmentlist(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $branch_id = $request->branch_id;
        $output="";
       
            if($from!="" && $to!="")
            {
                $cashadjustments = DB::table('tbl_cash_adjustments')
                ->where('tbl_cash_adjustments.status','Y')
                ->where('tbl_cash_adjustments.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_cash_adjustments.date', '>=', $from)
                ->whereDate('tbl_cash_adjustments.date', '<=', $to)
                ->select('tbl_cash_adjustments.*')
                ->orderBy('tbl_cash_adjustments.date', 'asc')
                ->get();    
            }
        
        $output='';
        if($cashadjustments->count()>0)
        {
            $output .='<table id="example" class="table-sm table-condensed lines" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
            <tr style="padding: 1px;" class="lines">
                <th class="text-center lines" style="padding: 1px;">Sr#</th>
                <th class="text-center lines" style="padding: 1px;">Date</th>
                <th class="text-center lines" style="padding: 1px;">Invoice#</th>
                <th class="text-center lines" style="padding: 1px;">Transaction Type</th>
                <th class="text-center lines" style="padding: 1px;">Amount</th>
                <th class="text-center lines" style="padding: 1px;">Action</th>
            </tr>
          </thead>
          <tbody>';
          $sr=1;
          foreach($cashadjustments as $key=> $list)
          { 
            $output .='
                <tr style="padding: 1px;" class="lines">
                    <td class="text-left lines" style="padding: 1px;">'.$sr++.'</td>
                    <td class="text-left lines" style="padding: 1px;">'.date('d-m-Y', strtotime($list->date)).'</td>
                    
                    <td class="text-left lines" style="padding: 1px;">'.$list->invoice_no.'</td>
                    <td class="text-left lines" style="padding: 1px;">'.$list->transaction_type.'</td>
                    <td class="text-left lines" style="padding: 1px;">'.number_format($list->amount, 2, '.', ',').'</td>
                    
                    <td class="text-center lines" style="padding: 1px;">
                        <!-- Action buttons dropdown -->
                        <div class="btn-group">
                            <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                                Actions
                            </button>
                            <div class="dropdown-menu dropdown-menu-left p-2">
                                <!-- View Task action -->
                                <a href="#" id="' . $list->invoice_no . '" class="d-flex align-items-center text-danger showinvoiceicon " data-toggle="modal" data-target="#showinvoicemodal" title="Show Invoice">
                                    <i class="fas fa-file-invoice mr-2"></i> Show Invoice
                                </a>
                            </div>
                        </div>
                    </td>

                </tr>';
            
          }
          $output .='</tbody></table>';
        }
        else 
        {
	      $output .='<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
	    }
        return response()->json($output);
    }
}
