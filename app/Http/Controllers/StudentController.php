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
use App\Models\TblInvoiceNo;
use App\Models\TblCandidate;
use App\Models\TblDegree;
use App\Models\TblEmployee;
use App\Models\TblGap;
use App\Models\TblSubGap;
use App\Models\TblSuperSubGap;
use App\Models\TblUserProfile;
use App\Models\TblFee;
use App\Models\TblLanguageRequirement;
use App\Models\TblLanguageSubRequirment;
use App\Models\TblLanguageSuperSubRequirment;
use App\Models\TblIntake;
use App\Models\TblLocation;
use App\Models\TblGender;
use App\Models\TblType;
use App\Models\TblMaritalStatus;
use App\Models\TblDegreeLevel;
use App\Models\TblUniversityCourse;
use App\Models\TblStudentDocument;
use App\Models\TblProcessApplication;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;
class StudentController extends Controller
{
    public function index()
    {
        return view('students.index');
    }
    public function recomresult()
    {
        $student= TblCandidate::where('cand_status','=','Y')->latest('id')->first();
        $degree = TblDegree::where("deg_cand_id",$student->id)->first();
        $fee = TblFee::where("fee_cand_id",$student->id)->first();
        $intake = $degree->deg_intake;
        $gap = $degree->deg_gap_year;
        $age = $student->age;
        $fee = $fee->fee_ini_deposit;
        $dep = $student->cand_dep; 
        $features ="";
        if($fee=='' && $intake!='' && $gap=='' && $age=='' && $dep=='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
          ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_uni_features.uni_intake', $intake)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify', 'tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
        }

        elseif($fee=='' && $intake=='' && $gap!='' && $age=='' && $dep=='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
          ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify', 'tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
        }

        elseif($fee=='' && $intake=='' && $gap=='' && $age!='' && $dep=='')
        {
          if($age >= 17)
            {
                $features = DB::table('tbl_uni_features')
                ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
                ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_uni_features.uni_status', '=', 'Y')
                ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
                ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
                ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
                ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
                'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 
                'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
                'tbl_language_tests.*')
                ->get();
            }
        }
        elseif($fee!='' && $intake=='' && $gap==''  && $age=='' && $dep=='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
        }
        elseif($fee=='' && $intake=='' && $gap=='' && $age=='' && $dep!='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 
          'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();
        }
        //2nd
        elseif($fee=='' && $intake!='' && $gap!='' && $age=='' && $dep=='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify', 'tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
        }
        elseif($fee=='' && $intake!='' && $gap=='' && $age!='' && $dep=='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
          ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          }
        }
        elseif($fee!='' && $intake!='' && $gap=='' && $age=='' && $dep=='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
        }
        elseif($fee=='' && $intake!='' && $gap=='' && $age=='' && $dep!='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
        }
        
        elseif($fee=='' && $intake=='' && $gap!='' && $age!='' && $dep=='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp', 'tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
          'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          }
        }
        elseif($fee!='' && $intake=='' && $gap!='' && $age=='' && $dep=='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
        }
        elseif($fee=='' && $intake=='' && $gap!='' && $age=='' && $dep!='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
           'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
           'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
           'tbl_language_tests.*')
          ->get();  
        }
        elseif($fee!='' && $intake=='' && $gap=='' && $age!='' && $dep=='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
          'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          }
        }
        elseif($fee=='' && $intake=='' && $gap=='' && $age!='' && $dep!='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
          'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          }
        }

        elseif($fee!='' && $intake=='' && $gap=='' && $age=='' && $dep!='')
        {
          
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
          'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          
        }
        //3rd
        elseif($fee=='' && $intake!='' && $gap!='' && $age!='' && $dep=='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
          'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          }
        }
        elseif($fee!='' && $intake!='' && $gap!='' && $age=='' && $dep=='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_uni_features.uni_status', '=', 'Y')                  
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
        }
        elseif($fee=='' && $intake!='' && $gap!='' && $age=='' && $dep!='')
        {
          
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          
        }
        //-------
        elseif($fee!='' && $intake=='' && $gap!='' && $age!='' && $dep=='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
           'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
           'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
           'tbl_language_tests.*')
          ->get();  
          }
        }
        elseif($fee=='' && $intake=='' && $gap!='' && $age!='' && $dep!='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
           'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
           'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
           'tbl_language_tests.*')
          ->get();  
          }
        }
        //-----------
        elseif($fee!='' && $intake!='' && $gap=='' && $age=='' && $dep!='')
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
           'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
           'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
           'tbl_language_tests.*')
          ->get(); 
        }
        elseif($fee=='' && $intake!='' && $gap=='' && $age!='' && $dep!='')
        {
            if($age >= 17)
            {
                $features = DB::table('tbl_uni_features')
                ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
                ->join('tbl_pathways', 'tbl_pathways.uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.uni_id', '=', 'tbl_uni_features.id')
                ->where('tbl_uni_features.uni_status', '=', 'Y')
                ->where('tbl_uni_features.uni_intake', $intake)
                ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
                ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
                ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
                ->where('tbl_uni_features.uni_pg_deg', $dep)
                ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
                'tbl_fee_scholarships.feeschlr_ini_depst',
                'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
                'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
                'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
                'tbl_language_tests.*')->get();  
            }
        }
        elseif($fee!='' && $intake!='' && $gap=='' && $age!='' && $dep=='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
           'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
           'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
           'tbl_language_tests.*')
          ->get();  
          }
        }
       
        elseif($fee!='' && $intake=='' && $gap!='' && $age=='' && $dep!='')
        {
         
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
           'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
           'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
           'tbl_language_tests.*')
          ->get();  
        }
        elseif($fee!='' && $intake=='' && $gap=='' && $age!='' && $dep!='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst','tbl_pathways.pw_gap','tbl_postgraduates.pg_gap',
           'tbl_undergraduates.ug_gap' , 'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
           'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
           'tbl_language_tests.*')
          ->get();  
          }
        }
        //4th
        elseif($fee!='' && $intake!='' && $gap!='' && $age!='' && $dep=='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          }
        }
        elseif($fee!='' && $intake!='' && $gap!='' && $age=='' && $dep!='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          }
        }
        elseif($fee!='' && $intake=='' && $gap!='' && $age!='' && $dep!='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          }
        }
        //5th
        elseif($fee!='' && $intake!='' && $gap!='' && $age!='' && $dep!='')
        {
          if($age >= 17)
          {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
          ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
          ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_fee_scholarships.feeschlr_ini_depst', $fee)
          ->where('tbl_initial_yearones.iy_age_lim','<=', $age)
          ->orWhere('tbl_p_m_p_s.pmp_age_lim','<=', $age)
          ->orWhere('tbl_pathway_questions.pwqstn_age_ify','<=', $age)
          ->where('tbl_uni_features.uni_intake', $intake)
          ->where('tbl_undergraduates.ug_gap', $gap)
          ->orWhere('tbl_pathways.pw_gap', $gap)
          ->orWhere('tbl_postgraduates.pg_gap', $gap)
          ->where('tbl_uni_features.uni_pg_deg', $dep)
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts', 'tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();  
          }
        } 
        
        else
        {
          $features = DB::table('tbl_uni_features')
          ->join('tbl_universities', 'tbl_universities.id', '=', 'tbl_uni_features.uni_main_camp')
           ->join('tbl_pathways', 'tbl_pathways.pw_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_undergraduates', 'tbl_undergraduates.ug_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_postgraduates', 'tbl_postgraduates.pg_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_language_tests', 'tbl_language_tests.engtst_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_initial_yearones', 'tbl_initial_yearones.iy_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_p_m_p_s', 'tbl_p_m_p_s.pmp_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_pathway_questions', 'tbl_pathway_questions.pwqstn_uni_id', '=', 'tbl_uni_features.id')
                ->join('tbl_fee_scholarships', 'tbl_fee_scholarships.feeschlr_uni_id', '=', 'tbl_uni_features.id')
          ->where('tbl_uni_features.uni_status', '=', 'Y')
          ->select('tbl_uni_features.uni_intake', 'tbl_uni_features.uni_main_camp','tbl_uni_features.uni_pg_deg',
          'tbl_fee_scholarships.feeschlr_ini_depst',
          'tbl_pathways.pw_gap','tbl_postgraduates.pg_gap', 'tbl_undergraduates.ug_gap' , 
          'tbl_language_tests.engtst_ielts','tbl_initial_yearones.iy_age_lim',
          'tbl_p_m_p_s.pmp_age_lim','tbl_pathway_questions.pwqstn_age_ify','tbl_universities.uni_name',
          'tbl_language_tests.*')
          ->get();
        }
        return view('students.recomresult',compact('features'));
    }
    public function addpage()
    {
        $mytime= Carbon::now()->format('Y-m-d');
        $users = User::where('role','Counsellor')->where('user_status','Y')->get();
        $so = TblEmployee::where('emp_status','Y')->get();
        $country = TblCountry::where('con_status','Y')->get();
        $state = TblState::where('st_status','Y')->get();
        $city = TblCity::where('ct_status','Y')->get();
        $town = TblTown::where('town_status','Y')->get(); 
        $branch = TblBranch::where('branch_status','Y')->get(); 
        $uni = TblUniversity::where('uni_status','Y')->get(); 
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        $gender = TblGender::where('gender_status','Y')->get();
        $marital = TblMaritalStatus::where('marital_status','Y')->get();
        $level = TblDegreeLevel::where('deglvl_status','Y')->get();
        $type = TblType::where('type_status','Y')->get();
        return view('students.add',compact('type','mytime','users','so','branch','uni','intake','country','marital','level','gender'));
    }
    /* public function generateformno()
    {
       $count=TblInvoiceNo::count();
       if($count==0)
       { 
        $add_inv=new TblInvoiceNo;
        $add_inv->inv_stu_form_no=1;
        $add_inv->save();
       }else if($count==1)
       {
        $add_inv=TblInvoiceNo::find(1);
        $add_inv->inv_stu_form_no+=1;
        $add_inv->update();
       }
       $inv_no=TblInvoiceNo::select('inv_stu_form_no')->first();
       return response()->json($inv_no);
    } */
    public function storecand(Request $request)
    {
        $email = TblCandidate::where('cand_email','=',$request->cand_email)
        ->latest('id')
        ->first();
        $contact = TblCandidate::where('cand_mobile','=',$request->cand_mobile)
        ->latest('id')
        ->first();
        $passport = TblCandidate::where('cand_passport','=',$request->cand_passport)
        ->latest('id')
        ->first();
        $cnic = TblCandidate::where('cand_bform','=',$request->cand_bform)
        ->latest('id')
        ->first();
        if($email && !empty($email->cand_email)){
      
            return response()->json(["status" => 404]);
        }
        if ($contact)
        {
            return response()->json([
                'status' => 405,
            ]);    
        }
        if ($passport)
        {
            return response()->json([
                'status' => 410,
            ]);    
        }
        if ($cnic && !empty($cnic->cand_bform))
        {
            return response()->json([
                'status' => 409,
            ]);    
        }
        else
        {
          $count=TblInvoiceNo::count();
          if($count==0)
          { 
           $add_inv=new TblInvoiceNo;
           $add_inv->inv_stu_form_no=1;
           $add_inv->save();
          }else if($count==1)
          {
           $add_inv=TblInvoiceNo::find(1);
           $add_inv->inv_stu_form_no+=1;
           $add_inv->update();
          }
        $fileName='';
        $file=$request->file('cand_pic');
        if($file){
            $fileName=time().'.'.$file->getClientOriginalExtension();
            $file->move('storage/images/all_image/',$fileName);
        }
        $inv_no=TblInvoiceNo::select('inv_stu_form_no')->first();
        $form_no = 'STU-FR#0'.$inv_no->inv_stu_form_no;
        $cand_data=new TblCandidate();
        $cand_data->cand_form=$form_no;
        $cand_data->cand_name=$request->cand_name;
        $cand_data->cand_gender_id=$request->cand_gender;
        $cand_data->cand_pic=$fileName;
        $cand_data->cand_dob=$request->cand_dob;
        $cand_data->cand_age=$request->cand_age;
        $cand_data->cand_passport=$request->cand_passport;
        $cand_data->cand_marital_id=$request->cand_marital;
        $cand_data->cand_take_dep=$request->cand_take_dep;
        $cand_data->cand_bform=$request->cand_bform;
        $cand_data->cand_address=$request->cand_address;
        $cand_data->cand_mobile=$request->cand_mobile;
        $cand_data->cand_email=$request->cand_email;
        $cand_data->cand_dep=$request->cand_dep;
        $cand_data->cand_status='Y';
        $cand_data->save();

        if ($request->has('deg_previous')) 
        {
          $deg_data = new TblDegree();
          $deg_data->deg_cand_id = $cand_data->id;
          $deg_data->deg_deglvl_id = $request->deg_lvl[0] ?? null;
          $deg_data->deg_institute = $request->deg_institute[0] ?? null;
          $deg_data->deg_comp_year = $request->deg_comp_year[0] ?? null;
          $deg_data->deg_intake = $request->deg_intake;
          $deg_data->deg_crs = $request->deg_crs[0] ?? null;
          $deg_data->deg_previous = $request->deg_previous[0] ?? null; // SINGLE
          $deg_data->deg_chkbox = $request->deg_chkbox[0] ?? null;
          $deg_data->deg_pre_percentage = $request->deg_pre_percentage[0] ?? null;
          $deg_data->deg_marks = $request->deg_marks[0] ?? null;
          $deg_data->deg_totalmarks = $request->deg_totalmarks[0] ?? null;
          $deg_data->deg_last = $request->last_degree[0] ?? null;
          $deg_data->deg_gap = $request->gap;

          $deg_data->deg_crs_apply_id = implode(',', (array)$request->crs_id);
          $deg_data->deg_uni_apply_id = implode(',', (array)$request->uni_main_camp);
          $deg_data->deg_deglvl_apply_id = $request->deg_lvl_apply;
          $deg_data->deg_status = 'Y';
          $deg_data->save();
        }


        $fee_data=new TblFee();
        $fee_data->fee_cand_id=$cand_data->id;
        $fee_data->fee_ini_deposit=$request->fee_ini_deposit;
        $fee_data->fee_total=$request->fee_total;
        $fee_data->fee_enroll=$request->fee_enroll;
        $fee_data->fee_tillcas=$request->fee_tillcas;
        $fee_data->fee_install_plan=$request->fee_install_plan;
        $fee_data->fee_status='Y';
        $fee_data->save();

        $lang_data=new TblLanguageRequirement();
        $lang_data->lang_cand_id=$cand_data->id;
        /* $lang_data->lang_gap_id=$gap_data->id; */
        $lang_data->lang_type=$request->lang_type;
        $lang_data->lang_otherRadio=$request->otherRadio;
        $lang_data->lang_pteRadio=$request->pteRadio;
        $lang_data->lang_oxfordRadio=$request->oxfordRadio;
        $lang_data->lang_langcertRadio=$request->langcertRadio;
        $lang_data->lang_ieltsRadio=$request->ieltsRadio;
        $lang_data->lang_otherTestName=$request->otherTestName;
        $lang_data->lang_pteScoreInput=$request->pteScoreInput;
        $lang_data->lang_ieltsBandsInput=$request->ieltsBandsInput;
        $lang_data->lang_langcertScoreInput=$request->langcertScoreInput;
        $lang_data->lang_oxfordScoreInput=$request->oxfordScoreInput;
        $lang_data->lang_ielts = $request->has('ielts') ? 'Yes' : 'No';
        $lang_data->lang_pte = $request->has('pte') ? 'Yes' : 'No';
        $lang_data->lang_oxford = $request->has('oxford') ? 'Yes' : 'No';
        $lang_data->lang_langcert = $request->has('langcert') ? 'Yes' : 'No';
        $lang_data->lang_othertest = $request->has('othertest') ? 'Yes' : 'No';

        $lang_data->lang_status='Y';
        $lang_data->save();

        $loc_data=new TblLocation();
        $loc_data->loc_cand_id=$cand_data->id;
        $loc_data->loc_con_id = is_array($request->con_id) ? implode(',', $request->con_id) : $request->con_id;
        $loc_data->loc_status='Y';
        $loc_data->save();

        $user = new TblUserProfile();
        $user->usrprf_user_id = Auth::user()->id;
        $user->usrprf_name = $request->cand_name;
        $user->usrprf_user_status = 'Hybrid';
        $user->usrprf_role = 'Student';
        $user->usrprf_type_id = $cand_data->id;
        $user->save();

        $doc = new TblStudentDocument();
        $doc->doc_cand_id=$cand_data->id;
        for ($i = 1; $i <= 15; $i++) {
            $nameField = 'doc_name' . $i;
            $fileField = 'doc_file' . $i;

            // Store doc name if present
            $doc->$nameField = $request->$nameField;

            // Handle file upload if file is uploaded
            if ($request->hasFile($fileField)) {
                $file = $request->file($fileField);
                $filename = time() . '_' . $i . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/student_documents'), $filename);
                $doc->$fileField = $filename;
            }
        }
        $doc->save();
        $redirect = url('indexstudent');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function fetchallcandidates()
    {
        $cand=TblCandidate::where('cand_status','=','Y')->get();
        $output='';
        if($cand->count()>0)
        {
            $output .='<table id="fetch-cand" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Form No.</th>
              <th>Name</th>
              <th>Passport</th>
              <th>National ID</th>
              <th>Mobile</th>
              <th>Email</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($cand as $key=> $canddata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                <td>'.$canddata->cand_form.'</td>
                <td>'.$canddata->cand_name.'</td>
                <td>'.$canddata->cand_passport.'</td>
                <td>'.$canddata->cand_bform.'</td>
                <td>'.$canddata->cand_mobile.'</td>
                <td>'.$canddata->cand_email.'</td>
                <td>';
                $output .= '<a href="'.route('students.show', ['id' => $canddata->id]).'" class="fa fa-eye text-success mr-1"></a>

                    <a href="'.route('students.edit', ['id' => $canddata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                        
                    </a>
                    <a href="#"id="'.$canddata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deleteuniicon" data-original-title="Remove">
                       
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
    public function canddelete(Request $request)
    {
        $id = $request->id;

        // Step 1: Calculate candidate's total balance
        $balanceSum = DB::table('tbl_customer_accounts')
            ->where('custac_cust_id', $id)
            ->sum('custac_balance');

        if ($balanceSum > 0) {
            // Candidate has pending balance — do not delete
            return response()->json([
                'status' => 301,
                'message' => 'Candidate cannot be deleted due to remaining balance.'
            ]);
        }

        // Step 2: Candidate status = 'N'
        $cand = TblCandidate::find($id);
        if ($cand) {
            $cand->cand_status = 'N';
            $cand->save();

            // Step 3: Update related tables using candidate ID
            TblLocation::where('loc_cand_id', $id)->update(['loc_status' => 'N']);
            TblDegree::where('deg_cand_id', $id)->update(['deg_status' => 'N']);
            TblFee::where('fee_cand_id', $id)->update(['fee_status' => 'N']);

            return response()->json([
                'status' => 200,
                'message' => 'Candidate deleted successfully.'
            ]);
        }

        return response()->json([
            'status' => 404,
            'message' => 'Candidate not found.'
        ]);
    }
    public function candedit(Request $request, $id)
    {
        $cand = TblCandidate::find($id);
        $deg = TblDegree::where('deg_cand_id',$cand->id)->first();
        $doc = TblStudentDocument::where('doc_cand_id',$cand->id)->first();
        $gap = TblGap::where('gap_cand_id',$cand->id)->first();
        $subgap = TblSubGap::where('subgap_cand_id',$cand->id)->first();
        $supsubgap = TblSuperSubGap::where('supsubgap_cand_id',$cand->id)->first();
        $fee = TblFee::where('fee_cand_id',$cand->id)->first();
        $lang = TblLanguageRequirement::where('lang_cand_id',$cand->id)->first();
        $sublang = TblLanguageSubRequirment::where('sublang_cand_id',$cand->id)->first();
        $suplang = TblLanguageSuperSubRequirment::where('supsublang_cand_id',$cand->id)->first();
        $loc = TblLocation::where('loc_cand_id',$cand->id)->first();
        $users = User::where('role','Counsellor')->where('user_status','Y')->get();
        $so = TblSuperVisor::where('sup_status','Y')->get();
        $country = TblCountry::where('con_status','Y')->get();
        $states = TblState::where('st_status','Y')->get();
        $cities = TblCity::where('ct_status','Y')->get();
        $towns = TblTown::where('town_status','Y')->get(); 
        $branch = TblBranch::where('branch_status','Y')->get(); 
        $uni = TblUniversity::where('uni_status','Y')->get(); 
        $schlr = TblScholarship::where('schlr_status','Y')->get(); 
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        $mytime= Carbon::now()->format('Y-m-d');
        $gender = TblGender::where('gender_status', 'Y')->get(); 
        $marital = TblMaritalStatus::where('marital_status','Y')->get();
        $level = TblDegreeLevel::where('deglvl_status','Y')->get();
        $type = TblType::where('type_status','Y')->get();
        $courses = TblUniversityCourse::where('crs_status','Y')->get();
        $universities = TblUniversity::where('uni_status','Y')->get();
        $courses = TblUniversityCourse::where('crs_status','Y')->get();
        $all_universities = TblUniversity::where('uni_status','Y')->get();
        /* $selectedCourseId  = $courses->crs_uni_id;  */
        return view('students.edit',compact('doc','courses','all_universities','universities','courses','type','level','marital','gender','cand','intake','deg','gap','subgap','supsubgap','lang','so','fee','sublang','states','loc','users','towns','cities','branch','uni','schlr','country','mytime'));
    }
    public function candshow(Request $request, $id)
    {
        $cand = TblCandidate::find($id);
        $deg = TblDegree::where('deg_cand_id',$cand->id)->first();
        $gap = TblGap::where('gap_cand_id',$cand->id)->first();
        $subgap = TblSubGap::where('subgap_cand_id',$cand->id)->first();
        $supsubgap = TblSuperSubGap::where('supsubgap_cand_id',$cand->id)->first();
        $fee = TblFee::where('fee_cand_id',$cand->id)->first();
        $so = TblEmployee::where('id',$cand->cand_so_id)->first();
        $lang = TblLanguageRequirement::where('lang_cand_id',$cand->id)->first();
        $sublang = TblLanguageSubRequirment::where('sublang_cand_id',$cand->id)->first();
        $suplang = TblLanguageSuperSubRequirment::where('supsublang_cand_id',$cand->id)->first();
        $loc = TblLocation::where('loc_cand_id',$cand->id)->first();
        $country = TblCountry::where('con_status','Y')->get();
        $states = TblState::where('st_status','Y')->get();
        $country_name = TblCountry::where('id', $loc->loc_con_id)->value('con_name');
        $state_name = TblState::where('id', $loc->loc_state_id)->value('st_name');
        $city_name = TblCity::where('id', $loc->loc_city_id)->value('ct_name');
        $town_name = TblTown::where('id', $loc->loc_town_id)->value('town_name');
        $cities = TblCity::where('ct_status','Y')->get();
        $towns = TblTown::where('town_status','Y')->get(); 
        $branch = TblBranch::where('branch_status','Y')->get(); 
        $uni = TblUniversity::where('uni_status','Y')->get(); 
        $schlr = TblScholarship::where('id', $cand->cand_schlr_id)->value('schlr_name');
        $intake = TblIntake::where('intake_status','Y')->where('intake_active','Active')->get(); 
        $gender = TblGender::where('id',$cand->cand_gender_id)->value('gender_name');
        $marital = TblMaritalStatus::where('id',$cand->cand_marital_id)->value('marital_name');
        $level = TblDegreeLevel::where('id',$deg->deg_deglvl_apply_id)->value('deglvl_name');
        $type = TblType::where('id',$deg->deg_type_id)->value('type_name');
        $candidate_country_ids = explode(',', $loc->loc_con_id); // 
        $courses = TblUniversityCourse::where('id',$deg->deg_crs_apply_id)->get();
        $universities = TblUniversity::where('id',$deg->deg_uni_apply_id)->get();
        $country_names = [];
        if (!empty($candidate_country_ids)) {
            $country_names = TblCountry::whereIn('id', $candidate_country_ids)->pluck('con_name')->toArray();
        }
          $candidate_courses_ids = array_filter(explode(',', $deg->deg_crs_apply_id));

          $courses_names = [];
          if (!empty($candidate_courses_ids)) {
              $courses_names = TblUniversityCourse::whereIn('id', $candidate_courses_ids)->pluck('crs_name')->toArray();
          }
          $candidate_uni_ids = array_filter(explode(',', $deg->deg_uni_apply_id));

          $uni_names = [];
          if (!empty($candidate_uni_ids)) {
              $uni_names = TblUniversity::whereIn('id', $candidate_uni_ids)->pluck('uni_name')->toArray();
          }
          $doc = TblStudentDocument::where('doc_cand_id', $cand->id)->first();

        return view('students.show',compact('doc','uni_names','courses_names','courses','universities','country_names','level','marital','gender','intake','so','cand','deg','schlr','gap','state_name','city_name','town_name','subgap','country_name','supsubgap','lang','fee','sublang','suplang','loc','towns','cities','states','country'));
    }
    public function updatecand(Request $request)
    {
        $contact = TblCandidate::where('cand_mobile', $request->cand_mobile)
            ->where('id', '!=', $request->student_id)
            ->where('cand_status', 'Y')
            ->count();

        $passport = TblCandidate::where('cand_passport', $request->cand_passport)
            ->where('id', '!=', $request->student_id)
            ->where('cand_status', 'Y')
            ->count();

        $cnic = TblCandidate::where('cand_bform', $request->cand_bform)
            ->where('id', '!=', $request->student_id)
            ->where('cand_status', 'Y')
            ->latest('id')
            ->first();

        $email = TblCandidate::where('cand_email', $request->cand_email)
            ->where('id', '!=', $request->student_id)
            ->where('cand_status', 'Y')
            ->latest('id')
            ->first();

        // Validation Checks
        if ($contact > 0) {
            return response()->json(["status" => 202]);
        }
        if ($cnic && !empty($cnic->cand_bform)) {
            return response()->json(["status" => 205]);
        }
        if ($email && !empty($email->cand_email)) {
            return response()->json(["status" => 204]);
        }
        if ($passport > 0) {
            return response()->json(["status" => 210]);
        }

        $id = $request->student_id;
        $cand_data = TblCandidate::find($id);

        // Upload cand_pic if provided
        if ($request->hasFile('cand_pic')) {
            $file = $request->file('cand_pic');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move('storage/images/all_image/', $fileName);

            if ($cand_data->cand_pic && file_exists('storage/images/all_image/' . $cand_data->cand_pic)) {
                unlink('storage/images/all_image/' . $cand_data->cand_pic);
            }

            $cand_data->cand_pic = $fileName;
        }

        // Update candidate data
        $cand_data->cand_name = $request->cand_name;
        $cand_data->cand_gender_id = $request->cand_gender;
        $cand_data->cand_dob = $request->cand_dob;
        $cand_data->cand_age = $request->cand_age;
        $cand_data->cand_marital_id = $request->cand_marital;
        $cand_data->cand_take_dep = $request->cand_take_dep;
        $cand_data->cand_bform = $request->cand_bform;
        $cand_data->cand_address = $request->cand_address;
        $cand_data->cand_mobile = $request->cand_mobile;
        $cand_data->cand_email = $request->cand_email;
        $cand_data->cand_passport = $request->cand_passport;
        $cand_data->cand_dep = $request->cand_dep;
        $cand_data->cand_status = 'Y';
        $cand_data->save();

        // Update Degree
        $deg_data = TblDegree::where('deg_cand_id', $cand_data->id)->first();
        if ($deg_data) {
            $deg_data->deg_deglvl_id = $request->deg_lvl;
            $deg_data->deg_institute = $request->deg_institute;
            $deg_data->deg_comp_year = $request->deg_comp_year;
            $deg_data->deg_intake = $request->deg_intake;
            $deg_data->deg_gap_year = $request->deg_gap_year;
            $deg_data->deg_previous = $request->deg_previous;
            $deg_data->deg_pre_percentage = $request->deg_pre_percentage;
            $deg_data->deg_marks = $request->deg_marks;
            $deg_data->deg_totalmarks = $request->deg_totalmarks;
            $deg_data->deg_uni_apply_id = is_array($request->deg_uni_apply_id) ? implode(',', $request->deg_uni_apply_id) : $request->deg_name_apply;
            $deg_data->deg_crs_apply_id = is_array($request->deg_crs_apply_id) ? implode(',', $request->deg_crs_apply_id) : $request->deg_name_apply;
            $deg_data->deg_deglvl_apply_id = $request->deg_lvl_apply;
            $deg_data->deg_status = 'Y';
            $deg_data->save();
        }

        // Update Fee
        $fee_data = TblFee::where('fee_cand_id', $cand_data->id)->first();
        if ($fee_data) {
            $fee_data->fee_ini_deposit = $request->fee_ini_deposit;
            $fee_data->fee_total = $request->fee_total;
            $fee_data->fee_enroll = $request->fee_enroll;
            $fee_data->fee_tillcas = $request->fee_tillcas;
            $fee_data->fee_install_plan = $request->fee_install_plan;
            $fee_data->fee_status = 'Y';
            $fee_data->save();
        }

        // Update Language Requirements
        $lang_data = TblLanguageRequirement::where('lang_cand_id', $cand_data->id)->first();
        if ($lang_data) {
            $lang_data->lang_type = $request->lang_type;
            $lang_data->lang_ielts = $request->has('ielts') ? 'Yes' : 'No';
            $lang_data->lang_ieltsRadio = $request->input('ieltsRadio', 'No');
            $lang_data->lang_ieltsBandsInput = $request->input('ieltsBandsInput', null);

            $lang_data->lang_pte = $request->has('pte') ? 'Yes' : 'No';
            $lang_data->lang_pteRadio = $request->input('pteRadio', 'No');
            $lang_data->lang_pteScoreInput = $request->input('pteScoreInput', null);

            $lang_data->lang_oxford = $request->has('oxford') ? 'Yes' : 'No';
            $lang_data->lang_oxfordRadio = $request->input('oxfordRadio', 'No');
            $lang_data->lang_oxfordScoreInput = $request->input('oxfordScoreInput', null);

            $lang_data->lang_langcert = $request->has('langcert') ? 'Yes' : 'No';
            $lang_data->lang_langcertRadio = $request->input('langcertRadio', 'No');
            $lang_data->lang_langcertScoreInput = $request->input('langcertScoreInput', null);

            $lang_data->lang_othertest = $request->has('othertest') ? 'Yes' : 'No';
            $lang_data->lang_otherRadio = $request->input('otherRadio', 'No');
            $lang_data->lang_otherTestName = $request->input('otherTestName', null);
            $lang_data->lang_status = 'Y';
            $lang_data->save();
        }

        // Update Location
        $loc_data = TblLocation::where('loc_cand_id', $cand_data->id)->first();
        if ($loc_data) {
            $loc_data->loc_con_id = is_array($request->con_id) ? implode(',', $request->con_id) : $request->con_id;
            $loc_data->loc_status = 'Y';
            $loc_data->save();
        }

        // Update User Profile
        $user = TblUserProfile::where('usrprf_type_id', $id)->where('usrprf_role', 'Student')->first();
        if ($user) {
            $user->usrprf_name = $request->cand_name;
            $user->save();
        }

        // Update Documents
        $doc = TblStudentDocument::where('doc_cand_id', $cand_data->id)->first();
        if (!$doc) {
            $doc = new TblStudentDocument();
            $doc->doc_cand_id = $cand_data->id;
        }

        for ($i = 1; $i <= 15; $i++) {
            $doc_name_field = "doc_name{$i}";
            $doc_file_field = "doc_file{$i}";

            $doc->$doc_name_field = $request->input($doc_name_field);

            if ($request->hasFile($doc_file_field)) {
                $file = $request->file($doc_file_field);
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/documents'), $fileName);
                $doc->$doc_file_field = $fileName;
            }
        }
        $doc->save();

        $redirect = url('indexstudent');
        return response()->json([
            'status' => 200,
            'url' => $redirect,
        ]);
    }

    public function application()
    {
        return view('students.applications');
    }
    public function process($id)
    {
        $mytime = Carbon::now()->format('d-m-Y');
        $cand = TblCandidate::find($id);
        $deg = TblDegree::where('deg_cand_id', $cand->id)->first();

        $crs_ids = array_filter(explode(',', $deg->deg_crs_apply_id));
        $crs_id = $crs_ids[0] ?? null;

        $course_name = $uni_name = $level_name = $uni_country = '';
        $uni_id = $con_id = null; // ✅ naya

        if ($crs_id) {
            $course = TblUniversityCourse::find($crs_id);
            if ($course) {
                $course_name = $course->crs_name;

                $uni_id = $course->crs_uni_id; // ✅ direct mil gaya

                $university = TblUniversity::find($uni_id);
                if ($university) {
                    $uni_name = $university->uni_name;

                    $con_id = $university->uni_con_id; // ✅ yahan se country id
                    $country = TblCountry::find($con_id);
                    if ($country) {
                        $uni_country = $country->con_name;
                    }
                }

                $level = TblDegreeLevel::find($deg->deg_deglvl_apply_id);
                if ($level) {
                    $level_name = $level->deglvl_name;
                }
            }
        }

        return view('students.process', compact(
            'cand',
            'course_name',
            'uni_name',
            'level_name',
            'mytime',
            'uni_country',
            'crs_id',   // ✅ pass ho gaya
            'uni_id',   // ✅ pass ho gaya
            'con_id'    // ✅ pass ho gaya
        ));
    }
    public function fetchallapplications()
    {
        $degrees = DB::table('tbl_degrees as d')
            ->join('tbl_candidates as c', 'c.id', '=', 'd.deg_cand_id')
            ->join('tbl_degree_levels as dl', 'dl.id', '=', 'd.deg_deglvl_apply_id')
            ->where('c.cand_status', '=', 'Y')
            ->whereNotNull('d.deg_uni_apply_id')
            ->where('d.deg_uni_apply_id', '!=', '')
            ->whereNotNull('d.deg_crs_apply_id')
            ->where('d.deg_crs_apply_id', '!=', '')
            ->select(
                'd.*',
                'c.cand_name',
                'c.cand_passport',
                'dl.deglvl_name'
            )
            ->get();

        $output = '';

        if ($degrees->count() > 0) {
            $output .= '<table id="fetch-cand" class="display table-bordered table-sm" style="width:100%">
                <thead style="background-color:lightgray;color:black">
                <tr>
                  <th>Sr#</th>
                  <th>Student</th>
                  <th>Passport #</th>
                  <th>Degree Level</th>
                  <th>Country</th>
                  <th>University</th>
                  <th>Course</th>
                  <th>Status</th>
                  <th>Action</th>  
                </tr>
                </thead>
                <tbody>';

            $sr = 1;

            foreach ($degrees as $deg) {
                $uni_ids = explode(',', $deg->deg_uni_apply_id);
                $crs_ids = explode(',', $deg->deg_crs_apply_id);

                $count = min(count($uni_ids), count($crs_ids));

                for ($i = 0; $i < $count; $i++) {
                    $uni_id = trim($uni_ids[$i]);
                    $crs_id = trim($crs_ids[$i]);

                    // ✅ Check process status for this candidate-course
                    $process = DB::table('tbl_process_applications')
                        ->where('process_cand_id', $deg->deg_cand_id)
                        ->where('process_crs_id', $crs_id)
                        ->first();

                    $status = 'Pending';
                    if ($process) {
                        $status = $process->process_status;
                    }

                    $university = DB::table('tbl_universities as u')
                        ->join('tbl_countries as con', 'con.id', '=', 'u.uni_con_id')
                        ->where('u.id', $uni_id)
                        ->select('u.uni_name', 'con.con_name')
                        ->first();

                    $course = DB::table('tbl_university_courses')
                        ->where('id', $crs_id)
                        ->select('crs_name')
                        ->first();

                    $output .= '
                    <tr>
                        <td>' . $sr++ . '</td>
                        <td>' . $deg->cand_name . '</td>
                        <td>' . $deg->cand_passport . '</td>
                        <td>' . $deg->deglvl_name . '</td>
                        <td>' . ($university ? $university->con_name : '-') . '</td>
                        <td>' . ($university ? $university->uni_name : '-') . '</td>
                        <td>' . ($course ? $course->crs_name : '-') . '</td>
                        <td>' . $status . '</td>
                        <td>';

                    // ✅ Process icon only if Pending or In Progress
                    if ($status === 'Pending' || $status === 'In Progress') {
                        $output .= '
                            <a href="' . route('students.process', [
                                'id' => $deg->deg_cand_id,
                                'course_id' => $crs_id
                            ]) . '" 
                              class="text-primary fa fa-sync mr-1" 
                              title="Process">
                            </a>';
                    }

                    // ✅ View icon if process exists and status is In Progress, Completed or Rejected
                    if ($process && in_array($status, ['In Progress', 'Completed', 'Rejected'])) {
                        $output .= '
                            <a href="' . route('students.viewprocess', [
                                'id' => $deg->deg_cand_id,
                                'course_id' => $crs_id
                            ]) . '" 
                              class="text-success fa fa-eye mr-1" 
                              title="View Process">
                            </a>';
                    }

                    $output .= '</td></tr>';
                }
            }

            $output .= '</tbody></table>';
            echo $output;

        } else {
            echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
    }

    public function fetchcourseddstudent(Request $request)
    {
        $universityIds = $request->university_id;
        $degreeLevel = $request->crs_deg; 
        \Log::info('UNI IDs:', $universityIds);
        \Log::info('Degree Level: '.$degreeLevel);

        $courses = TblUniversityCourse::whereIn('crs_uni_id', $universityIds)
            ->where('crs_deglvl_id', $degreeLevel)
            ->where('crs_status', 'Y')
            ->get();

        return response()->json(['courses' => $courses]);
    }
    public function storeprocess(Request $request, $id)
    {
        // ✅ 1. Store process main info
        $process = new TblProcessApplication();
        $process->process_cand_id = $id;
        $process->process_crs_id = $request->process_crs_id;
        $process->process_uni_id = $request->process_uni_id;
        $process->process_con_id = $request->process_con_id;
        $process->process_status = $request->process_status;
        $process->process_notes = $request->processe_notes;
        $process->process_date = $request->process_date;
        $process->process_by = $request->process_by;
        $process->save();

      $studentDoc = new TblStudentDocument();
        $studentDoc->doc_cand_id = $id;

        for ($i = 1; $i <= 5; $i++) {
            $dbName = 'doc_name' . ($i + 15);   // doc_name16 ... doc_name20
            $dbFile = 'doc_file' . ($i + 15);
            $inputName = 'doc_name' . $i;
            $inputFile = 'doc_file' . $i;

            $studentDoc->$dbName = $request->$inputName;

            if ($request->hasFile($inputFile)) {
                $file = $request->file($inputFile);
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/documents'), $filename);
                $studentDoc->$dbFile = $filename;
            }
        }

        $studentDoc->save();

        $redirect = url('applicationstudent');
        return response()->json([
          'status' => 200, 
          'url'=>$redirect,
        ]);
    }
    public function processlist()
    {
        return view('students.processlist');
    }
    public function viewprocess($id, $course_id)
    {
        // Find main process record
        $process = TblProcessApplication::where('process_cand_id', $id)
            ->where('process_crs_id', $course_id)
            ->first();
        // Candidate info
        $cand = TblCandidate::find($id);

        // University info
        $university = TblUniversity::find($process->process_uni_id);

        // Country info
        $country = TblCountry::find($process->process_con_id);

        // Course info
        $course = TblUniversityCourse::find($process->process_crs_id);

        // Documents
        $studentDoc = TblStudentDocument::where('doc_cand_id', $id)
        ->select([
            'doc_name16', 'doc_file16',
            'doc_name17', 'doc_file17',
            'doc_name18', 'doc_file18',
            'doc_name19', 'doc_file19',
            'doc_name20', 'doc_file20',
        ])
        ->first();

        
        return view('students.viewprocess', compact(
            'process',
            'cand',
            'university',
            'country',
            'course',
            'studentDoc'
        ));
    }
    public function fetchallapplicationsprocessed()
    {
        // Get all processed applications
        $processed = DB::table('tbl_process_applications as p')
            ->join('tbl_candidates as c', 'c.id', '=', 'p.process_cand_id')
            ->join('tbl_universities as u', 'u.id', '=', 'p.process_uni_id')
            ->join('tbl_countries as con', 'con.id', '=', 'p.process_con_id')
            ->join('tbl_university_courses as crs', 'crs.id', '=', 'p.process_crs_id')
            ->where('c.cand_status', '=', 'Y')
            ->whereIn('p.process_status', ['Completed', 'Rejected'])
            ->select(
                'p.*',
                'c.cand_form',
                'c.cand_name',
                'c.cand_passport',
                'c.cand_bform',
                'c.cand_mobile',
                'c.cand_email',
                'u.uni_name',
                'con.con_name',
                'crs.crs_name'
            )
            ->get();

        $output = '';

        if ($processed->count() > 0) {
            $output .= '<table id="fetch-cand" class="display table-bordered table-sm" style="width:100%">
                <thead style="background-color:lightgray;color:black">
                <tr>
                  <th>Sr#</th>
                  <th>Name</th>
                  <th>Passport</th>
                  <th>Mobile</th>
                  <th>Country</th>
                  <th>University</th>
                  <th>Course</th>
                  <th>Status</th>
                  <th>Action</th>  
                </tr>
              </thead>
              <tbody>';

            foreach ($processed as $key => $p) {
                $sr = $key + 1;
                $output .= '
                <tr>
                    <td>' . $sr . '</td>
                    <td>' . $p->cand_name . '</td>
                    <td>' . $p->cand_passport . '</td>
                    <td>' . $p->cand_mobile . '</td>
                    <td>' . $p->con_name . '</td>
                    <td>' . $p->uni_name . '</td>
                    <td>' . $p->crs_name . '</td>
                    <td>';
                        if ($p->process_status === 'Completed') {
                            $output .= '<span class="badge badge-success">Completed</span>';
                        } elseif ($p->process_status === 'Rejected') {
                            $output .= '<span class="badge badge-danger">Rejected</span>';
                        } else {
                            $output .= $p->process_status;
                        }
                    $output .= '</td>
                    <td>
                        <a href="' . route('students.viewprocess', ['id' => $p->process_cand_id, 'course_id' => $p->process_crs_id]) . '" class="fa fa-eye text-success mr-1" title="View"></a>
                    </td>
                </tr>';
            }

            $output .= '</tbody></table>';
            echo $output;
        } else {
            echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
    }


}