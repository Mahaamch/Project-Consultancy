<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblGender;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class GenderController extends Controller
{
    public function index()
    {
        return view('genders.index');
    }
    public function addgender(Request $request)
    {
        //check if designation already exist
        $doublecheck = TblGender::where('gender_name',$request->gender_name)->where('gender_status','Y')->count();
        if($doublecheck > 0)
        {
            return response()->json(["status"=>201]);
        }
        else
        {
            //insert data into designation table
            $designation = new TblGender();
            $designation->gender_name = $request->gender_name;
            $designation->gender_status = 'Y';
            $designation->save();
            return response()->json(["status"=>200]);
        }
    }
    public function fetchgenders()
    {
        
        $designation = DB::table('tbl_genders')
            ->where('tbl_genders.gender_status','Y')
            ->select('tbl_genders.*')
            ->get();
        $output='';
        if($designation->count()>0)
        {
            $output .='<table id="example" class="table-sm table-condensed lines" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
                <tr style="padding: 1px;" class="lines">
                    <th class="text-left lines" style="padding: 1px;">Sr#</th>
                    <th class="text-left lines" style="padding: 1px;">Gender</th>
                    <th class="text-center lines" style="padding: 1px;">Action</th>
                </tr>
            </thead>
            <tbody>';   
            $designationpricingcount=0;
            foreach($designation as $key=>$list)
            {
                $sr=$key+1;
                $output .='<tr style="padding: 1px;" class="lines">
                <td class="text-left lines" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left lines" style="padding: 1px;">'.$list->gender_name.'</td>
                
                <td class="text-center lines" style="padding: 1px;">
                    <!-- Action buttons dropdown -->
                    <div class="btn-group">
                        <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                            Actions
                        </button>
                        <div class="dropdown-menu dropdown-menu-left p-2">
                            <!-- Edit action -->
                            <a href="#" id="'.$list->id.'" data-toggle="modal" data-target="#editModal" title="Edit Task" class="d-flex align-items-center text-success editicon" data-original-title="Edit Task">
                                <i class="fa fa-edit mr-2"></i> Edit
                            </a>
                            
                            <!-- Delete action -->
                            <a href="#" id="'.$list->id.'" data-toggle="tooltip" title="Remove" class="d-flex align-items-center text-danger deleteicon" data-original-title="Remove">
                                <i class="fa fa-trash mr-2"></i> Delete
                            </a>
                        </div>
                    </div>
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
    public function editgender(Request $request)
    {
        $id = $request->id;
        $designation = TblGender::find($id);
        return response()->json($designation);
    }
    public function updategender(Request $request)
    {
        $id = $request->gender_id;
        //check if designation already exist
        $doublecheck = TblGender::where('gender_name',$request->gender_name)->where('id','!=',$id)
        ->where('gender_status','Y')->count();
        if($doublecheck > 0)
        {
            return response()->json(["status"=>201]);
        }
        else
        {
            //update designation
            $designation = TblGender::find($id);
            $designation->gender_name = $request->gender_name;
            $designation->save();
            return response()->json(["status"=>200]);
        }
    }
    public function deletegender(Request $request)
    {
        $id = $request->id;
        $designation = TblGender::find($id);
        $designation->gender_status = 'N';
        $designation->save();
        return response()->json(["status"=>200]);
    }
}
