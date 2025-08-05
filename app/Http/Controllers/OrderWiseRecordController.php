<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Customer;

use Illuminate\Http\Request;
use App\Models\TblOrderComplete;
use App\Models\TblOrderdetail;


use App\Models\Product;
use App\Models\User;

use App\Models\CashRegister;
use App\Models\Category;
use App\Models\CustomerAccount;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\TblCashFlow;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderWiseRecordController extends Controller
{
    public function index(){
        return view('orderwiserecord.index');
    }
     public function fetchorderlist(request $request){
      if(Auth::user()->role=='Admin'){
        $orderlis = DB::table('tbl_order_completes')
        ->join('customers', 'customers.id', '=', 'tbl_order_completes.customer_id')
        ->join('areas', 'areas.id', '=', 'tbl_order_completes.area_id')
        ->select('tbl_order_completes.*', 'areas.area', 'customers.cust_name')
        ->get();
      }else{
        $orderlis = DB::table('tbl_order_completes')
        ->join('customers', 'customers.id', '=', 'tbl_order_completes.customer_id')
        ->join('users', 'users.id', '=', 'tbl_order_completes.user_id')
        ->join('areas', 'areas.id', '=', 'tbl_order_completes.area_id')
        ->where('tbl_order_completes.user_id','=',Auth::user()->id)
        ->select('tbl_order_completes.*', 'areas.area', 'customers.cust_name')
        ->get();

      }
      
    

      $output='';
      if($orderlis->count()>0)
      {
          $output .='<table id="fetch-orderrecord" class="display table-bordered table-sm  " style="width:100%">
          <thead>
          <tr>
            <th>Sr#</th>
            <th>Inovoice No</th>
            <th>Customer Name</th>
            <th>Area</th>
            <th>Action</th>  
          </tr>
        </thead>
        <tbody>';
        foreach($orderlis as $key=> $list)
       
  // Access the value associated with a specific ID
  
        {  $sr=$key+1;
         
          $output .='
          <tr p-0>
              <td >'.$sr.'</td>
              <td >'.$list->invoice_no.'</td>
              <td >'.$list->cust_name.'</td>
              <td >'.$list->area.'</td>
              <td >';
              if ($list->status == 'Complete') {
                $output .= ' <span class="badge badge-success"><strong>Order Completed</strong></span>';
            } else {
              $output .= '
              <form action="'.url('ordpointofsale').'" method="GET">
                  <button style=" background-color: transparent;border: none; padding: 0;" type="submit" title="" class="fa fa-spinner text-danger mr-1" data-original-title="View Task">
                      <input type="hidden" name="id" value="'.$list->invoice_no.'" />
                      <input type="hidden" name="user_id" value="'.$list->user_id.'" />
                  </button>
              </form>';
            
                
            }
            $output .= ' <a href="#" id="'.$list->id.'" data-toggle="modal" data-target="#showorderinvoice" title="" class="fa fa-eye text-primary mr-1 showIcon" data-original-title="View Task"></a>';
           ' </td>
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

     public function orderwiseinvc(request $request ){
        $id = $request->id;
    
        $output='';
        $subtotal =0;
       
       $orderrecord=TblOrderComplete::find($id);
       $bookername=user::where('id','=',$orderrecord->user_id)->latest('id')->first();
        $orderdetail = DB::table('tbl_orderdetails')
      ->join('tbl_order_completes','tbl_order_completes.invoice_no','=','tbl_orderdetails.invoice_no')
      ->join('products','products.id','=','tbl_orderdetails.product_id')
      ->where('tbl_orderdetails.invoice_no',$orderrecord->invoice_no)
      ->select('tbl_orderdetails.*','products.product_name','products.retailprice','products.fretailprice')
      ->get();
       $customer=Customer::where('id','=',$orderrecord->customer_id)->latest('id')->first();
       $area=Area::where('id','=',$orderrecord->area_id)->latest('id')->first();
        $output .='<table id="example" class="table table-bordered">
            <thead style="padding: 4px;">
                <tr style="padding: 4px;">
                    <th style="font-size:14px;padding: 4px;">Sr#</th>
                    <th style="font-size:14px;padding: 4px;">Product</th>
                    <th style="font-size:14px;padding: 4px;">Retail Price</th>
                    <th style="font-size:14px;padding: 4px;">Total Price</th>
                    <th style="font-size:14px;padding: 4px;">QTY</th>
                </tr>
            </thead>
          <tbody style="padding: 1px;">';
          foreach($orderdetail as $key=> $list)
          {  
            $sr=$key+1;
          
             


              $output .='<tr style="padding: 1px;">
              <td style="padding: 1px;">'.$sr.'</td>
              <td style="padding: 1px;">'.$list->product_name.'</td>
              <td style="padding: 1px;">'.$list->retailprice.'</td>
         <td style="padding: 1px;">'.$list->fretailprice.'</td>
              <td style="padding: 1px;">'.$list->qty.'</td>
             </tr>';
          }
          return response()->json([
            "output"=>$output,
            'area'=>$area,
            'customer'=>$customer,
             'orderrecord'=>$orderrecord,
             'bookername'=>$bookername
          ]);

     }
     public function orderprocess($id){
     
      $orderrecord=TblOrderComplete::find($id);
      // $custname=Customer::where('id','=',$orderrecord->customer_id)->latest('id')->first();
      // $areaname=Area::where('id','=',$orderrecord->area_id)->latest('id')->first();
    return view('orderwiserecord.process',compact('orderrecord'));
     }

     public function loadorderprocess(request $request){
     $invcno=$request->id;

     $output='';
     $subtotal='';
     $payable=0;
      $orderdetail = DB::table('tbl_orderdetails')
    ->join('tbl_order_completes','tbl_order_completes.invoice_no','=','tbl_orderdetails.invoice_no')
    ->join('products','products.id','=','tbl_orderdetails.product_id')
    ->where('tbl_orderdetails.invoice_no',$invcno)
    ->where('tbl_orderdetails.status','=','Y')
    ->where('tbl_orderdetails.user_id','=',Auth::user()->id)
    ->select('tbl_orderdetails.*','products.product_name','products.retailprice'
    ,'products.fretailprice','products.costprice')
    ->get();
    
    $output .= '<table class="table-bordered table-sm table-responsive" style="max-height: 264px; overflow-y: auto;" id="pos_table">
           <thead  class="sticky-top" style="border-bottom: 1px solid #dee2e6;">
               <tr>
                   <th style="width:10%">Item Name</th>
                   <th style="width:5%">QTY</th>
                   <th style="width:5%">Retail</th>
                   <th style="width:5%">Discount</th>
                   <th style="width:5%">Unit Price</th>
                   <th style="width:5%">Total Price</th>
                   <th style="width:5%">Action</th>
               </tr>
           </thead>
           <tbody class="cart-tbody">';
  

        foreach($orderdetail as $key=> $list)
        {  
          $sr=$key+1;
          $subtotal=$list->fretailprice * $list->qty;
          $payable += $subtotal;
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
       </center>
      </td>
          
           </tr>';
        }
        return response()->json([
          "output"=>$output,
          'payable'=>$payable
        ]);

     }


     public function addorderprocess(request $request){

      $orderprocess=new TblOrderdetail();
      $orderprocess->user_id=Auth::user()->id;
      $orderprocess->product_id=$request->prod_id;
      $orderprocess->invoice_no=$request->invoice_no;
      $orderprocess->qty=$request->purchase_qty;
      $orderprocess->total_price=$request->retail_price;
      $orderprocess->cost_price=$request->cost_price;
      $orderprocess->sub_total= $orderprocess->total_price*$orderprocess->qty;
      $orderprocess->status='Y';
      $orderprocess->save();
      $retailprice=DB::table('products')
      ->join('tbl_orderdetails','tbl_orderdetails.product_id','=','products.id')
      ->where('product_status','=','Y')
      ->select('products.*')
      ->latest('id')->first();
      $orderprocess->retail_price=$retailprice->retailprice;
      $orderprocess->save();
      return response()->json(['status'=>200]);
     }

   
     
   

     public function index1(request $request)
     {
      $customer=Customer::where('status','=','Y')->latest('id')->get();
         $invoice = $request->id;
  
         $user_id = $request->user_id;
         $register = CashRegister::select('id','status')->where('user_id',Auth::user()->id)->where('status','=','Open')->latest()->first();
         if(!$register)
         {
             return view('Sale.cashregister');
 
         }else{
      
         return view('Sale.pos_new',compact('invoice','customer','user_id'));
         }
     }

     public function loadorderprocesspos(request $request)
     {
      $validate=Product::where('id','=',$request->prod_id)->latest('id')->first();
      if(isset($validate->qty) == 0){
        return response()->json(['status'=>202]);
       }
       else if($request->qty > $validate->qty  ){
         
          return response()->json(['status'=>201]);
       }
      $sameproductload=TblOrderdetail::where('product_id','=',$request->prod_id)
      ->where('invoice_no','=',$request->invc_no)
      ->latest('id')->first();
      if($sameproductload){
        $id=$sameproductload->id;
        $orderdetail=TblOrderdetail::find($id);
       $qty=$request->qty; 
       $totalqty=$orderdetail->qty+ $qty;
       $orderdetail->qty=$totalqty;
       $orderdetail->sub_total=$orderdetail->qty* $orderdetail->total_price;
 
       $orderdetail->save();
        

      }
      else if($sameproductload == null){

        $getdiscount=Product::where('id','=', $request->prod_id)->latest('id')->first();
        $userid=TblOrderdetail::where('invoice_no','=',$request->invc_no)->where('status','=','Y')->latest('id')->first();
        $orderdetail=new TblOrderdetail();
        $orderdetail->product_id=$request->prod_id;
        $orderdetail->qty=$request->qty;
        $orderdetail->invoice_no=$request->invc_no;
        $orderdetail->user_id=$userid->user_id;
        $orderdetail->status='Y';
  
      $orderdetail->discount=$getdiscount->discount;
      $orderdetail->retail_price=$getdiscount->retailprice;
      $orderdetail->total_price=$getdiscount->fretailprice;
      $orderdetail->cost_price=$getdiscount->costprice;
      $orderdetail->uom_id=$request->uom;
      $orderdetail->sub_total=$orderdetail->qty* $orderdetail->total_price;
      $orderdetail->save();
     
      }
      return response()->json(['status'=>200]);

    
      
     }
     public function loadorderprocessposall(request $request){
      $invcno=$request->id;

      $output='';
      $subtotal='';
      $payable=0;
      if(Auth::user()->role=="Admin"){

      
      $orderdetail = DB::table('tbl_orderdetails')
      ->join('tbl_order_completes', 'tbl_order_completes.invoice_no', '=', 'tbl_orderdetails.invoice_no')
      ->join('products', 'products.id', '=', 'tbl_orderdetails.product_id')
      ->where('tbl_orderdetails.invoice_no', $invcno) // Applying a condition on invoice_no
      ->where('tbl_orderdetails.status', '=', 'Y') // Applying a condition on status // Applying a condition on user_id
      ->select('tbl_orderdetails.*', 'products.product_name', 'products.retailprice', 'products.fretailprice', 'products.costprice')
      ->get();
   
    }
    else{
        $orderdetail = DB::table('tbl_orderdetails')
        ->join('tbl_order_completes', 'tbl_order_completes.invoice_no', '=', 'tbl_orderdetails.invoice_no')
        ->join('products', 'products.id', '=', 'tbl_orderdetails.product_id')
        ->where('tbl_orderdetails.invoice_no', $invcno) // Applying a condition on invoice_no
        ->where('tbl_orderdetails.status', '=', 'Y') // Applying a condition on status
        ->where('tbl_orderdetails.user_id', '=', Auth::user()->id) // Applying a condition on user_id
        ->select('tbl_orderdetails.*', 'products.product_name', 'products.retailprice', 'products.fretailprice', 'products.costprice')
        ->get(); 
    }
   
  
     $output .= '<table class="table-bordered table-sm table-responsive" style="max-height: 264px; overflow-y: auto;" id="pos_table">
            <thead  class="sticky-top" style="border-bottom: 1px solid #dee2e6;">
                <tr style="padding:0px;">
                <th style="width:5%">Item Name</th>
                <th style="width:5%">QTY</th>
                <th style="width:5%">Retail</th>
                <th style="width:5%">Discount</th>
                <th style="width:5%">Unit Price</th>
                <th style="width:5%">Total Price</th>
                <th style="width:5%">Action</th>
                </tr>
            </thead>
            <tbody class="cart-tbody">';
   
 
         foreach($orderdetail as $key=> $list)
         {  
           $sr=$key+1;
           $subtotal=$list->fretailprice * $list->qty;
           $payable += $subtotal;
             $output .='<tr style="">
     
             <td style="width:5%;">'.$list->product_name.'</td>
             <td style="">
             <a href="#" class="text-danger fa fa-minus fa-xs minus-card mr-3" id="' .  $list->product_id  . '"></a>
             '.$list->qty.'
            
             <a href="#" class="text-success fa fa-plus fa-xs plus-card ml-4" id="' .  $list->product_id  . '"></a>
             </td>
             <td style="padding: 1px;">'.$list->costprice.'</td>
             <td style="padding: 1px;">'.$list->discount.'</td>
        <td style="padding: 1px;">'.$list->fretailprice.'</td>
        <td style="padding: 1px;">'.$subtotal.'</td>
        <td style="padding: 1px;">
        <center>
           <a id="'.$list->id.'" data-toggle="tooltip" title="" class=" mr-2 deleteicon" data-original-title="Remove">
           <i class="fas fa-trash text-danger" ></i>
            </a>
        </center>
       </td>
           
            </tr>';
         }
         return response()->json([
           "output"=>$output,
           'payable'=>$payable,
           'status'=>200
         ]);
     }


     public function plusincard(Request $request)
     {
         $pid=$request->id;
         $products = Product::find($pid);
        $order_detail=TblOrderdetail::where('product_id','=',$products->id)->latest('id')->first();
  
        if($products->qty == 0){
          return response()->json(['status'=>202]);
         }else if($order_detail->qty == $products->qty ){
            return response()->json(['status'=>203]);
         }
        
             if(isset($pid))
             {    
                 if($order_detail->qty < $products->qty || $order_detail->qty == $products->qty)
                 {
                    $qty= $order_detail->qty+=1; 
                     $total=$order_detail->total_price*$order_detail->qty;
                     $order_detail->sub_total=$total;
                    $order_detail->save();
                 }
             }
       
         return response()->json([
             'status'=>200
         ]);      
     }

     public function minusfromcard(Request $request)
     {
    
         $pid=$request->id;
         $products = Product::find($pid);
        $order_detail=TblOrderdetail::where('product_id','=',$products->id)->latest('id')->first();

        if($order_detail->qty == 1){
            return response()->json(['status'=>202]);
           }
            else if(isset($pid))
             {    
                 if($order_detail->qty < $products->qty || $order_detail->qty == $products->qty )
                 {
                    $qty= $order_detail->qty-=1; 
                    
                     $total=$order_detail->total_price*$order_detail->qty;
                     $order_detail->sub_total=$total;
                    $order_detail->save();
                 }
             }
       
         return response()->json([
             'status'=>200
         ]);      
     }

     public function fetchcustomer_info(request $request){
     $invc_no=$request->id;
     if(Auth::user()->role=='Admin'){

   
     $customerinfo=    DB::table('tbl_order_completes')
    ->join('tbl_orderdetails','tbl_orderdetails.invoice_no','=','tbl_order_completes.invoice_no')
    ->join('customer_accounts','customer_accounts.cust_id','=','tbl_order_completes.customer_id')
    ->join('customers','customers.id','=','tbl_order_completes.customer_id')
    ->where('tbl_order_completes.invoice_no',$invc_no)
    ->where('tbl_order_completes.status','=','Y')
    ->select('tbl_order_completes.*','customers.cust_name','customers.contact','customer_accounts.balance')
    ->latest('id')->first();
}else{
    $customerinfo=    DB::table('tbl_order_completes')
    ->join('tbl_orderdetails','tbl_orderdetails.invoice_no','=','tbl_order_completes.invoice_no')
    ->join('customer_accounts','customer_accounts.cust_id','=','tbl_order_completes.customer_id')
    ->join('customers','customers.id','=','tbl_order_completes.customer_id')
    ->where('tbl_order_completes.invoice_no',$invc_no)
    ->where('tbl_order_completes.status','=','Y')
    ->where('tbl_orderdetails.user_id','=',Auth::user()->id)
    ->select('tbl_order_completes.*','customers.cust_name','customers.contact','customer_accounts.balance')
    ->latest('id')->first();
}

 
     return response()->json($customerinfo);
     }


    public function salecheckoutcomplete(request $request){
        $sale="";
        $user_id=$request->user_id;
        $orderdetail=TblOrderdetail::where('user_id','=',$user_id)->where('status','=','Y')->get();
        $orderdetails = DB::table('tbl_orderdetails')
        ->join('products', 'products.id', '=', 'tbl_orderdetails.product_id')
        ->join('tbl_order_completes', 'tbl_order_completes.invoice_no', '=', 'tbl_orderdetails.invoice_no') // Applying a condition on user_id
        ->where('tbl_orderdetails.status', '=', 'Y')
        ->where('tbl_orderdetails.user_id', '=',  Auth::user()->id) 
        ->select('tbl_orderdetails.*', 'products.product_name', 'tbl_order_completes.invoice_no')
        ->get();
        $invoice_no=$request->invoice_no;
        $totalcost=0;
        $prev_balance=$request->prev_balance;
        $cal_net_payable=$request->net_payable-$prev_balance;
        $payment_amount = intval($request->payment_amount);
        $balance = $cal_net_payable - $payment_amount;
        $checkboxValue = $request->checkboxvalue;
        $builty_no = $request->builty_no;
        $vehicle_no = $request->vehicle_no;
        $address = $request->address;
        if($payment_amount =="0")
        {
            return response()->json(['status'=>201]);
        }
        else
        {
           
            foreach ($orderdetail as $item) 
            {
                $totalcost += $item->cost_price * $item->qty;
            }
            if($checkboxValue == 'Yes')
            {
                if(!$builty_no)
                {
                    return response()->json(['status'=>203]);
                }
                else
                {
                    $sale = new Sale();
                    $sale->user_id = Auth::user()->id;
                    $sale->sale_date = Carbon::now();
                    $sale->cust_id = $request->cust_id;
                    $sale->invoice_no = $invoice_no;
                    $sale->discount = $request->discount_amount;
                    $sale->order_total = $request->order_total;
                    $sale->total_amount = $cal_net_payable;
                    // $sale->total_amount = $request->net_payable;
                    $sale->payment_amount = $request->payment_amount;
                    // $sale->change_amount = $request->change_amount;
                    $sale->change_amount =$request->payment_amount - $cal_net_payable;
                    // $sale->profit = $request->net_payable - $totalcost;
                    $sale->profit = $cal_net_payable - $totalcost;
                    $sale->status = "Complete";
                    $sale->payment_method = "Cash";
                    $sale->builty_no = $builty_no;
                    $sale->vehicle_no = $vehicle_no;
                    $sale->address = $address;
                    $sale->save();
                }
            }
            else
            {
                $sale = new Sale();
                $sale->user_id = Auth::user()->id;
                $sale->sale_date = Carbon::now();
                $sale->cust_id = $request->cust_id;
                $sale->invoice_no = $invoice_no;
                $sale->discount = $request->discount_amount;
                $sale->order_total = $request->order_total;
                $sale->total_amount = $cal_net_payable;
                // $sale->total_amount = $request->net_payable;
                $sale->payment_amount = $request->payment_amount;
                // $sale->change_amount = $request->change_amount;
                $sale->change_amount =$request->payment_amount - $cal_net_payable;
                // $sale->profit = $request->net_payable - $totalcost;
                $sale->profit = $cal_net_payable - $totalcost;
                $sale->status = "Complete";
                $sale->payment_method = "Cash";
                $sale->save();
            }
       
      
            //adding to sale details
            foreach ($orderdetails as $item)
            {
                $total_cost=$item->cost_price*$item->qty;
                $total_fretail=$item->total_price*$item->qty;
                $profit=$total_fretail-$total_cost;
                $saledetail = new SaleDetail();
                $saledetail->invoice_no = $invoice_no;
                $saledetail->product_id = $item->product_id;
                $saledetail->customer_id = $request->cust_id;
                $saledetail->product_name = $item->product_name;
                $saledetail->discount = $item->discount;
                $saledetail->qty = $item->qty;
                $saledetail->cost_price = $item->cost_price;
                $saledetail->retail_price = $item->retail_price;
                $saledetail->fretail_price = $item->total_price;
                $saledetail->total_costprice =  $totalcost;
                $saledetail->total_fretailprice =  $total_fretail;
                $saledetail->profit =  $profit;
                $saledetail->user_id = $item->user_id;
                $saledetail->status =  "Complete";
                $saledetail->save();
                $product=Product::find($item->product_id);
            
                $product->qty -= $item->qty;
                $product->f_equivalent -= $product->equivalent * $item->qty;
                $product->save();
            }

            $invoiceno = DB::table('tbl_order_completes')
            ->where('tbl_order_completes.invoice_no', '=', $request->hidden_invoice_no)
            ->where('tbl_order_completes.status', '=', 'Y')
            ->orWhere('tbl_order_completes.status', '=', 'Complete')
            ->latest('id')
            ->first();
            
            $status_update=TblOrderComplete::where('invoice_no','=',$request->hidden_invoice_no)->latest('id')->first();
            $status_update->status='Complete';
            $status_update->save(); 

            //accounts
            $cust_account=new CustomerAccount();
            $cust_account->total_bill_amount=$cal_net_payable;
            $cust_account->paid_amount=$request->payment_amount;
            $cust_account->cust_invoice_no=$invoice_no;
            $cust_account->cust_id=$request->cust_id;
            $cust_account->payment_method="By Cash";
            $cust_account->payment_type="Sale Order";
            $cust_account->balance=$balance;
            $cust_account->cust_acc_date=Carbon::now();
            $cust_account->save();   
            $customer  = Customer::where('id','=',$request->cust_id)->latest('id')->first();
        
            // add data into tblcashflow 
            $cashflow = new TblCashFlow();
            $cashflow->invoice_no = $invoice_no;
            $cashflow->total = $cal_net_payable;
            $cashflow->cash_in = $request->payment_amount;
            $cashflow->cash_out = 0;
            $cashflow->party = $customer ->cust_name;
            $cashflow->type = 'Sale';
            $cashflow->date = Carbon::now()->format('Y-m-d');
            $cashflow->balance = $cal_net_payable - $request->payment_amount;
            $cashflow->save();
            return response()->json(['status'=>200]);
        }
    }

    public function fetch_prods(Request $request)
    {         
        $id = $request->id;
        $prodoutput = '';
        $prodcuts = '';
        if ($id == "") {
            $products = Product::select('id','product_name','UPC_EAN','product_image')->where('product_status','=','Y')->get();
        } else {
            $products = Product::select('id','product_name','UPC_EAN','product_image')->where('cat_id','=',$id)->where('product_status','=','Y')->get();
        }
        foreach($products as $prod_data) {
            $src="";
            if($prod_data->product_image) {
                $src="storage/images/product_images/$prod_data->product_image";
            } else {
                $src="/assets/img/default.png";
            }
            $prodoutput .= '<div class="col-md-12 mb-2" style="padding: 0; margin: 0;">
            <div class="card card-round" style="padding: 0; margin: 0;">
                <div class="card-body" style="display: flex; align-items: center; padding: 0; margin: 0;">
                    <a href="#" id="' . $prod_data->id . '" class="addgridcard" style="display: flex; align-items: center; text-decoration: none; padding: 0; margin: 0;">
                        <div class="avatar" style="margin-right: 10px; padding: 0; margin: 0;">
                            <img src="' . $src . '" class="img-fluid avatar-img rounded" alt="" style="padding: 0; margin: 0;">
                        </div>
                        <div style="flex: 1; padding: 0; margin: 0;">
                            <div style="padding: 0; margin: 0;">&nbsp;&nbsp;&nbsp;
                                <span style="font-size: 14px;" class="addgridcard">' . $prod_data->product_name . '</span>
                            </div>
                            <div style="padding: 0; margin: 0;">&nbsp;&nbsp;&nbsp;
                                <span style="font-size: 14px;" class="addgridcard">' . $prod_data->UPC_EAN . '</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>';
        }
        echo '<div class="row" style="margin-left: 0; margin-right: 0;">'.$prodoutput.'</div>';
    }

    public function fetch_all()
    {
    $catoutput='<option value="">--Select Category--</option>';
    $prodoutput='';
    $custoutput='';
    $categories=Category::select('id','cat_name')->where('cat_status','=','Y')->get();
    $customers=Customer::select('id','cust_name')->where('status','=','Y')->get();
    $products=Product::select('id','product_name','UPC_EAN','product_image')->where('product_status','=','Y')->get();

    foreach($products as $prod_data)
    {
        $src="";
         if($prod_data->product_image)
         {
            $src="storage/images/product_images/$prod_data->product_image";
         }
         else{
            $src="/assets/img/default.png";
         }
         $prodoutput .= '<div class="col-md-12 mb-2" style="padding: 0; margin: 0;">
         <div class="card card-round" style="padding: 0; margin: 0;">
             <div class="card-body" style="display: flex; align-items: center; padding: 0; margin: 0;">
                 <a href="#" id="' . $prod_data->id . '" class="addgridcard" style="display: flex; align-items: center; text-decoration: none; padding: 0; margin: 0;">
                     <div class="avatar" style="margin-right: 10px; padding: 0; margin: 0;">
                         <img src="' . $src . '" class="img-fluid avatar-img rounded" alt="" style="padding: 0; margin: 0;">
                     </div>
                     <div style="flex: 1; padding: 0; margin: 0;">
                         <div style="padding: 0; margin: 0;">&nbsp;&nbsp;&nbsp;
                             <span style="font-size: 14px;" class="addgridcard">' . $prod_data->product_name . '</span>
                         </div>
                         <div style="padding: 0; margin: 0;">&nbsp;&nbsp;&nbsp;
                             <span style="font-size: 14px;" class="addgridcard">' . $prod_data->UPC_EAN . '</span>
                         </div>
                     </div>
                 </a>
             </div>
         </div>
     </div>';
    }
    foreach($categories as $cat_data)
    {$catoutput.='<option value="'.$cat_data->id.'">'.$cat_data->cat_name.'</option>';}
    foreach($customers as $cust_data)
    {$custoutput.='<option value="'.$cust_data->id.'">'.$cust_data->cust_name.'</option>';}
    
    return response()->json([
     'categories'=>$catoutput,
     'customers'=>$custoutput,
     'products'=>$prodoutput,
    ]);
    }


    public function fetchcust(Request $request)
    {
        $cust_info=Customer::select('cust_name','contact','id')->where('id','=',$request->id)->where('status','=','Y')->first();
   
        return response()->json($cust_info);
    }

    public function addtocard_list_prod(request $request){
      $id=Product::find($request->id);

      $sameproductload=TblOrderdetail::where('product_id','=',$request->id)
      ->where('invoice_no','=',$request->invc_no)
      ->where('status','=','Y')
      ->latest('id')->first();
      
 

      if($sameproductload){
        $id=$sameproductload->id;
     
       $orderdetail=TblOrderdetail::find($id);
    
       $qty=1; 
       $totalqty =$orderdetail->qty+ $qty;
       $orderdetail->qty=$totalqty;
       $orderdetail->sub_total=$orderdetail->qty* $orderdetail->total_price;
       $orderdetail->save();
       return response()->json(['status'=>200]);

      }
      else if($sameproductload == null){
        
           $count=TblOrderComplete::where('invoice_no','=',$request->invc_no)->latest('id')->first();
           $userid=TblOrderdetail::where('invoice_no','=',$request->invc_no)->where('status','=','Y')->latest('id')->first();
    
        if($count == null){
        $ordercomplete=new TblOrderComplete();
        $ordercomplete->invoice_no=$request->invc_no;
        $ordercomplete->customer_id=$request->cust_id;
        $ordercomplete->user_id=$userid->user_id;
        $ordercomplete->date=Carbon::now()->format('Y-m-d');
        $ordercomplete->status='Y';
        $ordercomplete->save();
  
        }
   
        $getdiscount=Product::where('id','=', $request->id)->latest('id')->first();
        $user_id=TblOrderdetail::where('invoice_no','=',$request->invc_no)->where('status','=','Y')->latest('id')->first();
        $newqty = 1;
        $orderdetail=new TblOrderdetail();
        $orderdetail->product_id=$request->id;
        $orderdetail->qty+= $newqty;
        $orderdetail->invoice_no=$request->invc_no;
        $orderdetail->user_id=$user_id->user_id;
        $orderdetail->status='Y';
        $orderdetail->discount=isset($getdiscount->discount);
        $orderdetail->retail_price=isset($getdiscount->retailprice);
        $orderdetail->total_price=isset($getdiscount->fretailprice);
        $orderdetail->cost_price=isset($getdiscount->costprice);
        $orderdetail->uom_id=isset($getdiscount->uom_id);
        $orderdetail->sub_total=$newqty* isset($getdiscount->fretailprice);
        $orderdetail->save();
      return response()->json(['status'=>200]);
   
      }
    
     
     }


     public function redirect_orderlist()
{
    // Perform necessary logic

    // Redirect to AJAX endpoint
    return response()->json(['redirect' => 'orderwiserecord']);
}

public function delete(request $request){
    $id=$request->id;
    $deleteorder=TblOrderdetail::find($id);
    $deleteorder->delete();
    return response()->json(['status'=>200]);

}

    }
    
  