<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblEmployeeAccount;
use App\Models\TblEmployee;
use App\Models\CashFlow;
use App\Models\TblInvoiceNo;
use App\Models\TblBranch;
use App\Models\TblCashFlow;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeraccountController extends Controller
{
    public function empaccount(Request $request)
    {
        $mytime='';
        $mytime1='';
        $mytime = Carbon::now()->format('Y-m-d');
        $from = $request->input('d1');
        $to = $request->input('d2');
        if ($to=='') {
            $mytime1 = Carbon::now()->format('Y-m-d');
        
        }
        else {
            $mytime1 = $to;
        }

        if ($from=='') {
            $mytime = Carbon::now()->format('Y-m-d');
        
        }
        else {
            $mytime = $from;
        }
        
            $employee = DB::table('tbl_employees')
            ->where('tbl_employees.emp_status','Y')
            ->select('tbl_employees.*')
            ->orderBy('tbl_employees.emp_name', 'asc')
            ->get();
        
        
        $employees = TblEmployee::where('emp_status','Y') ->get();
        return view('empaccounts.empaccount',compact('employee','mytime','mytime1','employees'));
    }
    //add Payment
    public function addpayment(Request $request)
    {
        $count=TblInvoiceNo::count();
        if($count==0)
        { 
         $add_inv=new TblInvoiceNo;
         $add_inv->inv_empac_invoice_no=1;
         $add_inv->save();
        }else if($count==1)
        {
         $add_inv=TblInvoiceNo::find(1);
         $add_inv->inv_empac_invoice_no=$add_inv->inv_empac_invoice_no+1;
         $add_inv->update();
        }
        $inv_no=TblInvoiceNo::select('inv_empac_invoice_no')->first();
        $invoice_no="EP-".$inv_no->inv_empac_invoice_no;
        
        //add payment
        $payment=new TblEmployeeAccount;
        $payment->empac_emp_id=$request->emp_id;
        $payment->empac_user_id=Auth::user()->id;
        $payment->empac_withdrawl=$request->emp_withdrawl;
        $payment->empac_invoice_no=$invoice_no;
        $payment->empac_income=0;
        $payment->empac_balance=$request->emp_withdrawl-0;
        $payment->empac_note=$request->note;
        $payment->empac_date=$request->emp_acc_date;
        $payment->empac_processed_by=$request->addedby;
        $payment->save();

        
       return response()->json([
        'status'=>200
        ]);
    }
    //fetch Payment
    public function fetchemppayment(Request $request)
    {
        $total_earnings=0;
        $total_withdraw=0;
        $total_balance=0;
        $employee= $request->employee;
        $from = $request->from;
        $to = $request->to;
        $pre_balance=0;
        $query = DB::table('tbl_employee_accounts')
        ->join('tbl_employees', 'tbl_employees.id', '=', 'tbl_employee_accounts.empac_emp_id')
        ->whereDate('tbl_employee_accounts.empac_date', '>=', $from)
        ->whereDate('tbl_employee_accounts.empac_date', '<=', $to)
        ->select('tbl_employee_accounts.*', 'tbl_employees.emp_name');

        // Apply filters based on user role and input
        if (Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager') {
            if ($employee) {
                $query->where('tbl_employee_accounts.empac_emp_id', $employee);
            }
        } else {
            $query->where('tbl_employee_accounts.empac_emp_id', $employee);
        }

        $emp = $query->orderBy('tbl_employee_accounts.empac_date', 'asc')
            ->orderBy('tbl_employee_accounts.id', 'asc')
            ->get();
        
        $emp_data ='<table id="example" class="table table-sm table-condensed" style="width:100%">
        <thead style="background-color:lightgray;color:black">
                <tr style="padding: 1px;">
                    <th class="text-left" style="padding: 1px;">Sr#</th>
                    <th class="text-left" style="padding: 1px;">Date</th>
                    <th class="text-left" style="padding: 1px;">Invoice#</th>
                    <th class="text-left" style="padding: 1px;">Employee Name</th>
                    <th class="text-center" style="padding: 1px;">Debit</th>
                    <th class="text-center" style="padding: 1px;">Credit</th>
                    <th class="text-center" style="padding: 1px;">Prev Balance</th>
                    <th class="text-center" style="padding: 1px;">Net Balance</th>
                </tr>
            </thead>
        <tbody>';
        $balance=0;   
        if ($emp->count()>0)
        {
            foreach($emp as $key=>$list)
            {
                $cust_acc = TblEmployeeAccount::where('empac_emp_id', '=', $list->empac_emp_id)
                ->where(function ($query) use ($list) {
                    $query->where('empac_date', '<', $list->empac_date)
                        ->orWhere(function ($query) use ($list) {
                            $query->where('empac_date', '=', $list->empac_date)
                                ->where('id', '<', $list->id);
                        });
                })
                ->sum('empac_balance');
            
                $pre_balance = $cust_acc;
                $sr=$key+1;
                $type='<span class="badge badge-primary">Credit</span>';
                if($list->empac_balance>0)
                {
                    $type='<span class="badge badge-success">Debit</span>';
                }
                $total_earnings+=$list->empac_withdrawl;
                $total_withdraw+=$list->empac_income;
                $emp_data .='<tr style="padding: 1px;">
                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left" style="padding: 1px;">'.Carbon::parse($list->empac_date)->format('d-M-Y').'</td>
                <td class="text-left" style="padding: 1px;">'.$list->empac_invoice_no.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->emp_name.'</td>
                <td class="text-right" style="padding: 1px;">'.number_format($list->empac_withdrawl, 2, '.', ',').'</td>
                <td class="text-right" style="padding: 1px;">'.number_format($list->empac_income, 2, '.', ',').'</td>
                <td class="text-right" style="padding: 1px;">'.number_format($pre_balance, 2, '.', ',').'</td>
                <td class="text-right" style="padding: 1px;">'.number_format(($list->empac_balance+$pre_balance), 2, '.', ',').'</td>
                
                </tr>';
            }
            $emp_data .='<tr style="padding: 1px;">
                <th class="text-left" style="padding: 1px;">Total</th>
                <th class="text-left" style="padding: 1px;"></th>
                <th class="text-left" style="padding: 1px;"></th>
                <th class="text-left" style="padding: 1px;"></th>
                <th class="text-right" style="padding: 1px;">'.number_format($total_earnings, 2, '.', ',').'</th>
                <th class="text-right" style="padding: 1px;">'.number_format($total_withdraw, 2, '.', ',').'</th>
                <th class="text-left" style="padding: 1px;"></th>
                <th class="text-right" style="padding: 1px;"></th>
            </tr>';
        }
        $emp_data.='</tbody></table>
        ';
        echo $emp_data;    
    }
    //withdraw Payment
    public function withdrawpayment(Request $request)
    {
            $count=TblInvoiceNo::count();
                if($count==0)
                { 
                $add_inv=new TblInvoiceNo;
                $add_inv->inv_empac_invoice_no=1;
                $add_inv->save();
                }else if($count==1)
                {
                $add_inv=TblInvoiceNo::find(1);
                $add_inv->inv_empac_invoice_no=$add_inv->inv_empac_invoice_no+1;
                $add_inv->update();
                }
                $inv_no=TblInvoiceNo::select('inv_empac_invoice_no')->first();
                $invoice_no="WD-".$inv_no->inv_empac_invoice_no;
                //add payment
                $payment=new TblEmployeeAccount;
                $payment->empac_emp_id=$request->emp_id;
                $payment->empac_user_id=Auth::user()->id;
                $payment->empac_withdrawl=0;
                $payment->empac_invoice_no=$invoice_no;
                $payment->empac_income=$request->emp_income;
                $payment->empac_balance=0-$request->emp_income;
                $payment->empac_note=$request->note;
                $payment->empac_date=$request->emp_acc_date;
                $payment->empac_processed_by=$request->addedby;
                $payment->save();
                // fetch from Employee
                $employee  = TblEmployee::where('id','=',$request->emp_id)->latest('id')->first();
                // add data into tblcashflow 
                $cashflow = new TblCashFlow();
                $cashflow->cf_invoice_no = $invoice_no;
                $cashflow->cf_total = $request->emp_income;
                $cashflow->cf_cash_in = 0;
                $cashflow->cf_cash_out = $request->emp_income;
                $cashflow->cf_balance =$request->emp_income - $request->emp_income;
                
                
                $cashflow->cf_party = $employee ->emp_name;
                $cashflow->cf_type = 'Withdraw Employee payment';
                $cashflow->cf_date = Carbon::now()->format('Y-m-d');
                
                $cashflow->save();
            return response()->json([
                'status'=>200
                ]);

    }
    public function fetchtypebasedemployees(Request $request)
    {
        $type = $request->type;
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager')
        {
            $data['employees'] = TblEmployee::where('emp_type',$type)->where('emp_status','Y')->get();
        }
        else
        {
             // Split the store_id values into an array
             $storeIds = explode(',', Auth::user()->store_id);

             $data['employees'] =  DB::table('tbl_employees')
                  ->where('tbl_employees.emp_status','Y')
                  ->where('emp_type',$type)
                  ->select('tbl_employees.*')
                  ->orderBy('tbl_employees.emp_name', 'asc') // Add this line to sort by business_name in ascending order
                  ->get();
        }
        return response()->json($data);
    }
}
