<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblRole;
use App\Models\User;
use App\Models\TblAccessControl;

class RoleController extends Controller
{
    public function index()
    {
        return view('roles.index');
    }
    public function store(Request $request)
    {
        
        //check if role is already exist
        $checkrole = TblRole::where('role_name',$request->role)->where('role_status','Y')->count();
        if($checkrole > 0)
        {
            return response()->json(["status"=>201]);
        }
        else
        {
            $role = new TblRole();
            $role->role_name = $request->role;
            $role->role_status = 'Y';
            $role->save();
            return response()->json(["status"=>200]);
        }
    }
    public function fetchroleslist()
    {
        $roles = TblRole::where('role_status','Y')->get();
        $output='';
        if($roles->count()>0)
        {
            $output .='<table id="example" class="display table-bordered table-sm">
            <thead style="background-color:lightgray;color:black">
                <tr>
                    <th>Sr#</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';
            $total = 0;   
            foreach($roles as $key=>$list)
            {
                $sr=$key+1;
                $output .='<tr>
                <td>'.$sr.'</td>
                <td>'.$list->role_name.'</td>
                <td>
                    <a type="button" id="'.$list->id.'" data-toggle="modal" data-target="#editroleModal" title="" class="fa fa-edit text-success ml-2  editroleicon" data-original-title="Edit Task">
                    </a>
                    <a type="button" id="'.$list->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger ml-2  deleteroleicon" data-original-title="Remove">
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
    public function edit(Request $request)
    {
        $id = $request->id;
        $role = TblRole::find($id);
        return response()->json($role);
    }
    public function update(Request $request)
    {
        //We need to update role from 3 tables
        //1-User
        //2-TblAccessControl
        //3-TblRole
        //check if role is already exist
        $checkrole = TblRole::where('id','!=',$request->role_id)->where('role_name',$request->role)->where('role_status','Y')->count();
        if($checkrole > 0)
        {
            return response()->json(["status"=>201]);
        }
        else
        {
            //Update from TblRole
            $id = $request->role_id;
            $role = TblRole::find($id);
            //update all users with this role from User
            $user = User::where('role','=',$role->role)->get();
            
            foreach ($user as $key => $list)
            {
                $list->role = $request->role;
                $list->save();
            }
            //Update role column from TblccessControl
            $accesscontrol = TblAccessControl::where('acs_role',$role->role_name)->get();
            foreach ($accesscontrol as $key => $list)
            {
                $list->acs_role = $request->role;
                $list->save();
            }
            $role->role = $request->role;
            $role->save();
            return response()->json(["status"=>200]);
        }
    }
    public function delete(Request $request)
    {
        $id = $request->id;
        $role = TblRole::find($id);
        //check if role is used in user or access control table then it should not delete
        $checkuser = User::where('role',$role->role)->count();
        $accesscontrolcheck = User::where('role',$role->role)->count();
        if($checkuser > 0 || $accesscontrolcheck > 0)
        {
            return response()->json(["status"=>201]);
        }
        $role->role_status = 'N';
        $role->save();
        return response()->json(["status"=>200]);
    }
}
