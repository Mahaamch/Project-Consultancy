<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Type;
use App\Models\UOM;
use App\Models\Supplier;
use Carbon\Carbon;
use DB;

class ProductsController extends Controller
{
    public function index()
    {
        $uom=UOM::where('uom_status','=','Y')->get();
        return view('products.index',compact('uom'));
    }
    public function currentstock()
    {
        $cat=Category::where('cat_status','=','Y')->get();
        return view('Stock.currentstock',compact('cat'));
    }
    public function expired()
    {
        $cat=Category::where('cat_status','=','Y')->get();
        return view('Stock.expired',compact('cat'));
    }
    public function reorder()
    {
        $cat=Category::where('cat_status','=','Y')->get();
        return view('Stock.reorder',compact('cat'));
    }
    public function loadstock(Request $request)
    {
        $cat_id = $request->cat_id;
        $stock = '';
    
        if ($cat_id != "") {
            $stock = DB::table('products')
                ->select('products.product_name', 'products.expirydate', 'products.UPC_EAN', 'products.qty', 'products.costprice', 'products.fretailprice', 'products.f_equivalent', 'products.equivalent', 'products.sub_uom', 'products.sub_qty', 'categories.cat_name', 'u_o_m_s.uom_name')
                ->join('categories', 'categories.id', '=', 'products.cat_id')
                ->join('u_o_m_s', 'u_o_m_s.id', '=', 'products.uom_id')
                ->where('products.cat_id', '=', $cat_id)
                ->where('product_status', '=', 'Y')
                ->get();
        } else {
            $stock = DB::table('products')
                ->select('products.product_name', 'products.expirydate', 'products.UPC_EAN', 'products.qty', 'products.costprice', 'products.fretailprice', 'products.f_equivalent', 'products.equivalent', 'products.sub_qty', 'products.sub_uom', 'categories.cat_name', 'u_o_m_s.uom_name')
                ->join('categories', 'categories.id', '=', 'products.cat_id')
                ->join('u_o_m_s', 'u_o_m_s.id', '=', 'products.uom_id')
                ->where('product_status', '=', 'Y')
                ->get();
        }
        
        $stock_data = '<table id="current_stock" class="display table-bordered table-sm" style="width:100%">
        <thead>
            <tr>
                <th class="text-left" style="font-size:13px">Sr#</th>
                <th class="text-left" style="font-size:13px">Product </th>
                <th class="text-left" style="font-size:13px">Category</th>
                <th class="text-left" style="font-size:13px">Qty</th>
                <th class="text-left" style="font-size:13px">Cost price</th>
                <th class="text-left" style="font-size:13px">Total Cost</th>
                <th class="text-left" style="font-size:13px">Retail Price</th>
                <th class="text-left" style="font-size:13px">Total Retail</th>
            </tr>
        </thead>
        <tbody>';
    
        if ($stock->count() > 0) {
            $final_equ = 0;
            foreach ($stock as $key => $stock_info) {
                $class = "text-primary";
                if ($stock_info->expirydate) {
                    Carbon::parse($stock_info->expirydate)->lt(Carbon::now()) ?
                        $class = "text-danger" : $class = "text-info";
                }
    
                $sr = $key + 1;
                $stock_data .= '<tr>
                    <td class="text-left">' . $sr . '</td>
                    <td class="text-left">' . $stock_info->product_name . '</td>
                    <td class="text-left">' . $stock_info->cat_name . '</td>';
    
                if ($stock_info->sub_qty) {
                    $stock_data .= '<td class="text-left">' . abs($stock_info->qty) . ' - ' . abs($stock_info->sub_qty) . '</td>';
                } else {
                    $stock_data .= '<td class="text-left">' . abs($stock_info->qty) . '</td>';
                }
    
                $costprice = is_numeric($stock_info->costprice) ? $stock_info->costprice : 0;
                $qty = is_numeric($stock_info->qty) ? $stock_info->qty : 0;
                $totalCost = $costprice * $qty;
    
                $stock_data .= '
                    <td class="text-left">' . $costprice . '</td>
                    <td class="text-left">' . $totalCost . '</td>
                    <td class="text-left">' . $stock_info->fretailprice . '</td>
                    <td class="text-left">' . ($stock_info->fretailprice * $qty) . '</td>
                </tr>';
            }
        }
        $stock_data .= '</tbody></table>';
        echo $stock_data;
    }
    

    public function loadreorder(Request $request)
    {

        $cat_id=$request->cat_id;
        $stock="";
        if($cat_id!="")
        {
          $stock=DB::table('products')
            ->join('categories', 'categories.id', '=', 'products.cat_id')
            ->join('u_o_m_s', 'u_o_m_s.id', '=', 'products.uom_id')
            ->select('products.*', 'categories.cat_name', 'u_o_m_s.uom_name')
            ->where('product_status', '=', 'Y')
            ->where('products.cat_id','=',$cat_id)
            ->whereColumn('qty', '<=', 'reorder_qty')
            ->get();
        }
        else
        {
            $stock=DB::table('products')
            ->join('categories', 'categories.id', '=', 'products.cat_id')
            ->join('u_o_m_s', 'u_o_m_s.id', '=', 'products.uom_id')
            ->select('products.*', 'categories.cat_name', 'u_o_m_s.uom_name')
            ->where('product_status', '=', 'Y')
            ->whereColumn('qty', '<=', 'reorder_qty')
            ->get();
        }
        $stock_data ='<table id="current_stock" class="display table-bordered table-sm  " style="width:100%">
        <thead>
            <tr>
                <th class="text-left" style="font-size:13px">Sr#</th>
                <th class="text-left" style="font-size:13px">Product</th>
                <th class="text-left" style="font-size:13px">Category</th>
                <th class="text-left" style="font-size:13px">Qty</th>
                <th class="text-left" style="font-size:13px">Reorder</th>
                <th class="text-left" style="font-size:13px">Cost price</th>
                <th class="text-left" style="font-size:13px"> Cost</th>
                <th class="text-left" style="font-size:13px">Retail Price</th>
                <th class="text-left" style="font-size:13px">Retail</th>
             
            </tr>
        </thead>
        <tbody>';   
        if($stock->count()>0)
        {
            foreach($stock as $key=>$stock_info)
            {
                
                $stock_data .='
                <tr>
                    <td class="text-left">'.($key+1).'</td>
                    <td class="text-left">'.$stock_info->product_name.'</td>
                    
                    <td class="text-left">'.$stock_info->cat_name.'</td>
          
                    <td class="text-left">'.abs($stock_info->qty).'</td>
                    <td class="text-left">'.$stock_info->reorder_qty.'</td>
                    <td class="text-left">'.$stock_info->costprice.'</td>
                    <td class="text-left">'.($stock_info->costprice*$stock_info->qty).'</td>
                    <td class="text-left">'.$stock_info->fretailprice.'</td>
                    <td class="text-left">'.($stock_info->fretailprice*$stock_info->qty).'</td>
                  
                </tr>';
            }        
        }
        $stock_data .='</tbody></table>';
        echo $stock_data; 
    }

    public function loadexpired(Request $request)
    {
        $cat_id=$request->cat_id;
        $stock=DB::table('products')
        ->select('products.product_name','products.expirydate' , 'products.UPC_EAN', 'products.qty', 'products.costprice', 'products.fretailprice', 'categories.cat_name', 'u_o_m_s.uom_name')
        ->join('categories','categories.id','=','products.cat_id')
        ->join('u_o_m_s','u_o_m_s.id','=','products.uom_id')
        ->where('product_status','=','Y')
        ->where('expirydate','<', Carbon::now())
        ->get();
        if($cat_id!="")
        {
          $stock=DB::table('products')
          ->select('products.product_name','products.expirydate' ,'products.UPC_EAN', 'products.qty', 'products.costprice', 'products.fretailprice', 'categories.cat_name', 'u_o_m_s.uom_name')
          ->join('categories','categories.id','=','products.cat_id')
          ->join('u_o_m_s','u_o_m_s.id','=','products.uom_id')
          ->where('products.cat_id','=',$cat_id)
          ->where('expirydate','<', Carbon::now())
          ->where('product_status','=','Y')
          ->get();
        }
        $stock_data ='<table id="current_stock" class="display table-sm table-bordered  " style="width:100%">
        <thead>
            <tr>
                <th style="font-size:13px">Sr#</th>
                <th style="font-size:13px">Product Name</th>
              
                <th style="font-size:13px">Category</th>
               
                <th style="font-size:13px">Qty</th>
                <th style="font-size:13px">Cost price</th>
                <th style="font-size:13px">Total Cost</th>
                <th style="font-size:13px">Retail Price</th>
                <th style="font-size:13px">Total Retail</th>
             
            </tr>
        </thead>
        <tbody>';   
        if($stock->count()>0)
        {
            foreach($stock as $key=>$stock_info)
            {
            $sr=$key+1;
            
            $stock_data .='
            <tr>
             <td>'.$sr.'</td>
             <td>'.$stock_info->product_name.'</td>
            
             <td>'.$stock_info->cat_name.'</td>
            
             <td>'.$stock_info->qty.'</td>
             <td>'.$stock_info->costprice.'</td>
             <td>'.($stock_info->costprice*$stock_info->qty).'</td>
             <td>'.$stock_info->fretailprice.'</td>
             <td>'.($stock_info->fretailprice*$stock_info->qty).'</td>
         
            </tr>';
            }
        }
        $stock_data .='</tbody></table>';
        echo $stock_data;
        
    }
    //auto generate barcode
    public function auto_gen_barcode()
    {
        $upc_ean = random_int(100000, 999999);
        return response($upc_ean);
    }

    public function addproduct(Request $request)
    {
        
        $checksubprice='';
        $status=200;
        $fileName="";
        $discount=0;
        $checkProduct=Product::where('product_name','=',$request->product_name)->where('product_status','Y')->first();
        $checkBarcode=Product::where('UPC_EAN','=',$request->upc_ean)->first();
        
        if ($request->sub_uom)
        {
            $checksubprice=  $request->final_price/$request->equivalent;
        }
       

        if ($request->reorder_qty > $request->opening_qty) {
            return response()->json(["status"=>201]);
        }
        else if ($request->sub_price < $checksubprice) {
            return response()->json(["status"=>206]);
        }
        else if($checkProduct) 
        {
            return response()->json(["status"=>101]);
        }
        else if($checkBarcode) $status=102;
        
        else
        {
            if($request->discount)
            {
                $discount=($request->discount/100)*$request->retail_price;
            }
           
            $file=$request->file('product_image');
            if($file)
            {
                $fileName=time().'.'.$file->getClientOriginalExtension();
                $file->move('storage/images/product_images',$fileName);
            }
            $stock_manage="Y";
            if($request->dont_stock_manage)
            {
                $stock_manage="N";
            }
            $uom = UOM::where('uom_name',$request->productuom_id)->where('uom_status','Y')->latest('id')->first();
            $product=new Product;
            $product->product_name=$request->product_name;
            $product->generic_name=$request->generic_name;
            $product->UPC_EAN=$request->upc_ean;
            $product->product_image=$fileName;
            if($request->apply_expiry)
            {
                $product->expirydate=$request->expiry_date;
            }
            $product->cat_id=$request->cat_id;
            $product->uom_id=$uom->id;
            $product->UPC_EAN=$request->upc_ean;
            $product->manage_stock=$stock_manage;
            $product->qty=$request->opening_qty;
            $product->reorder_qty=$request->reorder_qty;
            $product->inventory="Y";
            $product->product_status="Y";
            $product->costprice=$request->cost_price;
            $product->retailprice=$request->retail_price;
            $product->discount=$discount;
            $product->fretailprice=$request->final_price;
            $product->sub_uom=$request->sub_uom;
            $product->master_uom=$request->master_uom;
            $product->equivalent=$request->equivalent;
            $product->f_equivalent=$request->equivalent*$request->opening_qty;
            $product->sub_price=$request->sub_price;
            $product->have_sub_uom='Y';
            $product->sub_qty=$request->sub_qty;
            if($request->supplier)
            {
                $product->supp_id=$request->supp_id;
            }
            $product->save();
            return response()->json(['status'=>$status]);
        }
    }

    //fetch products
    public function fetchproducts()
    {
        $product = DB::table('products')
        ->join('categories', 'categories.id', '=', 'products.cat_id')
        ->select('products.*', 'categories.cat_name')
        ->where('products.product_status','=','Y')
        ->get();
        $pro_data ='<table id="add-row" class="display table-sm  table-bordered " style="width:100%">
        <thead>
            <tr>
                <th class="text-left" style="font-size:13px">Sr#</th>
               
                <th class="text-left" style="font-size:13px">Product Name</th>
                <th class="text-left" style="font-size:13px">Barcode</th>
                <th class="text-left" style="font-size:13px">Category</th>
                <th class="text-left" style="font-size:13px">Cost</th>
                <th class="text-left" style="font-size:13px">Retail Price</th>
                <th class="text-left" style="font-size:13px">Quantity</th>
                <th class="text-left" style="font-size:13px">Expiry</th>
                <th class="text-left" style="font-size:13px">Action</th>
            </tr>
        </thead>
        <tbody>';   
       if($product->count()>0)
       {
           foreach($product as $key=>$list)
           {
            $class="text-primary";
                if($list->expirydate)
                {
                    Carbon::parse($list->expirydate)->lt(Carbon::now())?
                    $class="text-danger":$class="text-info";
                }
            $image_path="/assets/img/default.png";
            if($list->product_image)
            {
                $image_path="storage/images/product_images/$list->product_image";
            }
            $sr = $key + 1;
            $pro_data .= '<tr>
                <td class="text-left">' . $sr . '</td>           
            
                <td class="text-left">' . $list->product_name . '</td>
                <td class="text-left">' . $list->UPC_EAN . '</td>
                <td class="text-left">' . $list->cat_name . '</td>
                <td class="text-left">' . $list->costprice . '</td>
                <td class="text-left">' . $list->retailprice . '</td>';
            
            if ($list->sub_qty) {
                $pro_data .= '<td class="text-left">' . $list->qty . ' - ' . $list->sub_qty . '</td>';
            } else {
                $pro_data .= '<td class="text-left">' . $list->qty . '</td>';
            }
            
            $pro_data .= '<td class="text-left ' . $class . '">' . ($list->expirydate ? Carbon::parse($list->expirydate)->format('d-M-Y') : "No expiry date") . '</td>
                <td class="text-left">
                    <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#showpromodal" title="" class="fa fa-eye text-success mr-1 showproduct" data-original-title="View Task"></a>
                    <a href="#" type="button" id="' . $list->id . '" data-toggle="modal" data-target="#editproductModal" title="" class="text-primary mr-1 fa fa-edit editproducticon" data-original-title="Edit Task"></a>
                    <a href="#" type="button" id="' . $list->id . '" data-toggle="tooltip" title="" class="text-danger fa fa-trash ml-1 deleteproducticon" data-original-title="Remove"></a>
                </td>
            </tr>';
            
           }
        }
        $pro_data .='</tbody></table>';
        echo $pro_data;
    }
    //edit products
    public function editproduct(Request $request)
    {
        $id=$request->id;
        $pro = Product::find($id);
        $cat = Category::where('id','=',$pro->cat_id)->latest('id')->first();
        $uom = UOM::where('id','=',$pro->uom_id)->latest('id')->first();
        $supp = Supplier::where('id','=',$pro->supp_id)->latest('id')->first();
        return response()->json([
          "pro"=> $pro,
          "uom"=> $uom,
          "cat"=> $cat,
          "supp"=> $supp,
      ]);
    }
    
    //update Product

    public function updateproduct(Request $request)
    {
        $fileName='';
        $checksubprice='';
        $status=200;
        $checkProduct=Product::where('product_name','=',$request->product_name)
        ->where('id','!=',$request->pro_id)->where('product_status','Y')->first();
        $uom = UOM::where('uom_name',$request->uom_id)->where('uom_status','Y')->latest('id')->first();
        $checkBarcode=Product::where('UPC_EAN','=',$request->upc_ean)
        ->where('id','!=',$request->pro_id)->first();
        if ($request->sub_uom)
        {
            $checksubprice=  $request->final_price/$request->equivalent;
        }
        if($checkBarcode && $checkProduct) $status=100;
        else if($checkProduct) $status=101;
        else if($checkBarcode) $status=102;
        else if ($request->sub_price < $checksubprice) {
            return response()->json(["status"=>206]);
        }
        else{
            $pro=Product::find($request->pro_id);
            
            if($request->hasFile('product_image'))
            {
                $file=$request->file('product_image');
                $fileName=time().'.'.$file->getClientOriginalExtension();
                $file->move('storage/images/product_images/',$fileName);
                if($pro->product_image)
                {
                unlink('storage/images/product_images/'.$pro->product_image);
                }
            }
            else
            {
                $fileName=$pro->product_image;
            }
            $stock_manage="Y";
            if($request->dont_stock_manage)
            {
                $stock_manage="N";
            }
            $pro->product_name=$request->product_name;
            $pro->generic_name=$request->generic_name;
            $pro->UPC_EAN=$request->upc_ean;
            $pro->product_image=$fileName;
            $pro->expirydate=$request->expiry_date;
            $pro->cat_id=$request->cat_id;
            $pro->uom_id=$uom->id;
            $pro->manage_stock=$stock_manage;
            $pro->qty=$request->opening_qty;
            $pro->reorder_qty=$request->reorder_qty;
            $pro->inventory="Y";
            $pro->product_status="Y";
            $pro->costprice=$request->cost_price;
            $pro->retailprice=$request->retail_price;
            $pro->fretailprice=$request->final_price;
            $pro->sub_uom=$request->sub_uom;
            $pro->master_uom=$request->master_uom;
            $pro->equivalent=$request->equivalent;
            $pro->f_equivalent=$request->equivalent*$request->opening_qty;
            $pro->sub_price=$request->sub_price;
            $pro->have_sub_uom='Y';
            $pro->sub_qty=$request->sub_qty;
            $pro->discount=$request->discount;
            $pro->supp_id=$request->supp_id;
            $pro->save();
        }
        return response()->json(
            [
            'status'=>$status
            ]
        );
    }
    //delete product

    public function productdelete(Request $request)
    {
        $id=$request->id;
        $pro=Product::find($id);
        $pro_Data=[
            'product_status'=>'N',
        ];
        $pro->update($pro_Data);
        return response()->json([
            'status'=> 200
        ]);
    }
    public function deletedProductsView(){
        return view('products.deletedProducts');
    }

    public function fetchDeletedProducts(){
        $deletedProducts = DB::table('products')
        ->join('categories', 'categories.id', '=', 'products.cat_id')
        ->select('products.*', 'categories.cat_name')
        ->where('products.product_status','!=','Y')
        ->get();;
        $output='<table id="deletedProductsTable" class="display table-sm table-bordered   w-100">
        <thead>
            <tr>
                <th class="text-left" style="font-size:13px">Sr#</th>
               
                <th class="text-left" style="font-size:13px">Product </th>
                <th class="text-left" style="font-size:13px">Barcode</th>
                <th class="text-left" style="font-size:13px">Category</th>
                <th class="text-left" style="font-size:13px">Cost</th>
                <th class="text-left" style="font-size:13px">Retail Price</th>
                <th class="text-left" style="font-size:13px">Quantity</th>
                <th class="text-left" style="font-size:13px">Expiry</th>
                <th class="text-left" style="font-size:13px">Activate</th>
            </tr>
        </thead>
        <tbody>';
        if($deletedProducts->count()>0){
            foreach ($deletedProducts as $key => $list) {
                $class="text-primary";
                if($list->expirydate)
                {
                    Carbon::parse($list->expirydate)->lt(Carbon::now())?
                    $class="text-danger":$class="text-info";
                }
            $image_path="/assets/img/default.png";
            if($list->product_image)
            {
                $image_path="storage/images/product_images/$list->product_image";
            }
           $sr=$key+1;
           $output .='<tr>
            <td class="text-left">'.$sr.'</td>           
        
            <td class="text-left">'.$list->product_name.'</td>
            <td class="text-left">'.$list->UPC_EAN.'</td>
            <td class="text-left">'.$list->cat_name.'</td>
            <td class="text-left">'.$list->costprice.'</td>
            <td class="text-left">'.$list->retailprice.'</td>
            <td class="text-left">'.$list->qty.'</td>
            <td class="text-left '.$class.'">'.($list->expirydate ?  Carbon::parse($list->expirydate)->format('d-M-Y'):"No expiry date").'</td>
            <td class="text-left">
                <a href="#" type="button" id="'.$list->id.'" class="text-success mr-1 fa fa-check activateProduct">
                </a>
            </td>
           </tr>';
            }
        }
        $output.='</tbody></table>';
        echo $output;
    }
    //activate products
    public function activateProduct($id)
    {
        $product=Product::find($id);
        $product->product_status='Y';
        $product->save();
        return response()->json([
            'status'=>200
        ]);
    }
    public function show(Request $request)
    {
        $id = $request->id;
        $pro = Product::find($id);
        $cat = Category::where('id','=',$pro->cat_id)->latest('id')->first();
        $uom = UOM::where('id','=',$pro->uom_id)->latest('id')->first();
        $supp = Supplier::where('id','=',$pro->supp_id)->latest('id')->first();
        return response()->json([
          "pro"=> $pro,
          "uom"=> $uom,
          "cat"=> $cat,
          "supp"=> $supp,
      ]);
    }
}
