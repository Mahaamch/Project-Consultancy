<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblLabour;
use Carbon\Carbon;
class LabourController extends Controller
{
    public function index()
    {
        return view('labours.index');
    }
    public function addlabour(Request $request)
    {
        $email = TblLabour::where('email','=',$request->email)
        ->latest('id')
        ->first();
        $contact = TblLabour::where('contact','=',$request->contact)
        ->latest('id')
        ->first();
        $cnic = TblLabour::where('cnic','=',$request->cnic)
        ->latest('id')
        ->first();
    
        if($email && !empty($email->email)){
      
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
            $file=$request->file('labour_image');
            if($file)
            {
                $fileName=time().'.'.$file->getClientOriginalExtension();
                $file->move('storage/images/labour_image',$fileName);
            }
            $labour=new TblLabour;
            $labour->labour_name=$request->labour_name;
            $labour->address=$request->address;
            $labour->contact=$request->contact;
            $labour->cnic=$request->cnic;
            $labour->email=$request->email;
            $labour->contact_person_one=$request->contact_person_one;
            $labour->contact_person_two=$request->contact_person_two;
            $labour->sec_contact=$request->sec_contact;
            $labour->third_contact=$request->third_contact;
            $labour->status='Y';
            $labour->labour_image=$fileName;
            $labour->save();
            return response()->json([
               'status'=>200
           ]);
        }
    }
    public function fetchlaboursdata()
    {
        $labour=TblLabour::where('status','=','Y')->get();
        $output='';
        if($labour->count()>0)
        {
            $output .='<table id="fetch-Labour" class="display table-bordered table-sm  " style="width:100%">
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
          foreach($labour as $key=> $labourdata)
          { 
            $sr=$key+1;
            $src="/user.webp";
            if($labourdata->labour_image)
            {
                $src="storage/images/cust_supplier_images/$labourdata->labour_image";
            }
            $output .='
            <tr>
                <td>'.$sr.'</td>
                
                <td>'.$labourdata->labour_name.'</td>
                <td>'.$labourdata->contact.'</td>
                <td>'.$labourdata->cnic.'</td>
                <td>'.$labourdata->email.'</td>
                <td>
                <a href="#" id="'.$labourdata->id.'" data-toggle="modal" data-target="#showLabourmodal" title="" class="fa fa-eye   text-success mr-1 showIcon" data-original-title="View Task">
                    </a>
                    <a href="#"id="'.$labourdata->id.'" data-toggle="modal" data-target="#editLabourModal" title="" class="text-primary fa fa-edit mr-1 editLabouricon" data-original-title="Edit Task">
                        
                    </a>
                    <a href="#"id="'.$labourdata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deleteLabouricon" data-original-title="Remove">
                       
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
    public function editlabour(Request $request)
    {
        $id=$request->id;
        $labour=TblLabour::find($id);
        return response()->json($labour);
    }
    public function updatelabour(Request $request)
    {
        $contact = TblLabour::select('contact')
        ->where('contact','=',$request->contact)
        ->where('id','!=',$request->Labour_id)
        ->where('status','=','Y')
        ->count();
        $cnic = TblLabour::select('cnic')
        ->where('cnic','=',$request->cnic)
        ->where('id','!=',$request->Labour_id)
        ->where('status','=','Y')
        ->count();
        $email = TblLabour::select('email')
        ->where('email','=',$request->email)
        ->where('id','!=',$request->Labour_id)
        ->where('status','=','Y')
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
        elseif($email && !empty($email->email))
        {
            return response()->json(["status"=>204]);
        }
        
       else {
        $fileName='';
        $labour=TblLabour::find($request->Labour_id);
        if($request->hasFile('labour_image'))
        {
            $file=$request->file('labour_image');
            $fileName=time().'.'.$file->getClientOriginalExtension();
            $file->move('storage/images/labour_images/',$fileName);
            if($labour->labour_image)
            {
              unlink('storage/images/labour_images/'.$labour->labour_image);
            }
        }
        else
        {
            $fileName=$labour->labour_image;
        }
        //update supplier
        $labourData=
        [
            'labour_name'=>$request->labour_name,
            'address'=>$request->address,
            'contact'=>$request->contact,
            'cnic'=>$request->cnic,
            'contact_person_one'=>$request->contact_person_one,
            'contact_person_two'=>$request->contact_person_two,
            'sec_contact'=>$request->sec_contact,
            'third_contact'=>$request->third_contact,
            'email'=>$request->email,
            'labour_image'=>$fileName,
            'status'=>'Y',
        ];
        $labour->update($labourData);
        return response()->json([
            'status'=>200
        ]);
       }
    }
    public function Labourdelete(Request $request)
    {
        $id=$request->id;
        $labour=TblLabour::find($id);
        $labour->status = 'N';
        $labour->save();
        return response()->json([
            'status'=> 200
        ]);
    }
    public function showlabour(Request $request)
    {
        $id = $request->id;
        $labour = TblLabour::find($id);
        return response()->json($labour);
    }
    public function labourlist(Request $request)
    {
        $labours ='';
        $id1 = '';
        $id12 = '';
        $firstid = '';
        $lastid = '';
        $firstid=TblLabour::select('id')->where('status','=','Y')->first();
        $lastid=TblLabour::select('id')->where('status','=','Y')->latest()->first();
        $id1 = $request->firstfilter;
        $id2 = $request->lastfilter;
        $labour=TblLabour::all();
        return view('labours.labourlist',compact('firstid','lastid','labour','labours'));
    }
    public function loadlabour_id()
    {
        $dd_fst="";
        $dd_lst="";
        $fst_id=TblLabour::select('id')->where('status','=','Y')
        ->get();
        $lst_id=TblLabour::select('id')->where('status','=','Y')
        ->orderBy('id','desc')->get();
        foreach($fst_id as $fst_data)
        {
            $dd_fst.='<option value="'.$fst_data->id.'">'.$fst_data->id.'</option>';
        }
        foreach($lst_id as $lst_data)
        {
            $dd_lst.='<option value="'.$lst_data->id.'">'.$lst_data->id.'</option>';
        }
        return response()->json([
        'fst_dd'=>$dd_fst,
        'lst_dd'=>$dd_lst
        ]);
    }
    public function fetchlabourList(Request $request)
    {
        $labours = TblLabour::where('status', '=', 'Y')->get();     
        $output = '<table id="example" class="table-sm table-bordered" style="width:100%">
            <thead>
                <tr>
                    <td class="text-left p-0"><strong>Sr#</strong></td>
                    <td class="text-left p-0"><strong>Labour</strong></td>
                    <td class="text-left p-0"><strong>Address</strong></td>
                    <td class="text-left p-0"><strong>Contact</strong></td>
                    <td class="text-left p-0"><strong>Email</strong></td>
                    <td class="text-left p-0"><strong>Entry date</strong></td>
                </tr>
            </thead>
            <tbody>';

        if ($labours->count() > 0) {
            foreach ($labours as $key => $list) {
                $sr = $key + 1;
                $output .= '<tr>
                    <td class="text-left">'.$sr.'</td>
                    <td class="text-left">'.$list->name.'</td>
                    <td class="text-left">'.$list->address.'</td>
                    <td class="text-left">'.$list->contact.'</td>
                    <td class="text-left">'.$list->email.'</td>
                    <td class="text-left">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    </tr>';
            }
        } else {
            $output .= '</tbody></table>';
            $output .= '<h3><center>No record present against your search</center></h3>';  
        }

        $total = $labours->count();

        return response()->json([
            'output' => $output,
            'total' => $total,
            'rpt_name' => 'Labour List'
        ]);
    }
    public function fetchlabourdata(request $request)
    {
        $labour=TblLabour::where('id','=',$request->id)->latest('id')->first();
        return response()->json([
        'labour'=>$labour,
        ]);

    }
}
