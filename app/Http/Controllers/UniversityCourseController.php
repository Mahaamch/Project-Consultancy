<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblUniversity;
use App\Models\TblDegree;
use App\Models\TblIntake;
use App\Models\TblUniversityCourse;
use App\Models\TblDegreeLevel;
use App\Models\TblType;
use DB;
class UniversityCourseController extends Controller
{
    public function index()
    {
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        return view('courses.index',compact('intake'));
    }
    public function add()
    {
        $university = TblUniversity::where('uni_status','=','Y')->get();
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        $level = TblDegreeLevel::where('deglvl_status','Y')->get(); 
         $type = TblType::where('type_status','Y')->get();
        return view('courses.add',compact('type','university','intake','level'));
    }
    public function addcourse(Request $request)
    {
        $university = TblUniversity::where('uni_status','=','Y')->get();
        $crs_name = TblUniversityCourse::where('crs_name','=',$request->crs_name)->where('crs_uni_id','=',$request->uni_id)
        ->latest('id')
        ->first();
    
        if($crs_name && !empty($crs_name->crs_name))
        {
            return response()->json(["status" => 404]);
        }
        else
        {
            $deg=new TblUniversityCourse;
            $deg->crs_uni_id=$request->uni_id;
            $deg->crs_type_id=$request->type_name;
            $deg->crs_name=$request->crs_name;
            $deg->crs_intake_id=$request->crs_intake;
            $deg->crs_fee=$request->crs_fee;
            $deg->crs_duration=$request->crs_duration;
            $deg->crs_deglvl_id=$request->crs_deg;
            $deg->crs_topup=$request->crs_topup;
            $deg->crs_foundation=$request->crs_foundation;
            $deg->crs_status='Y';
            $deg->save();
            $redirect = url('courselist');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function edit(Request $request, $id)
    {
        $Course=TblUniversityCourse::find($id);
        $university = TblUniversity::where('uni_status','=','Y')->get();
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        $level = TblDegreeLevel::where('deglvl_status','Y')->get(); 
         $type = TblType::where('type_status','Y')->get();
        return view('courses.edit',compact('type','Course','university','intake','level'));
    }
    public function show(Request $request )
    {
        $id = $request->id;
        $crs = TblUniversityCourse::find($id);
        $university = TblUniversity::where('id', $crs->crs_uni_id)->value('uni_name');
        $degree_level = TblDegreeLevel::where('id', $crs->crs_deglvl_id)->value('deglvl_name');
        $degree_type = TblType::where('id', $crs->crs_type_id)->value('type_name');
        return view('courses.show', compact('university','degree_type','degree_level','crs'));

    }
    public function updatecourse(Request $request)
    {
        $crs_name = TblUniversityCourse::select('crs_name')
            ->where('crs_uni_id', $request->uni_id)
            ->where('crs_name', $request->crs_name)
            ->where('id', '!=', $request->Course_id)
            ->where('crs_status', 'Y')
            ->count();

        if ($crs_name > 0) {
            return response()->json(["status" => 202]);
        } else {
            $crs = TblUniversityCourse::find($request->Course_id);

            // Set individual fields
            $crs->crs_name = $request->crs_name;
            $crs->crs_foundation = $request->crs_foundation;
            $crs->crs_deglvl_id = $request->crs_deg;
            $crs->crs_type_id = $request->type_name;
            $crs->crs_topup = $request->crs_topup;
            $crs->crs_duration = $request->crs_duration;
            $crs->crs_fee = $request->crs_fee;
            $crs->crs_intake_id = $request->crs_intake;
            $crs->crs_uni_id = $request->uni_id;
            $crs->crs_status = 'Y';

            // Save the updated record
            $crs->save();

            $redirect = url('courselist');

            return response()->json([
                'status' => 200,
                'url' => $redirect,
            ]);
        }
    }
    public function fetchallcourses()
    {
        $deg=DB::table('tbl_university_courses')
        ->join('tbl_universities','tbl_universities.id','=','tbl_university_courses.crs_uni_id')
        ->join('tbl_degree_levels','tbl_degree_levels.id','=','tbl_university_courses.crs_deglvl_id')
        ->join('tbl_types','tbl_types.id','=','tbl_university_courses.crs_type_id')
        ->where('tbl_university_courses.crs_status','=','Y')
        ->select('tbl_university_courses.*','tbl_universities.uni_name','tbl_types.type_name','tbl_degree_levels.deglvl_name')
        ->get();
        $output='';
        if($deg->count()>0)
        {
            $output .='<table id="fetch-list" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>University</th>
              <th>Degree Type</th>
              <th>Degree</th>
              <th>Duration</th>
              <th>Course</th>
              <th>Fee</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($deg as $key=> $crsdata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$crsdata->uni_name.'</td>
                <td>'.($crsdata->type_name ?? 'Nill').'</td>
                <td>'.$crsdata->deglvl_name.'</td>
                <td>'.$crsdata->crs_duration.'</td>
                <td>'.$crsdata->crs_name.'</td>
                <td>'.$crsdata->crs_fee.'</td>
                <td>';
                $output .= '<a href="'.route('courses.show', ['id' => $crsdata->id]).'" title="" class="text-success fa fa-eye mr-1">
                        
                    </a>
                <a href="'.route('courses.edit', ['id' => $crsdata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    
                    <a href="#"id="'.$crsdata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deletecrsicon" data-original-title="Remove">
                       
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
    public function coursedelete(Request $request)
    {
        $id=$request->id;
        $crs=TblUniversityCourse::find($id);
        $crs->crs_status = 'N';
        $crs->save();
        return response()->json([
            'status'=> 200
        ]);
    }
}
