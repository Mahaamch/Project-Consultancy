<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblUniversity;
use App\Models\TblCountry;
use App\Models\TblState;
use App\Models\TblCity;
use App\Models\TblTown;
use App\Models\TblBranch;
use DB;
class UniversityController extends Controller
{
    public function index()
    {
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        $city = TblCity::where('ct_status','Y')->get();
        $town = TblTown::where('town_status','Y')->get();
        $uni = TblUniversity::where('uni_status','Y')->get();
        return view('universities.index',compact('country','state','city','town','uni'));
    }
    public function addUniversity(Request $request)
    {
        $uni_name = TblUniversity::where('uni_name','=',$request->uni_name)
        ->latest('id')
        ->first();
        
    
        if($uni_name && !empty($uni_name->uni_name))
        {
      
            return response()->json(["status" => 404]);
        }
    
        else{
            $uni=new TblUniversity;
            $uni->uni_con_id=$request->con_id;
            $uni->uni_state_id=$request->state_id;
            $uni->uni_city_id=$request->city_id;
            $uni->uni_town_id=$request->town_id;
            $uni->uni_name=$request->uni_name;
            $uni->uni_address=$request->uni_address;
            $uni->uni_rank=$request->uni_rank;
            $uni->uni_main_camp=$request->uni_main_camp;
            $uni->uni_rej_points=$request->uni_rej_points;
            $uni->uni_intake=$request->uni_intake;
            $uni->uni_comp_exp=$request->uni_comp_exp;
            $uni->uni_jan_courses=$request->uni_jan_courses;
            $uni->uni_def_process=$request->uni_def_process;
            $uni->uni_haveCampus=$request->haveCampus;
            $uni->uni_pg_deg=$request->uni_pg_deg;
            $uni->uni_agent_portal=$request->uni_agent_portal;
            $uni->uni_branch_camp = json_encode($request->branch_name);
            $uni->uni_status='Y';
            $uni->save();


            $redirect = url('list');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function list()
    {
        return view('universities.list');
    }
    public function fetchalluniversities()
    {
        /* $univeristy=TblUniversity::where('uni_status','=','Y')->get(); */
        $univeristy = DB::table('tbl_countries')
        ->leftjoin('tbl_universities', 'tbl_universities.uni_con_id', '=', 'tbl_countries.id')
        ->where('tbl_universities.uni_status', '=', 'Y')
        ->select('tbl_countries.con_name','tbl_universities.*')
        ->get();    
        $output='';
        if($univeristy->count()>0)
        {
            $output .='<table id="fetch-univeristies" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Country Name</th>
              <th>Institute Name</th>
              <th>Address</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($univeristy as $key=> $univeristydata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.($univeristydata->con_name ?? 'Nil').'</td>
                <td>'.$univeristydata->uni_name.'</td>
                <td>'.$univeristydata->uni_address.'</td>
                <td>';
                $output .= '<a href="'.route('universities.show', ['id' => $univeristydata->id]).'" class="fa fa-eye text-success mr-1"></a>

                    <a href="'.route('universities.edit', ['id' => $univeristydata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$univeristydata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deleteuniicon" data-original-title="Remove">
                       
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
    public function universitydelete(Request $request)
    {
        $id=$request->id;
        $uni=TblUniversity::find($id);
        
        $uni->uni_status = 'N';
        $uni->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function show(Request $request, $id)
    {
        $univeristy = TblUniversity::find($id);
        $country_name = TblCountry::where('id', $univeristy->uni_con_id)->value('con_name');
        $state_name = TblState::where('id', $univeristy->uni_state_id)->value('st_name');
        $city_name = TblCity::where('id', $univeristy->uni_city_id)->value('ct_name');
        $town_name = TblTown::where('id', $univeristy->uni_town_id)->value('town_name');
        return view('universities.show', compact('univeristy','country_name','state_name','city_name','town_name'));

    }
    public function universityshow(Request $request )
    {
        $id = $request->id;
        $univeristy = TblUniversity::find($id);
        $country_name = TblCountry::where('id', $univeristy->uni_con_id)->value('con_name');
        $state_name = TblState::where('id', $univeristy->uni_state_id)->value('st_name');
        $city_name = TblCity::where('id', $univeristy->uni_city_id)->value('ct_name');
        $town_name = TblTown::where('id', $univeristy->uni_town_id)->value('town_name');
        return view('universities.show', compact('univeristy','country_name','state_name','city_name','town_name'));

    }
    
    public function edit(Request $request, $id)
    {
        $university = TblUniversity::find($id);

        // Get all active countries, states, cities, towns
        $country = TblCountry::where('con_status', 'Y')->get();
        $state = TblState::where('st_status', 'Y')->get();
        $city = TblCity::where('ct_status', 'Y')->get();
        $town = TblTown::where('town_status', 'Y')->get();

        // Get selected country
        $selectedcountries = TblCountry::where('id', $university->uni_con_id)->first();

        // Get states for the selected country
        if ($selectedcountries) {
            $selectedstate = TblState::where('st_con_id', $selectedcountries->id)
                ->where('st_status', 'Y')
                ->get();
        } else {
            $selectedstate = collect(); // empty collection if no country selected
        }

        // Get selected state
        $selectedstates = TblState::where('id', $university->uni_state_id)->first();

        // Get cities for selected state and country
        if ($selectedstates && $selectedcountries) {
            $selectedcity = TblCity::where('ct_state_id', $selectedstates->id)
                ->where('ct_con_id', $selectedcountries->id)
                ->where('ct_status', 'Y')
                ->get();
        } else {
            $selectedcity = collect(); // empty collection if no state or country selected
        }

        // Get selected city
        $selectedcities = TblCity::where('id', $university->uni_city_id)->first();

        // Get towns for selected city
        if ($selectedcities) {
            $selectedtown = TblTown::where('town_city_id', $selectedcities->id)
                ->where('town_status', 'Y')
                ->get();
        } else {
            $selectedtown = collect(); // empty collection if no city selected
        }

        return view('universities.edit', compact(
            'university',
            'country',
            'state',
            'city',
            'town',
            'selectedcountries',
            'selectedstate',
            'selectedstates',
            'selectedcity',
            'selectedcities',
            'selectedtown'
        ));
    }

    public function universityedit(Request $request)
    {
        $id=$request->id;
        $uni=TblUniversity::find($id);
        return response()->json($uni);
    }
    public function updateuniversity(Request $request)
    {
        $uni_name = TblUniversity::select('uni_name')
        ->where('uni_name','=',$request->uni_name)
        ->where('id','!=',$request->university_id)
        ->where('uni_status','=','Y')
        ->count();
        if ($uni_name > 0)
        {
            return response()->json(["status"=>202]);
        }
        
       else {
        $uni=TblUniversity::find($request->university_id);
        //update 
        $uniData=
        [
            'uni_con_id'=>$request->con_id,
            'uni_state_id'=>$request->state_id,
            'uni_city_id'=>$request->city_id,
            'uni_town_id'=>$request->town_id,
            'uni_name'=>$request->uni_name,
            'uni_address'=>$request->uni_address,
            'uni_rej_points'=>$request->uni_rej_points,
            'uni_main_camp'=>$request->uni_main_camp,
            'uni_branch_camp'=>json_encode($request->branch_name),
            'uni_rank'=>$request->uni_rank,
            'uni_agent_portal'=>$request->uni_agent_portal,
            'uni_def_process'=>$request->uni_def_process,
            'uni_pg_deg'=>$request->uni_pg_deg,
            'uni_comp_exp'=>$request->uni_comp_exp,
            'uni_jan_courses'=>$request->uni_jan_courses,
            'uni_intake'=>$request->uni_intake,
            'uni_status'=>'Y', 
        ];
        $uni->update($uniData);
        $redirect = url('list');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
       }
    }
}