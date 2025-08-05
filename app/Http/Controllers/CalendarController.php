<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblBranch;
use App\Models\TblCalendar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index()
    {
        $branches = TblBranch::where('branch_status','Y')->get();
        $branchname = TblBranch::where('branch_status','Y')->latest('id')->first();
        return view('calendars.index',compact('branches','branchname'));
    }
    public function storecalendar(Request $request)
    {
        $calendar = TblCalendar::where('cal_branch_id',$request->branch_id)->where('cal_year',$request->year)->count();
        
        $currentYear = date('Y'); // Get the current year

        if ($request->year < $currentYear) {
            return response()->json(['status' => 201]);
        }
        elseif ($calendar === 12) {
            return response()->json(['status' => 202]);
        }
        else
        {
            $months = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];
    
            foreach ($months as $month) {
                $year = new TblCalendar();
                $year->cal_user_id = Auth::user()->id;
                $year->cal_branch_id = $request->branch_id;
                $year->cal_year = $request->year;
                $year->cal_month = $month; // Assign month name
                $year->cal_salary_status = 'Y';
                $year->cal_status = 'Y';
                $year->save();
            }
    
            return response()->json(['status' => 200]);
        }
    }
    public function fetchcalendar(Request $request)
    {
        $branch_id = $request->branch_id;
        
        
                $calendar = DB::table('tbl_calendars')
                ->where('tbl_calendars.cal_status','Y')
                ->select('tbl_calendars.*')
                ->orderBy('tbl_calendars.id', 'asc')
                ->get();    
           
        $output='';
        if($calendar->count()>0)
        {
            $output .='<table id="example" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
            <tr style="padding: 1px;" class="lines">
                <th class="text-left" style="padding: 1px;">Sr#</th>
                <th class="text-left" style="padding: 1px;">Year</th>
                <th class="text-left" style="padding: 1px;">Month</th>
            </tr>
          </thead>
          <tbody>';
          foreach($calendar as $key=> $list)
          { 
            $sr=$key+1;
            
            $output .='
            <tr style="padding: 1px;" class="lines">
                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->cal_year.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->cal_month.'</td>
                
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
