<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblEmployee;
use App\Models\TblBranch;
use App\Models\TblEmployeeLoan;
use App\Models\EmployeeAccount;
use App\Models\InvoiceNo;
use App\Models\TblReceiveLoan;
use App\Models\TblCashAccount;
use App\Models\TblGeneralLedger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class EmployeeLoanController extends Controller
{
    public function index()
    {
        $branches = TblBranch::where('branch_status','Y')->get();
        $mytime = Carbon::now()->format('Y-m-d');
        // Split the store_id values into an array
        $storeIds = explode(',', Auth::user()->store_id);

        $employees = DB::table('tbl_employees')
            ->where('tbl_employees.emp_status','Y')
            ->select('tbl_employees.*')
            ->orderBy('tbl_employees.emp_name', 'asc') // Add this line to sort by business_name in ascending order
            ->get();
            $branchname = TblBranch::where('branch_status','Y')->latest('id')->first();
        return view('employeeloans.index',compact('branches','mytime','employees','branchname'));
    }   
    public function storeloan(Request $request)
    {
        if($request->loan_amount === "0")
        {
            return response()->json(["status"=>201]);
        }
        elseif($request->monthlydeduction_amount === "0")
        {
            return response()->json(["status"=>202]);
        }
        elseif($request->monthlydeduction_amount > $request->loan_amount)
        {
            return response()->json(["status"=>203]);
        }
        else
        {
            $branch = TblBranch::where('id',$request->branch_id)->first();
            $branch_id = $branch->id;
            $branch_abbreviation = $branch->abbreviation;
    
            // Check if there's an existing invoice number for the branch
            $invoiceNo = InvoiceNo::where('branch_id', $branch_id)->first();
    
            if (is_null($invoiceNo)) {
                // No existing invoice number for this branch, create a new one
                $invoiceNo = new InvoiceNo();
                $invoiceNo->branch_id = $branch_id;
                $invoiceNo->loan_no = 1;
                $invoiceNo->save();
            } else {
                // Increment the existing invoice number for the branch
                $invoiceNo->loan_no++;
                $invoiceNo->save();
            }
    
            $invoice_no = $branch_abbreviation . '-EL-' . $invoiceNo->loan_no;
            //check if data is not available of an employee in employee loan table
            $employeeloan = TblEmployeeLoan::where('employee_id',$request->employee_id)->count();
            $previousremaining = TblEmployeeLoan::where('employee_id',$request->employee_id)->latest('id')->first();
            if($employeeloan > 0)
            {
                $loan = new TblEmployeeLoan();
                $loan->user_id = Auth::user()->id;
                $loan->branch_id = $request->branch_id;
                $loan->employee_id = $request->employee_id;
                $loan->invoice_no = $invoice_no;
                $loan->date = $request->date;
                $loan->loan_amount = number_format($request->loan_amount, 2, '.', '');
                $loan->loan_back = 0;
                $loan->remaining_loan = number_format($request->loan_amount + $previousremaining->remaining_loan, 2, '.', '');
                $loan->monthlydeduction_amount = number_format($request->monthlydeduction_amount, 2, '.', '');
                $loan->status = 'Y';
                $loan->save();
            }
            else
            {
                $loan = new TblEmployeeLoan();
                $loan->user_id = Auth::user()->id;
                $loan->branch_id = $request->branch_id;
                $loan->employee_id = $request->employee_id;
                $loan->invoice_no = $invoice_no;
                $loan->date = $request->date;
                $loan->loan_amount = number_format($request->loan_amount, 2, '.', '');
                $loan->loan_back = 0;
                $loan->remaining_loan = number_format($request->loan_amount, 2, '.', '');
                $loan->monthlydeduction_amount = number_format($request->monthlydeduction_amount, 2, '.', '');
                $loan->status = 'Y';
                $loan->save();
            }
            
            //Insert into accounts
            $account = new EmployeeAccount();
            $account->emp_id = $request->employee_id;
            $account->user_id = Auth::user()->id;
            $account->branch_id = $request->branch_id;
            $account->emp_withdrawl = 0;
            $account->emp_income = number_format($request->loan_amount, 2, '.', '');
            $account->payment_type = 'Credit';
            $account->note = 'Employee Loan';
            $account->emp_invoice_no = $invoice_no;
            $account->processed_by = Auth::user()->name;
            $account->balance = 0 - number_format($request->loan_amount, 2, '.', '');
            $account->emp_acc_date = $request->date;
            $account->description = 'Employee Loan';
            $account->save();
            return response()->json(["status"=>200]);
        }
    }
    public function fetchemployeeloan(Request $request)
    {
        
            $loan = DB::table('tbl_employees')
            ->leftjoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_employees.store_id')
            ->where('tbl_employees.emp_status','Y')
            ->select('tbl_employees.*','tbl_sale_stores.name')
            ->orderBy('tbl_employees.emp_name', 'asc')
            ->get();
       
        $output='';
        if($loan->count()>0)
        {
            $output .='<table id="example" class="table-sm table-condensed lines" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
            <tr style="padding: 1px;" class="lines">
                <th class="text-center lines" style="padding: 1px;">Sr#</th>
                <th class="text-center lines" style="padding: 1px;">Branch</th>
                <th class="text-center lines" style="padding: 1px;">Employee Name</th>
                <th class="text-center lines" style="padding: 1px;">Contact#</th>
                <th class="text-center lines" style="padding: 1px;">Remaining Loan Amount</th>
                <th class="text-center lines" style="padding: 1px;">Action</th>
            </tr>
          </thead>
          <tbody>';
          $employeeloancount = 0;
          $remainingamount = 0;
          $sr=1;
          foreach($loan as $key=> $list)
          { 
            $employeeloancount = DB::table('tbl_employee_loans')
            ->where('employee_id',$list->id)
            ->count();
            $remainingamount = DB::table('tbl_employee_loans')
            ->where('employee_id',$list->id)
            ->latest('id')->first();
            if($employeeloancount > 0)
            {
                $output .='
                <tr style="padding: 1px;" class="lines">
                    <td class="text-left lines" style="padding: 1px;">'.$sr++.'</td>
                    <td class="text-left lines" style="padding: 1px;">'.($list->branch_name ?? 'Main Head Office').'</td>
                    <td class="text-left lines" style="padding: 1px;">'.$list->emp_name.'</td>
                    <td class="text-left lines" style="padding: 1px;">'.$list->contact.'</td>
                    <td class="text-right lines" style="padding: 1px;">'.number_format($remainingamount->remaining_loan ?? 0, 2, '.', ',').'</td>
                    
                    <td class="text-center lines" style="padding: 1px;">
                        <!-- Action buttons dropdown -->
                        <div class="btn-group">
                            <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                                Actions
                            </button>
                            <div class="dropdown-menu dropdown-menu-left p-2">
                                <!-- View Task action -->
                                <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#showmodal" title="View Task" class="d-flex align-items-center text-success showIcon" data-original-title="View Task">
                                    <i class="fa fa-eye mr-2"></i> View
                                </a>
                            </div>
                        </div>
                    </td>

                </tr>';
            }
            
          }
          $output .='</tbody></table>';
        }
        else 
        {
	      $output .='<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
	    }
        return response()->json($output);
    }
    public function receiveloan()
    {
        $branches = TblBranch::where('branch_status','Y')->get();
        $mytime = Carbon::now()->format('Y-m-d');
        // Split the store_id values into an array
        $storeIds = explode(',', Auth::user()->store_id);

        $employees = DB::table('tbl_employees')
            ->where('tbl_employees.emp_status','Y')
            ->select('tbl_employees.*')
            ->orderBy('tbl_employees.emp_name', 'asc') // Add this line to sort by business_name in ascending order
            ->get();
            $branchname = TblBranch::where('branch_status','Y')->latest('id')->first();
        return view('employeeloans.receiveloan',compact('branches','employees','mytime','branchname'));    
    }
    public function fetchdynamicemployeeremainingloanamount(Request $request)
    {
        $employeeloan = TblEmployeeLoan::where('employee_id',$request->employee_id)->latest('id')->first();
        return response()->json([
            'employeeloan'=>$employeeloan
        ]);
    }
    public function storeemployeereceiveloan(Request $request)
    {
        if($request->loan_amount == 0 || $request->loan_amount < 0)
        {
            return response()->json(["status"=>201]);
        }
        elseif($request->receive_amount == 0)
        {
            return response()->json(["status"=>202]);
        }
        elseif($request->receive_amount > $request->loan_amount)
        {
            return response()->json(["status"=>203]);
        }
        else
        {
            $branch = TblBranch::where('id',$request->branch_id)->first();
            $branch_id = $branch->id;
            $branch_abbreviation = $branch->abbreviation;

            // Check if there's an existing invoice number for the branch
            $invoiceNo = InvoiceNo::where('branch_id', $branch_id)->first();

            if (is_null($invoiceNo)) {
                // No existing invoice number for this branch, create a new one
                $invoiceNo = new InvoiceNo();
                $invoiceNo->branch_id = $branch_id;
                $invoiceNo->recloan_no = 1;
                $invoiceNo->save();
            } else {
                // Increment the existing invoice number for the branch
                $invoiceNo->recloan_no++;
                $invoiceNo->save();
            }

            $invoice_no = $branch_abbreviation . '-RL-' . $invoiceNo->recloan_no;
            $receiveingloan = new TblReceiveLoan();
            $receiveingloan->user_id = Auth::user()->id;
            $receiveingloan->branch_id = $request->branch_id;
            $receiveingloan->employee_id = $request->employee_id;
            $receiveingloan->invoice_no = $invoice_no;
            $receiveingloan->loan_amount = number_format($request->loan_amount, 2, '.', '');
            $receiveingloan->receive_amount = number_format($request->receive_amount, 2, '.', '');
            $receiveingloan->date = $request->date;
            $receiveingloan->status = 'Y';
            $receiveingloan->save();
            //Insert data into employee loan
            $previousemployeeloan = TblEmployeeLoan::where('employee_id',$request->employee_id)->latest('id')->first();
            $employeeloan = new TblEmployeeLoan();
            $employeeloan->user_id = Auth::user()->id;
            $employeeloan->branch_id = $request->branch_id;
            $employeeloan->employee_id = $request->employee_id;
            $employeeloan->invoice_no = $invoice_no;
            $employeeloan->date = $request->date;
            $employeeloan->loan_amount = 0;
            $employeeloan->loan_back = number_format($request->receive_amount, 2, '.', '');
            $employeeloan->remaining_loan = number_format($previousemployeeloan->remaining_loan - $request->receive_amount, 2, '.', '');
            $employeeloan->monthlydeduction_amount = number_format($previousemployeeloan->monthlydeduction_amount, 2, '.', '');
            $employeeloan->status = 'Y';
            $employeeloan->save();
           
            //into cash account 
            $cashaccount = new TblCashAccount();
            $cashaccount->user_id = Auth::user()->id;
            $cashaccount->branch_id = $request->branch_id;
            $cashaccount->invoice_no = $invoice_no;
            $cashaccount->total_bill_amount = number_format($request->receive_amount, 2, '.', '');
            $cashaccount->paid_amount = 0;
            $cashaccount->balance = number_format($request->receive_amount, 2, '.', '');
            $cashaccount->payment_type = 'Debit';
            $cashaccount->cashaccount_id = 1;
            $cashaccount->payment_method = 'Cash';
            $cashaccount->date = $request->date;
            $cashaccount->description = $request->description;
            $cashaccount->save();
            
            //insert into general ledger for cash account debit
            $generalledger_debit = new TblGeneralLedger();
            $generalledger_debit->user_id = Auth::user()->id;
            $generalledger_debit->branch_id = $request->branch_id;
            $generalledger_debit->account_id = 1;
            $generalledger_debit->role = 'Cash Account';
            $generalledger_debit->invoice_no = $invoice_no;
            $generalledger_debit->date = $request->date;
            $generalledger_debit->type = 'Receive Loan';
            $generalledger_debit->freight = 0;
            $generalledger_debit->debit = number_format($request->receive_amount, 2, '.', '');
            $generalledger_debit->credit = 0;
            $generalledger_debit->balance = number_format($request->receive_amount, 2, '.', '');
            $generalledger_debit->save();

            //insert into general ledger for cash account credit
            $generalledger_debit = new TblGeneralLedger();
            $generalledger_debit->user_id = Auth::user()->id;
            $generalledger_debit->branch_id = $request->branch_id;
            $generalledger_debit->account_id = $request->employee_id;
            $generalledger_debit->role = 'Employee';
            $generalledger_debit->invoice_no = $invoice_no;
            $generalledger_debit->date = $request->date;
            $generalledger_debit->type = 'Credit';
            $generalledger_debit->transaction_type = 'Received Loan';
            $generalledger_debit->freight = 0;
            $generalledger_debit->debit = 0;
            $generalledger_debit->credit = number_format($request->receive_amount, 2, '.', '');
            $generalledger_debit->balance = 0 - number_format($request->receive_amount, 2, '.', '');
            $generalledger_debit->save();
            return response()->json(["status"=>200]);
        }
    }
    public function fetchemployeereceiveloan(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        
            $loan = DB::table('tbl_receive_loans')
            ->leftjoin('tbl_branches','tbl_branches.id','=','tbl_receive_loans.branch_id')
            ->leftjoin('employees','employees.id','=','tbl_receive_loans.employee_id')
            ->where('tbl_receive_loans.status','Y')
            ->whereDate('tbl_receive_loans.date', '>=', $from)
            ->whereDate('tbl_receive_loans.date', '<=', $to)
            ->select('tbl_receive_loans.*','tbl_branches.branch_name','employees.emp_name')
            ->orderBy('tbl_receive_loans.date', 'asc')
            ->get();
       
        $output='';
        if($loan->count()>0)
        {
            $output .='<table id="example" class="table-sm table-condensed lines" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
            <tr style="padding: 1px;" class="lines">
                <th class="text-center lines" style="padding: 1px;">Sr#</th>
                <th class="text-center lines" style="padding: 1px;">Date</th>
                <th class="text-center lines" style="padding: 1px;">Invoice#</th>
                <th class="text-center lines" style="padding: 1px;">Branch</th>
                <th class="text-center lines" style="padding: 1px;">Employee</th>
                <th class="text-center lines" style="padding: 1px;">Loan Amount</th>
                <th class="text-center lines" style="padding: 1px;">Received Amount</th>
            </tr>
          </thead>
          <tbody>';
          foreach($loan as $key=> $list)
          { 
            $sr=$key+1;
            
            $output .='
            <tr style="padding: 1px;" class="lines">
                <td class="text-left lines" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left lines" style="padding: 1px;" class="text-left">'.Carbon::parse($list->date)->format('d-M-Y').'</td>
                <td class="text-left lines" style="padding: 1px;" class="text-left">'.$list->invoice_no.'</td>
                <td class="text-left lines" style="padding: 1px;">'.($list->branch_name ?? 'Main Head Office').'</td>
                <td class="text-left lines" style="padding: 1px;">'.$list->emp_name.'</td>
                <td class="text-right lines" style="padding: 1px;">'.number_format($list->loan_amount, 2, '.', ',').'</td>
                <td class="text-right lines" style="padding: 1px;">'.number_format($list->receive_amount, 2, '.', ',').'</td>
                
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
    public function showemployeeloandetail(Request $request)
    {
        $id = $request->id;
        $employee = Employee::find($id);
        $branch = TblBranch::where('id',$employee->branch_id)->first();
        $loandetails = TblEmployeeLoan::where('employee_id',$employee->id)->get();
        $output = "";
        $totalloan=0;
        $totalloanback=0;
        if($loandetails->count()>0)
        {
            $output .='<table id="example" class="table-sm table-condensed lines" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
            <tr style="padding: 1px;" class="lines">
                <th class="text-center lines" style="padding: 1px;">Sr#</th>
                <th class="text-center lines" style="padding: 1px;">Date</th>
                <th class="text-center lines" style="padding: 1px;">Invoice#</th>
                <th class="text-center lines" style="padding: 1px;">Loan Issued</th>
                <th class="text-center lines" style="padding: 1px;">Loan Returned</th>
                <th class="text-center lines" style="padding: 1px;">Remaining Loan</th>
                <th class="text-center lines" style="padding: 1px;">Monthly Deduction</th>
            </tr>
          </thead>
          <tbody>';
          foreach($loandetails as $key=> $list)
          {
            $sr=$key+1;
            $totalloan+=$list->loan_amount;
            $totalloanback+=$list->loan_back;
            $output .='
            <tr style="padding: 1px;" class="lines">
                <td class="text-left lines" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left lines" style="padding: 1px;">'.date('d-m-Y', strtotime($list->date)).'</td>
                <td class="text-left lines" style="padding: 1px;">'.$list->invoice_no.'</td>
                <td class="text-right lines" style="padding: 1px;">'.number_format($list->loan_amount ?? 0, 2, '.', ',').'</td>
                <td class="text-right lines" style="padding: 1px;">'.number_format($list->loan_back ?? 0, 2, '.', ',').'</td>
                <td class="text-right lines" style="padding: 1px;">'.number_format($list->remaining_loan ?? 0, 2, '.', ',').'</td>
                <td class="text-right lines" style="padding: 1px;">'.number_format($list->monthlydeduction_amount ?? 0, 2, '.', ',').'</td>
            </tr>';
          }
          $output .='
          <tr style="padding: 1px;" class="lines">
                <th class="text-left lines" style="padding: 1px;">Total</th>
                <th class="text-left lines" style="padding: 1px;"></th>
                <th class="text-left lines" style="padding: 1px;"></th>
                <th class="text-right lines" style="padding: 1px;">'.number_format($totalloan, 2, '.', ',').'</th>
                <th class="text-right lines" style="padding: 1px;">'.number_format($totalloanback, 2, '.', ',').'</th>
                <th class="text-left lines" style="padding: 1px;"></th>
                <th class="text-left lines" style="padding: 1px;"></th>
            </tr>
          </tbody></table>';
        }
        else 
        {
	      $output .='<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
	    }
        return response()->json([
            "employee"=>$employee,
            "branch"=>$branch,
            "output"=>$output,
        ]);
    }
}
