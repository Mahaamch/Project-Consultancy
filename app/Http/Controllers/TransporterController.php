<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblTransporter;
use Carbon\Carbon;
class TransporterController extends Controller
{
    public function index()
    {
        return view('transporter.index');
    }
    public function addTransporter(Request $request)
    {
        $email = TblTransporter::where('email','=',$request->email)
        ->latest('id')
        ->first();
        $contact = TblTransporter::where('contact','=',$request->contact)
        ->latest('id')
        ->first();
        $cnic = TblTransporter::where('cnic','=',$request->cnic)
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
            $file=$request->file('trans_image');
            if($file)
            {
                $fileName=time().'.'.$file->getClientOriginalExtension();
                $file->move('storage/images/trans_image',$fileName);
            }
            $transporter=new TblTransporter;
            $transporter->trans_name=$request->trans_name;
            $transporter->address=$request->address;
            $transporter->contact=$request->contact;
            $transporter->cnic=$request->cnic;
            $transporter->email=$request->email;
            $transporter->contact_person_one=$request->contact_person_one;
            $transporter->contact_person_two=$request->contact_person_two;
            $transporter->sec_contact=$request->sec_contact;
            $transporter->third_contact=$request->third_contact;
            $transporter->status='Y';
            $transporter->trans_image=$fileName;
            $transporter->save();
            return response()->json([
               'status'=>200
           ]);
        }
        
    }
    public function fetchTransportersdata()
    {
        $transporter=TblTransporter::where('status','=','Y')->get();
        $output='';
        if($transporter->count()>0)
        {
            $output .='<table id="fetch-transporters" class="display table-bordered table-sm  " style="width:100%">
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
          foreach($transporter as $key=> $transporterdata)
          { 
            $sr=$key+1;
            $src="/user.webp";
            if($transporterdata->trans_image)
            {
                $src="storage/images/cust_supplier_images/$transporterdata->trans_image";
            }
            $output .='
            <tr>
                <td>'.$sr.'</td>
                
                <td>'.$transporterdata->trans_name.'</td>
                <td>'.$transporterdata->contact.'</td>
                <td>'.$transporterdata->cnic.'</td>
                <td>'.$transporterdata->email.'</td>
                <td>
                <a href="#" id="'.$transporterdata->id.'" data-toggle="modal" data-target="#showtransportermodal" title="" class="fa fa-eye   text-success mr-1 showIcon" data-original-title="View Task">
                    </a>
                    <a href="#"id="'.$transporterdata->id.'" data-toggle="modal" data-target="#editTransporterModal" title="" class="text-primary fa fa-edit mr-1 edittransportericon" data-original-title="Edit Task">
                        
                    </a>
                    <a href="#"id="'.$transporterdata->id.'" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deletetransportericon" data-original-title="Remove">
                       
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
    public function editTransporter(Request $request){
        $id=$request->id;
        $transporter=TblTransporter::find($id);
        return response()->json($transporter);
    }
    public function updateTransporter(Request $request)
    {
        $contact = TblTransporter::select('contact')
        ->where('contact','=',$request->contact)
        ->where('id','!=',$request->transporter_id)
        ->where('status','=','Y')
        ->count();
        $cnic = TblTransporter::select('cnic')
        ->where('cnic','=',$request->cnic)
        ->where('id','!=',$request->transporter_id)
        ->where('status','=','Y')
        ->count();
        $email = TblTransporter::select('email')
        ->where('email','=',$request->email)
        ->where('id','!=',$request->transporter_id)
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
        $transporter=TblTransporter::find($request->transporter_id);
        if($request->hasFile('trans_image'))
        {
            $file=$request->file('trans_image');
            $fileName=time().'.'.$file->getClientOriginalExtension();
            $file->move('storage/images/trans_images/',$fileName);
            if($transporter->trans_image)
            {
              unlink('storage/images/trans_images/'.$transporter->trans_image);
            }
        }
        else
        {
            $fileName=$transporter->trans_image;
        }
        //update supplier
        $transporterData=
        [
            'trans_name'=>$request->trans_name,
            'address'=>$request->address,
            'contact'=>$request->contact,
            'cnic'=>$request->cnic,
            'contact_person_one'=>$request->contact_person_one,
            'contact_person_two'=>$request->contact_person_two,
            'sec_contact'=>$request->sec_contact,
            'third_contact'=>$request->third_contact,
            'email'=>$request->email,
            'trans_image'=>$fileName,
            'status'=>'Y',
        ];
        $transporter->update($transporterData);
        return response()->json([
            'status'=>200
        ]);
       }
    }
    public function Transporterdelete(Request $request)
    {
        $id=$request->id;
        $transporter=TblTransporter::find($id);
        $transporterData=['status'=>'N'];
        $transporter->update($transporterData);
        return response()->json([
            'status'=> 200
        ]);
    }
    public function showTransporter(Request $request)
    {
        $id = $request->id;
        $transporter = TblTransporter::find($id);
        return response()->json($transporter);
    }
    public function transporterlist(Request $request)
    {
        $transporters ='';
        $id1 = '';
        $id12 = '';
        $firstid = '';
        $lastid = '';
        $firstid=TblTransporter::select('id')->where('status','=','Y')->first();
        $lastid=TblTransporter::select('id')->where('status','=','Y')->latest()->first();
        $id1 = $request->firstfilter;
        $id2 = $request->lastfilter;
        $transporter=TblTransporter::all();
        return view('transporters.transporterlist',compact('firstid','lastid','transporter','transporters'));
    }
    public function loadtransporter_id()
    {
        $dd_fst="";
        $dd_lst="";
        $fst_id=TblTransporter::select('id')->where('status','=','Y')
        ->get();
        $lst_id=TblTransporter::select('id')->where('status','=','Y')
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
    public function fetchtransporterList(Request $request)
    {
        $transporters = TblTransporter::where('status','=','Y')->get();     
        $output=' <table id="example" class="table-sm table-bordered" style="width:100%">
        <thead >
            <tr>
                <td class="text-left p-0"><strong>Sr#</strong></td>
                <td class="text-left p-0"><strong>Transporter</strong></td>
                <td class="text-left p-0"><strong>Address</strong></td>
                <td class="text-left p-0"><strong>Contact</strong></td>
                <td class="text-left p-0"><strong>Email</strong></td>
                <td class="text-left p-0"><strong>Entry date</strong></td>
            </tr>
        </thead>
        <tbody>';
        if($transporters->count()>0)
        {
            foreach($transporters as $key=> $list)
            {  $sr=$key+1;
                $output .='<tr>
                <td class="text-left" >'.$sr.'</td>
                <td class="text-left ">'.$list->trans_name.'</td>
                <td class="text-left ">'.$list->address.'</td>
                <td class="text-left" >'.$list->contact.'</td>
                <td class="text-left">'.$list->email.'</td>
                <td class="text-left" >'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                </tr>';
            }
        }else {
            $output .= '</tbody></table>';
            $output .= '<h3><center>No record present against your search</center></h3>';  
        }
        $total=$transporters->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Transporter List'
        ]);
        
    }
    public function loadtransporter()
    {
        $transporter=TblTransporter::select('id','trans_name','cnic','address')->where('status','=','Y')->get();
        return response()->json($transporter);
    }
    public function fetchtransporterdata(request $request)
    {
        $transporter=TblTransporter::where('id','=',$request->id)->latest('id')->first();
        return response()->json([
        'transporter'=>$transporter,
        ]);

    }
}
