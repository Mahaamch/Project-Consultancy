<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblBranch;
use App\Models\TblCalendar;
use App\Models\Employee;
use App\Models\EmployeeAccount;
use App\Models\TblSalesMan;
use App\Models\TblMarketManager;
use App\Models\TblSalesmanAccount;
use App\Models\TblMarketmanagerAccount;
use App\Models\TblEmployeeAttendance;
use App\Models\TblConfigureSalary;
use App\Models\TblEmployeeLoan;
use App\Models\TblEmployeeAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class SalaryCycleController extends Controller
{
    public function index()
    {
        $branches = TblBranch::where('branch_status','Y')->get();
        $years = TblCalendar::where('cal_branch_id', Auth::user()->branch_id)
        ->where('cal_status', 'Y')
        ->select('cal_year')
        ->distinct()
        ->get();
        $branchname = TblBranch::where('branch_status','Y')->latest('id')->first();
       /*  $singlebranchyear = TblCalendar::where('cal_branch_id', $branchname->id)
        ->where('cal_status', 'Y')
        ->select('cal_year')
        ->distinct()
        ->get(); */
        return view('salarycycles.index',compact('branches','years','branchname'));
    }
    public function fetchbranchwiseyear(Request $request)
    {
        $branch_id = $request->id;
        $data['years'] = TblCalendar::where('cal_branch_id', $branch_id)
            ->where('cal_status', 'Y')
            ->distinct()
            ->pluck('cal_year'); // Get distinct years
        return response()->json($data);
    }
    public function runsalarycycle(Request $request)//
    {
        $now = Carbon::now();
        $monthName = $request->month;
        $monthNumber = Carbon::parse($monthName)->month;
        $total_amount=0;
        $current_year = date('Y');
        $current_month = date('F');
        $curr_month = $request->month;
        $curr_year = $request->year;
        $employeeloan_data="";
        // Get the first and last day of the previous month
        $firstDayOfPreviousMonth = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
        $lastDayOfPreviousMonth = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
        // Get the number of days in the previous month
        $daysInPreviousMonth = Carbon::now()->subMonth()->daysInMonth;
        $status = TblCalendar::where('cal_year', '=', $current_year)
        ->where('cal_month', '=', $request->month)
        ->where('cal_salary_status', '=', 'submit')
        ->first();
        if ($current_year == $request->year && $current_month == $request->month)
        {
            if ($status!=null)
            {
                //The Current Salary Cycle is already generated.Please Wait for Next Month
                return response()->json(['status' => 400,]);
            }
            else
            {
                //fetch configure employees salary
                $employees = DB::table('tbl_configure_salaries')
                ->where('tbl_configure_salaries.cnfgsal_status','Y')
                ->select('tbl_configure_salaries.*')
                ->get();
                $employeesconfiguresalary = DB::table('tbl_configure_salaries')
                ->where('tbl_configure_salaries.cnfgsal_status','Y')
                ->count();
                //Check submit 
                $check  = TblCalendar::where('cal_year', '=', $current_year)
                ->where('cal_month', '=', $request->month)
                ->first(); 
                $employees_data=[];
                $employeesloan_data=[];
                $employeeattendancecountwithwef = 0;
                $employeeattendancecountwithoutwef = 0;
                $employee_salary = 0;
                $employee_salarywithoutwef = 0;
                if($employeesconfiguresalary > 0)
                {
                    foreach ($employees as $list)
                    {
                            
                            $employee_data = TblConfigureSalary::where('cnfgsal_emp_id', '=',$list->cnfgsal_emp_id)
                            
                            ->where('cnfgsal_status','Y')
                            ->latest('id')
                            ->first();
                           
                            if($employee_data->cnfgsal_wef_status === "Y")
                            {
                                $wef_date = $employee_data->cnfgsal_wef_date; // e.g., '2024-09-01'
                                $wefDateParsed = Carbon::parse($wef_date);
                                $lastDayOfPreviousMonthParsed = Carbon::parse($lastDayOfPreviousMonth);
                                // Check if wef_date is in the current month compared to the lastDayOfPreviousMonth
                                if ($wefDateParsed->greaterThanOrEqualTo(Carbon::now()->startOfMonth())) {
                                    $daysDifference = ($wefDateParsed->diffInDays($lastDayOfPreviousMonthParsed)+1) * -1; // Negative value
                                } else {
                                    $daysDifference = ($wefDateParsed->diffInDays($lastDayOfPreviousMonthParsed)+1); // Positive value
                                }
                                    // Calculate intermediate value
                                $intermediate_value = ($employee_data->cnfgsal_total_amount / $daysInPreviousMonth) * ($daysDifference);
                                
                                $total_amount=(int) floor($intermediate_value);
                            }
                            else
                            {
                                $total_amount=(int) floor($employee_data->cnfgsal_total_amount);
                            }
                            

                            
                            // Query to count employee attendance for the 
                            $employeeattendancecountwithwef = TblEmployeeAttendance::where('empatt_emp_id', $list->cnfgsal_emp_id)
                          
                            ->whereDate('empatt_date', '>=', $firstDayOfPreviousMonth)  // From wef_date
                            ->whereDate('empatt_date', '<=', $lastDayOfPreviousMonth)  // To current date
                            ->whereIn('empatt_att_status', ['Present','Holiday'])
                            ->where('empatt_status','Y')
                            ->count();
                            $employeeattendancecountwithoutwef = TblEmployeeAttendance::where('empatt_emp_id', $list->cnfgsal_emp_id)
                            
                            ->whereDate('empatt_date', '>=', $firstDayOfPreviousMonth)  // From first day of previous month
                            ->whereDate('empatt_date', '<=', $lastDayOfPreviousMonth)  // To last day of previous month
                            ->whereIn('empatt_att_status', ['Present','Holiday'])
                            ->where('empatt_status','Y')
                            ->count();
                            
                            if($employee_data->cnfgsal_attendance_basesalary === 'Yes')
                            {
                                $employee_salary=(int) floor(($employee_data->cnfgsal_total_amount/$daysInPreviousMonth)* $employeeattendancecountwithwef);
                                $employee_salarywithoutwef=(int) floor(($employee_data->cnfgsal_total_amount/$daysInPreviousMonth)* $employeeattendancecountwithoutwef);
                            }
                            else
                            {
                                $employee_salary=(int) floor($total_amount);
                                $employee_salarywithoutwef=(int) floor($employee_data->cnfgsal_total_amount);
                            }
                            
                            if ($employee_data) 
                            {
                                //accounting entery without LOAN
                                if($employee_data->cnfgsal_wef_status = 'Y')
                                {
                                    if($employee_salary > 0)
                                    {
                                        $employees_data[]=[
                                            'empac_emp_id' => $list->cnfgsal_emp_id,
                                            'empac_user_id' => Auth::user()->id,
                                            'empac_withdrawl' => 0,
                                            'empac_income' => number_format($employee_salary , 2, '.', ''),
                                            'empac_payment_type' => 'Credit',
                                            'empac_note' => 'Monthly Salary',
                                            'empac_invoice_no' => 'MS-'.$request->month,
                                            'empac_processed_by' => Auth::user()->name,
                                            'empac_balance' => 0 - number_format($employee_salary , 2, '.', ''),
                                            'empac_date' => Carbon::now()->format('Y-m-d'),
                                            'empac_description' => 'Monthly Salary',
                                            'created_at' => $now,
                                            'updated_at' => $now,
                                        ];
                                    }
                                }
                                else
                                {
                                    if($employee_salarywithoutwef > 0)
                                    {
                                            $employees_data[]=[
                                            'empac_emp_id' => $list->cnfgsal_emp_id,
                                            'empac_user_id' => Auth::user()->id,
                                            'empac_withdrawl' => 0,
                                            'empac_income' => number_format($employee_salarywithoutwef , 2, '.', ''),
                                            'empac_payment_type' => 'Credit',
                                            'empac_note' => 'Monthly Salary',
                                            'empac_invoice_no' => 'MS-'.$request->month,
                                            'empac_processed_by' => Auth::user()->name,
                                            'empac_balance' => 0 - number_format($employee_salarywithoutwef , 2, '.', ''),
                                            'empac_date' => Carbon::now()->format('Y-m-d'),
                                            'empac_description' => 'Monthly Salary',
                                            'created_at' => $now,
                                            'updated_at' => $now,
                                        ];
                                    }
                                }
                            }
                            $employee_data->cnfgsal_wef_status = 'N';
                            $employee_data->save();
                            
                    }
                    TblEmployeeAccount::insert($employees_data);
                    if ($check) {
                        $check->cal_salary_status = "submit";
                        $check->update();
                    }

                    return response()->json(['status' => 200]); // ✅ Salary cycle completed successfully
                    
                    
                }
                else
                {
                    return response()->json(["status"=>302]);
                }
                
            }
        }
        else
        {
            return response()->json([
                'status' => 401,
            ]);
        }
    }
    public function fetchsalarycalendar(Request $request)
    {
        $branch_id = $request->branch_id;
      
                $calendar = DB::table('tbl_calendars')
                ->where('tbl_calendars.cal_status','Y')
                ->select('tbl_calendars.*')
                ->orderBy('tbl_calendars.id', 'asc')
                ->get();    
           
            
       
        $output = '';
        $currentmonth = Carbon::now()->format('F');
        $currentyear = Carbon::now()->format('Y');
        if ($calendar->count() > 0)
        {
            $output .= '<table id="example" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black" >
                <tr style="padding: 1px;" >
                    <th class="text-left" style="padding: 1px;">Sr#</th>
                    <th class="text-left" style="padding: 1px;">Year</th>
                    <th class="text-left" style="padding: 1px;">Month</th>
                    <th class="text-left" style="padding: 1px;">Status</th>
                    
                </tr>
            </thead>
          <tbody>';
            foreach ($calendar as $key => $list) {
                $sr = $key + 1;
                
                $output .= '<tr style="padding: 1px;" >
              <td class="text-left" style="padding: 1px;">' . $sr . '</td>
              <td class="text-left" style="padding: 1px;">' . $list->cal_year . '</td>
              <td class="text-left" style="padding: 1px;">' . $list->cal_month . '</td>
              <td class="text-left" style="padding: 1px;">';
                if ($currentyear === $list->cal_year && $list->cal_month == $currentmonth && $list->cal_salary_status == "submit")
                {
                    $output .= '<span class="badge badge-pill bg-success inv-badge" style="color:white">Active</span>';
                }
                elseif ($currentyear != $list->cal_year && $list->cal_month == $currentmonth && $list->cal_salary_status == "submit")
                {
                    $output .= '<span class="badge badge-pill bg-info inv-badge" style="color:white">Processed</span>';
                }
                elseif ($currentyear != $list->cal_year && $list->cal_month != $currentmonth && $list->cal_salary_status == "submit")
                {
                    $output .= '<span class="badge badge-pill bg-info inv-badge" style="color:white">Processed</span>';
                }
                elseif ($currentyear != $list->cal_year && $list->cal_month == $currentmonth && $list->cal_salary_status != "submit")
                {
                    $output .= '<span class="badge badge-pill bg-danger inv-badge" style="color:white">In Active</span>';
                }
                elseif ($currentyear == $list->cal_year && $list->cal_month != $currentmonth && $list->cal_salary_status == "submit")
                {
                    $output .= '<span class="badge badge-pill bg-info inv-badge" style="color:white">Processed</span>';
                }
              
              else {

                  $output .= '<span class="badge badge-pill bg-danger inv-badge" style="color:white">In Active</span>';
              }

              $output .= ' </td>
                

              </tr>';
            }
            $output .= '</tbody></table>';
        } else {
            $output .= '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
        return response()->json($output);
    } 

}
