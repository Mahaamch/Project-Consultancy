<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblEmployee;
use App\Models\TblBranch;
use App\Models\TblUserProfile;
use App\Models\TblConfigureSalary;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ConfigureSalaryController extends Controller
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
        return view('configuresalaries.index',compact('branches','mytime','employees','branchname'));
    }
    public function storeconfiguresalary(Request $request)
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $salaryalreadyexist = TblConfigureSalary::where('cnfgsal_emp_id', $request->employee_id)->where('cnfgsal_status', 'Y')->count();
        
        if ($salaryalreadyexist > 0) {
            return response()->json(["status" => 201]);
        } elseif ($request->monthly_salary === "0") {
            return response()->json(["status" => 202]);
        } elseif ($mytime === $request->wef_date && !$request->has('confirm_today')) {
            return response()->json(["status" => 203]);
        } else {
            $salary = new TblConfigureSalary();
            $salary->cnfgsal_branch_id = $request->branch_id;
            $salary->cnfgsal_user_id = Auth::user()->id;
            $salary->cnfgsal_emp_id = $request->employee_id;
            $salary->cnfgsal_emp_type = $request->role;
            $salary->cnfgsal_monthly_salary = number_format($request->monthly_salary, 2, '.', '');
            $salary->cnfgsal_allowance_amount = number_format($request->allowance_amount, 2, '.', '');
            $salary->cnfgsal_total_amount = number_format($request->total_amount, 2, '.', '');
            $salary->cnfgsal_attendance_basesalary = $request->attendance_basesalary;
            $salary->cnfgsal_wef_date = $request->wef_date;
            $salary->cnfgsal_wef_status = 'Y';
            $salary->cnfgsal_status = 'Y';
            $salary->save();
            return response()->json(["status" => 200]);
        }
    }

    public function fetchconfiguresalary()
    {
            $salary = DB::table('tbl_configure_salaries')
            ->leftjoin('tbl_employees','tbl_employees.id','=','tbl_configure_salaries.cnfgsal_emp_id')
            ->where('tbl_configure_salaries.cnfgsal_status','Y')
            ->select('tbl_configure_salaries.*','tbl_employees.emp_name')
            ->get();
        
      
        $output='';
        if($salary->count()>0)
        {

            $output .='<table id="example" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black" >
            <tr style="padding: 1px;" >
                <th class="text-center" style="padding: 1px;">Sr#</th>
                <th class="text-center" style="padding: 1px;">Employee Name</th>
                <th class="text-center" style="padding: 1px;">Monthly Salary</th>
                <th class="text-center" style="padding: 1px;">Allowance Amount</th>
                <th class="text-center" style="padding: 1px;">Total Amount</th>
                <th class="text-center" style="padding: 1px;">WEF Date</th>
                <th class="text-center" style="padding: 1px;">Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($salary as $key=> $list)
          { 
            $sr=$key+1;
            $output .='
            <tr style="padding: 1px;" >
                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                
                <td class="text-center" style="padding: 1px;">'.$list->emp_name.'</td>
                
                <td class="text-right" style="padding: 1px;">'.number_format($list->cnfgsal_monthly_salary, 2, '.', ',').'</td>
                <td class="text-right" style="padding: 1px;">'.number_format($list->cnfgsal_allowance_amount, 2, '.', ',').'</td>
                <td class="text-right" style="padding: 1px;">'.number_format($list->cnfgsal_total_amount, 2, '.', ',').'</td>
                <td class="text-left" style="padding: 1px;">'.Carbon::parse($list->cnfgsal_wef_date)->format('d-M-Y').'</td>
                ';
                $output .= '
                    <td class="text-left" style="padding: 1px;">
                        <!-- Action buttons dropdown -->
                        <div class="btn-group">
                            <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                                Actions
                            </button>
                            <div class="dropdown-menu dropdown-menu-left p-2">
                                <!-- Edit Task action -->
                                <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#editesalaryModal" title="Edit Task" class="d-flex align-items-center text-primary editicon" data-original-title="Edit Task">
                                    <i class="fa fa-edit mr-2"></i> Edit
                                </a>
                                
                                <!-- Delete Task action -->
                                <a href="#" id="' . $list->id . '" data-toggle="tooltip" title="Delete Task" class="d-flex align-items-center text-danger deleteicon" data-original-title="Remove">
                                    <i class="fa fa-trash mr-2"></i> Delete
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
    public function editconfiguresalary(Request $request)
    {
        $id = $request->id;
        $salary = TblConfigureSalary::find($id);
        $role = Auth::user()->role;
        return response()->json([
            "salary"=>$salary,
            "role"=>$role,
        ]);
    }   
    public function updateconfiguresalary(Request $request)
    {
        $id = $request->configuresalary_id;
        $salaryalreadyexist = TblConfigureSalary::where('cnfgsal_emp_id', $request->employee_id)
        ->where('cnfgsal_status', 'Y')->where('id','!=',$id)->count();
        
        if ($salaryalreadyexist > 0) {
            return response()->json(["status" => 201]);
        } elseif ($request->monthly_salary === "0") {
            return response()->json(["status" => 202]);
        }
        else
        {
            $salary = TblConfigureSalary::find($id);
            $salary->cnfgsal_branch_id = $request->branch_id;
            $salary->cnfgsal_emp_id = $request->employee_id;
            $salary->cnfgsal_emp_type = $request->role;
            $salary->cnfgsal_monthly_salary = number_format($request->monthly_salary, 2, '.', '');
            $salary->cnfgsal_allowance_amount = number_format($request->allowance_amount, 2, '.', '');
            $salary->cnfgsal_total_amount = number_format($request->total_amount, 2, '.', '');
            $salary->cnfgsal_attendance_basesalary = $request->attendance_basesalary;
            $salary->save();
            return response()->json(["status" => 200]);
        }
    }
    public function deleteconfiguresalary(Request $request)
    {
        $id = $request->id;
        $salary = TblConfigureSalary::find($id);
        $salary->cnfgsal_status = 'N';
        $salary->save();
        return response()->json(["status" => 200]);
    }
    public function fetchbranchesalaryusers(Request $request)
    {
        $branch_id = $request->id;
        $data['users'] = TblUserProfile::where('user_status', 'Hybrid')
            ->whereIn('role',['Employee'])
            ->where(function($query) use ($branch_id) {
                $query->where('tbl_user_profiles.branch_id', $branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
            
        return response()->json($data);
    }
    public function fetchemployeetype(Request $request)
    {
        $id = $request->id;
        $employee = TblEmployee::find($id);
        return response()->json($employee);
    }
}
