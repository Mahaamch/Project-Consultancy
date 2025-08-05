<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblIntake;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class IntakeController extends Controller
{
    public function index()
    {
        return view('intakes.index');
    }
    
    public function addintake(Request $request)
    {

        // Check if intake already exists
        $intake = TblIntake::where('intake_name', $request->intake)
            ->where('intake_status', 'Y')
            ->first();

        if ($intake) {
            return response()->json(["status" => 400, "message" => "Intake already exists."]);
        }

        // Create new intake
        TblIntake::create([
            'intake_name' => $request->intake,
            'intake_active' => $request->intake_active_status,
            'intake_status' => 'Y',
        ]);

        return response()->json(['status' => 200, 'message' => 'Intake added successfully.']);
    }

    public function fetchintakes(Request $request)
    {
        $intake = DB::table('tbl_intakes')
            ->where('tbl_intakes.intake_status', 'Y')
            ->select('tbl_intakes.*')
            ->orderBy('tbl_intakes.id', 'asc')
            ->get();

        $output = '';
        if ($intake->count() > 0) {
            $output .= '<table id="example" class="display table-bordered table-sm" style="width:100%">
                <thead style="background-color:lightgray;color:black">
                    <tr style="padding: 1px;">
                        <th class="text-left" style="padding: 1px;">Sr#</th>
                        <th class="text-left" style="padding: 1px;">Month</th>
                        <th class="text-left" style="padding: 1px;">Status</th>
                        <th class="text-left" style="padding: 1px;">Action</th>
                    </tr>
                </thead>
                <tbody>';

            foreach ($intake as $key => $list) {
                $sr = $key + 1;
                $output .= '<tr style="padding: 1px;">
                    <td class="text-left" style="padding: 1px;">' . $sr . '</td>
                    <td class="text-left" style="padding: 1px;">' . $list->intake_name . '</td>
                    <td class="text-left" style="padding: 1px;">';

                // Set badge color based on intake_active status
                if ($list->intake_active == 'Active') {
                    $output .= '<span class="badge badge-pill bg-success" style="color:white">Active</span>';
                } elseif ($list->intake_active == 'Processed') {
                    $output .= '<span class="badge badge-pill" style="background-color:indigo; color:white">Processed</span>';
                } else {
                    $output .= '<span class="badge badge-pill bg-danger" style="color:white">Inactive</span>';
                }
                $output .= '<td>
                <a href="#" id="'.$list->id.'" data-toggle="modal" data-target="#editintakeModal" title="" class="fa fa-edit text-primary mr-1 editintakeicon" data-original-title="Edit">
                </a>
                <a href="#" id="'.$list->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger ml-1 deleteintakeicon" data-original-title="Remove">
                </a>
            </td>';
                $output .= '</td></tr>';
            }

            $output .= '</tbody></table>';
        } else {
            $output .= '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }

        return response()->json($output);
    }
    public function editintake(Request $request)
    {
        $id=$request->id;
        $intake=TblIntake::find($id);
        return response()->json($intake);
    }

    //update Category

    public function updateintake(Request $request)
    {
        $intake = TblIntake::select('intake_name')
        ->where('intake_name','=',$request->intake_name)
        ->where('id','!=',$request->intake_id)
        ->where('intake_status','=','Y')
        ->count();
        if ($intake > 0)
        {
            return response()->json(["status"=>202]);
        }
        else{
            $intake=TblIntake::find($request->intake_id);
        $intake_Data=[
            'intake_name'=>$request->intake,
            'intake_active'=>$request->intake_active_status,
            'intake_status'=>'Y',
        ];
        $intake->update($intake_Data);
         return response()->json([
             'status'=>200
         ]);
        }
    }

    //delete category

    public function intakedelete(Request $request)
    {
        $id=$request->id;
        $intake=TblIntake::find($id);
        $intake_Data=[
            'intake_status'=>'N',
        ];
        $intake->update($intake_Data);
        return response()->json([
            'status'=> 200
        ]);
    }
}