<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\TblEmployee;
use App\Models\TblEmployeeAttendance;
use App\Models\TblBranch;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DB;
class EmployeeAttendanceController extends Controller
{
    public function index()
    {
        $mytime= Carbon::now()->format('Y-m-d');
        $emp= TblEmployee::where('emp_status','Y')->get();
        return view('attendance.employeeattendancelist',compact('mytime','emp'));
    }
    public function allemployeeattendance()
    {
        $branches = TblBranch::where('branch_status','Y')->get();
        $branchname = TblBranch::where('branch_status','Y')->latest('id')->first();
        $mytime= Carbon::now()->format('Y-m-d');
        return view('employeeattendances.allemployeeattendance',compact('mytime','branches','branchname'));
    }

    public function addempattendance(Request $request)
    {
        // Check if an attendance record already exists for the employee on the given date
        $existingAttendance = TblEmployeeAttendance::where('empatt_emp_id', $request->emp_id)
            ->where('empatt_date', $request->date)
            ->where('empatt_status', 'Y')
            ->first();

        // If an existing attendance record is found, return status 202
        if ($existingAttendance) {
            return response()->json([
                'status' => 202
            ]);
        }

        // If no existing attendance record is found, proceed to add a new attendance record
        $attendance = new TblEmployeeAttendance;
        $attendance->empatt_emp_id = $request->emp_id;
        $attendance->empatt_att_status = $request->att_status;
        $attendance->empatt_date = $request->date;
        $attendance->empatt_clockin = Carbon::createFromFormat('H:i', $request->clockin)->format('h:i A');
        $attendance->empatt_clockout = Carbon::createFromFormat('H:i', $request->clockout)->format('h:i A');
        $attendance->empatt_status = 'Y';
        $attendance->save();

        return response()->json([
            'status' => 200
        ]);
    }
    public function fetchemployeeattendance()
    {
        $output='';
        $cust=DB::table('tbl_employee_attendances')
        ->join('tbl_employees','tbl_employees.id','=','tbl_employee_attendances.empatt_emp_id')
        ->where('tbl_employee_attendances.empatt_status','=','Y' )
        ->select('tbl_employee_attendances.*','tbl_employees.emp_name' ,'tbl_employees.emp_contact')
        ->get();
        $output .='<table id="example1" class="display table-bordered table-sm" style="width:100%">
        <thead style="background-color:lightgray;color:black">
            <tr>
            <th>Sr#</th>
            <th>Employee</th>
            <th>Contact</th>
            <th>Clock In</th>
            <th>Clock Out</th>
            <th>Date</th>
            <th>Attendance</th>
            <th>Action</th>
            </tr>
        </thead>
        <tbody>';
        if($cust->count()>0)
        {
            foreach($cust as $key=> $custdata)
            {   $sr=$key+1;
                $output .='<tr>
                <td>'.$sr.'</td>
                <td>'.$custdata->emp_name.'</td>
                <td>'.$custdata->emp_contact.'</td>
                <td>'.$custdata->empatt_clockin.'</td>
                <td>'.$custdata->empatt_clockout.'</td>
                <td>'.Carbon::parse($custdata->empatt_date)->format('d-M-Y').'</td>
                <td>'.$custdata->empatt_att_status.'</td>
                <td>
                <a href="#" id="'.$custdata->id.'" data-toggle="modal" data-target="#editcustomerModal" title="" class="fa fa-edit   text-primary mr-1 editcustomericon" data-original-title="Edit Task">
                </a>
                <a href="#" id="'.$custdata->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger   ml-1 deletecustomericon" data-original-title="Remove">
                </a>
                </td>
                </tr>';
            }
        }
        $output .='</tbody>
        </table>';
        echo $output;
    }
    //delete 
    public function employeeattendancedelete(Request $request)
    {
        $id=$request->id;
        $cust=TblEmployeeAttendance::find($id);
        $custData=['empatt_status'=>'N'];
        $cust->update($custData);
        return response()->json([
            'status'=> 200
        ]);
    }
    public function editemployeeattendance(Request $request)
    {
        $id=$request->id;
        $attendance=TblEmployeeAttendance::find($id);
        $emp = TblEmployee::where('id','=',$attendance->empatt_emp_id)->latest('id')->first();
        return response()->json([
            "attendance"=> $attendance,
            "emp"=> $emp,
        ]);
    }
    public function updateemployeeattendance(Request $request)
    {
        $attendance = TblEmployeeAttendance::find($request->edit_emp_id);
        if ($attendance) {
            // If the date hasn't changed, proceed with the update
            if ($attendance->empatt_date === $request->date) {
                $attendance->empatt_emp_id = $request->emp_id;
                $attendance->empatt_att_status = $request->att_status;
                $attendance->empatt_clockin = Carbon::createFromFormat('H:i', $request->clockin)->format('h:i A');
                $attendance->empatt_clockout = Carbon::createFromFormat('H:i', $request->clockout)->format('h:i A');
                $attendance->empatt_date = $request->date;
                $attendance->save();
    
                return response()->json([
                    'status' => 200
                ]);
            } else {
                // Find if an attendance record already exists for the new date
                $existingAttendance = TblEmployeeAttendance::where('empatt_emp_id', $request->emp_id)
                    ->where('empatt_date', $request->date)
                    ->first();
    
                // If an existing attendance record is found, return status 202
                if ($existingAttendance) {
                    return response()->json([
                        'status' => 202
                    ]);
                } else {
                    // Update the date and proceed with the update
                    $attendance->empatt_emp_id = $request->emp_id;
                    $attendance->empatt_att_status = $request->att_status;
                    $attendance->empatt_clockin = Carbon::createFromFormat('H:i', $request->clockin)->format('h:i A');
                    $attendance->empatt_clockout = Carbon::createFromFormat('H:i', $request->clockout)->format('h:i A');
                    $attendance->empatt_date = $request->date;
                    $attendance->save();
    
                    return response()->json([
                        'status' => 200
                    ]);
                }
            }
        }
    }
    public function employeeattendancelist()
    {
        $mytime= Carbon::now()->format('d-m-Y');
        $emp = TblEmployee::where('emp_status', '=', 'Y')->get();
        return view('attendance.employeeattendancelist',compact('mytime','emp'));
    }
    public function fetchemployeeattendancelist()
    {
        $emp=DB::table('tbl_employee_attendances')
        ->join('tbl_employees','tbl_employees.id','=','tbl_employee_attendances.empatt_emp_id')
        ->where('tbl_employee_attendances.empatt_status','=','Y')
        ->select('tbl_employees.emp_name','tbl_employee_attendances.*')
        ->get();
        $output='';
        if($emp->count()>0)
        {
            $output .='<table id="fetch-employee" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Name</th>
              <th>Clock In</th>
              <th>Clock Out</th>
              <th>Date</th>
              <th>Status</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($emp as $key=> $employeedata)
          {  $sr=$key+1;
           
            $output .='
            <tr>
                <td>'.$sr.'</td>
             
                <td>'.$employeedata->emp_name.'</td>
                <td>'.($employeedata->empatt_clockin  ?? '--').'</td>
                <td>'.($employeedata->empatt_clockout  ?? '--').'</td>
                <td>'.date('d-m-Y', strtotime($employeedata->empatt_date)).'</td>
                <td>'.$employeedata->empatt_att_status.'</td>
                <td>
                    <a href="#" id="'.$employeedata->id.'" data-toggle="modal" data-target="#editModal" title="" class="fa fa-edit text-primary mr-1 editemployeeicon" data-original-title="Edit Task">
                    </a>
                    <a href="#" id="'.$employeedata->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger ml-1 deleteicon" data-original-title="Remove">
                    </a>
                </td>  
            </tr>';
          }
          $output .='</tbody></table>';
          echo $output;
        }
        else 
        {
	      echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
	    }
    }
    public function empattendancedelete(Request $request)
    {
        $id=$request->id;
        $emp=TblEmployeeAttendance::find($id);
        $emp_Data=[
            'empatt_status'=>'N',
        ];
        $emp->update($emp_Data);
            return response()->json([
                'status'=> 200
            ]);
    }
    /* public function editempattendance(Request $request)
    {
        $id = $request->id;
        $emp = TblEmployeeAttendance::find($id);
        $emp->clockin = date('H:i', strtotime($emp->clockin));
        $emp->clockout = date('H:i', strtotime($emp->clockout));
    
        return response()->json($emp);
    } */
    /* public function updateempattendance(Request $request)
    {
        $id = $request->emp_att_id;
    
        $existingDateEntry = TblEmployeeAttendance::where('id', $id)->first(); // Fetch the existing attendance record
    
        if ($existingDateEntry->date == $request->date) {
            // Proceed with the update for the same date
            $empsalary = TblEmployeeAttendance::find($id);
            $empsalary->emp_id = $request->emp_id;
            $empsalary->date = $request->date;
            $empsalary->att_status = $request->att_status;
            // Formatting clockin and clockout to AM/PM format
            $empsalary->clockin = date("h:i A", strtotime($request->clockin));
            $empsalary->clockout = date("h:i A", strtotime($request->clockout));
            $empsalary->save();
    
            return response()->json(['status' => 200]); // Update performed successfully for the same date
        } else {
            // Check if an entry exists for the same employee on the new date
            $existingAttendance = TblEmployeeAttendance::where('date', $request->date)
                ->where('emp_id', $request->emp_id)
                ->where('id', '!=', $id)
                ->exists();
    
            if ($existingAttendance) {
                return response()->json(["status" => 202]); // Entry already exists for the same employee and new date
            } else {
                // Proceed with the update for a different date
                $empsalary = TblEmployeeAttendance::find($id);
                $empsalary->emp_id = $request->emp_id;
                $empsalary->date = $request->date;
                $empsalary->att_status = $request->att_status;
                // Formatting clockin and clockout to AM/PM format
                $empsalary->clockin = date("h:i A", strtotime($request->clockin));
                $empsalary->clockout = date("h:i A", strtotime($request->clockout));
                $empsalary->save();
    
                return response()->json(['status' => 200]); // Update performed successfully for a different date
            }
        }
    } */
    public function allempattendance()
    {
        $mytime= Carbon::now()->format('Y-m-d');
        return view('attendance.allempattendance',compact('mytime'));
    }
    /* public function addtoEmployeeattendancecartold(Request $request)
    {
        $status = 200;
        $emp = TblEmployee::where('emp_status', '=', 'Y')->get();
        $cart = session()->get('empcart', []);
        $currentDate = Carbon::now('Asia/Karachi')->toDateString();
        foreach ($emp as $key => $value) {
            $created_at = Carbon::now('Asia/Karachi')->format('h:i A');
            $cart[$key] = [
                "emp_id" => $value->id,
                "emp_name" => $value->emp_name,
                "cnic" => $value->cnic,
                "date" => $currentDate,
                "clockin" => $created_at, // Format time as needed
                "clockout" => $created_at,
                "att_status" => 'Present', 
            ];
        }
        session()->put('empcart', $cart);
        return response()->json([
            'status' => $status
        ]);
    } */
    public function loadcartemp()
    {
        $cartdata = '';
        $cartdata .= '<table class="table-bordered table-sm table-responsive" style="max-height: 264px; overflow-y: auto;" id="cart_tbl">
           <thead class="sticky-top" style="border-bottom: 1px solid #dee2e6;">
                <tr>
                <th style="width:10%">Employee</th>
                <th style="width:5%">CNIC</th>
                <th style="width:5%">Clock In</th>
                <th style="width:5%">Clock Out</th>
                <th style="width:5%">Date</th>
                <th style="width:5%">Attendance Status</th>
                </tr>
           </thead>
           <tbody class="cart-tbody">';
           $idCounter = 1; 
        if (session('empcart')) {
            foreach (session('empcart') as $pid => $details) {
                // Formatting time using Carbon for 'clockin' and 'clockout' fields
                $clockin = Carbon::createFromFormat('H:i A', $details['clockin'], 'Asia/Karachi')->format('H:i');
                $clockout = Carbon::createFromFormat('H:i A', $details['clockout'], 'Asia/Karachi')->format('H:i');
                $dateFormatted = Carbon::createFromFormat('Y-m-d', $details['date'])->format('d-m-Y'); // Format date
    
                $cartdata .= '<tr id="' . $pid . '" clockin="'.$details['clockin'].'">
                   <td style="width:10%">' . $details['emp_name'] . '</td>
                   <td style="width:5%">' . $details['cnic'] . '</td>
                   <td style="width:5%" class="clockin" data-detail-id="'.$idCounter.'"><input type="time" value="'.$clockin.'"></td>
                   <td style="width:5%" class="clockouts" data-detail-id="'.$idCounter.'"><input type="time" value="'.$clockout.'"></td>
                   <td style="width:5%">' . $dateFormatted . '</td>
                   <td style="width:5%" class="attendancestatus" >
                   <select class="" detail_id="'.$pid.'">
                       <option value="Present">Present</option>
                       <option value="Absent">Absent</option>
                       <option value="Leave">Leave</option>
                   </select>
               </td>
               </tr>';
            }
    
           // calculate the number of empty rows needed
        $empty_rows = 10 - count(session('empcart'));
    
        // add empty rows to the table
        for ($i = 0; $i < $empty_rows; $i++) {
            $cartdata .= '<tr><td colspan="7" style="border: none">&nbsp;</td></tr>';
        }
    
        } else {
            // add empty rows to the table
            $cartdata .= '<tr><td colspan="7" style="border: none">&nbsp;</td></tr>';
            for ($i = 1; $i < 10; $i++) {
                $cartdata .= '<tr><td colspan="7" style="border: none">&nbsp;</td></tr>';
            }
        }
        $cartdata .= '</tbody></table>';
        return response()->json([
            'cart' => $cartdata,
        ]);
    }
    
    public function updateattendanceold(Request $request)
    {
        $pid = $request->sid;
        $clockin = $request->clockin;
        
        // Convert input to AM/PM format
        $formattedClockIn = date('h:i A', strtotime($clockin));
    
        $cart = session()->get('empcart', []);
        if (isset($cart[$pid])) {
            $cart[$pid]['clockin'] = $formattedClockIn;
        }
        session()->put('empcart', $cart);
        
        return response()->json([
            "status" => 200,
        ]);
    }
   /*  public function updateattendanceclockout(Request $request)
    {
        $pid = $request->sid;
        $clockout = $request->clockout;
        // Convert input to AM/PM format
        $formattedClockOut = date('h:i A', strtotime($clockout));
    
        $cart = session()->get('empcart', []);
        if (isset($cart[$pid])) {
            $cart[$pid]['clockout'] = $formattedClockOut;
        }
        session()->put('empcart', $cart);
        
        return response()->json([
            "status" => 200,
        ]);
    } */
    /* public function updateattendancestatus(Request $request)
    {
        $pid = $request->sid;
        $att_status = $request->att_status;

        $cart = session()->get('empcart', []);
        if (isset($cart[$pid])) {
            $cart[$pid]['att_status'] = $att_status;
        }
        session()->put('empcart', $cart);
        
        // Optionally, you can return the updated status or a confirmation message
        return response()->json([
            "status" => 200,
            "message" => "Attendance status updated successfully",
        ]);
    } */
    public function empcompleteattendance(Request $request)
    {
        $status = 200;
        $cart = session()->get('empcart');
        if ($cart) {
            foreach ($cart as $item) {
                $emp_id = $item['emp_id'];
                $detail = new TblEmployeeAttendance();
                $detail->empatt_emp_id = $emp_id;
                $detail->empatt_clockin = $item['clockin'];
                $detail->empatt_clockout = $item['clockout'];
                $detail->empatt_att_status = $item['att_status'];
                $detail->empatt_status = 'Y';
                $detail->empatt_date = Carbon::now()->format('Y-m-d');
                $detail->save(); // Save each attendance entry individually
                $savedId = $detail->id;
            }
            session()->flash('empcart');
        } else {
            $status = 404;
        }

        return response()->json($status);
    }
    public function emptycart()
    {
        $cart = session()->flash('empcart', []);
        return response()->json([
            'status'=>200
        ]);
    }



    public function addtoEmployeeattendancecart(Request $request)
    {
        
            $currentDate = Carbon::now()->format('Y-m-d'); 
            $emp=TblEmployee::where('emp_status','=','Y')->get();
            if($emp->count() > 0)
            {
                $cart = session()->get('empcart', []);
    
                // Use Carbon to get the current date in your desired format
                // Date format changed to 'Y-m-d' (year-month-day)
                foreach ($emp as $key => $value) {
                    $created_at = Carbon::now('Asia/Karachi')->format('h:i A');
                    $cart[$key] = [
                        "emp_id" => $value->id,
                        "emp_name" => $value->emp_name,
                        "contact" => $value->emp_contact,
                        "clockin" => $created_at, // Format time as needed
                        "clockout" => $created_at,
                        "date" => $currentDate, // Updated date format
                        "att_status" => 'Present', 
                    ];
                }
        
                session()->put('empcart', $cart);
                return response()->json([
                    'status' => 200
                ]);
            }
            else
            {
                return response()->json([
                    'status' => 202
                ]);   
            }
            
        
        
    }

    public function loademployeecart()
    {
        $cartdata = '';
        $cartdata .= '<table class="table-bordered table-sm table-responsive" style="max-height: 264px; overflow-y: auto;" id="cart_tbl">
        <thead class="sticky-top" style="border-bottom: 1px solid #dee2e6;background-color:black;color:white">
                <tr>
                <th style="width:10%">Employee</th>
                <th style="width:5%">Conact</th>
                <th style="width:5%">Clock In</th>
                <th style="width:5%">Clock Out</th>
                <th style="width:5%">Date</th>
                <th style="width:5%">Attendance</th>
                </tr>
        </thead>
        <tbody class="cart-tbody">';
        $idCounter = 0; 
        if (session('empcart')) {
            foreach (session('empcart') as $pid => $details) {
                // Formatting time using Carbon for 'clockin' and 'clockout' fields
                $clockin = Carbon::createFromFormat('H:i A', $details['clockin'], 'Asia/Karachi')->format('H:i');
                $clockout = Carbon::createFromFormat('H:i A', $details['clockout'], 'Asia/Karachi')->format('H:i');
                $currentDate = Carbon::now()->format('Y-m-d');
                $selectedAttendance = $details['att_status'] ?? 'Present'; // Default to 'Present' if not set

                $cartdata .= '<tr id="' . $pid . '" clockin="'.$details['clockin'].'">
                <td style="width:10%">' . $details['emp_name'] . '</td>
                <td style="width:5%">' . $details['contact'] . '</td>
                <td style="width:5%" class="clockin" data-detail-id="'.$pid.'"><input type="time" value="'.$clockin.'"></td>
                <td style="width:5%" class="clockout" data-detail-id="'.$pid.'"><input type="time" value="'.$clockout.'"></td>
                <td style="width:5%" class="date" data-detail-id="'.$pid.'" date="'.$currentDate.'"><input type="date" value="'.$currentDate.'"></td>
                <td style="width:5%" class="attendancestatus" data-detail-id="'.$pid.'">
                    <select>
                        <option value="Present" ' . ($selectedAttendance == 'Present' ? 'selected' : '') . '>Present</option>
                        <option value="Absent" ' . ($selectedAttendance == 'Absent' ? 'selected' : '') . '>Absent</option>
                        <option value="Leave" ' . ($selectedAttendance == 'Leave' ? 'selected' : '') . '>Leave</option>
                        <option value="Holiday" ' . ($selectedAttendance == 'Holiday' ? 'selected' : '') . '>Holiday</option>
                    </select>
                </td>
            </tr>';
            $idCounter++; // Increment the ID counter for the next row
            }

            // calculate number of empty rows needed
            $empty_rows = 10 - count(session('empcart'));

            // add empty rows to the table
            for ($i = 0; $i < $empty_rows; $i++) {
                $cartdata .= '<tr><td colspan="7" style="border: none">&nbsp;</td></tr>';
            }

        } else {
            // add empty rows to the table
            $cartdata .= '<tr><td colspan="7" style="border: none">&nbsp;</td></tr>';
            for ($i = 1; $i < 10; $i++) {
                $cartdata .= '<tr><td colspan="7" style="border: none">&nbsp;</td></tr>';
            }
        }
        $cartdata .= '</tbody></table>';
        return response()->json([
            'cart' => $cartdata,
        ]);
    }
    public function clearEmployeecart()
    {
        Session::forget('empcart');
        return response()->json(['message' => 'Session data cleared']);
    }

    public function updateattendance(Request $request)
    {
        $pid = $request->sid;
        $clockin = $request->clockin;
        $formattedClockIn = date('h:i A', strtotime($clockin));

        // Retrieve clock out time for comparison
        $cart = session()->get('empcart', []);
        $clockout = isset($cart[$pid]['clockout']) ? $cart[$pid]['clockout'] : null;

        // Check if clock out time is set and compare with clock in time
        if ($clockout && strtotime($formattedClockIn) >= strtotime($clockout)) {
            return response()->json(["status" => 203]); // Clock in time cannot be greater than or equal to clock out time
        }

        // Update clock in time
        $cart[$pid]['clockin'] = $formattedClockIn;
        session()->put('empcart', $cart);

        return response()->json(["status" => 200]);
    }

    public function updateattendanceclockout(Request $request)
    {
        $pid = $request->sid;
        $clockout = $request->clockout;
        $formattedClockOut = date('h:i A', strtotime($clockout));

        // Retrieve clock in time for comparison
        $cart = session()->get('empcart', []);
        $clockin = isset($cart[$pid]['clockin']) ? $cart[$pid]['clockin'] : null;

        // Check if clock in time is set and compare with clock out time
        if ($clockin && strtotime($formattedClockOut) <= strtotime($clockin)) {
            return response()->json(["status" => 203]); // Clock out time cannot be less than or equal to clock in time
        }

        // Update clock out time
        $cart[$pid]['clockout'] = $formattedClockOut;
        session()->put('empcart', $cart);

        return response()->json(["status" => 200]);
    }

    public function updateattendancestatus(Request $request)
    {
        $pid = $request->sid;
        $att_status = $request->att_status;
        $cart = session()->get('empcart', []);
        if (isset($cart[$pid])) {
            $cart[$pid]['att_status'] = $att_status;
        }
        session()->put('empcart', $cart);
        
        // Optionally, you can return the updated status or a confirmation message
        return response()->json([
            "status" => 200,
        ]);
    }

    public function updateattendancedate(Request $request)
    {
        $pid = $request->sid;
        $date = $request->date;
        $cart = session()->get('empcart', []);
        if (isset($cart[$pid])) {
            $cart[$pid]['date'] = $date;
        }
        session()->put('empcart', $cart);
        
        // Optionally, you can return the updated status or a confirmation message
        return response()->json([
            "status" => 200,
            "message" => "Date updated successfully",
        ]);
    }
    
    public function completeattendance(Request $request)
    {
        $status = 200;
        $cart = session()->get('empcart');
        if (!$cart) {
            return response()->json([
                'status' => 201, // No data in cart
            ]);
        }

        $existingAttendance = TblEmployeeAttendance::where('empatt_date', Carbon::now()->format('Y-m-d'))
            ->where('empatt_status', '=', 'Y')
            ->exists();

        if ($existingAttendance) {
            return response()->json([
                'status' => 202, // Attendance already exists for today
            ]);
        }

        // Step 1: Validate all records first
        foreach ($cart as $item) {
            // Skip validation for Leave or Absent
            if (in_array($item['att_status'], ['Leave', 'Absent','Holiday'])) {
                continue; // Skip to the next record in the loop
            }

            // Validate clock-in and clock-out only for Present employees
            $clockIn = Carbon::parse($item['clockin'])->format('H:i'); // Format time in 24-hour format
            $clockOut = Carbon::parse($item['clockout'])->format('H:i'); // Format time in 24-hour format

            if ($clockOut <= $clockIn) {
                return response()->json([
                    'status' => 203, // Clock out time is not greater than clock in time
                    'error' => "Clock out time must be greater than clock in time for employee ID: {$item['emp_id']}",
                ]);
            }
        }

        // Step 2: If validation passes, save all records
        foreach ($cart as $item) {
            $detail = new TblEmployeeAttendance();
            $detail->empatt_emp_id = $item['emp_id'];;
            $detail->empatt_clockin = $item['clockin'];
            $detail->empatt_clockout = $item['clockout'];
            $detail->empatt_att_status = $item['att_status'];
            $detail->empatt_date = $item['date'];
            $detail->empatt_status = 'Y';
            $detail->save(); // Save each attendance entry individually
        }

        session()->forget('empcart'); // Clear the session cart after saving attendance records

        $redirect = url('/indexemployeeattendance');
        return response()->json([
            'status' => 200,
            'url' => $redirect,
        ]);
    }

    public function emptyattendancecart()
    {
        $cart = session()->flash('empcart', []);
        return response()->json([
            'status'=>200
        ]);
    }
    public function fetchattendancelist(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $branch_id = $request->branch_id;
        $employee_id = $request->employee_id;
        $numberofpresent = 0;
        $numberofabsent = 0;
        $numberofleave = 0;
        $numberofholidays = 0;
       
            if($from!="" && $to!="" && $employee_id=="")
            {
                $employeeattendance=DB::table('tbl_employee_attendances')
                ->join('tbl_employees','tbl_employees.id','=','tbl_employee_attendances.empatt_emp_id')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->select('tbl_employees.emp_name','tbl_employee_attendances.*')
                ->orderBy('tbl_employee_attendances.empatt_date','ASC')
                ->get();
                $numberofpresent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->where('tbl_employee_attendances.empatt_att_status','=','Present')
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->count();
                $numberofabsent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->where('tbl_employee_attendances.empatt_att_status','=','Absent')
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->count();
                $numberofleave = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->where('tbl_employee_attendances.empatt_att_status','=','Leave')
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->count();
                $numberofholidays = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->where('tbl_employee_attendances.empatt_att_status','=','Holiday')
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->count();
            }
            elseif($from!="" && $to!=""  && $employee_id!="")
            {
                $employeeattendance=DB::table('tbl_employee_attendances')
                ->join('tbl_employees','tbl_employees.id','=','tbl_employee_attendances.empatt_emp_id')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->where('tbl_employee_attendances.empatt_emp_id',$employee_id)
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->select('tbl_employees.emp_name','tbl_employee_attendances.*')
                ->orderBy('tbl_employee_attendances.empatt_date','ASC')
                ->get();
                $numberofpresent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->where('tbl_employee_attendances.empatt_att_status','=','Present')
                
                ->where('tbl_employee_attendances.empatt_emp_id',$employee_id)
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->count();
                $numberofabsent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->where('tbl_employee_attendances.empatt_att_status','=','Absent')
                
                ->where('tbl_employee_attendances.empatt_emp_id',$employee_id)
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->count();
                $numberofleave = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->where('tbl_employee_attendances.empatt_att_status','=','Leave')
                
                ->where('tbl_employee_attendances.empatt_emp_id',$employee_id)
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->count();
                $numberofholidays = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.empatt_status','=','Y')
                ->where('tbl_employee_attendances.empatt_att_status','=','Holiday')
                
                ->where('tbl_employee_attendances.empatt_emp_id',$employee_id)
                ->whereDate('tbl_employee_attendances.empatt_date', '>=', $from)
                ->whereDate('tbl_employee_attendances.empatt_date', '<=', $to)
                ->count();
            }
       
       
        
        $output='';
        if($employeeattendance->count()>0)
        {
            $output .='<table id="example" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black" >
            <tr style="padding: 1px;">
              <th class="text-center lines" style="padding: 1px;">Sr#</th>
              <th class="text-center lines" style="padding: 1px;">Employee</th>
              <th class="text-center lines" style="padding: 1px;">Clock In</th>
              <th class="text-center lines" style="padding: 1px;">Clock Out</th>
              <th class="text-center lines" style="padding: 1px;">Date</th>
              <th class="text-center lines" style="padding: 1px;">Day</th>
              <th class="text-center lines" style="padding: 1px;">Attendance</th>
              <th class="text-center lines" style="padding: 1px;">Action</th>  
            </tr>
          </thead>
          <tbody>';
          $clockin="";
          $clockout="";
          foreach($employeeattendance as $key=> $list)
          {  
            $dayName = date('l', strtotime($list->empatt_date));

            $sr=$key+1;
            if($list->empatt_att_status === 'Present')
            {
                $clockin = date('h:i A', strtotime($list->empatt_clockin));
                $clockout = date('h:i A', strtotime($list->empatt_clockout));
            }
            else
            {
                $clockin = '--';
                $clockout = '--';
            }
            $output .='
            <tr style="padding: 1px;" >
                <td class="text-left lines" style="padding: 1px;">'.$sr.'</td>
             
                <td class="text-left lines" style="padding: 1px;">'.$list->emp_name.'</td>
                <td class="text-left lines" style="padding: 1px;">'.($clockin ?? '--').'</td>
                <td class="text-left lines" style="padding: 1px;">'.($clockout ?? '--').'</td>
                <td class="text-left lines" style="padding: 1px;">'.date('d-m-Y', strtotime($list->empatt_date)).'</td>
                <td class="text-left lines" style="padding: 1px;">'.$dayName.'</td>
                <td class="text-left lines" style="padding: 1px;">'.$list->empatt_att_status.'</td>';
                $output .= '<td class="text-left lines" style="padding: 1px; background-color: white;">
                <!-- Action buttons -->
                <div class="btn-group">
                    <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                        Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-left p-2">
                        <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#editattendanceModal" class="d-flex align-items-center text-primary editemployeeicon" data-original-title="Edit Attendance">
                            <i class="fa fa-edit mr-2"></i> Edit Attendance
                        </a>
                        <a href="#" id="' . $list->id . '" data-toggle="tooltip" class="d-flex align-items-center text-danger deleteicon" data-original-title="Remove">
                            <i class="fa fa-trash mr-2"></i> Delete Attendance
                        </a>';
                        
                        // Additional conditions can go here if needed, similar to the first block
                        
                    $output .= '</div>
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
        return response()->json([
            "output"=>$output,
            "numberofpresent"=>$numberofpresent,
            "numberofabsent"=>$numberofabsent,
            "numberofleave"=>$numberofleave,
            "numberofholidays"=>$numberofholidays,
        ]);
    }
    public function storeemployeeattendance(request $request)
    {  
        $validate=TblEmployeeAttendance::where('empatt_date','=',$request->date)
        ->where('empatt_emp_id','=',$request->emp_id)
        ->where('empatt_status','=','Y')->latest('id')->first();
        if($request->attendance_status === 'Present')
        {
            if(!$request->clockin)
            {
                return response()->json(["status"=>204]);
            }
            elseif(!$request->clockout)
            {
                return response()->json(["status"=>205]);
            }
            // Convert the clockin and clockout times to Carbon instances
            $clockin = Carbon::createFromFormat('H:i', $request->clockin);
            $clockout = Carbon::createFromFormat('H:i', $request->clockout);
            if($clockout <= $clockin)
            {
                return response()->json(["status"=>203]);
            }
           
        }

        if($validate)
        {
            return response()->json(["status"=>202]);
        }
        else
        {
            $attendance=new TblEmployeeAttendance();
            $attendance->empatt_emp_id=$request->emp_id;
            $attendance->empatt_clockin=$request->clockin;
            $attendance->empatt_clockout=$request->clockout;
            $attendance->empatt_date=$request->date;
            $attendance->empatt_att_status=$request->attendance_status;
            $attendance->empatt_status="Y";
            $attendance->save();
            return response()->json(["status"=>200]);
        }

    }
    public function editempattendance(Request $request)
    {
        $id = $request->id;
        $emp = TblEmployeeAttendance::find($id);
        $emp->empatt_clockin = date('H:i', strtotime($emp->empatt_clockin));
        $emp->empatt_clockout = date('H:i', strtotime($emp->empatt_clockout));
        $role = Auth::user()->role;
        return response()->json([
            "id" => $emp->id, // yeh add karo
            "role" => $role,
            "emp" => $emp,
        ]);
    }
    public function updateempattendance(Request $request)
    {
        $id = $request->emp_att_id;
    
        $existingDateEntry = TblEmployeeAttendance::where('id', $id)->first(); // Fetch the existing attendance record
    
        if ($existingDateEntry->empatt_date == $request->date) {
            // Proceed with the update for the same date
            $employeeattendance = TblEmployeeAttendance::find($id);
            $employeeattendance->empatt_emp_id = $request->emp_id;
            $employeeattendance->empatt_date = $request->date;
            $employeeattendance->empatt_att_status = $request->att_status;
            // Formatting clockin and clockout to AM/PM format
            if($request->att_status === 'Present')
            {
                if(!$request->clockin)
                {
                    return response()->json(["status"=>204]);
                }
                elseif(!$request->clockout)
                {
                    return response()->json(["status"=>205]);
                }
                $employeeattendance->empatt_clockin = Carbon::createFromFormat('H:i', $request->clockin);
                $employeeattendance->empatt_clockout = Carbon::createFromFormat('H:i', $request->clockout);
                if($employeeattendance->empatt_clockout <= $employeeattendance->empatt_clockin)
                {
                    return response()->json(["status"=>203]);
                }
            }
            else
            {
                $employeeattendance->empatt_clockin = NULL;
                $employeeattendance->empatt_clockout = NULL;
            }
            

            $employeeattendance->save();
    
            return response()->json(['status' => 200]); // Update performed successfully for the same date
        } else {
            // Check if an entry exists for the same employee on the new date
            $existingAttendance = TblEmployeeAttendance::where('empatt_date', $request->date)
                ->where('empatt_emp_id', $request->emp_id)
                ->where('id', '!=', $id)
                ->exists();
    
            if ($existingAttendance) {
                return response()->json(["status" => 202]); // Entry already exists for the same employee and new date
            } else {
                // Proceed with the update for a different date
                $employeeattendance = TblEmployeeAttendance::find($id);
                $employeeattendance->empatt_emp_id = $request->emp_id;
                $employeeattendance->empatt_date = $request->date;
                $employeeattendance->empatt_att_status = $request->att_status;
                // Formatting clockin and clockout to AM/PM format
                $employeeattendance->empatt_clockin = date("h:i A", strtotime($request->clockin));
                $employeeattendance->empatt_clockout = date("h:i A", strtotime($request->clockout));
                $employeeattendance->save();
    
                return response()->json(['status' => 200]); // Update performed successfully for a different date
            }
        }
    }
    public function deleteemployeeattendance(Request $request)
    {
        $id=$request->id;
        $empatten=TblEmployeeAttendance::find($id);
        $empatten->empatt_status = 'N';
        $empatten->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function employeeattendancereport()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $mytime1 = Carbon::now()->startOfMonth()->format('Y-m-d'); 
        $rpt_data = TblBusinessDetails::latest('id')->first();
        return view('reports.employeeattendancereport',compact('mytime','rpt_data','branches','mytime1'));
    }
    public function fetchemployeeattendancereport(Request $request)
    {
        $branch = $request->branch_id;
        $month = $request->month; // Example: "01-2024"
        $monthPart = $yearPart = null;
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();

        if ($month && preg_match('/^\d{2}-\d{4}$/', $month)) {
            list($monthPart, $yearPart) = explode('-', $month);
        }

        $branch_name = TblBranch::where('id', $branch)->latest('id')->first();
        $monthname = $month ? Carbon::createFromFormat('m-Y', $month)->format('F-Y') : "";

        if (empty($branch) || empty($month)) {
            return response()->json([
                "output" => '<h4 class="text-center text-secondary my-5">Please select all filters: Branch, Month</h4>',
                "branch_name" => $branch_name,
                "month_name" => $monthname,
                "role" => $role,
                "rpt_data" => $rpt_data,
                "rpt_name" => 'Employee Attendance Report',
            ]);
        }

        $month_report = $this->getAttendanceData($branch, $monthPart);
        $daysInMonth = $monthPart ? Carbon::createFromDate($yearPart, $monthPart)->daysInMonth : 0;

        $output = '';
        if ($month_report->count() > 0) {
            $output .= '<table class="table-sm table-condensed w-100 lnies">';
            $output .= '<thead ><tr >';
            $output .= '<th class="text-left lines">Sr#</th>';
            $output .= '<th class="text-left lines">Type</th>';
            $output .= '<th class="text-left lines">Name</th>';

            // Display day columns
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = Carbon::createFromDate($yearPart, $monthPart, $day);
                $dayLetter = $date->format('D')[0];
                $formattedDate = $date->format('d');

                $output .= '<th  style="border:1px solid black;padding:1px; text-align:center;">';
                $output .= '<span style="font-size:12px;">' . $dayLetter . '</span><br>';
                $output .= '<span style="font-size:12px;">' . $formattedDate . '</span>';
                $output .= '</th>';
            }

            // Add total attendance columns
            $output .= '<th class="text-right lines">TP</th>';
            $output .= '<th class="text-right lines">TA</th>';
            $output .= '<th class="text-right lines">TL</th>';
            $output .= '<th class="text-right lines">TH</th>';

            $output .= '</tr></thead><tbody>';

            $employees = $month_report->groupBy('id');
            $sr = 1;

            foreach ($employees as $studentId => $records) {
                $total_presents = 0;
                $total_absent = 0;
                $total_leave = 0;
                $total_holiday = 0;

                $output .= '<tr style="padding: 1px;" >';
                $output .= '<td class="text-left lines" style="padding: 1px;">' . $sr++ . '</td>';
                $output .= '<td class="text-left lines" style="padding: 1px;">' . $records->first()->emp_type . '</td>';
                $output .= '<td class="text-left lines text-wrap" style="padding: 1px; white-space: normal;">' . $records->first()->emp_name . '</td>';

                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $date = sprintf('%04d-%02d-%02d', $yearPart, $monthPart, $day);
                    $attendance = $records->firstWhere('date', $date);

                    if ($attendance) {
                        switch ($attendance->attendance_status) {
                            case 'Present':
                                $total_presents++;
                                $status = '<b style="color: green;">P</b>';
                                break;
                            case 'Absent':
                                $total_absent++;
                                $status = '<b style="color: red;">A</b>';
                                break;
                            case 'Leave':
                                $total_leave++;
                                $status = '<b style="color: orange;">L</b>';
                                break;
                            case 'Holiday':
                                $total_holiday++;
                                $status = '<b style="color: blue;">H</b>';
                                break;
                            default:
                                $status = '<b style="color: gray;">N/A</b>';
                        }
                    } else {
                        $status = '<b style="color: gray;">--</b>';
                    }

                    $output .= '<td class="text-right lines" style="padding: 1px;">' . $status . '</td>';
                }

                // Add the total attendance for each employee
                $output .= '<td class="text-right lines" style="padding: 1px;">' . $total_presents . '</td>';
                $output .= '<td class="text-right lines" style="padding: 1px;">' . $total_absent . '</td>';
                $output .= '<td class="text-right lines" style="padding: 1px;">' . $total_leave . '</td>';
                $output .= '<td class="text-right lines" style="padding: 1px;">' . $total_holiday . '</td>';
                
                $output .= '</tr>';
            }
            $output .= '</tbody></table>';
        } else {
            $output .= '<h4 class="text-center text-secondary my-5">No records found in the database!</h4>';
        }

        return response()->json([
            "output" => $output,
            "branch_name" => $branch_name,
            "month_name" => $monthname,
            "role" => $role,
            "rpt_data" => $rpt_data,
            "rpt_name" => 'Employee Attendance Report',
        ]);
    }
    private function getAttendanceData($branch, $month = null,)
    {
       
            $query = DB::table('tbl_employees')
            ->leftjoin('tbl_employee_attendances', 'tbl_employee_attendances.empatt_emp_id', '=', 'tbl_employees.id')
            ;
        
    
       
    
        if ($month) {
            $query->whereMonth('tbl_employee_attendances.empatt_date', '=', $month);
        }
    
        return $query->select(
            'tbl_employees.id',
            'tbl_employees.emp_type',
            'tbl_employees.emp_name',
            'tbl_employee_attendances.empatt_date',
            'tbl_employee_attendances.empatt_att_status'
        )->get();
    }
}
