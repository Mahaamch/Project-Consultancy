<?php

namespace App\Http\Controllers;
use Milon\Barcode\DNS1D;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\TblSaleCustomer;
use App\Models\InvoiceNo;
use App\Models\TblDispatchDetail;
use App\Models\TblDispatch;
use App\Models\CashRegister;
use App\Models\CustomerAccount;
use App\Models\SaleReturn;
use App\Models\SaleReturnDetail;
use App\Models\ChequeInfo;
use App\Models\TblCashFlow;
use App\Models\InvoiceConfig;
use App\Models\TblBusinessDetails;
use App\Models\TblTransporter;
use App\Models\TblTransporterAccount;
use App\Models\TblLabour;
use App\Models\TblLabourAccount;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
class SaleController extends Controller
{
    //auto complete
    public function autocomplete(Request $request)
    {
        $term=$request->term;
        $data=DB::table('products')
        ->leftjoin('u_o_m_s', 'u_o_m_s.id', '=', 'products.uom_id')
        ->select('products.id','products.product_name', 'products.UPC_EAN', 'products.product_image','products.qty','products.expirydate', 'products.fretailprice','products.costprice','products.product_status','products.sub_uom','products.master_uom','products.sub_price','products.equivalent','products.f_equivalent','products.have_sub_uom','u_o_m_s.uom_name','u_o_m_s.id as uom_id')
        ->where('products.product_name','LIKE','%'.$term.'%')
        ->orWhere('products.UPC_EAN','LIKE','%'.$term.'%')
        ->orWhere('products.id','LIKE','%'.$term.'%')
        ->where('products.product_status','=','Y')
        ->get();
        $results = []; // Initialize the results array
        foreach ($data as $key => $v) {
            if ($v->product_status == 'Y')
            {
                $results[]=array('value'=>$v->UPC_EAN,'label'=>$v->UPC_EAN ." | \n  ".$v->product_name." | \n  ".$v->fretailprice,'prod_name'=>$v->product_name,'prod_price'=>$v->fretailprice,'cost_price'=>$v->costprice,'prod_id'=>$v->id,'expiry_date'=>$v->expirydate,'qty'=>$v->qty,'uom_name'=>$v->uom_name,'sub_uom'=>$v->sub_uom,'sub_price'=>$v->sub_price,'master_uom'=>$v->master_uom,'equivalent'=>$v->equivalent,'f_equivalent'=>$v->f_equivalent,'have_sub_uom'=>$v->have_sub_uom,'uom_id'=>$v->uom_id);  
            }
        }
        return response()->json($results);
    }    
    public function cashregister()
    {
        return view('sale.cashregister');
    }
    //pos index

    public function index()
    {
        $register = CashRegister::select('id','status')->where('user_id',Auth::user()->id)->where('status','=','Open')->latest()->first();
        $labours = TblLabour::where('status','Y')->get();
        if(!$register)
        {
            return view('Sale.cashregister');

        }else{

            return view('Sale.pos',compact('labours'));
        }
    }
    // invoice generator
    public function invoice_generator()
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
        $add_inv->invoice_no = $add_inv->invoice_no+1;
        $add_inv->update();
       }
       $inv_no=InvoiceNo::select('invoice_no')->first();
       return response()->json($inv_no);
    }
    public function saledispatchinvoice_generator()
    {
       $count=InvoiceNo::count();
       if($count==0)
       { 
        $add_inv=new InvoiceNo;
        $add_inv->dispatch_no=1;
        $add_inv->save();
       }else if($count==1)
       {
        $add_inv=InvoiceNo::first();
        $add_inv->dispatch_no = $add_inv->dispatch_no+1;
        $add_inv->update();
       }
       $inv_no=InvoiceNo::select('dispatch_no')->first();
       return response()->json($inv_no);
    }

    public function fetchall()
    {
        $catoutput='<option value="">--Select Category--</option>';
        $prodoutput='';
        $custoutput='';
        $categories=Category::select('id','cat_name')->where('cat_status','=','Y')->get();
        $customers=DB::table('customers')
        ->leftjoin('areas','areas.id','=','customers.area_id')
        ->where('customers.status','=','Y')
        ->select('customers.*','areas.area')
        ->get();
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
                    <a href="#" id="' . $prod_data->id . '" class="addgridcart" style="display: flex; align-items: center; text-decoration: none; padding: 0; margin: 0;">
                        <div class="avatar" style="margin-right: 10px; padding: 0; margin: 0;">
                            <img src="' . $src . '" class="img-fluid avatar-img rounded" alt="" style="padding: 0; margin: 0;">
                        </div>
                        <div style="flex: 1; padding: 0; margin: 0;">
                            <div style="padding: 0; margin: 0;">&nbsp;&nbsp;&nbsp;
                                <span style="font-size: 14px;" class="addgridcart">' . $prod_data->product_name . '</span>
                            </div>
                            <div style="padding: 0; margin: 0;">&nbsp;&nbsp;&nbsp;
                                <span style="font-size: 14px;" class="addgridcart">' . $prod_data->UPC_EAN . '</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>';
        }
        foreach($categories as $cat_data)
        {$catoutput.='<option value="'.$cat_data->id.'">'.$cat_data->cat_name.'</option>';}
        $area = "";
        foreach($customers as $cust_data)
        {
            if($cust_data->area_id != NULL)
            {
                $area = $cust_data->area;
            }
            else
            {
                $area = 'NILL';
            }
            $custoutput.='<option value="'.$cust_data->id.'">'.$cust_data->cust_name.'&nbsp; s/o &nbsp;'.$cust_data->fathername.'&nbsp;|&nbsp;'.$area.'</option>';
        }
        
        return response()->json([
        'categories'=>$catoutput,
        'customers'=>$custoutput,
        'products'=>$prodoutput,
        ]);
    }

    //fetch Category wise Products
    public function fetchprods(Request $request)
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
                    <a href="#" id="' . $prod_data->id . '" class="addgridcart" style="display: flex; align-items: center; text-decoration: none; padding: 0; margin: 0;">
                        <div class="avatar" style="margin-right: 10px; padding: 0; margin: 0;">
                            <img src="' . $src . '" class="img-fluid avatar-img rounded" alt="" style="padding: 0; margin: 0;">
                        </div>
                        <div style="flex: 1; padding: 0; margin: 0;">
                            <div style="padding: 0; margin: 0;">&nbsp;&nbsp;&nbsp;
                                <span style="font-size: 14px;" class="addgridcart">' . $prod_data->product_name . '</span>
                            </div>
                            <div style="padding: 0; margin: 0;">&nbsp;&nbsp;&nbsp;
                                <span style="font-size: 14px;" class="addgridcart">' . $prod_data->UPC_EAN . '</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>';
        }
        echo '<div class="row" style="margin-left: 0; margin-right: 0;">'.$prodoutput.'</div>';
    }

    public function fetchcustinfo(Request $request)
    {
        $cust_info=Customer::select('id','cust_name','contact','fathername','address')->where('id','=',$request->id)->where('status','=','Y')->first();
        return response()->json($cust_info);
    }
    //fetch product information
    public function fetchproinfo(Request $request)
    {
        $pro_info=Product::select('product_name','retailprice')->where('id','=',$request->id)->where('product_status','=','Y')->first();
        return response()->json($pro_info);
    }
    public function searchproducts(Request $request)
    {
        $product = DB::table('products')
        ->where('products.product_status','=','Y')
        ->select('products.product_name','products.upc_ean','products.id')->get();
        return response()->json($product);
    }
    public function addtocart(Request $request)
    {
        $uom_id=null;
        $sub_uom=null;
        // Get the selected option value from the request
    $selectedValue = $request->input('uom');

    // Check if the selected value is an integer
    if (is_numeric($selectedValue)) {
        // If it's an integer, assign it to the $uom_id variable
        $uom_id = $selectedValue;
    } else {
        // If it's a string, assign it to the $sub_uom variable
        $sub_uom = $selectedValue;
    }
        $status=200;
        $id=$request->prod_id;
        $unitprice=$request->unitprice;
        $fretail=$request->unitprice;
        if ($request->qty<= 0)
         {
            $status=203;
        }
        else
        {
        if($id=="")
        {
            $prod=Product::where('product_name','=',$request->search_name)
            ->orWhere('UPC_EAN','=',$request->search_name)
            ->orWhere('id','=',$request->search_name)
            ->where('product_status','=','Y')
            ->first();
            $id=$prod->id;
            $products = Product::find($id);
        }
        $pid=$id;
        $products = Product::find($id);
        if ($products->manage_stock == 'Y') 
        {
            $cart = session()->get('cart', []);
            if(!$products->expirydate || $products->expirydate > Carbon::now())
            {
                if ($uom_id)
                {
                    if ($request->qty > $products->qty){$status=201;}    
                    else
                    {
                        if(isset($cart[$pid]))
                        {
                            $diff = $products->qty - $cart[$pid]['qty'];
                            if ($request->qty > $diff) {
                                $status=202;
                            }
                            else
                            {
                                $cart[$pid]['qty']=$cart[$pid]['qty']+$request->qty;
                                $cart[$pid]['fretail_price']=$unitprice;
                            }    
                        }
                       else
                       {
                           $cart[$pid] = [
                               "product_name" => $products->product_name,
                               "prod_id" => $products->id,
                               "upc_ean" => $products->UPC_EAN,
                               "discount" => $products->discount,
                               "qty" => $request->qty,
                               "retail_price" => $products->retailprice,
                               "fretail_price" => $unitprice,
                               "cost_price" => $products->costprice,
                               "id" => $products->id,
                               "uom_id" => $uom_id,
                                "sub_uom" => $sub_uom,
                           ];
                       }
                    } 
                }
                elseif ( $sub_uom)
                {
                    if ($request->qty > $products->f_equivalent){$status=201;}  
                    else
                    {
                        if(isset($cart[$pid]))
                        {
                            $diff = $products->f_equivalent - $cart[$pid]['f_equivalent'];
                            if ($request->qty > $diff) {
                                $status=202;
                            }
                            else
                            {
                                $cart[$pid]['f_equivalent']=$cart[$pid]['f_equivalent']+$request->qty;
                                $cart[$pid]['fretail_price']=$unitprice;
                            }    
                        }
                       else
                       {
                           $cart[$pid] = 
                           [
                               "product_name" => $products->product_name,
                               "prod_id" => $products->id,
                               "upc_ean" => $products->UPC_EAN,
                               "discount" => $products->discount,
                               "qty" => $request->qty,
                               "retail_price" => $products->retailprice,
                               "fretail_price" => $unitprice,
                               "cost_price" => $products->costprice,
                               "id" => $products->id,
                               "uom_id" => $uom_id,
                                "sub_uom" => $sub_uom,
                           ];
                       }
                    }
                }   
            }
            else $status=100;
            session()->put('cart', $cart);
            return response()->json([
                'status'=>$status
             ]);
        }
        else
        {
            $cart = session()->get('cart', []);
            if(!$products->expirydate || $products->expirydate > Carbon::now())
            {
                    if(isset($cart[$pid]))
                    {
                        $cart[$pid]['qty']=$cart[$pid]['qty']+1;
                        $cart[$pid]['fretail_price']=$unitprice;   
                    }
                   else
                   {
                       $cart[$pid] = [
                           "product_name" => $products->product_name,
                           "prod_id" => $products->id,
                           "upc_ean" => $products->UPC_EAN,
                           "discount" => $products->discount,
                           "qty" => 1,
                           "retail_price" => $products->retailprice,
                           "fretail_price" => $unitprice,
                           "cost_price" => $products->costprice,
                           "id" => $products->id,
                           "uom_id" => $uom_id,
                           "sub_uom" => $sub_uom,
                       ];
                   }
            }else $status=100;
            session()->put('cart', $cart);
            return response()->json([
                'status'=>$status
             ]);
        }
    }
    }
    public function addcartgrid(Request $request)
    {
        $status=200;
        $id=$request->id;
        $pid=$id;
        $grid_qty=1;
        $products = Product::find($id);
        if ($products->manage_stock == 'Y') 
        {
            $cart = session()->get('cart', []);
            if ($grid_qty > $products->qty){$status=201;}
            else
            {
                if(isset($cart[$pid]))
                {
                    $diff = $products->qty - $cart[$pid]['qty'];
                    if ($grid_qty > $diff) {
                        $status=202;
                    }
                    else
                    {
                        $cart[$pid]['qty']=$cart[$pid]['qty']+$grid_qty;
                    }    
               }
               else
               {
                   $cart[$pid] = [
                       "product_name" => $products->product_name,
                       "prod_id" => $products->id,
                       "upc_ean" => $products->UPC_EAN,
                       "discount" => $products->discount,
                       "qty" => $grid_qty,
                       "retail_price" => $products->retailprice,
                       "fretail_price" => $products->fretailprice,
                       "cost_price" => $products->costprice,
                       "uom_id" => $products->uom_id,     
                       "sub_uom" =>$products->sub_uom,     
                     
                   ];
               }
            }
            session()->put('cart', $cart);
            return response()->json([
                'status'=>$status
             ]);
        }
        else
        {
            $cart = session()->get('cart', []);
                if(isset($cart[$pid]))
                {
                        $cart[$pid]['qty']=$cart[$pid]['qty']+1;
               }
               else
               {
                   $cart[$pid] = [
                       "product_name" => $products->product_name,
                       "prod_id" => $products->id,
                       "upc_ean" => $products->UPC_EAN,
                       "discount" => $products->discount,
                       "qty" => 1,
                       "retail_price" => $products->retailprice,
                       "fretail_price" => $products->fretailprice,
                       "cost_price" => $products->costprice,
                       "uom_id" => $products->uom_id,   
                       "sub_uom" =>$products->sub_uom,     
                   ];
               }
            session()->put('cart', $cart);
            return response()->json([
                'status'=>$status
             ]);       
        }

    }

    public function loadcart(Request $request)
    {
            $cartdata = '';
            $total = 0;
            $order_total = 0;
            $labour = $request->labour;
            $freight = $request->freight;

            $cartdata .= '<table class="table-bordered table-sm table-responsive" style="max-height: 264px; overflow-y: auto;" id="pos_table">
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

            if (session('cart')) {
                $labourTotal = 0;
                $freightTotal = 0;
                foreach (session('cart') as $pid => $details) {
                    $labourTotal += $labour;
                    $freightTotal += $freight;
                    $total += ($details['fretail_price'] * $details['qty']);
                    $cartdata .= '<tr id="' . $pid . '">
                    <td style="width:10%">' . $details['product_name'] . '</td>
                    <td style="width:5%; text-align:center;">
                        <a href="#" class="text-danger fa fa-minus fa-xs minus-cart mr-4" id="' . $pid . '"></a>
                        <small>' . $details['qty'] . '</small>
                        <a href="#" class="text-success fa fa-plus fa-xs plus-cart ml-4" id="' . $pid . '"></a>
                        </td>
                    <td style="width:5%">' . $details['retail_price'] . '</td>
                    <td style="width:5%">' . $details['discount'] . '</td>
                    <td style="width:5%">' . $details['fretail_price'] . '</td>
                    <td style="width:5%">' . ($details['fretail_price'] * $details['qty']) . '</td>
                    <td style="width:5%"> 
                        <center><a href="#" id="' . $pid . '" class="text-danger mx-1 delfromcarticon"><i class="fa fa-trash"></i></a><center>
                    </td>
                </tr>';
                }
                
                // calculate number of empty rows needed
                $empty_rows = 10 - count(session('cart'));

                // add empty rows to the table
                for ($i = 0; $i < $empty_rows; $i++) {
                    $cartdata .= '<tr><td colspan="7" style="border: none">&nbsp;</td></tr>';
                }

            } else {
                // add empty rows to the table
                $cartdata .= '<tr><td colspan="7" style="border: none">&nbsp;</td></tr>';
                for ($i = 1; $i < 10; $i++) {
                    $cartdata .= '<tr><td colspan="7" style="border: none">&nbsp;</td></tr>';
                }
            }

            $cartdata .= '</tbody>
            </table>';
            $order_total = $total + $freight + $labour;
            return response()->json([
                'cart' => $cartdata,
                'order_total' => $order_total,
            ]);
    }


    // remove from cart
    public function removefromcart(Request $request)
    {
        $id=$request->id;
        if(session('cart'))
        {
            $cart = session('cart'); 
            foreach($cart as $key => $value)
            {
                if($key == $id)
                {
                    unset($cart [$key]);
                }
            }
        }
        session()->put('cart', $cart);
        return response()->json([
            'status'=>200
        ]);      
    }
    //empty cart
    public function emptycart()
    {
        /* $cart = session()->flash('cart', []); */
        $cart = session()->forget('cart');
        return response()->json([
            'status'=>200
        ]);
    }
    // sale checkout
    public function salecheckout(Request $request)
    {        
        $subqty='';   
        $cust_name = 'walk_in_customer';           
        $cust_contact = '0300-0000000';           
        $cust_address = 'NILL';           
        $cart = session()->get('cart');
        $invoice_no=$request->invoice_no;
        $totalcost=0;
        $prev_balance=$request->prev_balance;
        $cal_net_payable=$request->net_payable-$prev_balance;
        $payment_amount = intval($request->payment_amount);
        $balance = $cal_net_payable - $payment_amount;
        $checkboxValue = $request->checkboxvalue;

        $builty_contact = $request->builty_contact;
        $builty_address = $request->builty_address;
        $freight_exp = $request->freight_exp;
        $labour_exp = $request->labour_exp;
        $labour_id = $request->labour_id;
        if ($request->cust_name)
        {
            $cust_name = $request->cust_name;
        }
        if ($request->cust_contact) 
        {
            $cust_contact = $request->cust_contact;
        }
        if($request->cust_address)
        {
            $cust_address = $request->cust_address;
        }
        
        

        $status=200;
        if(session('cart'))
        {   
            if($request->cust_id ==1 && ($request->payment_amount < $request->net_payable))
            {$status=201;} 
            else
            {
                foreach ($cart as $item) 
                {
                    $totalcost += $item['cost_price'] * $item['qty'];
                }
                $holdsale = Sale::where('invoice_no','=',$invoice_no)->latest('id')->first();
                if ($holdsale) 
                {
                    $updateholdsale= Sale::where('invoice_no','=',$invoice_no)->latest('id')->first();
                    $updateholdsale->sale_date = Carbon::now()->format('Y-m-d');
                    $updateholdsale->cust_id = $request->cust_id;
                    $updateholdsale->labour_id = $labour_id;
                    $updateholdsale->invoice_no = $invoice_no;
                    $updateholdsale->discount = $request->discount_amount;
                    $updateholdsale->order_total = $request->order_total;
                    $updateholdsale->total_amount = $cal_net_payable;

                    $updateholdsale->builty_contact = $builty_contact;
                    $updateholdsale->builty_address = $builty_address;
                    $updateholdsale->freight_exp = $freight_exp;
                    $updateholdsale->labour_exp = $labour_exp;
                    // $updateholdsale->total_amount = $request->net_payable;
                    $updateholdsale->payment_amount = $request->payment_amount;
                    // $updateholdsale->change_amount = $request->change_amount;
                    $updateholdsale->change_amount =$request->payment_amount - $cal_net_payable;
                    // $updateholdsale->profit = $request->net_payable - $totalcost;
                    $updateholdsale->profit = $cal_net_payable - $totalcost;
                    $updateholdsale->status = "Complete";
                    $updateholdsale->payment_method = "By Cash";
                    $updateholdsale->save();
                    
                    $previoussale_detail=SaleDetail::where('invoice_no',$invoice_no)->get();
                    foreach ($previoussale_detail as $value) 
                    {
                        $value->delete();
                    }
                }
                elseif (!$holdsale) 
                {
                    // adding to sale 
                    $sale = new Sale();
                    $sale->user_id = Auth::user()->id;
                    $sale->sale_date = Carbon::now();
                    $sale->cust_id = $request->cust_id;
                    $sale->labour_id = $labour_id;
                    $sale->invoice_no = $invoice_no;
                    $sale->discount = $request->discount_amount;
                    $sale->order_total = $request->order_total;
                    $sale->total_amount = $cal_net_payable;

                    $sale->builty_contact = $builty_contact;
                    $sale->builty_address = $builty_address;
                    $sale->freight_exp = $freight_exp;
                    $sale->labour_exp = $labour_exp;
                    
                    // $sale->total_amount = $request->net_payable;
                    $sale->payment_amount = $request->payment_amount;
                    // $sale->change_amount = $request->change_amount;
                    $sale->change_amount =$request->payment_amount - $cal_net_payable;
                    // $sale->profit = $request->net_payable - $totalcost;
                    $sale->profit = $cal_net_payable - $totalcost;
                    $sale->status = "Complete";
                    $sale->payment_method = "By Cash";
                    $sale->save();
                     //insert data into tbl_sale_customers
                    $salecustomer = new TblSaleCustomer();
                    $salecustomer->invoice_no = $invoice_no;
                    $salecustomer->customer_id = $request->cust_id;
                    $salecustomer->customer_name = $cust_name;
                    $salecustomer->customer_contact = $cust_contact;
                    $salecustomer->customer_address = $cust_address;
                    $salecustomer->save();

                    $dispatch = new TblDispatch();
                    $dispatch->user_id = Auth::user()->id;
                    $dispatch->dispatch_date = Carbon::now()->format('Y-m-d');
                    $dispatch->cust_id = $request->cust_id;
                    $dispatch->labour_id = $labour_id;
                    $dispatch->invoice_no = $invoice_no;
                    $dispatch->discount = $request->discount_amount;
                    $dispatch->order_total = $request->order_total;
                    $dispatch->total_amount = $cal_net_payable;
                    $dispatch->builty_address = $builty_address;
                    $dispatch->builty_contact = $builty_contact;
                    $dispatch->freight_exp = $freight_exp;
                    $dispatch->labour_exp = $labour_exp;
                    $dispatch->payment_amount = $request->payment_amount;
                    $dispatch->change_amount =$request->payment_amount - $cal_net_payable;
                    $dispatch->profit = $cal_net_payable - $totalcost;/* 
                    $dispatch->dispatch_qty = 0; */
                    $dispatch->status = "Pending";
                    $dispatch->payment_method = "By Cash";
                    $dispatch->save();
                    
                }
                // details
                foreach ($cart as $item) 
                {
                    //calculation
                    $total_cost=$item['cost_price']*$item['qty'];
                    $total_fretail=$item['fretail_price']*$item['qty'];
                    $profit=$total_fretail-$total_cost;

                    //decreasing qty in products
                    $id=$item['prod_id'];
                    $product = new Product();
                    $subqty = $product->find($id);
                    if ($item['uom_id']!= null && $item['sub_uom']== null) 
                    {
                        $product = new Product();
                        $subqty = $product->find($id);
                        $subqty->qty -= $item['qty'];
                        $subqty->f_equivalent -= $subqty->equivalent * $item['qty'];
                    }
                    elseif ($item['uom_id']!= null && $item['sub_uom']!= null) 
                    {
                        $product = new Product();
                        $subqty = $product->find($id);
                        $subqty->qty -= $item['qty'];
                        $subqty->f_equivalent -= $subqty->equivalent * $item['qty'];
                    }
                   else if ($item['uom_id']== null && $item['sub_uom']!= null) 
                    { 
                        $product = new Product();
                        $subqty = $product->find($id);
                        /* var_dump($subqty); */
                        if ($subqty->sub_qty == NULL || $subqty->sub_qty == 0)
                        {
                            $q1 = $subqty->f_equivalent;
                            $q1String = (string)$q1;
                            $q2 = substr($q1String, 0, 1);
                            $q3=  ($item['qty']/$subqty->equivalent);
                            $result =$q3*$subqty->equivalent;
                            $subqty->f_equivalent -= $item['qty'];
                            if ($item['qty'] <= $subqty->equivalent) 
                            {
                                // Sufficient quantity available in the current box
                                $subqty->sub_qty = $subqty->equivalent - $item['qty'];
                                $box_reduce = ceil($item['qty']/ $subqty->equivalent); 
                                $subqty->qty -= $box_reduce;
                            } else {
                                // Not enough quantity in the current box, so we need to open additional boxes
                                $fullBoxes = floor($item['qty'] / $subqty->equivalent); // Calculate the number of full boxes needed
                                $remainingPieces = $item['qty'] % $subqty->equivalent; // Calculate the remaining pieces
                            
                                $subqty->qty -= $fullBoxes;
                                
                                if ($remainingPieces == 0) {
                                    // The remaining pieces fill up a complete box, so the sub_qty is 0
                                    $subqty->sub_qty = 0;
                                } else {
                                    // The remaining pieces do not fill up a complete box, so the sub_qty is equal to the remaining pieces
                                    $subqty->sub_qty = $subqty->equivalent - $remainingPieces;
                                    $subqty->qty -= 1; // Reduce one more box because it's not fully utilized
                                }
                                }
                        }
                        elseif ($item['qty'] > $subqty->sub_qty) 
                        {
                            $q1 = $subqty->f_equivalent;
                            $q1String = (string)$q1;
                            $q2 = substr($q1String, 0, 1);
                            $q3=  ($item['qty']/$subqty->sub_qty);
                            $result =$q3*$subqty->sub_qty;
                            $subqty->f_equivalent -= $item['qty'];
                            $subqty->sub_qty = $subqty->sub_qty + $subqty->equivalent - $item['qty']; 
                            $box_reduce = ceil($item['qty']/ $subqty->sub_qty); 
                            $subqty->qty -= $box_reduce;
                        }
                        elseif ($subqty->sub_qty > 0) 
                        {
                            $q1 = $subqty->f_equivalent;
                            $q1String = (string)$q1;
                            $q2 = substr($q1String, 0, 1);
                            $q3=  ($item['qty']/$subqty->sub_qty);
                            $result =$q3*$subqty->sub_qty;
                            $subqty->f_equivalent -= $item['qty'];
                            $subqty->sub_qty = $subqty->sub_qty - $item['qty']; 
                           /*  $box_reduce = ceil($item['qty']/ $subqty->sub_qty); 
                            $subqty->qty -= $box_reduce; */
                        }
                        
                    }
                    $subqty->save();
                  
                    //adding to sale details
                    $saledetail = new SaleDetail();
                    $saledetail->invoice_no = $invoice_no;
                    $saledetail->product_id = $item['prod_id'];
                    $saledetail->customer_id = $request->cust_id;
                    $saledetail->product_name = $item['product_name'];
                    $saledetail->discount = $item['discount'];
                    $saledetail->qty = $item['qty'];
                    $saledetail->uom_id = $item['uom_id'];
                    $saledetail->sub_uom = $item['sub_uom'];
                    $saledetail->cost_price = $item['cost_price'];
                    $saledetail->retail_price = $item['retail_price'];
                    $saledetail->fretail_price = $item['fretail_price'];
                    $saledetail->total_costprice =  $total_cost;
                    $saledetail->total_fretailprice =  $total_fretail;
                    $saledetail->profit =  $profit;
                    $saledetail->user_id =  Auth::user()->id;
                    $saledetail->status =  "Complete";
                    $saledetail->dispatch_qty =0;
                    $saledetail->remaining_qty =$item['qty'];
                    $saledetail->save();
                    //Dispatch Qty data insert
                    $dispatchdetail = new TblDispatchDetail();
                    $dispatchdetail->invoice_no = $invoice_no;
                    $dispatchdetail->customer_id = $request->cust_id;
                    $dispatchdetail->product_id = $item['prod_id'];
                    $dispatchdetail->qty = $item['qty'];
                    $dispatchdetail->product_name = $item['product_name'];
                    $dispatchdetail->discount = $item['discount'];
                    $dispatchdetail->qty = $item['qty'];
                    $dispatchdetail->uom_id = $item['uom_id'];
                    $dispatchdetail->sub_uom = $item['sub_uom'];
                    $dispatchdetail->cost_price = $item['cost_price'];
                    $dispatchdetail->retail_price = $item['retail_price'];
                    $dispatchdetail->fretail_price = $item['fretail_price'];
                    $dispatchdetail->total_costprice =  $total_cost;
                    $dispatchdetail->total_fretailprice =  $total_fretail;
                    $dispatchdetail->profit =  $profit;
                    $dispatchdetail->user_id =  Auth::user()->id;
                    $dispatchdetail->dispatch_qty = 0;
                    $dispatchdetail->remaining_qty = $item['qty'];
                    $dispatchdetail->status = 'Pending';
                    $dispatchdetail->save();
                }  
                //accounts
                $cust_account=new CustomerAccount();
                $cust_account->total_bill_amount=$cal_net_payable;
                $cust_account->paid_amount=$request->payment_amount;
                $cust_account->cust_invoice_no=$invoice_no;
                $cust_account->cust_id=$request->cust_id;
                $cust_account->payment_method="By Cash";
                $cust_account->payment_type="Sale Invoice";
                $cust_account->balance=$balance;
                $cust_account->cust_acc_date=Carbon::now();
                $cust_account->save();   
                //enter data into labour account
                $labouraccount = new TblLabourAccount();
                $labouraccount->labour_id = $labour_id;
                $labouraccount->labour_invoice_no = $invoice_no;
                $labouraccount->total_bill_amount = $labour_exp;
                $labouraccount->paid_amount = 0;
                $labouraccount->balance = $labour_exp - 0;
                $labouraccount->payment_type = 'Sale Invoice';
                $labouraccount->payment_method = 'By Cash';
                $labouraccount->labour_acc_date = Carbon::now()->format('Y-m-d');
                $labouraccount->save();
                // fetch from customer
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
            }
        }
        else if(!session('cart'))
        {$status=202;}

        return response()->json([
            'status'=>$status,
        ]) ;
    }

    public function invoiceprint(Request $request)
    {
        $rcpt_name="Technors POS";
        $engstatus=false;
        $urdustatus=false;
        $receipt = false;
        $A4 = false;
        $B5 = false;
        $rcpt_address="Mumtaz Market Gujranwala";
        $rcpt_name_urdu="ٹیکنورز پوائنٹ آف سیل سسٹم";
        $rcpt_address_urdu="ممتاز مارکیٹ گوجرانوالہ";
        $rcpt_contact="+92(3)111 122 144";
        $image="/tminvoicelogo.png";
        $config=TblBusinessDetails::latest('id')->first();
        if($config)
        {
           $rcpt_name=$config->Bus_Name;
           $rcpt_name_urdu=$config->Bus_Name_Ur;
           $rcpt_address=$config->Bus_Address;
           $rcpt_address_urdu=$config->Bus_Address_Ur;
           $rcpt_contact=$config->Bus_Contact1;
        }
        $inv_config=InvoiceConfig::latest('id')->first();
        if($inv_config)
        {
            if($inv_config->sale_inv_language==="English")
            {
               $engstatus=true;
            }
            else if($inv_config->sale_inv_language==="urdu")
            {
                $urdustatus=true;
            }
            if($inv_config->sale_inv_logo)
            {
                $image="storage/images/invoicelogo/$inv_config->sale_inv_logo";
            }
            if($inv_config->size === "receipt")
            {
                $receipt = true;
            }
            elseif($inv_config->size === "A4")
            {
                $A4 = true;
            }
            elseif($inv_config->size === "B5")
            {
                $B5 = true;
            }
        }
        $invoice="";
        $invoice_no=$request->invoice;
        $total_qty=0;
        $old_balance=0;
        $subtotal = 0;
        $builty_contact = "";
        $freight_exp = "";
        $labour_exp = "";
        $builty_address = "";
        $address = "";
        $sale=DB::table('sales')
        ->leftJoin('customers','customers.id','=','sales.cust_id')
        ->leftJoin('users','users.id','=','sales.user_id')
        ->leftJoin('tbl_sale_customers','tbl_sale_customers.invoice_no','=','sales.invoice_no')
        ->where('sales.invoice_no','=',$invoice_no)
        ->select('tbl_sale_customers.customer_name as cust_name','users.name', 
        'tbl_sale_customers.customer_address','sales.builty_contact',
        'sales.builty_address','sales.freight_exp','sales.labour_exp',
        'sales.address as builtyaddress','sales.cust_id','sales.created_at' ,
        'tbl_sale_customers.customer_contact as contact','sales.order_total','sales.total_amount', 'sales.discount', 
        'sales.payment_method', 'sales.payment_amount', 'sales.change_amount')
        ->first();
        //   sale details
        $saledetail=DB::table('sale_details')
        ->select('products.product_name', 'sale_details.qty', 'sale_details.discount', 'sale_details.fretail_price', 'sale_details.total_fretailprice','u_o_m_s.uom_name')
        ->join('sales','sales.invoice_no','=','sale_details.invoice_no')
        ->join('products','products.id','=','sale_details.product_id')
        ->join('u_o_m_s','u_o_m_s.id','=','sale_details.uom_id')
        ->where('sale_details.invoice_no','=',$invoice_no)
        ->get();
        $prev_balance=DB::table('customer_accounts')
        ->where('cust_id','=',$sale->cust_id)
        ->where('cust_id','>',1)
        ->where('id','<',function($query) use($invoice_no) {
            $query->from('customer_accounts')
            ->select('id')
            ->where('cust_invoice_no','=',$invoice_no);
        })
        ->sum('balance');
        if($prev_balance)
        {
            $old_balance=$prev_balance;
        }
        if($sale->builty_contact != NULL)
        {
            $builty_contact = $sale->builty_contact;
        }
        else
        {
            $builty_contact = 'NILL';
        }
        if($sale->freight_exp != NULL)
        {
            $freight_exp = $sale->freight_exp;
        }
        else
        {
            $freight_exp = 'NILL';
        }
        if($sale->labour_exp != NULL)
        {
            $labour_exp = $sale->labour_exp;
        }
        else
        {
            $labour_exp = 'NILL';
        }
        if($sale->builty_address != NULL)
        {
            $builty_address = $sale->builty_address;
        }
        else
        {
            $builty_address = 'NILL';
        }
        if($sale->customer_address != NULL)
        {
            $address = $sale->customer_address;
        }
        else
        {
            $address = 'NILL';
        }

       if ($receipt == true && $engstatus==true)
        {
            $invoice='<!DOCTYPE html>
            <html>
            <head>
                <title>Thermal Printer Invoice</title>
                <!-- Bootstrap CSS -->
                <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
                <!-- Custom styles -->
                
            </head>
            <body>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4"></div>
                        <div class="col-md-4 printreceipt">
                        <div id="myDiv2" class="">
                            <center>
                                <div id="invoice_logo" class="mb-3 mx-auto" style="max-width:120px;max-height:120px">
                                    <img src='.$image.' class="img-fluid">
                                </div><br>
                                <p style="font-size:12px"><span><strong>'.$rcpt_name.'</strong></span>
                                <p style="font-size:12px;margin-top:-25px"><span>'.$rcpt_address.'</span></p>
                                <p style="font-size:12px;margin-top:-25px"><span>'.$rcpt_contact.'</span></p>
                            </center>
                            <h6 style="background-color:black;color:white"><center>Sale User</center><h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p style="font-size:12px"><b>Receipt #:&nbsp;</b>'.$invoice_no.'</p>
                                </div>
                                <div class="col-md-6">
                                    <p style="font-size:12px"><b>Cashier:&nbsp;</b>'.$sale->name.'</p>
                                </div>
                                <div class="col-md-6">
                                    <p style="font-size:12px"><b>Builty Contact#:&nbsp;</b>'.$builty_contact.'</p>
                                </div>
                                <div class="col-md-6">
                                    <p style="font-size:12px"><b>Builty Address:&nbsp;</b>'.$builty_address.'</p>
                                </div>
                               
                                
                                <div class="col-md-12">
                                <h6 style="background-color:black;color:white"><center>Customer Information</center><h6></div>
                                <div class="col-md-12">
                                    <p style="font-size:12px"><b>Customer:&nbsp;</b>'.$sale->cust_name.'</p>
                                    <p style="font-size:12px;><b>Contact #:&nbsp;</b>'.$sale->contact.'</p>
                                    <p style="font-size:12px"><b>Address:&nbsp;</b>'.$address.'</p>
                                    <p style="font-size:12px"><b>Date:&nbsp;</b>'.Carbon::parse($sale->created_at)->format('d-M-Y').'</p>
                                </div>
                            </div>
                            <table class="table">
                                <thead>
                                    <tr style="color:white;background-color:black;">
                                        <th style="font-size:12px">Description</th>
                                        <th style="font-size:12px">Qty</th>
                                        <th style="font-size:12px">Price</th>
                                        <th style="font-size:12px">Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>';
                                $total_qty = count($saledetail); 
                                
                                foreach($saledetail as $key=>$data){
                                    $subtotal += $data->total_fretailprice;
                                    $invoice.='<tr>
                                    <td style="font-size:12px">'.$data->product_name.'</td>
                                    <td style="font-size:12px" class="text-left">'.$data->qty.'</td>
                                    <td style="font-size:12px" class="text-left">'.$data->fretail_price.'</td>
                                    <td style="font-size:12px" class="text-right">'.$data->total_fretailprice.'</td>
                                </tr>';
                            }                 
                         $invoice.='</tbody>
                                    <tfoot>
                                    <tr>
                                        <td><b style="font-size:12px">Total Items</b></td>
                                        <td style="font-size:12px" class="text-left"> <b>'.$total_qty.'</b></td>
                                        <td class="text-left"></td>
                                        <td style="font-size:12px" class="text-right">'.$subtotal.'</td>
                                    </tr>
                                </tfoot>
                                </table>
                                <div class="d-flex">
                                <div class="col-sm-12 text-left" style="margin-left:-17px">
                                    <table class"table-sm table-condensed">
                                        <tbody>
                                            <tr>
                                                <td style="font-size:12px"><b>Freight Charges :</b></td>
                                                <td style="font-size:12px" class="text-right pl-4">'.$freight_exp.'</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:12px"><b>Labour Charges :</b></td>
                                                <td style="font-size:12px" class="text-right pl-4">'.$labour_exp.'</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:12px"><b>Order Total :</b></td>
                                                <td style="font-size:12px" class="text-right pl-4">'.$sale->order_total.'</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:12px"><b>Discount :</b></td>
                                                <td style="font-size:12px" class="text-right pl-4">'.$sale->discount.'</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:12px"><b>Previous Balance :</b></td>
                                                <td style="font-size:12px" class="text-right pl-4">'.$old_balance.'</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:12px"><b>Net Payable :</b></td>
                                                <td style="font-size:12px" class="text-right pl-4">'.($sale->total_amount +$old_balance).'</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:12px"><b>Paid :</b></td>
                                                <td style="font-size:12px" class="text-right pl-4">'.$sale->payment_amount.'</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:12px"><b>Balance :</b></td>
                                                <td style="font-size:12px" class="text-right pl-4">'.(($sale->total_amount +$old_balance) - $sale->payment_amount).'</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-4">
                                <hr>
                                <center>';
                                    $invoice.=
                                        DNS1D::getBarcodeSVG($request->invoice, "C128",1.4,50);                                
                                    $invoice.=' 
                                </center>
                            </div>
                            <div>
                                <div style="font-size:12px" class="col-xl-12 mx-auto mt-2">
                                    <h5 style="font-size:12px" class="text-center m-0">Thank you for your visit</h5>
                                    <h6 style="font-size:12px" class="text-center m-0"><b>Software Developed with love by</b></h6>
                                    <h6 style="font-size:12px" class="text-center m-0">Technic Mentors | 0300-4900046</h6>
                                </div>
                        </div>
                                <br>
                                <center>
                                <a class="btn btn-light text-capitalize border-0 printsalereciptbtn" onclick="printReceipt();" id="printButton"
                                data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print
                                </a>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>';
            $invoice.='</div>
            <div class="col-md-4"></div>
         </div>
        </div>
        <!-- Bootstrap JS -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    </body>
    </html>';
        }
        else if($urdustatus == true && $receipt == true)
        {
            $invoice='<!DOCTYPE html>
            <html>
            <head>
                <title>Thermal Printer Invoice</title>
                <!-- Bootstrap CSS -->
                <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
                <!-- Custom styles -->
                <style>
                    @media print {
                        @page {
                            size: 80mm 297mm; /* Set the paper size to match your thermal printer */
                            margin: 0;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4"></div>
                        <div class="col-md-4 printreceipt">
                        <div id="myDiv2">
                            <center>
                                <div id="invoice_logo" class="mb-3 mx-auto" style="max-width:120px;max-height:120px">
                                    <img src='.$image.' class="img-fluid">
                                </div><br>
                                <p style="font-size:12px"><span><b>'.$rcpt_name_urdu.'</b></span>&nbsp;<span></p>
                                <p style="font-size:12px;margin-top:-25px"><span>'.$rcpt_address_urdu.'</span></p>
                                <p style="font-size:12px;margin-top:-25px"><span>'.$rcpt_contact.'</span></p>
                            </center>
                            <h6 style="background-color:black;color:white"><center>سیل صارف</center><h6>
                            <div class="row">
                                <div class="col-md-12">
                                    <p style="font-size:12px" class="float-right">'.$invoice_no.'&nbsp;<b>:#رسید نمبر</b></p>
                                </div>
                                <div class="col-md-12" style="margin-top:-25px">
                                    <p style="font-size:12px" class="float-right">'.$sale->name.'&nbsp;<b>:نمائندہ</b></p>
                                </div>
                                <div class="col-md-12" style="margin-top:-25px">
                                <p style="font-size:12px" class="float-right">'.$builty_contact.'&nbsp;<b>:#رابطہ بلٹی</b></p>
                            </div>
                                <div class="col-md-12" style="margin-top:-25px">
                                <p style="font-size:12px" class="float-right">'.$builty_address.'&nbsp;<b>:بلٹی ایڈریس</b></p>
                            <div class="col-md-12" style="margin-top:-25px">
                            <p style="font-size:12px" class="float-right">'.$address.'&nbsp;<b>:پتہ</b></p>
                        </div>
                                <div class="col-md-12" style="margin-top:-25px">
                                    <p style="font-size:12px" class="float-right">'.Carbon::parse($sale->created_at)->format('d-M-Y').'<b>&nbsp;:تاریخ</b></p>
                                </div>
                                <div class="col-md-12" style="margin-top:-15px">
                                    <h6 style="background-color:black;color:white"><center>گاہک کی معلومات</center><h6>
                                </div>
                                <div class="col-md-12">
                                    <p style="font-size:12px" class="float-right">'.$sale->cust_name.'&nbsp;<b>:کسٹمر </b></p>
                                </div>
                                <div class="col-md-12" style="margin-top:-25px">
                                    <p style="font-size:12px" class="float-right">'.$sale->contact.'&nbsp;<b>:#فون</b></p>
                                </div>
                            </div>
                            <table class="table" style="border:5px">
                                <thead>
                                    <tr style="color:white;background-color:black;">
                                        <th style="font-size:12px" class="text-right">ٹوٹل</th>
                                        <th style="font-size:12px"class="text-right">قیمت</th>
                                        <th style="font-size:12px" class="text-right">مقدار</th>
                                        <th style="font-size:12px" class="text-right">تفصیل</th>
                                    </tr>
                                </thead>
                                <tbody>';
                                $total_qty = count($saledetail); 
                                foreach($saledetail as $key=>$data){
                                    $subtotal += $data->total_fretailprice;
                                    $invoice.='<tr>
                                    <td style="font-size:12px" class="text-right">'.$data->total_fretailprice.'</td>
                                    <td style="font-size:12px" class="text-right">'.$data->fretail_price.'</td>
                                    <td style="font-size:12px" class="text-right">'.$data->qty.'</td>
                                    <td style="font-size:12px" class="text-right">'.$data->product_name.'</td>
                                </tr>';
                            }                 
                         $invoice.='</tbody>
                                    <tfoot>
                                    <tr>
                                    <td style="font-size:12px" class="text-right">'.$subtotal.'</td>
                                    <td style="font-size:12px" class="text-right"> <b>'.$total_qty.'</b></td>
                                    <td class="text-right"></td>
                                    <td class="text-right"><b style="font-size:12px" >:کل آئٹمز</b></td> 
                                    </tr>
                                </tfoot>
                                </table>
                                <table class"table-sm table-condensed">
                                            <tbody>
                                                <tr>
                                                <td style="font-size:12px" class="text-right pl-4">'.$freight_exp.'</td>
                                                <td style="font-size:12px" class="text-right">&nbsp;:کرایہ :</td>
                                                </tr>
                                                <tr>
                                                <td style="font-size:12px" class="text-right pl-4">'.$labour_exp.'</td>
                                                <td style="font-size:12px" class="text-right">&nbsp;:مزدوری :</td>
                                                </tr>
                                                <tr>
                                                <td style="font-size:12px" class="text-right">'.$sale->order_total.'</td>
                                                <td style="font-size:12px" class="text-right">&nbsp;:آرڈر ٹوٹل</td>
                                                </tr>
                                                <tr>
                                                <td style="font-size:12px" class="text-right">'.$sale->discount.'</td>
                                                <td style="font-size:12px" class="text-right">&nbsp;:ڈسکاؤنٹ </td>
                                                </tr>
                                                <tr>
                                                <td style="font-size:12px" class="text-right">'.$old_balance.'</td>
                                                <td style="font-size:12px" class="text-right">&nbsp;:سابقہ بقایا</td>
                                                </tr>
                                                <tr>
                                                <td style="font-size:12px" class="text-right">'.($sale->total_amount +$old_balance).'</td>
                                                <td style="font-size:12px" class="text-right">&nbsp;:قابل ادائیگی</td>
                                                </tr>
                                                
                                                <tr>
                                                <td style="font-size:12px" class="text-right">'.$sale->payment_amount.'</td>
                                                <td style="font-size:12px" class="text-right">&nbsp;:وصول :</td>
                                                </tr>
                                                <tr>
                                                <td style="font-size:12px" class="text-right">'.(($sale->total_amount +$old_balance) - $sale->payment_amount).'</td>
                                                <td style="font-size:12px" class="text-right">&nbsp;:بقایا جات</td>
                                                </tr>
                                            </tbody>
                                        </table>
                            <div class="col-sm-12 mb-4">
                                <hr>
                                <center>';
                                    $invoice.=
                                        DNS1D::getBarcodeSVG($request->invoice, "C128",1.4,50);                                
                                    $invoice.=' 
                                </center>
                            </div>
                            <div>
                                <div style="font-size:12px" class="col-xl-12 mx-auto mt-2">
                                    <h5 style="font-size:12px" class="text-left m-0">Thank you for your visit</h5>
                                    <h6 style="font-size:12px" class="text-left m-0"><b>Software Developed with love by</b></h6>
                                    <h6 style="font-size:12px" class="text-left m-0">Technic Mentors | 0300-4900046</h6>
                                </div>
                            </div>
                        </div>
                            <br>
                                <center>
                                <a class="btn btn-light text-capitalize border-0" onclick="printReceipt();"
                                data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print
                                </a>
                                </center>
                        </div>
                    </div>
                </div>
            </div>';
        }
        elseif ($B5 == true && $engstatus==true)
        {
            $invoice='<!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>B5 Size Invoice</title>
              
            </head>
            <body>
                <center>
                    <div class="invoice printreceipt">
                    <div class="myDiv1">
                        <div class="col-md-12">
                            <div class="row">
                                <div id="invoice_logo" class="mx-auto" style="max-width:120px;max-height:120px;">
                                    <img src='.$image.' class="img-fluid">
                                </div>
                            </div>
                            <div class="text-left" style="margin-top:-30px;">
                                <div id="comp_logo_name">
                                    <h4 class="pt-0 mt-3"><strong>'.$rcpt_name.'</strong></h4>
                                </div>
                                <h5>'.$rcpt_address.'</h5>
                                <h6>'.$rcpt_contact.'</h6>
                                <p></p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="col-sm-7">
                                <ul class="list-unstyled float-left">
                                    <li class="text-muted">Customer :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->cust_name.'</span></li>
                                    <li class="text-muted">Receipt # :&nbsp;<span style="color:#5d9fc5 ;">'.$invoice_no.'</span></li>
                                    <li class="text-muted">Builty Contact# :&nbsp;<span style="color:#5d9fc5 ;">'.$builty_contact.'</span></li>
                                    <li class="text-muted">Builty Address :&nbsp;<span style="color:#5d9fc5 ;">'.$builty_address.'</span></li>
                                    <li class="text-muted">Freight Charges :&nbsp;<span style="color:#5d9fc5 ;">'.$freight_exp.'</span></li>
                                    <li class="text-muted">Labour Charges :&nbsp;<span style="color:#5d9fc5 ;">'.$labour_exp.'</span></li>
                                    
                                </ul>
                            </div>
                            <div class="col-sm-5">
                                <ul class="list-unstyled float-right">
                                <li class="text-muted"><span
                                class="fw-bold">Date:&nbsp;</span>'.Carbon::parse($sale->created_at)->format('d-M-Y').'</li>
                                <li class="text-muted">Ph #</i>&nbsp;'.$sale->contact.'</li>
                                <li class="text-muted">Address :&nbsp;<span style="color:#5d9fc5 ;">'.$address.'</span></li>
                            </ul>
                            </div>
                        </div>
                        <table style="width:100%" class="table-sm   table-bordered table-condensed">
                            <thead style="background-color:#84B0CA ;" class="text-white">
                                <tr>
                                    <td><strong>Description</strong></td>
                                    <td class="text-left"><strong>Qty</strong></td>
                                    <td class="text-left"><strong>UOM</strong></td>
                                    <td class="text-left"><strong>Price</strong></td>
                                    <td class="text-right"><strong>Total Price</strong></td>
                                </tr>
                            </thead>
                            <tbody>';
                            $total_qty = count($saledetail); 
                            foreach($saledetail as $key=>$data){
                                $subtotal += $data->total_fretailprice;
                                $invoice.='
                                <tr>
                                    <td>'.$data->product_name.'</td>
                                    <td class="text-left">'.$data->qty.'</td>
                                    <td class="text-left">'.$data->uom_name.'</td>
                                    <td class="text-left">'.$data->fretail_price.'</td>
                                    <td class="text-right">'.$data->total_fretailprice.'</td>
                                </tr>';
                            }       
                            $invoice.='
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td><b>Total Items</b></td>
                                        <td class="text-left"> <b>'.$total_qty.'</b></td>
                                        <td class="text-left"></td>
                                        <td class="text-right"></td>
                                        <td class="text-right">'.$subtotal.'</td>
                                    </tr>
                                </tfoot>
                            </table>
                            <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <ul class="list-unstyled float-left">
                                            <li class="text-muted text-left">Freight Charges :&nbsp;<span style="color:#5d9fc5 ;">'.$freight_exp.'</span></li>
                                            <li class="text-muted text-left">Labour Expense :&nbsp;<span style="color:#5d9fc5 ;">'.$labour_exp.'</span></li>
                                            <li class="text-muted text-left">Order Total :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->order_total.'</span></li>
                                            <li class="text-muted text-left">Discount :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->discount.'</span></li>
                                        </ul>
                                    </div>
                                    <div class="col-sm-6">
                                        <ul class="list-unstyled float-left">
                                            <li class="text-muted text-left">Previous Balance :&nbsp;<span style="color:#5d9fc5 ;">'.$old_balance.'</span></li>
                                            <li class="text-muted text-left">Net Payable :&nbsp;<span style="color:#5d9fc5 ;">'.($sale->total_amount +$old_balance).'</span></li>
                                            <li class="text-muted text-left">Received :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->payment_amount.'</span></li>
                                            <li class="text-muted text-left">Balance :&nbsp;<span style="color:#5d9fc5 ;">'.(($sale->total_amount +$old_balance) - $sale->payment_amount).'</span></li>
                                        </ul>
                                    </div>
                                </div>
                            <div class="col-sm-12 mb-4">
                            <hr>
                            <center>';
                                $invoice.=
                                    DNS1D::getBarcodeSVG($request->invoice, "C128",1.4,50);                                
                                $invoice.=' 
                            </center>
                        </div>
                        <div class="col-xl-6 mx-auto mt-2">
                            <center>
                            <h5 class="text-left m-0">Thank you for your visit</h5>
                            <h6 class="text-left m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="text-left m-0">Technic Mentors | 0300-4900046</h6>
                            </center>
                        </div>
                        </div><br>
                        <center>
                          <a class="btn btn-light text-capitalize border-0 printsalereciptbtn" id="printButton1" onclick="printA5();"
                          data-mdb-ripple-color="dark"><i class="fas fa-print text-primary" onclick="printA5();></i> Print
                      </a>
                          </center>
                    </div>
                </center>
            </body>
            </html>
            ';
        }
        elseif ($B5 == true && $urdustatus==true)
        {
            $invoice='<!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>B5 Size Invoice</title>
                
            </head>
            <body>
                <center>
                    
                    <div class="invoice printreceipt">
                    <div class="myDiv1">
                        <div class="col-md-12">
                            <div class="row">
                                <div id="invoice_logo" class="mx-auto" style="max-width:120px;max-height:120px;">
                                    <img src='.$image.' class="img-fluid">
                                </div>
                            </div>
                            <div class="text-right" style="margin-top:-30px;">
                                <div id="comp_logo_name">
                                    <h4 class="pt-0 mt-3"><strong>'.$rcpt_name_urdu.'</strong></h4>
                                </div>
                                <h6>'.$rcpt_address_urdu.'</h6>
                                <h5>'.$rcpt_contact.'</h5>
                                <p></p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="col-sm-7">
                                <ul class="list-unstyled float-left">
                                    <li class="text-muted">کسٹمر :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->cust_name.'</span></li>
                                    <li class="text-muted">نمائندہ :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->name.'</span></li>
                                    <li class="text-muted">رسید نمبر :&nbsp;<span style="color:#5d9fc5 ;">'.$invoice_no.'</span></li>
                                    <li class="text-muted">#رابطہ بلٹی :&nbsp;<span style="color:#5d9fc5 ;">'.$builty_contact.'</span></li>
                                    <li class="text-muted">بلٹی ایڈریس :&nbsp;<span style="color:#5d9fc5 ;">'.$builty_address.'</span></li>
                                    
                                </ul>
                            </div>      
                            <div class="col-sm-5">
                                <ul class="list-unstyled float-right">
                                <li class="text-muted"><span>'.Carbon::parse($sale->created_at)->format('d-M-Y').'<span> : تاریخ</li>
                                <li class="text-muted"><span>'.$sale->contact.'</span> : فون نمبر</li>
                                <li class="text-muted"><span>'.$address.'</span> : پتہ</li>
                            </ul>
                            </div>
                        </div>
                        <table style="width:100%" class="table-sm  table-bordered table-condensed">
                        <thead style="background-color:#84B0CA ;" class="text-white">
                            <tr>
                                <td class="text-left"><strong>ٹوٹل</strong></td>
                                <td class="text-left"><strong>قیمت</strong></td>
                                <td class="text-left"><strong>مقدار</strong></td>
                                <td class="text-left"><strong>پیما ئش یونٹ</strong></td>
                                <td class="text-right"><strong>تفصیل</strong></td>
                            </tr>
                        </thead>
                        <tbody>';
                        $total_qty = count($saledetail); 
                            foreach($saledetail as $key=>$data){
                                $subtotal += $data->total_fretailprice;
                                $invoice.='
                                <tr>
                                <td class="text-left">'.$data->total_fretailprice.'</td>
                                <td class="text-left">'.$data->fretail_price.'</td>
                                <td class="text-left">'.$data->qty.'</td>
                                <td class="text-left">'.$data->uom_name.'</td>
                                <td class="text-right">'.$data->product_name.'</td>
                                </tr>';
                            }                 
                        $invoice.='
                        </tbody>
                        <tfoot>
                            <tr>
                            <td class="text-left">'.$subtotal.'</td>
                            <td class="text-left"></td>
                            <td class="text-left"> <b>'.$total_qty.'</b></td>
                            <td class="text-left"></td>
                            <td class="text-right"><b>ٹوٹل آئٹم</b></td>
                            </tr>
                        </tfoot>
                    </table>
                            <hr>
                            <div class="row">
                                <div class="col-sm-6">
                                    <ul class="list-unstyled float-left">
                                    <li class="text-muted text-left"><span style="color:#5d9fc5 ;">'.$freight_exp.'</span>&nbsp;:کرایہ</li>
                                    <li class="text-muted text-left"><span style="color:#5d9fc5 ;">'.$labour_exp.'</span>&nbsp;: مزدوری</li>
                                    <li class="text-muted text-left"><span style="color:#5d9fc5 ;">'.$sale->order_total.'</span>&nbsp;: آرڈر ٹوٹل</li>
                                        <li class="text-muted text-left"><span style="color:#5d9fc5 ;">'.$sale->discount.'</span>&nbsp;: ڈسکاؤنٹ</li>
                                        
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <li class="text-muted text-left"><span style="color:#5d9fc5 ;">'.$old_balance.'</span>&nbsp;: سابقہ بقایا</li>
                                        <li class="text-muted text-left"><span style="color:#5d9fc5 ;">'.$sale->total_amount.'</span>&nbsp;: قابل ادائیگی</li>
                                        <li class="text-muted text-left"><span style="color:#5d9fc5 ;">'.$sale->payment_amount.'</span>&nbsp;: وصول</li>
                                        <li class="text-muted text-left"><span style="color:#5d9fc5 ;">'.$sale->change_amount.'</span>&nbsp;: بقایا جات</li>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-4">
                            <hr>
                            <center>';
                                $invoice.=
                                    DNS1D::getBarcodeSVG($request->invoice, "C128",1.4,50);                                
                                $invoice.=' 
                            </center>
                        </div>
                        <div class="col-xl-6 mx-auto mt-2">
                            <center>
                            <h5 class="text-left m-0">Thank you for your visit</h5>
                            <h6 class="text-left m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="text-left m-0">Technic Mentors | 0300-4900046</h6>
                            </center>
                        </div>
                </div>
                        <br>
                          <center>
                          <a class="btn btn-light text-capitalize border-0" id="printButton1"
                          data-mdb-ripple-color="dark" onclick="printA5();><i class="fas fa-print text-primary" onclick="printA5();"></i> Print
                          </a>
                          </center>
                    </div>
                </center>
            </body>
            </html>
            ';
        }
        elseif ($A4 == true && $engstatus == true)
        {
            $invoice='
                <div class="container printreceipt">
                <div class="myDiv">
                    <div id="invoice_logo" class="mb-3 mx-auto" style="max-width:120px;max-height:120px">
                        <img src='.$image.' class="img-fluid">
                    </div>
                    <div class="text-left mb-3">
                        <div id="comp_logo_name">
                            <h4 class="pt-0 mt-3"><strong>'.$rcpt_name.'</strong></h4>
                        </div>
                        <h5>'.$rcpt_address.'</h5>
                        <h6>'.$rcpt_contact.'</h6>
                       
                    </div><hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h4><strong>Customer:</strong></h4>
                            <p style="margin-top:-15px"><strong>'.$sale->cust_name.'</strong></p>
                            <p style="margin-top:-20px"><strong>Contact:</strong>&nbsp;'.$sale->contact.'</p>
                            <p style="margin-top:-20px"><strong>Address:</strong>&nbsp;'.$address.'</p>
                            <p style="margin-top:-20px"><strong>Date:</strong>&nbsp;'.Carbon::parse($sale->created_at)->format('d-M-Y').'</p>
                            
                        </div>
                        <div class="col-md-6">
                            <h4><strong>Sale User:</strong></h4>
                            <p style="margin-top:-15px"><strong>'.$sale->name.'</strong></p>
                            <p style="margin-top:-20px"><strong>Invoice #:</strong>&nbsp;'.$invoice_no.'</p>
                            <p style="margin-top:-20px"><strong>Builty Contact#:</strong>&nbsp;'.$builty_contact.'</p>
                            <p style="margin-top:-20px"><strong>Builty Address:</strong>&nbsp;'.$builty_address.'</p>
                            
                        </div>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>UOM</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>';
                        $total_qty = count($saledetail); 
                        foreach($saledetail as $key=>$data){
                            $subtotal += $data->total_fretailprice;
                            $invoice.='<tr>
                                    <td>'.$data->product_name.'</td>
                                    <td>'.$data->qty.'</td>
                                    <td>'.$data->uom_name.'</td>
                                    <td>'.$data->fretail_price.'</td>
                                    <td>'.$data->total_fretailprice.'</td>
                                </tr>';
                            }
                            $invoice.='</tbody>
                            <tfoot>
                                <tr>
                                    <td><b>Total Items</b></td>
                                    <td><b>'.$total_qty.'</b></td>
                                    <td></td>
                                    <td></td>
                                    <td><b>'.$subtotal.'</b></td>
                                </tr>
                            </tfoot>
                        </table>
                        <hr>
                        <div class="row">
                            <div class="col-sm-6 text-left" style="margin-left:6px">
                                <table class"table-sm table-condensed">
                                    <tbody>
                                        <tr>
                                            <td><strong>Freight Charges :</strong></td>
                                            <td class="text-right pl-4">'.$freight_exp.'</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Labour Charges :</strong></td>
                                            <td class="text-right pl-4">'.$labour_exp.'</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Order Total :</strong></td>
                                            <td class="text-right pl-4">'.$sale->order_total.'</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Discount :</strong></td>
                                            <td class="text-right pl-4">'.$sale->discount.'</td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-sm-6 text-left" style="margin-left:-20px">
                                <table class"table-sm table-condensed">
                                    <tbody>
                                        <tr>
                                            <td><strong>Previous Balance :</strong></td>
                                            <td class="text-right pl-4">'.$old_balance.'</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Net Payable :</strong></td>
                                            <td class="text-right pl-4">'.($sale->total_amount +$old_balance).'</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Received :</strong></td>
                                            <td class="text-right pl-4">'.$sale->payment_amount.'</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Balance :</strong></td>
                                            <td class="text-right pl-4">'.(($sale->total_amount +$old_balance) - $sale->payment_amount).'</td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-12 mb-4">
                            <hr>
                            <center>';
                                $invoice.=
                                    DNS1D::getBarcodeSVG($request->invoice, "C128",1.4,50);                                
                                $invoice.=' 
                            </center>
                        </div>
                        <center>
                        <div class="col-xl-6 mx-auto mt-2">
                            <h5 class="text-center m-0">Thank you for your visit</h5>
                            <h6 class="text-center m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="text-center m-0">Technic Mentors | 0300-4900046</h6>
                        </div>
                        </center>
                        </div>
                        <br>
                        <center>
                        <a class="btn btn-light text-capitalize border-0"
                        data-mdb-ripple-color="dark" onclick="printA4();"><i class="fas fa-print text-primary" onclick="printA4();"></i> Print
                        </a>
                        </center>
                    </div>';
        }
        elseif($A4 == true && $urdustatus == true)
        {
            $invoice='<style type="text/css">
            @media print {
                @page {
                    size: 210mm 297mm;
                    margin: 0;
                }
            }
            </style>
            <div class="container printreceipt">
            <div class="myDiv">
                <div id="invoice_logo" class="mb-3 mx-auto" style="max-width:120px;max-height:120px">
                    <img src='.$image.' class="img-fluid">
                </div>
                <div class="text-right my-2">
                    <div id="comp_logo_name" class="mt-2">
                        <h4 class=""><strong>'.$rcpt_name_urdu.'</strong></h4>
                    </div>
                    <h5>'.$rcpt_address_urdu.'</h5>
                    <h6>'.$rcpt_contact.'</h6>
                </div><hr>
                <div class="row">
                    <div class="col-md-6">
                        <h4><strong>کسٹمر</strong></h4>
                        <p style="margin-top:-15px"><strong>'.$sale->cust_name.'</strong></p>
                        <p style="margin-top:-20px">'.$sale->contact.'<strong>:رابطہ</strong>&nbsp;</p>
                        <p style="margin-top:-20px">'.$address.'<strong>:پتہ</strong>&nbsp;</p>
                        <p style="margin-top:-20px">'.Carbon::parse($sale->created_at)->format('d-M-Y').'<strong>:تاریخ</strong>&nbsp;</p>
                    </div>
                    <div class="col-md-6">
                        <h4><strong>سیل صارف</strong></h4>
                        <p style="margin-top:-15px"><strong>'.$sale->name.'</strong></p>
                        <p style="margin-top:-20px"><strong>انوائس نمبر:</strong>&nbsp;'.$invoice_no.'</p>
                        <p style="margin-top:-20px"><strong>#رابطہ بلٹی:</strong>&nbsp;'.$builty_contact.'</p>
                        <p style="margin-top:-20px"><strong>بلٹی ایڈریس نمبر:</strong>&nbsp;'.$builty_address.'</strong></p>
                       
                        
                    </div>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ٹوٹل</th>
                            <th>قیمت</th>
                            <th>مقدار</th>
                            <th>پیما ئش یونٹ</th>
                            <th>تفصیل</th>
                        </tr>
                    </thead>
                    <tbody>';
                    $total_qty = count($saledetail); 
                    foreach($saledetail as $key=>$data){
                        $subtotal += $data->total_fretailprice;
                        $invoice.='<tr>
                                    <td>'.$data->total_fretailprice.'</td>
                                    <td>'.$data->fretail_price.'</td>
                                    <td>'.$data->qty.'</td>
                                    <td>'.$data->uom_name.'</td>
                                    <td>'.$data->product_name.'</td>
                                </tr>';
                        }
                        $invoice.='</tbody>
                        <tfoot>
                            <tr>
                                <td><b>'.$subtotal.'</b></td>
                                <td></td>
                                <td><b>'.$total_qty.'</b></td>
                                <td></td>
                                <td><b>ٹوٹل آئٹم</b></td>
                            </tr>
                        </tfoot>
                    </table>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 ml-auto text-right">
                            <table class"table-sm table-condensed">
                                <tbody>
                                <tr>
                                        <td class="text-right pr-4">'.$freight_exp.'</td>
                                        <td><strong>: کرایہ</strong></td>
                                    </tr>
                                    <td class="text-right pr-4">'.$labour_exp.'</td>
                                        <td><strong>: مزدوری</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-right pr-4">'.$sale->order_total.'</td>
                                        <td><strong>: آرڈر ٹوٹل</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-right pr-4">'.$sale->discount.'</td>
                                        <td><strong>: ڈسکاؤنٹ<strong></td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6 ml-auto text-right">
                            <table class"table-sm table-condensed">
                                <tbody>
                                <tr>
                                <td class="text-right pr-4">'.$old_balance.'</td>
                                    <td><strong>: سابقہ بقایا</strong></td>
                                </tr>
                                
                                <tr>
                                    <td class="text-right pr-4">'.$sale->total_amount.'</td>
                                    <td><strong>: قابل ادائیگی</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-right pr-4">'.$sale->payment_amount.'</td>
                                    <td><strong>: وصول</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-right pr-4">'.$sale->change_amount.'</td>
                                    <td><strong>: بقایا جات</strong></td>
                                </tr>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>';
                            $invoice.=
                                DNS1D::getBarcodeSVG($request->invoice, "C128",1.4,50);                                
                            $invoice.=' 
                        </center>
                    </div>
                  
                        <div class="col-xl-6 mx-auto mt-2">
                        <center>
                            <h5 class="text-center m-0">Thank you for your visit</h5>
                            <h6 class="text-center m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="text-center m-0">Technic Mentors | 0300-4900046</h6>
                        </center>
                        </div>
            </div>
                        <br>
                          <center>
                          <a class="btn btn-light text-capitalize border-0"
                          data-mdb-ripple-color="dark" onclick="printA4();"><i class="fas fa-print text-primary" onclick="printA4();"></i> Print
                          </a>
                          </center>
                </div>';
        }
        else
        {
            $invoice='
            <div class="col-md-12 printreceipt">
                <div class="row">
                    <div id="invoice_logo" class="mb-3 mx-auto" style="max-width:120px;max-height:120px">
                        <img src='.$image.' class="img-fluid">
                    </div>
                </div>
                <div class="text-left mb-3">
                    <div id="comp_logo_name">
                        <h4 class="pt-0 mt-3"><strong>'.$rcpt_name.'</strong></h4>
                    </div>
                    <h5>'.$rcpt_address.'</h5>
                    <h6>'.$rcpt_contact.'</h6>
                    <p></p>
                </div>
            </div>
            <div class="d-flex printreceipt">
                <div class="col-sm-7">
                    <ul class="list-unstyled float-left">
                        <li class="text-muted">Customer :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->cust_name.'</span></li>
                        <li class="text-muted">Served By:&nbsp;<span style="color:#5d9fc5 ;">'.$sale->name.'</span></li>
                        <li class="text-muted">Receipt # :&nbsp;<span style="color:#5d9fc5 ;">'.$invoice_no.'</span></li>
                        <li class="text-muted">Builty Contact# :&nbsp;<span style="color:#5d9fc5 ;">'.$builty_contact.'</span></li>
                        <li class="text-muted">Builty Address :&nbsp;<span style="color:#5d9fc5 ;">'.$builty_address.'</span></li>
                        
                        <li class="text-muted">Address :&nbsp;<span style="color:#5d9fc5 ;">'.$address.'</span></li>
                    </ul>
                </div>
                <div class="col-sm-5">
                    <ul class="list-unstyled float-right">
                    <li class="text-muted"><span
                    class="fw-bold">Date:&nbsp;</span>'.Carbon::parse($sale->created_at)->format('d-M-Y').'</li>
                    <li class="text-muted">Ph #</i>&nbsp;'.$sale->contact.'</li>
                   </ul>
                </div>
            </div>
            <div class="d-flex printreceipt">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title"><strong>Order summary</strong></h3>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table style="width:100%" class="table-sm   table-bordered table-condensed">
                                    <thead style="background-color:#84B0CA ;" class="text-white">
                                        <tr>
                                            <td><strong>Description</strong></td>
                                            <td class="text-left"><strong>Qty</strong></td>
                                            <td class="text-left"><strong>Price</strong></td>
                                            <td class="text-right"><strong>Total Price</strong></td>
                                        </tr>
                                    </thead>
                                    <tbody>';
                                    $total_qty = count($saledetail); 
                                        foreach($saledetail as $key=>$data){
                                            $subtotal += $data->total_fretailprice;
                                            $invoice.='
                                            <tr>
                                                <td>'.$data->product_name.'</td>
                                                <td class="text-left">'.$data->qty.'</td>
                                                <td class="text-left">'.$data->fretail_price.'</td>
                                                <td class="text-right">'.$data->total_fretailprice.'</td>
                                            </tr>';
                                        }                 
                                     $invoice.='
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td><b>Total Items</b></td>
                                            <td class="text-left"> <b>'.$total_qty.'</b></td>
                                            <td class="text-left"></td>
                                            <td class="text-right">'.$subtotal.'</td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <hr>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 text-left">
                                    <table class"table-sm table-condensed">
                                        <tbody>
                                        <tr>
                                        <td>Freight Charges:</td>
                                        <td class="text-right pl-4">'.$freight_exp.'</td>
                                    </tr>
                                    <tr>
                                        <td>Labour Charges :</td>
                                        <td class="text-right pl-4">'.$labour_exp.'</td>
                                    </tr>
                                            <tr>
                                                <td>Order Total :</td>
                                                <td class="text-right pl-4">'.$sale->order_total.'</td>
                                            </tr>
                                            <tr>
                                                <td>Discount :</td>
                                                <td class="text-right pl-4">'.$sale->discount.'</td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-sm-6 text-left">
                                    <table class"table-sm table-condensed">
                                        <tbody>
                                        <tr>
                                                <td>Previous Balance :</td>
                                                <td class="text-right pl-4">'.$old_balance.'</td>
                                            </tr>
                                          
                                            <tr>
                                                <td>Net Payable :</td>
                                                <td class="text-right pl-4">'.($sale->total_amount +$old_balance).'</td>
                                            </tr>
                                            <tr>
                                                <td>Received :</td>
                                                <td class="text-right pl-4">'.$sale->payment_amount.'</td>
                                            </tr>
                                            <tr>
                                                <td>Balance :</td>
                                                <td class="text-right pl-4">'.(($sale->total_amount +$old_balance) - $sale->payment_amount).'</td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-4">
                                <hr>
                                <center>';
                                    $invoice.=
                                        DNS1D::getBarcodeSVG($request->invoice, "C128",1.4,50);                                
                                    $invoice.=' 
                                </center>
                            </div>
                            <div>
                                <div class="col-xl-6 mx-auto mt-2">
                                    <h5 class="text-center m-0">Thank you for your visit</h5>
                                    <h6 class="text-center m-0"><b>Software Developed with love by</b></h6>
                                    <h6 class="text-center m-0">Technic Mentors | 0300-4900046</h6>
                                </div>
                                <br>
                                <center>
                                <a class="btn btn-light text-capitalize border-0"
                                data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print
                                </a>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>';
        }
       echo $invoice; 
    }

    public function invoices()
    {
        return view('Invoices.saleinvoice');
    }

    public function getinvoices(Request $request)
    {
        $dtp_from = $request->from;
        $dtp_to = $request->to;
        $mytime = Carbon::now()->format('Y-m-d');
        
        if ($dtp_from != '' && $dtp_to != '') {
            $inv_data = DB::table('sales')
                ->select('sales.*','tbl_sale_customers.customer_name')
                ->join('tbl_sale_customers', 'tbl_sale_customers.invoice_no', '=', 'sales.invoice_no')
                ->whereDate('sales.sale_date', '>=', $dtp_from)
                ->whereDate('sales.sale_date', '<=', $dtp_to)
                ->where('sales.status', '=', 'Complete')
                ->orderBy('sales.invoice_no','desc')
                ->get();
        } else {
            $inv_data = DB::table('sales')
            ->select('sales.*','tbl_sale_customers.customer_name')
            ->join('tbl_sale_customers', 'tbl_sale_customers.invoice_no', '=', 'sales.invoice_no')
                ->whereDate('sales.sale_date', '=', $mytime)
                ->where('sales.status', '=', 'Complete')
                ->orderBy('sales.invoice_no','desc')
                ->get();
        }
        
        $inv_lists = '';
        $remainingcount = 0;
    if ($inv_data->count() > 0) {

        $inv_lists .= '<table id="inv_lists" class="display table-sm table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>Sr.#</th>
                    <th>Invoice.#</th>
                    <th>Customer</th>
                    <th>Total Amount</th>
                    <th>Date</th>
                    <th>Payment Method</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($inv_data as $key => $inv_info) {
            $remainingcount = SaleDetail::where('invoice_no',$inv_info->invoice_no)->sum('remaining_qty');
            $sr = $key + 1;
            $inv_lists .= '<tr>
                <td>' . $sr . '</td>
                <td>' . $inv_info->invoice_no . '</td>
                <td>' . $inv_info->customer_name . '</td>
                <td>' . $inv_info->total_amount . '</td>
                <td>' . Carbon::parse($inv_info->sale_date)->format('d-M-Y') . '</td>
                <td>' . $inv_info->payment_method . '</td>
                <td>
                    <a href="#" id="' . $inv_info->invoice_no . '" data-toggle="tooltip" title="" class="fa fa-receipt text-danger ml-1 viewinvoice" data-original-title="Remove">
                    </a>&nbsp;&nbsp;&nbsp;';
                        if($remainingcount > 0)
                        {
                            $inv_lists .= '<a href="#" id="' . $inv_info->invoice_no . '" data-toggle="tooltip" title="" class="fa fa-truck text-primary ml-1 viewdispatch" data-original-title="Remove">
                            </a>';
                        }

                    

                    $inv_lists .= '</td>
            </tr>';
        }

        $inv_lists .= '</tbody></table>';
        echo $inv_lists;
    } else {
        echo '<h4 class="text-center text-secondary my-5">No record present in the database for this Date range!</h4>';
    }
    }
    //open register
    public function openregister(Request $request)
    {
        $register=new Cashregister();
        $register->user_id=Auth::user()->id;
        $register->opening_date=Carbon::now();
        $register->cash_in_hand=$request->cash_in_hand;
        $register->status="Open";
        $register->save();
       return redirect()->back();
    }
    //check openclose
    public function chkclose()
    {
        $status=200;
        $register = CashRegister::select('id','status')->where('user_id',Auth::user()->id)->where('status','=','Open')->latest()->first();
        if(!$register){
        $status=404;
        }
        return response()->json([
            'status'=>$status
        ]); 
    }
    //cash close view
    public function cashclose()
    {  
        $sales_total=0;
        $chequestotal=0;
        $totalreturn=0;     
        $reg=CashRegister::select('cash_in_hand','opening_date')
        ->where('status','=','Open')->where('user_id','=',Auth::user()->id)
        ->latest()->first();
        //sales
        $total_sales=DB::table('sales')
        ->select(DB::raw("SUM(total_amount) as total_amount"))
        ->where('user_id','=',Auth::user()->id)
        ->whereDate('sale_date','>=',$reg->opening_date)
        ->whereDate('sale_date','<=',Carbon::now())
        ->get();
        //Cheque Infos
        $chqamount=ChequeInfo::where('status','=','Cleared')
        ->where('user_id','=',Auth::user()->id)
        ->whereDate('chq_date','>=',$reg->opening_date)
        ->whereDate('chq_date','<=',Carbon::now())
        ->sum('chq_amount');
        //SaleReturn
        $returnamount=SaleReturn::where('user_id','=',Auth::user()->id)
        ->where('user_id','=',Auth::user()->id)
        ->whereDate('created_at','>=',$reg->opening_date)
        ->whereDate('created_at','<=',Carbon::now())
        ->sum('return_amount');
        if($returnamount)
        {
            $totalreturn=$returnamount;
        }
        if($chqamount)
        {
            $chequestotal=$chqamount;
        }
        $cash_in_hand=$reg->cash_in_hand;
        if($total_sales[0]->total_amount)
        {
            $sales_total=$total_sales[0]->total_amount;
        }
        $closing_amount=$cash_in_hand + $sales_total+$chequestotal-$totalreturn;
        return view('Sale.cashclose',compact('reg','sales_total','closing_amount','chequestotal','totalreturn'));
    }
    //close register
    public function closeregister(Request $request)
    {
       $register=CashRegister::where('user_id','=',Auth::user()->id)
       ->where('status','=','Open')->latest()->first();
       $register->closing_date=Carbon::now();
       $register->status="Close";
       $register->total_sale=$request->total_sales;
       $register->total_return=$request->total_return;
       $register->closing_amount=$request->closing_amount;
       $register->save();
       return response()->json([
        'status'=>200
       ]);
    }
    //sale return view 
    public function salereturn()
    {
        return view('Sale.salesreturn');
    }
    //sale return cart
    public function addtoreturncart(Request $request)
    {
        $status=200;
        $id=$request->prod_id;
        if($id=="")
        {
            $prod=Product::where('product_name','=',$request->search_name)
            ->orWhere('UPC_EAN','=',$request->search_name)
            ->orWhere('id','=',$request->search_name)
            ->where('product_status','=','Y')
            ->first();
            $id=$prod->id;
        }
        $pid=$id;
        $products = Product::find($id);
        $cart = session()->get('salereturncart', []);
        if(isset($cart[$pid]))
        {    
            $cart[$pid]['return_qty']=$cart[$pid]['return_qty']+$request->return_qty;  
        }
        else
        {
            $cart[$pid] = [
                "prod_id" => $products->id,
                "product_name" => $products->product_name,
                "return_qty" => $request->return_qty,
                "return_subqty" => $request->return_subqty,
                "sub_price" => $products->sub_price,
                "price" => $products->fretailprice,
            ];
        }
        session()->put('salereturncart', $cart);
        return response()->json([
            'status'=>$status
        ]);
    }
     //load purchase cart
     public function loadreturncart()
     {  $cartdata='';
         $order_total=0;
        // $cart = session()->get('cart', []);
        if(session('salereturncart'))
        {
            foreach(session('salereturncart') as $pid=>$details)
            {
             // <a href="#" id="'.$pid.'" class="text-danger mx-2 mt-1 minus_cart"><i class="fa fa-minus"></i></a>
             // <a href="#" id="'.$pid.'" class="text-success mx-2 plus_cart"><i class="fa fa-plus"></i></a>
                if ($details['return_qty']) {
                    $order_total+=($details['price'] * $details['return_qty']);
                }
                elseif ($details['return_subqty']) 
                {
                    $order_total+=($details['sub_price'] * $details['return_subqty']);
                }
                $cartdata.='
                <tr id="'.$pid.'">
                    <td>'.$details['product_name'].'</td>
                    <td>'.$details['return_qty'].'</td>
                    <td>'.$details['return_subqty'].'</td>
                    <td>'.$details['sub_price'].'</td>
                    <td>'.$details['price'].'</td>
                    <td>'.(($details['price'] * $details['return_qty'])+($details['sub_price'] * $details['return_subqty'])).'</td>
                    <td><center><a href="#" id="'.$pid.'" class="text-danger mx-1 delreturnitem"><i class="fa fa-trash"></i></a><center></td>
                </tr>';
            }
        }
        return response()->json([
            'cart'=>$cartdata,
            'order_total'=>$order_total,
        ]);
    }

    // remove from cart
    public function removesalereturn(Request $request)
    {
        $id=$request->id;
        if(session('salereturncart'))
        {
            $cart = session('salereturncart'); 
            foreach($cart as $key => $value)
            {
                if($key == $id)
                {
                    unset($cart[$key]);
                }
            }
        }
        session()->put('salereturncart', $cart);
        return response()->json([
            'status'=>200
        ]);      
    }
    //inline changing
    public function inlinechange(Request $request)
    {
      $pid=$request->id;
      $qty=$request->qty;
      $cart = session()->get('salereturncart', []);
      if(isset($cart[$pid]))
      {    
        $cart[$pid]['return_qty']=$qty;  
      }
      session()->put('salereturncart', $cart);
      return response()->json(['status'=>200]);
    }
    //empty return cart  
    public function emptyreturncart()
    {
        $cart = session()->flash('salereturncart', []);
        return response()->json([
            'status'=>200
        ]);
    }
    public function inlinechangesubqty(Request $request)
    {
      $pid=$request->id;
      $subqty=$request->subqty;
      $cart = session()->get('salereturncart', []);
      if(isset($cart[$pid]))
      {    
        $cart[$pid]['return_subqty']=$qty;  
      }
      session()->put('salereturncart', $cart);
      return response()->json(['status'=>200]);
    }
    
    public function salereturninvoice()
    {
        $count=InvoiceNo::count();
       if($count==0)
       { 
        $add_inv=new InvoiceNo;
        $add_inv->sale_return_invoice=1;
        $add_inv->save();
       }else if($count==1)
       {
        $add_inv=InvoiceNo::find(1);
        $add_inv->sale_return_invoice=$add_inv->sale_return_invoice+1;
        $add_inv->update();
       }
       $inv_no=InvoiceNo::select('sale_return_invoice')->first();
       return response()->json($inv_no);
    }

    //product checkout
    public function productreturn(Request $request)
    {
        $status=200;
        $invoice=$request->invoice_no;
        $sale_return=$request->sale_return;
        $cart = session()->get('salereturncart');

        if(session('salereturncart'))
        {
            $return_total=0;
            $return_subqty_total=0;
            foreach ($cart as $item) 
            {
                
                if($item['return_qty'] < 0)
                {
                    $status=203;
                }
                elseif ($item['return_qty'] == 0 && $item['return_subqty'] == 0) 
                {
                    $status=206;
                }
                else
                {
                    
                   //get product stock
                   $productstock = Product::where('id',$item['prod_id'])->latest('id')->first();
                   if ($productstock->qty < $item['return_qty'] || $productstock->qty < $item['return_subqty'])
                   {
                       $status=207;
                   }
                   else
                   {
                         //return detail
                    $detail=new SaleReturnDetail();
                    $detail->prod_id=$item['prod_id'];
                    $detail->prod_name=$item['product_name'];
                    $detail->user_id=Auth::user()->id;
                    $detail->invoice=$invoice;
                    if ($item['return_qty'])
                    {
                        $return_total+=($item['price'] * $item['return_qty']);
                        $total=($item['price'] * $item['return_qty']);
                        $detail->return_qty=$item['return_qty'];
                        $detail->price=$item['price'];
                        $detail->total_price=$total;
                    }
                    elseif ($item['return_subqty']) {
                        $return_subqty_total+=($item['sub_price'] * $item['return_subqty']);
                        $subqty_total=($item['sub_price'] * $item['return_subqty']);
                        $detail->return_qty=$item['return_subqty'];
                        $detail->price=$item['sub_price'];
                        $detail->total_price=$subqty_total;
                    }
                    $detail->return_detail_status='Complete';
                    
                    //update product Quantity
                    $id=$item['prod_id'];
                    $product=Product::find($id);
                    //check if sub qty = 0
                    if ($item['return_subqty'] == 0 && $item['return_qty'] != 0) 
                    {
                        $product->qty+=$item['return_qty'];
                        $product->f_equivalent+=$product->equivalent;
                    }
                    elseif ($item['return_qty'] >0 && $item['return_subqty'] >0)
                    {
                        if ($item['return_subqty'] >= $product->equivalent) 
                        {
                            // Not enough quantity in the current box, so we need to open additional boxes
                            $fullBoxes = floor($item['return_subqty'] / $product->equivalent); // Calculate the number of full boxes needed
                            $remainingPieces = $product->equivalent % $item['return_subqty']; // Calculate the remaining pieces

                            $product->qty += $fullBoxes;

                            if ($remainingPieces == 0) {
                            // The remaining pieces fill up a complete box, so the sub_qty is 0
                            $product->sub_qty = 0;
                            } else {
                            // The remaining pieces do not fill up a complete box, so the sub_qty is equal to the remaining pieces
                            $product->sub_qty = $product->equivalent - $remainingPieces;
                            $product->qty += 1; // Reduce one more box because it's not fully utilized
                            }
                        }
                        else 
                        {
                            $product->qty+=$item['return_qty'];
                            $product->sub_qty+=$item['return_subqty'];
                            $product->f_equivalent+=$product->equivalent + $item['return_subqty'];
                            
                        }
                    }
                    elseif ($item['return_qty'] == 0 && $item['return_subqty'] != 0) 
                    {
                        if ($item['return_subqty'] >= $product->equivalent) 
                        {
                            // Not enough quantity in the current box, so we need to open additional boxes
                            $fullBoxes = floor($item['return_subqty'] / $product->equivalent); // Calculate the number of full boxes needed
                            $remainingPieces = $product->equivalent % $item['return_subqty']; // Calculate the remaining pieces

                            $product->qty += $fullBoxes;

                            if ($remainingPieces == 0) {
                            // The remaining pieces fill up a complete box, so the sub_qty is 0
                            $product->sub_qty = 0;
                            } else {
                            // The remaining pieces do not fill up a complete box, so the sub_qty is equal to the remaining pieces
                            $product->sub_qty = $product->equivalent - $remainingPieces;
                          
                            $product->qty += 1; // Reduce one more box because it's not fully utilized
                            $product->f_equivalent+=$item['return_subqty'];
                            }
                        }
                        else 
                        {
                            $product->sub_qty+=$item['return_subqty'];
                            $product->f_equivalent+=$item['return_subqty'];
                        }
                    }
                    $product->save();
                    $detail->save();   
                   }

                }
            }
            //Return
                $return=new SaleReturn();
                $return->user_id=Auth::user()->id;
                
                /* $return->return_amount=$return_total; */
                $return->status='Completed';
                $return->return_invoice_no=$invoice;
                $return->return_amount=$sale_return;
                $return->save();
                $custaccount = new CustomerAccount();
                $custaccount->total_bill_amount=0;
                $custaccount->paid_amount=$return_total;
                $custaccount->cust_invoice_no=$invoice;
                $custaccount->cust_id="1";
                $custaccount->payment_method="By Cash";
                $custaccount->payment_type="Sale Return";
                $custaccount->balance=(0-$return_total);
                $custaccount->cust_acc_date=Carbon::now();
                $custaccount->save(); 
            // fetch from customer
                $customer  = Customer::where('id','=',1)->latest('id')->first();
                // add data into tblcashflow 
                $cashflow = new TblCashFlow();
                $cashflow->invoice_no = $invoice;
                $cashflow->total = $return_total;
                $cashflow->cash_in = 0;
                $cashflow->cash_out =$return_total;
                $cashflow->party = $customer ->cust_name;
                $cashflow->type = 'Sale Return Without Invoice';
                $cashflow->date = Carbon::now()->format('Y-m-d');
                $cashflow->balance = $return_total - $return_total;
                $cashflow->save();
                
                $tqty = 0;
                $Treturnamount = 0;
                $return_detail = DB::table('sale_return_details')
                ->join('products', 'products.id', '=', 'sale_return_details.prod_id')
                ->join('sale_returns', 'sale_returns.return_invoice_no', '=', 'sale_return_details.invoice')
                ->leftJoin('customers', 'customers.id', '=', 'sale_returns.cust_id')
                ->where('sale_return_details.invoice', '=', $invoice)
                ->select('products.product_name', 'sale_returns.cust_id', 'customers.cust_name','customers.contact', 'customers.fathername', 'customers.address', DB::raw("sum(sale_return_details.return_qty) as return_qty"), 'sale_return_details.price', DB::raw("sum(sale_return_details.total_price) as total_price"))
                ->groupBy('products.product_name', 'sale_returns.cust_id', 'customers.cust_name', 'customers.contact','customers.fathername', 'customers.address')
                ->get();
                $data = '';
                if (count($return_detail) > 0)
                 {
                    $data .= '
               
                <div class="text-left mb-4">
                    <h4 class="text-primary text-center"><b><u>Sale Return Detail</u></b></h4>
                </div>
                <strong>
                <h5 class="text-secondary"><b>Invoice No.&nbsp;&nbsp;&nbsp;</b>' . $invoice . '</h5>
                </strong>
                <ul class="list-unstyled float-left">';
        
                if ($return_detail[0]->cust_id != NULL) {
                    $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->cust_name . '</span></li>
                    <li class="text-muted">Father Name:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->fathername . '</span></li>
                    <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->contact . '</span></li>
                    <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->address . '</span></li>';
                } else {
                    $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                    <li class="text-muted">Father Name:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                    <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                    <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>';
                }
        
                $data .= '</ul>
                <div class="table-responsive mb-4">
                    <table class="display table-sm   table-bordered table-condensed" style="width:100%">
                        <thead>
                            <tr>
                                <th>Sr.#</th>
                                <th>Product Name</th>
                                <th class="text-left">Return Qty</th>
                                <th class="text-left">Price</th>
                                <th class="text-right">Total Price</th>
                            </tr>
                        </thead>
                        <tbody>';
        
                foreach ($return_detail as $key => $details) {
                    $Treturnamount += $details->total_price;
                    $tqty += $details->return_qty;
                    $data .= '
                    <tr>
                        <td>' . ($key + 1) . '</td>
                        <td>' . $details->product_name . '</td>
                        <td class="text-left">' . $details->return_qty . '</td>
                        <td class="text-left">' . $details->price . '</td>
                        <td class="text-right">' . $details->total_price . '</td>
                    </tr>';
                }
        
                $data .= '
                </tbody>
                <tfoot class="mt-3">
                    <tr>
                        <td><b>Total Qty</b></td>
                        <td></td>
                        <td class="text-left"><b>' . $tqty . '</b></td>
                        <td></td>
                        <td class="text-right">' . $Treturnamount . '</td>
                    </tr>
                </tfoot>
                </table>
                </div>
                <div class="row table-bordered table-condensed ml-1">
                    <div class="col-md-8">
                            <b>Return Total :</b>
                    </div>
                    <div class="col-md-4 text-right">
                            <b>'.$Treturnamount.'</b>
                    </div>
                </div>';
            } else {
                // Handle the case when there are no records found for the given invoice number.
                $data = 'No data found for invoice number ' . $invoice;
            }
            }
        else
        {
            $status=202;
        }
        return response()->json([
            "return_detail"=>$return_detail,
            "status"=>$status,
            "data"=>$data,
        ]);
    }
    //product invoice checkout
    public function productinvoicereturn(Request $request)
    {
        $status=200;
        $total_profit=0;
        
        $invoice=$request->invoice_no;
        $sale_return=$request->sale_return;
        $return_invoice_no=$request->return_invoice_no; 
        $cart = session()->get('invoicereturncart');
        
        if(session('invoicereturncart'))
        {
            $return_total=0;
            $return_subqty_total=0;
            foreach ($cart as $item) 
            {
               /*  if($item['return_qty'] <= 0 || $item['return_qty']== '')
                {
                    $status=203;
                }
                else
                { */
                //return detail
                $detail=new SaleReturnDetail();
                $return_total+=($item['price'] * $item['return_qty']);
                $return_subqty_total+=($item['price'] * $item['return_subqty']);
                $total=($item['price'] * $item['return_qty']);
                $detail->prod_id=$item['prod_id'];
                $subqty_total=($item['price'] * $item['return_subqty']);
                $detail->prod_id=$item['prod_id'];
                $detail->user_id=Auth::user()->id;
                $detail->invoice=$return_invoice_no;
                $detail->sale_invoice=$invoice;
                if ($item['return_qty']) {
                    $detail->return_qty=$item['return_qty'];
                    $detail->total_price=$total;
                }
                elseif ($item['return_subqty']) {
                    $detail->return_qty=$item['return_subqty'];
                    $detail->total_price=$subqty_total;
                }
                $detail->price=$item['price'];
                $detail->prod_name=$item['product_name'];
                $detail->return_detail_status='Complete';
                $detail->save();

                //sale details
                $sale_details=SaleDetail::where('invoice_no','=',$invoice)
                ->where('product_id','=',$item['prod_id'])->first();
                $profit=$sale_details->profit-($total-($sale_details->cost_price*$item['return_qty']));
                $total_profit+=$profit;
                if ($item['return_qty']!=null && $item['return_subqty']==null)
                {
                    $sale_details->qty-=$item['return_qty'];
                }
                elseif ($item['return_qty']==null && $item['return_subqty']!=null) 
                {
                    $sale_details->qty-=$item['return_subqty'];
                }
                
                $sale_details->total_fretailprice-=$total;
                $sale_details->profit=$profit;
                /* $sale_details->save(); */

                //update product Quantity
                $id=$item['prod_id'];
                $product=Product::find($id);
                //check if sub qty = 0
                if ($item['return_subqty'] == 0 && $item['return_qty'] != 0) 
                {
                    $product->qty+=$item['return_qty'];
                    $product->f_equivalent+=$product->equivalent;
                }
                elseif ($item['return_qty'] >0 && $item['return_subqty'] >0)
                {
                    if ($item['return_subqty'] >= $product->equivalent) 
                    {
                        // Not enough quantity in the current box, so we need to open additional boxes
                        $fullBoxes = floor($item['return_subqty'] / $product->equivalent); // Calculate the number of full boxes needed
                        $remainingPieces = $product->equivalent % $item['return_subqty']; // Calculate the remaining pieces

                        $product->qty += $fullBoxes;

                        if ($remainingPieces == 0) {
                        // The remaining pieces fill up a complete box, so the sub_qty is 0
                        $product->sub_qty = 0;
                        } else {
                        // The remaining pieces do not fill up a complete box, so the sub_qty is equal to the remaining pieces
                        $product->sub_qty = $product->equivalent - $remainingPieces;
                        $product->qty += 1; // Reduce one more box because it's not fully utilized
                        }
                    }
                    else 
                    {
                        $product->qty+=$item['return_qty'];
                        $product->sub_qty+=$item['return_subqty'];
                        $product->f_equivalent+=$product->equivalent + $item['return_subqty'];
                        
                    }
                }
                elseif ($item['return_qty'] == 0 && $item['return_subqty'] != 0) 
                {
                    if ($item['return_subqty'] >= $product->equivalent) 
                    {
                        // Not enough quantity in the current box, so we need to open additional boxes
                        $fullBoxes = floor($item['return_subqty'] / $product->equivalent); // Calculate the number of full boxes needed
                        $remainingPieces = $product->equivalent % $item['return_subqty']; // Calculate the remaining pieces

                        $product->qty += $fullBoxes;

                        if ($remainingPieces == 0) {
                        // The remaining pieces fill up a complete box, so the sub_qty is 0
                        $product->sub_qty = 0;
                        } else {
                        // The remaining pieces do not fill up a complete box, so the sub_qty is equal to the remaining pieces
                        $product->sub_qty = $product->equivalent - $remainingPieces;
                      
                        $product->qty += 1; // Reduce one more box because it's not fully utilized
                        $product->f_equivalent+=$item['return_subqty'];
                        }
                    }
                    else 
                    {
                        $product->sub_qty+=$item['return_subqty'];
                        $product->f_equivalent+=$item['return_subqty'];
                    
                    }
                }
                $product->save();
           /*  } */
            }
            //sale Update
            $sale=Sale::where('invoice_no','=',$invoice)->first();
            $sale->order_total-=$return_total;
            $sale->total_amount-=($sale->discount+$return_total);
            $sale->change_amount=($sale->payment_amount-$sale->total_amount);
            $sale->profit=$total_profit;
            $cust_id=$sale->cust_id;
            /* $sale->save(); */

            $custaccount = new CustomerAccount();
            $custaccount->total_bill_amount=0;
            $custaccount->paid_amount=$return_total;
            $custaccount->cust_invoice_no=$return_invoice_no;
            $custaccount->cust_id=$sale->cust_id;
            $custaccount->payment_method="By Cash";
            $custaccount->payment_type="Sale Return";
            $custaccount->balance=(0- $return_total);
            $custaccount->cust_acc_date=Carbon::now();
            $custaccount->save();  
          
            //Return
            $return=new SaleReturn();
            $return->user_id=Auth::user()->id;
            /* $return->return_amount=$return_total;
            $return->return_amount=$return_subqty_total; */
            $return->status='Completed';
            $return->return_invoice_no=$return_invoice_no;
            $return->sale_invoice=$invoice;
            $return->cust_id=$cust_id;
            $return->return_amount=$sale_return;
            $return->save();
            
            // fetch from customer
            $customer  = Customer::where('id','=',$cust_id)->latest('id')->first();
            // add data into tblcashflow 
            $cashflow = new TblCashFlow();
            $cashflow->invoice_no = $return_invoice_no;
            $cashflow->total = $return_total;
            $cashflow->cash_in = 0;
            $cashflow->cash_out = $return_total;
            $cashflow->party = $customer->cust_name;
            $cashflow->type = 'Sale Return With Invoice';
            $cashflow->date = Carbon::now()->format('Y-m-d');
            $cashflow->balance = $return_total - $return_total;
            $cashflow->save();
            $tqty = 0;

            $Treturnamount = 0;
            $return_detail = DB::table('sale_return_details')
            ->join('products', 'products.id', '=', 'sale_return_details.prod_id')
            ->join('sale_returns', 'sale_returns.return_invoice_no', '=', 'sale_return_details.invoice')
            ->leftJoin('customers', 'customers.id', '=', 'sale_returns.cust_id')
            ->where('sale_return_details.invoice', '=', $return_invoice_no)
            ->select('products.product_name', 'sale_returns.cust_id', 'customers.cust_name','customers.contact', 'customers.fathername', 'customers.address', DB::raw("sum(sale_return_details.return_qty) as return_qty"), 'sale_return_details.price', DB::raw("sum(sale_return_details.total_price) as total_price"))
            ->groupBy('products.product_name', 'sale_returns.cust_id', 'customers.cust_name', 'customers.contact','customers.fathername', 'customers.address')
            ->get();
            $data = '';
            if (count($return_detail) > 0) {
                $data .= '
               
                <div class="text-left mb-4">
                    <h4 class="text-primary text-center"><b><u>Sale Return Detail</u></b></h4>
                </div>
                <strong>
                <h5 class="text-secondary"><b>Invoice No.&nbsp;&nbsp;&nbsp;</b>' . $return_invoice_no . '</h5>
                </strong>
                <ul class="list-unstyled float-left">';
        
                if ($return_detail[0]->cust_id != NULL) {
                    $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->cust_name . '</span></li>
                    <li class="text-muted">Father Name:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->fathername . '</span></li>
                    <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->contact . '</span></li>
                    <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->address . '</span></li>';
                } else {
                    $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                    <li class="text-muted">Father Name:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                    <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                    <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>';
                }
        
                $data .= '</ul>
                <div class="table-responsive mb-4">
                    <table class="display table-sm   table-bordered table-condensed" style="width:100%">
                        <thead>
                            <tr>
                                <th>Sr.#</th>
                                <th>Product Name</th>
                                <th class="text-left">Return Qty</th>
                                <th class="text-left">Price</th>
                                <th class="text-right">Total Price</th>
                            </tr>
                        </thead>
                        <tbody>';
        
                foreach ($return_detail as $key => $details) {
                    $Treturnamount += $details->total_price;
                    $tqty += $details->return_qty;
                    $data .= '
                    <tr>
                        <td>' . ($key + 1) . '</td>
                        <td>' . $details->product_name . '</td>
                        <td class="text-left">' . $details->return_qty . '</td>
                        <td class="text-left">' . $details->price . '</td>
                        <td class="text-right">' . $details->total_price . '</td>
                    </tr>';
                }
        
                $data .= '
                </tbody>
                <tfoot class="mt-3">
                    <tr>
                        <td><b>Total Qty</b></td>
                        <td></td>
                        <td class="text-left"><b>' . $tqty . '</b></td>
                        <td></td>
                        <td class="text-right">' . $Treturnamount . '</td>
                    </tr>
                </tfoot>
                </table>
                </div>
                <div class="row table-bordered table-condensed ml-1">
                    <div class="col-md-8">
                            <b>Return Total :</b>
                    </div>
                    <div class="col-md-4 text-right">
                            <b>'.$Treturnamount.'</b>
                    </div>
                </div>';
            } else {
                // Handle the case when there are no records found for the given invoice number.
                $data = 'No data found for invoice number ' . $return_invoice_no;
            }
        }
        else
        {
            $status=202;
        }
        return response()->json([
            "status"=>$status,
            "data"=>$data,
        ]);
    }
    //invoice salereturn autocomplete
    public function srinvautocomplete(Request $request)
    {
        $term=$request->term;
        $data=DB::table('sale_details')
        ->select('invoice_no')
        ->where('invoice_no','LIKE','%'.$term.'%')
        ->where('status','=','Complete')
        ->distinct('invoice_no')
        ->get();
        $results = []; // Initialize the results array
        foreach ($data as $key => $v)
        {
            $results[]=array('value'=>$v->invoice_no,'label'=>$v->invoice_no);
        }
        return response()->json($results);
    }

    // add to invoice return cart
    public function addtoinvoicecart(Request $request)
    {
        $cart = session()->forget('invoicereturncart');
        $invoice_no=$request->search_invoice;
        $returnqty = 0;
        $sale_detail=SaleDetail::where('invoice_no','=',$invoice_no)->get();
        $sale=Sale::where('invoice_no','=',$invoice_no)->first();
        $customer=Customer::where('id','=',$sale->cust_id)->first();

        $cart = session()->get('invoicereturncart', []);
         //check if invoice already return two times
         $salereturncount = SaleReturn::where('sale_invoice',$invoice_no)->count();
        
         if($salereturncount == 2)
         {
             return response()->json([
                 'status'=>201
             ]);
         }
         else
         {
            foreach ($sale_detail as $details) 
            {
                if($salereturncount > 0)
                {
                    $salereturnqty = SaleReturnDetail::where('sale_invoice',$invoice_no)->sum('return_qty');
                    $returnqty = $details->qty - $salereturnqty;
                }
                else
                {
                    $returnqty = $details->qty;
                }
                $pid=$details->product_id;
                $cart[$pid] = [
                    "prod_id" => $details->product_id,
                    "uom_id" => $details->uom_id,
                    "sub_uom" => $details->sub_uom,
                    "product_name" => $details->product_name,
                    "sold_qty" => $returnqty,
                    "return_qty" => 0,
                    "return_subqty" => 0,
                    "price" => $details->fretail_price,
                    "cust_id" => $customer->id,
                    "cust_name" => $customer->cust_name,
                    "address" => $customer->address,
                    "fathername" => $customer->fathername,
                ];
                session()->put('invoicereturncart', $cart);
            }
            return response()->json([
                'status'=>200
            ]);
         }
        
    }
    //load salereturn invoice cart
    public function loadinvoicereturncart(Request $request)
    {
        $cartdata='';
        $cust_name='';
        $cust_address='';
        $cust_father='';
        $order_total=0;
       // $cart = session()->get('cart', []);
       if(session('invoicereturncart'))
       {
           foreach(session('invoicereturncart') as $pid=>$details)
           {
            $cust_name = $details['cust_name'];
            $cust_address = $details['address'];
            $cust_father = $details['fathername'];
            $tran_qty=0;
            $subtotal=0;
                if ($details['return_qty']!=null) 
                {
                    $tran_qty=$details['sold_qty']-$details['return_qty'];
                    $subtotal = ($details['price'] * $details['return_qty']);
                }
                elseif ($details['return_subqty'] != null) 
                {
                    $tran_qty=$details['sold_qty']-$details['return_subqty'];
                    $subtotal = ($details['price'] * $details['return_subqty']);
                }
                $order_total+=$subtotal;
               $cartdata.='
               <tr id="'.$pid.'">
                   <td>'.$details['product_name'].'</td>
                   <td>'.$details['sold_qty'].'</td>
                   <td>'.$details['return_qty'].'</td>
                   <td>'.$details['return_subqty'].'</td>
                   <td>'.$tran_qty.'</td>
                   <td>'.$details['price'].'</td>
                   <td>'.$subtotal.'</td>
                   <td><center><a href="#" id="'.$pid.'" data-toggle="modal" data-target="#editModal" title="" class="text-success mx-1 edititem"><i class="fa fa-edit"></i></a>
                   <a href="#" id="'.$pid.'" class="text-danger mx-1 delinvoiceitem"><i class="fa fa-trash"></i></a><center></td>
               </tr>';
           }
       }
       return response()->json([
           'cart'=>$cartdata,
           'order_total'=>$order_total,
           'cust_name'=>$cust_name,
           'address'=>$cust_address,
           'fathername'=>$cust_father,
       ]);
    }
    //inlineinvoicechange
    public function inlineinvoicechange(Request $request)
    {
        $pid=$request->id;
        $qty=$request->qty;
        $cart = session()->get('invoicereturncart', []);
        if(isset($cart[$pid]))
        {    
          $cart[$pid]['return_qty']=$qty;  
        }
        session()->put('invoicereturncart', $cart);
        return response()->json(['status'=>200]);
    }
    //inlineinvoicechangesubqty
    public function inlineinvoicechangesubqty(Request $request)
    {
        $pid=$request->id;
        $subqty=$request->subqty;
        $cart = session()->get('invoicereturncartsubqty', []);
        if(isset($cart[$pid]))
        {    
          $cart[$pid]['return_subqty']=$subqty;  
        }
        session()->put('invoicereturncartsubqty', $cart);
        return response()->json(['status'=>200]);
    }
    public function removesaleinvoicereturn(Request $request)
    {
        $id=$request->id;
        if(session('invoicereturncart'))
        {
            $cart = session('invoicereturncart'); 
            foreach($cart as $key => $value)
            {
                if($key == $id)
                {
                    unset($cart[$key]);
                }
            }
        }
        session()->put('invoicereturncart', $cart);
        return response()->json([
            'status'=>200
        ]);   
    }
    //empty invoice cart
    public function emptyinvoicecart()
    {
        $cart = session()->flash('invoicereturncart', []);
        return response()->json([
            'status'=>200
        ]);
    }
    //Cash Register Close
    public function poscashregister()
    {
        $sales_total=0;   
        $chequestotal=0;
        $totalreturn=0;   
        $reg=CashRegister::select('cash_in_hand','opening_date')->where('status','=','Open')->where('user_id','=',Auth::user()->id)->latest()->first();
        $total_sales=DB::table('sales')
        ->select(DB::raw("SUM(total_amount) as total_amount"))
        ->where('user_id','=',Auth::user()->id)
        ->whereDate('sale_date','>=',$reg->opening_date)
        ->whereDate('sale_date','<=',Carbon::now())
        ->get();
        //Cheque Infos
        $chqamount=ChequeInfo::where('status','=','Cleared')
        ->where('user_id','=',Auth::user()->id)
        ->whereDate('chq_date','>=',$reg->opening_date)
        ->whereDate('chq_date','<=',Carbon::now())
        ->sum('chq_amount');
        //SaleReturn
        $returnamount=SaleReturn::where('user_id','=',Auth::user()->id)
        ->where('user_id','=',Auth::user()->id)
        ->whereDate('created_at','>=',$reg->opening_date)
        ->whereDate('created_at','<=',Carbon::now())
        ->sum('return_amount');
        if($returnamount)
        {
            $totalreturn=$returnamount;
        }
        if($chqamount)
        {
            $chequestotal=$chqamount;
        }
        $cash_in_hand=$reg->cash_in_hand;
        if($total_sales[0]->total_amount)
        {
            $sales_total=$total_sales[0]->total_amount;
        }
        $closing_amount=$cash_in_hand+$sales_total+$chequestotal-$totalreturn;
        return response()->json([
            "sales_total"=>$sales_total,
            "cash_in_hand"=>$cash_in_hand,
            "closing_amount"=>$closing_amount,
            "cheque_total"=>$chequestotal,
            "return_amount"=>$totalreturn,
        ]);
    }
    public function holdinvoice(Request $request)
    {
        $cart = session()->get('cart');
        $invoice_no=$request->invoice_no;
        $totalcost=0;
        $balance=$request->net_payable-$request->payment_amount;
        $status=200;
        if(session('cart'))
        {   
            foreach ($cart as $item) 
            {
                $totalcost += $item['cost_price'] * $item['qty'];
            }
            // adding to sale 
            $sale = new Sale();
            $sale->user_id = Auth::user()->id;
            $sale->sale_date = Carbon::now();
            $sale->cust_id = $request->cust_id;
            $sale->invoice_no = $invoice_no;
            $sale->discount = $request->discount_amount;
            $sale->order_total = $request->order_total;
            $sale->total_amount = $request->net_payable;
            $sale->payment_amount = $request->payment_amount;
            $sale->change_amount = $request->change_amount;
            $sale->profit = $request->net_payable - $totalcost;
            $sale->status = "Hold";
            $sale->payment_method = "By Cash";
            $sale->save();
            // details
            foreach ($cart as $item) 
            {
                //calculation
                $total_cost=$item['cost_price']*$item['qty'];
                $total_fretail=$item['fretail_price']*$item['qty'];
                $profit=$total_fretail-$total_cost;
                //adding to sale details
                $saledetail = new SaleDetail();
                $saledetail->invoice_no = $invoice_no;
                $saledetail->product_id = $item['prod_id'];
                $saledetail->customer_id = $request->cust_id;
                $saledetail->uom_id = $item['uom_id'];
                $saledetail->sub_uom = $item['sub_uom'];
                $saledetail->product_name = $item['product_name'];
                $saledetail->discount = $item['discount'];
                $saledetail->qty = $item['qty'];
                $saledetail->cost_price = $item['cost_price'];
                $saledetail->retail_price = $item['retail_price'];
                $saledetail->fretail_price = $item['fretail_price'];
                $saledetail->total_costprice =  $total_cost;
                $saledetail->total_fretailprice =  $total_fretail;
                $saledetail->profit =  $profit;
                $saledetail->user_id =  Auth::user()->id;
                $saledetail->status =  "Hold";
                $saledetail->save();
            }          
        }
        else if(!session('cart'))
        {$status=202;}
        return response()->json([
            'status'=>$status,
        ]) ;
    }
    //show hold invoices
    public function holdinvoiceslist(Request $request)
    {
        $inv_data = DB::table('sales')
        ->select('sales.invoice_no','sales.created_at','sales.total_amount','sales.payment_method')
        ->where('sales.status','=','Hold')
        ->get(); 
        $inv_lists='';
        if($inv_data->count()>0)
        {
            $inv_lists .='<table id="hold_inv_list" class="display table-sm table-bordered  "style="width:100%">
                <thead>
                    <tr>
                        <th>Sr.#</th>
                        <th>Invoice.#</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                        <th>Payment Method</th>
                        <th>Action</th>
                    </tr>
                </thead>
            <tbody>';   
            foreach($inv_data as $key=>$inv_info)
            {
                $sr=$key+1;
                $inv_lists .='
                <tr>
                <td>'.$sr.'</td>
                <td>'.$inv_info->invoice_no.'</td>
                <td>'.$inv_info->total_amount.'</td>
                <td>'.Carbon::parse($inv_info->created_at)->format('d-M-Y').'</td>
                <td>'.$inv_info->payment_method.'</td>
                <td>
                    <a href="#" id="'.$inv_info->invoice_no.'" data-toggle="modal" data-target="#" title="" class="mx-1 text-primary editholdinvoice" data-original-title="Edit Task">
                        <i class="fa fa-edit"></i>
                    </a>
                    <a href="#" id="'.$inv_info->invoice_no.'" data-toggle="tooltip" title="" class="mx-1 text-danger viewholdinvoice" data-original-title="Remove">
                        <i class="fa fa-receipt"></i>
                    </a>               
                </td>
                </tr>';
            }
            $inv_lists .='</tbody></table>';
            echo $inv_lists;
        }
        else 
        {
        echo '<h4 class="text-center text-secondary my-5">No record present in the database for this Date range!</h4>';
        }
    } 
    //inline changing
    public function posinlinechange(Request $request)
    {
      $status=200;
      $pid=$request->id;
      $qty=$request->qty;
      $cart = session()->get('cart', []);
      $products = Product::find($pid);
      if ($products->manage_stock == 'Y')
      {
        if ($request->qty > $products->qty){$status=201;}
        else{
          if(isset($cart[$pid]))
          {    
              $cart[$pid]['qty']=$qty;  
          }
          session()->put('cart', $cart);
        }
        return response()->json(['status'=>$status,'prod'=>$products]);  
      }
      else
      {
          if(isset($cart[$pid]))
          {    
              $cart[$pid]['qty']=$qty;  
          }
          session()->put('cart', $cart);
        
        return response()->json(['status'=>$status,'prod'=>$products]); 
      }
    }
    // plus in cart
    public function plusincart(Request $request)
    {
        $pid=$request->id;
        $products = Product::find($pid);
        if(session('cart'))
        {
            $cart = session('cart'); 
            if(isset($cart[$pid]))
            {    
                if($cart[$pid]['qty'] < $products->qty)
                {
                    $cart[$pid]['qty']+=1;  
                    session()->put('cart', $cart);
                }
            }
        }
        return response()->json([
            'status'=>200
        ]);      
    }
    // minus from cart
    public function minusfromcart(Request $request)
    {
        $pid=$request->id;
        if(session('cart'))
        {
            $cart = session('cart'); 
            if(isset($cart[$pid]))
            {    if($cart[$pid]['qty'] > 1)
                {
                    $cart[$pid]['qty']-=1;  
                    session()->put('cart', $cart);
                }
            }
        }
        return response()->json([
            'status'=>200
        ]);      
    }
/* Hold Invocie Load */
    public function loadholdinvoice(Request $request)
    {   
        $invoice = $request->invoice_no;
        $sale_detail = SaleDetail::where('invoice_no','=',$invoice)->where('status','=','Hold')->get();
       
        $cart = session()->get('cart', []);
        foreach ($sale_detail as $pid => $list)
        {
           $cart[$pid] = [
                "product_name" => $list->product_name,
                "prod_id" => $list->product_id,
                "discount" => $list->discount,
                "qty" => $list->qty,
                "retail_price" => $list->retail_price,
                "fretail_price" => $list->fretail_price,
                "cost_price" => $list->cost_price,
                "id" => $list->id,
                "uom_id" => $list->uom_id,
                "sub_uom" => $list->sub_uom,
                "invoice_no" => $list->invoice_no,
                "status" => $list->status,
            ];
            session()->put('cart', $cart);
        }
        $sale = Sale::where('invoice_no','=',$invoice)->where('status','=','Hold')->first();

        return response()->json(["status"=>200,'sale'=>$sale]);
    }
    //sale return list
    public function salesreturnlist(){
        return view('Sale.salereturnlist');
    }

    // fetch detail
    public function getsalereturnlist(Request $request)
    {
        $dtp_from=$request->from;
        $dtp_to=$request->to;
        $inv_data = DB::table('sale_returns')
        ->select('return_invoice_no', 'return_amount', 'created_at')
        ->distinct('return_invoice_no')
        ->whereDate('created_at', '>=',$dtp_from)
        ->whereDate('created_at', '<=', $dtp_to)
        ->where('status','=','Completed')
        ->groupBy('return_invoice_no')
        ->orderBy('id','asc')
        ->get();
        
        $inv_lists ='<table id="SR_lists" class="display table-bordered table-sm  "style="width:100%">
        <thead>
        <tr>
            <th>Sr #</th>
            <th>Invoice #</th>
            <th>Return Amount</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>';   
        if($inv_data->count()>0)
        {
            foreach($inv_data as $key=>$inv_info)
            {
                $inv_lists .='
                <tr>
                    <td>'.($key+1).'</td>
                    <td>'.$inv_info->return_invoice_no.'</td>
                    <td>'.$inv_info->return_amount.'</td>
                    <td>'.Carbon::parse($inv_info->created_at)->format('d-M-Y').'</td>
                    <td>
                        <a href="#" id="'.$inv_info->return_invoice_no.'" data-toggle="tooltip" title="" class="fa fa-receipt text-danger ml-1 viewSR_detail" data-original-title="Remove">
                        </a>
                    </td>
                </tr>';
            }
        }
        $inv_lists .='</tbody></table>';
        echo $inv_lists;
    }

    //get detail
    public function salereturndetail(Request $request)
    {
        $tqty = 0;
        $Treturnamount = 0;
        $invoice_no = $request->invoice;
        $return_detail = DB::table('sale_return_details')
            ->join('products', 'products.id', '=', 'sale_return_details.prod_id')
            ->join('sale_returns', 'sale_returns.return_invoice_no', '=', 'sale_return_details.invoice')
            ->leftJoin('customers', 'customers.id', '=', 'sale_returns.cust_id')
            ->where('sale_return_details.invoice', '=', $invoice_no)
            ->select('products.product_name', 'sale_returns.cust_id','sale_returns.created_at', 'customers.cust_name','customers.contact', 'customers.fathername', 'customers.address', DB::raw("sum(sale_return_details.return_qty) as return_qty"), 'sale_return_details.price', DB::raw("sum(sale_return_details.total_price) as total_price"))
            ->groupBy('products.product_name', 'sale_returns.cust_id', 'customers.cust_name','sale_returns.created_at', 'customers.contact','customers.fathername', 'customers.address')
            ->get();
        $data = '';
        if (count($return_detail) > 0) {
            $data .= '
           
            <div class="text-left mb-4">
                <h4 class="text-primary text-center"><b><u>Sale Return Detail</u></b></h4>
            </div>
            <strong>
            <h5 class="text-secondary text-left"><b>Invoice No.&nbsp;&nbsp;&nbsp;</b>' . $invoice_no . '</h5>
            <h5 class="text-secondary text-right"><b>Date:&nbsp;&nbsp;&nbsp;</b>' . Carbon::parse($return_detail[0]->created_at)->format('d-M-Y'). '</h5>
            </strong>
            <ul class="list-unstyled float-left">';
    
            if ($return_detail[0]->cust_id != NULL) {
                $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->cust_name . '</span></li>
                <li class="text-muted">Father Name:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->fathername . '</span></li>
                <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->contact . '</span></li>
                <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $return_detail[0]->address . '</span></li>';
            } else {
                $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Father Name:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>';
            }
    
            $data .= '</ul>
            <div class="table-responsive mb-4">
                <table class="display table-sm   table-bordered table-condensed" style="width:100%">
                    <thead>
                        <tr>
                            <th>Sr.#</th>
                            <th>Product Name</th>
                            <th class="text-left">Return Qty</th>
                            <th class="text-left">Price</th>
                            <th class="text-right">Total Price</th>
                        </tr>
                    </thead>
                    <tbody>';
    
            foreach ($return_detail as $key => $details) {
                $Treturnamount += $details->total_price;
                $tqty += $details->return_qty;
                $data .= '
                <tr>
                    <td>' . ($key + 1) . '</td>
                    <td>' . $details->product_name . '</td>
                    <td class="text-left">' . $details->return_qty . '</td>
                    <td class="text-left">' . $details->price . '</td>
                    <td class="text-right">' . $details->total_price . '</td>
                </tr>';
            }
    
            $data .= '
            </tbody>
            <tfoot class="mt-3">
                <tr>
                    <td><b>Total Qty</b></td>
                    <td></td>
                    <td class="text-left"><b>' . $tqty . '</b></td>
                    <td></td>
                    <td class="text-right">' . $Treturnamount . '</td>
                </tr>
            </tfoot>
            </table>
            </div>
            <div class="row table-bordered table-condensed ml-1">
                <div class="col-md-8">
                        <b>Return Total :</b>
                </div>
                <div class="col-md-4 text-right">
                        <b>'.$Treturnamount.'</b>
                </div>
            </div>';
        } else {
            // Handle the case when there are no records found for the given invoice number.
            $data = 'No data found for invoice number ' . $invoice_no;
        }
    
        echo $data;
    }

    // Invoice chnages
    public function addinvoicematerial(Request $request)
    {
        $fileName="";
        $fileNamepre = "";
        $file=$request->file('invoicelogo');
        if($file)
        {
            $fileName=time().'.'.$file->getClientOriginalExtension();
            $file->move('storage/images/invoicelogo',$fileName);
        }
        $configcount = InvoiceConfig::count();
        if ($configcount > 0)
        {
            $config=InvoiceConfig::latest('id')->first();
           
            if($file)
            {
                if($config->sale_inv_logo)
                {
                unlink('storage/images/invoicelogo/'.$config->sale_inv_logo);
                }
            }
            else
            {
                $fileNamepre=$config->sale_inv_logo;
            }
            $config->sale_inv_language=$request->inv_language;
            if ($request->price_pos)
            {
                $config->price_pos='Y';
            }
            elseif (!$request->price_pos)
            {
                $config->price_pos=NULL;
            }
            if ($request->qty_pos)
            {
                $config->qty_pos='Y';
            }
            elseif (!$request->qty_pos)
            {
                $config->qty_pos=NULL;
            }
            $config->size=$request->size;
            if($request->invoicelogo)
            {
                $config->sale_inv_logo=$fileName;
            }
            else{
                $config->sale_inv_logo=$fileNamepre;
            }
            $config->save();
        }
        else
        {
            $config=new InvoiceConfig();
            $config->sale_inv_language=$request->inv_language;
            if ($request->price_pos)
            {
                $config->price_pos='Y';
            }
            
            if ($request->uom_pos)
            {
                $config->uom_pos='Y';
            }
            if ($request->qty_pos)
            {
                $config->qty_pos='Y';
            }
            $config->size=$request->size;
            if($request->invoicelogo)
            {
                $config->sale_inv_logo=$fileName;
            }
            else{
                $config->sale_inv_logo=$fileNamepre;
            }
            
            $config->save();

        }
      return response()->json(['status'=>200]);
    }
    //get detail
    public function getinvdetail()
    {
        $img_tag='';
        $config_detail=InvoiceConfig::select('sale_inv_language','sale_inv_logo','size','price_pos','qty_pos')
        ->latest('id')->first();
        if($config_detail)
        {
            if($config_detail->sale_inv_logo)
            {
              $image_path="storage/images/invoicelogo/$config_detail->sale_inv_logo";
              $img_tag='<a href="#" class="text-danger fa fa-trash float-right" id="remove_img"></a><br><img src="'.$image_path.'" class="avatar-img">
              <br>';
            }
        }
        return response()->json([
            'language'=>$config_detail->sale_inv_language,
            'size'=>$config_detail->size,
            'img'=>$img_tag,
            'price_pos'=>$config_detail->price_pos,
            'qty_pos'=>$config_detail->qty_pos
        ]);

    }

    //del img
    public function delinvlogo()
    {
        $config=InvoiceConfig::latest('id')->first();
        if($config->sale_inv_logo)
        {
           unlink('storage/images/invoicelogo/'.$config->sale_inv_logo);
        }
        $config->sale_inv_logo=null;
        $config->save();
        return response()->json(['status'=>200]);
    }

    //load previous balance
    public function loadpreviousbalance(Request $request)
    {
        $prev_balance=DB::table('customer_accounts')
        ->select('id')
        ->where('cust_id','=',$request->cust_id)       
        ->where('cust_id','>',1)       
        ->sum('balance');
        return response()->json($prev_balance);
    }

    public function printSmallReciept($invoiceNo){
        $rcpt_name="Technors POS";
        $engstatus=false;
        $urdustatus=false;
        $rcpt_address="Mumtaz Market Gujranwala";
        $rcpt_name_urdu="ٹیکنورز پوائنٹ آف سیل سسٹم";
        $rcpt_address_urdu="ممتاز مارکیٹ گوجرانوالہ";
        $rcpt_contact="+92(3)111 122 144";
        $image="/tminvoicelogo.png";
        $config=TblBusinessDetails::latest('id')->first();
        if($config)
        {
           $rcpt_name=$config->Bus_Name;
           $rcpt_name_urdu=$config->Bus_Name_Ur;
           $rcpt_address=$config->Bus_Address;
           $rcpt_address_urdu=$config->Bus_Address_Ur;
           $rcpt_contact=$config->Bus_Contact1;
        }
        $inv_config=InvoiceConfig::latest('id')->first();
        if($inv_config)
        {
            if($inv_config->sale_inv_language==="English")
            {
               $engstatus=true;
            }
            else if($inv_config->sale_inv_language==="urdu")
            {
                $urdustatus=true;
            }
            if($inv_config->sale_inv_logo)
            {
                $image="storage/images/invoicelogo/$inv_config->sale_inv_logo";
            }
        }
        
        $invoice="";
        $invoice_no=$invoiceNo;
        $total_qty=0;
        $old_balance=0;
        $subtotal = 0;
        $sale=DB::table('sales')
        ->select('customers.cust_name','users.name', 'customers.address','sales.cust_id','sales.created_at' ,'customers.contact','sales.order_total','sales.total_amount', 'sales.discount', 'sales.payment_method', 'sales.payment_amount', 'sales.change_amount')
        ->leftJoin('customers','customers.id','=','sales.cust_id')
        ->leftJoin('users','users.id','=','sales.user_id')
        ->where('sales.invoice_no','=',$invoice_no)
        ->first();
        //   sale details
        
        $saledetail=DB::table('sale_details')
        ->select('products.product_name', 'sale_details.qty', 'sale_details.discount', 'sale_details.fretail_price', 'sale_details.total_fretailprice')
        ->join('sales','sales.invoice_no','=','sale_details.invoice_no')
        ->join('products','products.id','=','sale_details.product_id')
        ->where('sale_details.invoice_no','=',$invoice_no)
        ->get();
        
        $prev_balance=DB::table('customer_accounts')
        ->where('cust_id','=',$sale->cust_id)
        ->where('id','<',function($query) use($invoice_no) {
            $query->from('customer_accounts')
            ->select('id')
            ->where('cust_invoice_no','=',$invoice_no);
        })
        ->sum('balance');
        if($prev_balance)
        {
            $old_balance=$prev_balance;
        }
         
        if($engstatus==true || !$inv_config)
        {
            $invoice='
            <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta http-equiv="X-UA-Compatible" content="IE=edge">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Document</title>
                    <script src="js/plugin/webfont/webfont.min.js" media="all"></script>

                    <link type="text/css" rel="stylesheet" href="css/bootstrap.min.css" media="all">
                    <link type="text/css" rel="stylesheet" href="css/atlantis.min.css" media="all">

                    <link type="text/css" rel="stylesheet" href="css/demo.css" media="all">

                    <style>
                        @page { margin: 5px; }
                        body { margin: 5px; }
                    </style>
                </head>
                <body>
                    <div class="col-md-12">
                        <div class="row">
                            <div id="invoice_logo" class="mb-3 mx-auto" style="max-width:120px;max-height:120px">
                                <img src='.$image.' class="img-fluid">
                            </div>
                        </div>
                        <div class="text-left mb-3">
                            <div id="comp_logo_name">
                                <h4 class="pt-0 mt-3"><strong>'.$rcpt_name.'</strong></h4>
                            </div>
                            <h5>'.$rcpt_address.'</h5>
                            <h6>'.$rcpt_contact.'</h6>
                            <p></p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="col-sm-7">
                            <ul class="list-unstyled float-left">
                                <li class="text-muted">Customer :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->cust_name.'</span></li>
                                <li class="text-muted">Served By:&nbsp;<span style="color:#5d9fc5 ;">'.$sale->name.'</span></li>
                                <li class="text-muted">Receipt # :&nbsp;<span style="color:#5d9fc5 ;">'.$invoice_no.'</span></li>
                            </ul>
                        </div>
                        <div class="col-sm-5">
                            <ul class="list-unstyled float-right">
                            <li class="text-muted"><span
                            class="fw-bold">Date:&nbsp;</span>'.Carbon::parse($sale->created_at)->format('d-M-Y').'</li>
                            <li class="text-muted">Ph #</i>&nbsp;'.$sale->contact.'</li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="col-md-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title"><strong>Order summary</strong></h3>
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table style="width:100%" class="table-sm table-bordered table-bordered table-condensed">
                                            <thead style="background-color:#84B0CA ;" class="text-white">
                                                <tr>
                                                    <td><strong>Description</strong></td>
                                                    <td class="text-left"><strong>Qty</strong></td>
                                                    <td class="text-left"><strong>Price</strong></td>
                                                    <td class="text-right"><strong>Total Price</strong></td>
                                                </tr>
                                            </thead>
                                            <tbody>';
                                            $total_qty = count($saledetail); 
                                                foreach($saledetail as $key=>$data){
                                                    $subtotal += $data->total_fretailprice;
                                                    $invoice.='
                                                    <tr>
                                                        <td>'.$data->product_name.'</td>
                                                        <td class="text-left">'.$data->qty.'</td>
                                                        <td class="text-left">'.$data->fretail_price.'</td>
                                                        <td class="text-right">'.$data->total_fretailprice.'</td>
                                                    </tr>';
                                                }                 
                                                $invoice.='
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td><b>Total Items</b></td>
                                                    <td class="text-left"> <b>'.$total_qty.'</b></td>
                                                    <td class="text-left"></td>
                                                    <td class="text-right">'.$subtotal.'</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <hr>
                                    </div>
                                    <div class="d-flex">
                                        <div class="col-sm-12 text-left">
                                            <table class"table-sm table-condensed">
                                                <tbody>
                                                    <tr>
                                                        <td>Order Total :</td>
                                                        <td class="text-right pl-4">'.$sale->order_total.'</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Discount :</td>
                                                        <td class="text-right pl-4">'.$sale->discount.'</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Previous Balance :</td>
                                                        <td class="text-right pl-4">'.$old_balance.'</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Net Payable :</td>
                                                        <td class="text-right pl-4">'.($sale->total_amount +$old_balance).'</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Received :</td>
                                                        <td class="text-right pl-4">'.$sale->payment_amount.'</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Balance :</td>
                                                        <td class="text-right pl-4">'.(($sale->total_amount +$old_balance) - $sale->payment_amount).'</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 mb-4">
                                        <hr>
                                        <center>';
                                            $invoice.=
                                                DNS1D::getBarcodeSVG($invoiceNo, "C128",1.4,50);                                
                                            $invoice.=' 
                                        </center>
                                    </div>
                                    <div>
                                        <div class="col-xl-6 mx-auto mt-2">
                                            <h5 class="text-left m-0">Thank you for your visit</h5>
                                            <h6 class="text-left m-0"><b>Software Developed with love by</b></h6>
                                            <h6 class="text-left m-0">Technic Mentors | 0300-4900046</h6>
                                        </div>
                                        <br>
                                        <center>
                                        <a class="btn btn-light text-capitalize border-0"
                                        data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print
                                        </a>
                                        </center>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
                    <script src="js/core/jquery.3.2.1.min.js"></script>
                    <script src="js/core/popper.min.js"></script>
                    <script src="js/core/bootstrap.min.js"></script>
                
                    <script src="js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
                    <script src="js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

                    <script src="js/plugin/datatables/datatables.min.js"></script>
                    <script src="js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>   
                    <script src="js/atlantis.min.js"></script>
                    <script src="js/setting-demo.js"></script>
                    <script src="js/printThis.js"></script>    
                </body>         
            </html>';
        }else if($urdustatus)
        {
            $invoice='
            <div>
                <div class="col-md-12">
                    <div class="row">
                        <div id="invoice_logo" class="mb-2 mx-auto">
                            <img src='.$image.' class="img-fluid" style="max-width:120px;max-height:120px">
                        </div>
                    </div>
                    <div class="text-left my-2">
                        <div id="comp_logo_name" class="mt-2">
                            <h4 class=""><strong>'.$rcpt_name_urdu.'</strong></h4>
                        </div>
                        <h5>'.$rcpt_address_urdu.'</h5>
                        <h6>'.$rcpt_contact.'</h6>
                        <p></p>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="col-sm-7">
                        <ul class="list-unstyled float-left">
                            <li class="text-muted">کسٹمر :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->cust_name.'</span></li>
                            <li class="text-muted">نمائندہ :&nbsp;<span style="color:#5d9fc5 ;">'.$sale->name.'</span></li>
                            <li class="text-muted">رسید نمبر :&nbsp;<span style="color:#5d9fc5 ;">'.$invoice_no.'</span></li>
                        </ul>
                    </div>      
                    <div class="col-sm-5">
                        <ul class="list-unstyled float-right">
                        <li class="text-muted"><span>'.Carbon::parse($sale->created_at)->format('d-M-Y').'<span> : تاریخ</li>
                        <li class="text-muted"><span>'.$sale->contact.'</span> : فون نمبر</li>
                    </ul>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title"><strong>Order summary</strong></h3>
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table style="width:100%" class="table-sm  table-bordered table-condensed">
                                        <thead style="background-color:#84B0CA ;" class="text-white">
                                            <tr>
                                                <td class="text-left"><strong>ٹوٹل</strong></td>
                                                <td class="text-left"><strong>قیمت</strong></td>
                                                <td class="text-left"><strong>مقدار</strong></td>
                                                <td class="text-right"><strong>تفصیل</strong></td>
                                            </tr>
                                        </thead>
                                        <tbody>';
                                        $total_qty = count($saledetail); 
                                            foreach($saledetail as $key=>$data)
                                            {
                                                $subtotal += $data->total_fretailprice;
                                                
                                                $invoice.='
                                                <tr>
                                                <td class="text-left">'.$data->total_fretailprice.'</td>
                                                <td class="text-left">'.$data->fretail_price.'</td>
                                                <td class="text-left">'.$data->qty.'</td>
                                                <td class="text-right">'.$data->product_name.'</td>
                                                </tr>';
                                            }                 
                                        $invoice.='
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                            <td class="text-left">'.$subtotal.'</td>
                                            <td class="text-left"> <b>'.$total_qty.'</b></td>
                                            <td class="text-left"></td>
                                            <td class="text-right"><b>ٹوٹل آئٹم</b></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <hr>
                                </div>
                                <div class="d-flex">
                                    <div class="ml-auto text-right">
                                        <table class"table-sm table-bordered table-condensed">
                                            <tbody>
                                                <tr>
                                                    <td class="text-right pr-4">'.$sale->order_total.'</td>
                                                    <td>: آرڈر ٹوٹل</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right pr-4">'.$sale->discount.'</td>
                                                    <td>: ڈسکاؤنٹ</td>
                                                </tr>
                                                <tr>
                                                <td class="text-right pr-4">'.$old_balance.'</td>
                                                    <td>: سابقہ بقایا</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right pr-4">'.$sale->total_amount.'</td>
                                                    <td>: قابل ادائیگی</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right pr-4">'.$sale->payment_amount.'</td>
                                                    <td>: وصول</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right pr-4">'.$sale->change_amount.'</td>
                                                    <td>: بقایا جات</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-sm-12 mb-4">
                                    <hr>
                                    <center>';
                                        $invoice.=
                                            DNS1D::getBarcodeSVG($request->invoice, "C128",1.4,50);                                
                                        $invoice.=' 
                                    </center>
                                </div>
                                <div>
                                    <div class="col-xl-6 mx-auto mt-2">
                                        <h5 class="text-left m-0">Thank you for your visit</h5>
                                        <h6 class="text-left m-0"><b>Software Developed with love by</b></h6>
                                        <h6 class="text-left m-0">Technic Mentors | 0300-4900046</h6>
                                    </div>
                                    <br>
                                <center>
                                <a class="btn btn-light text-capitalize border-0"
                                data-mdb-ripple-color="dark"><i class="fas fa-print text-primary"></i> Print
                                </a>
                                </center>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>';
        }
    //    echo $invoice; 
        $dompdf = new Dompdf();
        $dompdf->loadHtml($invoice);
        $dompdf->setBasePath(realpath('/public/assets/'));
        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper([2, 2, 600, 250], 'landscape');
        
        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF to Browser
       return $dompdf->stream();
    }
    public function fetchsubuomdata(Request $request)
    {
        if ($request->uom)
        {
            $data['uom'] = Product::where("id",'=',$request->product_id)->where("uom_id",'=',$request->uom)->latest('id')->first();
            return response()->json($data);
        }
        elseif ($request->sub_uom)
        {
            $data['subuoms'] = Product::where("id",'=',$request->product_id)->where("sub_uom",'=',$request->sub_uom)->latest('id')->first();
            return response()->json($data);
        }
        
    }
    public function getposconfig()
    {
        $data = InvoiceConfig::
        latest('id')->first();
        return response()->json($data);
    }
    public function updateposconfig(Request $request)
    {
        $checkboxId = $request->input('checkboxId');
        $isChecked = $request->input('isChecked');

        // Update the corresponding field in the database
        InvoiceConfig::latest('id')->update([$checkboxId => $isChecked]);

        return response()->json(['message' => 'Config updated successfully']);
    }

    public function editsalewithinvoicereturn(Request $request)
    {
        $sessionData = session('invoicereturncart');
        $matchingProducts = [];

        foreach ($sessionData as $product) {
            if (isset($product['prod_id']) && strcmp($product['prod_id'], $request->pid) === 0) {
                $matchingProducts[] = $product;
            }
        }

        return response()->json($matchingProducts);
    }
    public function updatesalewithinvoicereturn(Request $request)
    {
        $data = $request->all();
        $sessionData = session('invoicereturncart');
        $matchingProducts = [];
        if ($data['return_qty'] > $data['sold_qty'] || $data['return_subqty'] > $data['sold_qty'])
        {
            return response()->json(['status'=>201]);
        }
        else
        {
            foreach ($sessionData as &$product)
            {
                if (isset($product['prod_id']) && strcmp($product['prod_id'], $data['pro_id']) === 0) {
                    if ($data['return_qty'] != null)
                    {
    
                        $product['return_qty'] = $data['return_qty'];
    
                    } else {
                        $product['return_subqty'] = $data['return_subqty'];
                    }
                    $matchingProducts[] = $product;
                }
            }
        
            session(['invoicereturncart' => $sessionData]);
            return response()->json(['status'=>200]);
        }
       
    }
    public function dispatchdetail(Request $request)
    {
        $invoice = $request->invoice;
        $sale = Sale::where('invoice_no', '=', $invoice)->latest('id')->first();
        $dispatch = TblDispatch::where('invoice_no', '=', $invoice)->latest('id')->first();
        $cust = TblSaleCustomer::where('customer_id', '=', $sale->cust_id)->where('invoice_no',$sale->invoice_no)->latest('id')->first();
        $sale_detail = SaleDetail::where('invoice_no', '=', $invoice)->get();
        $dispatchedqtysum = SaleDetail::where('invoice_no', '=', $invoice)->sum('dispatch_qty');
        $dispatchedtransporter = TblDispatchDetail::where('invoice_no', '=', $invoice)->count('transporter_id');
        $transporters = TblTransporter::all(); // Fetch all transporters from the TblTransporter model
        $labours = TblLabour::all(); // Fetch all transporters from the TblTransporter model
        $dispatchdata = DB::table('tbl_dispatch_details')
        ->join('products','products.id','=','tbl_dispatch_details.product_id')
        ->leftjoin('tbl_transporters','tbl_transporters.id','=','tbl_dispatch_details.transporter_id')
        ->leftjoin('tbl_labours','tbl_labours.id','=','tbl_dispatch_details.labour_id')
        ->where('tbl_dispatch_details.invoice_no',$invoice)
        ->select('tbl_dispatch_details.*','products.product_name','tbl_transporters.trans_name')
        ->get();
        $dispatchcart = session()->get('dispatchcart', []);
        foreach ($dispatchdata as $key => $details)
        {
            $pid =$details->product_id;
            $cart[$pid] = [         
            "id" => $details->id,
            "product_name" => $details->product_name,
            "invoice_no" => $details->invoice_no,
            "user_id" => $details->user_id,
            "customer_id" => $details->customer_id,
            "product_id" => $details->product_id,
            "cost_price" => $details->cost_price,
            "retail_price" => $details->retail_price,
            "fretail_price" => $details->fretail_price,
            "sub_uom" => $details->sub_uom,
            "uom_id" => $details->uom_id,
            "total_costprice" => $details->total_costprice,
            "total_fretailprice" => $details->total_fretailprice,
            "discount" => $details->discount,
            "profit" => $details->profit,
            "qty" => $details->qty,
            "remaining_qty" => $details->remaining_qty,
            "dispatch_qty_now" => 0,
            ];
            // Update $dispatchcart with the values of $cart
        $dispatchcart[$pid] = $cart[$pid];
        }
        session()->put('dispatchcart', $dispatchcart);
        $data = '';
        $dataout = '';
        $data .= '
            <strong>
            <h4 class="text-secondary" >Sale Invoice# ' . $invoice . '</h4>
            
        </strong>
        <div class="text-left mb-4">
            <h4 class="text-primary"><b><u>Dispatch Details</u></b></h4>
        </div>
        <h5 class="text-secondary text-right" style="margin-top:-20px"><b>Date:&nbsp;&nbsp;&nbsp;</b>' . date('d-m-Y', strtotime($sale->sale_date)) . '</h5>
        <ul class="list-unstyled float-left" style="margin-top:-20px">';

        if ($cust->id != NULL) {
            $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $cust->customer_name . '</span></li>
                <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $cust->customer_contact . '</span></li>
                <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $cust->customer_address . '</span></li>
                <li class="text-muted">Builty Contact#:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $sale->builty_contact . '</span></li>
                <li class="text-muted">Builty Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $sale->builty_address . '</span></li>
                ';
        } else {
            $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Builty Contact#:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Builty Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                ';
        }
        $data .= '</ul>

        <div class="table-responsive mb-4">
            <table class="display table-sm table-bordered table-condensed" id="saledispatchtable" style="width:100%">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th class="text-left">QTY</th>
                        <th class="text-left">Remaining QTY</th>
                        <th class="text-right">Dispatch QTY Now</th>
                    </tr>
                </thead>
                <tbody>';
        foreach (session('dispatchcart') as $pid => $details) {
            $data .= '
                <tr id="'.$pid.'" product_id="'.$details['product_id'].'">
                    <td>' . $details['product_name'] . '</td>
                    <td class="text-left">' . $details['qty'] . '</td>
                    <td class="text-left">' . $details['remaining_qty'] . '</td>
                    <td class="text-right editable-cell dispatchQty" id="dispatchQty_' . $details['id'] . '" contenteditable="true">'.$details['dispatch_qty_now'].'</td>
                </tr>';
        }

        $data .= '
                </tbody>
            </table>
        </div>
        <div class="row">
        <input type="hidden" name="invoice" value="'.$invoice.'" id="invoice_no">
        <div class="col-md-3 form-group">
        <label for="transporterSelect" class="text-left">Select Transporter: <span style="color:red">*</span></label>
        <select name="transporter_id" id="transporterSelect" class="form-control form-control-sm">
            <option value="" selected>Please Select transporter</option>';
        
            // Populate the dropdown with transporter data
            foreach ($transporters as $transporter) {
                $data .= '<option value="' . $transporter->id . '">' . $transporter->trans_name . '</option>';
            }
        
        $data .= '</select>
        </div>
        <div class="col-md-4 form-group">
            <label for="" class="text-left">Vehicle#: <span style="color:red">*</span></label>
            <input type="text" name="vehicle_no" value="" id="dispatchvehicle_no" class="form-control form-control-sm">
        </div>
        <div class="col-md-4 form-group">
            <label for="" class="text-left">Total Freight:</label>
            <input type="number" name="" id="freight_exp" class="form-control form-control-sm" value="'.$dispatch->freight_exp.'" readonly>
        </div>
        <div class="col-md-4 form-group">
            <label for="" class="text-left">Freight Charges: <span style="color:red">*</span></label>
            <input type="number" name="freight_exp" id="freight_charge" class="form-control form-control-sm" value="0" onkeyup="updateBalanceFreight();">
        </div>
        <div class="col-md-4 form-group">
            <label for="" class="text-left">Balance Freight:</label>
            <input type="number" name="" id="freight_balance" class="form-control form-control-sm" value="'.$dispatch->freight_exp.'" readonly>
        </div>
        </div>';
        $data .= '
        </tbody>
        </table>
        <div class="row container">
        <div class="table-responsive mb-4">';
        $dispatchdetaildata = DB::table('tbl_dispatch_details')
        ->leftjoin('tbl_transporters', 'tbl_transporters.id', '=', 'tbl_dispatch_details.transporter_id')
        ->where('tbl_dispatch_details.invoice_no', $invoice)
        ->where('tbl_dispatch_details.dispatch_qty', '>',0)
        ->select('tbl_dispatch_details.dispatch_no','tbl_dispatch_details.freight_exp','tbl_dispatch_details.transporter_id','tbl_dispatch_details.created_at','tbl_dispatch_details.dispatch_no','tbl_transporters.trans_name')
        ->distinct('tbl_dispatch_details.dispatch_no','tbl_dispatch_details.freight_exp','tbl_dispatch_details.transporter_id','tbl_dispatch_details.created_at','tbl_dispatch_details.dispatch_no','tbl_transporters.trans_name')  // Add this line to make the query distinct based on dispatch_no
        ->get();
        
    

        $dispatchfreight = 0;
        $dispatchtransporter = 'NILL';
        $data .= '<table class="display table-sm table-bordered table-condensed " id="" style="width:100%">';
        if($dispatchedqtysum > 0)
        {
            foreach ($dispatchdetaildata as $key => $details) 
            {
                if($details->freight_exp!=NULL)
                    {
                        $dispatchfreight = $details->freight_exp;
                    }
                    elseif($details->freight_exp==NULL)
                    {

                        $dispatchfreight = 0;
                    }
                    if($details->transporter_id!=NULL)
                    {
                        $dispatchtransporter = $details->trans_name;
                    }
                    elseif($details->transporter_id==NULL)
                    {
                        $dispatchtransporter = 'NILL';
                    }
                    if($dispatchedtransporter > 0)
                    {
                        if($details->transporter_id)
                        {
                            $data .= '<thead>
                            <tr style="background-color:darkgray; border: 2px solid black;">
                            <th class="text-left" style="border: 2px solid black; width:250px;"><strong>Date:&nbsp;'.Carbon::parse($details->created_at)->format('d-M-Y').'</strong></th>
                                <th class="text-left" style="border: 2px solid black; width:200px;"><strong>Invoice#:&nbsp;'.$details->dispatch_no.'</strong></th>
                                <th class="text-left" style="border: 2px solid black;"><strong>Freight:&nbsp;'.$dispatchfreight.'</strong></th>
                                <th class="text-left" style="border: 2px solid black;"><strong>Transporter:&nbsp;'.$dispatchtransporter.'</strong></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr style="background-color:lightgray;color:black; border: 2px solid black;">
                                <td class="text-left" style="border: 2px solid black;" colspan="2"><b>Product</b></td>
                                <td class="text-left" style="border: 2px solid black;" colspan="2"><b>Dispatch Qty</b></td>
                            </tr>';
                            $dispatchproductdata = TblDispatchDetail::where('dispatch_no',$details->dispatch_no)
                            ->where('dispatch_qty','>',0)->get();
                            foreach($dispatchproductdata as $key=>$list)
                            {
                                $data.='
                                <tr style="border: 2px solid black;">
                                    <td class="text-left" style="border: 2px solid black;" colspan="2">'.$list->product_name.'</td>
                                    <td class="text-left" style="border: 2px solid black;" colspan="2">'.$list->dispatch_qty.'</td>
                                </tr>';
                            }
                        }
                    }
                }
            }
        

        $data .= '
                </tbody>
            </table>
        </div>
            </div>
            ';
        
        return response()->json([
            "data"=>$data,
        ]);
    }
    public function inlinesaledispatchchange(Request $request)
    {
        /* $pid=$request->product_id; */
        $pid=$request->id;
        $qty=$request->qty;
        $dispatchinvoice_no=$request->dispatchinvoice_no;
        $cart = session()->get('dispatchcart', []);
         $remaining_qty = $cart[$pid]['remaining_qty'] - $qty;
            if($qty > $cart[$pid]['remaining_qty'])
            {
                return response()->json([
                    'status'=>201,
                ]);
            }
           
            else
            {
                $cart[$pid]['dispatch_qty_now']=$qty;
                session()->put('dispatchcart', $cart);
                return response()->json([
                    'status'=>200,
                    'cart'=>$cart,
                ]); 
            }
        
    }
    public function storedispatch(Request $request)
    {
            $invoice = $request->invoice_no;
            $dispatchinvoice_no = $request->dispatchinvoice_no;
            $transporterSelect = $request->transporterSelect;
            $vehicle_no = $request->vehicle_no;
            $freight_charge = $request->freight_charge;
            $freight_exp = $request->freight_exp;

            if(!$transporterSelect)
            {
                return response()->json(["status"=>201]);
            }
            elseif(!$vehicle_no)
            {
                return response()->json(["status"=>202]);
            }
            elseif($freight_charge == null)
            {
                return response()->json(["status"=>203]);
            }
            elseif($freight_charge < 0)
            {
                return response()->json(["status"=>203]);
            }
            elseif($freight_charge > $freight_exp)
            {
                return response()->json(["status"=>204]);
            }
            else
            {
                $sale = Sale::where('invoice_no',$invoice)->first();
                $dispatch = TblDispatch::where('invoice_no',$invoice)->first();
                $dispatch->freight_exp -= $request->freight_charge;
                $dispatch->save();
                //update transporter id against invoice_no of last record
               /*  $dispatch = TblDispatchDetail::where('invoice_no',$invoice)->get(); */
                $dispatch = session()->get('dispatchcart', []);
                foreach ($dispatch as $key => $list) 
                {
                    //insert data into dispatch table
                     $dispatch = new TblDispatchDetail();
                     $dispatch->product_name = $list['product_name'];
                     $dispatch->invoice_no = $list['invoice_no'];
                     $dispatch->dispatch_no = $dispatchinvoice_no;
                     $dispatch->transporter_id = $transporterSelect;
                     $dispatch->vehicle_no = $vehicle_no;
                     $dispatch->freight_exp = $freight_charge;
                     $dispatch->user_id = $list['user_id'];
                     $dispatch->customer_id = $list['customer_id'];
                     $dispatch->product_id = $list['product_id'];
                     $dispatch->cost_price = $list['cost_price'];
                     $dispatch->retail_price = $list['retail_price'];
                     $dispatch->sub_uom = $list['sub_uom'];
                     $dispatch->uom_id = $list['uom_id'];
                     $dispatch->total_costprice = $list['total_costprice'];
                     $dispatch->total_fretailprice = $list['total_fretailprice'];
                     $dispatch->fretail_price = $list['fretail_price'];
                     $dispatch->discount = $list['discount'];
                     $dispatch->profit = $list['profit'];
                     $dispatch->qty = $list['qty'];
                     $dispatch->dispatch_qty = $list['dispatch_qty_now'];
                     $dispatch->remaining_qty = $list['remaining_qty'] - $list['dispatch_qty_now'];
                     $dispatch->status = 'Dispatched';
                     $dispatch->save();
                     $cart = SaleDetail::where('invoice_no',$list['invoice_no'])->where('product_id',$list['product_id'])->first();
                     $cart->dispatch_qty+=$list['dispatch_qty_now'];
                     $cart->remaining_qty=$list['remaining_qty'] - $list['dispatch_qty_now'];
                     $cart->save();  
                }
                if ($request->freight_charge > 0) 
                {
                    //insert into transporter account
                    $transporteraccount = new TblTransporterAccount();
                    $transporteraccount->trans_id = $request->transporterSelect;
                    $transporteraccount->trans_invoice_no = $request->dispatchinvoice_no;
                    $transporteraccount->total_bill_amount = $request->freight_charge;
                    $transporteraccount->paid_amount = 0;
                    $transporteraccount->balance = $request->freight_charge - 0;
                    $transporteraccount->payment_type = 'Freight Payment';
                    $transporteraccount->payment_method = 'By Cash';
                    $transporteraccount->labour_acc_date = Carbon::now()->format('Y-d-m');
                    $transporteraccount->save();
                }
                
                $dispatch_detailinvoice = DB::table('tbl_dispatch_details')
                ->where('tbl_dispatch_details.dispatch_no',$dispatchinvoice_no)
                ->get();
                $dispatchcustomer = TblSaleCustomer::where('customer_id',$sale->cust_id)->where('invoice_no',$sale->invoice_no)->first();
                
                $data = '';
                if (count($dispatch_detailinvoice) > 0) {
                    $data .= '
               
                
                <strong>
                <h5 class="text-secondary"><b>Invoice No.&nbsp;&nbsp;&nbsp;</b>' . $dispatchinvoice_no . '</h5>
                </strong>
                <ul class="list-unstyled float-left">';
        
                if ($dispatchcustomer->customer_id != NULL) {
                    $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $dispatchcustomer->customer_name . '</span></li>
                    <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $dispatchcustomer->customer_contact . '</span></li>
                    <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $dispatchcustomer->customer_address . '</span></li>
                    <li class="text-muted">Builty Contact#:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $sale->builty_contact . '</span></li>
                    <li class="text-muted">Builty Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $sale->builty_address . '</span></li>
                    ';
                } else {
                    $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                    <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                    <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>';
                }
        
                $data .= '</ul>
                <div class="table-responsive mb-4">
                    <table class="display table-sm   table-bordered table-condensed" style="width:100%">
                        <thead>
                            <tr>
                                <th>Sr.#</th>
                                <th>Product Name</th>
                                <th class="text-left">Dispatched Qty</th>
                            </tr>
                        </thead>
                        <tbody>';
                $dispatchtransporter="";
                $dispatchvehicleno="";
                $dispatchfreightcharges="";
                foreach ($dispatch_detailinvoice as $key => $details) {
                    if($details->dispatch_qty > 0)
                    {
                        $dispatchtransporter = TblTransporter::where('id',$details->transporter_id)->first();
                        $dispatchvehicleno = $details->vehicle_no;
                        $dispatchfreightcharges = $details->freight_exp;
                        $data .= '
                        <tr>
                            <td>' . ($key + 1) . '</td>
                            <td>' . $details->product_name . '</td>
                            <td class="text-left">' . $details->dispatch_qty . '</td>
                        </tr>';
                    }
                    
                }
        
                $data .= '
                </tbody>
                </table>
                </div>
                <div class="row table-bordered table-condensed ml-1">
                    <div class="col-md-8">
                            <b>Transporter :</b>&nbsp;<b>'.$dispatchtransporter->trans_name.'</b>

                    </div>
                    <div class="col-md-8">
                            <b>Vehicle# :</b>&nbsp; <b>'.$dispatchvehicleno.'</b>
                    </div>
                    <div class="col-md-8">
                            <b>Freight Charges :</b>&nbsp; <b>'.$dispatchfreightcharges.'</b>
                    </div>
                    </div>
                </div>';
            } else {
                // Handle the case when there are no records found for the given invoice number.
                $data = 'No data found for invoice number ' . $invoice;
            }
                return response()->json([
                    'status'=>200,
                    'data'=>$data,
                ]);
            }
            
    }
    public function emptydispatchcart()
    {
        
        $cart = session()->forget('dispatchcart');
        return response()->json([
            'status'=>200
        ]);
    }
    public function dispatchlist()
    {
        return view('Invoices.dispatchlist');
    }
    public function fetchdispatch(Request $request)
    {
        $dtp_from = $request->from;
        $dtp_to = $request->to;
        $mytime = Carbon::now()->format('Y-m-d');
        if ($dtp_from != '' && $dtp_to != '')
        {
            $dispatch= DB::table('tbl_dispatches')
            ->join('tbl_sale_customers', 'tbl_sale_customers.invoice_no', '=', 'tbl_dispatches.invoice_no')
            ->select('tbl_dispatches.*', 'tbl_sale_customers.customer_name')
            ->whereDate('tbl_dispatches.dispatch_date', '>=', $dtp_from)
            ->whereDate('tbl_dispatches.dispatch_date', '<=', $dtp_to)
            ->orderBy(DB::raw('CAST(tbl_dispatches.invoice_no AS SIGNED)'), 'DESC')
            ->get();
        }
        else
        {
            $dispatch = DB::table('tbl_dispatches')
            ->join('tbl_sale_customers', 'tbl_sale_customers.invoice_no', '=', 'tbl_dispatches.invoice_no')
            ->select('tbl_dispatches.*', 'tbl_sale_customers.customer_name')
                ->whereDate('tbl_dispatches.dispatch_date', '=', $mytime) // Corrected alias here
                ->orderBy(DB::raw('CAST(tbl_dispatches.invoice_no AS SIGNED)'), 'DESC')
                ->get();
        }

        
        $output='';
        if($dispatch->count()>0)
        {

            $output .='<table id="dispatched" class="display table-bordered table-sm" style="width:100%">
            <thead>
            <tr>
            <th class="text-left">Invoice #</th>
            <th class="text-left">Customer</th>
            <th class="text-left">Date</th>
            <th class="text-left">Total Amount</th>
            <th class="text-left">Action</th>
            </tr>
          </thead>
          <tbody>';
          $dispatchqtycount = 0;
          foreach($dispatch as $key=> $list)
          { 
            $dispatchqtycount = TblDispatchDetail::where('invoice_no',$list->invoice_no)->sum('dispatch_qty'); 
            $sr=$key+1;
            if($dispatchqtycount > 0)
            {
                $output .='
                <tr>
                <td class="text-left">' . $list->invoice_no . '</td>
                <td class="text-left">' . $list->customer_name . '</td>
                <td class="text-left">' . $list->dispatch_date . '</td>
                <td class="text-left">' . $list->total_amount . '</td>
                <td>
                        <a href="#" id="' . $list->invoice_no . '" data-toggle="tooltip" title="" class="fa fa-file-invoice text-primary ml-1 viewdispatchdetail" data-original-title="Remove">
                        </a>
                    </td>
                </tr>';
            }
            
          }
          $output .='</tbody></table>';
          echo $output;
        }
        else 
        {
	      echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
	    }
    }
    public function viewdispatchdetail(Request $request)
    {
        $invoice = $request->invoice;
        $sale = TblDispatch::where('invoice_no', '=', $invoice)->latest('id')->first();
        $cust = TblSaleCustomer::where('customer_id', '=', $sale->cust_id)->where('invoice_no',$sale->invoice_no)->latest('id')->first();
        $sale_detail = SaleDetail::where('invoice_no', '=', $invoice)->get();
       
        $transporters = TblTransporter::all(); // Fetch all transporters from the TblTransporter model
        $dispatchdata = DB::table('tbl_dispatch_details')
        ->leftjoin('tbl_transporters', 'tbl_transporters.id', '=', 'tbl_dispatch_details.transporter_id')
        ->where('tbl_dispatch_details.invoice_no', $invoice)
        ->where('tbl_dispatch_details.dispatch_qty', '>',0)
        ->select('tbl_dispatch_details.dispatch_no','tbl_dispatch_details.freight_exp','tbl_dispatch_details.transporter_id','tbl_dispatch_details.created_at','tbl_dispatch_details.dispatch_no','tbl_transporters.trans_name')
        ->distinct('tbl_dispatch_details.dispatch_no','tbl_dispatch_details.freight_exp','tbl_dispatch_details.transporter_id','tbl_dispatch_details.created_at','tbl_dispatch_details.dispatch_no','tbl_transporters.trans_name')  // Add this line to make the query distinct based on dispatch_no
        ->get();
        $dispatchedqtysum = SaleDetail::where('invoice_no', '=', $invoice)->sum('dispatch_qty');
        $dispatchedtransporter = TblDispatchDetail::where('invoice_no', '=', $invoice)->count('transporter_id');
        $data = '';
        $dataout = '';
        $dispatchfreight = 0;
        $dispatchtransporter = 'NILL';
        $data .= '
            <strong>
            <h4 class="text-secondary">' . $invoice . '</h4>
        </strong>
        <div class="text-left mb-4">
            <h4 class="text-primary"><b><u>Sale Details</u></b></h4>
        </div>
        <h5 class="text-secondary text-right" style="margin-top:-20px"><b>Date:&nbsp;&nbsp;&nbsp;</b>' . date('d-m-Y', strtotime($sale->dispatch_date)) . '</h5>
        <ul class="list-unstyled float-left" style="margin-top:-20px">';

        if ($cust->id != NULL) {
            $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $cust->customer_name . '</span></li>
                <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $cust->customer_contact . '</span></li>
                <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $cust->customer_address . '</span></li>
                <li class="text-muted">Builty Contact#:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $sale->builty_contact . '</span></li>
                <li class="text-muted">Builty Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">' . $sale->builty_address . '</span></li>
                ';
        } else {
            $data .= '<li class="text-muted">Customer :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Contact:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Builty Contact#:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                <li class="text-muted">Builty Address:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#5d9fc5 ;">NILL</span></li>
                ';
        }
        $data .= '</ul>
        
        <div class="table-responsive mb-4">
            <h4>
                Dispatched Detail
            </h4>';
            $data .= '<table class="display table-sm table-bordered table-condensed " id="" style="width:100%">';
        if($dispatchedqtysum > 0)
        {
            foreach ($dispatchdata as $key => $details) 
            {
                if($details->freight_exp!=NULL)
                    {
                        $dispatchfreight = $details->freight_exp;
                    }
                    elseif($details->freight_exp==NULL)
                    {

                        $dispatchfreight = 0;
                    }
                    if($details->transporter_id!=NULL)
                    {
                        $dispatchtransporter = $details->trans_name;
                    }
                    elseif($details->transporter_id==NULL)
                    {
                        $dispatchtransporter = 'NILL';
                    }
                    if($dispatchedtransporter > 0)
                    {
                        if($details->transporter_id)
                        {
                            $data .= '<thead>
                            <tr style="background-color:darkgray; border: 2px solid black;">
                            <th class="text-left" style="border: 2px solid black; width:250px;"><strong>Date:&nbsp;'.Carbon::parse($details->created_at)->format('d-M-Y').'</strong></th>
                                <th class="text-left" style="border: 2px solid black; width:200px;"><strong>Invoice#:&nbsp;'.$details->dispatch_no.'</strong></th>
                                <th class="text-left" style="border: 2px solid black;"><strong>Freight:&nbsp;'.$dispatchfreight.'</strong></th>
                                <th class="text-left" style="border: 2px solid black;"><strong>Transporter:&nbsp;'.$dispatchtransporter.'</strong></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr style="background-color:lightgray;color:black; border: 2px solid black;">
                                <td class="text-left" style="border: 2px solid black;" colspan="2"><b>Product</b></td>
                                <td class="text-left" style="border: 2px solid black;" colspan="2"><b>Dispatch Qty</b></td>
                            </tr>';
                            $dispatchproductdata = TblDispatchDetail::where('dispatch_no',$details->dispatch_no)
                            ->where('dispatch_qty','>',0)->get();
                            foreach($dispatchproductdata as $key=>$list)
                            {
                                $data.='
                                <tr style="border: 2px solid black;">
                                    <td class="text-left" style="border: 2px solid black;" colspan="2">'.$list->product_name.'</td>
                                    <td class="text-left" style="border: 2px solid black;" colspan="2">'.$list->dispatch_qty.'</td>
                                </tr>';
                            }
                        }
                    }
                }
            }
        

        $data .= '
                </tbody>
            </table>
        </div>
        <div class="row">
        <input type="hidden" name="invoice" value="'.$invoice.'" id="invoice_no">
        </div>';
        $data .= '
        </tbody>
        </table>';
        return response()->json([
            "data"=>$data,
        ]);
    }
}
  
    
             
             