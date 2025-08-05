<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblBank;
use App\Models\TblBranch;
use App\Models\TblBankAccount;
use App\Models\TblBankProfile;
use App\Models\TblInvoiceNo;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class BankController extends Controller
{
    public function index()
    {
        return view('bank.index');
    }
    //add bank
    public function addBank(Request $request){
        $name = TblBank::where('bank_name',$request->Bank_name)->where('bank_status','Y')->count();
        $short_name = TblBank::where('bank_short_name',$request->short_name)->where('bank_status','Y')->count();
        if($name > 0)
        {
            return response()->json([
                'status' => 201,
            ]);
        }
        if($short_name > 0)
        {
            return response()->json([
                'status' => 202,
            ]);
        }
        else
        {
            //generate reg number
            $count=TblInvoiceNo::count();
            if($count==0)
            { 
                $add_inv=new TblInvoiceNo;
                $add_inv->inv_bank_detail_reg_no=1;
                $add_inv->save();
            }else if($count==1)
            {
                $add_inv=TblInvoiceNo::first();
                $add_inv->inv_bank_detail_reg_no = $add_inv->inv_bank_detail_reg_no+1;
                $add_inv->update();
            }
            $inv_no=TblInvoiceNo::select('inv_bank_detail_reg_no')->first();
            $store=new TblBank;
            $store->bank_user_id = Auth::user()->id;
            $store->bank_reg_no='BD-'.$inv_no->inv_bank_detail_reg_no;
            $store->bank_short_name=$request->short_name;
            $store->bank_name=$request->Bank_name;
            $store->bank_status='Y';
            $store->save();
            return response()->json([
               'status'=>200
           ]);
        }
    }

    public function fetchBanks(){
      
        $bank=TblBank::where('bank_status','=','Y')->get();
        $bank_data='';
        if($bank->count()>0)
        {
            $bank_data .='<table id="example" class="table-sm table-condensed lines" style="width:100%">
            <thead style="background-color:lightgray;color:black">
                <tr style="padding: 1px;">
                    <th class="text-center lines" style="padding: 1px;">Sr#</th>
                    <th class="text-center lines" style="padding: 1px;">Registration Code</th>
                    <th class="text-center lines" style="padding: 1px;">Bank Name</th>
                    <th class="text-center lines" style="padding: 1px;">Short Name</th>
                    <th class="text-center lines" style="padding: 1px;">Action</th>
                </tr>
            </thead>
            <tbody>';   
            foreach($bank as $key=>$bank_info)
            {
            $sr=$key+1;
            $bank_data .='<tr style="padding: 1px;">
            <td class="text-left lines" style="padding: 1px;">'.$sr.'</td>
             <td class="text-left lines" style="padding: 1px;">'.$bank_info->reg_no.'</td>
             <td class="text-left lines" style="padding: 1px;">'.$bank_info->name.'</td>
             <td class="text-left lines" style="padding: 1px;">'.$bank_info->short_name.'</td>
            <td class="text-center lines" style="padding: 1px;">
                <!-- Action buttons dropdown -->
                <div class="btn-group">
                    <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                        Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-left p-2">
                        <!-- Edit Bank action -->
                        <a href="#" id="' . $bank_info->id . '" data-toggle="modal" data-target="#editBankModal" title="Edit Task" class="d-flex align-items-center text-primary editBankicon" data-original-title="Edit Task">
                            <i class="fa fa-edit mr-2"></i> Edit Bank
                        </a>
                        
                        <!-- Delete Bank action -->
                        <a href="#" id="' . $bank_info->id . '" data-toggle="tooltip" title="Remove" class="d-flex align-items-center text-danger deletebankicon" data-original-title="Remove">
                            <i class="fa fa-trash mr-2"></i> Delete Bank
                        </a>
                    </div>
                </div>
            </td>

            </tr>';
            }
            $bank_data .='</tbody></table>';
            echo $bank_data;
        }
        else 
        {
          echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
     }
    //editarea
    public function editBank(Request $request){
        $id=$request->id;
        $bank=TblBank::find($id);
        return response()->json($bank);
    }
    //update area
    public function updateBank(Request $request){
        $name = TblBank::select('name')
        ->where('name','=',$request->Bank_name)
        ->where('id','!=',$request->bank_id)
        ->where('status','=','Y')
        ->count();
        $short_name = TblBank::select('short_name')
        ->where('short_name','=',$request->short_name)
        ->where('id','!=',$request->bank_id)
        ->where('status','=','Y')
        ->count();
        $name = TblBank::where('name',$request->Bank_name)->where('status','Y')->where('id','!=',$request->bank_id)->count();

        if ($name > 0)
        {
            return response()->json(["status"=>202]);
        }
        elseif($short_name > 0)
        {
            return response()->json(["status"=>204]);
        }
        else {
            $fileName='';
            $id = $request->bank_id;
            $bank=TblBank::find($id);
            $bank_Data=
            [
            'name'=>$request->Bank_name,
            'short_name'=>$request->short_name,
            ];
            $bank->update($bank_Data);
            return response()->json([
                'status'=>200
            ]);
           }
    }
    //deletrearea
    public function bankdelete(Request $request){
        $id=$request->id;
        $bank=TblBank::find($id);
        $bank_Data=[
            'status'=>'N',
        ];
        $bank->update($bank_Data);
        return response()->json([
            'status'=> 200
        ]);
    }
    //for dropdowns

    public function fetchbankdata()
    {
        $bank=TblBank::where('status','=','Y')->get();
        return response($bank);   
    }
    //unique validation
    public function uniquebank(Request $request)
    {
        $unique=1;
        $bank=TblBank::where('name','=',$request->Bank_name)->where('status','=','Y')->first();
        if($bank){$unique=0;}
        return response()->json(['status'=>$unique]);
    }
    public function registration_generator()
    {
       $count=TblInvoiceNo::count();
       if($count==0)
       { 
        $add_inv=new TblInvoiceNo;
        $add_inv->invoice_no=1;
        $add_inv->save();
       }else if($count==1)
       {
        $add_inv=TblInvoiceNo::first();
        $add_inv->inv_bank_detail_reg_no = $add_inv->inv_bank_detail_reg_no+1;
        $add_inv->update();
       }
       $inv_no=TblInvoiceNo::select('inv_bank_detail_reg_no')->first();
       return response()->json($inv_no);
    }
    public function bankacc()
    {
        $mytime = Carbon::now()->format('Y-m-d');
       
            $bankprofiles = DB::table('tbl_bank_profiles')
            ->where('tbl_bank_profiles.bankprf_status','Y')
            ->select('tbl_bank_profiles.*')
            ->orderBy('tbl_bank_profiles.bankprf_act_name', 'asc') // Add this line to sort by emp_name in ascending order
            ->get();
       
        return view('bank.bankacc',compact('mytime','bankprofiles'));
    }
   public function fetchbankacclist(Request $request)
   {
        $from = $request->from;
        $to = $request->to;
        $bankprofile_id = $request->bank_acc_id;
        $branch_id = $request->branch_id;
        $totaldebit=0;
        $totalcredit=0;
        $bankacc ="";
            if($from!="" && $to!=""  && $bankprofile_id=="") 
            {
                $bankacc = DB::table('tbl_bank_accounts')
                ->leftjoin('tbl_bank_profiles', 'tbl_bank_profiles.id', '=', 'tbl_bank_accounts.bankac_bankprf_id')
                ->whereDate('tbl_bank_accounts.bankac_date', '>=', $from)
                ->whereDate('tbl_bank_accounts.bankac_date', '<=', $to)
                ->select('tbl_bank_accounts.*', 'tbl_bank_profiles.bankprf_act_name')
                ->orderBy('tbl_bank_accounts.bankac_date', 'asc')
                ->orderBy('tbl_bank_accounts.id', 'asc')
                ->get();
            }
            
            elseif($from!="" && $to!=""  && $bankprofile_id!="") 
            {
                $bankacc = DB::table('tbl_bank_accounts')
                ->leftjoin('tbl_bank_profiles', 'tbl_bank_profiles.id', '=', 'tbl_bank_accounts.bankac_bankprf_id')
                ->whereDate('tbl_bank_accounts.bankac_date', '>=', $from)
                ->whereDate('tbl_bank_accounts.bankac_date', '<=', $to)
                ->where('tbl_bank_accounts.bankac_bankprf_id', $bankprofile_id)
                ->select('tbl_bank_accounts.*', 'tbl_bank_profiles.bankprf_act_name')
                ->orderBy('tbl_bank_accounts.bankac_date', 'asc')
                ->orderBy('tbl_bank_accounts.id', 'asc')
                ->get();
            }
            
       
        $output='';
        if($bankacc->count()>0)
        {
           
            $output .='<table id="example"  class="table table-sm table-condensed"  style="width:100%">
                            <thead style="background-color:lightgray;color:black">
                                <tr style="padding: 1px;">
                                    <th class="text-left" style="padding: 1px;">Sr#</th>
                                    <th class="text-left" style="padding: 1px;">Date</th>
                                    <th class="text-left" style="padding: 1px;">Invoice#</th>
                                    <th class="text-left" style="padding: 1px;">Business Account</th>
                                    <th class="text-center" style="padding: 1px;">Debit</th>
                                    <th class="text-center" style="padding: 1px;">Credit</th>
                                    <th class="text-center" style="padding: 1px;">Pre Balance</th>
                                    <th class="text-center" style="padding: 1px;">Net Balance</th>
                                </tr>
                            </thead>
                            <tbody>';
                            $pre_balance =0;
                            $balance =0;
                            foreach($bankacc as $key=>$list)
                            {
                                    if($from!="" && $to!=""  && $bankprofile_id=="")
                                    {
                                        $pre_balance = TblBankAccount::where(function($query) use ($list) {
                                            $query->where('bankac_date', '<', $list->bankac_date)
                                                ->orWhere(function($query) use ($list) {
                                                    $query->where('bankac_date', $list->bankac_date)
                                                        ->where('id', '<', $list->id);
                                                });
                                        })
                                        ->sum('bankac_balance');
                                    }
                                    
                                    elseif($from!="" && $to!=""  && $bankprofile_id!="")
                                    {
                                        $pre_balance = TblBankAccount::where('bankac_bankprf_id', $list->bankac_bankprf_id)
                                        ->where(function($query) use ($list) {
                                            $query->where('bankac_date', '<', $list->bankac_date)
                                                ->orWhere(function($query) use ($list) {
                                                    $query->where('bankac_date', $list->bankac_date)
                                                        ->where('id', '<', $list->id);
                                                });
                                        })
                                        ->sum('bankac_balance');
                                    }
                               
                                
                                $totaldebit+=$list->bankac_total_bill_amount;
                                $totalcredit+=$list->bankac_paid_amount;
                                $sr=$key+1;
                                $output .='<tr style="padding: 1px;">
                                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                                <td class="text-left" style="padding: 1px;">'.$list->bankac_date.'</td>
                                <td class="text-left" style="padding: 1px;">'.$list->bankac_invoice_no.'</td>
                                <td class="text-left" style="padding: 1px;">'.$list->bankprf_act_name.'</td>
                                    <td class="text-right" style="padding: 1px;">'.number_format($list->bankac_total_bill_amount, 2, '.', ',').'</td>
                                    <td class="text-right" style="padding: 1px;">'.number_format($list->bankac_paid_amount, 2, '.', ',').'</td>
                                    <td class="text-right" style="padding: 1px;">'.number_format($pre_balance, 2, '.', ',').'</td>
                                    <td class="text-right" style="padding: 1px;">'.number_format(($pre_balance + $list->bankac_balance), 2, '.', ',').'</td>
                                    
                                </tr>';
                            }
                            $output .='<tr style="padding: 1px;">
                            <th class="text-left" style="padding: 1px;">Total</th>
                            <th class="text-left" style="padding: 1px;"></th>
                            <th class="text-left" style="padding: 1px;"></th>
                            <th class="text-left" style="padding: 1px;"></th>
                            <th class="text-left" style="padding: 1px;"></th>
                            <th class="text-right" style="padding: 1px;">'.number_format($totaldebit, 2, '.', ',').'</th>
                            <th class="text-right" style="padding: 1px;">'.number_format($totalcredit, 2, '.', ',').'</th>
                            <th class="text-left" style="padding: 1px;"></th>
                            <th class="text-left" style="padding: 1px;"></th>
                        </tr>';
            $output .='</tbody></table>';
        }
        else
        {
            $output .= '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
        return response()->json($output);
   }
}
