<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblDegreeLevel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DegreeLevelController extends Controller
{
    public function index()
    {
        return view('levels.index');
    }
    public function adddegreelevel(Request $request)
    {
        //check if designation already exist
        $doublecheck = TblDegreeLevel::where('deglvl_name',$request->deglvl_name)->where('deglvl_status','Y')->count();
        if($doublecheck > 0)
        {
            return response()->json(["status"=>201]);
        }
        else
        {
            //insert data into designation table
            $designation = new TblDegreeLevel();
            $designation->deglvl_name = $request->deglvl_name;
            $designation->deglvl_status = 'Y';
            $designation->save();
            return response()->json(["status"=>200]);
        }
    }
    public function fetchdegreelevels()
    {
        
        $designation = DB::table('tbl_degree_levels')
            ->where('tbl_degree_levels.deglvl_status','Y')
            ->select('tbl_degree_levels.*')
            ->get();
        $output='';
        if($designation->count()>0)
        {
            $output .='<table id="example" class="table-sm table-condensed lines" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
                <tr style="padding: 1px;" class="lines">
                    <th class="text-left lines" style="padding: 1px;">Sr#</th>
                    <th class="text-left lines" style="padding: 1px;">Designation</th>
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
                <td class="text-left lines" style="padding: 1px;">'.$list->deglvl_name.'</td>
                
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
    public function editdegreelevel(Request $request)
    {
        $id = $request->id;
        $designation = TblDegreeLevel::find($id);
        return response()->json($designation);
    }
    public function updatedegreelevel(Request $request)
    {
        $id = $request->degreelevel_id;
        //check if designation already exist
        $doublecheck = TblDegreeLevel::where('deglvl_name',$request->deglvl_name)->where('id','!=',$id)
        ->where('deglvl_status','Y')->count();
        if($doublecheck > 0)
        {
            return response()->json(["status"=>201]);
        }
        else
        {
            //update designation
            $designation = TblDegreeLevel::find($id);
            $designation->deglvl_name = $request->deglvl_name;
            $designation->save();
            return response()->json(["status"=>200]);
        }
    }
    public function deletedegreelevel(Request $request)
    {
        $id = $request->id;
        $designation = TblDegreeLevel::find($id);
        $designation->deglvl_status = 'N';
        $designation->save();
        return response()->json(["status"=>200]);
    }
}
