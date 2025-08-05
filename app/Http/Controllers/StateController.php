<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblCountry;
use App\Models\TblState;
use DB;
class StateController extends Controller
{
    public function index()
    {
        $country = TblCountry::where('con_status','Y')->get();
        return view('states.index',compact('country'));
    }
    public function addstate(Request $request)
    {
        $st_name = TblState::where('st_name','=',$request->st_name)
        ->latest('id')
        ->first();
    
        if($st_name && !empty($st_name->st_name))
        {
      
            return response()->json(["status" => 404]);
        }
    
        else{
            $state=new TblState;
            $state->st_name=$request->st_name;
            $state->st_con_id=$request->con_id;
            $state->st_status='Y';
            $state->save();
            $redirect = url('statelist');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function statelist()
    {
        return view('states.statelist');
    }
    public function fetchallstates()
    {
        $state=DB::table('tbl_countries')
        ->join('tbl_states','tbl_states.st_con_id','=','tbl_countries.id')
        ->where('tbl_states.st_status','=','Y')
        ->select('tbl_countries.con_name','tbl_states.*')
        ->get();
        $output='';
        if($state->count()>0)
        {
            $output .='<table id="fetch-states" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Country Name</th>
              <th>State Name</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($state as $key=> $statedata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.$statedata->con_name.'</td>
                <td>'.$statedata->st_name.'</td>
                <td>';
                $output .= '

                    <a href="'.route('states.edit', ['id' => $statedata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$statedata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deletestateicon" data-original-title="Remove">
                       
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
    public function statedelete(Request $request)
    {
        $id=$request->id;
        $state=TblState::find($id);
        
        $state->st_status = 'N';
        $state->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function edit(Request $request, $id)
    {
        $state = TblState::find($id);
        $country = TblCountry::where('con_status','Y')->get();
        return view('states.edit',compact('state','country'));
    }
    public function updatestate(Request $request)
    {
        $st_name = TblState::select('st_name')
        ->where('st_name','=',$request->st_name)
        ->where('id','!=',$request->state_id)
        ->where('st_status','=','Y')
        ->count();
        if ($st_name > 0)
        {
            return response()->json(["status"=>202]);
        }
        
       else 
       {
        $con=TblState::find($request->state_id);
        //update 
        $conData=
        [
            'st_con_id'=>$request->con_id,
            'st_name'=>$request->st_name,
            'st_status'=>'Y',
        ];
        $con->update($conData);
        $redirect = url('statelist');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
       }
    }
}
