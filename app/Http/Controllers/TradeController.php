<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\TempTrade;
use App\Models\InvoiceNo;
use App\Models\Product;
use App\Models\Trading;
use App\Models\TradingDetail;
use App\Models\SupplierAccount;
use App\Models\CustomerAccount;
use App\Models\CashFlow;
use App\Models\Area;
use App\Models\Type;
use DB;
class TradeController extends Controller
{
    public function index()
    {
        $mytime  = Carbon::now()->format('Y-m-d');
        $customer = Customer::where('status','=','Y')->get();
        $area = Area::where('area_status','=','Y')->get();
        $type = Type::where('type_status','=','Y')->get();
        $supplier = Supplier::where('status','=','Y')->get();
        return view('trade.index',compact('customer','supplier','mytime','area','type'));
    }
    public function fetchdropcustomers()
    {
        $custoutput='';
        $customers=Customer::select('id','cust_name','fathername')->where('id','>',1)->where('status','=','Y')->get();
        $custoutput.='<option value="">--Select Customer--</option>';
        foreach($customers as $cust_data)
        {$custoutput.='<option value="'.$cust_data->id.'">'.$cust_data->cust_name.'&nbsp; s/o &nbsp;'.$cust_data->fathername.'</option>';}
        echo $custoutput;
    }
    public function addtocart(Request $request)
    {
        if ($request->cost_price > $request->sale_price)
        {
            return response()->json(['status'=> 400]);
        }
        else
        {
            $temp_product_qty = TempTrade::where('prod_id',$request->prod_id)->count();
            $qty = 0;
            if ($temp_product_qty > 0)
            {
                $tempproduct = TempTrade::where('prod_id',$request->prod_id)->latest('id')->first();
                $qty = $tempproduct->qty + $request->qty;
                $tempproduct->cost_price = $request->cost_price;
                $tempproduct->sale_price = $request->sale_price;
                $tempproduct->qty = $qty;
                $tempproduct->sub_total = $qty * $request->sale_price;
                $tempproduct->save();
            }
            else
            {
                $tempproduct=new TempTrade;
                $tempproduct->prod_id=$request->prod_id;
                $tempproduct->cost_price=$request->cost_price;
                $tempproduct->sale_price=$request->sale_price;
                $tempproduct->qty=$request->qty;
                $tempproduct->sub_total=$request->sale_price*$request->qty;
                $tempproduct->status="Y";
                $tempproduct->save();
            }
            return response()->json([
                'status'=>200
            ]);
        }
    }
    public function loadproductcart()
    {
        $cart = DB::table('temp_trades')
        ->join('products','products.id','=','temp_trades.prod_id')
        ->where('temp_trades.status','Y')
        ->select('temp_trades.*','products.product_name')
        ->get();
        $output="";
        $costtotal =0;
        $saletotal =0;
        $profitandloss =0;
        $payable =0;
        foreach($cart as $key=> $list)
        {
            $costtotal = $costtotal + $list->cost_price;
            $saletotal = $saletotal + $list->sale_price;
            $payable += $list->sub_total;

              $output .='<tr style="padding: 1px;">
              <td style="padding: 1px;">'.$list->product_name.'</td>
              <td style="padding: 1px;">'.$list->cost_price.'</td>
              <td style="padding: 1px;">'.$list->sale_price.'</td>
              <td style="padding: 1px;">'.$list->qty.'</td>
              <td style="padding: 1px;">'.$list->sub_total.'</td>
              <td style="padding: 1px;">
                <center>
                   <a id="'.$list->id.'" data-toggle="tooltip" title="" class="btn btn-sm btn-danger mr-2 deleteicon" data-original-title="Remove">
                   <i class="fas fa-trash" style="color:white"></i>
                    </a>
                </center>
               </td>

              </tr>';
          }
          $profitandloss =  $saletotal - $costtotal;
          return response()->json([
            "costtotal"=>$costtotal,
            "saletotal"=>$saletotal,
            "output"=>$output,
            "profitandloss"=>$profitandloss,
            "payable"=>$payable
          ]);
    }
    public function deletetemptrade(Request $request)
    {
        $temp = TempTrade::find($request->id);
        $temp->delete();
        return response()->json(["status"=>200]);
    }
    public function tradeinvoice_generator()
    {
       $count=InvoiceNo::count();
       if($count==0)
       { 
        $add_inv=new InvoiceNo;
        $add_inv->trading_no=1;
        $add_inv->save();
       }else if($count==1)
       {
        $add_inv=InvoiceNo::find(1);
        $add_inv->trading_no+=1;
        $add_inv->update();
       }
       $inv_no=InvoiceNo::select('trading_no')->first();
       return response()->json($inv_no);
    }
    public function checkouttrade(Request $request)
    {
        $new_qty =0;
        $data = $request->all();
        $temptradecount = TempTrade::count();
        $ref = Trading::where('ref_no','=',$request->ref_no)
        ->latest('id')
        ->first();
        if ($ref)
        {
            return response()->json([
                'status' => 404,
            ]);    
        }
        elseif ($temptradecount > 0)
        {
            //Insert into trade table
            $trade = new Trading();
            $trade->invoice_no = $request->invoice_no;
            $trade->supplier_id = $request->supplier_id;
            $trade->customer_id = $request->customer_id;
            $trade->ref_no = $request->ref_no;
            $trade->date = $request->date;
            $trade->total_cost = $request->cost_price;
            $trade->total_sale = $request->totalsale_price;
            $trade->profit = $request->profit_amount;
            $trade->payable = $request->payable;
            $trade->status = 'Complete';
            $trade->save();
            //get data from temp Trade
            $temptrade = TempTrade::get();
            //store data into Trade detail Table
            foreach($temptrade as $list)
            {
                $tradedetail = new TradingDetail();
                $tradedetail->invoice_no = $request->invoice_no;
                $tradedetail->prod_id = $list->prod_id;
                $tradedetail->qty = $list->qty;
                $tradedetail->cost_price = $list->cost_price;
                $tradedetail->sale_price = $list->sale_price;
                $tradedetail->sub_total = $list->sub_total;
                $tradedetail->status = 'Trade';
                $tradedetail->save();
                //update from Product table
                $product = Product::where('id',$list->prod_id)->latest('id')->first();
                $new_qty = intval($product->qty) + intval($tradedetail->qty);
                $product->qty = $new_qty;
                $product->save();
            }
            //insert into supplier account table
           /*  $supplieraccount = new SupplierAccount();
            $supplieraccount->total_bill_amount = $request->payable;
            $supplieraccount->paid_amount = $request->paid;
            $supplieraccount->payment_type = 'paid_by_company';
            $supplieraccount->supp_invoice_no = $request->invoice_no;
            $supplieraccount->payment_method = 'By Cash';
            $supplieraccount->supp_id = $request->supplier_id;
            $supplieraccount->balance = $request->payable - $request->paid;
            $supplieraccount->supp_acc_date = $request->date;
            $supplieraccount->save(); */
            //insert into Customer account table
           /*  $customeraccount = new CustomerAccount();
            $customeraccount->total_bill_amount = $request->payable;
            $customeraccount->paid_amount = $request->paid;
            $customeraccount->payment_type = 'received_in_company';
            $customeraccount->cust_invoice_no = $request->invoice_no;
            $customeraccount->cust_id = 'By Cash';
            $customeraccount->payment_method = $request->customer_id;
            $customeraccount->balance = $request->payable - $request->paid;
            $customeraccount->cust_acc_date = $request->date;
            $customeraccount->save(); */
            //Insert into Cash Flow
            //delete from temp Trade
            $temp_trade = TempTrade::get();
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
    public function tradelist()
    {
        $mytime  = Carbon::now()->format('Y-m-d');
        $customer = Customer::where('status','=','Y')->get();
        $supplier = Supplier::where('status','=','Y')->get();
        return view('trade.tradelist',compact('customer','supplier','mytime'));
    }
    public function fetchalltrade(){
        $Tcost=0;
        $tqty=0;
        $detail=DB::table('tradings')
        ->join('suppliers','suppliers.id','=','tradings.supplier_id')
        ->join('customers','customers.id','=','tradings.customer_id')
        ->select('tradings.*','suppliers.supp_name','customers.cust_name')
        ->get();
        $output='    
        <div class="table-responsive mb-4">
            <table class="display table-sm  table-bordered  table-condensed" style="width:100%">
                <thead>
                    <tr >
                        <th>Sr.#</th>
                        <th>Invoive#</th>
                        <th class="text-left">Supplier</th>
                        <th class="text-left">Customer</th>
                        <th class="text-left">Reference</th>
                        <th class="text-left">Date</th>    
                        <th class="text-left">Total Cost</th>    
                        <th class="text-left">Total Sale</th>    
                        <th class="text-left">Profit</th>    
                        <th class="text-left">Trade Total</th>    
                        <th class="text-left">Action</th>    
                    </tr>
                </thead>
                <tbody>';
                foreach($detail as $key=>$details)
                {
                    $output.='
                    <tr>
                        <td>'.($key+1).'</td>
                        <td>'.$details->invoice_no.'</td>
                        <td>'.$details->supp_name.'</td>
                        <td class="text-left">'.$details->cust_name.'</td>
                        <td class="text-left">'.$details->ref_no.'</td>
                        <td class="text-left">'.date('d-m-Y', strtotime($details->date)).'</td>
                        <td class="text-left">'.$details->total_cost.'</td>   
                        <td class="text-left">'.$details->total_sale.'</td>   
                        <td class="text-left">'.$details->profit.'</td>   
                        <td class="text-left">'.$details->payable.'</td>   
                        <td>
                        <a href="#" id="'.$details->id.'" data-toggle="modal" data-target="#showtrademodal" title="" class="fa fa-eye   text-primary mr-1 showIcon" data-original-title="View Task">
                    </a>
                    </td>
                    </tr>';
                }
                $output.='
                </tbody>
                
            </table>
        </div>';
        echo $output;
    }
    public function showtrade(Request $request)
    {
        $id = $request->id;
        $output='';
        $trade = Trading::find($id);
        $supplier = Supplier::where('id',$trade->supplier_id)->latest('id')->first();
        $customer = Customer::where('id',$trade->customer_id)->latest('id')->first();
        $traddetail = DB::table('trading_details')
        ->join('products','products.id','=','trading_details.prod_id')
        ->where('trading_details.invoice_no',$trade->invoice_no)
        ->select('trading_details.*','products.product_name')
        ->get();
        $output .='<table id="example" class="table table-bordered">
            <thead style="padding: 4px;">
                <tr style="padding: 4px;">
                    <th style="font-size:14px;padding: 4px;">Sr#</th>
                    <th style="font-size:14px;padding: 4px;">Product</th>
                    <th style="font-size:14px;padding: 4px;">Cost Price</th>
                    <th style="font-size:14px;padding: 4px;">Sale Price</th>
                    <th style="font-size:14px;padding: 4px;">QTY</th>
                    <th style="font-size:14px;padding: 4px;">Subtotal</th>
                </tr>
            </thead>
          <tbody style="padding: 1px;">';
          foreach($traddetail as $key=> $list)
          {  
            $sr=$key+1;
              $output .='<tr style="padding: 1px;">
              <td style="padding: 1px;">'.$sr.'</td>
              <td style="padding: 1px;">'.$list->product_name.'</td>
              <td style="padding: 1px;">'.$list->cost_price.'</td>
              <td style="padding: 1px;">'.$list->sale_price.'</td>
              <td style="padding: 1px;">'.$list->qty.'</td>
              <td style="padding: 1px;">'.$list->sub_total.'</td>
             </tr>';
          }
          return response()->json([
            "output"=>$output,
            "supplier"=>$supplier,
            "customer"=>$customer,
            "trade"=>$trade
          ]);

    }
    public function traderpt(Request $request)
    {
        $mytime='';
        $mytime1='';
        $trade = TradingDetail::get();
        $mytime = Carbon::now()->format('Y-m-d');
        $from = $request->input('dtp-from');
        $to = $request->input('dtp-to');
        if ($to=='') {
            $mytime1 = Carbon::now()->format('Y-m-d');
        
        }
        else {
            $mytime1 = $to;
        }

        if ($from=='') {
            $mytime = Carbon::now()->format('Y-m-d');
        
        }
        else {
            $mytime = $from;
        }
        return view('trade.traderpt',compact('trade','mytime1','mytime'));
    }
    public function fetchalltradereport(Request $request)
    {
        $output = '';
        $Tcost = 0;
        $tqty = 0;
        $mytime = Carbon::now();
    
            $detail = DB::table('tradings')
                ->join('suppliers','suppliers.id', '=', 'tradings.supplier_id')
                ->join('customers', 'customers.id', '=', 'tradings.customer_id')
                ->select('tradings.*', 'suppliers.supp_name', 'customers.cust_name')
                ->get();

    
        if ($detail->count() > 0) {
            $output = '
                <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
                    <thead>
                        <tr>
                            <th>Sr.#</th>
                            <th  style="border: 2px solid black;">Inv. #</th>
                            <th class="text-left" style="border: 2px solid black;">Supplier</th>
                            <th class="text-left" style="border: 2px solid black;">Customer</th>
                            <th class="text-left" style="border: 2px solid black;">Ref No.</th>
                            <th class="text-left" style="border: 2px solid black;">Date</th>
                            <th class="text-left" style="border: 2px solid black;">Cost</th>
                            <th class="text-left" style="border: 2px solid black;">Sale</th>
                            <th class="text-left" style="border: 2px solid black;">Profit</th>
                            <th class="text-left" style="border: 2px solid black;">Trade Total</th>
                        </tr>
                    </thead>
                    <tbody>';
    
            foreach ($detail as $key => $details) {
                $output .= '
                <tr>
                    <td  style="border: 2px solid black;">' . ($key + 1) . '</td>
                    <td style="border: 2px solid black;">' . $details->invoice_no . '</td>
                    <td  style="border: 2px solid black;">' . $details->supp_name . '</td>
                    <td class="text-left"  style="border: 2px solid black;">' . $details->cust_name . '</td>
                    <td class="text-left"  style="border: 2px solid black;">' . $details->ref_no . '</td>
                    <td class="text-left"  style="border: 2px solid black;">' . date('d-m-Y', strtotime($details->date)) . '</td>
                    <td class="text-left"  style="border: 2px solid black;">' . $details->total_cost . '</td>
                    <td class="text-left"  style="border: 2px solid black;">' . $details->total_sale . '</td>
                    <td class="text-left"  style="border: 2px solid black;">' . $details->profit . '</td>
                    <td class="text-left"  style="border: 2px solid black;">' . $details->payable . '</td>
                   
                </tr>';
            }
    
            $output .= '
                    </tbody>
                </table>';
        } else {
            $output = '<h4 class="text-center text-secondary my-5"  style="color: black;">No record present in the database!</h4>';
        }
        $total=$detail->count();
        return response()->json([
            "output"=>$output,
            "rpt_name"=>'Trading Report',
            "total"=>$total
            ]);
    }
    
}
