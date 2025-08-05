<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

use AdrianFuzell\SNMP;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\HikAttendance;
use App\Models\TblEmployeeAttendance;
use App\Models\ClientDetails;
use App\Models\TblBranch;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use DateTime;

class EmployeeAttendanceController extends Controller
{
    public function index()
    {
        $mytime= Carbon::now()->format('Y-m-d');
        $branches = TblBranch::where('bran_status','Y')->get();
        $branchname = TblBranch::where('bran_status','Y')->latest('id')->first();
        $employee = DB::table('employees')->where('employees.active_status','=','Active')->where('employees.status','Y')
                 ->select('employees.*')
                 ->orderBy('employees.emp_name', 'asc') // Add this line to sort by business_name in ascending order
                 ->get();
        return view('employeeattendances.index',compact('mytime','mytime','branches','employee','branchname'));
    }
    public function allemployeeattendance()
    {
        $branches = TblBranch::where('bran_status','Y')->get();
        $branchname = TblBranch::where('bran_status','Y')->latest('id')->first();
        $mytime= Carbon::now()->format('Y-m-d');
        return view('employeeattendances.allemployeeattendance',compact('mytime','branches','branchname'));
    }

    public function addtoEmployeeattendancecart(Request $request)
    {
        $branch_id = $request->branch_id;
        if ($branch_id) 
        {
            $currentDate = Carbon::now()->format('Y-m-d'); 
            $emp=Employee::where('status','=','Y')->where('active_status','=','Active')
            ->where(function($query) use($branch_id) {
                $query->where('employees.branch_id', $branch_id)
                    ->orWhereNull('employees.branch_id');
            })->get();
            if($emp->count() > 0)
            {
                $cart = session()->get('empcart', []);
    
                // Use Carbon to get the current date in your desired format
                // Date format changed to 'Y-m-d' (year-month-day)
                foreach ($emp as $key => $value) {
                    $created_at = Carbon::now('Asia/Karachi')->format('h:i A');
                    $cart[$key] = [
                        "branch_id" => $branch_id,
                        "emp_id" => $value->id,
                        "emp_name" => $value->emp_name,
                        "contact" => $value->contact,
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
        else
        {
            return response()->json([
                'status' => 201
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
        $branch_id = $request->branch_id;
        $cart = session()->get('empcart');
        if (!$cart) {
            return response()->json([
                'status' => 201, // No data in cart
            ]);
        }

        $existingAttendance = TblEmployeeAttendance::where('branch_id','=',$branch_id)->where('date', Carbon::now()->format('Y-m-d'))
            ->where('status', '=', 'Y')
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
            $detail->user_id = Auth::user()->id;
            $detail->branch_id = $item['branch_id'];
            $detail->employee_id = $item['emp_id'];;
            $detail->clockin = $item['clockin'];
            $detail->clockout = $item['clockout'];
            $detail->attendance_status = $item['att_status'];
            $detail->date = $item['date'];
            $detail->status = 'Y';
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
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            if($from!="" && $to!="" && $branch_id=="" && $employee_id=="")
            {
                $employeeattendance=DB::table('tbl_employee_attendances')
                ->join('tbl_branches','tbl_branches.id','=','tbl_employee_attendances.branch_id')
                ->join('employees','employees.id','=','tbl_employee_attendances.employee_id')
                ->where('tbl_employee_attendances.status','=','Y')
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->select('employees.emp_name','tbl_employee_attendances.*','tbl_branches.bran_name')
                ->orderBy('tbl_employee_attendances.date','ASC')
                ->get();
                $numberofpresent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Present')
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofabsent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Absent')
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofleave = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Leave')
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofholidays = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Holiday')
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
            }
            elseif($from!="" && $to!="" && $branch_id!="" && $employee_id=="")
            {
                $employeeattendance=DB::table('tbl_employee_attendances')
                ->join('tbl_branches','tbl_branches.id','=','tbl_employee_attendances.branch_id')
                ->join('employees','employees.id','=','tbl_employee_attendances.employee_id')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->select('employees.emp_name','tbl_employee_attendances.*','tbl_branches.bran_name')
                ->orderBy('tbl_employee_attendances.date','ASC')
                ->get();
                $numberofpresent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Present')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofabsent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Absent')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofleave = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Leave')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofholidays = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Holiday')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
            }
            elseif($from!="" && $to!="" && $branch_id!="" && $employee_id!="")
            {
                $employeeattendance=DB::table('tbl_employee_attendances')
                ->join('tbl_branches','tbl_branches.id','=','tbl_employee_attendances.branch_id')
                ->join('employees','employees.id','=','tbl_employee_attendances.employee_id')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->select('employees.emp_name','tbl_employee_attendances.*','tbl_branches.bran_name')
                ->orderBy('tbl_employee_attendances.date','ASC')
                ->get();
                $numberofpresent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Present')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofabsent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Absent')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofleave = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Leave')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofholidays = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Holiday')
                ->where('tbl_employee_attendances.branch_id',$branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
            }
        }
        else
        {
            if($from!="" && $to!="" && $employee_id=="")
            {
                $employeeattendance=DB::table('tbl_employee_attendances')
                ->join('tbl_branches','tbl_branches.id','=','tbl_employee_attendances.branch_id')
                ->join('employees','employees.id','=','tbl_employee_attendances.employee_id')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->select('employees.emp_name','tbl_employee_attendances.*','tbl_branches.bran_name')
                ->orderBy('tbl_employee_attendances.date','ASC')
                ->get();
                $numberofpresent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Present')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofabsent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Absent')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofleave = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Leave')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofholidays = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Holiday')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
            }
            elseif($from!="" && $to!="" && $employee_id!="")
            {
                $employeeattendance=DB::table('tbl_employee_attendances')
                ->join('tbl_branches','tbl_branches.id','=','tbl_employee_attendances.branch_id')
                ->join('employees','employees.id','=','tbl_employee_attendances.employee_id')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->select('employees.emp_name','tbl_employee_attendances.*','tbl_branches.bran_name')
                ->orderBy('tbl_employee_attendances.date','ASC')
                ->get();
                $numberofpresent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Present')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofabsent = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Absent')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofleave = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Leave')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
                $numberofholidays = DB::table('tbl_employee_attendances')
                ->where('tbl_employee_attendances.status','=','Y')
                ->where('tbl_employee_attendances.attendance_status','=','Holiday')
                ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id)
                ->where('tbl_employee_attendances.employee_id',$employee_id)
                ->whereDate('tbl_employee_attendances.date', '>=', $from)
                ->whereDate('tbl_employee_attendances.date', '<=', $to)
                ->count();
            }
            
        }
       
        
        $output='';
        if($employeeattendance->count()>0)
        {
            $output .='<table id="example" class="table-sm table-condensed lines" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
            <tr style="padding: 1px;" class="lines">
              <th class="text-center lines" style="padding: 1px;">Sr#</th>
              <th class="text-center lines" style="padding: 1px;">Branch</th>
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
            $dayName = date('l', strtotime($list->date));

            $sr=$key+1;
            if($list->attendance_status === 'Present')
            {
                $clockin = date('h:i A', strtotime($list->clockin));
                $clockout = date('h:i A', strtotime($list->clockout));
            }
            else
            {
                $clockin = '--';
                $clockout = '--';
            }
            $output .='
            <tr style="padding: 1px;" class="lines">
                <td class="text-left lines" style="padding: 1px;">'.$sr.'</td>
             
                <td class="text-left lines" style="padding: 1px;">'.$list->bran_name.'</td>
                <td class="text-left lines" style="padding: 1px;">'.$list->emp_name.'</td>
                <td class="text-left lines" style="padding: 1px;">'.$clockin.'</td>
                <td class="text-left lines" style="padding: 1px;">'.$clockout.'</td>
                <td class="text-left lines" style="padding: 1px;">'.date('d-m-Y', strtotime($list->date)).'</td>
                <td class="text-left lines" style="padding: 1px;">'.$dayName.'</td>
                <td class="text-left lines" style="padding: 1px;">'.$list->attendance_status.'</td>';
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
        $validate=TblEmployeeAttendance::where('date','=',$request->date)
        ->where('employee_id','=',$request->emp_id)
        ->where('status','=','Y')->latest('id')->first();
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
            $attendance->user_id=Auth::user()->id;
            $attendance->branch_id=$request->branch_id;
            $attendance->employee_id=$request->emp_id;
            $attendance->clockin=$request->clockin;
            $attendance->clockout=$request->clockout;
            $attendance->date=$request->date;
            $attendance->attendance_status=$request->attendance_status;
            $attendance->status="Y";
            $attendance->save();
            return response()->json(["status"=>200]);
        }

    }
    public function editempattendance(Request $request)
    {
        $id = $request->id;
        $emp = TblEmployeeAttendance::find($id);
        $emp->clockin = date('H:i', strtotime($emp->clockin));
        $emp->clockout = date('H:i', strtotime($emp->clockout));
        $role = Auth::user()->role;
        return response()->json([
            "role"=>$role,
            "emp"=>$emp,
        ]);
    }
    public function updateempattendance(Request $request)
    {
        $id = $request->emp_att_id;
    
        $existingDateEntry = TblEmployeeAttendance::where('id', $id)->first(); // Fetch the existing attendance record
    
        if ($existingDateEntry->date == $request->date) {
            // Proceed with the update for the same date
            $employeeattendance = TblEmployeeAttendance::find($id);
            $employeeattendance->branch_id = $request->branch_id;
            $employeeattendance->employee_id = $request->emp_id;
            $employeeattendance->date = $request->date;
            $employeeattendance->attendance_status = $request->attendance_status;
            // Formatting clockin and clockout to AM/PM format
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
                $employeeattendance->clockin = Carbon::createFromFormat('H:i', $request->clockin);
                $employeeattendance->clockout = Carbon::createFromFormat('H:i', $request->clockout);
                if($employeeattendance->clockout <= $employeeattendance->clockin)
                {
                    return response()->json(["status"=>203]);
                }
            }
            else
            {
                $employeeattendance->clockin = NULL;
                $employeeattendance->clockout = NULL;
            }
            

            $employeeattendance->save();
    
            return response()->json(['status' => 200]); // Update performed successfully for the same date
        } else {
            // Check if an entry exists for the same employee on the new date
            $existingAttendance = TblEmployeeAttendance::where('date', $request->date)
                ->where('employee_id', $request->emp_id)
                ->where('id', '!=', $id)
                ->exists();
    
            if ($existingAttendance) {
                return response()->json(["status" => 202]); // Entry already exists for the same employee and new date
            } else {
                // Proceed with the update for a different date
                $employeeattendance = TblEmployeeAttendance::find($id);
                $employeeattendance->employee_id = $request->emp_id;
                $employeeattendance->date = $request->date;
                $employeeattendance->attendance_status = $request->attendance_status;
                // Formatting clockin and clockout to AM/PM format
                $employeeattendance->clockin = date("h:i A", strtotime($request->clockin));
                $employeeattendance->clockout = date("h:i A", strtotime($request->clockout));
                $employeeattendance->save();
    
                return response()->json(['status' => 200]); // Update performed successfully for a different date
            }
        }
    }
    public function deleteemployeeattendance(Request $request)
    {
        $id=$request->id;
        $empatten=TblEmployeeAttendance::find($id);
        $empatten->status = 'N';
        $empatten->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function employeeattendancereport()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $mytime1 = Carbon::now()->startOfMonth()->format('Y-m-d'); 
        $rpt_data = ClientDetails::latest('id')->first();
        $branches = TblBranch::where('bran_status','Y')->get();
        return view('reports.employeeattendancereport',compact('mytime','rpt_data','branches','mytime1'));
    }
    public function fetchemployeeattendancereport(Request $request)
    {
        $branch = $request->branch_id;
        $month = $request->month; // Example: "01-2024"
        $monthPart = $yearPart = null;
        $role = Auth::user()->role;
        $rpt_data = ClientDetails::latest('id')->first();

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
            $output .= '<thead class="lines"><tr class="lines">';
            $output .= '<th class="text-left lines">Sr#</th>';
            $output .= '<th class="text-left lines">Type</th>';
            $output .= '<th class="text-left lines">Name</th>';

            // Display day columns
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = Carbon::createFromDate($yearPart, $monthPart, $day);
                $dayLetter = $date->format('D')[0];
                $formattedDate = $date->format('d');

                $output .= '<th class="lines" style="border:1px solid black;padding:1px; text-align:center;">';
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

                $output .= '<tr style="padding: 1px;" class="lines">';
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
        if (Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager') 
        {
            $query = DB::table('employees')
            ->leftjoin('tbl_employee_attendances', 'tbl_employee_attendances.employee_id', '=', 'employees.id')
            ->leftjoin('tbl_branches', 'tbl_branches.id', '=', 'employees.branch_id')
            ->where('tbl_employee_attendances.branch_id', '=', $branch);
        }
        else
        {
            $query = DB::table('employees')
            ->leftjoin('tbl_employee_attendances', 'tbl_employee_attendances.employee_id', '=', 'employees.id')
            ->leftjoin('tbl_branches', 'tbl_branches.id', '=', 'employees.branch_id')
            ->where('tbl_employee_attendances.branch_id',Auth::user()->branch_id);
        }
        
    
       
    
        if ($month) {
            $query->whereMonth('tbl_employee_attendances.date', '=', $month);
        }
    
        return $query->select(
            'employees.id',
            'employees.emp_type',
            'employees.emp_name',
            'tbl_branches.bran_name',
            'tbl_employee_attendances.date',
            'tbl_employee_attendances.attendance_status'
        )->get();
    }
    public function fetchhikvisionAttendance()
    {
        return view('employeeattendance.hikvisionattendance');
    }
    public function checkAuthentication(Request $request)
    {
        // Device credentials
        $ip = '192.168.1.31';
        $username = 'admin';
        $password = 'tec123456';

        // The API endpoint
        $url = "http://$ip/ISAPI/Security/userCheck";

        // Initialize cURL session
        $ch = curl_init($url);

        // Set the options for the cURL request
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");

        // Execute the cURL request
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            // If there's a cURL error
            curl_close($ch);
            return response()->json(['status' => 'failure', 'message' => 'Connection failed. Error: ' . curl_error($ch)]);
        }

        // Check for valid response
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // If response code is 200, connection successful
        if ($httpCode == 200) {
            return response()->json(['status' => 'success', 'message' => 'Connected successfully to the device!']);
        }

        // If response code is not 200, indicate failure
        return response()->json(['status' => 'failure', 'message' => 'Authentication failed or wrong endpoint.']);
    }
    public function fetchAttendance()
    {
        // Example API endpoint for DS-K1T320MFWX-B device
        $apiUrl = 'https://192.168.1.31/api/attendanceReport/originalReport';
        $username = 'admin';  // Device login username
        $password = 'tec123456';  // Device login password

        // Sending the GET request with SSL verification disabled
        $response = Http::withBasicAuth($username, $password)
                        ->withOptions(['verify' => false]) // Disable SSL verification
                        ->get($apiUrl);
        dd($response);
        // Check if the response is successful
        if ($response->successful()) {
            // Parse the response
            $attendanceData = $response->json();  // Assuming the response is in JSON format

            // Return the attendance data as a JSON response
            return response()->json($attendanceData);
        } else {
            // Handle the error if the request fails
            return response()->json(['error' => 'Failed to fetch attendance data'], 500);
        }
    }



}
