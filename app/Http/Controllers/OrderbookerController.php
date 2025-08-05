<?php

namespace App\Http\Controllers;
use App\Models\Area;
use App\Models\TblOrderBooker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class OrderbookerController extends Controller
{
  public function index(){
    $areas=Area::where('area_status','=','Y')->get();
    return view('booker.index',compact('areas'));
  }
  public function store(Request $request)
  {
    $validate=User::where('email','=',$request->email)->latest('id')->first();
    if($validate){
    return response()->json(['status'=>202]);
    }
    else{

    
      $image_path = '';
  
      if ($request->hasFile('pic')) {
          $file = $request->file('pic');
          $extension = $file->getClientOriginalExtension();
          $filename = time().'.'.$extension;
          $file->move('Booker/', $filename);
          $image_path = $filename;
      }
  
      $orderbooker = new User();
      $orderbooker->name = $request->name;
      $orderbooker->email = $request->email;
      $orderbooker->contact = $request->contact1;
      $orderbooker->cnic = $request->cnic;
      $orderbooker->role = 'Order Booker';
      $areas = $request->input('areas');
      $string = implode(',', $areas);
      $orderbooker->area = $string;
  
      $orderbooker->pic = $image_path;
      if($request->password != $request->confirmPassword){
        return response()->json(['status'=>404]);
      }else{
        $orderbooker->password = Hash::make($request->password);
      }
   
      $orderbooker->user_status = 'Y';
      $orderbooker->save();
  
      return response()->json(['status' => 200]);
    }
  }
  
  public function fetchorderbooker(){

$orderbooker = DB::table('users')
    ->where('users.user_status', 'Y')
    ->where('role','=','Order Booker')
    ->get();


    $output='';
    if($orderbooker->count()>0)
    {
        $output .='<table id="fetch-orderbooker" class="display table-bordered table-sm  " style="width:100%">
        <thead>
        <tr>
          <th>Sr#</th>
          <th>Name</th>
          <th>Contact</th>
          <th>Action</th>  
        </tr>
      </thead>
      <tbody>';
      foreach($orderbooker as $key=> $list)
     
// Access the value associated with a specific ID

      {  $sr=$key+1;
       
        $output .='
        <tr p-0>
            <td >'.$sr.'</td>
         
            <td >'.$list->name.'</td>
            <td >'.$list->contact.'</td>
            <td >
            <a href="#" id="'.$list->id.'" data-toggle="modal" data-target="#showmodal" title="" class="fa fa-eye   text-success mr-1 showIcon" data-original-title="View Task">
                </a>

                <a href="#" id="'.$list->id.'" data-toggle="modal" data-target="#editmodal" title=""  class="text-primary fa fa-edit mr-1 editbookericon" data-original-title="View Task">
                </a>
             
                <a href="#" id="'.$list->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger ml-1 deletebookericon" data-original-title="Remove">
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

public function edit(request $request){
  $id=$request->id;
  $booker=User::find($id);
  return response()->json($booker);
}

public function update(request $request){
  $id=$request->booker_id;
  $orderbooker=User::find($id);
  $image_path = '';
  
      if ($request->hasFile('pic')) {
          $file = $request->file('pic');
          $extension = $file->getClientOriginalExtension();
          $filename = time().'.'.$extension;
          $file->move('Booker/', $filename);
          $image_path = $filename;
      }
  

      $orderbooker->name = $request->name;
      $orderbooker->email = $request->email;
      $orderbooker->contact = $request->contact1;
      $orderbooker->cnic = $request->cnic;
      $orderbooker->role = 'Order Booker';
      $areas = $request->input('areas');
      $string = implode(',', $areas);
      $orderbooker->area = $string;
  
      $orderbooker->pic = $image_path;
      $orderbooker->password = Hash::make($request->password);
   
  
      if($request->pic){
        $orderbooker->pic = $image_path;
      }
      $orderbooker->user_status = 'Y';
      $orderbooker->save();
  
      return response()->json(['status' => 200]);
}

public function delete(request $request){
  $id=$request->id;
  $booker=User::find($id);
  $booker->user_status='N';
  $booker->save();
  return response()->json(['status'=>200]);
}

public function view(request $request){
  $id=$request->id;
  $booker=User::find($id);
  return response()->json($booker);
}
}
