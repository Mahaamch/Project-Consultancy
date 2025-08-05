<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblEmployee;
use App\Models\TblBranch;
use App\Models\TblEmployeeWithdraw;
use App\Models\TblUserProfile;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EmployeeWithdrawController extends Controller
{
    public function index()
    {
        $branches = TblBranch::where('branch_status','Y')->get();
        $branchname = TblBranch::where('branch_status','Y')->latest('id')->first();
        $mytime = Carbon::now()->format('Y-m-d');
        // Split the store_id values into an array
        $storeIds = explode(',', Auth::user()->store_id);

        $employees = DB::table('tbl_employees')
            ->where('tbl_employees.emp_status','Y')
            ->select('tbl_employees.*')
            ->orderBy('tbl_employees.emp_name', 'asc') // Add this line to sort by business_name in ascending order
            ->get();
        return view('employeewithdraws.index',compact('branches','mytime','employees','branchname'));
    }
    public function storeemployeewithdraw(Request $request)
    {
        //store data into employee withdraw
        $employeewithdraw = new TblEmployeeWithdraw();
        $employeewithdraw->withdraw_user_id = Auth::user()->id;
        $employeewithdraw->withdraw_branch_id = $request->branch_id;
        $employeewithdraw->withdraw_emp_id = $request->employee_id;
        $employeewithdraw->withdraw_date = $request->withdraw_date;
        $employeewithdraw->withdraw_reason = $request->withdraw_reason;
        $employeewithdraw->withdraw_status  =  'Y';
        $employeewithdraw->save();
        //update status from employee table
        $id = $request->employee_id;
        $employee = TblEmployee::find($id);
        $employee->emp_status = 'N';
        $employee->save();
        //update from user profile table
        /* $userprofile = TblUserProfile::where('role','Employee')->where('type_id',$id)->first();
        $userprofile->user_status = 'N';
        $userprofile->save(); */
        return response()->json(["status"=>200]);
    }
    public function fetchemployeeswithdraw(Request $request)
    {
        
            $withdrawemployee = DB::table('tbl_employee_withdraws')
            ->leftjoin('tbl_employees','tbl_employees.id','=','tbl_employee_withdraws.withdraw_emp_id')
            ->where('tbl_employee_withdraws.withdraw_status','Y')
            ->select('tbl_employee_withdraws.*','tbl_employees.emp_name','tbl_employees.emp_type')
            ->orderBy('tbl_employees.emp_name', 'asc')
            ->get();
        
        $output='';
        if($withdrawemployee->count()>0)
        {
            $output .='<table id="example" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr style="padding: 1px;">
                <th class="text-left lines" style="padding: 1px;">Sr#</th>
                <th class="text-left lines" style="padding: 1px;">Employee Name</th>
                <th class="text-left lines" style="padding: 1px;">Withdraw Date</th>
                <th class="text-center lines" style="padding: 1px;">Action</th>
            </tr>
          </thead>
          <tbody>';
          $employeeloancount = 0;
          $remainingamount = 0;
          $sr=1;
          foreach($withdrawemployee as $key=> $list)
          { 
            $output .='
                <tr style="padding: 1px;">
                    <td class="text-left lines" style="padding: 1px;">'.$sr++.'</td>
                    <td class="text-left lines" style="padding: 1px;">'.$list->emp_name.'</td>
                    <td class="text-left lines" style="padding: 1px;">'.date('d-m-Y', strtotime($list->withdraw_date)).'</td>
                    
                    <td class="text-center lines" style="padding: 1px;">
                        <!-- Action buttons dropdown -->
                        <div class="btn-group">
                            <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                                Actions
                            </button>
                            <div class="dropdown-menu dropdown-menu-left p-2">
                                <!-- View Task action -->
                                <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#showmodal" title="View Task" class="d-flex align-items-center text-success showIcon" data-original-title="View Task">
                                    <i class="fa fa-eye mr-2"></i> View Detail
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
    public function showemployeewithdraw(Request $request)
    {
        $id = $request->id;
        $employeewithdraw = TblEmployeeWithdraw::find($id);
        $employee = TblEmployee::where('id',$employeewithdraw->withdraw_emp_id)->first();
        $branch = TblBranch::where('id',$employeewithdraw->withdraw_branch_id)->first();
        return response()->json([
            'employeewithdraw'=>$employeewithdraw,
            'employee'=>$employee,
            'branch'=>$branch,
        ]);
    }
}
