<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\TblEmployee;
use App\Models\TblDesignation;
use App\Models\TblRole;
use App\Models\TblUserProfile;
use App\Models\Type;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Hash;
use Session;

class EmployeeController extends Controller
{
    //index employee
    public function index(){
        return view('Employees.index');
    }
    //add employee

    public function addemployee(Request $request)
    {
        $email = TblEmployee::where('emp_email','=',$request->email)
        ->latest('id')
        ->first();
        $contact = TblEmployee::where('emp_contact','=',$request->contact)
        ->latest('id')
        ->first();
        $cnic = TblEmployee::where('emp_cnic','=',$request->cnic)
        ->latest('id')
        ->first();
    
        if($email && !empty($email->emp_email))
        {
      
            return response()->json(["status" => 404]);
        }
        if ($contact)
        {
            return response()->json([
                'status' => 405,
            ]);    
        }
        if ($cnic)
        {
            return response()->json([
                'status' => 409,
            ]);    
        }
        else{
            $emptype="";
            $fileName="";
            $file=$request->file('employeeimg');
            if($file)
            {
                $fileName=time().'.'.$file->getClientOriginalExtension();
                $file->move('storage/images/employee_images',$fileName);
            }
            $check=$request->emp_type;
            if($check=="other")
            {
                $emptype=$request->employeetype;
            }
            else{
                $emptype=$check;
            }
            $employee=new TblEmployee;
            $employee->emp_des_id=$request->designation_id;
            $employee->emp_name=$request->emp_name;
            $employee->emp_address=$request->address;
            $employee->emp_contact=$request->contact;
            $employee->emp_sec_contact=$request->sec_contact;
            $employee->emp_third_contact=$request->third_contact;
            $employee->emp_cnic=$request->cnic;
            $employee->emp_email=$request->email;
            $employee->emp_fathername=$request->fathername;
            $employee->emp_contact_person_two=$request->contact_person_two;
            $employee->emp_contact_person_one=$request->contact_person_one;
            $employee->emp_status='Y';
            $employee->emp_image=$fileName;
            $employee->emp_type=$emptype;
            $employee->save();
            $user = new TblUserProfile();
            $user->usrprf_user_id = Auth::user()->id;
            $user->usrprf_name = $request->emp_name;
            $user->usrprf_user_status = 'Hybrid';
            $user->usrprf_role = 'Employee';
            $user->usrprf_type_id = $employee->id;
            $user->save();
            if ($request->login_access == 1) 
            {
                $designation = TblDesignation::find($request->designation_id);
                if ($designation) {
                    // Create the Role
                    $role = new TblRole();
                    $role->role_name = $designation->des_name; // Adjust field name if different
                    $role->role_status = 'Y';
                    $role->save();
                }
                $user = new User();
                $user->name = $request->emp_name;
                $user->email = $request->email;
                $user->cnic = $request->cnic;
                $user->contact = $request->contact;
                $user->role = $designation->des_name;;
                $user->pic = $fileName; // Assuming same image
                $user->user_status = "Y";
                $user->password = Hash::make($request->password);
                $user->save();
            }
            return response()->json([
               'status'=>200
           ]);
        }
        
    }

    //fetchemployeedata
    public function fetchemployeedata()
    {
        $emp = TblEmployee::where('emp_status', 'Y')
        ->join('tbl_designations', 'tbl_employees.emp_des_id', '=', 'tbl_designations.id')
        ->select('tbl_employees.*', 'tbl_designations.des_name')
        ->get();

        $output='';
        if($emp->count()>0)
        {
            $output .='<table id="fetch-employee" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black">
            <tr>
              <th>Sr#</th>
              <th>Designation</th>
              <th>Name</th>
              <th>E-mail</th>
              <th>Contact</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($emp as $key=> $employeedata)
          {  $sr=$key+1;
            $image_path="/user.webp";
            if($employeedata->emp_image)
            {
                $image_path="storage/images/employee_images/$employeedata->emp_image";
            }
            $output .='
            <tr>
                <td>'.$sr.'</td>
             
                <td>'.($employeedata->des_name ?? 'Nill').'</td>
                <td>'.$employeedata->emp_name.'</td>
                <td>'.$employeedata->emp_email.'</td>
                <td>'.$employeedata->emp_contact.'</td>
                <td>
                <a href="#" id="'.$employeedata->id.'" data-toggle="modal" data-target="#showempmodal" title="" class="fa fa-eye   text-success mr-1 showIcon" data-original-title="View Task">
                    </a>
                    <a href="#" id="'.$employeedata->id.'" data-toggle="modal" data-target="#editemployeeModal" title="" class="fa fa-edit text-primary mr-1 editemployeeicon" data-original-title="Edit Task">
                    </a>
                    <a href="#" id="'.$employeedata->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger ml-1 deleteemployeeicon" data-original-title="Remove">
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
    //edit Employee

    public function editemployee(Request $request){
        $id=$request->id;
        $emp=TblEmployee::find($id);
        return response()->json($emp);
    }

    //update employee
    public function updateemployee(request $request)    
    {   
        $contact = TblEmployee::select('emp_contact')
        ->where('emp_contact','=',$request->contact)
        ->where('id','!=',$request->emp_id)
        ->where('emp_status','=','Y')
        ->count();
        $cnic = TblEmployee::select('emp_cnic')
        ->where('emp_cnic','=',$request->cnic)
        ->where('id','!=',$request->emp_id)
        ->where('emp_status','=','Y')
        ->count();
        $email = TblEmployee::select('emp_email')
        ->where('emp_email','=',$request->email)
        ->where('id','!=',$request->emp_id)
        ->latest('id')
        ->first();
        if ($contact > 0)
        {
            return response()->json(["status"=>202]);
        }
        if($email && !empty($email->emp_email)){
      
            return response()->json(["status" => 204]);
        }
        elseif($cnic > 0)
        {
            return response()->json(["status"=>203]);
        }
        
        else
        {

            $emptype="";
            $check=$request->emp_type;
            if($check=="other")
            {
                $emptype=$request->employeetype;
            }
            else{
                $emptype=$check;
            }
            $fileName='';
            $emp=TblEmployee::find($request->emp_id);
            if($request->hasFile('employeeimg'))
            {
                $file=$request->file('employeeimg');
                $fileName=time().'.'.$file->getClientOriginalExtension();
                $file->move('storage/images/employee_images',$fileName);
                if($emp->emp_image)
                {
                  unlink("storage/images/employee_images/".$emp->emp_image);
                }
            }
            else
            {
                $fileName=$request->emp_image;
            }
            $empData=[
            'emp_des_id'=>$request->designation_id,
            'emp_name'=>$request->emp_name,
            'emp_address'=>$request->address,
            'emp_contact'=>$request->contact,
            'emp_sec_contact'=>$request->sec_contact,
            'emp_third_contact'=>$request->third_contact,
            'emp_contact_person_two'=>$request->contact_person_two,
            'emp_contact_person_one'=>$request->contact_person_one,
            'emp_fathername'=>$request->fathername,
            'emp_cnic'=>$request->cnic,
            'emp_email'=>$request->email,
            'emp_image'=>$fileName,
            'emp_type'=>$emptype,
             ];
              //update from user profiles table
            $user = TblUserProfile::where('usrprf_type_id',$request->emp_id)->where('usrprf_role','Employee')->first();
            $user->usrprf_name = $request->emp_name;
            $user->usrprf_type_id = $emp->id;
            $user->save();
            $emp->update($empData);
             return response()->json([
                 'status'=>200
             ]);
        }
    }

    //delete employee
    public function employeedelete(Request $request)
    {
        $id = $request->id;

        // Step 1: Check if employee has any remaining balance
        $balanceSum = DB::table('tbl_employee_accounts')
            ->where('empac_emp_id', $id)
            ->sum('empac_balance');

        if ($balanceSum > 0) {
            return response()->json([
                'status' => 301,
                'message' => 'Employee cannot be deleted due to remaining balance.'
            ]);
        }

        // Step 2: Proceed with soft delete (set emp_status = 'N')
        $emp = TblEmployee::find($id);
        if ($emp) {
            $emp->update(['emp_status' => 'N']);

            return response()->json([
                'status' => 200,
                'message' => 'Employee deleted successfully.'
            ]);
        }

        return response()->json([
            'status' => 404,
            'message' => 'Employee not found.'
        ]);
    }

    public function emplist(Request $request)
    {
        $employees ='';
        $id1 = '';
        $id12 = '';
        $firstid = '';
        $lastid = '';
        $firstid=TblEmployee::select('id')->where('emp_status','=','Y')->first();
        $lastid=TblEmployee::select('id')->where('emp_status','=','Y')->latest('id')->first();
        $id1 = $request->firstfilter;
        $id2 = $request->lastfilter;
        $employee=TblEmployee::all();
        return view('Employees.emplist',compact('firstid','lastid','employee','employees'));
    }
    public function fetchemployees(Request $request)
    {
        $employees = TblEmployee::where('emp_status','=','Y')->get();     
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Employee</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Contact</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Email</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Address</strong></td>
                </tr>
            </thead>
        <tbody>';
        if($employees->count()>0)
        {
            foreach($employees as $key=> $list)
            {  $sr=$key+1;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->emp_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->emp_contact.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->emp_email.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->emp_address.'</td>
                    </tr>';
            }
        }else{
            $output .='<tr><center>No record present against your search</center></tr>';  
        }
        $output .='</tbody></table>';
        $total=$employees->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Employee List'
        ]);
    }
    public function show(Request $request)
    {
        $id = $request->id;
        $emp = TblEmployee::find($id);
        $designation = TblDesignation::where('id',$emp->emp_des_id)->first();
        return response()->json([
            "emp"=>$emp,
            "designation"=>$designation,
        ]);
    }
    public function fetchcombodesignation()
    {
        $designations = TblDesignation::where('des_status','Y')->get();
        return response($designations);
    }
}
