<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblModule;
use App\Models\TblRole;
use App\Models\TblSubModule;
use App\Models\TblAccessControl;
use Illuminate\Support\Facades\DB;


class AccessControlController extends Controller
{
    public function index()
    {
        $modules = TblModule::get();
        $submodule = TblSubModule::get(); 
        $roles = TblRole::where('role_status','Y')->get(); 
        return view('accesscontrols.index',compact('modules','submodule','roles'));
    }    
    public function storemoduleaccess(Request $request)
    {
       // Check if role already exists in Tbl Role Access
        $rolecheck = TblAccessControl::where('acs_role', $request->role)->count();

        if ($rolecheck == 0) {
            // Get data from sub module
            $submodule = TblSubModule::get();

            // Insert data into table access control
            foreach ($submodule as $list) {
                $roleaccess = new TblAccessControl();
                $roleaccess->acs_role = $request->role;
                $roleaccess->acs_mod_id = $list->smod_mod_id;
                $roleaccess->acs_smod_id = $list->id;
                $roleaccess->acs_status = 'Inactive'; // Set default status to 'Inactive'
                $roleaccess->save();
            }

            // Update TblAccessControl for sub modules
            $submoduleAccess = $request->submodule;

            // Set status to 'Inactive' for all submodules related to the selected role
            TblAccessControl::where('acs_role', $request->role)
                ->update(['acs_status' => 'Inactive']);

            // Set status to 'Active' only for the selected submodules
            TblAccessControl::where('acs_role', $request->role)
                ->whereIn('acs_smod_id', $submoduleAccess)
                ->update(['acs_status' => 'Active']);

            // Set checkall value in TblAccessControl table
            $roleaccesscontrol = TblAccessControl::where('acs_role', $request->role)->get();
            foreach ($roleaccesscontrol as $list) {
                $list->acs_checkall = $request->checkAll;
                $list->save();
            }

            return response()->json(["status" => 200]);

        } elseif ($rolecheck > 0) {
            return response()->json(["status" => 202]);
        }
        
        
    }
    public function fetchaccesscontrollist()
    {
        $user = DB::table('tbl_access_controls')
        ->select('tbl_access_controls.acs_role')
        ->distinct()
        ->get();
        $output='';
        if($user->count()>0)
        {
            $output .='<table id="example" class="display table-bordered table-sm">
            <thead style="background-color:lightgray;color:black">
                <tr style="padding: 4px;">
                    <th style="font-size:14px;padding: 4px;">Sr#</th>
                    <th style="font-size:14px;padding: 4px;">Role</th>
                    <th style="font-size:14px;padding: 4px;" class="text-center">Actions</th>
                </tr>
            </thead>
          <tbody style="padding: 1px;">';
          foreach($user as $key=> $list)
          { 
            $sr=$key+1;
              $output .='<tr style="padding: 1px;">
              <td style="padding: 1px;">'.$sr.'</td>
              <td style="padding: 1px;">'.$list->acs_role.'</td>
              <td style="padding: 1px;">
                    <center>
                    
                    <a role="'.$list->acs_role.'" data-toggle="modal" data-target="#updateaccesscontrolModal" title=""  class="fa fa-edit text-success mr-2 editicon" data-original-title="Edit Task">
                    
                    </a>';
                     $output .='  </td>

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
    public function editschoolaccess(Request $request)
    {
        $role = $request->role;
        $roleaccess = TblAccessControl::where('acs_role',$role)->first();
        $module_access_control = TblModule::get();
        $submodule = TblSubModule::select('id', 'smod_mod_id', 'smod_name')->get();

        $access_control = TblAccessControl::where('acs_role', $role)
            ->whereIn('acs_mod_id', $module_access_control->pluck('id'))
            ->where('acs_status', 'Active')
            ->get();
        $submoduleaccess_control = TblAccessControl::where('acs_role', $role)
        ->whereIn('acs_smod_id', $submodule->pluck('id'))
        ->where('acs_status', 'Active')
        ->get();

        $access_module_ids_with_active_access = $access_control->pluck('acs_mod_id')->toArray();
        $access_acs_smod_ids_with_active_access = $submoduleaccess_control->pluck('acs_smod_id')->toArray();
        return response()->json([
            "roleaccess"=>$roleaccess,
            "module_access_control" => $module_access_control,
            "submodule" => $submodule,
            "access_module_ids_with_active_access" => $access_module_ids_with_active_access,
            "access_acs_smod_ids_with_active_access" => $access_acs_smod_ids_with_active_access,
            ]);
        
        
    }
    public function updateaccesscontrol(Request $request)
    {
        $role = $request->role;
        $roleaccess = TblAccessControl::where('acs_role',$role)->first();
        //delete previous regarding to this user from Table Access Control
        TblAccessControl::where('acs_role',$role)->delete();
        //Now add new record in it Table Access Control
        // Get data from sub module
        $submodules = TblSubModule::get();
        
        foreach ($submodules as $submodule)
        {
            // Insert data into table access control
            $access_control = new TblAccessControl();
            $access_control->acs_role = $role;
            $access_control->acs_mod_id = $submodule->smod_mod_id;
            $access_control->acs_smod_id = $submodule->id;
            $access_control->acs_status = 'Inactive';
            $access_control->save();
        }
        
        
        // Update access control for modules
        $moduleAccess = $request->input('module_access', []);
        TblAccessControl::where('acs_role', $roleaccess->acs_role)
        ->whereIn('acs_mod_id', $moduleAccess)
        ->update(['acs_status' => 'Active']);
        //update role wise access control from TblAccessControl
        TblAccessControl::where('acs_role', $roleaccess->acs_role)
        ->whereIn('acs_mod_id', $moduleAccess)
        ->update(['acs_status' => 'Active']);
        // Set the rest of the modules to 'Inactive' for tbl_access_control
        TblAccessControl::where('acs_role', $roleaccess->acs_role)
        ->whereNotIn('acs_mod_id', $moduleAccess)
        ->update(['acs_status' => 'Inactive']);
        // Set the rest of the modules to 'Inactive' for tbl_role_accesses
        TblAccessControl::where('acs_role', $roleaccess->acs_role)
        ->whereNotIn('acs_mod_id', $moduleAccess)
        ->update(['acs_status' => 'Inactive']);
        // Update access control for submodules
        $submoduleAccess = $request->input('submodule_access', []);
        //update from tbl_access_controls
        TblAccessControl::where('acs_role', $roleaccess->acs_role)
        ->whereIn('acs_smod_id', $submoduleAccess)
        ->update(['acs_status' => 'Active']);
        //update from tbl_role_accesses
        TblAccessControl::where('acs_role', $roleaccess->acs_role)
        ->whereIn('acs_smod_id', $submoduleAccess)
        ->update(['acs_status' => 'Active']);
        // Set the rest of the submodules to 'Inactive' for tbl_access_controls
        TblAccessControl::where('acs_role', $roleaccess->acs_role)
        ->whereNotIn('acs_smod_id', $submoduleAccess)
        ->update(['acs_status' => 'Inactive']);
        // Set the rest of the submodules to 'Inactive' for tbl_role_accesses
        TblAccessControl::where('acs_role', $roleaccess->acs_role)
        ->whereNotIn('acs_smod_id', $submoduleAccess)
        ->update(['acs_status' => 'Inactive']);
        //get data from tbl_role_accesses table
        $accesscontrol = TblAccessControl::where('acs_role',$role)->get();
        
        foreach($accesscontrol as $list)
        {
            $list->acs_checkall = $request->checkAll;
            $list->save();
        }
        return response()->json(["status"=>200]);
        
    }
}
