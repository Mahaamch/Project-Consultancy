<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblCity;
use App\Models\TblCountry;
use App\Models\TblState;
use App\Models\TblTown;
use Carbon\Carbon;
use DB;
class TownController extends Controller
{
    public function index()
    {
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        $city = TblCity::where('ct_status','Y')->get();
        return view('towns.index',compact('country','state','city'));
    }
    public function townlist()
    {
        return view('towns.townlist');
    }
   
    public function addtown(Request $request)
    {
        $town_name = TblTown::where('town_name','=',$request->town_name)
        ->latest('id')
        ->first();
    
        if($town_name && !empty($town_name->town_name))
        {
      
            return response()->json(["status" => 404]);
        }
    
        else{
            $city=new TblTown;
            $city->town_name=$request->town_name;
            $city->town_con_id=$request->con_id;
            $city->town_state_id=$request->state_id;
            $city->town_city_id=$request->city_id;
            $city->town_status='Y';
            $city->save();
            $redirect = url('townlist');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function fetchcitiesdd(Request $request)
    {
        $data['city_id'] = TblCity::where("ct_state_id",$request->state_id)->get(["ct_name", "id"]);
        return response()->json($data);
    }
    public function fetchtowns()
    {
        $town = DB::table('tbl_countries')
        ->join('tbl_towns', 'tbl_towns.town_con_id', '=', 'tbl_countries.id')
        ->join('tbl_states', 'tbl_towns.town_state_id', '=', 'tbl_states.id')
        ->join('tbl_cities', 'tbl_towns.town_city_id', '=', 'tbl_cities.id')
        ->where('tbl_towns.town_status', '=', 'Y')
        ->select('tbl_countries.con_name', 'tbl_states.st_name', 'tbl_cities.ct_name' ,'tbl_towns.*')
        ->get();    
        $output='';
        if($town->count()>0)
        {
            $output .='<table id="fetch-towns" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Country Name</th>
              <th>State Name</th>
              <th>City Name</th>
              <th>Town Name</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($town as $key=> $towndata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.$towndata->con_name.'</td>
                <td>'.$towndata->st_name.'</td>
                <td>'.$towndata->ct_name.'</td>
                <td>'.$towndata->town_name.'</td>
                <td>';
                $output .= '

                    <a href="'.route('towns.edit', ['id' => $towndata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$towndata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deletetownicon" data-original-title="Remove">
                       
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
    public function towndelete(Request $request)
    {
        $id=$request->id;
        $town=TblTown::find($id);
        
        $town->town_status = 'N';
        $town->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function edit(Request $request, $id)
    {
        $town = TblTown::find($id);
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        $city = TblCity::where('ct_status','Y')->get();
        $selectedcountries = TblCountry::where('id',$town->town_con_id)->first();
        $selectedstate = TblState::where('st_con_id',$selectedcountries->id)->where('st_status','Y')->get();

        $selectedstates = TblState::where('id',$town->town_state_id)->first();
        $selectedcity = TblCity::where('ct_state_id',$selectedstates->id)->where('ct_con_id',$selectedcountries->id)->where('ct_status','Y')->get();
        return view('towns.edit',compact('country','state','city','town','selectedstate','selectedstates','selectedcity'));
    }
    public function updatetown(Request $request)
    {
        $town_name = TblTown::select('town_name')
        ->where('town_name','=',$request->town_name)
        ->where('id','!=',$request->town_id)
        ->where('town_status','=','Y')
        ->count();
        if ($town_name > 0)
        {
            return response()->json(["status"=>202]);
        }
        
       else 
       {
        $con=TblTown::find($request->town_id);
        //update 
        $conData=
        [
            'town_con_id'=>$request->con_id,
            'town_state_id'=>$request->state_id,
            'town_city_id'=>$request->city_id,
            'town_name'=>$request->town_name,
            'town_status'=>'Y',
        ];
        $con->update($conData);
        $redirect = url('townlist');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
       }
    }
}
