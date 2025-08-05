<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblCountry;
class CountryController extends Controller
{
    public function index()
    {
        return view('countries.index');
    }
    public function addcountry(Request $request)
    {
        $con_name = TblCountry::where('con_name','=',$request->con_name)
        ->latest('id')
        ->first();
    
        if($con_name && !empty($con_name->con_name))
        {
      
            return response()->json(["status" => 404]);
        }
    
        else{
            $con=new TblCountry;
            $con->con_name=$request->con_name;
            $con->con_status='Y';
            $con->save();
            $redirect = url('countrylist');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function countrylist()
    {
        return view('countries.countrylist');
    }
    public function fetchallcountries()
    {
        $country=TblCountry::where('con_status','=','Y')->get();
        $output='';
        if($country->count()>0)
        {
            $output .='<table id="fetch-countries" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Country Name</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($country as $key=> $countrydata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.$countrydata->con_name.'</td>
                <td>';
                $output .= '

                    <a href="'.route('countries.edit', ['id' => $countrydata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$countrydata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deleteconicon" data-original-title="Remove">
                       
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
    public function countrydelete(Request $request)
    {
        $id=$request->id;
        $con=TblCountry::find($id);
        
        $con->con_status = 'N';
        $con->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function edit(Request $request, $id)
    {
        $con = TblCountry::find($id);
        return view('countries.edit',compact('con'));
    }
    public function countryedit(Request $request)
    {
        $id=$request->id;
        $con=TblCountry::find($id);
        return response()->json($con);
    }
    public function updatecountry(Request $request)
    {
        $con_name = TblCountry::select('con_name')
        ->where('con_name','=',$request->con_name)
        ->where('id','!=',$request->country_id)
        ->where('con_status','=','Y')
        ->count();
        if ($con_name > 0)
        {
            return response()->json(["status"=>202]);
        }
        
       else {
        $con=TblCountry::find($request->country_id);
        //update 
        $conData=
        [
            'con_name'=>$request->con_name,
            'con_status'=>'Y',
        ];
        $con->update($conData);
        $redirect = url('countrylist');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
       }
    }
}
