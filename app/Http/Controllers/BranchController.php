<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblCity;
use App\Models\TblCountry;
use App\Models\TblState;
use App\Models\TblTown;
use App\Models\TblBranch;
use App\Models\TblUniversity;
use Carbon\Carbon;
use DB;
class BranchController extends Controller
{
    public function index()
    {
        return view('branches.index');
    }
    public function add()
    {
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        $city = TblCity::where('ct_status','Y')->get();
        $town = TblTown::where('town_status','Y')->get();
        $uni = TblUniversity::where('uni_status','Y')->get();
        return view('branches.add',compact('country','state','city','town','uni'));
    }
    public function addbranches(Request $request)
    {
        $branch_name = TblBranch::where('branch_name','=',$request->branch_name)
        ->where('branch_uni_id', $request->uni_id)
        ->latest('id')
        ->first();
    
        if($branch_name && !empty($branch_name->branch_name))
        {
      
            return response()->json(["status" => 404]);
        }
    
        else{
            $branch=new TblBranch;
            /* $branch->branch_con_id=$request->con_id;
            $branch->branch_state_id=$request->state_id;
            $branch->branch_city_id=$request->city_id;
            $branch->branch_town_id=$request->town_id; */
            $branch->branch_uni_id=$request->uni_id;
            $branch->branch_name=$request->branch_name;
            $branch->branch_status='Y';
            $branch->save();
            $redirect = url('indexbranch');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function fetchtowndd(Request $request)
    {
        $data['town_id'] = TblTown::where("town_city_id",$request->city_id)->get(["town_name", "id"]);
        return response()->json($data);
    }
    /* public function fetchcitiesdd(Request $request)
    {
        $data['city_id'] = TblCity::where("state_id",$request->state_id)->get(["ct_name", "id"]);
        return response()->json($data);
    } */
    public function fetchbranches()
    {
        $branch = DB::table('tbl_branches')
        ->leftjoin('tbl_universities', 'tbl_branches.branch_uni_id', '=', 'tbl_universities.id')
        ->where('tbl_branches.branch_status', '=', 'Y')
        ->select('tbl_universities.uni_name','tbl_branches.*')
        ->get();    
        $output='';
        if($branch->count()>0)
        {
            $output .='<table id="fetch-branches" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Institute</th>
              <th>Branch</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($branch as $key=> $branchdata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.($branchdata->uni_name ?? 'Nill').'</td>
                <td>'.$branchdata->branch_name.'</td>
                <td>';
                $output .= '

                    <a href="'.route('branches.edit', ['id' => $branchdata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$branchdata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deletebranchicon" data-original-title="Remove">
                       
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
    public function branchdelete(Request $request)
    {
        $id=$request->id;
        $branch=TblBranch::find($id);
        
        $branch->branch_status = 'N';
        $branch->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function edit(Request $request, $id)
    {
        $branch = TblBranch::find($id);
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        $city = TblCity::where('ct_status','Y')->get();
        $town = TblTown::where('town_status','Y')->get();
        
         $selecteduni = TblUniversity::where('id',$branch->branch_uni_id)->first();
        

        $uni = TblUniversity::where('uni_status','Y')->get();
        return view('branches.edit',compact('country','state','city','branch','town','selecteduni','uni'));
    }
    public function updatebranch(Request $request)
    {
        $branch_name = TblBranch::select('branch_name')
        ->where('branch_name','=',$request->branch_name)
        ->where('id','!=',$request->branch_id)
        ->where('branch_status','=','Y')
        ->count();
        if ($branch_name > 0)
        {
            return response()->json(["status"=>202]);
        } 
       else 
       {
        $con=TblBranch::find($request->branch_id);
        //update 
        $conData=
        [
            /* 'branch_con_id'=>$request->con_id,
            'branch_state_id'=>$request->state_id,
            'branch_city_id'=>$request->city_id,
            'branch_town_id'=>$request->town_id, */
            'branch_uni_id'=>$request->uni_id,
            'branch_name'=>$request->branch_name,
            'branch_status'=>'Y',
        ];
        $con->update($conData);
        $redirect = url('indexbranch');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
       }
    }
}
