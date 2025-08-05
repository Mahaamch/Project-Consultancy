<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use App\Models\TblRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $roles = TblRole::where('role_status','Y')->get();
        return view('users.index',compact('roles'));
    }
    public function adduser(Request $request)
    {
        $user = User::where('email','=',$request->email)
        ->latest('id')
        ->first();
        if ($user)
        {
            return response()->json([
                'status' => 404,
            ]);    
        }
        $cnic = User::where('cnic','=',$request->cnic)
        ->latest('id')
        ->first();
        if ($cnic)
        {
            return response()->json([
                'status' => 405,
            ]);    
        }
        $contact = User::where('contact','=',$request->contact)
        ->latest('id')
        ->first();
        if ($contact)
        {
            return response()->json([
                'status' => 406,
            ]);    
        }
        else{
            $image_path='';
        if ($request->hasfile('pic'))
        {
            $file = $request->file('pic');
            $extension = $file->getClientOriginalExtension();
            $filename = time().'.'.$extension;
            $file->move('userpictures/', $filename);
            $image_path =  $filename;  
        }
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->cnic = $request->cnic;
        $user->contact = $request->contact;
        $user->role = $request->role;
        $user->pic = $image_path;
        $user->user_status = "Y";
        $user->password = Hash::make($request->password);
        $user->save();
        return response()->json([
            'status'=>200
        ]);
        }
    }
    //fetch Users
    public function fetchusers()
    {
       $user=DB::table('users')
       ->where('user_status','=','Y')
       ->select('users.*')
       ->get();
       $user_data='';
       if($user->count()>0)
       {
           $user_data .='<table id="add-row" class="display table-bordered table-sm">
           <thead style="background-color:lightgray;color:black">
               <tr >
                   <th style="font-size:13px;">Sr#</th>
                   <th style="font-size:13px;">Name</th>
                   <th style="font-size:13px;">Contact#</th>
                   <th style="font-size:13px;">CNIC#</th>
                   <th style="font-size:13px;">Email</th>
                   <th style="font-size:13px;">Role</th>
                   <th style="font-size:13px;">Actions</th>
               </tr>
           </thead>
           <tbody>';
           foreach($user as $key=>$list)
           {
           $sr=$key+1;
           $user_data .='<tr >
            <td > '.$sr.'</td>
            <td >'.$list->name.'</td>
            <td >'.$list->contact.'</td>
            <td >'.$list->cnic.'</td>
            <td >'.$list->email.'</td>
            <td >'.$list->role.'</td>
            <td >
                <a type="button" id="'.$list->id.'" data-toggle="modal" data-target="#edituserModal" title="" class="fa fa-edit text-primary mr-1  editusericon" data-original-title="Edit Task">
                </a>';
                if ($list->id > 2)
                {
                    $user_data .=' <a type="button" id="'.$list->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger ml-1  deleteusericon" data-original-title="Remove">
                </a>';
                }
                
                $user_data .='</td>
           </tr>';
           }
           $user_data .='</tbody></table>';
           echo $user_data;
       }
       else 
       {
         echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
       }
    }
    //edit users
public function editusers(Request $request)
{
$id=$request->id;
$user=User::find($id);
return response()->json($user);
}
//update Users
public function updateusers(Request $request)
{
  $user=User::find($request->user_id);
  $user_Data=[
      'name'=>$request->name,
      'contact'=>$request->contact,
      'cnic'=>$request->cnic,
      'email'=>$request->email,
      'role'=>$request->role,
  ];
  $user->update($user_Data);
   return response()->json([
       'status'=>200
   ]);
}
public function userdelete(Request $request)
{
  $id=$request->id;
  $user=User::find($id);
  $user_Data=[
      'user_status'=>'N',
  ];
  $user->update($user_Data);
  return response()->json([
      'status'=> 200
  ]);
}
    public function counsellorlist()
    {
        $roles = TblRole::where('role_name','Counsellor')->where('role_status','Y')->get();
        return view('users.counsellorlist',compact('roles'));
    }
    public function fetchcounsellors()
    {
       $user=DB::table('users')
       ->where('user_status','=','Y')
       ->where('role','=','Counsellor')
       ->select('users.*')
       ->get();
       $user_data='';
       if($user->count()>0)
       {
           $user_data .='<table id="add-counsellor" class="display table table-bordered   ">
           <thead >
               <tr >
                   <th style="font-size:13px;">Sr#</th>
                   <th style="font-size:13px;">Name</th>
                   <th style="font-size:13px;">Contact#</th>
                   <th style="font-size:13px;">CNIC#</th>
                   <th style="font-size:13px;">Email</th>
                   <th style="font-size:13px;">Role</th>
               </tr>
           </thead>
           <tbody>';
           foreach($user as $key=>$list)
           {
           $sr=$key+1;
           $user_data .='<tr >
            <td > '.$sr.'</td>
            <td >'.$list->name.'</td>
            <td >'.$list->contact.'</td>
            <td >'.$list->cnic.'</td>
            <td >'.$list->email.'</td>
            <td >'.$list->role.'</td>
           </tr>';
           }
           $user_data .='</tbody></table>';
           echo $user_data;
       }
       else 
       {
         echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
       }
    }
    public function polist()
    {
        $roles = TblRole::where('role','PO')->where('status','=','Y')->get();
        return view('users.polist',compact('roles'));
    }
    public function fetchpo()
    {
       $user=DB::table('users')
       ->where('user_status','=','Y')
       ->where('role','=','PO')
       ->select('users.*')
       ->get();
       $user_data='';
       if($user->count()>0)
       {
           $user_data .='<table id="add-po" class="display table table-bordered   ">
           <thead >
               <tr >
                   <th style="font-size:13px;">Sr#</th>
                   <th style="font-size:13px;">Name</th>
                   <th style="font-size:13px;">Contact#</th>
                   <th style="font-size:13px;">CNIC#</th>
                   <th style="font-size:13px;">Email</th>
                   <th style="font-size:13px;">Role</th>
               </tr>
           </thead>
           <tbody>';
           foreach($user as $key=>$list)
           {
           $sr=$key+1;
           $user_data .='<tr >
            <td > '.$sr.'</td>
            <td >'.$list->name.'</td>
            <td >'.$list->contact.'</td>
            <td >'.$list->cnic.'</td>
            <td >'.$list->email.'</td>
            <td >'.$list->role.'</td>
           </tr>';
           }
           $user_data .='</tbody></table>';
           echo $user_data;
       }
       else 
       {
         echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
       }
    }
    public function editprofile(Request $request, $id)
    {
        $user = User::find($id);
        $roles = TblRole::where('role_status', 'Y')->get();
        return view('users.editprofile', compact('roles', 'user'));
    }
    public function dashboardindex()
    {
        $totalCandidates = Candidate::count();
        $totalUniversities = University::count();
        $totalApplications = Application::count();
        $totalCountries = Country::count();

        $applicationStatuses = Application::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $topCountries = Application::join('countries', 'applications.country_id', '=', 'countries.id')
            ->selectRaw('countries.name as country, COUNT(*) as total')
            ->groupBy('countries.name')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'country');

        $latestCandidates = Candidate::latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalCandidates', 'totalUniversities', 'totalApplications', 'totalCountries',
            'applicationStatuses', 'topCountries', 'latestCandidates'
        ));
    }

}
