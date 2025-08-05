<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblStudentInfo;
use App\Models\User;
use App\Models\TblSuperVisor;
use App\Models\TblTown;
use App\Models\TblCity;
use App\Models\TblState;
use App\Models\TblCountry;
use App\Models\TblBranch;
use App\Models\TblUniversity;
use App\Models\TblScholarship;
use App\Models\InvoiceNo;
use App\Models\TblUniFeatures;
use App\Models\TblPathway;
use App\Models\TblUndergraduate;
use App\Models\TblPostgraduate;
use App\Models\TblDeadline;
use App\Models\TblPMP;
use App\Models\TblInter;
use App\Models\TblInitialYearone;
use App\Models\TblPathwayQuestion;
use App\Models\TblAdditionalInfo;
use App\Models\TblAccommodation;
use App\Models\TblContactDetail;
use App\Models\TblCourse;
use App\Models\TblPreSessional;
use App\Models\TblLanguageTest;
use App\Models\TblFeeScholarship;
use App\Models\TblTaggingAgenttransfer;
use App\Models\TblApplicationProcessing;
use App\Models\TblUniversityCourse;
use App\Models\TblTopup;
use App\Models\TblFoundation;
use App\Models\TblDegreeLevel;
use App\Models\TblIntake;
use App\Models\TblMoiAccept;
use App\Models\TblIntakeDealine;
use App\Models\TblType;
use Carbon\Carbon;
use DB;
class UniFeaturesController extends Controller
{
    public function index()
    {
        return view('unifeatures.index');
    }
    public function addfeatures()
    {
        $mytime= Carbon::now()->format('Y-m-d');
        $users = User::where('role','Counsellor')->where('user_status','Y')->get();
        $so = TblSuperVisor::where('sup_status','Y')->get();
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        $city = TblCity::where('ct_status','Y')->get();
        $town = TblTown::where('town_status','Y')->get(); 
        $branch = TblBranch::where('branch_status','Y')->get(); 
        $uni = TblUniversity::where('uni_status','Y')->get(); 
        $university = TblUniversity::where('uni_status','Y')->get(); 
        $schlr = TblScholarship::where('schlr_status','Y')->get(); 
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        $level = TblDegreeLevel::where('deglvl_status','Y')->get(); 
         $type = TblType::where('type_status','Y')->get();
        return view('unifeatures.add',compact('type','level','mytime','university','intake','users','so','branch','uni','schlr','country'));
    }
    public function generateformnofeatures()
    {
       $count=InvoiceNo::count();
       if($count==0)
       { 
        $add_inv=new InvoiceNo;
        $add_inv->uni_form_no=1;
        $add_inv->save();
       }else if($count==1)
       {
        $add_inv=InvoiceNo::find(1);
        $add_inv->uni_form_no+=1;
        $add_inv->update();
       }
       $inv_no=InvoiceNo::select('uni_form_no')->first();
       return response()->json($inv_no);
    }
    public function storefeatures(Request $request)
    {
        //generate form number
       
        $uni_data=new TblUniFeatures();
        /* $uni_data->uni_form=$form_no; */
        $uni_data->uni_criteria=$request->uni_criteria;
        $uni_data->uni_jan_courses=$request->uni_jan_courses;
        $uni_data->uni_main_camp=$request->uni_main_camp;
        $uni_data->uni_rank=$request->uni_rank;
        $uni_data->uni_comp_exp=$request->uni_comp_exp_years;
        $uni_data->uni_pg_deg=$request->uni_pg_deg;
        $uni_data->uni_agent_portal=$request->uni_agent_portal;
        $uni_data->uni_def_process=$request->uni_def_process;
        $uni_data->uni_crs_id=$request->crs_id;
        $uni_data->uni_schlr_id=$request->schlr_id;
        $uni_data->uni_crs_deg_id=$request->crs_deg;
        $uni_data->uni_type_id=$request->type_name;
        $uni_data->uni_intake = is_array($request->uni_intake) ? implode(',', $request->uni_intake) : $request->uni_intake;
        $uni_data->uni_branch_camp = is_array($request->uni_branch_camp) ? implode(',', $request->uni_branch_camp) : $request->uni_branch_camp;
        $uni_data->uni_status='Y';
        $uni_data->save();

        $lang_data=new TblLanguageTest();
        $lang_data->engtst_uni_id=$uni_data->id;
        $lang_data->engtst_type=$request->engtst_type;
        $lang_data->engtst_otherRadio=$request->otherRadio;
        $lang_data->engtst_pteRadio=$request->pteRadio;
        $lang_data->engtst_oxfordRadio=$request->oxfordRadio;
        $lang_data->engtst_langcertRadio=$request->langcertRadio;
        $lang_data->engtst_ieltsRadio=$request->ieltsRadio;
        $lang_data->engtst_otherTestName=$request->otherTestName;
        $lang_data->engtst_pteScoreInput=$request->pteScoreInput;
        $lang_data->engtst_ieltsBandsInput=$request->ieltsBandsInput;
        $lang_data->engtst_langcertScoreInput=$request->langcertScoreInput;
        $lang_data->engtst_oxfordScoreInput=$request->oxfordScoreInput;
        $lang_data->engtst_ielts = $request->has('ielts') ? 'Yes' : 'No';
        $lang_data->engtst_pte = $request->has('pte') ? 'Yes' : 'No';
        $lang_data->engtst_oxford = $request->has('oxford') ? 'Yes' : 'No';
        $lang_data->engtst_langcert = $request->has('langcert') ? 'Yes' : 'No';
        $lang_data->engtst_othertest = $request->has('othertest') ? 'Yes' : 'No';
        $lang_data->engtst_status='Y';
        $lang_data->save();

        $fee_data=new TblFeeScholarship();
        $fee_data->feeschlr_uni_id=$uni_data->id;
        $fee_data->feeschlr_ini_depst=$request->feeschlr_ini_depst;
        $fee_data->feeschlr_crs=$request->feeschlr_crs;
        $fee_data->feeschlr_finan_term=$request->feeschlr_finan_term;
        $fee_data->feeschlr_status='Y';
        $fee_data->save();

        $moi_data=new TblMoiAccept();
        $moi_data->moi_uni_id=$uni_data->id;
        $moi_data->moi_type=$request->test_moi_accepted;
        $moi_data->moi_status='Y';
        $moi_data->save();

       if ($request->has('uni_intake_deadline')) {
            foreach ($request->uni_intake_deadline as $intake => $deadlineDate) {
                $ddl_data = new TblIntakeDealine();
                $ddl_data->ddl_uni_id = $uni_data->id;
                $ddl_data->ddl_month = $intake; // intake name e.g. "March"
                $ddl_data->ddl_date = $deadlineDate; // format: dd/mm
                $ddl_data->ddl_status = 'Y';
                $ddl_data->save();
            }
        }
        $redirect = url('unifeatureslist');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
    }
    public function fetchallfeatures()
    {
        $features = DB::table('tbl_uni_features')
        ->join('tbl_universities', 'tbl_uni_features.uni_main_camp', '=', 'tbl_universities.id')
        ->join('tbl_countries', 'tbl_universities.uni_con_id', '=', 'tbl_countries.id')
        ->join('tbl_degree_levels', 'tbl_degree_levels.id', '=', 'tbl_uni_features.uni_crs_deg_id')
        ->join('tbl_university_courses', 'tbl_university_courses.id', '=', 'tbl_uni_features.uni_crs_id')
        ->join('tbl_types', 'tbl_types.id', '=', 'tbl_university_courses.crs_type_id')
        ->where('tbl_uni_features.uni_status', '=', 'Y')
        ->select('tbl_uni_features.*', 'tbl_universities.uni_name','tbl_countries.con_name','tbl_university_courses.crs_name as course_name',
        'tbl_degree_levels.deglvl_name as degree_level_name','tbl_types.type_name')
        ->get();
        $output='';
        if($features->count()>0)
        {
            $output .='<table id="fetch-features" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Country</th>
              <th>University</th>
              <th>Degree Type</th>
              <th>Degree Level</th>
              <th>Course</th>
              <th>Branch Campus</th>
              <th>Intake</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($features as $key=> $featuresdata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.$featuresdata->con_name.'</td>
                <td>'.$featuresdata->uni_name.'</td>
                <td>'.$featuresdata->type_name . '</td>
                <td>'.$featuresdata->degree_level_name . '</td>
                <td>'.$featuresdata->course_name . '</td>
                <td>'.$featuresdata->uni_branch_camp.'</td>
                <td>'.$featuresdata->uni_intake.'</td>
                <td>';
                $output .= '<a href="'.route('unifeatures.show', ['id' => $featuresdata->id]).'" class="fa fa-eye text-success mr-1"></a>

                    <a href="'.route('unifeatures.edit', ['id' => $featuresdata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$featuresdata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deleteuniicon" data-original-title="Remove">
                       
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
    public function fetchallfeaturesdashboard()
    {
        $features = DB::table('tbl_uni_features')
            ->join('tbl_universities', 'tbl_uni_features.uni_main_camp', '=', 'tbl_universities.id')
            ->where('tbl_uni_features.uni_status', '=', 'Y')
            ->select('tbl_uni_features.*', 'tbl_universities.uni_name')
            ->get();

        $output = '';

        if ($features->count() > 0) {
            $output .= '<table class="table-bordered table table-sm" style="width:100%;">
                <thead style="background-color:lightgray; color:black;">
                    <tr>
                        <th style="border: 2px solid #000;">Sr#</th>
                        <th style="border: 2px solid #000;">University</th>
                        <th style="border: 2px solid #000;">Branch Campus</th>
                        <th style="border: 2px solid #000;">Intake</th>
                        <th style="border: 2px solid #000;">Action</th>
                    </tr>
                </thead>
                <tbody>';

            foreach ($features as $key => $featuresdata) {
                $sr = $key + 1;
                $output .= '
                    <tr>
                        <td style="border: 2px solid #000;">' . $sr . '</td>
                        <td style="border: 2px solid #000;">' . $featuresdata->uni_name . '</td>
                        <td style="border: 2px solid #000;">' . $featuresdata->uni_branch_camp . '</td>
                        <td style="border: 2px solid #000;">' . $featuresdata->uni_intake . '</td>
                        <td style="border: 2px solid #000;">
                            <a href="' . route('unifeatures.show', ['id' => $featuresdata->id]) . '" class="fa fa-eye text-success mr-1"></a>
                        </td>
                    </tr>';
            }

            $output .= '</tbody></table>';
            echo $output;
        } else {
            echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
    }

    public function featuresdelete(Request $request)
    {
    $id = $request->id;

    // Update TblUniFeatures
    $uni = TblUniFeatures::find($id);
    if ($uni) {
        $uni->uni_status = 'N';
        $uni->save();
    }

    // Update each related table manually with its specific column name
    TblPathway::where('pw_uni_id', $id)->update(['pw_status' => 'N']);
    TblUndergraduate::where('ug_uni_id', $id)->update(['ug_status' => 'N']);
    TblPostgraduate::where('pg_uni_id', $id)->update(['pg_status' => 'N']);
    TblDeadline::where('dl_uni_id', $id)->update(['dl_status' => 'N']);
    TblApplicationProcessing::where('app_uni_id', $id)->update(['app_status' => 'N']);
    TblTaggingAgenttransfer::where('tag_uni_id', $id)->update(['tag_status' => 'N']);
    TblFeeScholarship::where('feeschlr_uni_id', $id)->update(['feeschlr_status' => 'N']);
    TblLanguageTest::where('engtst_uni_id', $id)->update(['engtst_status' => 'N']);
    TblPreSessional::where('presess_uni_id', $id)->update(['presess_status' => 'N']);
    TblCourse::where('crs_uni_id', $id)->update(['crs_status' => 'N']);
    TblContactDetail::where('cont_uni_id', $id)->update(['cont_status' => 'N']);
    TblAccommodation::where('acmo_uni_id', $id)->update(['acmo_status' => 'N']);
    TblAdditionalInfo::where('addinfo_uni_id', $id)->update(['addinfo_status' => 'N']);
    TblPathwayQuestion::where('pwqstn_uni_id', $id)->update(['pwqstn_status' => 'N']);
    TblInitialYearone::where('iy_uni_id', $id)->update(['iy_status' => 'N']);
    TblPMP::where('pmp_uni_id', $id)->update(['pmp_status' => 'N']);

    return response()->json([
        'status' => 200
    ]);
    }

    public function featuresedit(Request $request, $id)
    {
        $uni = TblUniFeatures::find($id);
        $pathway = TblPathway::where('pw_uni_id',$uni->id)->first();
        $ug = TblUndergraduate::where('ug_uni_id',$uni->id)->first();
        $pg = TblPostgraduate::where('pg_uni_id',$uni->id)->first();
        $university = TblUniversity::where('id',$uni->uni_main_camp)->first();
        $topup = TblTopup::where('topup_uni_id',$uni->id)->first();
        $foundation = TblFoundation::where('fd_uni_id',$uni->id)->first();
        $all_universities = TblUniversity::all();
        $ddl = TblDeadline::where('dl_uni_id',$uni->id)->first();
        $app = TblApplicationProcessing::where('app_uni_id',$uni->id)->first();
        $tag = TblTaggingAgenttransfer::where('tag_uni_id',$uni->id)->first();
        $fee = TblFeeScholarship::where('feeschlr_uni_id',$uni->id)->first();
        $selectedScholarshipId = $uni->uni_schlr_id;
        $schlr = TblScholarship::where('schlr_uni_id',$uni->id)->first();
        $lang = TblLanguageTest::where('engtst_uni_id',$uni->id)->first();
        $sess = TblPreSessional::where('presess_uni_id',$uni->id)->first();
        $crs = TblCourse::where('crs_uni_id',$uni->id)->first();
        $uni_crs = TblUniversityCourse::where('id',$uni->uni_crs_id)->first();
        $type = TblType::where('type_status','Y')->get();
        $contact = TblContactDetail::where('cont_uni_id',$uni->id)->first();
        $accomo = TblAccommodation::where('acmo_uni_id',$uni->id)->first();
        $info = TblAdditionalInfo::where('addinfo_uni_id',$uni->id)->first();
        $pthwyqstn = TblPathwayQuestion::where('pwqstn_uni_id',$uni->id)->first();
        $ini = TblInitialYearone::where('iy_uni_id',$uni->id)->first();
        $con = TblCountry::all();
        $courses = TblUniversityCourse::all();
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        $level = TblDegreeLevel::where('deglvl_status','Y')->get(); 
        $selectedIntakes = explode(',', $uni->uni_intake);
        $pmp = TblPMP::where('pmp_uni_id',$uni->id)->first();
        $selectedCampus = $uni->uni_branch_camp;
        $selectedCourseId  = $uni->uni_crs_id; 
        $moi = TblMoiAccept::where('moi_uni_id',$uni->id)->first();
        $deadlines = DB::table('tbl_intake_dealines')
        ->where('ddl_uni_id', $id)
        ->pluck('ddl_date', 'ddl_month')
        ->toArray();
        $selectedIntakesdeadlines = array_keys($deadlines); 
        $selectedCampus = explode(',', $uni->uni_branch_camp);
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        $city = TblCity::where('ct_status','Y')->get();
        $town = TblTown::where('town_status','Y')->get();  
        $universities = TblUniversity::where('uni_status','Y')->get(); 
        $schlr = TblScholarship::where('schlr_status','Y')->get(); 
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        $level = TblDegreeLevel::where('deglvl_status','Y')->get(); 
         $type = TblType::where('type_status','Y')->get();
        return view('unifeatures.edit',compact('country','state','city','town','universities','schlr','intake','level','type','selectedScholarshipId','schlr','selectedCampus','deadlines','selectedIntakesdeadlines','moi','selectedCourseId','selectedCampus','selectedIntakes','level','uni','intake','con','foundation','topup','courses','all_universities','university','uni_crs','pathway','ug','pg','ddl','app','tag','fee','lang','sess','crs','contact','accomo','info','pthwyqstn','ini','pmp'));
    }
    public function featuresshow(Request $request, $id)
    {
        $uni = TblUniFeatures::find($id);
        $pathway = TblPathway::where('pw_uni_id',$uni->id)->first();
        $university = TblUniversity::where('id',$uni->uni_main_camp)->first();
        $ug = TblUndergraduate::where('ug_uni_id',$uni->id)->first();
        $pg = TblPostgraduate::where('pg_uni_id',$uni->id)->first();
        $ddl = TblDeadline::where('dl_uni_id',$uni->id)->first();
        $app = TblApplicationProcessing::where('app_uni_id',$uni->id)->first();
        $tag = TblTaggingAgenttransfer::where('tag_uni_id',$uni->id)->first();
        $fee = TblFeeScholarship::where('feeschlr_uni_id',$uni->id)->first();
        $schlr = TblScholarship::where('schlr_uni_id',$uni->uni_main_camp)->first();
        $lang = TblLanguageTest::where('engtst_uni_id',$uni->id)->first();
        $sess = TblPreSessional::where('presess_uni_id',$uni->id)->first();
        $crs = TblCourse::where('crs_uni_id',$uni->id)->first();
        $uni_crs = TblUniversityCourse::where('id',$uni->uni_crs_id)->first();
        $contact = TblContactDetail::where('cont_uni_id',$uni->id)->first();
        $accomo = TblAccommodation::where('acmo_uni_id',$uni->id)->first();
        $info = TblAdditionalInfo::where('addinfo_uni_id',$uni->id)->first();
        $pthwyqstn = TblPathwayQuestion::where('pwqstn_uni_id',$uni->id)->first();
        $ini = TblInitialYearone::where('iy_uni_id',$uni->id)->first();
        $pmp = TblPMP::where('pmp_uni_id',$uni->id)->first();
        $con = TblCountry::where('id',$university->uni_con_id)->first();
       /*  $level = TblDegreeLevel::where('id',$university->uni_crs_deg_id)->first();  */
        $pmp = TblPMP::where('pmp_uni_id',$uni->id)->first();
        $level = $uni_crs ? TblDegreeLevel::find($uni_crs->crs_deglvl_id) : null;
        $moi = TblMoiAccept::where('moi_uni_id',$uni->id)->first();
        $deadline = TblIntakeDealine::where('ddl_uni_id',$uni->id)->get();
        $type = TblType::where('id',$uni_crs->crs_type_id)->first();
        return view('unifeatures.show',compact('type','schlr','deadline','moi','level','uni','con','uni_crs','university','pathway','ug','pg','ddl','app','tag','fee','lang','sess','crs','contact','accomo','info','pthwyqstn','ini','pmp'));
    }
    public function updatefeatures(Request $request)
    {
        $id = $request->unifeature_id;
        $uni_data = TblUniFeatures::find($id);
        $uni_data->uni_criteria=$request->uni_criteria;
        $uni_data->uni_jan_courses=$request->uni_jan_courses;
        $uni_data->uni_main_camp=$request->uni_main_camp;
        $uni_data->uni_rank=$request->uni_rank;
        $uni_data->uni_comp_exp=$request->uni_comp_exp;
        $uni_data->uni_pg_deg=$request->uni_pg_deg;
        $uni_data->uni_agent_portal=$request->uni_agent_portal;
        $uni_data->uni_crs_id=$request->crs_id;
        $uni_data->uni_schlr_id=$request->schlr_id;
        $uni_data->uni_crs_deg_id=$request->crs_deg;
        $uni_data->uni_intake = is_array($request->uni_intake) ? implode(',', $request->uni_intake) : $request->uni_intake;
        $uni_data->uni_branch_camp = is_array($request->uni_branch_camp) ? implode(',', $request->uni_branch_camp) : $request->uni_branch_camp;
        $uni_data->uni_status='Y';
        $uni_data->save();

        $lang_data = TblLanguageTest::firstOrNew(['engtst_uni_id' => $uni_data->id]);
        $lang_data->engtst_uni_id=$uni_data->id;
        $lang_data->engtst_type=$request->engtst_type;
        $lang_data->engtst_otherRadio=$request->otherRadio;
        $lang_data->engtst_pteRadio=$request->pteRadio;
        $lang_data->engtst_oxfordRadio=$request->oxfordRadio;
        $lang_data->engtst_langcertRadio=$request->langcertRadio;
        $lang_data->engtst_ieltsRadio=$request->ieltsRadio;
        $lang_data->engtst_otherTestName=$request->otherTestName;
        $lang_data->engtst_pteScoreInput=$request->pteScoreInput;
        $lang_data->engtst_ieltsBandsInput=$request->ieltsBandsInput;
        $lang_data->engtst_langcertScoreInput=$request->langcertScoreInput;
        $lang_data->engtst_oxfordScoreInput=$request->oxfordScoreInput;
        $lang_data->engtst_ielts = $request->has('ielts') ? 'Yes' : 'No';
        $lang_data->engtst_pte = $request->has('pte') ? 'Yes' : 'No';
        $lang_data->engtst_oxford = $request->has('oxford') ? 'Yes' : 'No';
        $lang_data->engtst_langcert = $request->has('langcert') ? 'Yes' : 'No';
        $lang_data->engtst_othertest = $request->has('othertest') ? 'Yes' : 'No';
        $lang_data->engtst_status='Y';
        $lang_data->save();

        $moi_data = TblMoiAccept::firstOrNew(['moi_uni_id' => $uni_data->id]);
        $moi_data->moi_uni_id=$uni_data->id;
        $moi_data->moi_type=$request->moi_type;
        $moi_data->moi_status='Y';
        $moi_data->save();

      $fee_data = TblFeeScholarship::firstOrNew(['feeschlr_uni_id' => $uni_data->id]);
    $fee_data->feeschlr_uni_id = $uni_data->id;
    $fee_data->feeschlr_ini_depst = $request->feeschlr_ini_depst;
    $fee_data->feeschlr_crs = $request->feeschlr_crs;
    $fee_data->feeschlr_finan_term = $request->feeschlr_finan_term;
    $fee_data->feeschlr_status = 'Y';
    $fee_data->save();


       if ($request->has('uni_intake_deadline')) {
    foreach ($request->uni_intake_deadline as $intake => $deadlineDate) {
        $ddl_data = TblIntakeDealine::firstOrNew([
            'ddl_uni_id' => $uni_data->id,
            'ddl_month' => $intake
        ]);
        $ddl_data->ddl_date = $deadlineDate; // e.g. "15/03"
        $ddl_data->ddl_status = 'Y';
        $ddl_data->save();
    }
}

        
        $redirect = url('unifeatureslist');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
    }
    public function fetchdegreescourse(Request $request)
    {
        $data['university_id'] = TblUniversityCourse::where("crs_uni_id",$request->uni_id)->get(["crs_deg", "id"]);
        return response()->json($data);
    }
    public function fetchuniversities(Request $request)
    {
        $data['uni'] = TblUniversity::where("uni_con_id",$request->con_id)->get(["uni_name", "id"]);
        return response()->json($data);
    }
    public function fetchuniversitiesmultiselected(Request $request)
    {
        $conIds = is_array($request->con_id) ? $request->con_id : [$request->con_id];

        // Debug - remove after testing
        // dd($conIds);

        $data['uni'] = TblUniversity::join('tbl_countries', 'tbl_universities.uni_con_id', '=', 'tbl_countries.id')
            ->whereIn('uni_con_id', $conIds)
            ->select(
                'tbl_universities.id',
                'tbl_universities.uni_name',
                'tbl_countries.con_name'
            )
            ->get();

        // Debug - remove after testing
        // dd($data['uni']);

        return response()->json($data);
    }

    public function fetchschloarships(Request $request)
    {
        $data['uni'] = TblScholarship::where("schlr_uni_id", $request->uni_main_camp)
            ->get(["schlr_name", "id", "schlr_type", "schlr_amount"]);
        return response()->json($data);
    }

    public function fetchcoursedd(Request $request)
    {
        $university_id = $request->university_id;
        $degree_level_id = $request->crs_deg;
        $degree_type_id = $request->crs_type;

        $courses = DB::table('tbl_university_courses')
            ->where('crs_uni_id', $university_id)
            ->where('crs_deglvl_id', $degree_level_id)
            ->where('crs_type_id', $degree_type_id)
            ->select('id', 'crs_name')
            ->get();

        return response()->json(['courses' => $courses]);
    }
    public function fetchcourseddstudent(Request $request)
    {
        $universityIds = is_array($request->university_id) ? $request->university_id : [$request->university_id];
        $degreeLevelId = $request->crs_deg;
        $courses = DB::table('tbl_university_courses')
            ->join('tbl_universities', 'tbl_university_courses.crs_uni_id', '=', 'tbl_universities.id')
            ->whereIn('crs_uni_id', $universityIds)
            ->where('crs_deglvl_id', $degreeLevelId)
            ->select('tbl_university_courses.id', 'tbl_university_courses.crs_name', 'tbl_universities.uni_name')
            ->get();
        return response()->json(['courses' => $courses]);
    }

   public function fetchscholarshipdd(Request $request)
{
    $university_id = $request->university_id;

    $scholarships = DB::table('tbl_scholarships')
        ->where('schlr_uni_id', $university_id)
        ->select('id', 'schlr_name', 'schlr_type', 'schlr_amount')
        ->get();

    return response()->json(['scholarships' => $scholarships]);
}

   public function getChartData()
    {
        $studentsData = TblCandidate::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                                    ->groupBy('date')
                                    ->orderBy('date', 'DESC')
                                    ->take(14)
                                    ->pluck('count', 'date');

        $leadsData = TblUniFeatures::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                                ->groupBy('date')
                                ->orderBy('date', 'DESC')
                                ->take(7)
                                ->pluck('count', 'date');

        $applicationsData = TblUniversity::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                                    ->groupBy('date')
                                    ->orderBy('date', 'DESC')
                                    ->take(7)
                                    ->pluck('count', 'date');

        return response()->json([
            'studentsData' => $studentsData,
            'leadsData' => $leadsData,
            'applicationsData' => $applicationsData,
        ]);
    }
    // Corrected Controller
   
    public function getCampuses($institute_id)
    {
        $institute = DB::table('tbl_universities')->where('id', $institute_id)->first();

        // Decode JSON stored in 'uni_branch_camp'
        $campuses = json_decode($institute->uni_branch_camp, true); 

        return response()->json($campuses);
    }
    public function fetchcomboinstitute()
    {
        $uni=TblUniversity::where('uni_status','=','Y')->get();
        return response($uni);   
    }
    public function fetchcombotype()
    {
        $type=TblType::where('type_status','=','Y')->get();
        return response($type);   
    }
    public function fetchcombolevel()
    {
        $level=TblDegreeLevel::where('deglvl_status','=','Y')->get();
        return response($level);   
    }
    public function fetchcombocourse()
    {
        $crs=TblUniversityCourse::where('crs_status','=','Y')->get();
        return response($crs);   
    }
}