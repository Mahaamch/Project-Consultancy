<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblScholarship;
use App\Models\TblUniversity;
use DB;
class ScholarshipController extends Controller
{
    public function index()
    {
        return view('scholarships.index');
    }
    public function addscholarship(Request $request)
    {
        $university = TblUniversity::where('uni_status','=','Y')->get();
        $schlr_name = TblScholarship::where('schlr_name','=',$request->schlr_name)->where('schlr_uni_id','=',$request->uni_id)
        ->latest('id')
        ->first();
    
        if($schlr_name && !empty($schlr_name->schlr_name))
        {
      
            return response()->json(["status" => 404]);
        }
    
        else
        {
            $schlr=new TblScholarship;
            $schlr->schlr_uni_id=$request->uni_id;
            $schlr->schlr_name=$request->schlr_name;
            $schlr->schlr_type=$request->schlr_type;
            $schlr->schlr_amount=$request->schlr_amount;
            $schlr->schlr_status='Y';
            $schlr->save();
            $redirect = url('schlrlist');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function add()
    {
        $university = TblUniversity::where('uni_status','=','Y')->get();
        return view('scholarships.add',compact('university'));
    }
    
    public function edit(Request $request, $id)
    {
        $scholarship=TblScholarship::find($id);
        $university = TblUniversity::where('uni_status','=','Y')->get();
        return view('scholarships.edit',compact('scholarship','university'));
    }
    public function updatescholarship(Request $request)
    {
        $schlr_name = TblScholarship::select('schlr_name')
        ->where('schlr_uni_id','=',$request->uni_id)
        ->where('schlr_name','=',$request->schlr_name)
        ->where('id','!=',$request->scholarship_id)
        ->where('schlr_status','=','Y')
        ->count();
        if ($schlr_name > 0)
        {
            return response()->json(["status"=>202]);
        }
        
       else {
        $schlr=TblScholarship::find($request->scholarship_id);
        //update 
        $schlrData=
        [
            'schlr_name'=>$request->schlr_name,
            'schlr_type'=>$request->schlr_type,
            'schlr_amount'=>$request->schlr_amount,
            'schlr_uni_id'=>$request->uni_id,
            'schlr_status'=>'Y',
        ];
        $schlr->update($schlrData);
        $redirect = url('schlrlist');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
       }
    }
    public function fetchallscholarships()
    {
        $schlr=DB::table('tbl_scholarships')
        ->join('tbl_universities','tbl_universities.id','=','tbl_scholarships.schlr_uni_id')
        ->where('tbl_scholarships.schlr_status','=','Y')
        ->select('tbl_scholarships.id', 'tbl_scholarships.schlr_name','tbl_scholarships.schlr_type','tbl_scholarships.schlr_amount', 'tbl_universities.uni_name')
        ->get();
        $output='';
        if($schlr->count()>0)
        {
            $output .='<table id="fetch-list" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>University Name</th>
              <th>Scholarship Name</th>
              <th>Type</th>
              <th>Amount</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($schlr as $key=> $schlrdata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.$schlrdata->uni_name.'</td>
                <td>'.$schlrdata->schlr_name.'</td>
                <td>'.$schlrdata->schlr_type.'</td>
                <td>'.$schlrdata->schlr_amount.'</td>
                <td>';
                $output .= '<a href="'.route('scholarships.edit', ['id' => $schlrdata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$schlrdata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deleteschlricon" data-original-title="Remove">
                       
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
    public function scholarshipdelete(Request $request)
    {
        $id=$request->id;
        $schlr=TblScholarship::find($id);
        
        $schlr->schlr_status = 'N';
        $schlr->save();
        return response()->json([
            'status'=> 200
        ]);
    }
}
