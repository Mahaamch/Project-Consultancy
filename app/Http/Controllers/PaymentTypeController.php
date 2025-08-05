<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblPaymentType;
use App\Models\InvoiceNo;
use Illuminate\Support\Facades\Auth;
class PaymentTypeController extends Controller
{
    public function index()
    {
        return view('paymenttype.index');
    }
    //add type
    public function addType(Request $request){
        $name = TblPaymentType::where('type_name',$request->type_name)->where('status','Y')->count();
        if($name > 0)
        {
            return response()->json([
                'status' => 201,
            ]);
        }
        else
        {
            $count=InvoiceNo::count();
            if($count==0)
            { 
                $add_inv=new InvoiceNo;
                $add_inv->invoice_no=1;
                $add_inv->save();
            }else if($count==1)
            {
                $add_inv=InvoiceNo::first();
                $add_inv->payment_type_reg_no = $add_inv->payment_type_reg_no+1;
                $add_inv->update();
            }
            $inv_no=InvoiceNo::select('payment_type_reg_no')->first();
            $type=new TblPaymentType;
            $type->user_id = Auth::user()->id;
            $type->reg_no='PT-'.$inv_no->payment_type_reg_no;
            $type->type_name=$request->type_name;
            $type->status='Y';
            $type->save();
            return response()->json([
               'status'=>200
           ]);
        }
    }

    public function fetchTypes(){
      
        $type=TblPaymentType::where('status','=','Y')->get();
        $type_data='';
        if($type->count()>0)
        {
            $type_data .='<table id="example" class="table-sm table-condensed lines" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
                <tr style="padding: 1px;" class="lines">
                    <th class="text-center lines" style="padding: 1px;">Sr#</th>
                    <th class="text-center lines" style="padding: 1px;">Registration Code</th>
                    <th class="text-center lines" style="padding: 1px;">Payment Type</th>
                    <th class="text-center lines" style="padding: 1px;">Action</th>
                </tr>
            </thead>
            <tbody>';   
            foreach($type as $key=>$type_info)
            {
            $sr=$key+1;
            $type_data .='<tr style="padding: 1px;" class="lines">
            <td class="text-left lines" style="padding: 1px;">'.$sr.'</td>
             <td class="text-left lines" style="padding: 1px;">'.$type_info->reg_no.'</td>
             <td class="text-left lines" style="padding: 1px;">'.$type_info->type_name.'</td>
             <td class="text-center lines" style="padding: 1px;">
                <!-- Action buttons dropdown -->
                <div class="btn-group">
                    <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                        Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-left p-2">
                        <!-- Edit Type action -->
                        <a href="#" id="' . $type_info->id . '" data-toggle="modal" data-target="#editTypeModal" title="Edit Task" class="d-flex align-items-center text-primary edittypeicon" data-original-title="Edit Task">
                            <i class="fa fa-edit mr-2"></i> Edit Type
                        </a>
                        
                        <!-- Delete Type action -->
                        <a href="#" id="' . $type_info->id . '" data-toggle="tooltip" title="Remove" class="d-flex align-items-center text-danger deletetypeicon" data-original-title="Remove">
                            <i class="fa fa-trash mr-2"></i> Delete Type
                        </a>
                    </div>
                </div>
            </td>

            </tr>';
            }
            $type_data .='</tbody></table>';
            echo $type_data;
        }
        else 
        {
          echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
     }
    //editarea
    public function editType(Request $request){
        $id=$request->id;
        $type=TblPaymentType::find($id);
        return response()->json($type);
    }
    //update area
    public function updateType(Request $request){
        $name = TblPaymentType::select('type_name')
        ->where('type_name','=',$request->type_name)
        ->where('id','!=',$request->bank_id)
        ->where('status','=','Y')
        ->count();
        
        $name = TblPaymentType::where('type_name',$request->type_name)->where('status','Y')->where('id','!=',$request->type_id)->count();

        if ($name > 0)
        {
            return response()->json(["status"=>202]);
        }
        else {
            $fileName='';
            $id = $request->type_id;
            $type=TblPaymentType::find($id);
            $type_Data=
            [
            'type_name'=>$request->type_name,
            ];
            $type->update($type_Data);
            return response()->json([
                'status'=>200
            ]);
           }
    }
    //deletrearea
    public function typedelete(Request $request){
        $id=$request->id;
        $type=TblPaymentType::find($id);
        $type_Data=[
            'status'=>'N',
        ];
        $type->update($type_Data);
        return response()->json([
            'status'=> 200
        ]);
    }
    //for dropdowns

    public function fetchtypedata()
    {
        $type=TblPaymentType::where('status','=','Y')->get();
        return response($type);   
    }
    //unique validation
    public function uniquetype(Request $request)
    {
        $unique=1;
        $type=TblPaymentType::where('type_name','=',$request->type_name)->where('status','=','Y')->first();
        if($type){$unique=0;}
        return response()->json(['status'=>$unique]);
    }
    public function registration_generator()
    {
       $count=InvoiceNo::count();
       if($count==0)
       { 
        $add_inv=new InvoiceNo;
        $add_inv->invoice_no=1;
        $add_inv->save();
       }else if($count==1)
       {
        $add_inv=InvoiceNo::first();
        $add_inv->payment_type_reg_no = $add_inv->payment_type_reg_no+1;
        $add_inv->update();
       }
       $inv_no=InvoiceNo::select('payment_type_reg_no')->first();
       return response()->json($inv_no);
    }
}
