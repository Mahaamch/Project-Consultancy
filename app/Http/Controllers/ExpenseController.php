<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblExpenseCategory;
use App\Models\TblExpense;
use App\Models\TblCashFlow;
use App\Models\Category;
use Carbon\Carbon;
use DB;
class ExpenseController extends Controller
{
    public function index()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $category = TblExpenseCategory::where('expcat_status','=','Y')->get();
        return view('expenses.index',compact('category','mytime'));
    }
        //add expense
        public function addexpense(Request $request)
        {
           $expense=[
               'exp_expcat_id'=>$request->cat_id,
               'exp_amount'=>$request->exp_amount,
               'exp_addedby'=>$request->exp_addedby,
               'exp_date'=>$request->exp_date,
               'exp_desc'=>$request->exp_desc,
               'exp_status'=>'Y',
           ];
           TblExpense::create($expense);
           // fetch from Employee
            $category  = TblExpenseCategory::where('id','=',$request->cat_id)->latest('id')->first();
            // add data into tblcashflow 
            $cashflow = new TblCashFlow();
            $cashflow->cf_total = $request->exp_amount;
            $cashflow->cf_cash_in = 0;
            $cashflow->cf_cash_out = $request->exp_amount;
            $cashflow->cf_balance =$request->exp_amount - $request->exp_amount;;
            
            
            $cashflow->cf_party = $category ->expcat_name;
            $cashflow->cf_type = 'Expense';
            $cashflow->cf_date = $request->exp_date;
            $cashflow->save();
           return response()->json([
            'status'=>200
            ]);
        }
                //fetch Expenses
    public function fetchexpenses()
    {
        $exp=DB::table('tbl_expenses')
        ->join('tbl_expense_categories','tbl_expense_categories.id','=','tbl_expenses.exp_expcat_id')
        ->where('exp_status','=','Y')
        ->select('tbl_expense_categories.expcat_name','tbl_expenses.*')
        ->get();
        $exp_data='';
        if($exp->count()>0)
        {
            $exp_data .='<table id="add-row" class="display table-bordered table-sm">
            <thead style="background-color:lightgray;color:black">
                <tr>
                    <th>Sr#</th>
                    <th>Expense Name</th>
                    <th>Amount</th>
                    <th>Expense Added By</th>
                    <th>Expense Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';
            $total = 0;   
            foreach($exp as $key=>$list)
            {
            $total += $list->exp_amount;
            $sr=$key+1;
            $exp_data .='<tr>
            <td>'.$sr.'</td>
            <td>'.$list->expcat_name.'</td>
            <td>'.$list->exp_amount.'</td>
            <td>'.$list->exp_addedby.'</td>
            <td>'.date('d-m-Y', strtotime($list->exp_date)).'</td>
            <td>
                    <a type="button" id="'.$list->id.'" data-toggle="modal" data-target="#showExpensesModal" title="" class="fa fa-eye text-primary ml-1  showexpenseicon" data-original-title="Show Task">
                    
                </a>
                    <a type="button" id="'.$list->id.'" data-toggle="modal" data-target="#editExpensesModal" title="" class="fa fa-edit text-success ml-2  editexpenseicon" data-original-title="Edit Task">
                    
                </a>
                    <a type="button" id="'.$list->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger ml-2  deleteexpenseicon" data-original-title="Remove">
                    
                </a>
            </td>
            </tr>';
            }
            $exp_data .= '<tr>
            <th>Total</th>
            <th></th>
            <th>'.$total.'</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            </tr>';
            $exp_data .='</tbody></table>';
            echo $exp_data;
        }
        else 
        {
            echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
    }
            //edit expenses
    public function editexpenses(Request $request)
    {
        $id=$request->id;
        $exp=TblExpense::find($id);
        return response()->json($exp);
    }
          //update Expenses
    public function updateexpenses(Request $request)
    {
        $exp=TblExpense::find($request->exp_id);
        $exp_Data=[
            'exp_expcat_id'=>$request->cat_id,
            'exp_amount'=>$request->exp_amount,
            'exp_date'=>$request->exp_date,
            'exp_addedby'=>$request->exp_addedby,
            'exp_desc'=>$request->exp_desc,
        ];
        $exp->update($exp_Data);
        return response()->json([
            'status'=>200
        ]);
    }
    public function expdelete(Request $request)
    {
        $id=$request->id;
        $exp=TblExpense::find($id);
        $exp_Data=[
            'exp_status'=>'N',
        ];
        $exp->update($exp_Data);
        return response()->json([
            'status'=> 200
        ]);
    }
    public function show(Request $request)
    {
    $id = $request->id;
    $expense = TblExpense::where('id','=',$id)->latest('id')->first();
    $category = TblExpenseCategory::where('id','=',$expense->exp_expcat_id)->latest('id')->first();
    return response()->json([
        "expense"=>$expense,
        "category"=>$category,
    ]);
    }
}
