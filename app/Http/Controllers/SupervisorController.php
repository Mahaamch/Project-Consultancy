<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblSuperVisor;
use Carbon\Carbon;
class SupervisorController extends Controller
{
    public function index()
    {
        return view('supervisors.index');
    }
    public function addsup()
    {
        return view('supervisors.add');
    }
    public function addsupervisors(Request $request)
    {
        $email = TblSuperVisor::where('sup_email','=',$request->email)
        ->latest('id')
        ->first();
        $contact = TblSuperVisor::where('sup_contact','=',$request->contact)
        ->latest('id')
        ->first();
        $cnic = TblSuperVisor::where('sup_cnic','=',$request->cnic)
        ->latest('id')
        ->first();
    
        if($email && !empty($email->sup_email)){
      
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
            $fileName="";
            $file=$request->file('sup_image');
            if($file)
            {
                $fileName=time().'.'.$file->getClientOriginalExtension();
                $file->move('storage/images/sup_image',$fileName);
            }
            $sup=new TblSuperVisor;
            $sup->sup_name=$request->sup_name;
            $sup->sup_address=$request->address;
            $sup->sup_contact=$request->contact;
            $sup->sup_cnic=$request->cnic;
            $sup->sup_email=$request->email;
            $sup->sup_contact_person_one=$request->contact_person_one;
            $sup->sup_contact_person_two=$request->contact_person_two;
            $sup->sup_sec_contact=$request->sec_contact;
            $sup->sup_third_contact=$request->third_contact;
            $sup->sup_status='Y';
            $sup->sup_image=$fileName;
            $sup->save();
            $redirect = url('indexsup');
            return response()->json([
               'status'=>200,
               'url'=>$redirect,
           ]);
        }
    }
    public function fetchsupervisor()
    {
        $sup=TblSuperVisor::where('sup_status','=','Y')->get();
        $output='';
        if($sup->count()>0)
        {
            $output .='<table id="fetch-sup" class="display table-bordered table-sm  " style="width:100%">
            <thead>
            <tr>
              <th>Sr#</th>
              <th>Name</th>
              <th>Contact</th>
              <th>CNIC</th>
              <th>E-mail</th>
              <th>Action</th>  
            </tr>
          </thead>
          <tbody>';
          foreach($sup as $key=> $supdata)
          { 
            $sr=$key+1;
            $output .='
            <tr>
                <td>'.$sr.'</td>
                
                <td>'.$supdata->sup_name.'</td>
                <td>'.$supdata->sup_contact.'</td>
                <td>'.$supdata->sup_cnic.'</td>
                <td>'.$supdata->sup_email.'</td>
                <td>';
                $output .= '

                <a href="'.route('supervisors.show', ['id' => $supdata->id]).'" title="" class="text-success fa fa-eye mr-1">
                    
                </a>
                <a href="'.route('supervisors.edit', ['id' => $supdata->id]).'" title="" class="text-primary fa fa-edit mr-1">
                    
                </a>
                <a href="#"id="'.$supdata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deletesupicon" data-original-title="Remove">
                   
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
    public function editsupervisior(Request $request, $id)
    {
        $sup=TblSuperVisor::find($id);
        return view('supervisors.edit',compact('sup'));
    }
    public function showsup(Request $request, $id)
    {
        $sup=TblSuperVisor::find($id);
        return view('supervisors.show',compact('sup'));
    }
    public function updatesupervisor(Request $request)
    {
        $contact = TblSuperVisor::select('sup_contact')
        ->where('sup_contact','=',$request->contact)
        ->where('id','!=',$request->supervisor_id)
        ->where('sup_status','=','Y')
        ->count();
        $cnic = TblSuperVisor::select('sup_cnic')
        ->where('sup_cnic','=',$request->cnic)
        ->where('id','!=',$request->supervisor_id)
        ->where('sup_status','=','Y')
        ->count();
        $email = TblSuperVisor::select('sup_email')
        ->where('sup_email','=',$request->email)
        ->where('id','!=',$request->supervisor_id)
        ->where('sup_status','=','Y')
        ->latest('id')
        ->first();
        if ($contact > 0)
        {
            return response()->json(["status"=>202]);
        }
        if ($cnic > 0)
        {
            return response()->json(["status"=>205]);
        }
        elseif($email && !empty($email->sup_email))
        {
            return response()->json(["status"=>204]);
        }
        
       else {
        $fileName='';
        $id = $request->supervisor_id;
        $sup=TblSuperVisor::find($id);
        if($request->hasFile('sup_image'))
        {
            $file=$request->file('sup_image');
            $fileName=time().'.'.$file->getClientOriginalExtension();
            $file->move('storage/images/sup_images/',$fileName);
            if($sup->sup_image)
            {
              unlink('storage/images/sup_images/'.$sup->sup_image);
            }
        }
        else
        {
            $fileName=$sup->sup_image;
        }
        //update supplier
        $supData=
        [
            'sup_name'=>$request->sup_name,
            'sup_address'=>$request->address,
            'sup_contact'=>$request->contact,
            'sup_cnic'=>$request->cnic,
            'sup_contact_person_one'=>$request->contact_person_one,
            'sup_contact_person_two'=>$request->contact_person_two,
            'sup_sec_contact'=>$request->sec_contact,
            'sup_third_contact'=>$request->third_contact,
            'sup_email'=>$request->email,
            'sup_image'=>$fileName,
            'sup_status'=>'Y',
        ];
        $sup->update($supData);
        $redirect = url('indexsup');
        return response()->json([
            'status'=>200,
            'url'=>$redirect,
        ]);
       }
    }
    public function supervisordelete(Request $request)
    {
        $id=$request->id;
        $sup=TblSuperVisor::find($id);
        $sup->sup_status = 'N';
        $sup->save();
        return response()->json([
            'status'=> 200
        ]);
    }
}
