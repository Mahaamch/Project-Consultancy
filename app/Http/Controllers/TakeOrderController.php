<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Area;
use App\Models\Product;
use App\Models\TblTakeOrder;
use Carbon\Carbon;
use App\Models\Type;
use App\Models\Supplier;
use App\Models\TblOrderComplete;
use App\Models\TblOrderdetail;
use App\Models\InvoiceNo;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class TakeOrderController extends Controller
{
   public function index(){

      $customer = Customer::where('status','=','Y')->get();
      $area = Area::where('area_status','=','Y')->get();
      $type = Type::where('type_status','=','Y')->get();
      $supplier = Supplier::where('status','=','Y')->get();
      $mytime=Carbon::now()->format('Y-m-d');
     
    $product=Product::where('product_status','=','Y')->get();
    return view('takeorder.index',compact('customer','product','mytime','area','type','supplier'));
   }

   public function store(request $request){
      $validate=Product::where('id','=',$request->product_id)->latest('id')->first();
      $sameproduct=TblTakeOrder::where('product_id','=',$request->product_id)->latest('id')->first();
      if($validate->qty == 0){
       return response()->json(['status'=>400]);
      }
      else if($request->qty > $validate->qty){
         return response()->json(['status'=>404]);
      }else if($sameproduct){
         $id=$sameproduct->id;
       $order=TblTakeOrder::find($id);
       $qty=$order->qty; 
       $qty1=$request->qty;
       $totalqty=$qty1+$qty;
       $order->qty=$totalqty;
       $order->save();
       return response()->json(['status' => 200 ]);
      }
      else{


   
    $order=new TblTakeOrder();
    $order->user_id=Auth::user()->id;
    $order->qty=$request->qty;
    $order->product_id=$request->product_id;
    $order->retail_price=$request->retail_price;
    $order->total_price=$request->total_price;
    $order->order_status='Y';
   $order->save();
    return response()->json(['status' => 200 ]);
   }
}

public function fetchorder(Request $request)
{
   $cart = DB::table('tbl_take_orders')
   ->join('products','products.id','=','tbl_take_orders.product_id')
   ->where('tbl_take_orders.order_status','=','Y')
   ->where('tbl_take_orders.user_id','=',Auth::user()->id)
   ->select('tbl_take_orders.*','products.product_name','products.retailprice'
   ,'products.fretailprice','products.costprice')
   ->get();
  
   $output="";
   $subtotal='';
   foreach($cart as $key=> $list)
   {
      $sr=$key+1;
      $subtotal=$list->fretailprice * $list->qty;
         $output .='<tr style="padding: 1px;">
         <td style="padding: 1px;">'.$list->product_name.'</td>
         <td style="padding: 1px;">'.$list->qty.'</td>
         <td style="padding: 1px;">'.$list->costprice.'</td>
         <td style="padding: 1px;">'.$list->retailprice.'</td>
         <td style="padding: 1px;">'.$list->fretailprice.'</td>
         <td style="padding: 1px;">'.$subtotal.'</td>
         <td style="padding: 1px;">
           <center>
              <a id="'.$list->id.'" data-toggle="tooltip" title="" class="btn btn-sm btn-danger mr-2 deleteicon" data-original-title="Remove">
              <i class="fas fa-trash" style="color:white"></i>
               </a>
               <a href="#" id="'.$list->id.'" data-toggle="modal" data-target="#editmodal" title=""  class="btn btn-sm btn-success mr-2 editicon" data-original-title="View Task">
               <i class="fas fa-pencil" style="color:white"></i>
               </a>
           </center>
          </td>

         </tr>';
     }
    
     return response()->json([
   
       "output"=>$output,
      
     ]);
   
}
 

public function ordercomplete(request $request){
   
   $new_qty =0;

        $ordercount = TblTakeOrder::count();
        if ($ordercount > 0)
        {
            //Insert into trade table
            $order = new TblOrderComplete();
            $order->user_id = Auth::user()->id;
            $order->invoice_no = $request->invoice_no;
            $order->customer_id = $request->customer_id;
            $order->area_id = $request->area_id;
            $order->date = $request->date;
            $order->status = 'Y';
            $order->save();
            //get data from temp Trade
                $temptrade = DB::table('products')
            ->join('tbl_take_orders','tbl_take_orders.product_id','=','products.id')
            ->where('products.product_status','=','Y')
            ->select('products.*','tbl_take_orders.qty' 
            ,'tbl_take_orders.product_id'  ,'tbl_take_orders.total_price'  ,'tbl_take_orders.retail_price')
            ->get();
            //store data into Trade detail Table
            foreach($temptrade as $list)
            {
                $orderdetail = new TblOrderdetail();
                $orderdetail->user_id = Auth::user()->id;
                $orderdetail->invoice_no = $request->invoice_no;
                $orderdetail->product_id = $list->product_id;
                $orderdetail->qty = $list->qty;
                $orderdetail->retail_price = $list->retailprice;
                $orderdetail->cost_price = $list->costprice;
                $orderdetail->total_price = $list->fretailprice;
                $orderdetail->discount = $list->discount;
                $orderdetail->sub_total =   $orderdetail->total_price*$orderdetail->qty;
                $orderdetail->status = 'Y';
                $orderdetail->save();
                //update from Product table
               //  $product = Product::where('id',$list->product_id)->latest('id')->first();
               //  $new_qty =$product->qty - $orderdetail->qty;
               //  $product->qty = $new_qty;
               //  $product->save();
                
            }
         
            $temp_trade = TblTakeOrder::get();
            foreach ($temp_trade as $list)
            {
                $list->delete();
            }
            return response()->json(["status"=>200]);
        }
        else
        {
            return response()->json(["status"=>202]);
        }
  
}

public function orderinvoice_generator()
{
   $count=InvoiceNo::count();
   if($count==0)
   { 
    $add_inv=new InvoiceNo;
    $add_inv->order_no=1;
    $add_inv->save();

   }else if($count==1)
   {
    $add_inv=InvoiceNo::first();
   
    $add_inv->order_no = $add_inv->order_no+1;
    $add_inv->update();
   }
   $inv_no=InvoiceNo::select('order_no')->first();
   return response()->json($inv_no);
}



  

   public function delete(request $request){
      $id=$request->id;
      $order=TblTakeOrder::find($id);
      $order->delete();
      return response()->json(['status'=>200]);
   }


   public function fetcharea(request $request){
   $customer=Customer::where('id','=',$request->id)->latest('id')->first();

    $data =Area::where('id','=',$customer->area_id)->where('area_status','=','Y')
    ->get();


   
    return response()->json([
      'data'=>$data,
      'customer'=>$customer
    ]);

   }

   public function fetchproductdata(request $request){
      $data =Product::where('id','=',$request->id)->where('product_status','=','Y')
      ->latest('id')->first();
      return response()->json($data);
 
   }


   public function edit(request $request){
      $id=$request->id;
      $takeorder=TblTakeOrder::find($id);
      $product=Product::where('id','=',$takeorder->product_id)->latest('id')->first();
      return response()->json([
         'product'=>$product,
         'takeorder'=>$takeorder
      ]);
   }

  public function update(request $request){
      $id=$request->order_id;
      $order=TblTakeOrder::find($id);
      $order->qty=$request->qty;
      $order->product_id=$request->product_id;
      $order->retail_price=$request->retail_price;
      $order->total_price=$request->total_price;
      $order->order_status='Y';
      $order->save();
      return response()->json(['status'=>200]);

  }

}
