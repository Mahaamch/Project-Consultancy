<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\User;
use App\Models\Customer;
use App\Models\TblCandidate;
use App\Models\Supplier;
use App\Models\TblEmployee;
use App\Models\Product;
use App\Models\TblExpenseCategory;
use App\Models\CashRegister;
use App\Models\Area;
use App\Models\TblCustomerAccount;
use App\Models\SupplierAccount;
use App\Models\TblEmployeeAccount;
use App\Models\Trading;
use App\Models\Company;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\PurchaseReturn;
use App\Models\Purchase;
use App\Models\TblExpense;
use App\Models\TblTransporter;
use App\Models\TblTransporterAccount;
use App\Models\TblLabour;
use App\Models\TblLabourAccount;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
   //customer ids
    public function loadtrade_id()
    {
        $dd_fst="";
        $dd_lst="";
        $fst_id=Trading::select('id')->where('status','=','Y')
        ->get();
        $lst_id=Trading::select('id')->where('status','=','Y')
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
    public function loadcust_id()
    {
        $dd_fst="";
        $dd_lst="";
        $fst_id=TblCandidate::select('id')->where('cand_status','=','Y')
        ->get();
        $lst_id=TblCandidate::select('id')->where('cand_status','=','Y')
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
    

    //supplier ids
    public function loadsupp_id()
    {
        $dd_fst="";
        $dd_lst="";
        $fst_id=Supplier::select('id')->where('status','=','Y')
        ->get();
        $lst_id=Supplier::select('id')->where('status','=','Y')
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

    //employee ids
    public function loademp_id()
    {
        $dd_fst="";
        $dd_lst="";
        $fst_id=TblEmployee::select('id')->where('emp_status','=','Y')
        ->get();
        $lst_id=TblEmployee::select('id')->where('emp_status','=','Y')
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

    // load categories for product list
    public function loadcat_id()
    {
        $dd_fst='';
        $fst_id=Category::select('id','cat_name')->where('cat_status','=','Y')
        ->get();
        foreach($fst_id as $fst_data)
        {
            $dd_fst.='<option value="'.$fst_data->id.'">'.$fst_data->cat_name.'</option>';
        }
        echo $dd_fst;  
    }
    // load customer ids for account
    
    public function loadcust_acc_id()
    {
        $dd_fst='';
        $fst_id=DB::table('tbl_candidates')
        ->where('tbl_candidates.cand_status','=','Y')
        ->select('tbl_candidates.*')
        ->get();
        foreach($fst_id as $fst_data)
        {
           
            $dd_fst.='<option value="'.$fst_data->id.'">'.$fst_data->cand_name.'&nbsp; | &nbsp;'.$fst_data->cand_bform.'&nbsp;</option>';
        }
        echo $dd_fst;  
    }

    //list show
    public function productlist()
    {
        return view('productreports.productlist');
    }   
    //products fetching for report
    public function fetchproducts(Request $request)
    {
        $products='';
        $cat = $request->category;
        if ($cat!=null)
        {
            $products = DB::table('products')
            ->join('categories', 'categories.id', '=', 'products.cat_id')
            ->join('u_o_m_s', 'u_o_m_s.id', '=', 'products.uom_id')
            ->select('products.*', 'categories.cat_name','u_o_m_s.uom_name')
            ->where('products.cat_id',$cat)
            ->where('products.product_status','=','Y')
            ->get();    
        }
        else
        {
            $products = DB::table('products')
            ->leftjoin('categories', 'categories.id', '=', 'products.cat_id')
            ->leftjoin('u_o_m_s', 'u_o_m_s.id', '=', 'products.uom_id')
            ->select('products.*', 'categories.cat_name','u_o_m_s.uom_name')
            ->where('products.product_status','=','Y')
            ->get();
        } 
        $output='
        <table class="table-sm w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Product</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Barcode</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Category</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>UOM</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sub UOM</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Qty</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Reorder Qty</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Cost Price</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sale Price</strong></td>
                </tr>
            </thead>
        <tbody>';
        if($products->count()>0)
        {
            foreach($products as $key=> $list)
            {  $sr=$key+1;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->product_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->UPC_EAN.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cat_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->uom_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->sub_uom.'</td>';
                    
            if ($list->sub_qty) {
                $output .= '<td class="text-left" style="padding: 1px; color: black; border: 2px solid black;">' . $list->qty . ' - ' . $list->sub_qty . '</td>';
            } else {
                $output .= '<td class="text-left" style="padding: 1px; color: black; border: 2px solid black;">' . $list->qty . '</td>';
            }
            $output .= ' <td class="text-left" style="padding: 1px; color: black; border: 2px solid black;">'.$list->reorder_qty.'</td>
                    <td class="text-left" style="padding: 1px; color: black; border: 2px solid black;" >'.$list->costprice.'</td>
                    <td class="text-left" style="padding: 1px; color: black; border: 2px solid black;">'.$list->fretailprice.'</td>
                </tr>';
            }
        }else
        {
            $output .='<tr><td class="text-center" colspan="10">No record present against your search</td></tr>';  
        }
        $output .='</tbody></table>';
        $total=$products->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Product List'
        ]);
    }
    public function stockreport(Request $request)
    {
        return view('productreports.stockreport');
    }
    //products fetching for stock movement report
    public function fetchstock(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $status=$request->status;
        $pucrhase = DB::table('stock_movements')
        ->select('stock_movements.invoice_no', 'stock_movements.total_cost','stock_movements.cost_price', 'stock_movements.qty', 'stock_movements.created_at', 'suppliers.supp_name', 'suppliers.company_name', 'products.product_name', 'u_o_m_s.uom_name')
        ->leftJoin('products','products.id','=','stock_movements.prod_id')
        ->leftJoin('suppliers','suppliers.id','=','stock_movements.supp_id')
        ->join('u_o_m_s','u_o_m_s.id','=','products.uom_id')
        ->whereDate('stock_movements.created_at','>=',$from)
        ->whereDate('stock_movements.created_at','<=',$to)
        ->where('stock_movements.stock_status','=',$status)
        ->get();  
        
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Invoice</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Product</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>UOM</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Qty</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Price</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Total Price</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Company</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Supplier</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Entry date</strong></td>
                </tr>
            </thead>
        <tbody>';

        if($pucrhase->count()>0)
        {
            foreach($pucrhase as $key=> $list)
            {  $sr=$key+1;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->invoice_no.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->product_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->uom_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->qty.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cost_price.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->total_cost.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->company_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->supp_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td class="text-center" colspan="10">No record present against your search</td></tr>';  
        }
        $output .='</tbody></table>';
        $total=$pucrhase->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Stock Movement'
        ]);
    }
      
    //fetching reorder products
    public function fetchreorder(Request $request)
    { 
        $products = DB::table('products')
        ->select('products.product_name', 'products.UPC_EAN', 'products.qty', 'products.reorder_qty', 'products.costprice', 'products.fretailprice', 'products.created_at', 'u_o_m_s.uom_name', 'categories.cat_name')
        ->join('u_o_m_s','products.uom_id','=','u_o_m_s.id')
        ->join('categories','products.cat_id','=','categories.id')
        ->where('products.qty','<=',DB::raw('products.reorder_qty'))
        ->where('product_status','=','Y')
        ->get();
        
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Product</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Barcode</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Category</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>UOM</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Qty</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Reorder Qty</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Cost Price</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sale Price</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Entry date</strong></td>
                </tr>
            </thead>
        <tbody>';

        if($products->count()>0)
        {
            foreach($products as $key=> $list)
            {  $sr=$key+1;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->product_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->UPC_EAN.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cat_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->uom_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->qty.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->reorder_qty.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->costprice.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->fretailprice.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td colspan="10" class="text-left">No reorderable product is present in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $total=$products->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Reorder Level Products'
        ]);
       
    }
       
    //fetching expire products
    public function fetchexpire(Request $request)
    {
        $products='';
        
        $products = DB::table('products')
        ->select('products.product_name','products.expirydate','products.UPC_EAN', 'products.qty', 'products.reorder_qty', 'products.costprice', 'products.fretailprice', 'products.created_at', 'u_o_m_s.uom_name', 'categories.cat_name')
        ->join('u_o_m_s','products.uom_id','=','u_o_m_s.id')
        ->join('categories','products.cat_id','=','categories.id')
        ->where('products.product_status','=','Y')
        ->where('products.expirydate','<=', Carbon::now())
        ->get();    
        
        
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Product</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Barcode</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Category</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>UOM</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Qty</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Reorder Qty</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Cost Price</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sale Price</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Expiry Date</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Entry Date</strong></td>
                </tr>
            </thead>
        <tbody>';

        if($products->count()>0)
        {
            foreach($products as $key=> $list)
            {  $sr=$key+1;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->product_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->UPC_EAN.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cat_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->uom_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->qty.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->reorder_qty.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->costprice.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->fretailprice.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.Carbon::parse($list->expirydate)->format('d-M-Y').'</td>
                    <td class="text-left" style="border: 2px solid black;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td colspan="10" class="text-center">There is no expired product in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $total=$products->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Expired Products'
        ]);
    }
    //return customer account view
    public function customeraccountreport(Request $request)
    {
        return view('accountreports.customeraccountreport');
    }
    //fetch all customer data
    public function fetchcustaccount(Request $request)
    {
        $total_bill_amount = 0;
        $paid_amount = 0;
        $total_balance = 0;

        $account = DB::table('tbl_customer_accounts')
            ->select(
                'tbl_customer_accounts.custac_invoice_no',
                'tbl_customer_accounts.custac_payment_method',
                'tbl_customer_accounts.created_at',
                'tbl_candidates.cand_name',
                DB::raw("SUM(tbl_customer_accounts.custac_total_bill_amount) as custac_total_bill_amount"),
                DB::raw("SUM(tbl_customer_accounts.custac_paid_amount) as custac_paid_amount"),
                DB::raw("SUM(tbl_customer_accounts.custac_balance) as custac_balance")
            )
            ->join('tbl_candidates', 'tbl_candidates.id', '=', 'tbl_customer_accounts.custac_cust_id')
            ->wheredate('tbl_customer_accounts.custac_date', '>=', $request->from)
            ->wheredate('tbl_customer_accounts.custac_date', '<=', $request->to)
            ->get();

        $output = '
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr style="background-color:gray;color:black;border: 2px solid black;">
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>Inv. #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Student</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>Date</strong></th> 
                    <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
                </tr>
            </thead>
            <tbody>';

        if ($account->count() > 0) {
            foreach ($account as $list) {
                $invoice_no = $list->custac_invoice_no;
                $total_bill_amount += $list->custac_total_bill_amount;
                $paid_amount += $list->custac_paid_amount;
                $total_balance += $list->custac_balance;

                $output .= '
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black; width: 150px;">' . $invoice_no . '</td>
                    <td class="text-left" style="border: 2px solid black;">' . $list->cand_name . '</td>
                    <td class="text-left" style="border: 2px solid black;">' . $list->custac_total_bill_amount . '</td>
                    <td class="text-left" style="border: 2px solid black;">' . $list->custac_paid_amount . '</td>
                    <td class="text-left" style="border: 2px solid black; width: 150px;">' . Carbon::parse($list->created_at)->format('d-M-Y') . '</td>
                    <td class="text-right" style="border: 2px solid black;">' . $list->custac_balance . '</td>
                </tr>';
            }
        } else {
            $output .= '<tr style="color: black;"><td colspan="6" class="text-center">No record present in database.</td></tr>';
        }

        $output .= '</tbody></table>';

        $footer_data = '
        <div class="d-flex">
            <div class="col-sm-12">
                <table class="table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Receivables :</td>
                            <td class="text-right pl-4">' . $total_bill_amount . '</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Received :</td>
                            <td class="text-right pl-4">' . $paid_amount . '</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Net Receivables :</td>
                            <td class="text-right pl-4">' . $total_balance . '</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';

        $total = $account->count();

        return response()->json([
            'output' => $output,
            'total' => $total,
            'rpt_name' => 'Student Account',
            'rpt_footer' => $footer_data,
        ]);
    }

    //fetch single customer data
    
    //supplier account  
    public function supplieraccountreport(Request $request)
    {
        $supp=Supplier::select('id','supp_name','company_name')->where('status','=','Y')->get();
        return view('accountreports.supplieraccountreport',compact('supp'));
    }

    // fetch supplier account
    public function fetchsuppaccount(Request $request)
    {
        $total_bill_amount=0;
        $total_paid_amount=0;
        $total_balance=0;
        $account = DB::table('supplier_accounts')
        ->select('suppliers.supp_name', DB::raw("SUM(supplier_accounts.total_bill_amount) as total_bill_amount"), DB::raw("SUM(supplier_accounts.paid_amount) as paid_amount"), DB::raw("SUM(supplier_accounts.balance) as balance"))
        ->join('suppliers','suppliers.id','=','supplier_accounts.supp_id')
        ->groupBy('suppliers.supp_name')
        ->get(); 

        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Supplier</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Paid Amount</strong></th>
                    <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th> 
                </tr>
            </thead>
        <tbody>';

        if($account->count()>0)
        {
            foreach($account as $key=> $list)
            {  
                $sr=$key+1;
                $total_bill_amount+=$list->total_bill_amount;
                $total_paid_amount+=$list->paid_amount;
                $total_balance+=$list->balance;
                $output .='
                <tr style="border: 2px solid black;"">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->supp_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->total_bill_amount.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->paid_amount.'</td>
                    <td class="text-right" style="border: 2px solid black;">'.$list->balance.'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '<div class="d-flex">
            <div class="col-sm-12">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Payables :</td>
                            <td class="text-right pl-4">'.$total_bill_amount.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Paid :</td>
                            <td class="text-right pl-4">'.$total_paid_amount.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Net Payables :</td>
                            <td class="text-right pl-4">'.$total_balance.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$account->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Supplier Account',
            'rpt_footer'=>$footer_data,
        ]);

    }
    public function fetchsinglecustaccount(Request $request)
    {
        $total_bill_amount = 0;
        $total_paid_amount = 0;
        $total_balance = 0;
        $chq_total = 0;
        $pre_balance = 0;
        $balance = 0;

        $account = TblCustomerAccount::where('custac_cust_id', '=', $request->customer)
            ->whereDate('created_at', '>=', $request->from)
            ->whereDate('created_at', '<=', $request->to)
            ->get();

        $output = '
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr style="background-color:gray;color:black; border: 2px solid black;">
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>Invoice #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>Date</strong></th> 
                    <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
                </tr>
            </thead>
            <tbody>';

        if ($account->count() > 0) {
            foreach ($account as $key => $list) {
                $invoice_no = $list->custac_invoice_no;
                $total_bill_amount += $list->custac_total_bill_amount;
                $total_paid_amount += $list->custac_paid_amount;
                $balance += $list->custac_balance;
                $total_balance += $list->custac_balance;

                $cust_acc = TblCustomerAccount::where('custac_cust_id', '=', $list->custac_cust_id)
                    ->where('id', '<', $list->id)
                    ->sum('custac_balance');

                if ($cust_acc) {
                    $pre_balance = $cust_acc;
                }

                $output .= '
                <tr>
                    <td class="text-left" style="border: 2px solid black; width: 150px;">' . $invoice_no . '</td>
                    <td class="text-left" style="border: 2px solid black;">' . $list->custac_total_bill_amount . '</td>
                    <td class="text-left" style="border: 2px solid black;">' . $list->custac_paid_amount . '</td>
                    <td class="text-left" style="border: 2px solid black; width: 150px;">' . \Carbon\Carbon::parse($list->created_at)->format('d-M-Y') . '</td>
                    <td class="text-right" style="border: 2px solid black;">' . $balance . '</td>
                </tr>';
            }
        } else {
            $output .= '<tr><td colspan="5" class="text-center">No record present in database.</td></tr>';
        }

        $output .= '</tbody></table>';

        $footer_data = '
        <div class="d-flex">
            <div class="col-sm-12">
                <table class="table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Receivables :</td>
                            <td class="text-right pl-4">' . $total_bill_amount . '</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Received :</td>
                            <td class="text-right pl-4">' . $total_paid_amount . '</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Net Receivables :</td>
                            <td class="text-right pl-4">' . $total_balance . '</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';

        $total = $account->count();

        return response()->json([
            'output' => $output,
            'total' => $total,
            'rpt_name' => 'Student Account',
            'rpt_footer' => $footer_data,
        ]);
    }

    // fetch single supplier account
    public function fetchsinglesuppaccount(Request $request)
    {
        $output = '';
        $total_bill_amount = 0;
        $total_paid_amount = 0;
        $total_balance = 0;
        $chq_total = 0;
        $pre_balance = 0;

        // count the unpaid cheques
        $no_of_chqs = DB::table('cheque_infos')
            ->where('supp_id', '=', $request->supplier_id)
            ->wheredate('created_at', '>=', $request->from)
            ->wheredate('created_at', '<=', $request->to)
            ->where('status', '=', 'Due')
            ->count();
        $chq = DB::table('cheque_infos')
            ->select(DB::raw("SUM(chq_amount) as chq_amount"))
            ->where('supp_id', '=', $request->supplier_id)
            ->where('status', '=', 'Due')
            ->wheredate('created_at', '>=', $request->from)
            ->wheredate('created_at', '<=', $request->to)
            ->get();
        if ($chq[0]->chq_amount) {
            $chq_total = $chq[0]->chq_amount;
        }

        // single customer
        $account = SupplierAccount::where('supp_id', '=', $request->supplier_id)
            ->wheredate('created_at', '>=', $request->from)
            ->wheredate('created_at', '<=', $request->to)
            ->get();
        $balance = 0;

        $output .= '<table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">';

        if ($account->count() > 0) {
            foreach ($account as $key => $list) 
            {
                $sr = $key + 1;
                $invoice_no=$list->supp_invoice_no;
                $total_bill_amount += $list->total_bill_amount;
                $total_paid_amount += $list->paid_amount;
                $total_balance += $list->balance;
                $substring = substr($invoice_no, 0, 2);
                $cust_acc = SupplierAccount::where('supp_id', '=', $list->supp_id)
                    ->where('id', '<', $list->id)
                    ->sum('balance');
                if ($cust_acc) {
                    $pre_balance = $cust_acc;
                }

                $output .= '<thead>
                    <tr style="background-color:gray;color:black; border: 2px solid black;">
                        <th class="text-left" style="border: 2px solid black;"><strong>Invoice #</strong></th>
                        <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                        <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                        <th class="text-left" style="border: 2px solid black;"><strong>Date</strong></th>
                        <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border: 2px solid black;">
                        <td class="text-left" style="border: 2px solid black;">' . $list->supp_invoice_no . '</td>
                        <td class="text-left" style="border: 2px solid black;">' . $list->total_bill_amount . '</td>
                        <td class="text-left" style="border: 2px solid black;">' . $list->paid_amount . '</td>
                        <td class="text-left" style="border: 2px solid black;">' . Carbon::parse($list->created_at)->format('d-M-Y') . '</td>
                        <td class="text-right" style="border: 2px solid black;">' . $list->balance . '</td>
                    </tr>';

                if ($substring == "PU" || $substring == "PR") {
                    $output .= '<tr style="background-color:lightgray;color:black; border: 2px solid black;" >
                        <td class="text-left" style="border: 2px solid black; width: 150px;"><b>Sr#</b></td>
                        <td class="text-left" style="border: 2px solid black;"><b>Product</b></td>
                        <td class="text-left" style="border: 2px solid black;"><b>Qty</b></td>
                        <td class="text-left" style="border: 2px solid black; width: 150px;"><b>Unit Price</b></td>
                        <td class="text-left" style="border: 2px solid black;"><b>Total Price</b></td>
                    </tr>';
                }

                $purchasedetails = DB::table('supplier_accounts')
                    ->leftjoin('purchase_details', 'purchase_details.Invoice_no', '=', 'supplier_accounts.supp_invoice_no')
                    ->leftjoin('purchase_return_details', 'purchase_return_details.invoice', '=', 'supplier_accounts.supp_invoice_no')
                    ->select('purchase_details.prod_name', 'purchase_details.QTY', 'purchase_details.total_cost', 'purchase_details.cost_price',
                        'purchase_return_details.prod_name as produ_name', 'purchase_return_details.invoice as inv', 'purchase_return_details.price as c_price', 'purchase_return_details.total_price as t_price', 'purchase_return_details.return_qty as r_qty', 'supplier_accounts.supp_invoice_no as invoice_no')
                    ->where('purchase_details.Invoice_no', '=', $invoice_no)
                    ->orWhere('purchase_return_details.invoice', '=', $invoice_no)
                    ->get();

                foreach ($purchasedetails as $key => $delist) {
                    if ($substring == "PU" || $substring == "PR") {
                        if ($substring == 'PU') {
                            $unitprice = $delist->cost_price;
                            $quantity = $delist->QTY;
                            $totalprice = $delist->cost_price * $delist->total_cost;
                            $product = $delist->total_cost;
                            $invoiceno = $invoice_no;
                        } else if ($substring == 'PR') {
                            $unitprice = $delist->c_price;
                            $quantity = $delist->r_qty;
                            $totalprice = $delist->t_price;
                            $product = $delist->produ_name;
                            $invoiceno = $delist->inv;
                        }

                        $output .= '
                        <tr style="border: 2px solid black;">
                            <td class="text-left" style="border: 2px solid black; width: 150px;">' . ($key + 1) . '</td>
                            <td class="text-left" style="border: 2px solid black;">' . $product . '</td>
                            <td class="text-left" style="border: 2px solid black;">' . $quantity . '</td>
                            <td class="text-left" style="border: 2px solid black;width: 150px;">' . $unitprice . '</td>
                            <td class="text-left" style="border: 2px solid black;">' . $totalprice . '</td>
                        </tr>';
                    }
                }
            }
        } else {
            $output .= '<tr><td colspan="10" class="text-center">No record present in database.</td></tr>';
        }

        $output .= '</tbody></table>';
        $footer_data =
            '<div class="d-flex">
                <div class="col-sm-12 text-left">
                    <table class="table-sm table-condensed">
                        <tbody>
                            <tr style="color: black;">
                                <td>Unpaid Cheques Amount :</td>
                                <td class="text-right pl-4">' . $chq_total . '</td>
                            </tr>
                            <tr style="color: black;">
                                <td>Total Payables :</td>
                                <td class="text-right pl-4">' . $total_bill_amount . '</td>
                            </tr>
                            <tr style="color: black;">
                                <td>Total Paid :</td>
                                <td class="text-right pl-4">' . $total_paid_amount . '</td>
                            </tr>
                            <tr style="color: black;">
                                <td>Net Payables :</td>
                                <td class="text-right pl-4">' . $total_balance . '</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>';

        $total = $account->count();

        return response()->json([
            'output' => $output,
            'total' => $total,
            'rpt_name' => 'Supplier Account',
            'rpt_footer' => $footer_data,
        ]);
    }
    // employee account view
    public function empaccountreport()
    {
        $emp=TblEmployee::select('id','emp_name')
        ->where('emp_status','=','Y')->get();
        $mytime = Carbon::now()->format('Y-m-d');
        return view('empaccounts.empaccountreport',compact('emp','mytime'));
    }

    //all employees account
    public function fetchempaccount(Request $reuest)
    {
        $total_Earnings=0;
        $total_withdraw=0;
        $total_balance=0;
        $account = DB::table('tbl_employee_accounts')
        ->select('tbl_employees.emp_name', DB::raw("sum(tbl_employee_accounts.empac_income) as empac_income"), 
        DB::raw("sum(tbl_employee_accounts.empac_withdrawl) as empac_withdrawl"), 
        DB::raw("sum(tbl_employee_accounts.empac_balance) as empac_balance"))
        ->join('tbl_employees','tbl_employee_accounts.empac_emp_id','=','tbl_employees.id')
        ->groupBy('tbl_employees.emp_name')
        ->get();
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Employee</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Earnings</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Withdraw</strong></th>
                    <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
                </tr>
            </thead>
        <tbody>';

        if($account->count()>0)
        {
            foreach($account as $key=> $list)
            {  
                $sr=$key+1;
                $total_Earnings+=$list->empac_income;
                $total_withdraw+=$list->empac_withdrawl;
                $total_balance+=$list->empac_balance;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->emp_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->empac_income.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->empac_withdrawl.'</td>
                    <td class="text-right" style="border: 2px solid black;">'.$list->empac_balance.'</td>
                </tr>';
            }
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Earnings :</td>
                            <td class="text-right pl-4">'.$total_Earnings.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Withdraw :</td>
                            <td class="text-right pl-4">'.$total_withdraw.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Net Balance :</td>
                            <td class="text-right pl-4">'.$total_balance.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$account->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Employee Account',
            'rpt_footer'=>$footer_data,
        ]);
    }

    //single employee account
    public function fetchsingleempaccount(Request $request)
    {
        $total_Earnings=0;
        $total_withdraw=0;
        $total_balance=0;
        $pre_balance=0;
        $account = TblEmployeeAccount::where('empac_emp_id','=',$request->emp_id)
        ->wheredate('created_at','>=',$request->from)
        ->wheredate('created_at','<=',$request->to)
        ->get();
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Invoice #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Earnings</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Withdraw</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Processed By</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Date</strong></th>  
                    <th class="text-left" style="border: 2px solid black;"><strong>Pre Balance</strong></th>
                    <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
                </tr>
            </thead>
        <tbody>';

        if($account->count()>0)
        {
            foreach($account as $key=> $list)
            {  
                $sr=$key+1;
                $total_Earnings+=$list->empac_income;
                $total_withdraw+=$list->empac_withdrawl;
                $total_balance+=$list->empac_balance;
                $cust_acc=TblEmployeeAccount::
                where('empac_emp_id','=',$list->empac_emp_id)
                ->where('id','<',$list->id)
                ->sum('empac_balance');
                if($cust_acc)
                {
                    $pre_balance=$cust_acc;
                }
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->empac_invoice_no.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->empac_income.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->empac_withdrawl.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.($list->empac_balance + $pre_balance).'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->processed_by.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$pre_balance.'</td>
                    <td class="text-right" style="border: 2px solid black;">'.$list->empac_balance.'</td>
                </tr>';
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Earnings :</td>
                            <td class="text-right pl-4">'.$total_Earnings.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Withdraw :</td>
                            <td class="text-right pl-4">'.$total_withdraw.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Net Balance :</td>
                            <td class="text-right pl-4">'.$total_balance.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$account->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Employee Account',
            'rpt_footer'=>$footer_data,
        ]);
    }

    public function allusersale(Request $request)
    {
        $category = Category::select('id','cat_name')->where('cat_status','=','Y')
        ->get();
        $products=Product::select('id','product_name')
        ->where('product_status','=','Y')->get();
        return view('salesreport.allusersale',compact('category','products'));
    }
    public function categorywiseproducts(Request $request)
    {
        $data['products'] = Product::where("cat_id",$request->cat_id)->get(["product_name", "id"]);
        return response()->json($data);
    }
    public function fetchsales(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $total_sale=0;
        $total_profit=0;
        $saledetailprofitsum = 0;
        $saleprofit = 0;
        $sales = DB::table('sales')
        ->join('customers','tbl_candidates.id','=','sales.cust_id')
        ->select('sales.*','tbl_candidates.cand_name')
        ->whereDate('sales.sale_date', '>=', $from)
        ->whereDate('sales.sale_date', '<=', $to)
        ->where('sales.status','=','Complete')
        ->get();
        $output='
        <table class="table-sm  table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black; width: 50px;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>Invoice #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Customer</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>Date</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Order Total</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Discount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Profit</strong></th>  
                </tr>
            </thead>
        <tbody>';
        if($sales->count()>0)
        {
            foreach($sales as $key=> $list)
            {  
                $sr=$key+1;
                $saledetailprofitsum = DB::table('sale_details')
                ->where('invoice_no',$list->invoice_no)
                ->sum('profit');
                $saleprofit = $saledetailprofitsum - $list->discount;
                $total_sale+=$list->total_amount;
                $total_profit+=$list->profit;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black; width: 50px;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 150px;">'.$list->invoice_no.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cust_name.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 150px;"">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->order_total.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->discount.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->total_amount.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->profit.'</td>
                </tr>';
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Sales :</td>
                            <td class="text-right pl-4">'.$total_sale.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Sale Profit :</td>
                            <td class="text-right pl-4">'.$total_profit.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$sales->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Sales',
            'rpt_footer'=>$footer_data,
        ]);
        
          
    }
    public function fetchsaledetails(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $category = $request->category;
        $product = $request->product;
        $total_sale=0;
        $total_profit=0;
        $sales="";
        $saledetails="";
        $saledetailprofitsum = 0;
        $saleprofit = 0;

        if($category=="" && $product=="")
        {
            $sales = DB::table('sales')
            ->join('customers','tbl_candidates.id','=','sales.cust_id')
            ->select('sales.*','tbl_candidates.cand_name','tbl_candidates.cand_mobile','tbl_candidates.cand_address')
            ->whereDate('sales.sale_date', '>=', $from)
            ->whereDate('sales.sale_date', '<=', $to)
            ->where('sales.status','=','Complete')
            ->get();
        }
        elseif($category!="" && $product=="")
        {
            $sales = DB::table('sales')
            ->join('sale_details','sale_details.invoice_no','=','sales.invoice_no')
            ->join('products','products.id','=','sale_details.product_id')
            ->join('categories','categories.id','=','products.cat_id')
            ->join('customers','tbl_candidates.id','=','sales.cust_id')
            ->select('sales.*','tbl_candidates.cand_name','tbl_candidates.cand_mobile','tbl_candidates.cand_address')
            ->whereDate('sales.sale_date', '>=', $from)
            ->whereDate('sales.sale_date', '<=', $to)
            ->where('categories.id','=',$category)
            ->where('sales.status','=','Complete')
            ->get();
        }
        elseif($category=="" && $product!="")
        {
            $sales = DB::table('sales')
            ->join('sale_details','sale_details.invoice_no','=','sales.invoice_no')
            ->join('products','products.id','=','sale_details.product_id')
            ->join('categories','categories.id','=','products.cat_id')
            ->join('customers','tbl_candidates.id','=','sales.cust_id')
            ->select('sales.*','tbl_candidates.cand_name' ,'tbl_candidates.cand_mobile','tbl_candidates.cand_address')
            ->whereDate('sales.sale_date', '>=', $from)
            ->whereDate('sales.sale_date', '<=', $to)
            ->where('sale_details.product_id','=',$product)
            ->where('sales.status','=','Complete')
            ->get();
        }
        elseif($category!="" && $product!="")
        {
            $sales = DB::table('sales')
            ->join('sale_details','sale_details.invoice_no','=','sales.invoice_no')
            ->join('products','products.id','=','sale_details.product_id')
            ->join('categories','categories.id','=','products.cat_id')
            ->join('customers','tbl_candidates.id','=','sales.cust_id')
            ->select('sales.*','tbl_candidates.cand_name','tbl_candidates.cand_mobile','tbl_candidates.cand_address')
            ->whereDate('sales.sale_date', '>=', $from)
            ->whereDate('sales.sale_date', '<=', $to)
            ->where('sale_details.product_id','=',$product)
            ->where('categories.id','=',$category)
            ->where('sales.status','=','Complete')
            ->get();
        }
        
        
        $output='
        <table class="table-sm  table-condensed w-100" style="color: black;border: 2px solid black;">';
        if($sales->count()>0)
        {
            foreach($sales as $key=> $list)
            {  
                $invoice_no=$list->invoice_no;
                $total_sale+=$list->total_amount;
                $total_profit+=$list->profit;
                $output.=' 
                <thead>
                <tr style="background-color:gray;color:black; border: 2px solid black;">
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>Invoice #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Customer</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 200px;"><strong>Contact</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Address</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>Date</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sale</strong></th>
                </tr>
                <tr>
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>'.$list->invoice_no.'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>'.$list->cust_name.'</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 200px;"><strong>'.$list->contact.'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>'.$list->address.'</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>'.Carbon::parse($list->created_at)->format('d-M-Y').'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>'.$list->total_amount.'</strong></th>
                    
                </tr>
            </thead>
            <tbody>
            <tr style="background-color:lightgray;color:black; border: 2px solid black;">
                <td class="text-left" style="border: 2px solid black;"><b>Sr#</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>UOM</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Product</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Qty</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Unit Price</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Total Price</b></td>
            </tr>';
            if(!$category && !$product)
            {
                $saledetails=DB::table('sale_details')
                ->join('products','products.id','=','sale_details.product_id')
                ->join('categories','categories.id','=','products.cat_id')
                ->join('u_o_m_s','u_o_m_s.id','=','products.uom_id')
                ->select('sale_details.product_name','sale_details.qty','sale_details.cost_price','sale_details.retail_price','sale_details.fretail_price','sale_details.total_fretailprice','categories.cat_name','u_o_m_s.uom_name')
                ->where('sale_details.invoice_no', '=', $invoice_no)
                ->where('sale_details.status','=','Complete')
                ->where('sale_details.qty','>',0)
                ->get();
            }
            elseif($category && !$product)
            {
                $saledetails=DB::table('sale_details')
                ->join('products','products.id','=','sale_details.product_id')
                ->join('categories','categories.id','=','products.cat_id')
                ->join('u_o_m_s','u_o_m_s.id','=','products.uom_id')
                ->select('sale_details.product_name','sale_details.qty','sale_details.cost_price','sale_details.retail_price','sale_details.fretail_price','sale_details.total_fretailprice','categories.cat_name','u_o_m_s.uom_name',)
                ->where('sale_details.invoice_no', '=', $invoice_no)
                ->where('categories.id', '=', $category)
                ->where('sale_details.status','=','Complete')
                ->where('sale_details.qty','>',0)
                ->get();
            }
            elseif(!$category && $product)
            {
                $saledetails=DB::table('sale_details')
                ->join('products','products.id','=','sale_details.product_id')
                ->join('categories','categories.id','=','products.cat_id')
                ->join('u_o_m_s','u_o_m_s.id','=','products.uom_id')
                ->select('sale_details.product_name','sale_details.qty','sale_details.cost_price','sale_details.retail_price','sale_details.fretail_price','sale_details.total_fretailprice','categories.cat_name','u_o_m_s.uom_name')
                ->where('sale_details.invoice_no', '=', $invoice_no)
                ->where('products.id', '=', $product)
                ->where('sale_details.status','=','Complete')
                ->where('sale_details.qty','>',0)
                ->get();
            }
            elseif($category && $product)
            {
                $saledetails=DB::table('sale_details')
                ->join('products','products.id','=','sale_details.product_id')
                ->join('categories','categories.id','=','products.cat_id')
                ->join('u_o_m_s','u_o_m_s.id','=','products.uom_id')
                ->select('sale_details.product_name','sale_details.qty','sale_details.cost_price','sale_details.retail_price','sale_details.fretail_price','sale_details.total_fretailprice','categories.cat_name','u_o_m_s.uom_name')
                ->where('sale_details.invoice_no', '=', $invoice_no)
                ->where('products.id', '=', $product)
                ->where('categories.id', '=', $category)
                ->where('sale_details.status','=','Complete')
                ->where('sale_details.qty','>',0)
                ->get();
            }
                foreach($saledetails as $key=>$delist)
                {
                   $output.='
                    <tr style="border: 2px solid black;">
                        <td class="text-left" style="border: 2px solid black;">'.($key+1).'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->uom_name.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->product_name.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->qty.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->retail_price.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->total_fretailprice.'</td>
                    </tr>';
                }
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Sales :</td>
                            <td class="text-right pl-4">'.$total_sale.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Sale Profit :</td>
                            <td class="text-right pl-4">'.$total_profit.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$sales->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Sale Detail',
            'rpt_footer'=>$footer_data,
        ]);
    }
    //single user sales
    public function fetchsinglesales(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $user = $request->user;
        $total_sale=0;
        $total_profit=0;
        $saledetailprofitsum = 0;
        $saleprofit = 0;
        $sales = DB::table('sales')
        ->join('customers','tbl_candidates.id','=','sales.cust_id')
        ->select('sales.*','tbl_candidates.cand_name')
        ->whereDate('sales.sale_date', '>=', $from)
        ->whereDate('sales.sale_date', '<=', $to)
        ->where('sales.status','=','Complete')
        ->where('sales.user_id', '=', $user)
        ->get();
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black; width: 50px;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 100px;"><strong>Invoice #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Customer</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 150px;"><strong>Date</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Order Total</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Discount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Profit</strong></th>  
                </tr>
            </thead>
        <tbody>';
        if($sales->count()>0)
        {
            foreach($sales as $key=> $list)
            {  
                $sr=$key+1;
                $saledetailprofitsum = DB::table('sale_details')
                ->where('invoice_no',$list->invoice_no)
                ->sum('profit');
                $saleprofit = $saledetailprofitsum - $list->discount;
                $total_sale+=$list->total_amount;
                $total_profit+=$list->profit;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black; width: 50px;"">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 100px;">'.$list->invoice_no.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cust_name.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 150px;"">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->order_total.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->discount.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->total_amount.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->profit.'</td>
                </tr>';
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Sales :</td>
                            <td class="text-right pl-4">'.$total_sale.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Sale Profit :</td>
                            <td class="text-right pl-4">'.$total_profit.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$sales->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Sales',
            'rpt_footer'=>$footer_data,
        ]);
        
          
    }
    public function singleusersale(Request $request)
    {
        $users = User::get();
        $category = Category::select('id','cat_name')->where('cat_status','=','Y')
        ->get();
        $products=Product::select('id','product_name')
        ->where('product_status','=','Y')->get();
        return view('salesreport.singleusersale',compact('users','category','products'));
    }
    
    //single user
    public function fetchsinglesaledetails(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $user = $request->user;
        $category = $request->category;
        $product = $request->product;
        $total_sale=0;
        $total_profit=0;
        $saledetailprofitsum = 0;
        $saleprofit = 0;
        $sales="";
        $saledetails="";
        if($category=="" && $product=="")
        {
            $sales = DB::table('sales')
            ->join('customers','tbl_candidates.id','=','sales.cust_id')
            ->select('sales.*','tbl_candidates.cand_name')
            ->whereDate('sales.sale_date', '>=', $from)
            ->whereDate('sales.sale_date', '<=', $to)
            ->where('sales.status','=','Complete')
            ->where('sales.user_id', '=', $user)
            ->get();
        }
        elseif($category!="" && $product=="")
        {
            $sales = DB::table('sales')
            ->join('sale_details','sale_details.invoice_no','=','sales.invoice_no')
            ->join('products','products.id','=','sale_details.product_id')
            ->join('categories','categories.id','=','products.cat_id')
            ->join('customers','tbl_candidates.id','=','sales.cust_id')
            ->select('sales.*','tbl_candidates.cand_name')
            ->whereDate('sales.sale_date', '>=', $from)
            ->whereDate('sales.sale_date', '<=', $to)
            ->where('categories.id','=',$category)
            ->where('sales.user_id', '=', $user)
            ->where('sales.status','=','Complete')
            ->get();
        }
        elseif($category=="" && $product!="")
        {
            $sales = DB::table('sales')
            ->join('sale_details','sale_details.invoice_no','=','sales.invoice_no')
            ->join('products','products.id','=','sale_details.product_id')
            ->join('categories','categories.id','=','products.cat_id')
            ->join('customers','tbl_candidates.id','=','sales.cust_id')
            ->select('sales.*','tbl_candidates.cand_name')
            ->whereDate('sales.sale_date', '>=', $from)
            ->whereDate('sales.sale_date', '<=', $to)
            ->where('sale_details.product_id','=',$product)
            ->where('sales.user_id', '=', $user)
            ->where('sales.status','=','Complete')
            ->get();
        }
        elseif($category!="" && $product!="")
        {
            $sales = DB::table('sales')
            ->join('sale_details','sale_details.invoice_no','=','sales.invoice_no')
            ->join('products','products.id','=','sale_details.product_id')
            ->join('categories','categories.id','=','products.cat_id')
            ->join('customers','tbl_candidates.id','=','sales.cust_id')
            ->select('sales.*','tbl_candidates.cand_name')
            ->whereDate('sales.sale_date', '>=', $from)
            ->whereDate('sales.sale_date', '<=', $to)
            ->where('sale_details.product_id','=',$product)
            ->where('categories.id','=',$category)
            ->where('sales.user_id', '=', $user)
            ->where('sales.status','=','Complete')
            ->get();
        }
       
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">';
        if($sales->count()>0)
        {
            foreach($sales as $key=> $list)
            {  
                $invoice_no=$list->invoice_no;
                $saledetailprofitsum = DB::table('sale_details')
                ->where('invoice_no',$list->invoice_no)
                ->sum('profit');
                $saleprofit = $saledetailprofitsum - $list->discount;
                $total_sale+=$list->total_amount;
                $total_profit+=$list->profit;
                $output.=' 
                <thead>
                <tr style="background-color:darkgray;color:black; border: 2px solid black;">
                    <th class="text-left" style="border: 2px solid black; width:200px;"><strong>Inv. #:&nbsp;'.$list->invoice_no.'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Customer:&nbsp;'.$list->cust_name.'</strong></th>
                    <th class="text-left" style="border: 2px solid black; width:250px;"><strong>Date:&nbsp;'.Carbon::parse($list->created_at)->format('d-M-Y').'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sale:&nbsp;'.$list->total_amount.'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Profit:&nbsp;'.$list->profit.'</strong></th>
                </tr>
            </thead>
            <tbody>
            <tr style="background-color:lightgray;color:black; border: 2px solid black;">
                <td class="text-left" style="border: 2px solid black;"><b>Sr#</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Product</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Qty</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Unit Price</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Total Price</b></td>
            </tr>';
            if(!$category && !$product)
            {
                $saledetails=DB::table('sale_details')
                ->join('products','products.id','=','sale_details.product_id')
                ->join('categories','categories.id','=','products.cat_id')
                ->select('sale_details.product_name','sale_details.qty','sale_details.cost_price','sale_details.retail_price','sale_details.fretail_price','sale_details.total_fretailprice','categories.cat_name')
                ->where('sale_details.invoice_no', '=', $invoice_no)
                ->where('sale_details.status','=','Complete')
                ->where('sale_details.qty','>',0)
                ->get();
            }
            elseif($category && !$product)
            {
                $saledetails=DB::table('sale_details')
                ->join('products','products.id','=','sale_details.product_id')
                ->join('categories','categories.id','=','products.cat_id')
                ->select('sale_details.product_name','sale_details.qty','sale_details.cost_price','sale_details.retail_price','sale_details.fretail_price','sale_details.total_fretailprice','categories.cat_name')
                ->where('sale_details.invoice_no', '=', $invoice_no)
                ->where('categories.id', '=', $category)
                ->where('sale_details.status','=','Complete')
                ->where('sale_details.qty','>',0)
                ->get();
            }
            elseif(!$category && $product)
            {
                $saledetails=DB::table('sale_details')
                ->join('products','products.id','=','sale_details.product_id')
                ->join('categories','categories.id','=','products.cat_id')
                ->select('sale_details.product_name','sale_details.qty','sale_details.cost_price','sale_details.retail_price','sale_details.fretail_price','sale_details.total_fretailprice','categories.cat_name')
                ->where('sale_details.invoice_no', '=', $invoice_no)
                ->where('products.id', '=', $product)
                ->where('sale_details.status','=','Complete')
                ->where('sale_details.qty','>',0)
                ->get();
            }
            elseif($category && $product)
            {
                $saledetails=DB::table('sale_details')
                ->join('products','products.id','=','sale_details.product_id')
                ->join('categories','categories.id','=','products.cat_id')
                ->select('sale_details.product_name','sale_details.qty','sale_details.cost_price','sale_details.retail_price','sale_details.fretail_price','sale_details.total_fretailprice','categories.cat_name')
                ->where('sale_details.invoice_no', '=', $invoice_no)
                ->where('products.id', '=', $product)
                ->where('categories.id', '=', $category)
                ->where('sale_details.status','=','Complete')
                ->where('sale_details.qty','>',0)
                ->get();
            }
            
                foreach($saledetails as $key=>$delist)
                {
                   $output.='
                    <tr style="border: 2px solid black;">
                        <td class="text-left" style="border: 2px solid black;">'.($key+1).'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->cat_name.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->product_name.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->fretail_price.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->total_fretailprice.'</td>
                    </tr>';
                }
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Sales :</td>
                            <td class="text-right pl-4">'.$total_sale.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Sale Profit :</td>
                            <td class="text-right pl-4">'.$total_profit.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$sales->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Sale Detail',
            'rpt_footer'=>$footer_data,
        ]);
    }

    // Sale return report view
    public function salereturnreport(Request $request)
    {
        $prod=Product::select('id','product_name')
        ->where('product_status','=','Y')->get();
       return view('Sale.salereturnreport',compact('prod'));
    }

    // Date range sale return
    public function fetchsalereturn(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $products=$request->product;
        $total_qty=0;
        $total_return=0;
        $sales_return = DB::table('sale_return_details')
        ->select('products.product_name', 'sale_return_details.invoice', 'sale_return_details.return_qty', 'sale_return_details.price', 'sale_return_details.total_price', 'sale_return_details.created_at')
        ->join('products','products.id','=','sale_return_details.prod_id')
        ->where('sale_return_details.return_qty','>',0)
        ->whereDate('sale_return_details.created_at','>=',$from)
        ->whereDate('sale_return_details.created_at','<=',$to)
        ->get();
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Invoice #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Return Date</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Product</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Qty</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Price</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Price</strong></th>
                </tr>
            </thead>
        <tbody>';
        if($sales_return->count()>0)
        {
            foreach($sales_return as $key=> $list)
            {  
                $sr=$key+1;
                $total_qty+=$list->return_qty;
                $total_return+=$list->total_price;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->invoice.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->product_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->return_qty.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->price.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->total_price.'</td>
                </tr>';
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Return:</td>
                            <td class="text-right pl-4">'.$total_qty.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Return:</td>
                            <td class="text-right pl-4">'.$total_return.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$sales_return->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Sale Return',
            'rpt_footer'=>$footer_data,
        ]);
    }

    // Product date range
    public function fetchprodsalereturn(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $products=$request->product;
        $total_qty=0;
        $total_return=0;
        $sales_return = DB::table('sale_return_details')
        ->select('products.product_name', 'sale_return_details.invoice', 'sale_return_details.return_qty', 'sale_return_details.price', 'sale_return_details.total_price', 'sale_return_details.created_at')
        ->join('products','products.id','=','sale_return_details.prod_id')
        ->where('sale_return_details.return_qty','>',0)
        ->where('sale_return_details.prod_id','=',$products)
        ->whereDate('sale_return_details.created_at','>=',$from)
        ->whereDate('sale_return_details.created_at','<=',$to)
        ->get();
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;"
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Invoice #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Return Date</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Qty</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Price</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Price</strong></th>
                </tr>
            </thead>
        <tbody>';
        if($sales_return->count()>0)
        {
            foreach($sales_return as $key=> $list)
            {  
                $sr=$key+1;
                $total_qty+=$list->return_qty;
                $total_return+=$list->total_price;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->invoice.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->return_qty.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->price.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->total_price.'</td>
                </tr>';
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Return:</td>
                            <td class="text-right pl-4">'.$total_qty.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Amount:</td>
                            <td class="text-right pl-4">'.$total_return.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$sales_return->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Sale Return',
            'rpt_footer'=>$footer_data,
        ]);
    }

    //profit loss report

    public function profitlossreport()
    {
        return view('Sale.profitloss');
    }
    //load profit loss
    public function fetchprofitloss(Request $request)
    {
        $from=$request->from;
        $to=$request->to;
        $expense=DB::table('tbl_expenses')
        ->select(DB::raw("sum(exp_amount) as total_expenses"))
        ->whereDate('created_at','>=',$from)
        ->whereDate('created_at','<=',$to)
        ->get();

        $profit=DB::table('tbl_customer_accounts')
        ->select(DB::raw("sum(custac_paid_amount) as custac_paid_amount"))
        ->whereDate('created_at','>=',$from)
        ->whereDate('created_at','<=',$to)
        ->get();

        return response()->json([
         'expenses'=>$expense[0]->total_expenses,
         'profit'=>$profit[0]->custac_paid_amount,
        ]);

    }

    public function chequelistreport(Request $request)
    { 
        return view('chequesreport.chequelist');
    }
    public function fetchcheques(Request $request)
    {
        $total_chqs=0;
        $from = $request->from;
        $to = $request->to;
        $status = $request->status;        
        $cheques = DB::table('cheque_infos')
        ->select('cheque_infos.*', 'tbl_candidates.cand_name')
        ->join('customers','tbl_candidates.id','=','cheque_infos.cust_id')
        ->where('cheque_infos.status','=',$status)
        ->whereDate('cheque_infos.created_at','>=',$from)
        ->whereDate('cheque_infos.created_at','=',$to)
        ->get();
         
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="color: black;border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="color: black;border: 2px solid black;"><strong>Customer</strong></th>
                    <th class="text-left" style="color: black;border: 2px solid black;"><strong>Cheque No#</strong></th>
                    <th class="text-left" style="color: black;border: 2px solid black;"><strong>Due Date</strong></th>
                    <th class="text-left" style="color: black;border: 2px solid black;"><strong>Clearance Date</strong></th>
                    <th class="text-left" style="color: black;border: 2px solid black;"><strong>Amount</strong></th>
                </tr>
            </thead>
        <tbody>';
        if($cheques->count()>0)
        {
            foreach($cheques as $key=> $list)
            {  
                $clear_date="Not Cleared";
                if($list->clear_date)
                {
                    $clear_date=Carbon::parse($list->clear_date)->format('d-M-Y');
                }
                $sr=$key+1;
                $total_chqs+=$list->chq_amount;
                $output .='
                <tr style="color: black;border: 2px solid black;">
                    <td class="text-left" style="color: black;border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="color: black;border: 2px solid black;">'.$list->cust_name.'</td>
                    <td class="text-left" style="color: black;border: 2px solid black;">'.$list->chq_number.'</td>
                    <td class="text-left" style="color: black;border: 2px solid black;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    <td class="text-left" style="color: black;border: 2px solid black;">'.$clear_date.'</td>
                    <td class="text-left" style="color: black;border: 2px solid black;">'.$list->chq_amount.'</td>
                </tr>';
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Cheque Amount :</td>
                            <td class="text-right pl-4">'.$total_chqs.'</td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$cheques->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Customer Cheques',
            'rpt_footer'=>$footer_data,
        ]);
    }
    
    public function fetchsuppliercheques(Request $request)
    {        
        $total_chqs=0;
        $from = $request->from;
        $to = $request->to;
        $status = $request->status;
        
        $cheques = DB::table('cheque_infos')
        ->select('cheque_infos.*', 'suppliers.supp_name')
        ->join('suppliers','suppliers.id','=','cheque_infos.supp_id')
        ->where('cheque_infos.status','=',$status)
        ->whereDate('cheque_infos.created_at','>=',$from)
        ->whereDate('cheque_infos.created_at','=',$to)
        ->get();
         
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Supplier</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Cheque No#</strong></th>
                    <th class="text-left" style="border: 2px solid black;  width:150px;"><strong>Due Date</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Clearance Date</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Amount</strong></th>
                </tr>
            </thead>
        <tbody>';
        if($cheques->count()>0)
        {
            foreach($cheques as $key=> $list)
            {  
                $clear_date="Not Cleared";
                if($list->clear_date)
                {
                    $clear_date=Carbon::parse($list->clear_date)->format('d-M-Y');
                }
                $sr=$key+1;
                $total_chqs+=$list->chq_amount;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->supp_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->chq_number.'</td>
                    <td class="text-left" style="border: 2px solid black;  width:150px;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$clear_date.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->chq_amount.'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Cheque Amount :</td>
                            <td class="text-right pl-4">'.$total_chqs.'</td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$cheques->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Supplier Cheques',
            'rpt_footer'=>$footer_data,
        ]);
       
    }
    
    
    public function cashflow(Request $request)
    {
        $mytime='';
        $mytime1='';
        $mytime = Carbon::now()->format('Y-m-d');
        $from = $request->input('d1');
        $to = $request->input('d2');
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
        return view('reports.cashflow',compact('mytime','mytime1'));
    }
    public function fetchcashflow(Request $request)
    {
        $cashflow='';
        $from = $request->from;
        $to = $request->to;
        
        $cashflow = DB::table('cash_flows')
        ->whereDate('cash_flows.created_at', '>=', $from)
        ->whereDate('cash_flows.created_at', '<=', $to)
        ->select('cash_flows.*')
        ->get();
        $output='';
        if($cashflow->count()>0)
        {
            $output .='<table id="example" class="display table    container1">
            <thead style="padding: 4px;">
                <tr style="padding: 4px;">
                    <th style="font-size:14px;padding: 4px;">Sr#</th>
                    <th style="font-size:14px;padding: 4px;width:10%">Transaction Date</th>
                    <th style="font-size:14px;padding: 4px;">Party</th> 
                    <th style="font-size:14px;padding: 4px;">UOM</th>
                    <th style="font-size:14px;padding: 4px;">QTY</th>
                    <th style="font-size:14px;padding: 4px;">Total Price</th>
                    <th style="font-size:14px;padding: 4px;">Company</th>
                    <th style="font-size:14px;padding: 4px;">Supplier</th>
                </tr>
            </thead>
          <tbody style="padding: 1px;">';
          foreach($pucrhase as $key=> $list)
          {  $sr=$key+1;
              $output .='<tr style="padding: 1px;">
              <td style="padding: 1px;">'.$list->Invoice_no.'</td>
              <td style="padding: 1px;width:10%">'.date('d-m-Y', strtotime($list->purchase_date)).'</td>
              <td style="padding: 1px;">'.$list->prod_name.'</td>
              <td style="padding: 1px;">'.$list->uom_name.'</td>
              <td style="padding: 1px;">'.$list->QTY.'</td>
              <td style="padding: 1px;">'.$list->total_cost.'</td>
              <td style="padding: 1px;">'.$list->company_name.'</td>
              <td style="padding: 1px;">'.$list->supp_name.'</td>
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
    public function customerreceivable()
    {
        $cust=DB::table('customers')
        ->leftjoin('areas','areas.id','=','tbl_candidates.area_id')
        ->where('tbl_candidates.status','=','Y')
        ->select('tbl_candidates.*','areas.area')
        ->get();
        $areas = Area::where('area_status','Y')->get();
        $comp = Company::where('comp_status','Y')->get();
        return view('reports.allreceivable',compact('cust','areas','comp'));
    }   
    public function fetchallreceivale(Request $request)
    {
        $total_balance=0;
        $area = $request->area_id;
        if ($area!= '')
        {
            $allcustomerreceiveable = DB::table('tbl_customer_accounts')
        ->select('tbl_candidates.cand_name', 'tbl_candidates.cand_address', 'tbl_candidates.cand_mobile','tbl_candidates.cand_bform',DB::raw("SUM(tbl_customer_accounts.custac_total_bill_amount) as total_bill_amount"), DB::raw("SUM(tbl_customer_accounts.custac_paid_amount) as paid_amount"), DB::raw("SUM(tbl_customer_accounts.custac_balance) as balance"))
        ->join('tbl_candidates','tbl_candidates.id','=','tbl_customer_accounts.custac_cust_id')
        ->join('areas','areas.id','=','tbl_candidates.area_id')
        ->where('areas.id','=',$area)
        ->groupBy('tbl_candidates.cand_name')
        ->get();
        }
        else
        {
            $allcustomerreceiveable = DB::table('tbl_customer_accounts')
            ->select('tbl_candidates.cand_name', 'tbl_candidates.cand_address', 'tbl_candidates.cand_mobile','tbl_candidates.cand_bform',DB::raw("SUM(tbl_customer_accounts.custac_total_bill_amount) as total_bill_amount"), DB::raw("SUM(tbl_customer_accounts.custac_paid_amount) as paid_amount"), DB::raw("SUM(tbl_customer_accounts.custac_balance) as balance"))
            ->join('tbl_candidates','tbl_candidates.id','=','tbl_customer_accounts.custac_cust_id')
            /* ->where('tbl_customer_accounts.balance','>',0) */
            ->groupBy('tbl_candidates.cand_name')
            ->get();
        }
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr >
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Student</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 160px;"><strong>Contact</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 160px;"><strong>CNIC</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 170px;"><strong>Address</strong></th>
                    <th class="text-right" style="border: 2px solid black; width: 130px;"><strong>Balance</strong></th>
                </tr>
            </thead>
        <tbody>';
        $net_total=0;
        if($allcustomerreceiveable->count()>0)
        {
            foreach($allcustomerreceiveable as $key=> $list)
            {  
                $sr=$key+1;
                $total_balance+=$list->balance;
                $output .='
                <tr style="color: black; border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cand_name.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 160px;">'.$list->cand_mobile.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 160px;">'.$list->cand_bform.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 170px;">'.$list->cand_address.'</td>
                    <td class="text-right" style="border: 2px solid black; width: 130px;">'.$list->balance.'</td>
                </tr>';
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '<div class="d-flex" style="color: black;">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td><b>Total Receivables:<b></td>
                            <td class="text-right pl-4"><strong>'.$total_balance.'</strong></td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$allcustomerreceiveable->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Student Receivables',
            'rpt_footer'=>$footer_data,
        ]);
    }
     
    public function fetchcustreceivable(Request $request)
    {
        $balance=0;
        $total_balance=0;
        $customer = $request->cust_id;
        $customer_receiveable= DB::table('tbl_customer_accounts')
        ->select('tbl_candidates.cand_name', 'tbl_candidates.cand_address', 'tbl_candidates.cand_mobile',DB::raw("SUM(tbl_customer_accounts.custac_total_bill_amount) as total_bill_amount"), DB::raw("SUM(tbl_customer_accounts.custac_paid_amount) as paid_amount"), DB::raw("SUM(tbl_customer_accounts.custac_balance) as balance"))
        ->join('tbl_candidates','tbl_candidates.id','=','tbl_customer_accounts.custac_cust_id')
        ->where('custac_cust_id','=',$customer)
        /* ->where('tbl_customer_accounts.balance','>',0) */
        ->groupBy('tbl_candidates.cand_name')
        ->get();
       $output='
       <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
           <thead>
               <tr>
                   <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                   <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                   <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                   <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
               </tr>
           </thead>
       <tbody>';
       if($customer_receiveable->count()>0)
       {
           foreach($customer_receiveable as $key=> $list)
           {  
               
               $sr=$key+1;
               $total_balance+=$list->balance;
               $output .='
               <tr style="color: black;border: 2px solid black;">
                   <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                   <td class="text-left" style="border: 2px solid black;">'.$list->total_bill_amount.'</td>
                   <td class="text-left" style="border: 2px solid black;">'.$list->paid_amount.'</td>
                   <td class="text-right" style="border: 2px solid black;">'.$list->balance.'</td>
                </tr>';
           }
       }else{
           $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
       }
       $output .='</tbody></table>';
       $footer_data=
       '<div class="d-flex">
           <div class="col-sm-12 text-left">
               <table class"table-sm table-condensed">
                   <tbody>
                       <tr style="color: black;">
                           <td><strong>Total Receivables:</strong></td>
                           <td class="text-right pl-4"><strong>'.$total_balance.'</strong></td>
                       </tr>
                       
                   </tbody>
               </table>
           </div>
       </div>';
       $total=$customer_receiveable->count();
       return response()->json([
           'output'=>$output,
           'total'=>$total,
           'rpt_name'=>'Student Receivables',
           'rpt_footer'=>$footer_data,
       ]);
    }
    public function allpayables()
    {
        $cust=DB::table('tbl_candidates')
        ->where('tbl_candidates.cand_status','=','Y')
        ->select('tbl_candidates.*')
        ->get();
        return view('reports.allpayables',compact('cust'));
    }   
    public function fetchallpayables(Request $request)
    {
        $total_balance=0;
        $total=0;
        $customer = $request->cust_id;
        
            $allcustomerpayables = DB::table('tbl_customer_accounts')
            ->select('tbl_candidates.cand_name', 'tbl_candidates.cand_address', 'tbl_candidates.cand_mobile','tbl_candidates.cand_bform','tbl_customer_accounts.custac_cust_id', DB::raw("SUM(tbl_customer_accounts.custac_balance) as Balance"))
            ->join('tbl_candidates','tbl_candidates.id','=','tbl_customer_accounts.custac_cust_id')
            ->where('tbl_customer_accounts.custac_balance','<',0)
            ->groupBy('tbl_candidates.cand_name','tbl_customer_accounts.custac_cust_id')
            ->get();
        
        $output='
        <table class="table-sm table-condensed w-100" style="color: black; border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Student</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 160px;"><strong>Contact 1</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 160px;"><strong>Contact 2</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 160px;"><strong>Contact 3</strong></th>
                    <th class="text-left" style="border: 2px solid black; width: 190px;"><strong>Address</strong></th>
                    <th class="text-right" style="border: 2px solid black; width: 110px;"><strong>Balance</strong></th>
                </tr>
            </thead>
        <tbody>';
        if($allcustomerpayables->count()>0)
        {
            foreach($allcustomerpayables as $key=> $list)
            {  
                $sumbalance = DB::table('tbl_customer_accounts')
                ->where('tbl_customer_accounts.custac_cust_id','=',$list->custac_cust_id)
                ->sum('custac_balance');
                $total = DB::table('tbl_customer_accounts')
                ->where('tbl_customer_accounts.custac_cust_id', '=', $list->custac_cust_id)
                ->count();

                if ($sumbalance < 0)
                {
                   
                    $total_balance+=$list->Balance;
                    $output .='
                    <tr style="padding: 1px;">
                        <td class="text-left" style="border: 2px solid black;">'.$list->cand_name.'</td>
                        <td class="text-left" style="border: 2px solid black; width: 160px;">'.$list->cand_mobile.'</td>
                        <td class="text-left" style="border: 2px solid black; width: 160px;">'.$list->cand_bform.'</td>
                        <td class="text-left" style="border: 2px solid black; width: 190px;">'.$list->cand_address.'</td>
                        <td class="text-right" style="border: 2px solid black; width: 110px;">'.$list->Balance.'</td>
                    </tr>';
                }
                
            }
        }
        else{
            $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        
        $output .='</tbody></table>';
        $footer_data=
        '<div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td><strong>Total Payables :</strong></td>
                            <td class="text-right pl-4"><strong>'.$total_balance.'</strong></td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
        </div>';
     
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'payrpt_name'=>'Student Payables',
            'rpt_footer'=>$footer_data,
        ]);
    }
    public function singlepayable(Request $request)
    {
        $output='';
        $total_balance=0;
        $customer = $request->cust_id;
        /* $customer_receiveable = DB::table('tbl_customer_accounts')
        ->where('balance','<',0)
        ->where('cust_id','=',$customer)
        ->get(); */
        $customer_receiveable = DB::table('tbl_customer_accounts')
            ->select('tbl_candidates.cand_name', 'tbl_candidates.cand_address', 'tbl_candidates.cand_mobile','tbl_candidates.cand_bform', DB::raw("SUM(tbl_customer_accounts.custac_balance) as Balance") , DB::raw("SUM(tbl_customer_accounts.custac_total_bill_amount) as total_bill_amount"),DB::raw("SUM(tbl_customer_accounts.custac_paid_amount) as paid_amount"))
            ->join('tbl_candidates','tbl_candidates.id','=','tbl_customer_accounts.custac_cust_id')
            ->where('tbl_customer_accounts.custac_cust_id','=',$customer)
            ->where('tbl_customer_accounts.custac_balance','<',0)
            ->groupBy('tbl_candidates.cand_name','tbl_customer_accounts.custac_cust_id')
            ->get();
            $sumbalance = DB::table('tbl_customer_accounts')
                ->where('tbl_customer_accounts.custac_cust_id','=',$customer)
                ->sum('custac_balance');
                if ($sumbalance < 0)
                {
       $output='
       <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
           <thead>
               <tr>
                   <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                   <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                   <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                   <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
               </tr>
           </thead>
       <tbody>';
       if($customer_receiveable->count()>0)
       {
           foreach($customer_receiveable as $key=> $list)
           {  
                
               $sr=$key+1;
               $total_balance+=$list->Balance;
               $output .='
               <tr style="color: black; border: 2px solid black;">
                   <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                   <td class="text-left" style="border: 2px solid black;">'.$list->total_bill_amount.'</td>
                   <td class="text-left" style="border: 2px solid black;">'.$list->paid_amount.'</td>
                   <td class="text-right" style="border: 2px solid black;">'.$list->Balance.'</td>
                </tr>';
           }
       }else{
           $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
       }
    }
    else
    {
        $output .='<center><h5 colspan="10" class="text-center" style="font-size:18px;">No payable is found.</h5></center>';  
    }
       $output .='</tbody></table>';
       $footer_data=
       '<div class="d-flex">
           <div class="col-sm-12 text-left">
               <table class"table-sm table-condensed">
                   <tbody>
                       <tr style="color: black;">
                           <td><strong>Total Payables :</strong></td>
                           <td class="text-right pl-4"><strong>'.$total_balance.'</strong></td>
                       </tr>
                       
                   </tbody>
               </table>
           </div>
       </div>';
       $total=$customer_receiveable->count();
       return response()->json([
           'output'=>$output,
           'total'=>$total,
           'rpt_name'=>'Student Payables',
           'rpt_footer'=>$footer_data,
       ]);
    }   
    public function supp_payables()
    {
        $supp=Supplier::where('status','=','Y')->get();
        return view('reports.supp_payable',compact('supp'));
    }
    // all supplier payables
    public function fetchsupplierpayable(Request $request)
    {
        $total_balance=0;
        $allsupplierpayables = DB::table('supplier_accounts')
        ->select('suppliers.supp_name', 'suppliers.address', 'supplier_accounts.supp_id' ,'suppliers.contact', DB::raw("SUM(supplier_accounts.balance) as Balance"))
        ->join('suppliers','suppliers.id','=','supplier_accounts.supp_id')
        ->where('supplier_accounts.balance','>',0)
        ->groupBy('suppliers.supp_name','supplier_accounts.supp_id')
        ->get();
        
        $output='
        <table class="table-sm  table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Supplier</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Address</strong></th>
                    <th class="text-left" style="border: 2px solid black;  width:150px;"><strong>Contact</strong></th>
                    <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
                </tr>
            </thead>
        <tbody>';
        if($allsupplierpayables->count()>0)
        {
            foreach($allsupplierpayables as $key=> $list)
            {  
                $sumbalance = DB::table('supplier_accounts')
                ->where('supplier_accounts.supp_id','=',$list->supp_id)
                ->sum('balance');
                $sr=$key+1;
                $total_balance+=$list->Balance;
                if ($sumbalance > 0)
                {
                $output .='
                <tr>
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->supp_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->address.'</td>
                    <td class="text-left" style="border: 2px solid black;  width:150px;">'.$list->contact.'</td>
                    <td class="text-right" style="border: 2px solid black;">'.$list->Balance.'</td>
                </tr>';
            }
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '<div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Payables :</td>
                            <td class="text-right pl-4">'.$total_balance.'</td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$allsupplierpayables->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Supplier Payables',
            'rpt_footer'=>$footer_data,
        ]);
        
    }

    // single supplier payables
    public function singlesupplierpayable(Request $request)
    {
        $total_balance=0;
        $supplier = $request->supp_id;
        $supplier_payable = DB::table('supplier_accounts')
            ->select('suppliers.supp_name', DB::raw("SUM(supplier_accounts.balance) as Balance") , DB::raw("SUM(supplier_accounts.total_bill_amount) as total_bill_amount"),DB::raw("SUM(supplier_accounts.paid_amount) as paid_amount"))
            ->join('suppliers','suppliers.id','=','supplier_accounts.supp_id')
            ->where('supplier_accounts.supp_id','=',$supplier)
            ->where('supplier_accounts.balance','>',0)
            ->groupBy('suppliers.supp_name','supplier_accounts.supp_id')
            ->get();
            $sumbalance = DB::table('supplier_accounts')
                ->where('supplier_accounts.supp_id','=',$supplier)
                ->sum('balance');
                if ($sumbalance > 0)
                {
       $output='
       <table class="table-sm  table-condensed w-100" style="color: black;border: 2px solid black;">
           <thead>
               <tr>
                   <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                   <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                   <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                   <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
               </tr>
           </thead>
       <tbody>';
       if($supplier_payable->count()>0)
       {
           foreach($supplier_payable as $key=> $list)
           {  
               
               $sr=$key+1;
               $total_balance+=$list->Balance;
               $output .='
               <tr>
                   <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                   <td class="text-left" style="border: 2px solid black;">'.$list->total_bill_amount.'</td>
                   <td class="text-left" style="border: 2px solid black;">'.$list->paid_amount.'</td>
                   <td class="text-right" style="border: 2px solid black;">'.$list->Balance.'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
     }
     else
     {
         $output .='<center><h5 colspan="10" class="text-center" style="font-size:18px;">No payable is found.</h5></center>';  
     }
       $output .='</tbody></table>';
       $footer_data=
       '<div class="d-flex">
           <div class="col-sm-12 text-left">
               <table class"table-sm table-condensed">
                   <tbody>
                       <tr style="color: black;">
                           <td>Total Payabels :</td>
                           <td class="text-right pl-4">'.$total_balance.'</td>
                       </tr>
                       
                   </tbody>
               </table>
           </div>
       </div>';
       $total=$supplier_payable->count();
       return response()->json([
           'output'=>$output,
           'total'=>$total,
           'rpt_name'=>'Supplier Payables',
           'rpt_footer'=>$footer_data,
       ]);
    }

    public function customerbalance()
    {
        $cust=DB::table('customers')
        ->leftjoin('areas','areas.id','=','tbl_candidates.area_id')
        ->where('tbl_candidates.status','=','Y')
        ->select('tbl_candidates.*','areas.area')
        ->get();
        $areas = Area::where('area_status','Y')->get();
        return view('reports.customerbalance',compact('cust','areas'));
    }   

    // all customer balances
    public function fetchbalances(Request $request)
    {
        $total_balance=0;
       
            $allcustomerbalance = DB::table('tbl_customer_accounts')
            ->select('tbl_candidates.cand_name', 'tbl_candidates.cand_address', 'tbl_candidates.cand_mobile', 'tbl_candidates.cand_bform', DB::raw("SUM(tbl_customer_accounts.custac_balance) as Balance"))
            ->join('tbl_candidates','tbl_candidates.id','=','tbl_customer_accounts.custac_cust_id')
            ->groupBy('tbl_candidates.cand_name')
            ->get();
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Student</strong></th>
                    <th class="text-left" style="border: 2px solid black; width:160px;"><strong>Contact</strong></th>
                    <th class="text-left" style="border: 2px solid black; width:160px;"><strong>CNIC</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Address</strong></th>
                    <th class="text-right" style="border: 2px solid black; width:110px;"><strong>Balance</strong></th>
                </tr>
            </thead>
        <tbody>';
        if($allcustomerbalance->count()>0)
        {
            foreach($allcustomerbalance as $key=> $list)
            {  
                
                $sr=$key+1;
                $total_balance+=$list->Balance;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cand_name.'</td>
                    <td class="text-left" style="border: 2px solid black; width:160px;">'.$list->cand_mobile.'</td>
                    <td class="text-left" style="border: 2px solid black; width:160px;">'.$list->cand_bform.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cand_address.'</td>
                    <td class="text-right" style="border: 2px solid black width:110px;">'.$list->Balance.'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '<div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td><strong>Total Balance :</strong></td>
                            <td class="text-right pl-4"><strong>'.$total_balance.'</strong></td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$allcustomerbalance->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Student Balance',
            'rpt_footer'=>$footer_data,
        ]);
    }

    // all customer balances
    public function fetchcustbalances(Request $request)
    {
        $total_balance=0;
        $customer = $request->cust_id;
        /* $customer_receiveable = DB::table('tbl_customer_accounts')
        ->where('cust_id','=',$customer)
        ->get(); */
        $customer_receiveable = DB::table('tbl_customer_accounts')
            ->select('tbl_candidates.cand_name', 'tbl_candidates.cand_bform', DB::raw("SUM(tbl_customer_accounts.custac_balance) as Balance") ,DB::raw("SUM(tbl_customer_accounts.custac_paid_amount) as paid_amount"),DB::raw("SUM(tbl_customer_accounts.custac_total_bill_amount) as total_bill_amount"))
            ->join('tbl_candidates','tbl_candidates.id','=','tbl_customer_accounts.custac_cust_id')
            ->where('custac_cust_id','=',$customer)
            ->groupBy('tbl_candidates.cand_name')
            ->get();
       $output='
       <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
           <thead>
               <tr>
                   <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                   <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                   <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                   <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
               </tr>
           </thead>
       <tbody>';
       if($customer_receiveable->count()>0)
       {
           foreach($customer_receiveable as $key=> $list)
           {  
               
               $sr=$key+1;
               $total_balance+=$list->Balance;
               $output .='
               <tr style="color: black; border: 2px solid black;">
                   <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                   <td class="text-left" style="border: 2px solid black;">'.$list->total_bill_amount.'</td>
                   <td class="text-left" style="border: 2px solid black;">'.$list->paid_amount.'</td>
                   <td class="text-right" style="border: 2px solid black;">'.$list->Balance.'</td>
                </tr>';
           }
       }else{
           $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
       }
       $output .='</tbody></table>';
       $footer_data=
       '<div class="d-flex">
           <div class="col-sm-12 text-left">
               <table class"table-sm table-condensed">
                   <tbody>
                       <tr style="color: black;">
                           <td><strong>Total Balance :</strong></td>
                           <td class="text-right pl-4"><strong>'.$total_balance.'</strong></td>
                       </tr>
                   </tbody>
               </table>
           </div>
       </div>';
       $total=$customer_receiveable->count();
       return response()->json([
           'output'=>$output,
           'rpt_name'=>'Student Balance',
       ]);
    }
    public function cashregister(Request $request)
    {
        $mytime='';
        $mytime1='';
        $users = User::get();
        $mytime = Carbon::now()->format('Y-m-d');
        $from = $request->input('d1');
        $to = $request->input('d2');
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
        return view('reports.cashregister',compact('mytime','mytime1','users'));
    }
    public function fetchcashregister(Request $request)
    {
        $cash_register='';
        $from = $request->from;
        $to = $request->to;
        $user = $request->user;
        if ($user=='')
        {
            $cash_register = DB::table('cash_registers')
            ->whereDate('cash_registers.closing_date', '>=', $from)
            ->whereDate('cash_registers.closing_date', '<=', $to)
            ->join('users','users.id','=','cash_registers.user_id')
            ->select('cash_registers.*','users.name')
            ->get();   
        }
        else
        {
            $cash_register = DB::table('cash_registers')
            ->whereDate('cash_registers.closing_date', '>=', $from)
            ->whereDate('cash_registers.closing_date', '<=', $to)
            ->where('cash_registers.user_id',$user)
            ->join('users','users.id','=','cash_registers.user_id')
            ->select('cash_registers.*','users.name')
            ->get();   
        }
        $output='';
        if($cash_register->count()>0)
        {
            $output .='<table id="example" class="display table container1" style="color: black;border: 2px solid black;">
            <thead style="padding: 4px;">
                <tr style="padding: 4px;">
                    <th style="font-size:14px;padding: 4px;">User Name</th>
                    <th style="font-size:14px;padding: 4px">Opening Date</th>
                    <th style="font-size:14px;padding: 4px;">Cash In Hand</th>
                    <th style="font-size:14px;padding: 4px;">Total Sale</th>
                    <th style="font-size:14px;padding: 4px;">Total Return</th>
                    <th style="font-size:14px;padding: 4px;">Closing Amount</th>
                    <th style="font-size:14px;padding: 4px; style="width:150">Closing Date</th>
                </tr>
            </thead>
          <tbody style="padding: 1px;">';
          foreach($cash_register as $key=> $list)
          {  
            $sr=$key+1;
              $output .='<tr style="padding: 1px;">
              <td style="padding: 1px;">'.$list->name.'</td>
              <td style="padding: 1px;">'.date('d-m-Y', strtotime($list->opening_date)).'</td>
              <td style="padding: 1px;">'.$list->cash_in_hand.'</td>
              <td style="padding: 1px;">'.$list->total_sale.'</td>
              <td style="padding: 1px;">'.$list->total_return.'</td>
              <td style="padding: 1px;">'.$list->closing_amount.'</td>
              <td style="padding: 1px; style="width:150">'.date('d-m-Y', strtotime($list->closing_date)).'</td>
              </tr>'
              ;  
          }
          $output .='</tbody></table>';
          
          echo $output;
        }
        else 
        {
	      echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
	    }
    }
    public function expensereport(Request $request)
    {
        $cat = TblExpenseCategory::where('expcat_status','=','Y')->get();
        return view('reports.expensereport',compact('cat'));
    }
    
    // all expense load
    public function fetchexpense(Request $request)
    {
        $total_amount=0;
        $from = $request->from;
        $to = $request->to;
        $expense = DB::table('tbl_expenses')
        ->whereDate('tbl_expenses.exp_date', '>=', $from)
        ->whereDate('tbl_expenses.exp_date', '<=', $to)
        ->join('tbl_expense_categories','tbl_expense_categories.id','=','tbl_expenses.exp_expcat_id')
        ->select('tbl_expenses.*','tbl_expense_categories.expcat_name')
        ->where('exp_status','=','Y')
        ->get();   
       
        $output='
        <table class="table-sm  table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;  width:150px;"><strong>Date</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Category</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Added By</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Note</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Amount</strong></th> 
                </tr>
            </thead>
        <tbody>';

        if($expense->count()>0)
        {
            foreach($expense as $key=> $list)
            {  
                $sr=$key+1;
                $total_amount+=$list->exp_amount;
                $output .='
                <tr>
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;  width:150px;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->expcat_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->exp_addedby.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->exp_desc.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->exp_amount.'</td>
                </tr>';
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Expense Amount :</td>
                            <td class="text-right pl-4">'.$total_amount.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$expense->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Expense List',
            'rpt_footer'=>$footer_data,
        ]);       
    }
    //all cat expences load
    public function fetchcatexpense(Request $request)
    {
        $total_amount=0;
        $from = $request->from;
        $to = $request->to;
        $cat = $request->cat_id;
        $expense = DB::table('tbl_expenses')
        ->whereDate('tbl_expenses.exp_date', '>=', $from)
        ->whereDate('tbl_expenses.exp_date', '<=', $to)
        ->where('tbl_expenses.exp_expcat_id','=',$cat)
        ->where('exp_status','=','Y')
        ->get();   
        $output='
        <table class="table-sm  table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;  width:150px;"><strong>Date</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Added By</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Note</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Amount</strong></th> 
                </tr>
            </thead>
        <tbody>';

        if($expense->count()>0)
        {
            foreach($expense as $key=> $list)
            {  
                $sr=$key+1;
                $total_amount+=$list->exp_amount;
                $output .='
                <tr>
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;  width:150px;">'.Carbon::parse($list->created_at)->format('d-M-Y').'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->exp_addedby.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->exp_desc.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->exp_amount.'</td>
                </tr>';
            }
        }else{
            $output .='<tr style="color: black;"><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '
        <div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Expense Amount :</td>
                            <td class="text-right pl-4">'.$total_amount.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$expense->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Expense List',
            'rpt_footer'=>$footer_data,
        ]);
    }
    public function fetchalltradelist(){
        $Tcost=0;
        $tqty=0;
        $detail=DB::table('tradings')
        ->join('suppliers','suppliers.id','=','tradings.supplier_id')
        ->join('customers','tbl_candidates.id','=','tradings.customer_id')
        ->select('tradings.*','suppliers.supp_name','tbl_candidates.cand_name')
        ->get();
        $output='    
        <div class="table-responsive mb-4">
            <table class="display table-sm table-condensed" style="color: black;border: 2px solid black;">
                <thead>
                    <tr >
                        <th>Sr.#</th>
                        <th>Invoive#</th>
                        <th class="text-left">Supplier</th>
                        <th class="text-left">Customer</th>
                        <th class="text-left">Reference</th>
                        <th class="text-left style="width:150"">Date</th>    
                        <th class="text-left">Total Cost</th>    
                        <th class="text-left">Total Sale</th>    
                        <th class="text-left">Profit</th>    
                        <th class="text-left">Trade Total</th> 
                    </tr>
                </thead>
                <tbody>';
                if($detail->count()>0)
                {
                foreach($detail as $key=>$details)
                {
                    $output.='
                    <tr>
                        <td>'.($key+1).'</td>
                        <td>'.$details->invoice_no.'</td>
                        <td>'.$details->supp_name.'</td>
                        <td class="text-left">'.$details->cust_name.'</td>
                        <td class="text-left">'.$details->ref_no.'</td>
                        <td class="text-left style="width:150">'.date('d-m-Y', strtotime($details->date)).'</td>
                        <td class="text-left">'.$details->total_cost.'</td>   
                        <td class="text-left">'.$details->total_sale.'</td>   
                        <td class="text-left">'.$details->profit.'</td>   
                        <td class="text-left">'.$details->payable.'</td>   
                    </tr>';
                }
            }else{
                $output .='<tr style="color: black;"><center>No record present against your search</center></tr>';  
            }
            $output .='</tbody></table>';
            $total=$detail->count();
            return response()->json([
                'output'=>$output,
                'detail'=>$detail,
                'total'=>$total,
                'rpt_name'=>'Trade List'
            ]);
    }

    public function orderreports(request $request){
        $mytime=Carbon::now()->format('Y-m-d');
        // $products=Product::select('id','product_name')
        // ->where('product_status','=','Y')->get();
        return view('orderreports.allorder',compact('mytime'));
    }

    public function getOrderList(request $request){
        $date=Carbon::now()->format('Y-m-d');
        $from = $request->from;
        $to = $request->to;
        if(Auth::user()->role=='Admin'){
            if($from != "" && $to != ""){

                $orderreport=DB::table('tbl_order_completes')
                ->join('customers','tbl_candidates.id','=','tbl_order_completes.customer_id')
                ->join('areas','areas.id','=','tbl_order_completes.area_id')
                ->whereDate('tbl_order_completes.date', '>=', $from)
                ->whereDate('tbl_order_completes.date', '<=', $to)
                ->select('tbl_order_completes.*','tbl_candidates.cand_name','areas.area')
                ->get();
         
            }else{
                $orderreport=DB::table('tbl_order_completes')
                ->join('customers','tbl_candidates.id','=','tbl_order_completes.customer_id')
                ->join('areas','areas.id','=','tbl_order_completes.area_id')
                ->where('date','=',$date)
                ->select('tbl_order_completes.*','tbl_candidates.cand_name','areas.area')
                ->get();
            }

        }else{

        
  
        if($from != "" && $to != ""){

            $orderreport=DB::table('tbl_order_completes')
            ->join('customers','tbl_candidates.id','=','tbl_order_completes.customer_id')
            ->join('areas','areas.id','=','tbl_order_completes.area_id')
            ->where('tbl_order_completes.user_id','=',Auth::user()->id)
            ->whereDate('tbl_order_completes.date', '>=', $from)
            ->whereDate('tbl_order_completes.date', '<=', $to)
            ->select('tbl_order_completes.*','tbl_candidates.cand_name','areas.area')
            ->get();
     
        }else{
            $orderreport=DB::table('tbl_order_completes')
            ->join('customers','tbl_candidates.id','=','tbl_order_completes.customer_id')
            ->join('areas','areas.id','=','tbl_order_completes.area_id')
            ->where('tbl_order_completes.user_id','=',Auth::user()->id)
            ->where('date','=',$date)
            ->select('tbl_order_completes.*','tbl_candidates.cand_name','areas.area')
            ->get();
        }
    }
  
        $output='
        <table class="table-sm  table-condensed w-100" style="color: black;border: 2px solid black;">';
        if($orderreport->count()>0)
        {
            foreach($orderreport as $key=> $list)
            {  
               
                $output.=' 
                <thead>
                <tr style="background-color:darkgray ;style="border: 2px solid black;">
                    <th class="text-left" style="border: 2px solid black;"><strong>Invoice # :&nbsp;&nbsp;'.$list->invoice_no.'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Date :&nbsp;&nbsp;'.Carbon::parse($list->created_at)->format('d-M-Y').'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Customer :&nbsp;&nbsp;'.$list->cust_name.'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Area :&nbsp;&nbsp;'.$list->area.'</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong></strong></th>
                </tr>
            </thead>
            <tbody>
            <tr style="background-color:lightgray;color:black">
                <td class="text-left" style="border: 2px solid black;"><b>Sr#</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Product</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Qty</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Unit Price</b></td>
                <td class="text-left" style="border: 2px solid black;"><b>Sub Total</b></td>
            </tr>';
            if(Auth::user()->role=='Admin'){
                if($from != "" && $to != ""){
                    $orderdetails= DB::table('tbl_orderdetails')
                    ->join('tbl_order_completes','tbl_order_completes.invoice_no','=','tbl_orderdetails.invoice_no')
                    ->join('products','products.id','=','tbl_orderdetails.product_id')
                    ->whereDate('tbl_order_completes.date', '>=', $from)
                    ->whereDate('tbl_order_completes.date', '<=', $to)
                    ->where('tbl_orderdetails.invoice_no','=',$list->invoice_no)
                    ->select('tbl_orderdetails.*','.products.product_name')
                    ->get();
                }
                else{
                    $orderdetails= DB::table('tbl_orderdetails')
                    ->join('tbl_order_completes','tbl_order_completes.invoice_no','=','tbl_orderdetails.invoice_no')
                    ->join('products','products.id','=','tbl_orderdetails.product_id')
                    ->where('tbl_order_completes.date','=',$date)
                    ->where('tbl_orderdetails.invoice_no','=',$list->invoice_no)
                    ->select('tbl_orderdetails.*','.products.product_name')
                    ->get();
                }
            }
            else{

        
            if($from != "" && $to != ""){
                $orderdetails= DB::table('tbl_orderdetails')
                ->join('tbl_order_completes','tbl_order_completes.invoice_no','=','tbl_orderdetails.invoice_no')
                ->join('products','products.id','=','tbl_orderdetails.product_id')
                ->where('tbl_orderdetails.user_id','=',Auth::user()->id)
                ->whereDate('tbl_order_completes.date', '>=', $from)
                ->whereDate('tbl_order_completes.date', '<=', $to)
                ->where('tbl_orderdetails.invoice_no','=',$list->invoice_no)
                ->select('tbl_orderdetails.*','.products.product_name')
                ->get();
            }
            else{
                $orderdetails= DB::table('tbl_orderdetails')
                ->join('tbl_order_completes','tbl_order_completes.invoice_no','=','tbl_orderdetails.invoice_no')
                ->join('products','products.id','=','tbl_orderdetails.product_id')
                ->where('tbl_orderdetails.user_id','=',Auth::user()->id)
                ->where('tbl_order_completes.date','=',$date)
                ->where('tbl_orderdetails.invoice_no','=',$list->invoice_no)
                ->select('tbl_orderdetails.*','.products.product_name')
                ->get();
            }
        }
                foreach($orderdetails as $key=>$delist)
                {
                   $output.='
                    <tr style="border: 2px solid black;">
                        <td class="text-left" style="border: 2px solid black;">'.($key+1).'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->product_name.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->qty.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->total_price.'</td>
                        <td class="text-left" style="border: 2px solid black;">'.$delist->sub_total.'</td>
                    </tr>';
                }
            
            }
            
            }else{
                $output .='<tr style="color: black;"><center>No record present against your search</center></tr>';  
            }
            $output .='</tbody></table>';
            $total=$orderreport->count();
            return response()->json([
                'output'=>$output,
                'rpt_name'=>'Booked Order Report',
                'total'=>$total,
                
            ]);
    }
    public function fetchcapital(Request $request)
    {
        $business_capital = 0;
        $supplierpayable = 0;
        $supplierreceivable = 0;
        $customerpayable = 0;
        $customerreceiveable = 0;
        $cashinhand = 0;
        $qty = Product::where('product_status','=','Y')->select('qty')->sum('qty');
        $fprice = Product::where('product_status','=','Y')->select('fretailprice')->sum('fretailprice');
        $stockvalue = $fprice * $qty;
        $cashregister = CashRegister::select('cash_in_hand')
        ->where('status','=',"open")
        ->where('user_id',Auth::user()->id)
        ->get();
        foreach ($cashregister as $list)
        {
            $cashinhand = $list->cash_in_hand;
        }
        $customerreceiveable = DB::table('tbl_customer_accounts')
        ->where('tbl_customer_accounts.balance','>',0)->sum('tbl_customer_accounts.balance');
        $customerpayable = DB::table('tbl_customer_accounts')
        ->where('tbl_customer_accounts.balance','<',0)->sum('tbl_customer_accounts.balance');
        $supplierreceivable = DB::table('supplier_accounts')
        ->where('supplier_accounts.balance','<',0)->sum('supplier_accounts.balance');
        $supplierpayable = DB::table('supplier_accounts')
        ->where('supplier_accounts.balance','>',0)->sum('supplier_accounts.balance');
        $business_capital = $stockvalue + $cashinhand + $customerreceiveable + $customerpayable + $supplierreceivable + $supplierpayable;
        $output ='<center><table id="" class="display table-sm  container1" style="color: black;">
        <tr style="padding: 4px;">
            <th style="font-size:14px;padding: 4px;">Current Stock Value</th>
            <td style="font-size:14px;padding: 4px">'.$stockvalue.'</td>
        </tr>
        <tr style="padding: 4px;">
            <th style="font-size:14px;padding: 4px;">Cash in Hand</th>
            <td style="font-size:14px;padding: 4px">'.$cashinhand.'</td>
        </tr>
        <tr style="padding: 4px;">
            <th style="font-size:14px;padding: 4px;">All Customer Receivables</th>
            <td style="font-size:14px;padding: 4px">'.$customerreceiveable.'</td>
        </tr>
        <tr style="padding: 4px;">
            <th style="font-size:14px;padding: 4px;">All Customer Payables</th>
            <td style="font-size:14px;padding: 4px">'.$customerpayable.'</td>
        </tr>
        <tr style="padding: 4px;">
            <th style="font-size:14px;padding: 4px;">All Suppliers Receivables</th>
            <td style="font-size:14px;padding: 4px">'.$supplierreceivable.'</td>
        </tr>
        <tr style="padding: 4px;">
            <th style="font-size:14px;padding: 4px;">All Suppliers Payables</th>
            <td style="font-size:14px;padding: 4px">'.$supplierpayable.'</td>
        </tr>
        </table>';
    $output .='<br>
    <h3 style="color: black;"><b>Business Capital</b>&nbsp;&nbsp;&nbsp; <span>'.$business_capital.'</span></h3></center>
    ';
    echo $output;
    }
    public function dailybook(request $request){
        $mytime=Carbon::now()->format('Y-m-d');
        return view('reports.dailybook',compact('mytime'));
    }
    public function daybookdetail(request $request)
    {
        $cash_rec = 0;
        $exp = 0;
        $salary = 0;
        $sale = 0;
        $sale_return = 0;
        $purchase = 0;
        $purchase_return = 0;
        $date = $request->date;
        $sale = Sale::where('status','=','Complete')->whereDate('sale_date', '=', $date)->select('total_amount')->sum('total_amount');
        $sale_return = SaleReturn::where('status','=','Completed')->whereDate('created_at', '=', $date)->select('return_amount')->sum('return_amount');
        $purchase = Purchase::where('status','=','Completed')->whereDate('purchase_date', '=', $date)->select('order_total')->sum('order_total');
        $purchase_return = PurchaseReturn::where('status','=','Completed')->whereDate('created_at', '=', $date)->select('return_amount')->sum('return_amount');
        $exp = Expense::where('exp_status','=','Y')->whereDate('exp_date', '=', $date)->select('exp_amount')->sum('exp_amount');
        $customerreceiveable = DB::table('tbl_customer_accounts')
        ->where('tbl_customer_accounts.balance','>',0)->whereDate('cust_acc_date', '=', $date)->sum('tbl_customer_accounts.balance');
        $customerpayable = DB::table('tbl_customer_accounts')
        ->where('tbl_customer_accounts.balance','<',0)->whereDate('cust_acc_date', '=', $date)->sum('tbl_customer_accounts.balance');
        $supplierreceivable = DB::table('supplier_accounts')
        ->where('supplier_accounts.balance','<',0)->whereDate('supp_acc_date', '=', $date)->sum('supplier_accounts.balance');
        $supplierpayable = DB::table('supplier_accounts')
        ->where('supplier_accounts.balance','>',0)->whereDate('supp_acc_date', '=', $date)->sum('supplier_accounts.balance');
        $income = $sale + $purchase_return + $customerreceiveable + $supplierpayable;
        $expense = $purchase + $sale_return + $exp + $supplierreceivable + $customerpayable;
        $output = '<center>';

    // First Portion
    $output .= '<div style="display: inline-block; vertical-align: top;">';
    $output .= '<table id="" class="display table-sm container1" style="color: black;">';
    $output .= '<tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;">Sales</th>
                    <td style="font-size:16px;padding: 4px">'.$sale.'</td>
                </tr>
                <tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;">Purchase Return</th>
                    <td style="font-size:16px;padding: 4px">'.$purchase_return.'</td>
                </tr>
                <tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;">All Customer Receivables</th>
                    <td style="font-size:16px;padding: 4px">'.$customerreceiveable.'</td>
                </tr>
                <tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;">All Supplier Payables</th>
                    <td style="font-size:16px;padding: 4px">'.$supplierpayable.'</td>
                </tr>
                <tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;"></th>
                    <td style="font-size:16px;padding: 4px"></td>
                </tr>';
    $output .= '</table>';
    $output .= '<br><br><h3 style="color: black; padding: 4px;"><b>Income</b>&nbsp;&nbsp;&nbsp; <span>'.$income.'</span></h3>';
    $output .= '</div>';

    // Vertical Line
    $output .= '<div style="display: inline-block; border-left: 2px solid black; height: 200px; margin: 0 20px;"></div>';

    // Second Portion
    $output .= '<div style="display: inline-block; vertical-align: top;">';
    $output .= '<table id="" class="display table-sm container1" style="color: black;">';
    $output .= '<tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;">Purchase</th>
                    <td style="font-size:16px;padding: 4px">'.$purchase.'</td>
                </tr>
                <tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;">Sale Return</th>
                    <td style="font-size:16px;padding: 4px">'.$sale_return.'</td>
                </tr>
                <tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;">Daily Expense</th>
                    <td style="font-size:16px;padding: 4px">'.$exp.'</td>
                </tr>
                <tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;">All Customer Payables</th>
                    <td style="font-size:16px;padding: 4px">'.$customerpayable.'</td>
                </tr>
                <tr style="padding: 4px;">
                    <th style="font-size:16px;padding: 4px;">All Supplier Receivables</th>
                    <td style="font-size:16px;padding: 4px">'.$supplierreceivable.'</td>
                </tr>';
    $output .= '</table>';
    $output .= '<br><h3 style="color: black; padding: 4px;"><b>Expense</b>&nbsp;&nbsp;&nbsp; <span>'.$expense.'</span></h3>';
    $output .= '</div>';

    $output .= '</center>';

    return response()->json([
        'output' => $output,
    ]);
}
    public function allcustreports()
    {
        $cust=DB::table('tbl_candidates')
            ->where('tbl_candidates.cand_status','=','Y')
            ->select('tbl_candidates.*')
            ->get();
        return view('reports.allcustreports',compact('cust'));
    }
    public function transporteraccountreport(Request $request)
    {
        $transporter=TblTransporter::select('id','trans_name','cnic')->where('status','=','Y')->get();
        return view('accountreports.transporteraccountreport',compact('transporter'));
    }
// fetch transporter account
    public function fetchtransporteraccount(Request $request)
    {
        $total_bill_amount=0;
        $total_paid_amount=0;
        $total_balance=0;
        $account = DB::table('tbl_transporter_accounts')
        ->select('tbl_transporters.trans_name', DB::raw("SUM(tbl_transporter_accounts.total_bill_amount) as total_bill_amount"), DB::raw("SUM(tbl_transporter_accounts.paid_amount) as paid_amount"), DB::raw("SUM(tbl_transporter_accounts.balance) as balance"))
        ->join('tbl_transporters','tbl_transporters.id','=','tbl_transporter_accounts.trans_id')
        ->groupBy('tbl_transporters.trans_name')
        ->get(); 

        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Transporter</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Paid Amount</strong></th>
                    <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th> 
                </tr>
            </thead>
        <tbody>';

        if($account->count()>0)
        {
            foreach($account as $key=> $list)
            {  
                $sr=$key+1;
                $total_bill_amount+=$list->total_bill_amount;
                $total_paid_amount+=$list->paid_amount;
                $total_balance+=$list->balance;
                $output .='
                <tr style="border: 2px solid black;"">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->trans_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->total_bill_amount.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->paid_amount.'</td>
                    <td class="text-right" style="border: 2px solid black;">'.$list->balance.'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
        }
        $output .='</tbody></table>';
        $footer_data=
        '<div class="d-flex">
            <div class="col-sm-12">
                <table class"table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Payables :</td>
                            <td class="text-right pl-4">'.$total_bill_amount.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Paid :</td>
                            <td class="text-right pl-4">'.$total_paid_amount.'</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Net Payables :</td>
                            <td class="text-right pl-4">'.$total_balance.'</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';
        $total=$account->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Transporter Account',
            'rpt_footer'=>$footer_data,
        ]);
    }
    public function fetchsingletransporteraccount(Request $request)
    {
        $output = '';
        $total_bill_amount = 0;
        $total_paid_amount = 0;
        $total_balance = 0;
        $chq_total = 0;
        $pre_balance = 0;
        // single customer
        $account = TblTransporterAccount::where('trans_id', '=', $request->transporter_id)
            ->wheredate('created_at', '>=', $request->from)
            ->wheredate('created_at', '<=', $request->to)
            ->get();
        $balance = 0;

        $output .= '<table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">';

        if ($account->count() > 0) {
            foreach ($account as $key => $list) 
            {
                $sr = $key + 1;
                $invoice_no=$list->trans_invoice_no;
                $total_bill_amount += $list->total_bill_amount;
                $total_paid_amount += $list->paid_amount;
                $total_balance += $list->balance;
                $substring = substr($invoice_no, 0, 2);
                $cust_acc = TblTransporterAccount::where('trans_id', '=', $list->transporter_id)
                    ->where('id', '<', $list->id)
                    ->sum('balance');
                if ($cust_acc) {
                    $pre_balance = $cust_acc;
                }

                $output .= '<thead>
                    <tr style="background-color:gray;color:black; border: 2px solid black;">
                        <th class="text-left" style="border: 2px solid black;"><strong>Invoice #</strong></th>
                        <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                        <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                        <th class="text-left" style="border: 2px solid black;"><strong>Date</strong></th>
                        <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border: 2px solid black;">
                        <td class="text-left" style="border: 2px solid black;">' . $list->trans_invoice_no . '</td>
                        <td class="text-left" style="border: 2px solid black;">' . $list->total_bill_amount . '</td>
                        <td class="text-left" style="border: 2px solid black;">' . $list->paid_amount . '</td>
                        <td class="text-left" style="border: 2px solid black;">' . Carbon::parse($list->created_at)->format('d-M-Y') . '</td>
                        <td class="text-right" style="border: 2px solid black;">' . $list->balance . '</td>
                    </tr>';
            }
        } else {
            $output .= '<tr><td colspan="10" class="text-center">No record present in database.</td></tr>';
        }

        $output .= '</tbody></table>';
        $footer_data =
            '<div class="d-flex">
                <div class="col-sm-12 text-left">
                    <table class="table-sm table-condensed">
                        <tbody>
                            <tr style="color: black;">
                                <td>Total Payables :</td>
                                <td class="text-right pl-4">' . $total_bill_amount . '</td>
                            </tr>
                            <tr style="color: black;">
                                <td>Total Paid :</td>
                                <td class="text-right pl-4">' . $total_paid_amount . '</td>
                            </tr>
                            <tr style="color: black;">
                                <td>Net Payables :</td>
                                <td class="text-right pl-4">' . $total_balance . '</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>';

        $total = $account->count();

        return response()->json([
            'output' => $output,
            'total' => $total,
            'rpt_name' => 'Transporter Account',
            'rpt_footer' => $footer_data,
        ]);
    }
// fetch labour account
public function labouraccountreport(Request $request)
{
    $labour=TblLabour::select('id','labour_name','cnic')->where('status','=','Y')->get();
    return view('accountreports.labouraccountreport',compact('labour'));
}
// fetch supplier account
public function fetchlabouraccount(Request $request)
{
    $total_bill_amount=0;
    $total_paid_amount=0;
    $total_balance=0;
    $account = DB::table('tbl_labour_accounts')
    ->select('tbl_labours.labour_name', DB::raw("SUM(tbl_labour_accounts.total_bill_amount) as total_bill_amount"), DB::raw("SUM(tbl_labour_accounts.paid_amount) as paid_amount"), DB::raw("SUM(tbl_labour_accounts.balance) as balance"))
    ->join('tbl_labours','tbl_labours.id','=','tbl_labour_accounts.labour_id')
    ->groupBy('tbl_labours.labour_name')
    ->get(); 

    $output='
    <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
        <thead>
            <tr>
                <th class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></th>
                <th class="text-left" style="border: 2px solid black;"><strong>Labour</strong></th>
                <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                <th class="text-left" style="border: 2px solid black;"><strong>Total Paid Amount</strong></th>
                <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th> 
            </tr>
        </thead>
    <tbody>';

    if($account->count()>0)
    {
        foreach($account as $key=> $list)
        {  
            $sr=$key+1;
            $total_bill_amount+=$list->total_bill_amount;
            $total_paid_amount+=$list->paid_amount;
            $total_balance+=$list->balance;
            $output .='
            <tr style="border: 2px solid black;"">
                <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                <td class="text-left" style="border: 2px solid black;">'.$list->labour_name.'</td>
                <td class="text-left" style="border: 2px solid black;">'.$list->total_bill_amount.'</td>
                <td class="text-left" style="border: 2px solid black;">'.$list->paid_amount.'</td>
                <td class="text-right" style="border: 2px solid black;">'.$list->balance.'</td>
            </tr>';
        }
    }else{
        $output .='<tr><td colspan="10" class="text-center">No record present  in database.</td></tr>';  
    }
    $output .='</tbody></table>';
    $footer_data=
    '<div class="d-flex">
        <div class="col-sm-12">
            <table class"table-sm table-condensed">
                <tbody>
                    <tr style="color: black;">
                        <td>Total Payables :</td>
                        <td class="text-right pl-4">'.$total_bill_amount.'</td>
                    </tr>
                    <tr style="color: black;">
                        <td>Total Paid :</td>
                        <td class="text-right pl-4">'.$total_paid_amount.'</td>
                    </tr>
                    <tr style="color: black;">
                        <td>Net Payables :</td>
                        <td class="text-right pl-4">'.$total_balance.'</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>';
    $total=$account->count();
    return response()->json([
        'output'=>$output,
        'total'=>$total,
        'rpt_name'=>'Labour Account',
        'rpt_footer'=>$footer_data,
    ]);
}
public function fetchsinglelabouraccount(Request $request)
{
    $output = '';
    $total_bill_amount = 0;
    $total_paid_amount = 0;
    $total_balance = 0;
    $chq_total = 0;
    $pre_balance = 0;
    // single customer
    $account = TblLabourAccount::where('labour_id', '=', $request->labour_id)
        ->wheredate('created_at', '>=', $request->from)
        ->wheredate('created_at', '<=', $request->to)
        ->get();
    $balance = 0;

    $output .= '<table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">';

    if ($account->count() > 0) {
        foreach ($account as $key => $list) 
        {
            $sr = $key + 1;
            $invoice_no=$list->labour_invoice_no;
            $total_bill_amount += $list->total_bill_amount;
            $total_paid_amount += $list->paid_amount;
            $total_balance += $list->balance;
            $substring = substr($invoice_no, 0, 2);
            $cust_acc = TblLabourAccount::where('labour_id', '=', $list->labour_id)
                ->where('id', '<', $list->id)
                ->sum('balance');
            if ($cust_acc) {
                $pre_balance = $cust_acc;
            }

            $output .= '<thead>
                <tr style="background-color:gray;color:black; border: 2px solid black;">
                    <th class="text-left" style="border: 2px solid black;"><strong>Invoice #</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Total Bill Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Paid Amount</strong></th>
                    <th class="text-left" style="border: 2px solid black;"><strong>Date</strong></th>
                    <th class="text-right" style="border: 2px solid black;"><strong>Balance</strong></th>
                </tr>
            </thead>
            <tbody>
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">' . $list->trans_invoice_no . '</td>
                    <td class="text-left" style="border: 2px solid black;">' . $list->total_bill_amount . '</td>
                    <td class="text-left" style="border: 2px solid black;">' . $list->paid_amount . '</td>
                    <td class="text-left" style="border: 2px solid black;">' . Carbon::parse($list->created_at)->format('d-M-Y') . '</td>
                    <td class="text-right" style="border: 2px solid black;">' . $list->balance . '</td>
                </tr>';
        }
    } else {
        $output .= '<tr><td colspan="10" class="text-center">No record present in database.</td></tr>';
    }

    $output .= '</tbody></table>';
    $footer_data =
        '<div class="d-flex">
            <div class="col-sm-12 text-left">
                <table class="table-sm table-condensed">
                    <tbody>
                        <tr style="color: black;">
                            <td>Total Payables :</td>
                            <td class="text-right pl-4">' . $total_bill_amount . '</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Total Paid :</td>
                            <td class="text-right pl-4">' . $total_paid_amount . '</td>
                        </tr>
                        <tr style="color: black;">
                            <td>Net Payables :</td>
                            <td class="text-right pl-4">' . $total_balance . '</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';

    $total = $account->count();

    return response()->json([
        'output' => $output,
        'total' => $total,
        'rpt_name' => 'Labour Account',
        'rpt_footer' => $footer_data,
    ]);
}
}