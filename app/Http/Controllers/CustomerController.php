<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblCustomer;
use App\Models\Supplier;
use App\Models\Area;
use App\Models\TblCandidate;
use App\Models\Type;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    //index employee
    public function index(){
        return view('Customers.index');
    }
   
    public function custlist(Request $request)
    {
        $customers ='';
        $id1 = '';
        $id12 = '';
        $firstid = '';
        $lastid = '';
        $firstid=Customer::select('id')->where('status','=','Y')->first();
        $lastid=Customer::select('id')->where('status','=','Y')->latest()->first();
        $id1 = $request->firstfilter;
        $id2 = $request->lastfilter;
        $customer=Customer::all();
        return view('Customers.custlist',compact('firstid','lastid','customer','customers'));
    }
    public function fetchcustList(Request $request)
    {
        $customers = TblCandidate::where('cand_status','=','Y')->get();     
        $output=' <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
        <thead >
            <tr >
                <td class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></td>
                <td class="text-left" style="border: 2px solid black;"><strong>Candidate Name</strong></td>
                <td class="text-left" style="border: 2px solid black;"><strong>CNIC</strong></td>
                <td class="text-left" style="border: 2px solid black;"><strong>Contact</strong></td>
                <td class="text-left" style="border: 2px solid black;"><strong>Email</strong></td>
            </tr>
        </thead>
        <tbody>';
        if($customers->count()>0)
        {
            foreach($customers as $key=> $list)
            {  $sr=$key+1;
                $output .='<tr>
                <td class="text-left" style="border: 2px solid black;" >'.$sr.'</td>
                <td class="text-left" style="border: 2px solid black;">'.$list->cand_name.'</td>
                <td class="text-left" style="border: 2px solid black;">'.$list->cand_bform.'</td>
                <td class="text-left" style="border: 2px solid black;" >'.$list->cand_mobile.'</td>
                <td class="text-left" style="border: 2px solid black;">'.$list->cand_email.'</td>
                </tr>';
            }
        }else{
            $output .='<tr><center>No record present against your search</center></tr>';  
        }
        $output .='</tbody></table>';
        $total=$customers->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Students List'
        ]);
        
    }
    //add customer

    public function addcustomer(Request $request){
        $fileName='';
        $file=$request->file('cust_image');
        if($file){
            $fileName=time().'.'.$file->getClientOriginalExtension();
            $file->move('storage/images/cust_supplier_images/',$fileName);
        }
        $custData=[
            'cust_name'=>$request->cust_name,
            'address'=>$request->address,
            'contact'=>$request->contact,
            'contact_person_one'=>$request->contact_person_one,
            'contact_person_two'=>$request->contact_person_two,
            'sec_contact'=>$request->sec_contact,
            'third_contact'=>$request->third_contact,
            'cnic'=>$request->cnic,
            'email'=>$request->email,
            'cust_image'=>$fileName,
            'fathername'=>$request->fathername,
            'area_id'=>$request->cust_area,
            'status'=>'Y',
            'type_id'=>$request->cust_type
        ];
        Customer::create($custData);
        
        return response()->json([
           'status'=>200
       ]);
    }

    //fetchcustomerdata
    public function fetchcustomersdata()
    {
        $cust=DB::table('customers')
        ->select('customers.id','customers.cust_image', 'customers.cust_name', 'customers.contact', 'types.type', 'areas.area')
        ->leftJoin('types','types.id','=','customers.type_id')
        ->leftJoin('areas','areas.id','=','customers.area_id')
        ->where('customers.status','=','Y')
        ->where('customers.id','>',1)
        ->get();
        $output='';
        if($cust->count()>0)
        {
            $output .='<table id="example1" class="display table-sm  table-bordered   w-100">
            <thead>
            <tr >
              <th >Sr#</th>
              <th >Customer Name</th>
              <th >Type</th>
              <th >Contact</th>
              <th >Area</th>
              <th >Action</th>  
            </tr>
          </thead>
          <tbody >';
          foreach($cust as $key=> $custdata)
          {  $sr=$key+1;
             $src="/user.webp";
             if($custdata->cust_image)
             {
                $src="storage/images/cust_supplier_images/$custdata->cust_image";
             }
              $output .='<tr>
              <td>'.$sr.'</td>

              <td>'.$custdata->cust_name.'</td>
              <td>'.$custdata->type.'</td>
              <td>'.$custdata->contact.'</td>
              <td>'.$custdata->area.'</td>
              <td>
                    <a href="#" id="'.$custdata->id.'" data-toggle="modal" data-target="#showcustmodal" title="" class="fa fa-eye   text-success mr-1 showIcon" data-original-title="View Task">
                    </a>
                    <a href="#" id="'.$custdata->id.'" data-toggle="modal" data-target="#editcustomerModal" title="" class="fa fa-edit   text-primary mr-1 editcustomericon" data-original-title="Edit Task">
                    </a>
                    <a href="#" id="'.$custdata->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger   ml-1 deletecustomericon" data-original-title="Remove">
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
    //edit Customer

    public function editcustomer(Request $request){
        $id=$request->id;
        $cust=Customer::find($id);
        return response()->json($cust);
    }

    //update employee
    public function updatecustomer(request $request) 
    {   
        $contact = Customer::select('contact')
        ->where('contact','=',$request->contact)
        ->where('id','!=',$request->cust_id)
        ->where('status','=','Y')
        ->count();
        $cnic = Customer::select('cnic')
        ->where('cnic','=',$request->cnic)
        ->where('id','!=',$request->cust_id)
        ->where('status','=','Y')
        ->latest('id')
        ->first();
        $email = Customer::select('email')
        ->where('email','=',$request->email)
        ->where('id','!=',$request->cust_id)
        ->where('status','=','Y')
        ->latest('id')
        ->first();
        if ($contact > 0)
        {
            return response()->json(["status"=>202]);
        }
        elseif($cnic && !empty($cnic->cnic))
        {
            return response()->json(["status"=>203]);
        }
        elseif($email && !empty($email->email))
        {
            return response()->json(["status"=>204]);
        }
        else
         {
            $cust=Customer::find($request->cust_id);
        $supp=Supplier::where('id','=',$cust->supp_id)->first();
        if($request->hasFile('cust_image'))
        {
            $file=$request->file('cust_image');
            $fileName=time().'.'.$file->getClientOriginalExtension();
            $file->move('storage/images/cust_supplier_images/',$fileName);
            if($cust->cust_image)
            {
              unlink('storage/images/cust_supplier_images/'.$cust->cust_image);
            }
        }
        else
        {
            $fileName=$cust->cust_image;
        }
        $custData=[
            'cust_name'=>$request->cust_name,
            'address'=>$request->address,
            'contact'=>$request->contact,
            'contact_person_one'=>$request->contact_person_one,
            'contact_person_two'=>$request->contact_person_two,
            'cnic'=>$request->cnic,
            'sec_contact'=>$request->sec_contact,
            'third_contact'=>$request->third_contact,
            'email'=>$request->email,
            'cust_image'=>$fileName,
            'fathername'=>$request->fathername,
            'area_id'=>$request->cust_area,
            'status'=>'Y',
            'type_id'=>$request->cust_type
         ];
         if($supp)
        {
            $suppData=
            [
                'supp_name'=>$request->cust_name,
                'address'=>$request->address,
                'contact'=>$request->contact,
                'sec_contact'=>$request->sec_contact,
                'third_contact'=>$request->third_contact,
                'email'=>$request->email,
                'supp_image'=>$fileName,
                'area'=>$request->cust_area,
                
            ];
            $supp->update($suppData);
        }
        $cust->update($custData);
        return response()->json([
            'status'=>200
        ]);
        }
        
    }

    //delete employee
    public function customerdelete(Request $request)
    {
        $id=$request->id;
        $cust=Customer::find($id);
        $custData=['status'=>'N'];
        $cust->update($custData);
        return response()->json([
            'status'=> 200
        ]);
    }

    //fetch customer for dropdown
    public function fetchdropcustomer()
    {
        $custoutput='';
        $customers=DB::table('tbl_candidates')
        ->where('tbl_candidates.cand_status','=','Y')
        ->select('tbl_candidates.*')
        ->get();
        $area = "";
        $custoutput.='<option value="">Please select</option>';
        foreach($customers as $cust_data)
        {
            
            $custoutput.='<option value="'.$cust_data->id.'">'.$cust_data->cand_name.'&nbsp;';
        }
        echo $custoutput;
    }
    //unique name
    public function uniquecustomercnic(Request $request)
    {
        $unique='unique';
      $cust=Customer::select('cnic')
      ->where('cnic','=',$request->cnic)
      ->where('status','=','Y')
      ->latest('id')->first();
      if($cust){
        $unique='non-unique';
      }
      return response()->json(['status'=>$unique]);
    }
    //unique cust_contact
    public function uniquecustomercontact(Request $request)
    {
        $unique='unique';
        $cust=Customer::select('contact')
        ->where('contact','=',$request->contact)
        ->where('status','=','Y')
        ->latest('id')->first();
        if($cust){
            $unique='non-unique';
        }
        return response()->json(['status'=>$unique]);
    }
    //unique cust_name

    //unique cust_mail
    public function uniquecustomermail(Request $request)
    {
        $unique='unique';
        $cust=Customer::select('email')
        ->where('email','=',$request->email)
        ->where('status','=','Y')
        ->latest('id')->first();
        if($cust){
            $unique='non-unique';
        }
        return response()->json(['status'=>$unique]);
    }

    //remove cust image
    public function remove_cut_img(Request $request)
    {
        $config=Customer::find($request->id);
        if($config->cust_image)
        {
            unlink('storage/images/cust_supplier_images/'.$config->cust_image);
        }
        $config->cust_image=null;
        $config->save();
        return response()->json(['status'=>200]);  
    }
   
    // show customer 
    public function show(Request $request)
    {
        $id = $request->id;
        $cust = Customer::find($id);
        $type = Type::where('id','=',$cust->type_id)->latest('id')->first();
        $area = Area::where('id','=',$cust->area_id)->latest('id')->first();
        return response()->json([
            "cust"=> $cust,
            "type"=> $type,
            "area"=> $area,
        ]);
    }
}
