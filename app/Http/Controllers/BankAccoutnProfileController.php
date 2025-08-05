<?php

namespace App\Http\Controllers;

use App\Models\TblInvoiceNo;
use App\Models\TblBankProfile;
use App\Models\TblBankAccount;
use App\Models\User;
use App\Models\TblUserProfile;
use App\Models\Area;
use App\Models\TblBusinessDetails;
use App\Models\TblTempJournalVoucher;
use App\Models\TblJournalVoucher;
use App\Models\TblBranch;
use App\Models\TblSaleStore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PDF;


class BankAccoutnProfileController extends Controller
{
    public function index()
    {
        
        $mytime = Carbon::now()->format('Y-m-d');
        
        return view('bankprofile.index',compact('mytime'));
    }
    
    public function bank_profile_register(request $request)

     {
       $count=TblInvoiceNo::count();
        if($count==0)
        { 
            $add_inv=new TblInvoiceNo;
            $add_inv->inv_bank_reg_no=1;
            $add_inv->save();
        }else if($count==1)
        {
            $add_inv=TblInvoiceNo::find(1);
            $add_inv->inv_bank_reg_no+=1;
            $add_inv->update();
        }
        $inv_no=TblInvoiceNo::select('inv_bank_reg_no')->first();
        return response()->json($inv_no);
   }

   public function store(request $request)
   {
        
            //duplication check for business account branchwise
            $duplication = TblBankProfile::where('bankprf_act_name',$request->act_name)->count();
           
            $duplicationcnic = TblBankProfile::where('bankprf_cnic',$request->cnic)->where('bankprf_status','Y')->latest('id')->first();
            $duplicationemail = TblBankProfile::where('bankprf_email',$request->email)->where('bankprf_status','Y')->latest('id')->first();
            $duplicationcontact = TblBankProfile::where('bankprf_contact',$request->contact)->where('bankprf_status','Y')->count();
            if($duplication > 0)
            {
                return response()->json(["status"=>201]);
            }
            
            if($duplicationcnic && !empty($duplicationcnic->bankprf_cnic))
            {
                return response()->json(["status"=>202]);
            }
            if($duplicationemail && !empty($duplicationemail->bankprf_email))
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
            $add_inv->inv_bank_reg_no=1;
            $add_inv->save();
        }else if($count==1)
        {
            $add_inv=TblInvoiceNo::find(1);
            $add_inv->inv_bank_reg_no+=1;
            $add_inv->update();
        }
        $inv_no=TblInvoiceNo::select('inv_bank_reg_no')->first();
        $bank = new TblBankProfile();
        $bank->bankprf_user_id = Auth::user()->id;
        
         
        if ($request->filled('bankprf_sales_tax') && $request->filled('bankprf_ntn') && $request->sales_tax === $request->ntn) {
            return response()->json(["status" => 211]);
        }
        $bank->bankprf_act_name = $request->act_name;
        $bank->bankprf_person_name = $request->person_name;
        $bank->bankprf_address = $request->address;
        $bank->bankprf_contact = $request->contact;
        $bank->bankprf_sec_contact = $request->sec_contact;
        $bank->bankprf_cnic = $request->cnic;
        $bank->bankprf_short_name = $request->short_name;
        $bank->bankprf_district = $request->district;
        $bank->bankprf_sales_tax = $request->sales_tax;
        $bank->bankprf_bank_name = $request->bank_name;
        $bank->bankprf_tehsile = $request->tehsile;
        $bank->bankprf_email = $request->email;
        $bank->bankprf_registeration_no = 'BNK-'.$inv_no->inv_bank_reg_no;
        $bank->bankprf_ptcl_no1 = $request->ptcl_no1;
        $bank->bankprf_ptcl_no2 = $request->ptcl_no2;
        $bank->bankprf_ntn = $request->ntn;
        $bank->bankprf_reg_date = $request->reg_date;
        $bank->bankprf_ref_note = $request->ref_note;
        $bank->bankprf_fbr_status = $request->fbr_status;
        $bank->bankprf_status ='Y';
        $bank->bankprf_active_status ='Active';
            if($request->opening_balance > 0)
            {
                if($request->transfer_type=="")
                {
                    return response()->json(['status'=>203]);
                }
                else
                {
                    $bank->bankprf_opening_balance = $request->opening_balance;
                    $bank->bankprf_payment_type = $request->transfer_type;
                    $bank->bankprf_transaction_type = $request->transaction_type;
                }

            }
            $bank->save();
            if($request->opening_balance > 0)
            {
                $bankaccount = new TblBankAccount();
               
                if($request->transaction_type == "Debit Amount")
                {
                    $bankaccount->bankac_total_bill_amount = $request->opening_balance; 
                    $bankaccount->bankac_paid_amount = 0;
                    $bankaccount->bankac_balance = $request->opening_balance;
                    $bankaccount->bankac_payment_type = '--';
                }
                else if($request->transaction_type == "Credit Amount")
                {
                    $bankaccount->bankac_total_bill_amount = 0;
                    $bankaccount->bankac_paid_amount = $request->opening_balance;
                    $bankaccount->bankac_balance = 0 - $request->opening_balance;
                    $bankaccount->bankac_payment_type = '--';
                }
                $bankaccount->bankac_invoice_no = 'OB-'.Carbon::now()->monthName;
                $bankaccount->bankac_bankprf_id = $bank->id;
                $bankaccount->bankac_date = Carbon::now()->format('Y-m-d');
                $bankaccount->bankac_description = 'Opening Balance';
                $bankaccount->save();
            }

        //add data into user table
        $user = new TblUserProfile();
        $user->usrprf_user_id = Auth::user()->id;
        $user->usrprf_name = $request->act_name;
        $user->usrprf_user_status = 'Hybrid';
        $user->usrprf_role = 'Bank Account';
        $user->usrprf_type_id = $bank->id;
        $user->save();
        return response()->json(["status"=>200]); 
   }


    public function fetchbankprofile(Request $request)
    {
        $branch_id = $request->branch_id;
        $bankaccountprofile = DB::table('tbl_bank_profiles')
        ->where('tbl_bank_profiles.bankprf_status','Y')
        ->select('tbl_bank_profiles.*')
        ->orderBy('tbl_bank_profiles.bankprf_act_name', 'asc') // Add this line to sort by emp_name in ascending order
        ->get();
            
       
       $output='';
       $output .='
       <table id="example" class="display table-bordered table-sm" style="width:100%">
           <thead style="background-color:lightgray;color:black">
                <tr style="padding: 1px;">
                    <th class="text-center" style="padding: 1px;">Sr#</th>
                    <th class="text-center" style="padding: 1px;">Business Account Name</th>
                    <th class="text-center" style="padding: 1px;">Student Name</th>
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
        if($bankaccountprofile->count()>0)
        {
           foreach($bankaccountprofile as $key=>$list)
           {
                $balancecount =  DB::table('tbl_bank_accounts')
                ->where('bankac_bankprf_id',$list->id)
                ->count();
                $balance =  DB::table('tbl_bank_accounts')
                ->where('bankac_bankprf_id',$list->id)
                ->sum('bankac_balance');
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
                $output .='<tr style="padding: 1px;">
                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                    <td class="text-left" style="padding: 1px;">'.$list->bankprf_act_name.'</td>
                    <td class="text-left" style="padding: 1px;">'.$list->bankprf_person_name.'</td>
                    <td class="text-left" style="padding: 1px;">'.$list->bankprf_contact.'</td>
                    <td class="text-right" style="padding: 1px;" class="text-right">'.number_format($balance, 2, '.', ',').'</td>
                    <td class="text-left" style="padding: 1px;">'.$type.'</td>
                    ';
                    if ($list->bankprf_active_status == 'Active') {
                            
                    $output .= '<td class="text-left" style="padding: 1px;"> <a id="' . $list->id . '"    <span class="badge bg-success text-white bank_de_active" >Active</span></a> </td>';
                } else {
                    $output .= ' <td class="text-left" style="padding: 1px;"><a  id="' . $list->id . '"  class="badge bg-danger text-white  bank_active">De Active</a> </td>';
                }
                $output .= '<td class="text-left" style="padding: 1px; right: 0; background-color: white;">
                <!-- Action buttons -->
                <div class="btn-group">
                    <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                        Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-left p-2">
                        <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#showmodal" title="" class="d-flex align-items-center text-primary showicon" data-original-title="Show Task">
                            <i class="fa fa-eye mr-2"></i> Show Bank Profile
                        </a>
                        <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#editmodal" title="" class="d-flex align-items-center text-success editicon" data-original-title="Edit Bank Profile">
                            <i class="fa fa-edit mr-2"></i> Edit Bank Profile
                        </a>';
                        if ($balance != 0) {
                            $output .= '<a href="#" data-toggle="tooltip" title="" class="d-flex align-items-center text-danger" data-original-title="Remove" onclick="bankprofiledelete()">
                                <i class="fa fa-trash mr-2"></i> Delete Bank Profile
                            </a>';
                        } else {
                            $output .= '<a href="#" id="' . $list->id . '" data-toggle="tooltip" title="" class="d-flex align-items-center text-danger deleteicon" data-original-title="Remove">
                                <i class="fa fa-trash mr-2"></i> Delete Bank Profile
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
     $bankprofile=TblBankProfile::find($id);
     return response()->json([
        "bankprofile"=>$bankprofile,
     ]);
   }

   
   public function edit(request $request)
   {
    $id=$request->id;
    $bankprofile=TblBankProfile::find($id);
    return response()->json([
        "bankprofile"=>$bankprofile,
    ]);
   }

   public function update(request $request)
    {
        $id = $request->cashprofile_id;
        
        
            //duplication check for business account branchwise
            $duplication = TblBankProfile::where('bankprf_act_name',$request->act_name)->where('id','!=',$id)->count();
            
            $duplicationcnic = TblBankProfile::where('bankprf_cnic',$request->cnic)->where('id','!=',$id)->where('bankprf_status','Y')->latest('id')->first();
            $duplicationemail = TblBankProfile::where('bankprf_email',$request->email)->where('id','!=',$id)->where('bankprf_status','Y')->latest('id')->first();
            $duplicationcontact = TblBankProfile::where('bankprf_contact',$request->contact)->where('id','!=',$id)->where('bankprf_status','Y')->count();
            if($duplication > 0)
            {
                return response()->json(["status"=>201]);
            }
            /* if($duplicationaccnumber > 0)
            {
                return response()->json(["status"=>207]);
            } */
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
        $bank= TblBankProfile::find($id);
        //update from tbl_journal_voucher for debiter
        TblJournalVoucher::where('jv_debiter','=',$bank->bankprf_act_name)->update(['jv_debiter' => $request->act_name]);
        //update from tbl_journal_voucher for crediter
        TblJournalVoucher::where('jv_crediter','=',$bank->bankprf_act_name)->update(['jv_crediter' => $request->act_name]);
        
        if ($request->filled('bankprf_sales_tax') && $request->filled('bankprf_ntn') && $request->sales_tax === $request->ntn) {
            return response()->json(["status" => 211]);
        } 
        $bank->bankprf_act_name = $request->act_name;
        $bank->bankprf_person_name = $request->person_name;
        $bank->bankprf_address = $request->address;
        $bank->bankprf_contact = $request->contact;
        $bank->bankprf_sec_contact = $request->sec_contact;
        $bank->bankprf_cnic = $request->cnic;
        $bank->bankprf_short_name = $request->short_name;
        $bank->bankprf_district = $request->district;
        $bank->bankprf_sales_tax = $request->sales_tax;
        $bank->bankprf_bank_name = $request->bank_name;
        $bank->bankprf_tehsile = $request->tehsile;
        $bank->bankprf_email = $request->email;
        $bank->bankprf_registeration_no = $request->registeration_no;
        $bank->bankprf_ptcl_no1 = $request->ptcl_no1;
        $bank->bankprf_ptcl_no2 = $request->ptcl_no2;
        $bank->bankprf_ntn = $request->ntn;
        $bank->bankprf_reg_date = $request->reg_date;
        $bank->bankprf_ref_note = $request->ref_note;
        $bank->bankprf_fbr_status = $request->fbr_status;
        $bank->bankprf_status ='Y';
        $bank->bankprf_active_status ='Active';
        $bank->save();
        //update from user profiles table
        $user = TblUserProfile::where('usrprf_type_id',$id)->where('usrprf_role','Bank Account')->first();
        $user->usrprf_name = $request->act_name;
        $user->usrprf_type_id = $bank->id;
        $user->save();
        //update from temp_tbl_journal_voucher for debiter
        $debtempjv = TblTempJournalVoucher::where('tempjv_deb_id',$user->usrprf_type_id)->where('tempjv_deb_role',$user->usrprf_role)->get();
        if($debtempjv)
        {
            foreach($debtempjv as $list)
            {
                $list->tempjv_debiter = $request->act_name;
                $list->save();
            }
        }

        //update from temp_tbl_journal_voucher for crediter
        $credtempjv = TblTempJournalVoucher::where('tempjv_cred_id',$user->usrprf_type_id)->where('tempjv_cred_role',$user->usrprf_role)->get();
        if($credtempjv)
        {
            foreach($credtempjv as $list)
            {
                $list->tempjv_crediter = $request->act_name;
                $list->save();                
            }
        }
        return response()->json(["status"=>200]); 
        
    }
   public function delete(Request $request)
   {
       $id = $request->id;
       $expenditure = TblBankProfile::find($id);
       $expenditure->bankprf_status = 'N';
       $expenditure->save();
       //delete from user table
       $user = TblUserProfile::where('bankprf_type_id',$id)->where('bankprf_role','Bank Account')->first();
       $user->bankprf_user_status = 'N';
       $user->save();
       return response()->json(["status"=>200]);
   }
    public function bank_de_active(request $request)
    {
        $id=$request->id;
        $status=TblBankProfile::find($id);
        $status->bankprf_active_status="De Active";
        $status->save();
        return response()->json(["status"=>200]);
    }

   public function bank_active(request $request)
   {
       $id=$request->id;

       $status=TblBankProfile::find($id);
       $status->bankprf_active_status="Active";
       $status->save();
       return response()->json(["status"=>200]);

   }
    public function bankaccountprofilereport(Request $request)
    {
        $rpt_data = TblBusinessDetails::latest('id')->first();
       
        return view('reports.bankaccountprofilereport',compact('rpt_data',));
    }
    public function fetchbankaccountprofilereport(Request $request)
    {
        $output="";
        $branch="";
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();    
        $bankaccount = DB::table('tbl_bank_profiles')
        ->where('tbl_bank_profiles.bankprf_status','Y')
        ->select('tbl_bank_profiles.*')
        ->orderBy('tbl_bank_profiles.bankprf_act_name', 'asc') // Add this line to sort by emp_name in ascending order
        ->get();
           
        
        $output='<table id="example" class="table-sm table-condensed" style="width:100%">
        <thead style="background-color:lightgray;color:black">
            <tr style="padding: 1px;">
                <th class="text-left" style="padding: 1px;">Sr#</th>
                <th class="text-left" style="padding: 1px;">Business Account Name</th>
                <th class="text-left" style="padding: 1px;">Account Title</th>
                <th class="text-left" style="padding: 1px;">Contact#</th>
                <th class="text-right" style="padding: 1px;">Balance</th>
            </tr>
        </thead>
        <tbody>';
        $balance = 0;
        $totalbalances = 0;
        if($bankaccount->count()>0)
        {
            foreach($bankaccount as $key=>$list)
            {
                $balance =  DB::table('tbl_bank_accounts')
                ->where('bankaccount_id',$list->id)
                ->sum('balance');
                $totalbalances +=$balance;
                $sr=$key+1;
                $output .='<tr style="padding: 1px;">
                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->bankprf_act_name.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->bankprf_person_name.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->bankprf_contact.'</td>
                <td class="text-right" style="padding: 1px;">'.number_format($balance, 2, '.', ',').'</td>
                ';
                $output.='</tr>';
            }
            $output .='<tr style="padding: 1px;">
            <th class="text-right" style="padding: 1px;"></th>
                <th class="text-left" style="padding: 1px;">Total Balances</th>
                <th class="text-right" style="padding: 1px;"></th>
                <th class="text-right" style="padding: 1px;"></th>
                <th class="text-right" style="padding: 1px;">'.number_format($totalbalances, 2, '.', ',').'</th>
            </tr>';
        }else{
            $output .='<tr><td colspan="6"><center>No record found...!</center></td></tr>';  
        }
        $output .='</tbody></table>';
        $total=$bankaccount->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'branch'=>$branch,
            'rpt_data'=>$rpt_data,
            'role'=>$role,
            'branch_name'=>$branch_name,
            'storename'=>$storename,
            'rpt_name'=>'Bank Account Profile List'
        ]);
        
    }
    
}
