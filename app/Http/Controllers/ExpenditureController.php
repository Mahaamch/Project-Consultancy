<?php

namespace App\Http\Controllers;

use App\Models\TblInvoiceNo;
use App\Models\TblExpenditure;
use App\Models\TblExpenseAccount;
use App\Models\User;
use App\Models\TblUserProfile;
use App\Models\Area;
use App\Models\TblBusinessDetails;
use Carbon\Carbon;
use App\Models\TblTempJournalVoucher;
use App\Models\TblJournalVoucher;
use App\Models\TblBranch;
use App\Models\TblSaleStore;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use PDF;


class ExpenditureController extends Controller
{
    public function index()
    {
        
        $mytime = Carbon::now()->format('Y-m-d');
        return view('expenditures.index',compact('mytime'));
    }
    public function store(Request $request)
    {
         //duplication check for business account branchwise
            $duplication = TblExpenditure::where('expd_bussiness_name',$request->bussiness_name)->count();
            
            $duplicationcnic = TblExpenditure::where('expd_cnic',$request->cnic)->where('expd_status','Y')->latest('id')->first();
            $duplicationemail = TblExpenditure::where('expd_email',$request->email)->where('expd_status','Y')->latest('id')->first();
            $duplicationcontact = TblExpenditure::where('expd_contact',$request->contact)->where('expd_status','Y')->count();
            $duplicationntn = TblExpenditure::where('expd_ntn',$request->ntn)->where('expd_status','Y')->latest('id')->first();
            $duplicationsalestax = TblExpenditure::where('expd_sales_tax',$request->sales_tax)->where('expd_status','Y')->latest('id')->first();
            if($duplication > 0)
            {
                return response()->json(["status"=>201]);
            }
            if($duplicationcnic && !empty($duplicationcnic->expd_cnic))
            {
                return response()->json(["status"=>202]);
            }
    
            if($duplicationemail && !empty($duplicationemail->expd_email))
            {
    
                return response()->json(["status" => 203]);
            }
            if($duplicationntn && !empty($duplicationntn->expd_ntn))
            {
    
                return response()->json(["status" => 219]);
            }
            if($duplicationsalestax && !empty($duplicationsalestax->expd_sales_tax))
            {
    
                return response()->json(["status" => 220]);
            }
            if($duplicationcontact > 0)
            {
                return response()->json(["status"=>204]);
            }
        $count=TblInvoiceNo::count();
        if($count==0)
        { 
            $add_inv=new TblInvoiceNo;
            $add_inv->inv_expd_reg_no=1;
            $add_inv->save();
        }else if($count==1)
        {
            $add_inv=TblInvoiceNo::find(1);
            $add_inv->inv_expd_reg_no+=1;
            $add_inv->update();
        }
        $inv_no=TblInvoiceNo::select('inv_expd_reg_no')->first();
        //insert data into expenditure table
        $expenditure = new TblExpenditure();
        $expenditure->expd_user_id = Auth::user()->id;
        
        if ($request->filled('sales_tax') && $request->filled('ntn') && $request->sales_tax === $request->ntn) {
            return response()->json(["status" => 211]);
        }
        $expenditure->expd_title = $request->name;
        $expenditure->expd_address = $request->address;
        $expenditure->expd_contact = $request->contact;
        $expenditure->expd_sec_contact = $request->sec_contact;
        $expenditure->expd_cnic = $request->cnic;
        $expenditure->expd_short_name = $request->short_name;
        $expenditure->expd_district = $request->district;
        $expenditure->expd_sales_tax = $request->sales_tax;
        $expenditure->expd_bussiness_name = $request->bussiness_name;
        $expenditure->expd_tehsile = $request->tehsile;
        $expenditure->expd_email = $request->email;
        $expenditure->expd_area_id = $request->cust_area;
        $expenditure->expd_registeration_no = 'EXP-'.$inv_no->inv_expd_reg_no;
        $expenditure->expd_ptcl_no1 = $request->ptcl_no1;
        $expenditure->expd_ptcl_no2 = $request->ptcl_no2;
        $expenditure->expd_ntn = $request->ntn;
        $expenditure->expd_reg_date = $request->reg_date;
        $expenditure->expd_ref_note = $request->ref_note;
        $expenditure->expd_fbr_status = $request->fbr_status;
        $expenditure->expd_account_type = 'Expense Account';
        $expenditure->expd_status ='Y';
        $expenditure->expd_active_status ='Active';
        $expenditure->save();
            //add data into user table
            $user = new TblUserProfile();
            $user->usrprf_user_id = Auth::user()->id;
            $user->usrprf_account_type = 'Expense Account';
            $user->usrprf_name = $request->bussiness_name;
            $user->usrprf_user_status = 'Hybrid';
            $user->usrprf_role = 'Expense Account';
            $user->usrprf_type_id = $expenditure->id;
            $user->save();
        return response()->json(["status"=>200]);
    }
    public function fetchexpenditures(Request $request)
    {
        $expenditures = DB::table('tbl_expenditures')
                ->where('tbl_expenditures.expd_status','Y')
                ->select('tbl_expenditures.*')
                ->orderBy('tbl_expenditures.expd_bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
                ->get();
           
            // Split the store_id values into an array
        
        
        $output='';
        $balance = 0;
        $balancecount = 0;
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
         if($expenditures->count()>0)
         {
            foreach($expenditures as $key=>$list)
            {
                $balancecount =  DB::table('tbl_expense_accounts')
                ->where('expac_expd_id',$list->id)
                ->count();
                $balance =  DB::table('tbl_expense_accounts')
                ->where('expac_expd_id',$list->id)
                ->sum('expac_balance_amount');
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
                $output .='<tr style="padding: 1px;" class="lines">
                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->expd_bussiness_name.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->expd_title.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->expd_contact.'</td>
                <td class="text-right" style="padding: 1px;" class="text-right">'.number_format($balance, 2, '.', ',').'</td>
                <td class="text-left" style="padding: 1px;">'.$type.'</td>
                ';
                if ($list->id > 4)
                {
                    if ($list->expd_active_status == 'Active') {
                        
                        $output .= '<td class="text-left" style="padding: 1px;"> <a id="' . $list->id . '"    <span class="badge bg-success text-white exp_de_active" >Active</span></a> </td>';
                    } else {
                        $output .= ' <td class="text-left" style="padding: 1px;"><a  id="' . $list->id . '"  class="badge bg-danger text-white  exp_active">De Active</a> </td>';
                    }  
                }
                else
                {
                    $output .= '<td class="text-left" style="padding: 1px;"> <a onclick="expendituestatusupdate()" <span class="badge bg-success text-white" >Active</span></a> </td>';
                }
                
                $output .= '<td class="text-left" style="padding: 1px; right: 0; background-color: white;">
                <!-- Action buttons -->
                <div class="btn-group">
                    <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                        Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-left p-2">
                        <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#showmodal" title="" class="d-flex align-items-center text-primary showicon" data-original-title="Show Task">
                            <i class="fa fa-eye mr-2"></i> Show Expense
                        </a>';
                        if ($list->id > 4) {
                            $output .= '<a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#editmodal" title="" class="d-flex align-items-center text-success editicon" data-original-title="Edit Expense">
                                <i class="fa fa-edit mr-2"></i> Edit Expense
                            </a>';
                            if ($balance != 0) {
                                $output .= '<a href="#" data-toggle="tooltip" title="" class="d-flex align-items-center text-danger" data-original-title="Remove" onclick="expenseaccountdelete()">
                                    <i class="fa fa-trash mr-2"></i> Delete Expense
                                </a>';
                            } else {
                                $output .= '<a href="#" id="' . $list->id . '" data-toggle="tooltip" title="" class="d-flex align-items-center text-danger deleteicon" data-original-title="Remove">
                                    <i class="fa fa-trash mr-2"></i> Delete Expense
                                </a>';
                            }
                        } else {
                            $output .= '<a href="#" onclick="updaterecord()" title="" class="d-flex align-items-center text-success" data-original-title="Edit Expense">
                                <i class="fa fa-edit mr-2"></i> Edit Expense
                            </a>
                            <a href="#" onclick="deleterecord()" data-toggle="tooltip" title="" class="d-flex align-items-center text-danger" data-original-title="Remove">
                                <i class="fa fa-trash mr-2"></i> Delete Expense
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
    public function show(Request $request)
    {
        $id = $request->id;
        $expenditure = TblExpenditure::find($id);
        return response()->json([
            "expenditure"=>$expenditure,
        ]);
    }
    public function edit(Request $request)
    {
        $id = $request->id;
        $expenditure = TblExpenditure::find($id);
        return response()->json([
            "expenditure"=>$expenditure,
        ]);
    }
    public function update(Request $request)
    {
        $id = $request->expenditure_id;
       
            //duplication check for business account branchwise
            $duplication = TblExpenditure::where('expd_bussiness_name',$request->bussiness_name)->where('expd_status','Y')->where('id','!=',$id)->count();
            $duplicationcnic = TblExpenditure::where('expd_cnic',$request->cnic)->where('id','!=',$id)->where('expd_status','Y')->latest('id')->first();
            $duplicationemail = TblExpenditure::where('expd_email',$request->email)->where('id','!=',$id)->where('expd_status','Y')->latest('id')->first();
            $duplicationcontact = TblExpenditure::where('expd_contact',$request->contact)->where('id','!=',$id)->where('expd_status','Y')->count();
            $duplicationntn = TblExpenditure::where('expd_ntn',$request->contact)->where('id','!=',$id)->where('expd_status','Y')->latest('id')->first();
            $duplicationsalestax = TblExpenditure::where('expd_sales_tax',$request->contact)->where('id','!=',$id)->where('expd_status','Y')->latest('id')->first();
            if($duplication > 0)
            {
                return response()->json(["status"=>201]);
            }
            if($duplicationcnic && !empty($duplicationcnic->cnic))
            {
                return response()->json(["status"=>202]);
            }
            if($duplicationntn && !empty($duplicationntn->ntn))
            {
                return response()->json(["status"=>219]);
            }
            if($duplicationsalestax && !empty($duplicationsalestax->sales_tax))
            {
                return response()->json(["status"=>220]);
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
        $expenditure = TblExpenditure::find($id);
        //update from tbl_journal_voucher for debiter
        TblJournalVoucher::where('jv_debiter','=',$expenditure->expd_bussiness_name)->update(['jv_debiter' => $request->bussiness_name]);
        //update from tbl_journal_voucher for crediter
        TblJournalVoucher::where('jv_crediter','=',$expenditure->expd_bussiness_name)->update(['jv_crediter' => $request->bussiness_name]);
        
         if ($request->filled('expd_sales_tax') && $request->filled('expd_ntn') && $request->sales_tax === $request->ntn) {
            return response()->json(["status" => 211]);
        } 
        $expenditure->expd_title = $request->name;
        $expenditure->expd_address = $request->address;
        $expenditure->expd_contact = $request->contact;
        $expenditure->expd_sec_contact = $request->sec_contact;
        $expenditure->expd_cnic = $request->cnic;
        $expenditure->expd_short_name = $request->short_name;
        $expenditure->expd_district = $request->district;
        $expenditure->expd_sales_tax = $request->sales_tax;
        $expenditure->expd_bussiness_name = $request->bussiness_name;
        $expenditure->expd_tehsile = $request->tehsile;
        $expenditure->expd_email = $request->email;
        $expenditure->expd_registeration_no = $request->registeration_no;
        $expenditure->expd_ptcl_no1 = $request->ptcl_no1;
        $expenditure->expd_ptcl_no2 = $request->ptcl_no2;
        $expenditure->expd_ntn = $request->ntn;
        $expenditure->expd_reg_date = $request->reg_date;
        $expenditure->expd_ref_note = $request->ref_note;
        $expenditure->expd_fbr_status = $request->fbr_status;
        $expenditure->expd_account_type = 'Expense Account';
        $expenditure->save();
            //update from user table
        $user = TblUserProfile::where('usrprf_type_id',$id)->where('usrprf_role','Expense Account')->first();
     
        $user->usrprf_account_type = 'Expense Account';
        $user->usrprf_name = $request->bussiness_name;
        $user->save();
        //update from temp_tbl_journal_voucher for debiter
        $debtempjv = TblTempJournalVoucher::where('tempjv_deb_id',$user->usrprf_type_id)->where('tempjv_deb_role',$user->usrprf_role)->get();
        if($debtempjv)
        {
            foreach($debtempjv as $list)
            {
                $list->tempjv_debiter = $request->bussiness_name;
                $list->save();
            }
        }

        //update from temp_tbl_journal_voucher for crediter
        $credtempjv = TblTempJournalVoucher::where('tempjv_cred_id',$user->usrprf_type_id)->where('tempjv_cred_role',$user->usrprf_role)->get();
        if($credtempjv)
        {
            foreach($credtempjv as $list)
            {
                $list->tempjv_crediter = $request->bussiness_name;
                $list->save();                
            }
        }
        return response()->json(["status"=>200]);
    }
    public function delete(Request $request)
    {
        $id = $request->id;
        $expenditure = TblExpenditure::find($id);
        $expenditure->expd_status = 'N';
        $expenditure->save();
        //delete from user table
        $user = TblUserProfile::where('usrprf_type_id',$id)->where('usrprf_role','Expense Account')->first();
        $user->usrprf_status = 'N';
        $user->save();
        return response()->json(["status"=>200]);
    }

    public function expendituerregister(request $requets)
    {
        $count=TblInvoiceNo::count();
        if($count==0)
        { 
            $add_inv=new TblInvoiceNo;
            $add_inv->inv_expd_reg_no=1;
            $add_inv->save();
        }else if($count==1)
        {
            $add_inv=TblInvoiceNo::find(1);
            $add_inv->inv_expd_reg_no+=1;
            $add_inv->update();
        }
        $inv_no=TblInvoiceNo::select('inv_expd_reg_no')->first();
        return response()->json($inv_no);
    }

    public function exp_de_active (request $request)
    {
        $id=$request->id;

        $status=TblExpenditure::find($id);
        $status->expd_active_status="De Active";
        $status->save();
        return response()->json(["status"=>200]);

    }

    public function exp_active(request $request)
    {
        $id=$request->id;

        $status=TblExpenditure::find($id);
        $status->expd_active_status="Active";
        $status->save();
        return response()->json(["status"=>200]);

    }
    public function expenseacc()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        
            $accounts = DB::table('tbl_expenditures')
            ->where('tbl_expenditures.expd_status','Y')
            ->select('tbl_expenditures.*')
            ->orderBy('tbl_expenditures.expd_bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
            ->get();
        
        return view('expenditures.expenseacc',compact('mytime','accounts','branches'));
    }
    public function fetchexpenditureslist(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $totaldebit=0;
        $totalcredit=0;
        $expenditure_id = $request->account_id;
    
        $expenditures = "";
        $query = DB::table('tbl_expense_accounts')
        ->join('tbl_expenditures', 'tbl_expenditures.id', '=', 'tbl_expense_accounts.expac_expd_id')
        ->whereDate('tbl_expense_accounts.expac_date', '>=', $from)
        ->whereDate('tbl_expense_accounts.expac_date', '<=', $to)
        ->select('tbl_expense_accounts.*', 'tbl_expenditures.expac_bussiness_name');

        // Apply filters based on user role and input
       
        if ($expenditure_id) {
            $query->where('tbl_expense_accounts.expac_expd_id', '=', $expenditure_id);
        }

        $expenditures = $query->orderBy('tbl_expense_accounts.expac_date', 'asc')
            ->orderBy('tbl_expense_accounts.id', 'asc')
            ->get();
       
        $output='';
        if($expenditures->count()>0)
         {
        $output .='
        <table id="example" class="table-sm table-condensed" style="width:100%">
            <thead style="background-color:lightgray;color:black" class="lines">
                 <tr style="padding: 1px;" class="lines">
                     <th class="text-center" style="padding: 1px;">Sr#</th>
                     <th class="text-center" style="padding: 1px;">Date</th>
                     <th class="text-center" style="padding: 1px;">Invoice#</th>
                     <th class="text-center" style="padding: 1px;">Business Account Name.</th>
                     <th class="text-center" style="padding: 1px;">Debit</th>
                     <th class="text-center" style="padding: 1px;">Credit</th>
                     <th class="text-center" style="padding: 1px;">Pre Balance</th>
                     <th class="text-center" style="padding: 1px;">Net Balance</th>
                 </tr>
             </thead>
         <tbody>';   
         $pre_balance =0;
         $balance =0;
            foreach($expenditures as $key=>$list)
            {
                
                $cust_acc = TblExpenseAccount::where('expac_expd_id', '=', $list->exapac_expd_id)
                ->where(function ($query) use ($list) {
                    $query->where('expac_date', '<', $list->expac_date)
                        ->orWhere(function ($query) use ($list) {
                            $query->where('expac_date', '=', $list->expac_date)
                                ->where('id', '<', $list->id);
                        });
                })
                ->sum('expac_balance_amount');
                
                $pre_balance = $cust_acc;
                $balance = $list->expac_total_amount - $list->expac_paid_amount;
                $totaldebit+=$list->expac_total_amount;
                $totalcredit+=$list->expac_paid_amount;
                $sr=$key+1;
                
                $type='<span class="badge badge-primary">Credit</span>';
                if($list->expac_payment_type=="Debit")
                {
                    $type='<span class="badge badge-success">Debit</span>';
                }
            $sr=$key+1;
            $output .='<tr style="padding: 1px;" class="lines">
            <td class="text-left" style="padding: 1px;">'.$sr.'</td>
            <td class="text-left" style="padding: 1px;">'.date('d-m-Y', strtotime($list->expac_date)).'</td>
            <td class="text-left" style="padding: 1px;">'.$list->expac_invoice_no.'</td>
             <td class="text-left" style="padding: 1px;">'.$list->expac_bussiness_name.'</td>
             <td class="text-right" style="padding: 1px;">'.number_format($list->expac_total_amount, 2, '.', ',').'</td>
             <td class="text-right" style="padding: 1px;">'.number_format($list->expac_paid_amount, 2, '.', ',').'</td>
             <td class="text-right" style="padding: 1px;">'.number_format($pre_balance, 2, '.', ',').'</td>
             <td class="text-right" style="padding: 1px;">'.number_format(($list->expac_balance_amount+$pre_balance), 2, '.', ',').'</td>
     
            </tr>';
            }
            $output .='<tr style="padding: 1px;" class="lines">
            <th class="text-left" style="padding: 1px;">Total</th>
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
         else {
            $output .= '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
 
        return response()->json($output);
    }
    public function expenseaccountprofilereport(Request $request)
    {
        $rpt_data = TblBusinessDetails::latest('id')->first();
       
       
        return view('reports.expenseaccountprofilereport',compact('rpt_data'));
    }
    public function fetchexpenseaccountprofilereport(Request $request)
    {
        $output="";
        $branch_id = $request->branch_id;
        $store_id = $request->store_id;
        $branch_name = TblBranch::where('id',$branch_id)->first();
        $storename = TblSaleStore::where('id',$store_id)->first();
        $branch="";
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();
        
                $expenseaccount = DB::table('tbl_expenditures')
                
                ->where('tbl_expenditures.expd_status','Y')
                ->select('tbl_expenditures.*')
                ->orderBy('tbl_expenditures.bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
                ->get();
            
            
       
        $output='<table id="example" class="table-sm table-condensed" style="width:100%">
        <thead style="background-color:lightgray;color:black" class="lines">
            <tr style="padding: 1px;" class="lines">
                <th class="text-left" style="padding: 1px;">Sr#</th>
                <th class="text-left" style="padding: 1px;">Business Account Name</th>
                <th class="text-left" style="padding: 1px;">Account Title</th>
                <th class="text-left" style="padding: 1px;">Contact#</th>
                <th class="text-right" style="padding: 1px;">Balance</th>
            </tr>
        </thead>
        <tbody class="lines">';
        $balance = 0;
        $totalbalances = 0;
        
        if($expenseaccount->count()>0)
        {
            foreach($expenseaccount as $key=>$list)
            {
                $balance =  DB::table('tbl_expense_accounts')
                ->where('expenditure_id',$list->id)
                ->sum('balance_amount');
                $totalbalances +=$balance;
                $sr=$key+1;
                $output .='<tr style="padding: 1px;" class="lines">
                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left" style="padding: 1px;white-space: normal">'.$list->bussiness_name.'</td>
                <td class="text-left" style="padding: 1px;white-space: normal">'.$list->title.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->contact.'</td>
                <td class="text-right" style="padding: 1px;">'.number_format($balance, 2, '.', ',').'</td>
                ';
                $output.='</tr>';
            }
            $output .='<tr style="padding: 1px;" class="lines">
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
        $total=$expenseaccount->count();
        return response()->json([
            'output'=>$output,
            'total'=>$total,
            'branch'=>$branch,
            'rpt_data'=>$rpt_data,
            'role'=>$role,
            'branch_name'=>$branch_name,
            'storename'=>$storename,
            'rpt_name'=>'Expense Account Profile List'
        ]);
        
    }
    public function downloadExpenseaccountPDF(Request $request)
    {
        $branch_id = $request->branch_id;
        $store_id = $request->store_id;
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            if($branch_id!="" && $store_id=="")
            {
                $expenseaccount = DB::table('tbl_expenditures')
                ->leftjoin('tbl_branches','tbl_branches.id','=','tbl_expenditures.branch_id')
                ->leftjoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_expenditures.store_id')
                ->where('tbl_expenditures.expd_status','Y')
                ->where('tbl_expenditures.branch_id',$branch_id)
                ->select('tbl_expenditures.*','tbl_branches.bran_name','tbl_sale_stores.name')
                ->orderBy('tbl_expenditures.bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
                ->limit(550)
                ->get();
            }
            elseif($branch_id!="" && $store_id!="")
            {
                $expenseaccount = DB::table('tbl_expenditures')
                ->leftjoin('tbl_branches','tbl_branches.id','=','tbl_expenditures.branch_id')
                ->leftjoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_expenditures.store_id')
                ->where('tbl_expenditures.expd_status','Y')
                ->where('tbl_expenditures.branch_id',$branch_id)
                ->where('tbl_expenditures.store_id',$store_id)
                ->select('tbl_expenditures.*','tbl_branches.bran_name','tbl_sale_stores.name')
                ->orderBy('tbl_expenditures.bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
                ->limit(550)
                ->get();
            }
            else
            {
                $expenseaccount = DB::table('tbl_expenditures')
                ->leftjoin('tbl_branches','tbl_branches.id','=','tbl_expenditures.branch_id')
                ->leftjoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_expenditures.store_id')
                ->where('tbl_expenditures.expd_status','Y')
                ->select('tbl_expenditures.*','tbl_branches.bran_name','tbl_sale_stores.name')
                ->orderBy('tbl_expenditures.bussiness_name', 'asc') // Add this line to sort by emp_name in ascending order
                ->limit(550)
                ->get();
            }
        }
        else
        {
            if($store_id!="")
            {
                // Split the store_id values into an array
                $storeIds = explode(',', Auth::user()->store_id);

                $expenseaccount = DB::table('tbl_expenditures')
                    ->leftJoin('tbl_branches','tbl_branches.id','=','tbl_expenditures.branch_id')
                    ->leftJoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_expenditures.store_id')
                    ->where('tbl_expenditures.expd_status','Y')
                    ->where(function($query) use ($storeIds) {
                        $query->whereIn('tbl_expenditures.store_id', $storeIds)
                            ->orWhereNull('tbl_expenditures.store_id');
                    })
                    ->where(function($query) {
                        $query->where('tbl_expenditures.branch_id', Auth::user()->branch_id)
                            ->orWhereNull('tbl_expenditures.branch_id');
                    })
                    ->select('tbl_expenditures.*','tbl_branches.bran_name','tbl_sale_stores.name')
                    ->orderBy('tbl_expenditures.bussiness_name', 'asc') // Add this line to sort by business_name in ascending order
                    ->limit(550)
                    ->get(); 
            }
            else
            {
                // Split the store_id values into an array
                $storeIds = explode(',', Auth::user()->store_id);

                $expenseaccount = DB::table('tbl_expenditures')
                    ->leftJoin('tbl_branches','tbl_branches.id','=','tbl_expenditures.branch_id')
                    ->leftJoin('tbl_sale_stores','tbl_sale_stores.id','=','tbl_expenditures.store_id')
                    ->where('tbl_expenditures.expd_status','Y')
                    ->where(function($query) use ($storeIds) {
                        $query->whereIn('tbl_expenditures.store_id', $storeIds)
                            ->orWhereNull('tbl_expenditures.store_id');
                    })
                    ->where(function($query) {
                        $query->where('tbl_expenditures.branch_id', Auth::user()->branch_id)
                            ->orWhereNull('tbl_expenditures.branch_id');
                    })
                    ->select('tbl_expenditures.*','tbl_branches.bran_name','tbl_sale_stores.name')
                    ->orderBy('tbl_expenditures.bussiness_name', 'asc') // Add this line to sort by business_name in ascending order
                    ->limit(550)
                    ->get(); 
            }
              
        }
       
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $pdf = PDF::loadView('pdf.expenseaccount_list', ['expenseaccount' => $expenseaccount,'rpt_data'=>$rpt_data]);

        return $pdf->download('expenseaccount_report.pdf');
    }
}
