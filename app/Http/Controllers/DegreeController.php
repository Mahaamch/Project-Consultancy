<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblUniversity;
use App\Models\TblDegree;
use App\Models\TblDegreeLevel;
use DB;

class DegreeController extends Controller
{
    public function index()
    {
        return view('degrees.index');
    }
    public function adddegree(Request $request)
    {
        $deg_name = TblDegree::where('deg_name','=',$request->deg_name)->where('deg_deglvl_id','=',$request->deg_lvl)
        ->latest('id')
        ->first();
    
        if($deg_name && !empty($deg_name->deg_name))
        {
            return response()->json(["status" => 404]);
        }
        else
        {
            $deg=new TblDegree;
            
            $deg->deg_deglvl_id=$request->deg_lvl;
            $deg->deg_name=$request->deg_name;
            $deg->deg_status='Degree';
            $deg->save();
            $redirect = url('degreelist');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function add()
    {
        $university = TblUniversity::where('uni_status','=','Y')->get();
        $level = TblDegreeLevel::where('deglvl_status','Y')->get();
        return view('degrees.add',compact('university','level'));
    }
    
    public function edit(Request $request, $id)
    {
        $degree=TblDegree::find($id);
        $level = TblDegreeLevel::where('deglvl_status','Y')->get();
        return view('degrees.edit',compact('degree','level'));
    }
    public function updatedegree(Request $request)
    {
        $deg_name = TblDegree::select('deg_name')
        ->where('deg_name','=',$request->deg_name)
        ->where('id','!=',$request->degree_id)
        ->where('deg_status','=','Y')
        ->count();
        if ($deg_name > 0)
        {
            return response()->json(["status"=>202]);
        }
        
       else {
        $deg=TblDegree::find($request->degree_id);
        //update 
        $degdata=
        [
            'deg_deglvl_id'=>$request->deg_lvl,
            'deg_name'=>$request->deg_name,
            'deg_status'=>'Degree',
        ];
        $deg->update($degdata);
        $redirect = url('degreelist');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
       }
    }
    public function fetchalldegrees()
    {
        $deg = DB::table('tbl_degrees')
        ->join('tbl_degree_levels', 'tbl_degrees.deg_deglvl_id', '=', 'tbl_degree_levels.id')
        ->where('tbl_degrees.deg_status', '=', 'Degree')
        ->select('tbl_degrees.id', 'tbl_degrees.deg_name', 'tbl_degree_levels.deglvl_name')
        ->get();

        $output='';
        if($deg->count()>0)
        {
            $output .='<table id="fetch-list" class="display table-bordered table-sm  " style="width:100%">
            <thead>
            <tr>
              <th>Sr#</th>
              <th>Degree Level</th>
              <th>Degree Name</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($deg as $key=> $degdata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.$degdata->deglvl_name.'</td>
                <td>'.$degdata->deg_name.'</td>
                <td>';
                $output .= '<a href="'.route('degrees.edit', ['id' => $degdata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$degdata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deletedegicon" data-original-title="Remove">
                       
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
    public function degreedelete(Request $request)
    {
        $id=$request->id;
        $deg=TblDegree::find($id);
        
        $deg->deg_status = 'N';
        $deg->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function fetchdegreenames(Request $request)
    {
        $data['degree'] = TblDegree::where("deg_deglvl_id",$request->deg_lvl)->where('deg_status','Degree')->get(["deg_name", "id"]);
        return response()->json($data);
    }
    public function fetchdegreenamesapply(Request $request)
    {
        $data['degree'] = TblDegree::where("deg_deglvl_apply_id",$request->deg_lvl)->where('deg_status','Y')->get(["deg_name_apply", "id"]);
        return response()->json($data);
    }
    public function fetchdegreelevelnames(Request $request)
    {
        $data['degree'] = TblDegree::where("deg_deglvl_apply_id",$request->deg_lvl)->where('deg_status','Y')->get(["deg_name_apply", "id"]);
        return response()->json($data);
    }
}
