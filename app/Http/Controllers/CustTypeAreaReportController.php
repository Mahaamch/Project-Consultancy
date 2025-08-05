<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Area;
use App\Models\Type;
use Carbon\Carbon;
use DB;
class CustTypeAreaReportController extends Controller
{
    public function indexarea()
    {
        $area = Area::where('area_status','=','Y')->get();
        return view('reports.areawisecust',compact('area'));
    }
    public function indextype()
    {
        $type = Type::where('type_status','=','Y')->get();
        return view('reports.typewisecust',compact('type'));
    }
    public function fetchcustareareport(Request $request)
    {
        $output='';
        $area = $request->area;
        if ($area) 
        {
            $area = DB::table('customer_accounts')
            ->leftJoin('customers','customers.id','=','customer_accounts.cust_id')
            ->leftJoin('areas','areas.id','=','customers.area_id')
            ->where('customers.area_id','=',$area)
            ->where('customers.area_id','!=',NULL)
            ->where('customers.id','>',1)
            ->select('customer_accounts.balance', 'customers.*','areas.area')
            ->get();  
        }
        else
        {
            $area = DB::table('customer_accounts')
            ->leftJoin('customers','customers.id','=','customer_accounts.cust_id')
            ->leftJoin('areas','areas.id','=','customers.area_id')
            ->where('customers.area_id','!=',NULL)
            ->where('customers.id','>',1)
            ->select('customer_accounts.balance', 'customers.*','areas.area')
            ->get(); 
        } 
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></td>
                    <td class="text-left" style="border: 2px solid black; width: 230px;"><strong>Customer Name</strong></td>
                    <td class="text-left" style="border: 2px solid black; width: 250px;"><strong>CNIC</strong></td>
                    <td class="text-left" style="border: 2px solid black; width: 200px;"><strong>Contact</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Email</strong></td>
                    <td class="text-left" style="border: 2px solid black; width: 150px;""><strong>Area</strong></td>
                    <td class="text-right" style="border: 2px solid black;"><strong>Balance</strong></td>
                </tr>
            </thead>
        <tbody>';
        if($area->count()>0)
        {
            foreach($area as $key=> $list)
            {  $sr=$key+1;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 230px;">'.$list->cust_name.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 250px;">'.$list->cnic.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 200px;">'.$list->contact.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->email.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 150px;"" >'.$list->area.'</td>
                    <td class="text-right" style="border: 2px solid black;">'.$list->balance.'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td class="text-left" colspan="10">No record present against your search</td></tr>';  
        }
        $output .='</tbody></table>';
        $total=$area->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Customer Area Report'
        ]);
    }
    public function fetchcusttypereport(Request $request)
    {
        $output='';
        $type = $request->type;
        if ($type) 
        {
            $type = DB::table('customer_accounts')
            ->leftJoin('customers','customers.id','=','customer_accounts.cust_id')
            ->leftJoin('types','types.id','=','customers.type_id')
            ->where('customers.type_id','=',$type)
            ->where('customers.type_id','!=',NULL)
            ->where('customers.id','>',1)
            ->select('customer_accounts.balance', 'customers.*','types.type')
            ->get();  
        }
        else
        {
            $type = DB::table('customer_accounts')
            ->leftJoin('customers','customers.id','=','customer_accounts.cust_id')
            ->leftJoin('types','types.id','=','customers.type_id')
            ->where('customers.type_id','!=',NULL)
            ->where('customers.id','>',1)
            ->select('customer_accounts.balance', 'customers.*','types.type')
            ->get(); 
        }
        $output='
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></td>
                    <td class="text-left" style="border: 2px solid black; width: 300px;"><strong>Customer Name</strong></td>
                    <td class="text-left" style="border: 2px solid black; width: 250px;"><strong>CNIC</strong></td>
                    <td class="text-left" style="border: 2px solid black; width: 200px;"><strong>Contact</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Email</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Type</strong></td>
                    <td class="text-right" style="border: 2px solid black;"><strong>Balance</strong></td>
                </tr>
            </thead>
        <tbody>';
        if($type->count()>0)
        {
            foreach($type as $key=> $list)
            {  $sr=$key+1;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 300px;">'.$list->cust_name.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 250px;">'.$list->cnic.'</td>
                    <td class="text-left" style="border: 2px solid black; width: 200px;">'.$list->contact.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->email.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->type.'</td>
                    <td class="text-right" style="border: 2px solid black;">'.$list->balance.'</td>
                </tr>';
            }
        }else{
            $output .='<tr><td class="text-left" style="color: black;" colspan="10">No record present against your search</td></tr>';  
        }
        $output .='</tbody></table>';
        $total=$type->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Customer Type Report'
        ]);
    }
    public function fetchinactivecust(Request $request)
    {
        $output='';
        $sixMonthsAgo = Carbon::now()->subMonths(6);
        $cust = DB::table('customers')
        ->leftJoin('sales', function ($join) use ($sixMonthsAgo) {
            $join->on('sales.cust_id', '=', 'customers.id')
                ->where('sales.created_at', '>', $sixMonthsAgo);
        })
        ->leftJoin('types', 'types.id', '=', 'customers.type_id')
        ->whereNull('sales.cust_id')
        ->whereNotNull('customers.type_id')
        ->where('customers.id', '>', 1)
        ->select('customers.*', 'types.type')
        ->get();
        $output='
        <table class="table-sm table-bordered table-condensed w-100" style="color: black;border: 2px solid black;">
            <thead>
                <tr>
                    <td class="text-left" style="border: 2px solid black;"><strong>Sr#</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Customer Name</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>CNIC</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Contact</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Email</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Type</strong></td>
                    <td class="text-left" style="border: 2px solid black;"><strong>Address</strong></td>
                </tr>
            </thead>
        <tbody>';
        if($cust->count()>0)
        {
            foreach($cust as $key=> $list)
            {  $sr=$key+1;
                $output .='
                <tr style="border: 2px solid black;">
                    <td class="text-left" style="border: 2px solid black;">'.$sr.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cust_name.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->cnic.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->contact.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->email.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->type.'</td>
                    <td class="text-left" style="border: 2px solid black;">'.$list->address.'</td>
                </tr>';
            }
        }
        else
        {
            $output .='<tr><td class="text-left" colspan="10">No record present against your search</td></tr>';  
        }
        $output .='</tbody></table>';
        $total=$cust->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'rpt_name'=>'Inactive Customer Report'
        ]);
    }
}
