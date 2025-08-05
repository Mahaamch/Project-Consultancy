<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblType;
class TypeController extends Controller
{
     // type index page
     public function index()
     {
         return view('Type.index');
     }
    
     //add Type
     public function addtype(Request $request){
         $type=[
             'type_name'=>$request->type_name,
             'type_status'=>'Y',
         ];
         TblType::create($type);
         return response()->json([
          'status'=>200
      ]);
     }
     //fetch Types
 
     public function fetchtypes(){
         $type=TblType::where('type_status','=','Y')->get();
         $type_data='';
         if($type->count()>0)
         {
             $type_data .='<table id="add-type" class="display table-bordered table-sm w-100  ">
             <thead>
                 <tr>
                     <th>Sr#</th>
                     <th>Degree Type</th>
                     <th>Action</th>
                 </tr>
             </thead>
             <tbody>';   
             foreach($type as $key=>$type_info)
             {
             $sr=$key+1;
             $type_data .='<tr>
             <td>'.$sr.'</td>
              <td>'.$type_info->type_name.'</td>
              <td>
                  <a href="#" id="'.$type_info->id.'" data-toggle="modal" data-target="#edittypeModal" title="" class="text-primary fa fa-edit mr-2 edittypeicon" data-original-title="Edit Task">
                  </a>
                  <a href="#" id="'.$type_info->id.'" data-toggle="tooltip" title="" class="text-danger ml-2 fa fa-trash deletetypeicon" data-original-title="Remove">
                  </a>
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
     //edit type
     public function edittype(Request $request){
         $id=$request->id;
         $type=TblType::find($id);
         return response()->json($type);
     }
     //update type
     public function updatetype(Request $request){
         $type=TblType::find($request->type_id);
         $type_Data=[
             'type_name'=>$request->type_name,
         ];
         $type->update($type_Data);
          return response()->json([
              'status'=>200
          ]);
     }
     //delete type
     public function typedelete(Request $request){
         $id=$request->id;
         $type=TblType::find($id);
         $type_Data=[
            'type_status'=>'N',
        ];
        $type->update($type_Data);
         return response()->json([
             'status'=> 200
         ]);
     }
    //for dropdown
    public function fetchtypedata()
    {
        $type=TblType::where('type_status','=','Y')->get();
        return response($type);
    }

    //unique cheque 
    public function uniquetype(Request $request)
    {
        $unique='unique';
        $type=TblType::where('type_name','=',$request->type_name)->where('type_status','=','Y')->first();
        if($type){$unique='non-unique';}
        return response()->json(['status'=>$unique]);
    }
}
