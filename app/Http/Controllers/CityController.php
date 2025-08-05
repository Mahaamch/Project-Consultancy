<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblCity;
use App\Models\TblCountry;
use App\Models\TblState;
use Carbon\Carbon;
use DB;
class CityController extends Controller
{
    public function index()
    {
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        return view('cities.index',compact('country','state'));
    }
    public function citieslist()
    {
        return view('cities.citieslist');
    }
    public function addcity(Request $request)
    {
        $ct_name = TblCity::where('ct_name','=',$request->ct_name)
        ->latest('id')
        ->first();
    
        if($ct_name && !empty($ct_name->ct_name))
        {
      
            return response()->json(["status" => 404]);
        }
    
        else{
            $city=new TblCity;
            $city->ct_name=$request->ct_name;
            $city->ct_con_id=$request->con_id;
            $city->ct_state_id=$request->state_id;
            $city->ct_status='Y';
            $city->save();
            $redirect = url('citieslist');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function fetchcities()
    {
        $city = DB::table('tbl_countries')
        ->join('tbl_cities as source_cities', 'source_cities.ct_con_id', '=', 'tbl_countries.id')
        ->join('tbl_states', 'source_cities.ct_state_id', '=', 'tbl_states.id')
        ->where('source_cities.ct_status', '=', 'Y')
        ->select('tbl_countries.con_name', 'tbl_states.st_name', 'source_cities.*')
        ->get();    
        $output='';
        if($city->count()>0)
        {
            $output .='<table id="fetch-cities" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Country Name</th>
              <th>State Name</th>
              <th>City Name</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($city as $key=> $citydata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.$citydata->con_name.'</td>
                <td>'.$citydata->st_name.'</td>
                <td>'.$citydata->ct_name.'</td>
                <td>';
                $output .= '

                    <a href="'.route('cities.edit', ['id' => $citydata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$citydata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deletecityicon" data-original-title="Remove">
                       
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
    public function citydelete(Request $request)
    {
        $id=$request->id;
        $city=TblCity::find($id);
        
        $city->ct_status = 'N';
        $city->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function edit(Request $request, $id)
    {
        $city = TblCity::find($id);
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        $selectedcountries = TblCountry::where('id',$city->ct_con_id)->first();
        $selectedstate = TblState::where('st_con_id',$selectedcountries->id)->where('st_status','Y')->get();
        return view('cities.edit',compact('country','selectedstate','city'));
    }
    public function fetchstates(Request $request)
    {
        $data['state_id'] = TblState::where("st_con_id",$request->con_id)->get(["st_name", "id"]);
        return response()->json($data);
    }
    public function updatecity(Request $request)
    {
        $ct_name = TblCity::select('ct_name')
        ->where('ct_name','=',$request->ct_name)
        ->where('id','!=',$request->city_id)
        ->where('ct_status','=','Y')
        ->count();
        if ($ct_name > 0)
        {
            return response()->json(["status"=>202]);
        }
        
       else 
       {
        $con=TblCity::find($request->city_id);
        //update 
        $conData=
        [
            'ct_con_id'=>$request->con_id,
            'ct_state_id'=>$request->state_id,
            'ct_name'=>$request->ct_name,
            'ct_status'=>'Y',
        ];
        $con->update($conData);
        $redirect = url('citieslist');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
       }
    }

}
