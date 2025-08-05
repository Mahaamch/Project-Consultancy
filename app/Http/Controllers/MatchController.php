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
use App\Models\TblCandidate;
use App\Models\TblDegree;
use App\Models\TblGap;
use App\Models\TblSubGap;
use App\Models\TblSuperSubGap;
use App\Models\TblFee;
use App\Models\TblLanguageRequirement;
use App\Models\TblLanguageSubRequirment;
use App\Models\TblLanguageSuperSubRequirment;
use App\Models\TblUniFeatures;
use App\Models\TblLocation;
use App\Models\TblIntake;
use App\Models\TblGender;
use App\Models\TblMaritalStatus;
use App\Models\TblDegreeLevel;
use App\Models\TblType;
use Carbon\Carbon;
use DB;
class MatchController extends Controller
{
    public function matchindex()
    {
        $candidates = TblCandidate::all();
        $cand= TblCandidate::where('cand_status','=','Y')->get();
        $deg= TblDegree::where('deg_status','=','Y')->get();
        $gap= TblGap::where('gap_status','=','Y')->get();
        $lang= TblLanguageRequirement::where('lang_status','=','Y')->get();
        $branch= TblBranch::where('branch_status','=','Y')->get();
        $fee= TblFee::where('fee_status','=','Y')->get();
        $country = TblCountry::where('con_status','Y')->get();
        $gender = TblGender::where('gender_status','Y')->get();
        $marital = TblMaritalStatus::where('marital_status','Y')->get();
        $level = TblDegreeLevel::where('deglvl_status','Y')->get();
        $type = TblType::where('type_status','Y')->get();
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        return view('matches.index',compact('type','cand','marital','level','gender','intake','country','candidates','deg','gap','lang','branch','fee'));
    }
    public function fetchStudentData($id)
    {
        $cand = DB::table('tbl_candidates')->where('id', $id)->first();
        $deg = DB::table('tbl_degrees')->where('deg_cand_id', $id)->first();
        $level = TblDegreeLevel::where('id', $deg->deg_deglvl_apply_id)->value('deglvl_name');
        $lang = DB::table('tbl_language_requirements')->where('lang_cand_id', $id)->first();
        $fee = DB::table('tbl_fees')->where('fee_cand_id', $id)->first();
        $type = DB::table('tbl_types')->where('id', $deg->deg_type_id)->first();

        $country_names = DB::table('tbl_countries')
            ->whereIn('id', function ($query) use ($id) {
                $query->select('loc_con_id')
                    ->from('tbl_locations')
                    ->where('loc_cand_id', $id);
            })
            ->pluck('con_name')
            ->toArray();
        $country_name = count($country_names) > 0 ? implode(', ', $country_names) : 'Nill';

        $wrapStyle = 'display:flex; flex-wrap:wrap; margin: -10px;';
        $itemStyle = 'width:48%; background:#fff; border:1px solid #ddd; border-top:3px solid #00BFFF; margin:10px; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.05);';
        $headStyle = 'background:#f7f7f7; padding:8px 12px; font-weight:bold; border-bottom:1px solid #eee; font-size:14px;';
        $bodyStyle = 'padding:10px 15px;';
        $rowStyle = 'margin-bottom:6px;';
        $labelStyle = 'display:inline-block; width:40%; font-weight:600; color:#333;';
        $valueStyle = 'display:inline-block; width:58%; color:#555;';

        $html = '<div style="' . $wrapStyle . '">';

        // Candidate Information
        $html .= '<div style="' . $itemStyle . '">
            <div style="' . $headStyle . '"><i class="fas fa-user"></i> Candidate Info</div>
            <div style="' . $bodyStyle . '">
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Name:</span><span style="' . $valueStyle . '">' . ($cand->cand_name ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Gender:</span><span style="' . $valueStyle . '">' . ($cand->cand_gender ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Mobile:</span><span style="' . $valueStyle . '">' . ($cand->cand_mobile ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">DOB:</span><span style="' . $valueStyle . '">' . ($cand->cand_dob ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Age:</span><span style="' . $valueStyle . '">' . ($cand->cand_age ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Marital:</span><span style="' . $valueStyle . '">' . ($cand->cand_marital ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Dependents:</span><span style="' . $valueStyle . '">' . ($cand->cand_take_dep ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">National ID:</span><span style="' . $valueStyle . '">' . ($cand->cand_bform ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Email:</span><span style="' . $valueStyle . '">' . ($cand->cand_email ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Address:</span><span style="' . $valueStyle . '">' . ($cand->cand_address ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Passport:</span><span style="' . $valueStyle . '">' . ($cand->cand_passport ?? 'Nill') . '</span></div>
            </div>
        </div>';

        // Education Info
        $html .= '<div style="' . $itemStyle . '">
            <div style="' . $headStyle . '"><i class="fas fa-book"></i> Educational Info</div>
            <div style="' . $bodyStyle . '">
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Prev Degree:</span><span style="' . $valueStyle . '">' . ($deg->deg_previous ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Degree Name:</span><span style="' . $valueStyle . '">' . ($deg->deg_crs ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Institute:</span><span style="' . $valueStyle . '">' . ($deg->deg_institute ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Comp Year:</span><span style="' . $valueStyle . '">' . ($deg->deg_comp_year ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Marks/CGPA:</span><span style="' . $valueStyle . '">' . ($deg->deg_marks ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Gap:</span><span style="' . $valueStyle . '">' . ($deg->deg_gap ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Percentage:</span><span style="' . $valueStyle . '">' . ($deg->deg_pre_percentage ?? 'Nill') . '</span></div>
            </div>
        </div>';

        // Language Info
        $html .= '<div style="' . $itemStyle . '">
            <div style="' . $headStyle . '"><i class="fas fa-language"></i> Language Info</div>
            <div style="' . $bodyStyle . '">
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">IELTS:</span><span style="' . $valueStyle . '">' . ($lang->lang_ieltsRadio ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">IELTS Bands:</span><span style="' . $valueStyle . '">' . ($lang->lang_ieltsBandsInput ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">PTE:</span><span style="' . $valueStyle . '">' . ($lang->lang_pteRadio ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">PTE Score:</span><span style="' . $valueStyle . '">' . ($lang->lang_pteScoreInput ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Oxford:</span><span style="' . $valueStyle . '">' . ($lang->lang_oxfordRadio ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Oxford Score:</span><span style="' . $valueStyle . '">' . ($lang->lang_oxfordScoreInput ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Lang Cert:</span><span style="' . $valueStyle . '">' . ($lang->lang_langcertRadio ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Lang Cert Score:</span><span style="' . $valueStyle . '">' . ($lang->lang_langcertScoreInput ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Other:</span><span style="' . $valueStyle . '">' . ($lang->lang_otherRadio ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Other Test:</span><span style="' . $valueStyle . '">' . ($lang->lang_otherTestName ?? 'Nill') . '</span></div>
            </div>
        </div>';

        // General Info
        $html .= '<div style="' . $itemStyle . '">
            <div style="' . $headStyle . '"><i class="fas fa-map"></i> General Info</div>
            <div style="' . $bodyStyle . '">
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Fee Budget:</span><span style="' . $valueStyle . '">' . ($fee->fee_total ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Country:</span><span style="' . $valueStyle . '">' . ($country_name ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Intake:</span><span style="' . $valueStyle . '">' . ($deg->deg_intake ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Applied Degree Level:</span><span style="' . $valueStyle . '">' . ($level ?? 'Nill') . '</span></div>
                <div style="' . $rowStyle . '"><span style="' . $labelStyle . '">Degree Type:</span><span style="' . $valueStyle . '">' . ($type->type_name ?? 'Nill') . '</span></div>
            </div>
        </div>';

        $html .= '</div>'; // End wrap

        return response()->json(['html' => $html]);
    }
    public function fetchdegrees(Request $request)
    {
        $data['deg_id'] = TblDegree::where("deg_cand_id",$request->cand_id)->get(["deg_intake", "id"]);
        return response()->json($data);
    }
    public function fetchpercentage(Request $request)
    {
        $data['percent'] = TblDegree::where("deg_cand_id",$request->cand_id)->get(["deg_pre_percentage", "id"]);
        return response()->json($data);
    }
    public function fetchdegreeapplylevel(Request $request)
    {
        $degrees = TblDegree::where('deg_cand_id', $request->cand_id)->get();

        if ($degrees->isEmpty()) {
            return response()->json([
                'level' => [],
                'error' => 'No degrees found for this candidate.'
            ]);
        }

        $levelIds = $degrees->pluck('deg_deglvl_apply_id')->unique();
        $levels = TblDegreeLevel::whereIn('id', $levelIds)->get(['deglvl_name', 'id']);

        return response()->json(['level' => $levels]);
    }
    public function fetchdegreeapplyname(Request $request)
    {
        $data['deg_name_apply'] = TblDegree::where("deg_cand_id",$request->cand_id)->get(["deg_name_apply", "id"]);
        return response()->json($data);
    }
    public function fetchdegreetypes(Request $request)
    {
        $candidateId = $request->deg_type;

        // Pehle tbl_degree se type_id lo
        $degree = TblDegree::where('deg_cand_id', $candidateId)->first();

        if ($degree) {
            // Phir type_name fetch karo
            $type = TblType::where('id', $degree->deg_type_id)
                            ->get(['type_name', 'id']);

            return response()->json(['degree' => $type]);
        }

        return response()->json(['degree' => []]);
    }
    public function fetchcandcountry(Request $request)
    {
        $data['con_name'] = DB::table('tbl_locations')
            ->join('tbl_countries', 'tbl_countries.id', '=', 'tbl_locations.loc_con_id')
            ->where('tbl_locations.loc_cand_id', $request->cand_id)
            ->get([
                'tbl_locations.id',
                'tbl_locations.loc_con_id',
                'tbl_countries.con_name',
                'tbl_countries.id as country_id',
            ]);

        return response()->json($data);
    }
    public function fetchdeggap(Request $request)
    {
        $data['deg_id'] = TblDegree::where("deg_cand_id",$request->cand_id)->get(["deg_gap", "id"]);
        return response()->json($data);
    }
    public function fetchcandage(Request $request)
    {
        $data['ages'] = TblCandidate::where("id",$request->cand_id)->get(["cand_age", "id"]);
        return response()->json($data);
    }
    public function fetchfeedeposit(Request $request)
    {
        $data['fees'] = TblFee::where("fee_cand_id",$request->cand_id)->get(["fee_total", "id"]);
        return response()->json($data);
    }
    public function fetchdependents(Request $request)
    {
        $data['deps'] = TblCandidate::where("id",$request->cand_id)->get(["cand_take_dep", "id"]);
        return response()->json($data);
    }
    public function fetchagelimit(Request $request)
    {
        $data['lang_id'] = TblLanguageRequirement::where("lang_gap_id",$request->gap_id)->get(["lang_type", "id"]);
        return response()->json($data);
    }
    /* public function fetchallfeatureslist(Request $request)
    {
        $student_type = $request->student_type;
        if($student_type === 'regular')
        {
            $intake = $request->intake;
            $gap = $request->gap;
            $age = $request->age;
            $fee = $request->fee;
            $dep = $request->dep;
            $con = $request->con;
            $deg = $request->deg;
            $lvl = $request->lvl;
        }
        else
        {
            $intake = $request->inputintake;
            $gap = $request->inputstudygap;
            $age = $request->inputagelimit;
            $fee = $request->inputinitial_deposit;
            $dep = $request->inputdependents;
            $deg = $request->inputdeg_name;
            $lvl = $request->inputdegree;
            $con = $request->inputconname;
        }

        $features="";
        if($fee=='' && $intake!='' && $gap=='' && $age=='' && $dep=='' && $deg==''&& $lvl==''&& $con=='')
        {
            $features = DB::table('tbl_uni_features')
            ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
            ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
            ->where('tbl_uni_features.uni_status', '=', 'Y')
            ->where('tbl_uni_features.uni_intake', $intake)
            ->select(
                'tbl_uni_features.*',
                'tbl_uni_features.uni_intake',
                'tbl_uni_features.uni_main_camp',
                'tbl_uni_features.uni_pg_deg',
                'tbl_fee_scholarships.feeschlr_ini_depst',
                'tbl_pathways.pw_gap',
                'tbl_postgraduates.pg_gap',
                'tbl_undergraduates.ug_gap',
                'tbl_language_tests.engtst_ielts',
                'tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim',
                'tbl_pathway_questions.pwqstn_age_ify',
                'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                'tbl_language_tests.*'
            )
            ->get();
        }
        elseif($fee=='' && $intake=='' && $gap!='' && $age=='' && $dep=='' && $deg==''&& $lvl==''&& $con=='') 
        {
            $features = DB::table('tbl_uni_features')
            ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
            ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftjoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
            ->where('tbl_uni_features.uni_status', 'Y')
            ->where(function ($query) use ($gap) {
                $query->where('tbl_undergraduates.ug_gap', $gap)
                    ->orWhere('tbl_pathways.pw_gap', $gap)
                    ->orWhere('tbl_postgraduates.pg_gap', $gap);
            })
            ->select(
                'tbl_uni_features.uni_intake',
                'tbl_uni_features.uni_main_camp',
                'tbl_uni_features.uni_pg_deg',
                'tbl_fee_scholarships.feeschlr_ini_depst',
                'tbl_pathways.pw_gap',
                'tbl_postgraduates.pg_gap',
                'tbl_undergraduates.ug_gap',
                'tbl_language_tests.engtst_ielts',
                'tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim',
                'tbl_pathway_questions.pwqstn_age_ify',
                'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                'tbl_language_tests.*'
            )
            ->get();
        }

        elseif($fee=='' && $intake=='' && $gap=='' && $age!='' && $dep=='' && $deg==''&& $lvl==''&& $con=='') 
        {
            if($age >= 17) {
            $features = DB::table('tbl_uni_features')
                ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
                ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
                ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                ->leftjoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->leftjoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->leftjoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->leftjoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->leftjoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->leftjoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->leftjoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->leftjoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_uni_features.uni_status', 'Y')
                ->where(function ($query) use ($age) {
                    $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                        ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                        ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                })
                ->select(
                    'tbl_uni_features.uni_intake',
                    'tbl_uni_features.uni_main_camp',
                    'tbl_uni_features.uni_pg_deg',
                    'tbl_fee_scholarships.feeschlr_ini_depst',
                    'tbl_pathways.pw_gap',
                    'tbl_postgraduates.pg_gap',
                    'tbl_undergraduates.ug_gap',
                    'tbl_language_tests.engtst_ielts',
                    'tbl_initial_yearones.iy_age_lim',
                    'tbl_p_m_p_s.pmp_age_lim',
                    'tbl_pathway_questions.pwqstn_age_ify',
                    'uni.uni_name',
                    'country.con_name',
                    'crs_name.crs_name',
                    'crs_deg.crs_deg',
                    'tbl_language_tests.*'
                )
                ->get();
            }
        }

        elseif($fee=='' && $intake!='' && $gap!='' && $age=='' && $dep=='' && $deg==''&& $lvl==''&& $con=='') 
        {
            $features = DB::table('tbl_uni_features')
            ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
            ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
            ->where('tbl_uni_features.uni_status', 'Y')
            ->where('tbl_uni_features.uni_intake', $intake)
            ->where(function($q) use ($gap) {
                $q->where('tbl_undergraduates.ug_gap', $gap)
                ->orWhere('tbl_pathways.pw_gap', $gap)
                ->orWhere('tbl_postgraduates.pg_gap', $gap);
            })
            ->select(
                'tbl_uni_features.uni_intake', 
                'tbl_uni_features.uni_main_camp',
                'tbl_uni_features.uni_pg_deg',
                'tbl_fee_scholarships.feeschlr_ini_depst',
                'tbl_pathways.pw_gap',
                'tbl_postgraduates.pg_gap',
                'tbl_undergraduates.ug_gap',
                'tbl_language_tests.engtst_ielts',
                'tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim',
                'tbl_pathway_questions.pwqstn_age_ify',
                'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                'tbl_language_tests.*'
            )
            ->get();
        }

        elseif($fee=='' && $intake!='' && $gap=='' && $age!='' && $dep=='' && $deg==''&& $lvl==''&& $con=='')
        {
            if($age >= 17)
            {
            $features = DB::table('tbl_uni_features')
            ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
            ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftjoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
            ->leftjoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
            ->where('tbl_uni_features.uni_status', '=', 'Y')
            ->where('tbl_uni_features.uni_intake', $intake)
            ->where(function($query) use ($age) {
                $query->where('tbl_initial_yearones.iy_age_lim','<=', $age)
                    ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
                    ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age);
            })
            ->select(
                'tbl_uni_features.uni_intake',
                'tbl_uni_features.uni_main_camp',
                'tbl_uni_features.uni_pg_deg',
                'tbl_fee_scholarships.feeschlr_ini_depst',
                'tbl_pathways.pw_gap',
                'tbl_postgraduates.pg_gap',
                'tbl_undergraduates.ug_gap',
                'tbl_language_tests.engtst_ielts',
                'tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim',
                'tbl_pathway_questions.pwqstn_age_ify',
                'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                'tbl_language_tests.*'
            )
            ->get();
            }
        }

        elseif($fee != '' && $intake != '' && $gap == '' && $age == '' && $dep == '' && $deg == '' && $lvl == '' && $con == '')
        {
            $features = DB::table('tbl_uni_features')
                ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
                ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
                ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                ->where('tbl_uni_features.uni_intake', $intake)
                ->where('tbl_uni_features.uni_status', '=', 'Y')
                ->select(
                    'tbl_uni_features.uni_intake',
                    'tbl_uni_features.uni_main_camp',
                    'tbl_uni_features.uni_pg_deg',
                    'tbl_fee_scholarships.feeschlr_ini_depst',
                    'tbl_pathways.pw_gap',
                    'tbl_postgraduates.pg_gap',
                    'tbl_undergraduates.ug_gap',
                    'tbl_language_tests.engtst_ielts',
                    'tbl_initial_yearones.iy_age_lim',
                    'tbl_p_m_p_s.pmp_age_lim',
                    'tbl_pathway_questions.pwqstn_age_ify',
                    'uni.uni_name',
                    'country.con_name',
                    'crs_name.crs_name',
                    'crs_deg.crs_deg',
                    'tbl_language_tests.*'
                )
                ->get();
        }

        elseif ($fee == '' && $intake != '' && $gap == '' && $age == '' && $dep != '' && $deg == '' && $lvl == '' && $con == '') 
        {
            $features = DB::table('tbl_uni_features')
            ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
            ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
            ->where('tbl_uni_features.uni_status', 'Y')
            ->where('tbl_uni_features.uni_intake', $intake)
            ->where('tbl_uni_features.uni_pg_deg', $dep)
            ->select(
                'tbl_uni_features.uni_intake',
                'tbl_uni_features.uni_main_camp',
                'tbl_uni_features.uni_pg_deg',
                'tbl_fee_scholarships.feeschlr_ini_depst',
                'tbl_pathways.pw_gap',
                'tbl_postgraduates.pg_gap',
                'tbl_undergraduates.ug_gap',
                'tbl_language_tests.engtst_ielts',
                'tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim',
                'tbl_pathway_questions.pwqstn_age_ify',
                'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                'tbl_language_tests.*'
            )
            ->get();
        }

        elseif ($fee == '' && $intake == '' && $gap != '' && $age != '' && $dep == '' && $deg == '' && $lvl == '' && $con == '') 
        {
            if ($age >= 17) {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
                    ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
                    ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_uni_features.uni_status', 'Y')
                    
                    ->where(function ($query) use ($age) {
                        $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                            ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                            ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                    })

                    ->where(function ($query) use ($gap) {
                        $query->where('tbl_undergraduates.ug_gap', $gap)
                            ->orWhere('tbl_pathways.pw_gap', $gap)
                            ->orWhere('tbl_postgraduates.pg_gap', $gap);
                    })

                    ->select(
                        'tbl_uni_features.uni_intake',
                        'tbl_uni_features.uni_main_camp',
                        'tbl_uni_features.uni_pg_deg',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_pathways.pw_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_undergraduates.ug_gap',
                        'tbl_language_tests.engtst_ielts',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'uni.uni_name',
                        'country.con_name',
                        'crs_name.crs_name',
                        'crs_deg.crs_deg',
                        'tbl_language_tests.*'
                    )
                    ->get();
            }
        }

        elseif ($fee != '' && $intake == '' && $gap != '' && $age == '' && $dep == '' && $deg == '' && $lvl == '' && $con == '') 
        {
            $features = DB::table('tbl_uni_features')
                ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
                ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
                ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_uni_features.uni_status', '=', 'Y')
                ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                ->where(function($query) use ($gap) {
                    $query->where('tbl_undergraduates.ug_gap', $gap)
                            ->orWhere('tbl_pathways.pw_gap', $gap)
                            ->orWhere('tbl_postgraduates.pg_gap', $gap);
                })
                ->select(
                    'tbl_uni_features.uni_intake', 
                    'tbl_uni_features.uni_main_camp',
                    'tbl_uni_features.uni_pg_deg',
                    'tbl_fee_scholarships.feeschlr_ini_depst',
                    'tbl_pathways.pw_gap',
                    'tbl_postgraduates.pg_gap', 
                    'tbl_undergraduates.ug_gap',
                    'tbl_language_tests.engtst_ielts', 
                    'tbl_initial_yearones.iy_age_lim',
                    'tbl_p_m_p_s.pmp_age_lim',
                    'tbl_pathway_questions.pwqstn_age_ify',
                    'uni.uni_name',
                    'country.con_name',
                    'crs_name.crs_name',
                    'crs_deg.crs_deg',
                    'tbl_language_tests.*'
                )
                ->get();  
        }

        elseif($fee == '' && $intake == '' && $gap != '' && $age == '' && $dep != '' && $deg == '' && $lvl == '' && $con == '')
        {
            $features = DB::table('tbl_uni_features')
                ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
                ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
                ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_uni_features.uni_status', '=', 'Y')
                ->where('tbl_uni_features.uni_pg_deg', $dep)
                ->where(function($query) use ($gap) {
                    $query->where('tbl_undergraduates.ug_gap', $gap)
                            ->orWhere('tbl_pathways.pw_gap', $gap)
                            ->orWhere('tbl_postgraduates.pg_gap', $gap);
                })
                ->select(
                    'tbl_uni_features.uni_intake', 
                    'tbl_uni_features.uni_main_camp',
                    'tbl_uni_features.uni_pg_deg',
                    'tbl_fee_scholarships.feeschlr_ini_depst',
                    'tbl_pathways.pw_gap',
                    'tbl_postgraduates.pg_gap',
                    'tbl_undergraduates.ug_gap',
                    'tbl_language_tests.engtst_ielts',
                    'tbl_initial_yearones.iy_age_lim',
                    'tbl_p_m_p_s.pmp_age_lim',
                    'tbl_pathway_questions.pwqstn_age_ify',
                    'uni.uni_name',
                    'country.con_name',
                    'crs_name.crs_name',
                    'crs_deg.crs_deg',
                    'tbl_language_tests.*'
                )
                ->get();
        }

        elseif($fee != '' && $intake == '' && $gap == '' && $age != '' && $dep == '' && $deg == '' && $lvl == '' && $con == '') 
        {
            if($age >= 17)
            {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
                    ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
                    ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                    ->where(function($query) use ($age) {
                        $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                                ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                                ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                    })
                    ->where('tbl_uni_features.uni_status', 'Y')
                    ->select(
                        'tbl_uni_features.uni_intake', 
                        'tbl_uni_features.uni_main_camp',
                        'tbl_uni_features.uni_pg_deg',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_pathways.pw_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_undergraduates.ug_gap',
                        'tbl_language_tests.engtst_ielts',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'uni.uni_name',
                        'country.con_name',
                        'crs_name.crs_name',
                        'crs_deg.crs_deg',
                        'tbl_language_tests.*'
                    )
                    ->get();
            }
        }

        elseif($fee == '' && $intake == '' && $gap == '' && $age != '' && $dep != '' && $deg == '' && $lvl == '' && $con == '')
        {
            if($age >= 17)
            {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
                    ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
                    ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_uni_features.uni_status', 'Y')
                    ->where(function($query) use ($age) {
                        $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                                ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                                ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                    })
                    ->where('tbl_uni_features.uni_pg_deg', $dep)
                    ->select(
                        'tbl_uni_features.uni_intake', 
                        'tbl_uni_features.uni_main_camp',
                        'tbl_uni_features.uni_pg_deg',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_pathways.pw_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_undergraduates.ug_gap',
                        'tbl_language_tests.engtst_ielts',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'uni.uni_name',
                        'country.con_name',
                        'crs_name.crs_name',
                        'crs_deg.crs_deg',
                        'tbl_language_tests.*'
                    )
                    ->get();
            }
        }

        elseif($fee != '' && $intake == '' && $gap == '' && $age == '' && $dep != '' && $deg == '' && $lvl == '' && $con == '')
        {
            $features = DB::table('tbl_uni_features')
                ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
                ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
                ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                ->where('tbl_uni_features.uni_pg_deg', $dep)
                ->where('tbl_uni_features.uni_status', 'Y')
                ->select(
                    'tbl_uni_features.uni_intake', 
                    'tbl_uni_features.uni_main_camp',
                    'tbl_uni_features.uni_pg_deg',
                    'tbl_fee_scholarships.feeschlr_ini_depst',
                    'tbl_pathways.pw_gap',
                    'tbl_postgraduates.pg_gap',
                    'tbl_undergraduates.ug_gap',
                    'tbl_language_tests.engtst_ielts',
                    'tbl_initial_yearones.iy_age_lim',
                    'tbl_p_m_p_s.pmp_age_lim',
                    'tbl_pathway_questions.pwqstn_age_ify',
                    'uni.uni_name',
                    'country.con_name',
                    'crs_name.crs_name',
                    'crs_deg.crs_deg',
                    'tbl_language_tests.*'
                )
                ->get();
        }

        //3rd
        elseif($fee=='' && $intake!='' && $gap!='' && $age!='' && $dep=='' && $deg==''&& $lvl==''&& $con=='')
        {
            if ($age >= 17) 
            {
                $features = DB::table('tbl_uni_features')
                ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
                ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
                ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_uni_features.uni_status', '=', 'Y')
                ->where('tbl_uni_features.uni_intake', $intake)
                ->where(function($query) use ($age) {
                    $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                        ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                        ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                })
                ->where(function($query) use ($gap) {
                    $query->where('tbl_undergraduates.ug_gap', $gap)
                        ->orWhere('tbl_pathways.pw_gap', $gap)
                        ->orWhere('tbl_postgraduates.pg_gap', $gap);
                })
                ->select(
                    'tbl_uni_features.uni_intake',
                    'tbl_uni_features.uni_main_camp',
                    'tbl_uni_features.uni_pg_deg',
                    'tbl_fee_scholarships.feeschlr_ini_depst',
                    'tbl_pathways.pw_gap',
                    'tbl_postgraduates.pg_gap',
                    'tbl_undergraduates.ug_gap',
                    'tbl_language_tests.engtst_ielts',
                    'tbl_initial_yearones.iy_age_lim',
                    'tbl_p_m_p_s.pmp_age_lim',
                    'tbl_pathway_questions.pwqstn_age_ify',
                    'uni.uni_name',
                    'country.con_name',
                    'crs_name.crs_name',
                    'crs_deg.crs_deg',
                    'tbl_language_tests.*'
                )
                ->get();
            }

        }
        elseif($fee!='' && $intake!='' && $gap!='' && $age=='' && $dep=='' && $deg==''&& $lvl==''&& $con=='')
        {
            $features = DB::table('tbl_uni_features')
            ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
            ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
            ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
            ->where('tbl_uni_features.uni_intake', $intake)
            ->where(function($query) use ($gap) {
                $query->where('tbl_undergraduates.ug_gap', $gap)
                    ->orWhere('tbl_pathways.pw_gap', $gap)
                    ->orWhere('tbl_postgraduates.pg_gap', $gap);
            })
            ->where('tbl_uni_features.uni_status', '=', 'Y')
            ->select(
                'tbl_uni_features.uni_intake',
                'tbl_uni_features.uni_main_camp',
                'tbl_uni_features.uni_pg_deg',
                'tbl_fee_scholarships.feeschlr_ini_depst',
                'tbl_pathways.pw_gap',
                'tbl_postgraduates.pg_gap',
                'tbl_undergraduates.ug_gap',
                'tbl_language_tests.engtst_ielts',
                'tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim',
                'tbl_pathway_questions.pwqstn_age_ify',
                'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                
                'tbl_language_tests.*'
            )
            ->get();

        }
        elseif($fee=='' && $intake!='' && $gap!='' && $age=='' && $dep!='' && $deg==''&& $lvl==''&& $con=='')
        {
            $features = DB::table('tbl_uni_features')
            ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
            ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
            ->where('tbl_uni_features.uni_intake', $intake)
            ->where(function($query) use ($gap) {
                $query->where('tbl_undergraduates.ug_gap', $gap)
                    ->orWhere('tbl_pathways.pw_gap', $gap)
                    ->orWhere('tbl_postgraduates.pg_gap', $gap);
            })
            ->where('tbl_uni_features.uni_pg_deg', $dep)
            ->where('tbl_uni_features.uni_status', '=', 'Y')
            ->select(
                'tbl_uni_features.uni_intake',
                'tbl_uni_features.uni_main_camp',
                'tbl_uni_features.uni_pg_deg',
                'tbl_fee_scholarships.feeschlr_ini_depst',
                'tbl_pathways.pw_gap',
                'tbl_postgraduates.pg_gap',
                'tbl_undergraduates.ug_gap',
                'tbl_language_tests.engtst_ielts',
                'tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim',
                'tbl_pathway_questions.pwqstn_age_ify',
                'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                
                'tbl_language_tests.*'
            )
            ->get(); 
        }
        //-------
        elseif($fee != '' && $intake == '' && $gap != '' && $age != '' && $dep == '' && $deg == '' && $lvl == '' && $con == '') 
        {
            if ($age >= 17) {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                    ->where(function($query) use ($age) {
                        $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                                ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                                ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                    })
                    ->where(function($query) use ($gap) {
                        $query->where('tbl_undergraduates.ug_gap', $gap)
                                ->orWhere('tbl_pathways.pw_gap', $gap)
                                ->orWhere('tbl_postgraduates.pg_gap', $gap);
                    })
                    ->where('tbl_uni_features.uni_status', 'Y')
                    ->select(
                        'tbl_uni_features.uni_intake', 
                        'tbl_uni_features.uni_main_camp',
                        'tbl_uni_features.uni_pg_deg',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_pathways.pw_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_undergraduates.ug_gap',
                        'tbl_language_tests.engtst_ielts',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                        
                        'tbl_language_tests.*'
                    )
                    ->get();
            }
        } 
        elseif($fee == '' && $intake == '' && $gap != '' && $age != '' && $dep != '' && $deg == '' && $lvl == '' && $con == '') 
        {
            if ($age >= 17) {
            $features = DB::table('tbl_uni_features')
                ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_uni_features.uni_pg_deg', $dep)
                ->where(function($query) use ($age) {
                    $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                        ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                        ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                })
                ->where(function($query) use ($gap) {
                    $query->where('tbl_undergraduates.ug_gap', $gap)
                        ->orWhere('tbl_pathways.pw_gap', $gap)
                        ->orWhere('tbl_postgraduates.pg_gap', $gap);
                })
                ->where('tbl_uni_features.uni_status', 'Y')
                ->select(
                    'tbl_uni_features.uni_intake', 
                    'tbl_uni_features.uni_main_camp',
                    'tbl_uni_features.uni_pg_deg',
                    'tbl_fee_scholarships.feeschlr_ini_depst',
                    'tbl_pathways.pw_gap',
                    'tbl_postgraduates.pg_gap',
                    'tbl_undergraduates.ug_gap',
                    'tbl_language_tests.engtst_ielts',
                    'tbl_initial_yearones.iy_age_lim',
                    'tbl_p_m_p_s.pmp_age_lim',
                    'tbl_pathway_questions.pwqstn_age_ify',
                    'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                    
                    'tbl_language_tests.*'
                )
                ->get();
            }
        }

        //-----------
        elseif($fee != '' && $intake != '' && $gap == '' && $age == '' && $dep != '' && $deg == '' && $lvl == '' && $con == '')
        {
            $features = DB::table('tbl_uni_features')
                ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                ->where('tbl_uni_features.uni_intake', $intake)
                ->where('tbl_uni_features.uni_pg_deg', $dep)
                ->where('tbl_uni_features.uni_status', '=', 'Y')
                ->select(
                    'tbl_uni_features.uni_intake',
                    'tbl_uni_features.uni_main_camp',
                    'tbl_uni_features.uni_pg_deg',
                    'tbl_fee_scholarships.feeschlr_ini_depst',
                    'tbl_pathways.pw_gap',
                    'tbl_postgraduates.pg_gap',
                    'tbl_undergraduates.ug_gap',
                    'tbl_language_tests.engtst_ielts',
                    'tbl_initial_yearones.iy_age_lim',
                    'tbl_p_m_p_s.pmp_age_lim',
                    'tbl_pathway_questions.pwqstn_age_ify',
                    'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                    
                    'tbl_language_tests.*'
                )
                ->get();
        }

        elseif($fee == '' && $intake != '' && $gap == '' && $age != '' && $dep != '' && $deg == '' && $lvl == '' && $con == '')
        {
            if ($age >= 17)
            {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_uni_features.uni_status', '=', 'Y')
                    ->where('tbl_uni_features.uni_intake', $intake)
                    ->where(function($query) use ($age) {
                        $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                                ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                                ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                    })
                    ->where('tbl_uni_features.uni_pg_deg', $dep)
                    ->select(
                        'tbl_uni_features.uni_intake',
                        'tbl_uni_features.uni_main_camp',
                        'tbl_uni_features.uni_pg_deg',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_pathways.pw_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_undergraduates.ug_gap',
                        'tbl_language_tests.engtst_ielts',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                        
                        'tbl_language_tests.*'
                    )
                    ->get();
            }
        }

        elseif($fee != '' && $intake != '' && $gap == '' && $age != '' && $dep == '' && $deg == '' && $lvl == '' && $con == '')
        {
            if ($age >= 17)
            {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                    ->where(function($query) use ($age) {
                        $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                                ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                                ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                    })
                    ->where('tbl_uni_features.uni_intake', $intake)
                    ->where('tbl_uni_features.uni_status', '=', 'Y')
                    ->select(
                        'tbl_uni_features.uni_intake',
                        'tbl_uni_features.uni_main_camp',
                        'tbl_uni_features.uni_pg_deg',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_pathways.pw_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_undergraduates.ug_gap',
                        'tbl_language_tests.engtst_ielts',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                        
                        'tbl_language_tests.*'
                    )
                    ->get();
            }
        }

        
        elseif($fee != '' && $intake == '' && $gap != '' && $age == '' && $dep != '' && $deg == '' && $lvl == '' && $con == '') 
        {
            $features = DB::table('tbl_uni_features')
                ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                ->where(function($query) use ($gap) {
                    $query->where('tbl_undergraduates.ug_gap', $gap)
                            ->orWhere('tbl_pathways.pw_gap', $gap)
                            ->orWhere('tbl_postgraduates.pg_gap', $gap);
                })
                ->where(function($query) use ($age) {
                    $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                            ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                            ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                })
                ->where('tbl_uni_features.uni_status', '=', 'Y')
                ->select(
                    'tbl_uni_features.uni_intake', 
                    'tbl_uni_features.uni_main_camp',
                    'tbl_uni_features.uni_pg_deg',
                    'tbl_fee_scholarships.feeschlr_ini_depst',
                    'tbl_pathways.pw_gap',
                    'tbl_postgraduates.pg_gap',
                    'tbl_undergraduates.ug_gap',
                    'tbl_language_tests.engtst_ielts',
                    'tbl_initial_yearones.iy_age_lim',
                    'tbl_p_m_p_s.pmp_age_lim',
                    'tbl_pathway_questions.pwqstn_age_ify',
                    'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                    
                    'tbl_language_tests.*'
                )
                ->get();
        }

        elseif($fee != '' && $intake == '' && $gap == '' && $age != '' && $dep != '' && $deg == '' && $lvl == '' && $con == '') 
        {
            if ($age >= 17) 
            {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                    ->where('tbl_uni_features.uni_pg_deg', $dep)
                    ->where(function($query) use ($age) {
                        $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                                ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                                ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                    })
                    ->where('tbl_uni_features.uni_status', '=', 'Y')
                    ->select(
                        'tbl_uni_features.uni_intake', 
                        'tbl_uni_features.uni_main_camp',
                        'tbl_uni_features.uni_pg_deg',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_pathways.pw_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_undergraduates.ug_gap',
                        'tbl_language_tests.engtst_ielts',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                        
                        'tbl_language_tests.*'
                    )
                    ->get();
            }
        }

        //4th
        elseif ($fee != '' && $intake != '' && $gap != '' && $age != '' && $dep == '' && $deg == '' && $lvl == '' && $con == '') 
        {
            if ($age >= 17) {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                    ->where(function ($query) use ($age) {
                        $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                            ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                            ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                    })
                    ->where('tbl_uni_features.uni_intake', $intake)
                    ->where(function ($query) use ($gap) {
                        $query->where('tbl_undergraduates.ug_gap', $gap)
                            ->orWhere('tbl_pathways.pw_gap', $gap)
                            ->orWhere('tbl_postgraduates.pg_gap', $gap);
                    })
                    ->where('tbl_uni_features.uni_status', 'Y')
                    ->select(
                        'tbl_uni_features.*',
                        'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                        
                        'tbl_undergraduates.ug_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_pathways.pw_gap',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'tbl_language_tests.engtst_ielts'
                    )
                    ->get();
            }
        }


        elseif ($fee != '' && $intake != '' && $gap != '' && $age == '' && $dep != '' && $deg == '' && $lvl == '' && $con == '') 
        {
            $features = DB::table('tbl_uni_features')
            ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
            ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
            ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
            ->where('tbl_uni_features.uni_intake', $intake)
            ->where(function ($query) use ($gap) {
                $query->where('tbl_undergraduates.ug_gap', $gap)
                    ->orWhere('tbl_pathways.pw_gap', $gap)
                    ->orWhere('tbl_postgraduates.pg_gap', $gap);
            })
            ->where('tbl_uni_features.uni_status', 'Y')
            ->select(
                'tbl_uni_features.*',
                'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                
                'tbl_undergraduates.ug_gap',
                'tbl_postgraduates.pg_gap',
                'tbl_pathways.pw_gap',
                'tbl_fee_scholarships.feeschlr_ini_depst',
                'tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim',
                'tbl_pathway_questions.pwqstn_age_ify',
                'tbl_language_tests.engtst_ielts',
            )
            ->get();
        }

        elseif ($fee != '' && $intake == '' && $gap != '' && $age != '' && $dep != '' && $deg == '' && $lvl == '' && $con == '') 
        {
            if ($age >= 17) {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                    ->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                    ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                    ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age)
                    ->where(function ($query) use ($gap) {
                        $query->where('tbl_undergraduates.ug_gap', $gap)
                            ->orWhere('tbl_pathways.pw_gap', $gap)
                            ->orWhere('tbl_postgraduates.pg_gap', $gap);
                    })
                    ->where('tbl_uni_features.uni_pg_deg', $dep)
                    ->where('tbl_uni_features.uni_status', 'Y')
                    ->select(
                        'tbl_uni_features.*',
                        'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                        
                        'tbl_undergraduates.ug_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_pathways.pw_gap',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'tbl_language_tests.engtst_ielts',
                    )
                    ->get();
            }
        }

        //5th
        elseif($fee != '' && $intake != '' && $gap != '' && $age != '' && $dep != '' && $deg == '' && $lvl == '' && $con == '')
        {
            if($age >= 17)
            {
                $features = DB::table('tbl_uni_features')
                    ->leftJoin('tbl_universities as uni', 'uni.id', '=', 'tbl_uni_features.uni_main_camp')
                    ->leftJoin('tbl_countries as country', 'country.id', '=', 'uni.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deg', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
                    ->leftJoin('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                    ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                    ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
                    ->where('tbl_uni_features.uni_intake', $intake)
                    ->where('tbl_uni_features.uni_pg_deg', $dep)
                    ->where('tbl_uni_features.uni_status', '=', 'Y')
                    ->where(function($query) use ($age) {
                        $query->where('tbl_initial_yearones.iy_age_lim', '<=', $age)
                            ->orWhere('tbl_p_m_p_s.pmp_age_lim', '<=', $age)
                            ->orWhere('tbl_pathway_questions.pwqstn_age_ify', '<=', $age);
                    })
                    ->where(function($query) use ($gap) {
                        $query->where('tbl_undergraduates.ug_gap', $gap)
                            ->orWhere('tbl_pathways.pw_gap', $gap)
                            ->orWhere('tbl_postgraduates.pg_gap', $gap);
                    })
                    ->select(
                        'tbl_uni_features.uni_intake',
                        'tbl_uni_features.uni_main_camp',
                        'tbl_uni_features.uni_pg_deg',
                        'tbl_fee_scholarships.feeschlr_ini_depst',
                        'tbl_pathways.pw_gap',
                        'tbl_postgraduates.pg_gap',
                        'tbl_undergraduates.ug_gap',
                        'tbl_language_tests.engtst_ielts',
                        'tbl_initial_yearones.iy_age_lim',
                        'tbl_p_m_p_s.pmp_age_lim',
                        'tbl_pathway_questions.pwqstn_age_ify',
                        'uni.uni_name',
                'country.con_name',
                'crs_name.crs_name',
                'crs_deg.crs_deg',
                        
                        'tbl_language_tests.*'
                    )
                    ->get();
            }
        }

        $output='';
        if($features)
        {
            $output .='<table id="fetch-features" class="display table-bordered table-sm  " style="width:100%">
            <thead>
            <tr>
                <th>Sr#</th>
                <th>Intake You offer</th>
                <th>University</th>
                <th>Fee</th>
                <th>Age Limit IY1</th>
                <th>Age Limit PW</th>
                <th>Age Limit PMP</th>
                <th>Initial Deposit</th>
                <th>Dependents</th>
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
                <td>'.$featuresdata->uni_intake.'</td>
                <td>'.$featuresdata->uni_name.'</td>
                <td>'.$featuresdata->feeschlr_ini_depst.'</td>
                <td>'.$featuresdata->iy_age_lim.'</td>
                <td>'.$featuresdata->pwqstn_age_ify.'</td>
                <td>'.$featuresdata->pmp_age_lim.'</td>
                <td>'.$featuresdata->feeschlr_ini_depst.'</td>
                <td>'.$featuresdata->uni_pg_deg.'</td>
                    <td>';
                $output .= '<a href="'.route('unifeatures.show', ['id' => $featuresdata->id]).'" class="fa fa-eye text-success mr-1"></a>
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
    }  */
    public function fetchcandidateTests(Request $request)
    {
        
        $cand_id = $request->cand_id;

        $record = DB::table('tbl_language_requirements')
            ->where('lang_cand_id', $cand_id)
            ->first();

        if (!$record) {
            return response()->json(['tests' => []]);
        }

        $tests = [];

        if ($record->lang_ieltsBandsInput) {
            $tests[] = ['key' => 'IELTS', 'label' => 'IELTS (Band)', 'score' => $record->lang_ieltsBandsInput];
        }

        if ($record->lang_pteScoreInput) {
            $tests[] = ['key' => 'PTE', 'label' => 'PTE (Score)', 'score' => $record->lang_pteScoreInput];
        }

        if ($record->lang_oxfordScoreInput) {
            $tests[] = ['key' => 'Oxford', 'label' => 'Oxford (Score)', 'score' => $record->lang_oxfordScoreInput];
        }

        if ($record->lang_langcertScoreInput) {
            $tests[] = ['key' => 'Language Cert', 'label' => 'Language Cert (Score)', 'score' => $record->lang_langcertScoreInput];
        }

        // ✅ Add Other Test only if name is present
        if (!empty($record->lang_otherTestName)) {
            $tests[] = [
                'key' => 'Other',
                'label' => 'Other Test Name',
                'custom_name' => $record->lang_otherTestName
            ];
        }

        return response()->json(['tests' => $tests]);
    }
    public function fetchallfeatureslist(Request $request)
    {
        $allValues = is_array($request->test) ? $request->test : [$request->test]; // Handle both array or string
        if (
            !$request->filled('intake') &&
            !$request->filled('fee') &&
            !$request->filled('age') &&
            !$request->filled('gap') &&
            !$request->filled('dep') &&
            !$request->filled('deg') &&
            !$request->filled('lvl') &&
            !$request->filled('con') &&
            !$request->filled('percent') &&
            !$request->filled('type') &&
            empty(array_filter($allValues)) &&
            !$request->filled('ielts_score') &&
            !$request->filled('pte_score') &&
            !$request->filled('oxford_score') &&
            !$request->filled('langcert_score') &&
            !$request->filled('inputagelimit') &&
            !$request->filled('inputstudygap') &&
            !$request->filled('inputintake') &&
            !$request->filled('inputdeg_name') &&
            !$request->filled('inputdegree') &&
            !$request->filled('inputconname') &&
            !$request->filled('inputinitial_deposit') &&
            !$request->filled('inputdependents') &&
            !$request->filled('inputpercent') &&
            !$request->filled('inputtype')
        ) {
            return response()->json(['html' => '<h4 class="text-center text-secondary my-5">Please apply at least one filter to view results.</h4>']);
        }

        $query = DB::table('tbl_uni_features')
            ->leftJoin('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
            ->leftJoin('tbl_countries', 'tbl_countries.id', '=', 'tbl_universities.uni_con_id')
            ->leftJoin('tbl_university_courses as crs_deg', 'crs_deg.crs_deglvl_id', '=', 'tbl_uni_features.uni_crs_deg_id')
            ->leftJoin('tbl_university_courses as crs_name', 'crs_name.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftJoin('tbl_degree_levels', 'tbl_degree_levels.id', '=', 'crs_deg.crs_deglvl_id')
            ->leftJoin('tbl_university_courses', 'tbl_university_courses.id', '=', 'tbl_uni_features.uni_crs_id')
            ->leftJoin('tbl_types', 'tbl_types.id', '=', 'tbl_university_courses.crs_type_id')
            ->leftJoin('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
            ->leftJoin('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
            ->where('tbl_uni_features.uni_status', 'Y')
            ->groupBy('tbl_uni_features.id')
            ->select(
                'tbl_uni_features.*',
                'tbl_universities.uni_name',
                'tbl_types.type_name',
                'tbl_universities.uni_con_id',
                'tbl_countries.con_name as country_name',
                'crs_name.crs_name as course_name',
                'tbl_degree_levels.deglvl_name as degree_level_name',
                'tbl_fee_scholarships.feeschlr_crs',
                'tbl_universities.uni_pg_deg',
                'tbl_language_tests.engtst_ieltsBandsInput',
                'tbl_language_tests.engtst_pteScoreInput',
                'tbl_language_tests.engtst_oxfordScoreInput',
                'tbl_language_tests.engtst_langcertScoreInput',
            );

        // Filters
        if ($request->filled('intake')) {
            $query->where(function ($q) use ($request) {
                $q->where('tbl_uni_features.uni_intake', 'LIKE', $request->intake)
                ->orWhere('tbl_uni_features.uni_intake', 'LIKE', $request->intake . ',%')
                ->orWhere('tbl_uni_features.uni_intake', 'LIKE', '%,' . $request->intake . ',%')
                ->orWhere('tbl_uni_features.uni_intake', 'LIKE', '%,' . $request->intake);
            });
        }


        if ($request->filled('fee')) {
            $query->where('tbl_fee_scholarships.feeschlr_crs', '<=', $request->fee);
        }

        if ($request->filled('gap')) {
            $query->where('tbl_uni_features.uni_comp_exp', '<=', $request->gap);
        }
        if ($request->type) {
            $query->where('tbl_university_courses.crs_type_id',$request->type);
        }

        if ($request->filled('deg')) {
            $query->where('crs_name.crs_name', $request->deg);
        }

        if ($request->filled('lvl')) {
            $query->where('tbl_degree_levels.id', $request->lvl);
        }

        if ($request->filled('percent')) {
            $query->where('tbl_uni_features.uni_criteria', '<=', $request->percent);
        }

        if ($request->con) {
            $query->where('tbl_universities.uni_con_id', $request->con);
        }

        if ($request->filled('inputstudygap')) {
            $query->where('tbl_uni_features.uni_comp_exp', '<=', $request->inputstudygap);
               
        }

        if ($request->filled('inputintake')) {
            $query->where(function ($q) use ($request) {
                $q->where('tbl_uni_features.uni_intake', 'LIKE', $request->inputintake)
                ->orWhere('tbl_uni_features.uni_intake', 'LIKE', $request->inputintake . ',%')
                ->orWhere('tbl_uni_features.uni_intake', 'LIKE', '%,' . $request->inputintake . ',%')
                ->orWhere('tbl_uni_features.uni_intake', 'LIKE', '%,' . $request->inputintake);
            });
        }


        if ($request->filled('inputpercent')) {
            $query->where('tbl_uni_features.uni_criteria', '<=', $request->inputpercent);
        }

        if ($request->filled('inputdeg_name')) {
            $query->where('crs_name.crs_name', $request->inputdeg_name);
        }

        if ($request->filled('inputdegree')) {
            $query->where('tbl_uni_features.uni_crs_deg_id', $request->inputdegree);
        }
        if ($request->inputtype) {
            $query->where('tbl_types.id', $request->inputtype);
        }
        if ($request->filled('inputconname')) {
            $inputCon = is_array($request->inputconname) ? $request->inputconname : [$request->inputconname];
            $query->whereIn('tbl_universities.uni_con_id', $inputCon);
        }


        if ($request->filled('inputinitial_deposit')) {
            $query->where('tbl_fee_scholarships.feeschlr_crs', '<=', $request->inputinitial_deposit);
        }

        if ($request->filled('ielts_score')) {
            $query->where('tbl_language_tests.engtst_ieltsBandsInput', '>=', $request->ielts_score);
        }

        if ($request->filled('pte_score')) {
            $query->where('tbl_language_tests.engtst_pteScoreInput', '>=', $request->pte_score);
        }

        if ($request->filled('oxford_score')) {
            $query->where('tbl_language_tests.engtst_oxfordScoreInput', '>=', $request->oxford_score);
        }

        // Test Filters (multiple or single)
        if (in_array('PTE', $allValues)) {
            $query->where('tbl_language_tests.engtst_pte', 'Yes');
        }
        if (in_array('IELTS', $allValues)) {
            $query->where('tbl_language_tests.engtst_ielts', 'Yes');
        }
        if (in_array('Oxford', $allValues)) {
            $query->where('tbl_language_tests.engtst_oxford', 'Yes');
        }
        if (in_array('Language Cert', $allValues)) {
            $query->where('tbl_language_tests.engtst_langcert', 'Yes');
        }
        if (in_array('Other', $allValues)) {
            $query->where('tbl_language_tests.engtst_langcert', 'Other');
        }

        $features = $query->get();
        $output = '';

        if ($features->count()) {
            

        $output .= '<div class="row">';

        foreach ($features as $key => $feature) {
            $output .= '
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">' . $feature->uni_name . '</h5>
                            <h6 class="card-subtitle mb-2"><strong>' . $feature->country_name . '</strong></h6>
                            <p class="card-text">
                                <strong>Degree Type:</strong> ' . $feature->type_name . '<br>
                                <strong>Level:</strong> ' . $feature->degree_level_name . '<br>
                                <strong>Course:</strong> ' . $feature->course_name . '<br>
                                <strong>Intake:</strong> ' . $feature->uni_intake . '<br>
                                <strong>Fee:</strong> ' . $feature->feeschlr_crs . '
                            </p>
                        </div>
                        <div class="card-footer">
                            <a href="' . route('unifeatures.show', ['id' => $feature->id]) . '" class="btn btn-sm btn-primary">
                                <i class="fa fa-eye"></i> View
                            </a>
                        </div>
                    </div>
                </div>';
        }

        $output .= '</div>';


        } else {
            $output = '<h4 class="text-center text-secondary my-5">No record found for the applied filters.</h4>';
        }

        return response()->json(['html' => $output]);
    }

}