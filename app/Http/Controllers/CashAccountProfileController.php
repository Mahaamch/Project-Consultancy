<?php

namespace App\Http\Controllers;

use App\Models\TblInvoiceNo;
use App\Models\TblCashAccountProfile;
use App\Models\TblCashAccount;
use App\Models\User;
use App\Models\TblUserProfile;
use App\Models\Area;
use App\Models\TblTempJournalVoucher;
use App\Models\TblJournalVoucher;
use App\Models\TblBusinessDetails;
use App\Models\TblBranch;
use App\Models\TblSaleStore;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use PDF;


class CashAccountProfileController extends Controller
{
    public function index(request $request)
    {
        /* if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            $branches = TblBranch::where('bran_status','Y')->get();
        }
        else
        {
            $branches = TblBranch::where('bran_status','Y')->where('id',Auth::user()->branch_id)->get();
        }
        $branch_name = TblBranch::where('bran_status','Y')->where('id',Auth::user()->branch_id)->first();
        $storeIds = explode(',', Auth::user()->store_id);
        $salestores = TblSaleStore::where('active_status', 'Active')
            ->whereIn('id', $storeIds)
            ->where('status', 'Y')
            ->orderBy('name', 'asc')
            ->get();
        $salestorename = TblSaleStore::where('active_status', 'Active')
        ->whereIn('id', $storeIds)
        ->where('status', 'Y')
        ->orderBy('name', 'asc')
        ->first(); */
        $mytime = Carbon::now()->format('Y-m-d');
       return view('cashprofile.index',compact('mytime'));
    }


    public function cash_profile_register(request $request)
    {
       $count=TblInvoiceNo::count();
        if($count==0)
        { 
            $add_inv=new TblInvoiceNo;
            $add_inv->inv_cash_reg_no=1;
            $add_inv->save();
        }else if($count==1)
        {
            $add_inv=TblInvoiceNo::find(1);
            $add_inv->inv_cash_reg_no+=1;
            $add_inv->update();
        }
        $inv_no=TblInvoiceNo::select('inv_cash_reg_no')->first();
        return response()->json($inv_no);
    }

    public function store(request $request)
    {    
        
            //duplication check for business account branchwise
            $duplication = TblCashAccountProfile::where('cashprf_bussiness_name',$request->bussiness_name)->count();
            $duplicationcnic = TblCashAccountProfile::where('cashprf_cnic',$request->cnic)->where('cashprf_status','Y')->latest('id')->first();
            $duplicationemail = TblCashAccountProfile::where('cashprf_email',$request->email)->where('cashprf_status','Y')->latest('id')->first();
            $duplicationcontact = TblCashAccountProfile::where('cashprf_contact',$request->contact)->where('cashprf_status','Y')->count();
            if($duplication > 0)
            {
                return response()->json(["status"=>201]);
            }
            if($duplicationcnic && !empty($duplicationcnic->cashprf_cnic))
            {
                return response()->json(["status"=>202]);
            }
            if($duplicationemail && !empty($duplicationemail->cashprf_email))
            {
                return response()->json(["status"=>203]);
            }
            if($duplicationcontact > 0)
            {
                return response()->json(["status"=>204]);
            }
        
        $count=TblInvoiceNo::count();
        if($count==0)
        { 
            $add_inv=new TblInvoiceNo;
            $add_inv->inv_cash_reg_no=1;
            $add_inv->save();
        }else if($count==1)
        {
            $add_inv=TblInvoiceNo::find(1);
            $add_inv->inv_cash_reg_no+=1;
            $add_inv->update();
        }
        $inv_no=TblInvoiceNo::select('inv_cash_reg_no')->first();
        $cash = new TblCashAccountProfile();
        $cash->cashprf_user_id = Auth::user()->id;
        
        if ($request->filled('cashprf_sales_tax') && $request->filled('cashprf_ntn') && $request->sales_tax === $request->ntn) {
            return response()->json(["status" => 211]);
        } 
        $cash->cashprf_name = $request->name;
        $cash->cashprf_address = $request->address;
        $cash->cashprf_contact = $request->contact;
        $cash->cashprf_sec_contact = $request->sec_contact;
        $cash->cashprf_cnic = $request->cnic;
        $cash->cashprf_short_name = $request->short_name;
        $cash->cashprf_district = $request->district;
        $cash->cashprf_sales_tax = $request->sales_tax;
        $cash->cashprf_bussiness_name = $request->bussiness_name;
        $cash->cashprf_tehsile = $request->tehsile;
        $cash->cashprf_email = $request->email;
        $cash->cashprf_registeration_no = 'CASH-'.$inv_no->inv_cash_reg_no;
        $cash->cashprf_ptcl_no1 = $request->ptcl_no1;
        $cash->cashprf_ptcl_no2 = $request->ptcl_no2;
        $cash->cashprf_ntn = $request->ntn;
        $cash->cashprf_reg_date = $request->reg_date;
        $cash->cashprf_ref_note = $request->ref_note;
        $cash->cashprf_fbr_status = $request->fbr_status;
        $cash->cashprf_account_type = $request->account_type;
        $cash->cashprf_status ='Y';
        $cash->cashprf_active_status ='Active';
        $cash->save();
        //add data into user profiles table
        $user = new TblUserProfile();
        $user->usrprf_user_id = Auth::user()->id;
        $user->usrprf_name = $request->bussiness_name;
        $user->usrprf_user_status = 'Hybrid';
        $user->usrprf_account_type = $request->account_type;
        $user->usrprf_role = 'Cash Account';
        $user->usrprf_type_id = $cash->id;
        $user->save();
        return response()->json(["status"=>200]); 
        
    }


    public function fetchcashprofile(Request $request)
    {
        $cashaccountprofile = DB::table('tbl_cash_account_profiles')
        ->where('tbl_cash_account_profiles.cashprf_status','Y')
        ->select('tbl_cash_account_profiles.*')
        ->orderBy('tbl_cash_account_profiles.cashprf_bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
        ->get();
       $output='';
       $output .='
       <table id="example2" class="display table-bordered table-sm" style="width:100%">
           <thead style="background-color:lightgray;color:black">
                <tr style="padding: 1px;" >
                    <th class="text-center" style="padding: 1px;">Sr#</th>
                    <th class="text-center" style="padding: 1px;">Business Account Name</th>
                    <th class="text-center" style="padding: 1px;">Customer Name</th>
                    <th class="text-center" style="padding: 1px;">Contact#</th>
                    <th class="text-center" style="padding: 1px;">Balance</th>
                    <th class="text-center" style="padding: 1px;">A/c Db-Cr</th>
                    <th class="text-center" style="padding: 1px;">status</th>
                    <th class="text-center" style="padding: 1px;">Action</th> 
                </tr>
            </thead>
        <tbody>';  
        $balance = 0; 
        $balancecount = 0; 
        if($cashaccountprofile->count()>0)
        {
           foreach($cashaccountprofile as $key=>$list)
           {
                $balancecount =  DB::table('tbl_cash_accounts')
                ->where('cashac_cashprf_id',$list->id)
                ->count();
                $balance =  DB::table('tbl_cash_accounts')
                ->where('cashac_cashprf_id',$list->id)
                ->sum('cashac_balance');
                if($balance < 0)
                {
                    $type='<span class="badge badge-primary">Credit</span>';
                }
                elseif($balance == 0)
                {
                    $type='<span class="badge badge-danger">--</span>';
                } 
                else
                {
                    $type='<span class="badge badge-success">Debit</span>';
                } 
                $sr=$key+1;
                $output .='<tr style="padding: 1px;" class="">
                <td class="text-left " style="padding: 1px;">'.$sr.'</td>
                <td class="text-left " style="padding: 1px;">'.$list->cashprf_bussiness_name.'</td>
                    <td class="text-left " style="padding: 1px;">'.$list->cashprf_name.'</td>
                    <td class="text-left " style="padding: 1px;">'.$list->cashprf_contact.'</td>
                    <td class="text-right " style="padding: 1px;" class="text-right">'.number_format($balance, 2, '.', ',').'</td>
                    <td class="text-left " style="padding: 1px;">'.$type.'</td>
                    ';
                    if ($list->id > 1)
                    {
                        if ($list->cashprf_active_status == 'Active') {
                            
                            $output .= '<td class="text-left " style="padding: 1px;"> <a id="' . $list->id . '"    <span class="badge bg-success text-white cash_de_active" >Active</span></a> </td>';
                        } else {
                            $output .= ' <td class="text-left " style="padding: 1px;"><a  id="' . $list->id . '"  class="badge bg-danger text-white  cash_active">De Active</a> </td>';
                        }
                    }
                    else
                    {
                        $output .= '<td class="text-left " style="padding: 1px;"> <a  <span class="badge bg-success text-white" onclick="dailycash();">Active</span></a> </td>';
                    }
                    
                    $output .= '<td class="text-left " style="padding: 1px; right: 0; background-color: white;">
                        <!-- Action buttons -->
                        <div class="btn-group">
                            <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                                Actions
                            </button>
                            <div class="dropdown-menu dropdown-menu-left p-2">
                                <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#showmodal" title="" class="d-flex align-items-center text-primary showicon" data-original-title="Show Task">
                                    <i class="fa fa-eye mr-2"></i> Show Cash Account
                                </a>';
                                if ($list->id > 1) {
                                    $output .= '<a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#editmodal" title="" class="d-flex align-items-center text-success editicon" data-original-title="Edit Task">
                                        <i class="fa fa-edit mr-2"></i> Edit Cash Account
                                    </a>';
                                    if ($balance != 0) {
                                        $output .= '<a href="#" data-toggle="tooltip" title="" class="d-flex align-items-center text-danger" data-original-title="Remove" onclick="cashaccountdelete()">
                                            <i class="fa fa-trash mr-2"></i> Delete Cash Account
                                        </a>';
                                    } else {
                                        $output .= '<a href="#" id="' . $list->id . '" data-toggle="tooltip" title="" class="d-flex align-items-center text-danger deleteicon" data-original-title="Remove">
                                            <i class="fa fa-trash mr-2"></i> Delete Cash Account
                                        </a>';
                                    }
                                } else {
                                    $output .= '<a href="#" onclick="dailycashedit();" data-toggle="modal" title="" class="d-flex align-items-center text-success" data-original-title="Edit Cash Account">
                                        <i class="fa fa-edit mr-2"></i> Edit Cash Account
                                    </a>
                                    <a href="#" onclick="dailycashdelete()" data-toggle="tooltip" title="" class="d-flex align-items-center text-danger" data-original-title="Remove">
                                        <i class="fa fa-trash mr-2"></i> Delete Cash Account
                                    </a>';
                                }
                            $output .= '</div>
                        </div>
                    </td>
                </tr>';

           }
        }
        $output .='</tbody></table>';
        echo $output;
    }

   public function show(request $request)
   {
        $id=$request->id;
        $cashprofile=TblCashAccountProfile::find($id);
        return response()->json([
            "cashprofile"=>$cashprofile,
        ]);
   }

   public function edit(request $request)
   {
    $id=$request->id;
    $cashprofile=TblCashAccountProfile::find($id);
    return response()->json([
        "cashprofile"=>$cashprofile,
    ]);
   }

   public function update(Request $request)
   {
       $id = $request->cashprofile_id;
       
            //duplication check for business account branchwise
            $duplication = TblCashAccountProfile::where('cashprf_bussiness_name',$request->bussiness_name)->where('id','!=',$id)->count();
            $duplicationcnic = TblCashAccountProfile::where('cashprf_cnic',$request->cnic)->where('id','!=',$id)->where('cashprf_status','Y')->latest('id')->first();
            $duplicationemail = TblCashAccountProfile::where('cashprf_email',$request->email)->where('id','!=',$id)->where('cashprf_status','Y')->latest('id')->first();
            $duplicationcontact = TblCashAccountProfile::where('cashprf_contact',$request->contact)->where('id','!=',$id)->where('cashprf_status','Y')->count();
            if($duplication > 0)
            {
                return response()->json(["status"=>201]);
            }
            if($duplicationcnic && !empty($duplicationcnic->cnic))
            {
                return response()->json(["status"=>202]);
            }
            if($duplicationemail && !empty($duplicationemail->email))
            {
                return response()->json(["status"=>203]);
            }
            if($duplicationcontact > 0)
            {
                return response()->json(["status"=>204]);
            }
        
       //update from expenditure table
        $cash= TblCashAccountProfile::find($id);
        //update from tbl_journal_voucher for debiter
        TblJournalVoucher::where('jv_debiter','=',$cash->cashprf_bussiness_name)->update(['jv_debiter' => $request->bussiness_name]);
        //update from tbl_journal_voucher for crediter
        TblJournalVoucher::where('jv_crediter','=',$cash->cashprf_bussiness_name)->update(['jv_crediter' => $request->bussiness_name]);
        
           
        
        if ($request->filled('cashprf_sales_tax') && $request->filled('cashprf_ntn') && $request->sales_tax === $request->ntn) {
            return response()->json(["status" => 211]);
        }
        $cash->cashprf_name = $request->name;
        $cash->cashprf_address = $request->address;
        $cash->cashprf_contact = $request->contact;
        $cash->cashprf_sec_contact = $request->sec_contact;
        $cash->cashprf_cnic = $request->cnic;
        $cash->cashprf_short_name = $request->short_name;
        $cash->cashprf_district = $request->district;
        $cash->cashprf_sales_tax = $request->sales_tax;
        $cash->cashprf_bussiness_name = $request->bussiness_name;
        $cash->cashprf_tehsile = $request->tehsile;
        $cash->cashprf_email = $request->email;
        $cash->cashprf_area_id = $request->cust_area;
        $cash->cashprf_registeration_no = $request->registeration_no;
        $cash->cashprf_ptcl_no1 = $request->ptcl_no1;
        $cash->cashprf_ptcl_no2 = $request->ptcl_no2;
        $cash->cashprf_ntn = $request->ntn;
        $cash->cashprf_reg_date = $request->reg_date;
        $cash->cashprf_ref_note = $request->ref_note;
        $cash->cashprf_fbr_status = $request->fbr_status;
        $cash->cashprf_account_type = $request->account_type;
        $cash->save();
        //update from user profiles table
        $user = TblUserProfile::where('usrprf_type_id',$id)->where('usrprf_role','Cash Account')->first();
        $user->usrprf_account_type = $request->account_type;
        $user->usrprf_name = $request->bussiness_name;
        $user->save();
        //update from temp_tbl_journal_voucher for debiter
        $debtempjv = TblTempJournalVoucher::where('tmpjv_deb_id',$user->usrprf_type_id)->where('tmpjv_deb_role',$user->usrprf_role)->get();
        if($debtempjv)
        {
            foreach($debtempjv as $list)
            {
                $list->usrprf_debiter = $request->bussiness_name;
                $list->save();
            }
        }

        //update from temp_tbl_journal_voucher for crediter
        $credtempjv = TblTempJournalVoucher::where('usrprf_cred_id',$user->usrprf_type_id)->where('tmpjv_cred_role',$user->usrprf_role)->get();
        if($credtempjv)
        {
            foreach($credtempjv as $list)
            {
                $list->tmpjv_crediter = $request->bussiness_name;
                $list->save();                
            }
        }
        return response()->json(["status"=>200]);
   }

   public function delete(Request $request)
   {
       $id = $request->id;
       $expenditure = TblCashAccountProfile::find($id);
       $expenditure->cashprf_status = 'N';
       $expenditure->save();
       //delete from user table
       $user = TblUserProfile::where('usrprf_type_id',$id)->where('usrprf_role','Cash Account')->first();
       $user->usrprf_user_status = 'N';
       $user->save();
       return response()->json(["status"=>200]);
   }

   public function cash_de_active(request $request)
   {
       $id=$request->id;
       $status=TblCashAccountProfile::find($id);
       $status->cashprf_active_status="De Active";
       $status->save();
       return response()->json(["status"=>200]);

   }

   public function cash_active(request $request)
   {
       $id=$request->id;

       $status=TblCashAccountProfile::find($id);
       $status->cashprf_active_status="Active";
       $status->save();
       return response()->json(["status"=>200]);

   }
    public function cashacc(request $request)
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $accounts = DB::table('tbl_cash_account_profiles')
        ->where('tbl_cash_account_profiles.cashprf_status','Y')
        ->select('tbl_cash_account_profiles.*')
        ->orderBy('tbl_cash_account_profiles.cashprf_bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
        ->get();
       
        return view('cashprofile.cashacc',compact('mytime','accounts'));
    }
   public function fetchcashprofilelist(Request $request)
   {
        $from = $request->from;
        $to = $request->to;
        $branch_id = $request->branch_id;
        $cashaccount_id = $request->account_id;
        
        $totaldebit=0;
        $totalcredit=0;
        $cashaccounts = "";
       
            if($from!="" && $to!=""  && $cashaccount_id=="")
            {
                $cashaccounts =DB::table('tbl_cash_accounts')
                ->leftjoin('tbl_cash_account_profiles', 'tbl_cash_account_profiles.id', '=', 'tbl_cash_accounts.cashac_cashprf_id')
                ->whereDate('tbl_cash_accounts.cashac_date','>=',$from)
                ->whereDate('tbl_cash_accounts.cashac_date','<=',$to)
                ->select('tbl_cash_accounts.*', 'tbl_cash_account_profiles.cashprf_bussiness_name')
                ->orderBy('tbl_cash_accounts.id', 'asc')
                ->get();
            }
           
            elseif($from!="" && $to!=""  && $cashaccount_id!="")
            {
                $cashaccounts =DB::table('tbl_cash_accounts')
                ->leftjoin('tbl_cash_account_profiles', 'tbl_cash_account_profiles.id', '=', 'tbl_cash_accounts.cashac_cashprf_id')
                ->where('tbl_cash_accounts.cashac_cashprf_id',$cashaccount_id)
                ->whereDate('tbl_cash_accounts.cashac_date','>=',$from)
                ->whereDate('tbl_cash_accounts.cashac_date','<=',$to)
                ->select('tbl_cash_accounts.*', 'tbl_cash_account_profiles.cashprf_bussiness_name')
                ->orderBy('tbl_cash_accounts.id', 'asc')
                ->get();
            }
       
        $output='';
        if($cashaccounts->count()>0)
        {
       $output .='
       <table id="example" class="table table-sm table-condensed " style="width:100%">
           <thead style="background-color:lightgray;color:black" class="">
                <tr style="padding: 1px;" class="">
                    <th class="text-left" style="padding: 1px;">Sr#</th>
                    <th class="text-left" style="padding: 1px;">Date</th>
                    <th class="text-left" style="padding: 1px;">Invoice#</th>
                    <th class="text-left" style="padding: 1px;">Business Account Name</th>
                    <th class="text-center" style="padding: 1px;">Debit</th>
                    <th class="text-center" style="padding: 1px;">Credit</th>
                    <th class="text-center" style="padding: 1px;">Pre Balance</th>
                    <th class="text-center" style="padding: 1px;">Net Balance</th>
                </tr>
            </thead>
        <tbody>';   
        $pre_balance =0;
        $balance =0;
           foreach($cashaccounts as $key=>$list)
           {
           if($from!="" && $to!="" && $cashaccount_id=="")
                {
                    $pre_balance = TblCashAccount::where(function($query) use ($list) {
                        $query->where('cashac_date', '<', $list->cashac_date)
                            ->orWhere(function($query) use ($list) {
                                $query->where('cashac_date', $list->cashac_date)
                                    ->where('id', '<', $list->id);
                            });
                    })
                    ->sum('cashac_balance');
                }
                elseif($from!="" && $to!=""  && $cashaccount_id!="")
                {
                    $pre_balance = TblCashAccount::where('cashac_cashprf_id', $list->cashac_cashprf_id)
                    ->where(function($query) use ($list) {
                        $query->where('cashac_date', '<', $list->cashac_date)
                            ->orWhere(function($query) use ($list) {
                                $query->where('cashac_date', $list->cashac_date)
                                    ->where('id', '<', $list->id);
                            });
                    })
                    ->sum('cashac_balance');
                }

           
                
                $balance = $list->cashac_total_bill_amount - $list->cashac_paid_amount;
               $totaldebit+=$list->cashac_total_bill_amount;
               $totalcredit+=$list->cashac_paid_amount;
            $type='<span class="badge badge-primary">Credit</span>';
            if($list->cashac_payment_type=="Debit")
            {
                $type='<span class="badge badge-success">Debit</span>';
            }
           $sr=$key+1;
           $output .='<tr class="">
           <td class="text-left " style="padding: 1px;">'.$sr.'</td>
           <td class="text-left " style="padding: 1px;">'.date('d-m-Y', strtotime($list->cashac_date)).'</td>
           <td class="text-left " style="padding: 1px;">'.$list->cashac_invoice_no.'</td>
           <td class="text-left " style="padding: 1px;">'.$list->cashprf_bussiness_name.'</td>
            <td class="text-right " style="padding: 1px;">'.number_format($list->cashac_total_bill_amount, 2, '.', ',').'</td>
            <td class="text-right " style="padding: 1px;">'.number_format($list->cashac_paid_amount, 2, '.', ',').'</td>
            <td class="text-right " style="padding: 1px;">'.number_format($pre_balance, 2, '.', ',').'</td>
            <td class="text-right " style="padding: 1px;">'.number_format(($list->cashac_balance + $pre_balance), 2, '.', ',').'</td>
           
           </tr>';
           }
           $output .='<tr style="padding: 1px;" class="">
            <th class="text-left " style="padding: 1px;">Total</th>
            <th class="text-left " style="padding: 1px;"></th>
            <th class="text-left " style="padding: 1px;"></th>
            <th class="text-left " style="padding: 1px;"></th>
            <th class="text-right " style="padding: 1px;">'.number_format($totaldebit, 2, '.', ',').'</th>
            <th class="text-right " style="padding: 1px;">'.number_format($totalcredit, 2, '.', ',').'</th>
            <th class="text-left " style="padding: 1px;"></th>
            <th class="text-left " style="padding: 1px;"></th>
        </tr>';
           $output .='</tbody></table>';
        }
        else {
            $output .= '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
 
        return response()->json($output);
   }

    public function cashaccountprofilereport(Request $request)
    {
        $rpt_data = TblBusinessDetails::latest('id')->first();
        
        return view('reports.cashaccountprofilereport',compact('rpt_data'));
    }
    public function fetchcashaccountprofilereport(Request $request)
    {
        $output="";
        $branch_id = $request->branch_id;
        $store_id = $request->store_id;
        $branch_name = TblBranch::where('id',$branch_id)->first();
        $storename = TblSaleStore::where('id',$store_id)->first();
        $branch="";
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            if($branch_id!="" && $store_id=="")
            {
                $cashaccount = DB::table('tbl_cash_account_profiles')
                ->leftjoin('tbl_branches','tbl_branches.id','=','tbl_cash_account_profiles.branch_id')
                ->leftjoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_cash_account_profiles.store_id')
                ->where('tbl_cash_account_profiles.status','Y')
                ->where('tbl_cash_account_profiles.branch_id',$branch_id)
                ->select('tbl_cash_account_profiles.*','tbl_branches.bran_name','tbl_sale_stores.name as storename')
                ->orderBy('tbl_cash_account_profiles.bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($branch_id!="" && $store_id!="")
            {
                $cashaccount = DB::table('tbl_cash_account_profiles')
                ->leftjoin('tbl_branches','tbl_branches.id','=','tbl_cash_account_profiles.branch_id')
                ->leftjoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_cash_account_profiles.store_id')
                ->where('tbl_cash_account_profiles.status','Y')
                ->where('tbl_cash_account_profiles.branch_id',$branch_id)
                ->where('tbl_cash_account_profiles.store_id',$store_id)
                ->select('tbl_cash_account_profiles.*','tbl_branches.bran_name','tbl_sale_stores.name as storename')
                ->orderBy('tbl_cash_account_profiles.bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            else
            {
                $cashaccount = DB::table('tbl_cash_account_profiles')
                ->leftjoin('tbl_branches','tbl_branches.id','=','tbl_cash_account_profiles.branch_id')
                ->leftjoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_cash_account_profiles.store_id')
                ->where('tbl_cash_account_profiles.branch_id',NULL)
                ->where('tbl_cash_account_profiles.status','Y')
                ->select('tbl_cash_account_profiles.*','tbl_branches.bran_name','tbl_sale_stores.name as storename')
                ->orderBy('tbl_cash_account_profiles.bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
                ->get();
            }
            
        }
        else
        {
            if($store_id!="")
            {
                // Split the store_id values into an array
                $storeIds = explode(',', Auth::user()->store_id);

                $cashaccount = DB::table('tbl_cash_account_profiles')
                    ->leftJoin('tbl_branches','tbl_branches.id','=','tbl_cash_account_profiles.branch_id')
                    ->leftJoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_cash_account_profiles.store_id')
                    ->where('tbl_cash_account_profiles.status','Y')
                    ->where('tbl_cash_account_profiles.store_id',$store_id)
                    ->where(function($query) use ($storeIds) {
                        $query->whereIn('tbl_cash_account_profiles.store_id', $storeIds)
                            ->orWhereNull('tbl_cash_account_profiles.store_id');
                    })
                    ->where(function($query) {
                        $query->where('tbl_cash_account_profiles.branch_id', Auth::user()->branch_id)
                            ->orWhereNull('tbl_cash_account_profiles.branch_id');
                    })
                    ->select('tbl_cash_account_profiles.*','tbl_branches.bran_name','tbl_sale_stores.name as storename')
                    ->orderBy('tbl_cash_account_profiles.bussiness_name', 'asc') // Add this line to sort by business_name in ascending order
                    ->get();
                    $branch = TblBranch::where('id',Auth::user()->branch_id)->first();
            }
            else
            {
                // Split the store_id values into an array
                $storeIds = explode(',', Auth::user()->store_id);

                $cashaccount = DB::table('tbl_cash_account_profiles')
                    ->leftJoin('tbl_branches','tbl_branches.id','=','tbl_cash_account_profiles.branch_id')
                    ->leftJoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_cash_account_profiles.store_id')
                    ->where('tbl_cash_account_profiles.status','Y')
                    ->where(function($query) use ($storeIds) {
                        $query->whereIn('tbl_cash_account_profiles.store_id', $storeIds)
                            ->orWhereNull('tbl_cash_account_profiles.store_id');
                    })
                    ->where(function($query) {
                        $query->where('tbl_cash_account_profiles.branch_id', Auth::user()->branch_id)
                            ->orWhereNull('tbl_cash_account_profiles.branch_id');
                    })
                    ->select('tbl_cash_account_profiles.*','tbl_branches.bran_name','tbl_sale_stores.name as storename')
                    ->orderBy('tbl_cash_account_profiles.bussiness_name', 'asc') // Add this line to sort by business_name in ascending order
                    ->get();
                    $branch = TblBranch::where('id',Auth::user()->branch_id)->first();
            }
        }
        
        $output='<table id="example" class="table-sm table-condensed " style="width:100%">
        <thead style="background-color:lightgray;color:black" class="">
            <tr style="padding: 1px;" class="">
                <th class="text-left " style="padding: 1px;">Sr#</th>
                <th class="text-left " style="padding: 1px;">Business Account Name</th>
                <th class="text-left " style="padding: 1px;">Account Title</th>
                <th class="text-left " style="padding: 1px;">Contact#</th>
                <th class="text-right " style="padding: 1px;">Balance</th>
            </tr>
        </thead>
        <tbody class="">';
        $balance = 0;
        $totalbalances = 0;
        
        if($cashaccount->count()>0)
        {
            foreach($cashaccount as $key=>$list)
            {
                $balance =  DB::table('tbl_cash_accounts')
                ->where('cashaccount_id',$list->id)
                ->sum('balance');
                $totalbalances +=$balance;
                $sr=$key+1;
                $output .='<tr style="padding: 1px;" class="">
                <td class="text-left " style="padding: 1px;">'.$sr.'</td>
                <td class="text-left " style="padding: 1px;">'.$list->bussiness_name.'</td>
                <td class="text-left " style="padding: 1px;">'.$list->name.'</td>
                <td class="text-left " style="padding: 1px;">'.$list->contact.'</td>
                <td class="text-right " style="padding: 1px;">'.number_format($balance, 2, '.', ',').'</td>
                ';
                $output.='</tr>';
            }
            $output .='<tr style="padding: 1px;" class="">
            <th class="text-right " style="padding: 1px;"></th>
            <th class="text-left " style="padding: 1px;">Total Balances</th>
                <th class="text-right " style="padding: 1px;"></th>
                <th class="text-right " style="padding: 1px;"></th>
                <th class="text-right " style="padding: 1px;">'.number_format($totalbalances, 2, '.', ',').'</th>
            </tr>';
        }else{
            $output .='<tr><td colspan="6"><center>No record found...!</center></td></tr>';  
        }
        $output .='</tbody></table>';
        $total=$cashaccount->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'branch'=>$branch,
            'rpt_data'=>$rpt_data,
            'role'=>$role,
            'branch_name'=>$branch_name,
            'storename'=>$storename,
            'rpt_name'=>'Cash Account Profile List'
        ]);
        
    }
}
