<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\TblUserProfile;
use App\Models\TblBusinessDetails;
use App\Models\TblCustomerAccount;
use App\Models\SupplierAccount;
use App\Models\TblEmployeeAccount;
use App\Models\TblTransporterAccount;
use App\Models\TblLabourAccount;
use App\Models\TblInvoiceNo;
use App\Models\TblCustomer;
use App\Models\TblEmployee;
use App\Models\TblJournalVoucher;
use App\Models\TblTempJournalVoucher;
use App\Models\TblCashFlow;
use App\Models\TblBankProfile;
use App\Models\TblExpenseAccount;
use App\Models\TblCashAccountProfile;
use App\Models\TblCashAccount;
use App\Models\TblBankAccount;
use App\Models\TblExpenditure;
use App\Models\TblPaymentType;
use App\Models\TblRevenueAccount;
use App\Models\TblMarketManager;
use App\Models\TblSalesMan;
use App\Models\TblBank;
use App\Models\TblRevenueProfile;
use App\Models\TblGeneralLedger;
use App\Models\TblSalesmanAccount;
use App\Models\TblBranch;
use App\Models\TblMarketmanagerAccount;
use App\Models\TblTempExpenseDetail;
use App\Models\TblAccessControl;
use App\Models\TblExpenseDetail;
use Illuminate\Support\Facades\DB;
use Milon\Barcode\DNS1D;

class JournalVoucherController extends Controller
{
    public function index()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $firstDayOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
        
            $user = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_name','!=','Purchase Account')
            ->where('usrprf_name','!=','Sales')
            ->where('usrprf_name','!=','walk_in_customer')
            ->orderBy('usrprf_name', 'asc')
            ->get();
            
        
       
        $payment_type = TblPaymentType::where('status','Y')->orderBy('type_name', 'asc')->get();
        $bank = TblBank::where('bank_status','Y')->orderBy('bank_name', 'asc')->get();
        return view('journals.index',compact('mytime','user','payment_type','bank','firstDayOfMonth'));
    }
    public function transferpayment()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        
            $user = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_name','!=','Purchase Account')
            ->where('usrprf_name','!=','Sales')
            ->where('usrprf_name','!=','Counter Sale')
            ->where('usrprf_name','!=','walk_in_customer')
            ->orderBy('usrprf_name', 'asc')
            ->get();
            
        $payment_type = TblPaymentType::where('status','Y')->orderBy('type_name', 'asc')->get();
        $bank = TblBank::where('bank_status','Y')->orderBy('bank_name', 'asc')->get();
        //Access Control Work
        $moduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_modules','tbl_modules.id','=','tbl_access_controls.acs_mod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_modules.id',8)
        ->select('tbl_access_controls.acs_status','tbl_modules.mod_name','tbl_access_controls.acs_role')
        ->get();
        //Sub Module Access Control
        $submoduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_sub_modules','tbl_sub_modules.id','=','tbl_access_controls.acs_smod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_sub_modules.smod_mod_id',8)
        ->whereIn('tbl_sub_modules.smod_name',['Cash Paid','Cash Received'])
        ->select('tbl_access_controls.acs_status','tbl_sub_modules.smod_name','tbl_access_controls.acs_role')
        ->get();
        return view('journals.transferpayment',compact('mytime','user','payment_type','bank','moduleaccess','submoduleaccess'));
    }
    public function jvadjustment()
    {
        $mytime = Carbon::now()->format('Y-m-d');
       
            $user = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_name','!=','Purchase Account')
            ->where('usrprf_name','!=','Sales')
            ->where('usrprf_name','!=','walk_in_customer')
            ->orderBy('usrprf_name', 'asc')
            ->get();
            
        $payment_type = TblPaymentType::where('status','Y')->orderBy('type_name', 'asc')->get();
        $bank = TblBank::where('bank_status','Y')->orderBy('bank_name', 'asc')->get();
        //Access Control Work
        $moduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_modules','tbl_modules.id','=','tbl_access_controls.acs_mod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_modules.id',8)
        ->select('tbl_access_controls.acs_status','tbl_modules.mod_name','tbl_access_controls.acs_role')
        ->get();
        //Sub Module Access Control
        $submoduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_sub_modules','tbl_sub_modules.id','=','tbl_access_controls.acs_smod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_sub_modules.smod_mod_id',8)
        ->whereIn('tbl_sub_modules.smod_name',['Cash Paid','Cash Received'])
        ->select('tbl_access_controls.acs_status','tbl_sub_modules.smod_name','tbl_access_controls.acs_role')
        ->get();
        return view('journals.jvadjustment',compact('mytime','user','payment_type','bank','moduleaccess','submoduleaccess'));
    }
    public function journalvoucher()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $user = TblUserProfile::where('usrprf_user_status','Hybrid')->where('usrprf_active_status','Y')->get();
        $payment_type = TblPaymentType::where('status','Y')->get();
        $bank = TblBank::where('bank_status','Y')->get();
        return view('journals.journalvoucher',compact('mytime','user','payment_type','bank'));
    }
    public function fetchdebiterdata(Request $request)
    {
        $user = TblUserProfile::where('id',$request->deb_user_id)->first();
        return response()->json($user);
    }
    public function fetchcrediterdata(Request $request)
    {
        $user = TblUserProfile::where('id',$request->cred_user_id)->first();
        return response()->json($user);
    }
    public function transactionno()
    {
       $count=TblInvoiceNo::count();
       if($count==0)
       { 
        $add_inv=new InvoiceNo;
        $add_inv->inv_jv_no=1;
        $add_inv->save();
       }else if($count==1)
       {
        $add_inv=TblInvoiceNo::find(1);
        $add_inv->inv_jv_no+=1;
        $add_inv->update();
       }
       $inv_no=TblInvoiceNo::select('inv_jv_no')->first();
       return response()->json($inv_no);
    }
    public function store(Request $request)
    {
        $payment_type="";
        $paymentinstrumentnumber="";
        $bank="";
        $branchcode="";

        $cred_user_id="";
        $credit_id="";
        $credit_role="";

        $deb_user_id = "";
        $debiter_id = "";
        $debiter_role = "";
        
        if($request->transaction_type == 'Cash Paid')
        {
            if($request->amount > $request->crediter_balance)
            {
                return response()->json(["status"=>205]);
            }
        }
        elseif($request->transaction_type == 'Bank Paid')
        {
            if($request->amount > $request->crediterbalance)
            {
                return response()->json(["status"=>205]);
            }
        }
        if($request->transaction_type == 'Cash Paid' || $request->transaction_type == 'Cash Received' || $request->transaction_type == 'Bank Received' || $request->transaction_type == 'Bank Paid')
        {
            $payment_type = $request->cashpayment_type;
            $paymentinstrumentnumber = $request->cashpaymentinstrumentnumber;
            $bank = $request->cashbank;
            $branchcode = $request->cashbranchcode;
        }
        if($request->transaction_type == 'Cash Paid')
        {
                $cred_user_id = $request->cashcred_user_id;
                $credit_id = $request->cashcredit_id;
                $credit_role = $request->cashcredit_role;

                $deb_user_id = $request->deb_user_id;
                $debiter_id = $request->debiter_id;
                $debiter_role = $request->debiter_role;
        }
        if($request->transaction_type == 'Cash Received')
        {
                $deb_user_id = $request->cashdeb_user_id;
                $debiter_id = $request->cashdebiter_id;
                $debiter_role = $request->cashdebiter_role;

                $cred_user_id = $request->cred_user_id;
                $credit_id = $request->credit_id;
                $credit_role = $request->credit_role;
        }
        if($request->transaction_type == 'Bank Received')
        {
                $deb_user_id = $request->bankdeb_user_id;
                $debiter_id = $request->bankdebiter_id;
                $debiter_role = $request->bankdebiter_role;

                $cred_user_id = $request->cred_user_id;
                $credit_id = $request->credit_id;
                $credit_role = $request->credit_role;
        }
        if($request->transaction_type == 'Bank Paid')
        {
                $cred_user_id = $request->bankcred_user_id;
                $credit_id = $request->bankcredit_id;
                $credit_role = $request->bankcredit_role;

                $deb_user_id = $request->deb_user_id;
                $debiter_id = $request->debiter_id;
                $debiter_role = $request->debiter_role;
        }
        if($request->transaction_type == 'Payment' || $request->transaction_type == 'PMT Adjustment')
        {
            $payment_type = $request->payment_type;
            $paymentinstrumentnumber = $request->paymentinstrumentnumber;
            $bank = $request->bank;

            $cred_user_id = $request->cred_user_id;
            $credit_id = $request->credit_id;
            $credit_role = $request->credit_role;

            $deb_user_id = $request->deb_user_id;
            $debiter_id = $request->debiter_id;
            $debiter_role = $request->debiter_role;

        }
        if($debiter_id == NULL)
        {
            return response()->json(["status"=>202]);
        }
        elseif($credit_id == NULL)
        {
            return response()->json(["status"=>203]);
        }
        //check debit and credit account holder should not be same
        if ($debiter_id == $credit_id && $debiter_role == $credit_role) 
        {
            return response()->json(["status"=>201]);
        }
        else
        {
            
            

            // Check if there's an existing invoice number for the branch
            $invoiceNo = TblInvoiceNo::first();
            if($request->transaction_type == 'Payment')
            {
                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->inv_jv_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->inv_jv_no++;
                    $invoiceNo->save();
                }
    
                $invoice_no =  'PMT-' . $invoiceNo->inv_jv_no;
            }
            elseif($request->transaction_type == 'PMT Adjustment')
            {
                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->jv_adjustment_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->jv_adjustment_no++;
                    $invoiceNo->save();
                }
    
                $invoice_no = 'PMT-ADJ-' . $invoiceNo->jv_adjustment_no;
            }
            elseif($request->transaction_type == 'Cash Received')
            {
                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->inv_cashreceived_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->inv_cashreceived_no++;
                    $invoiceNo->save();
                }
    
                $invoice_no = 'CR-' . $invoiceNo->inv_cashreceived_no;
            }
            elseif($request->transaction_type == 'Cash Paid')
            {
                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->inv_cashpaid_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->inv_cashpaid_no++;
                    $invoiceNo->save();
                }
    
                $invoice_no = 'CP-' . $invoiceNo->inv_cashpaid_no;
            }
            elseif($request->transaction_type == 'Bank Received')
            {
                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->inv_bankreceived_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->inv_bankreceived_no++;
                    $invoiceNo->save();
                }
    
                $invoice_no =  'BR-' . $invoiceNo->inv_bankreceived_no;
            }
            elseif($request->transaction_type == 'Bank Paid')
            {
                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->inv_bankpaid_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->inv_bankpaid_no++;
                    $invoiceNo->save();
                }
    
                $invoice_no ='BP-' . $invoiceNo->inv_bankpaid_no;
            }

            
            //add data into jounal voucher table
            $journals = new TblTempJournalVoucher();
            $journals->tempjv_invoice_no = $invoice_no;
            $journals->tempjv_date = $request->date;
            
            
            //save debiter name
            if($debiter_role == 'Student')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->tempjv_debiter = $user->usrprf_name;
            }
            
            else if($debiter_role == 'Employee')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Employee')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->tempjv_debiter = $user->usrprf_name;
            }
            
            else if($debiter_role == 'Expense Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->tempjv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->tempjv_debiter = $user->usrprf_name;
                
            }
            else if($debiter_role == 'Bank Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->tempjv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Revenue Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Revenue Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->tempjv_debiter = $user->usrprf_name;
            }
            
            //save crediter name
            if($credit_role == 'Student')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->tempjv_crediter = $user->usrprf_name;
            }
            
            else if($credit_role == 'Expense Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->tempjv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->tempjv_crediter = $user->usrprf_name;
                
            }
            else if($credit_role == 'Bank Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->tempjv_crediter = $user->usrprf_name;
            }
            
            $journals->tempjv_deb_id = $debiter_id;
            $journals->tempjv_cred_id = $credit_id;
            $journals->tempjv_deb_role = $debiter_role;
            $journals->tempjv_cred_role = $credit_role;
            $journals->tempjv_cash_type = $request->cash_type;
            $journals->tempjv_transaction_type = $request->transaction_type;
            $journals->tempjv_payment_type = $payment_type;
            $journals->tempjv_bank = $bank;
            $journals->tempjv_paymentinstrumentno = $paymentinstrumentnumber;
            $journals->tempjv_description = $request->description;
            if($request->cash_type == 'Both')
            {
                $journals->tempjv_dep_name = $request->dep_name;
                $journals->tempjv_dep_cnic = $request->dep_cnic;
                $journals->tempjv_depositer_contact = $request->depositer_contact;
            }
            
            $journals->tempjv_amount = number_format($request->amount, 2, '.', '');
            $journals->tempjv_status = $request->transaction_type;
            $journals->tempjv_approval = 'N';
            $journals->tempjv_user_id = Auth::user()->id;
            $journals->save();
            $journalvoucherdata = TblTempJournalVoucher::where('tempjv_invoice_no',$journals->tempjv_invoice_no)->first();
            $rpt_data = TblBusinessDetails::latest('id')->first();
            $enteryuser = User::where('id',$journalvoucherdata->tempjv_user_id)->first();
            $invoice = '
                <div class="container printreceipt">
                    <div class="myDiv">
                        <center>
                            <div class="mb-3">
                                <div id="comp_logo_name">
                                    <h2 class="pt-0 mt-3"><strong>' . ( $rpt_data->Bus_Name ?? 'Technic Mentors') . '</strong></h2>
                                </div>
                                <div id="comp_logo_name">';
                                    $invoice .= '<h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>'.$journalvoucherdata->jv_transaction_type.' Voucher</strong></h4>';
                                    
                                    
                                $invoice .= '</div>
                            </div>
                        </center>
                        <hr>
                            <div class="row" style="height: 100%;">
                            <div class="col-md-6" style="border-right: 1px solid black; height: 100%;">
                                <p class="d-flex justify-content-between">
                                    <span><b>Invoice#&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_invoice_no . '</span>
                                </p>
                                <p class="d-flex justify-content-between" style="margin-top:-20px">
                                    <span><b>Entry User:&nbsp;&nbsp;</b></span>
                                    <span>' . ($enteryuser->name ?? '--') . '</span>
                                </p>
                                <p class="d-flex justify-content-between" style="margin-top:-20px">
                                    <span><b>Amount:&nbsp;&nbsp;</b></span>
                                    <span>' . ($journalvoucherdata->tempjv_amount ?? '--') . '</span>
                                </p>
                                <p class="d-flex justify-content-between" style="margin-top:-20px">
                                    <span><b>Invoice Status:&nbsp;&nbsp;</b></span>
                                    <span>' . ($journalvoucherdata->tempjv_approval === 'Y' ? 'Finalized' : 'Not Finalized'). '</span>
                                </p>
                                
                                
                                
                            </div>
                            <div class="col-md-5">
                                <p class="d-flex justify-content-between" >
                                    <span><b>Voucher Type:&nbsp;&nbsp;</b></span>
                                    <span>' . ($journalvoucherdata->tempjv_transaction_type ?? '--') . '</span>
                                </p>
                            
                                
                                <p class="d-flex justify-content-between" style="margin-top:-20px">
                                    <span><b>Date:&nbsp;&nbsp;</b></span>
                                    <span>' . Carbon::parse($journalvoucherdata->tempjv_date)->format('d-M-Y') . '</span>
                                </p>
                                <p class="d-flex justify-content-between" style="margin-top:-20px">
                                    <span><b>Payment Instrument#&nbsp;&nbsp;</b></span>
                                    <span>' . ($journalvoucherdata->tempjv_paymentinstrumentno ?? '--') . '</span>
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-11">
                                <p class="d-flex">
                                    <span><b>Debiter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_debiter . '</span>
                                </p>
                            </div>
                            <div class="col-md-11">
                                <p class="d-flex" style="margin-top:-20px">
                                    <span><b>Crediter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_crediter . '</span>
                                </p>
                            </div>
                        </div>



                        <table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Description</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">
                            <tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' . ($journalvoucherdata->tempjv_description ?? '--') . '</td>
                    </tr>';
                    $invoice .= '</tbody>
                    </table>
                    <hr>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>' . DNS1D::getBarcodeSVG($journalvoucherdata->tempjv_invoice_no, "C128", 1.4, 50) . '</center>
                    </div>
                    <center>
                        <div class="col-xl-12 mx-auto mt-2">
                            <h5 class="m-0">Thank you for your visit</h5>
                            <h6 class="m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="m-0">Technic Mentors | +923111122144</h6>
                        </div>
                    </center>
                </div>
                <br>
                <center>
                    <a class="btn btn-light text-capitalize border-0" onclick="printA4();" data-mdb-ripple-color="dark">
                        <i class="fas fa-print text-primary"></i> Print
                    </a>
                </center>
            </div>';

            return response()->json([
                "status"=>200,
                "invoice"=>$invoice,
            ]);
            
        }
    }
    public function fetchjournalvouchlist(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $status = $request->status;
        $type = $request->type;
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        $role = Auth::user()->role;
        $user_branch_id = Auth::user()->branch_id;

        $query = TblTempJournalVoucher::query();

        // Apply default condition for 'approval' column
        if (!$status) {
            $status = 'N';
        }

        if ($role === 'Admin' || $role === 'Super Admin' || $role === 'Manager') {
            if ($from && $to) {
                $query->whereDate('tempjv_date', '>=', $from)
                    ->whereDate('tempjv_date', '<=', $to)
                    ->where('tempjv_cancel_status', '=', 'N');
            } else {
                $query->whereDate('tempjv_date', '=', $mytime)
                ->where('tempjv_cancel_status', '=', 'N');
            }
            if ($type) {
                $query->where('tempjv_transaction_type', $type)
                ->where('tempjv_cancel_status', '=', 'N');
            }

            $query->where('tempjv_approval', $status)
            ->where('tempjv_cancel_status', '=', 'N');
        } else {
            if ($from && $to) {
                $query->whereDate('tempjv_date', '>=', $from)
                    ->whereDate('tempjv_date', '<=', $to)
                    ->where('tempjv_cancel_status', '=', 'N');
            } else {
                $query->whereDate('tempjv_date', '=', $mytime)
                ->where('tempjv_cancel_status', '=', 'N');
            }

            $query->where('tempjv_approval', $status)->where('tempjv_ancel_status', '=', 'N');
        }
    
        $journalvoucherlist = $query->get();
        //Access Control Work
        $moduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_modules','tbl_modules.id','=','tbl_access_controls.acs_mod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_modules.id',8)
        ->select('tbl_access_controls.acs_status','tbl_modules.mod_name','tbl_access_controls.acs_role')
        ->get();
        //Sub Module Access Control
        $submoduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_sub_modules','tbl_sub_modules.id','=','tbl_access_controls.acs_smod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_sub_modules.smod_mod_id',8)
        ->whereIn('tbl_sub_modules.smod_name',['Payment Invoices Approval'])
        ->select('tbl_access_controls.acs_status','tbl_sub_modules.smod_name','tbl_access_controls.acs_role')
        ->get();
        if ($journalvoucherlist->count() > 0) {
            $output .= '<table id="example" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black" >
                <tr style="padding: 1px;" >
                    <th class="text-center" style="padding: 1px;">Sr#</th>
                    <th class="text-center" style="padding: 1px;">Date</th>
                    <th class="text-center" style="padding: 1px;">Invoice#</th>
                    <th class="text-center" style="padding: 1px;">Debit Account</th>
                    <th class="text-center" style="padding: 1px;">Credit Account</th>
                    <th class="text-center" style="padding: 1px;" class="text-right">Amount</th>
                    <th class="text-center" style="padding: 1px;">Voucher Type</th>
                    <th class="text-center" style="padding: 1px;">Action</th>
                </tr>
            </thead>
            <tbody>';

            foreach ($journalvoucherlist as $key => $list) {
                $sr = $key + 1;
                $approvalcancelbutton = TblTempJournalVoucher::where('tempjv_invoice_no',$list->tempjv_invoice_no)->where('tempjv_approval','N')->count();
                $output .= '<tr style="padding: 1px;" >
                    <td class="text-left" style="padding: 1px;">' . $sr . '</td>
                    <td class="text-left" style="padding: 1px;">' . Carbon::parse($list->tempjv_date)->format('d-M-Y') . '</td>
                    <td class="text-left" style="padding: 1px;">' . $list->tempjv_invoice_no . '</td>
                    <td class="text-left" style="padding: 1px;">' . $list->tempjv_debiter . '</td>
                    <td class="text-left" style="padding: 1px;">' . $list->tempjv_crediter . '</td>
                    <th class="text-left" style="padding: 1px;">' . number_format($list->tempjv_amount, 2, '.', ',') . '</th>
                    <td class="text-left" style="padding: 1px;">' . $list->tempjv_transaction_type . '</td>
                    
                    <td class="text-left" style="padding: 1px;">
                        <!-- Action buttons dropdown -->
                        <div class="btn-group">
                            <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                                Actions
                            </button>
                            <div class="dropdown-menu dropdown-menu-left p-2">
                                <!-- Show Task action -->
                                <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#showmodal" title="Show Task" class="d-flex align-items-center text-primary showicon" data-original-title="Show Task">
                                    <i class="fa fa-eye mr-2"></i> Show Payment State
                                </a>
                                
                                <!-- Show Invoice action -->
                                <a href="#" id="' . $list->id . '" class="d-flex align-items-center text-danger showinvoiceicon " data-toggle="modal" data-target="#showinvoicemodal" title="Show Invoice">
                                    <i class="fas fa-file-invoice mr-2"></i> Show Invoice
                                </a>';

                                // Check for authorization and approval
                                if (Auth::user()->id == 2 || $role == 'Super Admin') {
                                    if ($list->tempjv_approval == 'N') {
                                        $output .= '<a href="#" id="' . $list->id . '" class="d-flex align-items-center text-success jvapproval " data-toggle="modal" data-target="#jvapproval" title="Approve Invoice">
                                            <i class="fas fa-file-invoice mr-2"></i> Approve Invoice
                                        </a>';
                                    }
                                } else {
                                    foreach($moduleaccess as $module) {
                                        if ($module->mod_name == 'Accounts' && $module->mod_status == 'Active') {
                                            foreach($submoduleaccess as $submodule) {
                                                if ($submodule->smod_name == 'JV Invoices Approval' && $submodule->smod_status == 'Active') {
                                                    if ($list->smod_approval == 'N') {
                                                        $output .= '<a href="#" id="' . $list->id . '" class="d-flex align-items-center text-success jvapproval " data-toggle="modal" data-target="#jvapproval" title="Approve Invoice">
                                                            <i class="fas fa-file-invoice mr-2"></i> Approve Invoice
                                                        </a>';
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }

                                // Cancel Invoice action
                                if ($role == 'Admin' || $role == 'Super Admin') {
                                    if ($approvalcancelbutton != 0) {
                                        $output .= '<a href="#" id="' . $list->id . '" class="d-flex align-items-center text-danger cancelicon " data-toggle="modal" data-target="#cancelinvoice" title="Cancel Task">
                                            <i class="fa fa-times mr-2"></i> Cancel Invoice
                                        </a>';
                                    }
                                }
                                
                            $output .= '</div>
                        </div>
                    </td>

                </tr>';
            }

            $output .= '</tbody></table>';
            echo $output;
        } else {
            echo '<h4 class="text-center text-secondary my-5">No record present in the database for this Date range!</h4>';
        }
    }


    public function show(Request $request)
    {
        $id = $request->id;
        $journalvoucher = TblTempJournalVoucher::find($id);
        $invoice="";
        if($journalvoucher->tempjv_expense_status === 'Y')
        {
            $detaildata = TblTempExpenseDetail::where('tempexpd_invoice_no',$journalvoucher->tempjv_invoice_no)->where('tempexpd_status','Y')->get();
            $totalexpenseamount=0;
            $invoice .= '<table style="border: 1px solid black;width: 90%;">
                                    <thead style="padding: 1px;border: 1px solid black;">
                                        <tr style="padding: 1px;border: 1px solid black;">
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Sr#</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Expense Account</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Narration</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody style="padding: 1px;border: 1px solid black;">';
    
                                    foreach ($detaildata as $key => $list) {
                                    $sr = $key + 1;
                                    $petty_cashaccount = TblExpenditure::where('id',$list->tempexpd_acc_id)->first();
                                    $totalexpenseamount +=$list->tempexpd_amount;
                                    $invoice .= '<tr style="padding: 1px;border: 1px solid black;">
                                    <td style="padding: 1px;border: 1px solid black;">' . $sr . '</td>
                                    <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .$petty_cashaccount->expd_bussiness_name . '</td>
                                    <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .($list->tempexpd_description ?? '--') . '</td>
                                    <td style="padding: 1px;border: 1px solid black;">' . number_format($list->tempexpd_amount, 2, '.', '') . '</td>
                                    </tr>';
                                }
    
                            $invoice .= '
                            <tr style="padding: 1px;border: 1px solid black;">
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Total</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">'.number_format($totalexpenseamount, 2, '.', '').'</th>
                                        </tr>
                            </tbody></table>';
        }
        
        return response()->json([
            "journalvoucher"=>$journalvoucher,
            "invoice"=>$invoice,
        ]);
    }
    public function showprepostjvinvoice(Request $request)
    {
            $id = $request->id;
            $journalvoucherdata = TblTempJournalVoucher::find($id);
            $rpt_data = TblBusinessDetails::latest('id')->first();
            $totalexpenseamount=0;
            if($journalvoucherdata->tempjv_expense_status === 'Y')
            {
                $detaildata = TblTempExpenseDetail::where('tempexpd_invoice_no',$journalvoucherdata->tempjv_invoice_no)->where('tempexpd_status','Y')->get();
            }
            $invoice="";
            $invoice .= '
                <div class="container printreceipt">
                    <div class="myDiv">
                        <center>
                            <div class="mb-3">
                                <div id="comp_logo_name">
                                    <h2 class="pt-0 mt-3"><strong>' . ( $rpt_data->Bus_Name ?? 'Technic Mentors') . '</strong></h2>
                                </div>
                                <div id="comp_logo_name">
                                    <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>'.$journalvoucherdata->tempjv_transaction_type.' Voucher</strong></h4>
                                </div>
                            </div>
                        </center>
                        <hr>
                        <div class="row" style="height: 100%;">
                            <div class="col-md-6" style="border-right: 1px solid black; height: 100%;">
                                <p ><span><b>Invoice# </b></span>' . ($journalvoucherdata->tempjv_invoice_no) . '</p>
                                <p style="margin-top:-20px"><span><b>Date:&nbsp;&nbsp;</b></span>' . Carbon::parse($journalvoucherdata->tempjv_date)->format('d-M-Y') . '</p>
                                
                                <p style="margin-top:-20px"><span><b>Amount:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->tempjv_amount ?? '--') . '</p>
                                                                <p style="margin-top:-20px"><span><b>Invoice Status:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->tempjv_approval === 'Y' ? 'Finalized' : 'Not Finalized') . '</p>
                                </div>
                                <div class="col-md-6">
                                <p><span><b>Voucher Type:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->tempjv_transaction_type ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Entery User:&nbsp;&nbsp;</b></span>' . ($enteryuser->name ?? '--') . '</p>
                                
                                <p style="margin-top:-20px"><span><b>Payment Instrument#&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->tempjv_paymentinstrumentno ?? '--') . '</p>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-11">
                                <p class="d-flex">
                                    <span><b>Debiter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_debiter . '</span>
                                </p>
                            </div>
                            <div class="col-md-11">
                                <p class="d-flex" style="margin-top:-20px">
                                    <span><b>Crediter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_crediter . '</span>
                                </p>
                            </div>
                        </div>';

                        if($journalvoucherdata->tempjv_expense_status === 'Y')
                        {
                            $invoice .= '<table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Sr#</th>
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Expense Accounts</th>
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Narration</th>
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Amount</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">';

                            foreach ($detaildata as $key => $list) {
                            $sr = $key + 1;
                            $totalexpenseamount +=$list->tempexpd_amount;
                            $petty_cashaccount = TblExpenditure::where('id',$list->tempexpd_acc_id)->first();
                            $invoice .= '<tr style="padding: 1px;border: 1px solid black;">
                            <td style="padding: 1px;border: 1px solid black;">' . $sr . '</td>
                            <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .$petty_cashaccount->expd_bussiness_name . '</td>
                            <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .($list->tempexpd_description ?? '--') . '</td>
                            <td style="padding: 1px;border: 1px solid black;">' . number_format($list->tempexpd_amount, 2, '.', '') . '</td>
                            </tr>';
                            }

                            $invoice .= '
                            <tr style="padding: 1px;border: 1px solid black;">
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Total</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">'.number_format($totalexpenseamount, 2, '.', '').'</th>
                                        </tr>
                            </tbody></table>';
                        }
                        
                         $invoice .= '<br><table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Description</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">
                            <tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' . ($journalvoucherdata->tempjv_description ?? '--') . '</td>
                    </tr>';
                    $invoice .= '</tbody>
                    </table>
                    <hr>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>' . DNS1D::getBarcodeSVG($journalvoucherdata->tempjv_invoice_no, "C128", 1.4, 50) . '</center>
                    </div>
                    <center>
                        <div class="col-xl-12 mx-auto mt-2">
                            <h5 class="m-0">Thank you for your visit</h5>
                            <h6 class="m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="m-0">Technic Mentors | +923111122144</h6>
                        </div>
                    </center>
                </div>
                <br>
                <center>
                    <a class="btn btn-light text-capitalize border-0" onclick="printA4();" data-mdb-ripple-color="dark">
                        <i class="fas fa-print text-primary"></i> Print
                    </a>
                </center>
            </div>';
        return response()->json([
            "invoice"=>$invoice,
        ]);
    }
    public function jvapprovaldetail(Request $request)
    {
        $id = $request->id;
        $journalvoucher = TblTempJournalVoucher::find($id);
        $invoice="";
        if($journalvoucher->tempjv_expense_status === 'Y')
        {
            $detaildata = TblTempExpenseDetail::where('tempexpd_invoice_no',$journalvoucher->tempjv_invoice_no)->where('tempexpd_status','Y')->get();
            $totalexpenseamount=0;
            $invoice .= '<table style="border: 1px solid black;width: 100%;">
                                    <thead style="padding: 1px;border: 1px solid black;">
                                        <tr style="padding: 1px;border: 1px solid black;">
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Sr#</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Expense Account</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Narration</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody style="padding: 1px;border: 1px solid black;">';
    
                                    foreach ($detaildata as $key => $list) {
                                    $sr = $key + 1;
                                    $totalexpenseamount +=$list->tempexpd_amount;
                                    $petty_cashaccount = TblExpenditure::where('id',$list->tempexpd_acc_id)->first();
                                    $invoice .= '<tr style="padding: 1px;border: 1px solid black;">
                                    <td style="padding: 1px;border: 1px solid black;">' . $sr . '</td>
                                    <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .$petty_cashaccount->expd_bussiness_name . '</td>
                                    <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .($list->tempexpd_description ?? '--') . '</td>
                                    <td style="padding: 1px;border: 1px solid black;">' . number_format($list->tempexpd_amount, 2, '.', '') . '</td>
                                    </tr>';
                                }
    
                            $invoice .= '
                            <tr style="padding: 1px;border: 1px solid black;">
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Total</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">'.number_format($totalexpenseamount, 2, '.', '').'</th>
                                        </tr>
                            </tbody></table>';
        }
        return response()->json([
            "journalvoucher"=>$journalvoucher,
            "invoice"=>$invoice,
        ]);
    }
    public function jvapproved(Request $request)
    {
        $credit_role = $request->cred_role;
        $debiter_role = $request->deb_role;
        $credit_id = $request->cred_id;
        $debiter_id = $request->deb_id;

        //get data from temp tbl journal voucher
        $tempjv = TblTempJournalVoucher::where('tempjv_invoice_no',$request->invoice_no)->where('tempjv_approval','N')->first();
        //get daily cash balance
        $dailycashbalance = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        
        
        //insert data into tbl_journal_voucher
        $journalvoucher = new TblJournalVoucher();
        $journalvoucher->jv_invoice_no = $tempjv->tempjv_invoice_no;
        $journalvoucher->jv_deb_id = $tempjv->tempjv_deb_id;
        $journalvoucher->jv_cred_id = $tempjv->tempjv_cred_id;
        $journalvoucher->jv_deb_role = $tempjv->tempjv_deb_role;
        $journalvoucher->jv_cred_role = $tempjv->tempjv_cred_role;
        $journalvoucher->jv_date = Carbon::now()->format('Y-m-d');
        $journalvoucher->jv_transaction_type = $tempjv->tempjv_transaction_type;
        $journalvoucher->jv_debiter = $tempjv->tempjv_debiter;
        $journalvoucher->jv_crediter = $tempjv->tempjv_crediter;
        $journalvoucher->jv_cash_type = $tempjv->tempjv_cash_type;
        $journalvoucher->jv_payment_type = $tempjv->tempjv_payment_type;
        $journalvoucher->jv_paymentinstrumentno = $tempjv->tempjv_paymentinstrumentno;
        $journalvoucher->jv_bank = $tempjv->tempjv_bank;
        $journalvoucher->jv_dep_name = $tempjv->tempjv_dep_name;
        $journalvoucher->jv_dep_cnic = $tempjv->tempjv_dep_cnic;
        $journalvoucher->jv_depositer_contact = $tempjv->tempjv_depositer_contact;
        $journalvoucher->jv_branchcode = $tempjv->tempjv_branchcode;
        $journalvoucher->jv_description = $tempjv->tempjv_description;
        $journalvoucher->jv_amount = $tempjv->tempjv_amount;
        $journalvoucher->jv_status = 'Y';
        $journalvoucher->jv_approval = 'Y';
        $journalvoucher->jv_user_id = Auth::user()->id;
        $journalvoucher->jv_branch_id = $tempjv->tempjv_branch_id;
        $journalvoucher->jv_expense_status = $tempjv->tempjv_expense_status;
        $journalvoucher->save();
        //update its approval status
        $tempjv->tempjv_approval = 'Y';
        $tempjv->save();
        if($journalvoucher->jv_expense_status === 'Y')
        {
            //get data from tempexepnse detail
            $tempexpensedetail = TblTempExpenseDetail::where('tempexpd_invoice_no',$journalvoucher->jv_invoice_no)->where('tempexpd_status','Y')->get();
            foreach($tempexpensedetail as $list)
            {
                //insert into expense detail
                $expensedetail = new TblExpenseDetail();
                $expensedetail->expd_user_id = Auth::user()->id;
                $expensedetail->expd_expense_id = $list->tempexpd_expense_id;
                $expensedetail->expd_invoice_no = $list->tempexpd_invoice_no;
                $expensedetail->expd_description = $list->tempexpd_description;
                $expensedetail->expd_amount = $list->tempexpd_amount;
                $expensedetail->expd_status = $list->tempexpd_status;
                $expensedetail->save();
            }

        }
        //insert data into accounts
        //(1)-if debiter is customer 
        if ($credit_role == 'Student' && $debiter_role == 'Student')
        {
            //add data into customer account table for credit (Customer is Crediter cash out)
            $customer_account = new TblCustomerAccount();
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            // add data into customer account table for debit (Customer is Debiter Cash in )
            $customer_account = new TblCustomerAccount();
            $customer_account->custac_branch_id = $tempjv->branch_id;
            $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_paid_amount = 0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();

            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save(); // when need ledger
            
        } 
        elseif($credit_role == 'Employee' && $debiter_role == 'Student')
        {
            //add data into employee account table for credit (Employee is crediter cash out)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $credit_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_withdrawl = 0;
            $employee_account->empac_income = number_format($request->amount, 2, '.', '');
            $employee_account->empac_payment_type = 'Credit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //add data into customer account table for debit (Customer is debiter cash in)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount =$request->amount;
            $customer_account->custac_paid_amount =  0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Student')
        {
                //add data into expense account table for credit (Expense Account is crediter cash out)
                $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $tempjv->branch_id;
                $expense_account->expac_expd_id = $credit_id;
                $expense_account->expac_total_amount = 0;
                $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $request->invoice_no;
                $expense_account->expac_payment_type = 'Credit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
                //add data into customer account table for credit (Customer is debiter cash in)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_paid_amount = 0;
                $customer_account->custac_payment_type = 'Debit';
                $customer_account->custac_invoice_no = $request->invoice_no;
                $customer_account->custac_cust_id = $debiter_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Debit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Credit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
                
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Student')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            //add data into customer account table for debit (Customer Account is debiter cash in)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_paid_amount = 0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Student')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $tempjv->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            //add data into customer account table for debit (Customer is debiter cash in)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_paid_amount = 0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = $request->amount - 0;
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        //(3)-if debiter is employee 
        if ($credit_role == 'Student' && $debiter_role == 'Employee')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Employee' && $debiter_role == 'Employee')
        {
            //add data into employee account table for credit (Employee Account is Crediter cash out)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $credit_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_withdrawl = 0;
            $employee_account->empac_income = number_format($request->amount, 2, '.', '');
            $employee_account->empac_payment_type = 'Credit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();
             
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Employee')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_branch_id = $tempjv->branch_id;;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Employee')
        {
            if($tempjv->transaction_type === 'Cash Paid')
            {
                //add data into cash account table for credit (Cash Account is crediter cash out)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_cashprf_id = $credit_id;
                $cash_account->cashac_total_bill_amount = 0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $request->invoice_no;
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
                //add data into employee account table for debit (Employee is debiter cash in)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $debiter_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $request->invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Debit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Credit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            else
            {
                //add data into cash account table for debit (Cash Account is crediter cash out)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_cashprf_id = $credit_id;
                $cash_account->cashac_total_bill_amount = 0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $request->invoice_no;
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
                //add data into employee account table for credit (Employee is debiter cash in)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $debiter_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');;
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $request->invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Debit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Credit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Employee')
        {
            
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $tempjv->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $tempjv->branch_id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        
        //(5)-if debiter is Expense Account
        if ($credit_role == 'Student' && $debiter_role == 'Expense Account')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            $customer_account->custacc_user_id = Auth::user()->id;
            $customer_account->custacc_branch_id = $tempjv->branch_id;
            $customer_account->custacc_total_bill_amount = 0;
            $customer_account->custacc_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custacc_payment_type = 'Credit';
            $customer_account->custacc_invoice_no = $request->invoice_no;
            $customer_account->custacc_cust_id = $credit_id;
            $customer_account->custacc_payment_method = 'By Cash';
            $customer_account->custacc_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custacc_date = $request->date;
            $customer_account->save();
            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_branch_id = $tempjv->branch_id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Employee' && $debiter_role == 'Expense Account')
        {
           //add data into employee account table for credit (Employee Account is Crediter cash out)
           $employee_account = new TblEmployeeAccount();
           $employee_account->empac_emp_id = $credit_id;
           $employee_account->empac_user_id = Auth::user()->id;
           $employee_account->empac_branch_id = $tempjv->branch_id;
           $employee_account->empac_withdrawl = 0;
           $employee_account->empac_income = number_format($request->amount, 2, '.', '');
           $employee_account->empac_payment_type = 'Credit';
           $employee_account->empac_invoice_no = $request->invoice_no;
           $employee_account->empac_processed_by = Auth::user()->name;
           $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
           $employee_account->empac_date = $request->date;
           $employee_account->save();
           //add data into expense account table for debit (Expense Account is debiter cash in)
           $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $tempjv->branch_id;
           $expense_account->expac_expd_id = $debiter_id;
           $expense_account->expac_total_amount =$request->amount;
           $expense_account->expac_paid_amount = 0;
           $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
           $expense_account->expac_invoice_no = $request->invoice_no;
           $expense_account->expac_payment_type = 'Debit';
           $expense_account->expac_date = $request->date;
           $expense_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Expense Account')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $tempjv->branch_id;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $tempjv->branch_id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Expense Account')
        {
              //add data into cash account table for credit (Cash Account is crediter cash out)
              $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $tempjv->branch_id;
              $cash_account->cashac_cashprf_id = $credit_id;
              $cash_account->cashac_total_bill_amount = 0;
              $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
              $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
              $cash_account->cashac_invoice_no = $request->invoice_no;
              $cash_account->cashac_payment_method = 'By Cash';
              $cash_account->cashac_payment_type = 'Credit';
              $cash_account->cashac_date = $request->date;
              $cash_account->save();

             //add data into expense account table for debit (Expense Account is debiter cash in)
             $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $tempjv->branch_id;
             $expense_account->expac_expd_id = $debiter_id;
             $expense_account->expac_total_amount =$request->amount;
             $expense_account->expac_paid_amount = 0;
             $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
             $expense_account->expac_invoice_no = $request->invoice_no;
             $expense_account->expac_payment_type = 'Debit';
             $expense_account->expac_date = $request->date;
             $expense_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Expense Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $tempjv->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $tempjv->branch_id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        //(6)if debiter is Cash Account Profile
        if ($credit_role == 'Student' && $debiter_role == 'Cash Account')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_branch_id = $tempjv->branch_id;
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Employee' && $debiter_role == 'Cash Account')
        {
            if($tempjv->transaction_type === 'Cash Paid')
            {
                //add data into employee account table for credit (Employee Account is Crediter cash out)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $credit_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $tempjv->branch_id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $request->invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                //add data into cash account table for debit (Cash Account is debiter cash in)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_cashprf_id = $debiter_id;
                $cash_account->cashac_total_bill_amount =0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $request->invoice_no;
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Debit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Credit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            else
            {
                //add data into employee account table for credit (Employee Account is Crediter cash out)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $credit_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $tempjv->branch_id;
                $employee_account->empac_withdrawl = 0;
                $employee_account->empac_income = number_format($request->amount, 2, '.', '');
                $employee_account->empac_payment_type = 'Credit';
                $employee_account->empac_invoice_no = $request->invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                //add data into cash account table for debit (Cash Account is debiter cash in)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_cashprf_id = $debiter_id;
                $cash_account->cashac_total_bill_amount =number_format($request->amount, 2, '.', '');
                $cash_account->cashac_paid_amount = 0;
                $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $request->invoice_no;
                $cash_account->cashac_payment_type = 'Debit';
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Debit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $tempjv->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journalvoucher->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Credit';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - $request->amount;
                $generalledger->save();
            }
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Cash Account')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $tempjv->branch_id;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Cash Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $tempjv->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();

            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $tempjv->branch_id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
         
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Cash Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $tempjv->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        //(7)if debiter is Bank Account Profile
        if ($credit_role == 'Student' && $debiter_role == 'Bank Account')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            $customer_account->user_id = Auth::user()->id;
            $customer_account->branch_id = $tempjv->branch_id;
            $customer_account->total_bill_amount = 0;
            $customer_account->paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->payment_type = 'Credit';
            $customer_account->cust_invoice_no = $request->invoice_no;
            $customer_account->cust_id = $credit_id;
            $customer_account->payment_method = 'By Cash';
            $customer_account->balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->cust_acc_date = $request->date;
            $customer_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $tempjv->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Employee' && $debiter_role == 'Bank Account')
        {
            //add data into employee account table for credit (Employee Account is Crediter cash out)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $credit_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $tempjv->branch_id;
            $employee_account->empac_withdrawl = 0;
            $employee_account->empac_income = number_format($request->amount, 2, '.', '');
            $employee_account->empac_payment_type = 'Credit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $tempjv->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Bank Account')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Bank Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->user_id = Auth::user()->id;
            $cash_account->branch_id = $tempjv->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->total_bill_amount = 0;
            $cash_account->paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->invoice_no = $request->invoice_no;
            $cash_account->payment_method = 'By Cash';
            $cash_account->payment_type = 'Credit';
            $cash_account->date = $request->date;
            $cash_account->save();

            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $tempjv->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Bank Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $tempjv->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $tempjv->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journalvoucher->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journalvoucher->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journalvoucher->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        $journalvoucherdata = TblJournalVoucher::where('jv_invoice_no',$tempjv->tempjv_invoice_no)->first();
            $rpt_data = TblBusinessDetails::latest('id')->first();
            $invoice="";
            $posteduser = User::where('id',Auth::user()->id)->first();
            $invoice = '
                <div class="container printreceipt">
                    <div class="myDiv">
                        <center>
                            <div class="mb-3">
                                <div id="comp_logo_name">
                                    <h2 class="pt-0 mt-3"><strong>' . ( $rpt_data->Bus_Name ?? 'Technic Mentors') . '</strong></h2>
                                </div>
                                <div id="comp_logo_name">
                                    <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>'.$journalvoucherdata->jv_transaction_type.' Voucher</strong></h4>
                                </div>
                            </div>
                        </center>
                        <hr>
                        <div class="row" style="height: 100%;">
                            <div class="col-md-6" style="border-right: 1px solid black; height: 100%;">
                                <p><span><b>Invoice# </b></span>' . ($journalvoucherdata->jv_invoice_no) . '</p>
                                <p style="margin-top:-20px"><span><b>Date:&nbsp;&nbsp;</b></span>' . Carbon::parse($journalvoucherdata->jv_date)->format('d-M-Y') . '</p>
                                <p style="margin-top:-20px"><span><b>Amount:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_amount ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Posted User:&nbsp;&nbsp;</b></span>' . ($posteduser->name ?? '--') . '</p>
                                
                                </div>
                                <div class="col-md-6">
                                <p><span><b>Voucher Type:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_transaction_type ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Payment Instrument#&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_paymentinstrumentno ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Entery User:&nbsp;&nbsp;</b></span>' . ($enteryuser->name ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Invoice Status:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_approval === 'Y' ? 'Finalized' : 'Not Finalized') . '</p>
                                
                                
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-11">
                                <p class="d-flex">
                                    <span><b>Debiter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->jv_debiter . '</span>
                                </p>
                            </div>
                            <div class="col-md-11">
                                <p class="d-flex" style="margin-top:-20px">
                                    <span><b>Crediter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->jv_crediter . '</span>
                                </p>
                            </div>
                        </div>
                        <table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Description</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">
                            <tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' . ($journalvoucherdata->jv_description ?? '--') . '</td>
                    </tr>';
                    $invoice .= '</tbody>
                    </table>
                    <hr>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>' . DNS1D::getBarcodeSVG($journalvoucherdata->jv_invoice_no, "C128", 1.4, 50) . '</center>
                    </div>
                    <center>
                        <div class="col-xl-12 mx-auto mt-2">
                            <h5 class="m-0">Thank you for your visit</h5>
                            <h6 class="m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="m-0">Technic Mentors | +923111122144</h6>
                        </div>
                    </center>
                </div>
                <br>
                <center>
                    <a class="btn btn-light text-capitalize border-0" onclick="printA4();" data-mdb-ripple-color="dark">
                        <i class="fas fa-print text-primary"></i> Print
                    </a>
                </center>
            </div>';
            return response()->json([
                "invoice"=>$invoice,
                "status"=>200
             ]);
    }
    public function showpostjvinvoice(Request $request)
    {
        $id = $request->id;
        $journalvoucherdata = TbljournalVoucher::find($id);
        $tempjv = TblTempJournalVoucher::where('tempjv_invoice_no',$journalvoucherdata->tempjv_invoice_no)->first();
        $rpt_data = TblBusinessDetails::latest('id')->first();
        if($tempjv)
        {
            $enteryuser = User::where('id',$tempjv->tempjv_user_id)->first();
        }
        $posteduser = User::where('id',$journalvoucherdata->jv_user_id)->first();
        if($journalvoucherdata->tempjv_expense_status === 'Y')
        {
            $detaildata = TblExpenseDetail::where('expdd_invoice_no',$journalvoucherdata->tempjv_invoice_no)->get();
            $totalexpenseamount=0;
        }
            $invoice="";
            $invoice .= '
                <div class="container printreceipt">
                    <div class="myDiv">
                        <center>
                            <div class="mb-3">
                                <div id="comp_logo_name">
                                    <h2 class="pt-0 mt-3"><strong>' . ( $rpt_data->Bus_Name ?? 'Technic Mentors') . '</strong></h2>
                                </div>';
                                /* if($branch)
                                {
                                   $invoice .= ' <div id="comp_logo_name">
                                    
                                    <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>'.$journalvoucherdata->jv_transaction_type.' Voucher</strong></h4>
                                </div>';
                                } */
                                
                            $invoice .= '</div>
                        </center>
                        <hr>
                        <div class="row" style="height: 100%;">
                            <div class="col-md-6" style="border-right: 1px solid black; height: 100%;">
                                <p><span><b>Invoice# </b></span>' . ($journalvoucherdata->jv_invoice_no) . '</p>
                                <p style="margin-top:-20px"><span><b>Date:&nbsp;&nbsp;</b></span>' . Carbon::parse($journalvoucherdata->tempjv_date)->format('d-M-Y') . '</p>
                                <p style="margin-top:-20px"><span><b>Amount:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_amount ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Entery User:&nbsp;&nbsp;</b></span>' . ($enteryuser->name ?? '--') . '</p>
                                
                                </div>
                                <div class="col-md-6">
                                <p ><span><b>Voucher Type:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_transaction_type ?? '--') . '</p>
                                    <p style="margin-top:-20px"><span><b>Payment Instrument#&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_paymentinstrumentno ?? '--') . '</p>
                                    
                                <p style="margin-top:-20px"><span><b>Posted User:&nbsp;&nbsp;</b></span>' . ($posteduser->name ?? '--') . '</p>
                                                                <p style="margin-top:-20px"><span><b>Invoice Status:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_approval === 'Y' ? 'Finalized' : 'Not Finalized') . '</p>
                                </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-11">
                                <p class="d-flex">
                                    <span><b>Debiter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->jv_debiter . '</span>
                                </p>
                            </div>
                            <div class="col-md-11">
                                <p class="d-flex" style="margin-top:-20px">
                                    <span><b>Crediter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->jv_crediter . '</span>
                                </p>
                            </div>
                        </div>';
                        if($journalvoucherdata->jv_expense_status === 'Y')
                        {
                            $invoice .= '<table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Sr#</th>
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Expense Account</th>
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Description</th>
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Amount</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">';
                            $petty_cashaccount="";
                            foreach ($detaildata as $key => $list) {
                            $sr = $key + 1;
                            $petty_cashaccount= TblExpenditure::where('id',$list->expdd_acc_id)->first();
                            $totalexpenseamount +=$list->expdd_amount;
                            $invoice .= '<tr style="padding: 1px;border: 1px solid black;">
                            <td style="padding: 1px;border: 1px solid black;">' . $sr . '</td>
                            <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' .$petty_cashaccount->expd_bussiness_name . '</td>
                            <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' .($list->expdd_idescription ?? '--') . '</td>
                            <td style="padding: 1px;border: 1px solid black;">' . number_format($list->expdd_iamount, 2, '.', '') . '</td>
                            </tr>';
                            }

                            $invoice .= '
                            <tr style="padding: 1px;border: 1px solid black;">
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Total</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">'.number_format($totalexpenseamount, 2, '.', '').'</th>
                                        </tr>
                            </tbody></table>';
                        }
                        $invoice .= '<br><table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Description</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">
                            <tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' . ($journalvoucherdata->jv_description ?? '--') . '</td>
                    </tr>';
                    $invoice .= '</tbody>
                    </table>
                    <hr>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>' . DNS1D::getBarcodeSVG($journalvoucherdata->jv_invoice_no, "C128", 1.4, 50) . '</center>
                    </div>
                    <center>
                        <div class="col-xl-12 mx-auto mt-2">
                            <h5 class="m-0">Thank you for your visit</h5>
                            <h6 class="m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="m-0">Technic Mentors | +923111122144</h6>
                        </div>
                    </center>
                </div>
                <br>
                <center>
                    <a class="btn btn-light text-capitalize border-0" onclick="printA4();" data-mdb-ripple-color="dark">
                        <i class="fas fa-print text-primary"></i> Print
                    </a>
                </center>
            </div>';
        return response()->json([
            "invoice"=>$invoice,
        ]);
    }
    public function editjv(Request $request, $id)
    {
        $tempjv = TblTempJournalVoucher::find($id);
        $mytime = Carbon::now()->format('Y-m-d');
        
            $user = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_name','!=','Purchase Account')
            ->where('usrprf_name','!=','Counter Sales')
            ->where('usrprf_name','!=','Sales')
            ->orderBy('usrprf_name', 'asc')
            ->get();

        
        $payment_type = TblPaymentType::where('status','Y')->orderBy('type_name', 'asc')->get();
        $bank = TblBank::where('bank_status','Y')->orderBy('bank_name', 'asc')->get();
        $debiter_area="";
        $debiter_balance="";
        if($tempjv->tempjv_deb_role == 'Student')
        {
            $debiter_area = DB::table('tbl_candidates')
            ->where('tbl_candidates.id',$tempjv->tempjv_deb_id)
            ->select('tbl_candidates.*')
            ->first();
            $debiter_balance = TblCustomerAccount::where('custac_cust_id',$tempjv->tempjv_deb_id)->sum('custac_balance');
        }
        
        else if($tempjv->tempjv_deb_role == 'Expense Account')
        {
            $debiter_balance = TblExpenseAccount::where('expac_expd_id',$tempjv->tempjv_deb_id)->sum('expac_balance_amount');
        }
        else if($tempjv->tempjv_deb_role == 'Cash Account')
        {
            $debiter_balance = TblCashAccount::where('cashac_cashprf_id',$tempjv->tempjv_deb_id)->sum('cashac_balance');
        }
        else if($tempjv->tempjv_deb_role == 'Bank Account')
        {
            $debiter_balance = TblBankAccount::where('bankac_bankprf_id',$tempjv->tempjv_deb_id)->sum('bankac_balance');
        }
        
        else if($tempjv->tempjv_deb_role == 'Employee')
        {
            $debiter_balance = TblEmployeeAccount::where('empac_emp_id',$tempjv->tempjv_deb_id)->sum('empac_balance');
        }
        // Combine the values for debiter
        $debiter_data =  (number_format($debiter_balance, 2, '.', ',') ?? '0');
        
        if($tempjv->tempjv_cred_role == 'Student')
        {
            $crediter_area = DB::table('tbl_candidates')
            ->where('tbl_candidates.id',$tempjv->tempjv_cred_id)
            ->select('tbl_candidates.cand_name')
            ->first();
            $crediter_balance = TblCustomerAccount::where('custac_cust_id',$tempjv->tempjv_cred_id)->sum('custac_balance');
        }
       
        else if($tempjv->tempjv_cred_role == 'Expense Account')
        {
            $crediter_balance = TblExpenseAccount::where('expac_expd_id',$tempjv->tempjv_cred_id)->sum('expac_balance_amount');
        }
        else if($tempjv->tempjv_cred_role == 'Cash Account')
        {
            $crediter_balance = TblCashAccount::where('cashac_cashprf_id',$tempjv->tempjv_cred_id)->sum('cashac_balance');
        }
        else if($tempjv->tempjv_cred_role == 'Bank Account')
        {
            $crediter_balance = TblBankAccount::where('bankac_bankprf_id',$tempjv->tempjv_cred_id)->sum('bankprf_balance');
        }
        
        else if($tempjv->tempjv_cred_role == 'Employee')
        {
            $crediter_balance = TblEmployeeAccount::where('empac_emp_id',$tempjv->tempjv_cred_id)->sum('empac_balance');
        }
        // Combine the values for crediter
        $crediter_data = (number_format($crediter_balance, 2, '.', ',') ?? '0');
        
        //Access Control Work
        $moduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_modules','tbl_modules.id','=','tbl_access_controls.acs_mod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_modules.id',8)
        ->select('tbl_access_controls.acs_status','tbl_modules.mod_name','tbl_access_controls.acs_role')
        ->get();
        //Sub Module Access Control
        $submoduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_sub_modules','tbl_sub_modules.id','=','tbl_access_controls.acs_smod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_sub_modules.smod_mod_id',8)
        ->whereIn('tbl_sub_modules.smod_name',['Cash Paid','Cash Received'])
        ->select('tbl_access_controls.acs_status','tbl_sub_modules.smod_name','tbl_access_controls.acs_role')
        ->get();

        return view('journals.editjv',compact('tempjv','mytime','user','payment_type','bank','debiter_area','debiter_balance','debiter_data','crediter_data','moduleaccess','submoduleaccess'));
    }
    
    public function updatejv(Request $request)
    {
        //get data from temp jv
        $tempjv = TblTempJournalVoucher::where('tempjv_invoice_no',$request->invoice_no)->first();
        $dailycashaccountbalance = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        if($request->transaction_type == 'Cash Paid')
        {
            if($request->amount > $dailycashaccountbalance)
            {
                return response()->json(["status"=>205]);
            }
        }
        
        //insert data into tbl_journal_voucher
        $payment_type="";
        $paymentinstrumentnumber="";
        $bank="";
        $branchcode="";

        $cred_user_id="";
        $credit_id="";
        $credit_role="";

        $deb_user_id = "";
        $debiter_id = "";
        $debiter_role = "";
        
        if($request->transaction_type == 'Cash Paid' || $request->transaction_type == 'Cash Received' || $request->transaction_type == 'Bank Received' || $request->transaction_type == 'Bank Paid')
        {
            $payment_type = $request->cashpayment_type;
            $paymentinstrumentnumber = $request->cashpaymentinstrumentnumber;
            $bank = $request->cashbank;
            $branchcode = $request->cashbranchcode;
        }
        if($request->transaction_type == 'Payment')
        {
            $payment_type = $request->payment_type;
            $paymentinstrumentnumber = $request->paymentinstrumentnumber;
            $bank = $request->bank;
            $branchcode = $request->branchcode;
        }
        if($request->transaction_type == 'Cash Received')
        {
            $deb_user_id = $request->cashdeb_user_id;
            $debiter_id = $request->cashdebiter_id;
            $debiter_role = $request->cashdebiter_role;

            $cred_user_id = $request->cred_user_id;
            $credit_id = $request->credit_id;
            $credit_role = $request->credit_role;
            
        }
        if($request->transaction_type == 'Cash Paid')
        {
            $cred_user_id = $request->cashcred_user_id;
            $credit_id = $request->cashcredit_id;
            $credit_role = $request->cashcredit_role;

            $deb_user_id = $request->deb_user_id;
            $debiter_id = $request->debiter_id;
            $debiter_role = $request->debiter_role;

        }
        
        
        if($request->transaction_type == 'Payment' || $request->transaction_type == 'PMT Adjustment' || $request->transaction_type == 'Bank Paid' || $request->transaction_type == 'Bank Received')
        {
            $cred_user_id = $request->cred_user_id;
            $credit_id = $request->credit_id;
            $credit_role = $request->credit_role;

            $deb_user_id = $request->deb_user_id;
            $debiter_id = $request->debiter_id;
            $debiter_role = $request->debiter_role;
        }
        
        if($debiter_id == NULL)
        {
            return response()->json(["status"=>202]);
        }
        elseif($credit_id == NULL)
        {
            return response()->json(["status"=>203]);
        }
        //check debit and credit account holder should not be same
        if ($debiter_id == $credit_id && $debiter_role == $credit_role) 
        {
            return response()->json(["status"=>201]);
        }
        $duplicatedata = TblJournalVoucher::where('jv_date',$request->date)
            ->where('jv_transaction_type','=',$request->transaction_type)
            ->where('jv_deb_id','=',$debiter_id)
            ->where('jv_cred_id','=',$credit_id)
            ->where('jv_deb_role',$debiter_role)
            ->where('jv_cred_role',$credit_role)
            ->where('jv_description',$request->description)
            ->count();
        $duplicateinvoicedata = TblJournalVoucher::where('jv_invoice_no',$request->invoice_no)
        ->count();
        if($duplicatedata > 0)
        {
            return response()->json(["status"=>204]);
        }
        elseif($duplicateinvoicedata > 0)
        {
            return response()->json(["status"=>206]);
        }
        else
        {
            //update approval status
            $tempjv->tempjv_approval ='Y';
            $tempjv->save();
            //add data into jounal voucher table
            $journals = new TblJournalVoucher();
            $journals->jv_invoice_no = $request->invoice_no;
            $journals->jv_date = $request->date;
            $journals->jv_deb_id = $debiter_id;
            $journals->jv_cred_id = $credit_id;
            $journals->jv_deb_role = $debiter_role;
            $journals->jv_cred_role = $credit_role;
            //save debiter name
            if($debiter_role == 'Student')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
           
            else if($debiter_role == 'Employee')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Employee')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            
            else if($debiter_role == 'Expense Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Bank Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Revenue Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Revenue Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
           
            //save crediter name
            if($credit_role == 'Student')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Employee')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Employee')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            
            else if($credit_role == 'Expense Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Bank Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Revenue Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Revenue Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            
            $journals->jv_cash_type = $request->cash_type;
            $journals->jv_transaction_type = $request->transaction_type;
            $journals->jv_payment_type = $payment_type;
            $journals->jv_bank = $bank;
            $journals->jv_paymentinstrumentno = $paymentinstrumentnumber;
            $journals->jv_description = $request->description;
            if($request->cash_type == 'Both')
            {
                $journals->jv_dep_name = $request->dep_name;
                $journals->jv_dep_cnic = $request->dep_cnic;
                $journals->jv_depositer_contact = $request->depositer_contact;
            }
            
            $journals->jv_amount = number_format($request->amount, 2, '.', '');
            $journals->jv_status = $request->transaction_type;
            $journals->jv_approval = 'Y';
            $journals->jv_user_id = Auth::user()->id;
            $journals->save();
        }
        //insert into accounts
        //(1)-if debiter is customer 
        if ($credit_role == 'Student' && $debiter_role == 'Student')
        {
            //add data into customer account table for credit (Customer is Crediter cash out)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            // add data into customer account table for debit (Customer is Debiter Cash in )
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_paid_amount = 0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        }
        
        elseif($credit_role == 'Employee' && $debiter_role == 'Student')
        {
            //add data into employee account table for credit (Employee is crediter cash out)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $credit_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_withdrawl = 0;
            $employee_account->empac_income = number_format($request->amount, 2, '.', '');
            $employee_account->empac_payment_type = 'Credit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //add data into customer account table for debit (Customer is debiter cash in)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount =$request->amount;
            $customer_account->custac_paid_amount =  0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Student')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into customer account table for debit (Customer is debiter cash in)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_paid_amount = 0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
                
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
            
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Student')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            //add data into customer account table for debit (Customer Account is debiter cash in)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_paid_amount = 0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Student')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            //add data into customer account table for debit (Customer is debiter cash in)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_paid_amount = 0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = $request->amount - 0;
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
      
        //(3)-if debiter is employee  
        if ($credit_role == 'Student' && $debiter_role == 'Employee')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Employee' && $debiter_role == 'Employee')
        {
            //add data into employee account table for credit (Employee Account is Crediter cash out)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $credit_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $request->branch_id;
            $employee_account->empac_withdrawl = 0;
            $employee_account->empac_income = number_format($request->amount, 2, '.', '');
            $employee_account->empac_payment_type = 'Credit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $request->branch_id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();
             
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Employee')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_expenditure_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Employee')
        {
            if($request->transaction_type == 'Cash Paid')
            {
                //add data into cash account table for credit (Cash Account is crediter cash out)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $request->branch_id;
                $cash_account->cashac_cashprf_id = $credit_id;
                $cash_account->cashac_total_bill_amount = 0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $request->invoice_no;
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
                //add data into employee account table for debit (Employee is debiter cash in)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $debiter_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $request->branch_id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $request->invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $request->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journals->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journals->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Debit';
                }
                $generalledger->transaction_type = $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $request->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journals->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journals->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Credit';
                }
                $generalledger->transaction_type = $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            else
            {
                //add data into cash account table for credit (Cash Account is crediter cash out)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_cashprf_id = $credit_id;
                $cash_account->cashac_total_bill_amount = 0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $request->invoice_no;
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
                //add data into employee account table for debit (Employee is debiter cash in)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $debiter_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $request->branch_id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $request->invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = $request->amount - 0;
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $request->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journals->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journals->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Debit';
                }
                $generalledger->transaction_type = $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $request->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journals->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journals->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Credit';
                }
                $generalledger->transaction_type = $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            
        
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Employee')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $request->branch_id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();

             
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        
        //(5)-if debiter is Expense Account
        if ($credit_role == 'Student' && $debiter_role == 'Expense Account')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $request->branch_id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Employee' && $debiter_role == 'Expense Account')
        {
           //add data into employee account table for credit (Employee Account is Crediter cash out)
           $employee_account = new TblEmployeeAccount();
           $employee_account->empac_emp_id = $credit_id;
           $employee_account->empac_user_id = Auth::user()->id;
           $employee_account->empac_branch_id = $request->branch_id;
           $employee_account->empac_withdrawl = 0;
           $employee_account->empac_income = number_format($request->amount, 2, '.', '');
           $employee_account->empac_payment_type = 'Credit';
           $employee_account->empac_invoice_no = $request->invoice_no;
           $employee_account->empac_processed_by = Auth::user()->name;
           $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
           $employee_account->empac_date = $request->date;
           $employee_account->save();
           //add data into expense account table for debit (Expense Account is debiter cash in)
           $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_branch_id = $request->branch_id;
           $expense_account->expac_expd_id = $debiter_id;
           $expense_account->expac_total_amount =$request->amount;
           $expense_account->expac_paid_amount = 0;
           $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
           $expense_account->expac_invoice_no = $request->invoice_no;
           $expense_account->expac_payment_type = 'Debit';
           $expense_account->expac_date = $request->date;
           $expense_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Expense Account')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Expense Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $request->branch_id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Expense Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_branch_id = $request->branch_id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        
        //(6)if debiter is Cash Account Profile
        if ($credit_role == 'Student' && $debiter_role == 'Cash Account')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_branch_id = $request->branch_id;
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $request->branch_id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Employee' && $debiter_role == 'Cash Account')
        {
            if($request->transaction_type == 'Cash Paid')
            {
                //add data into employee account table for credit (Employee Account is Crediter cash out)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $credit_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $request->branch_id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $request->invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                //add data into cash account table for debit (Cash Account is debiter cash in)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $request->branch_id;
                $cash_account->cashac_cashprf_id = $debiter_id;
                $cash_account->cashac_total_bill_amount =0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $request->invoice_no;
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $request->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journals->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journals->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Debit';
                }
                $generalledger->transaction_type = $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $request->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journals->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journals->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Credit';
                }
                $generalledger->transaction_type = $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            else
            {
                //add data into employee account table for credit (Employee Account is Crediter cash out)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $credit_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $request->branch_id;
                $employee_account->empac_withdrawl = 0;
                $employee_account->empac_income = number_format($request->amount, 2, '.', '');
                $employee_account->empac_payment_type = 'Credit';
                $employee_account->empac_invoice_no = $request->invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                //add data into cash account table for debit (Cash Account is debiter cash in)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $request->branch_id;
                $cash_account->cashac_cashprf_id = $debiter_id;
                $cash_account->cashac_total_bill_amount =number_format($request->amount, 2, '.', '');
                $cash_account->cashac_paid_amount = 0;
                $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $request->invoice_no;
                $cash_account->cashac_payment_type = 'Debit';
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $request->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journals->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journals->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Debit';
                }
                $generalledger->transaction_type = $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $request->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $request->invoice_no;
                $generalledger->date = $request->date;
                if($journals->jv_transaction_type === 'PMT Adjustment')
                {
                    $generalledger->type = $journals->jv_transaction_type;
                }
                else
                {
                    $generalledger->type = 'PMT Credit';
                }
                $generalledger->transaction_type = $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Cash Account')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $request->branch_id;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $request->branch_id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Cash Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $request->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();

            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $request->branch_id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            $generalledger->transaction_type = $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Cash Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $request->branch_id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        
        
        //(7)if debiter is Bank Account Profile
        if ($credit_role == 'Student' && $debiter_role == 'Bank Account')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_branch_id = $request->branch_id;
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $request->invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Employee' && $debiter_role == 'Bank Account')
        {
            //add data into employee account table for credit (Employee Account is Crediter cash out)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $credit_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $request->branch_id;
            $employee_account->empac_withdrawl = 0;
            $employee_account->empac_income = number_format($request->amount, 2, '.', '');
            $employee_account->empac_payment_type = 'Credit';
            $employee_account->empac_invoice_no = $request->invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Bank Account')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
            $expense_account->expac_user_id = Auth::user()->id;
            $expense_account->expac_branch_id = $request->branch_id;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $request->invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Bank Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $request->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $request->invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();

            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
         
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Bank Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $request->invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Debit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $request->invoice_no;
            $generalledger->date = $request->date;
            if($journals->jv_transaction_type === 'PMT Adjustment')
            {
                $generalledger->type = $journals->jv_transaction_type;
            }
            else
            {
                $generalledger->type = 'PMT Credit';
            }
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type = $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        
        //(8)if debiter is Revenue Account Profile
       
        
       
            $journalvoucherdata = TblJournalVoucher::where('jv_invoice_no',$journals->jv_invoice_no)->first();
            $rpt_data = TblBusinessDetails::latest('id')->first();
            $invoice="";
            $enteryuser = User::where('id',$tempjv->tempjv_user_id)->first();
            $posteduser = User::where('id',$journals->tempjv_user_id)->first();
            $invoice = '
                <div class="container printreceipt">
                    <div class="myDiv">
                        <center>
                            <div class="mb-3">
                                <div id="comp_logo_name">
                                    <h2 class="pt-0 mt-3"><strong>' . ( $rpt_data->Bus_Name ?? 'Technic Mentors') . '</strong></h2>
                                </div>
                                <div id="comp_logo_name">
                                    <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>'.$journalvoucherdata->jv_transaction_type.' Voucher</strong></h4>
                                </div>
                            </div>
                        </center>
                        <hr>
                        <div class="row" style="height: 100%;">
                            <div class="col-md-6" style="border-right: 1px solid black; height: 100%;">
                                <p><span><b>Invoice# </b></span>' . ($journalvoucherdata->jv_invoice_no) . '</p>
                                <p style="margin-top:-20px"><span><b>Date:&nbsp;&nbsp;</b></span>' . Carbon::parse($journalvoucherdata->jv_date)->format('d-M-Y') . '</p>
                                <p style="margin-top:-20px"><span><b>Amount:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_amount ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Entery User:&nbsp;&nbsp;</b></span>' . ($enteryuser->name ?? '--') . '</p>
                                
                                </div>
                                <div class="col-md-6">
                                <p><span><b>Voucher Type:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_transaction_type ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Payment Instrument#&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_paymentinstrumentno ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Posted User:&nbsp;&nbsp;</b></span>' . ($posteduser->name ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Invoice Status:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_approval === 'Y' ? 'Finalized' : 'Not Finalized') . '</p>
                                
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-11">
                                <p class="d-flex">
                                    <span><b>Debiter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->jv_debiter . '</span>
                                </p>
                            </div>
                            <div class="col-md-11">
                                <p class="d-flex" style="margin-top:-20px">
                                    <span><b>Crediter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->jv_crediter . '</span>
                                </p>
                            </div>
                        </div>
                        <table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Description</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">
                            <tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' . ($journalvoucherdata->description ?? '--') . '</td>
                    </tr>';
                    $invoice .= '</tbody>
                    </table>
                    <hr>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>' . DNS1D::getBarcodeSVG($journalvoucherdata->jv_invoice_no, "C128", 1.4, 50) . '</center>
                    </div>
                    <center>
                        <div class="col-xl-12 mx-auto mt-2">
                            <h5 class="m-0">Thank you for your visit</h5>
                            <h6 class="m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="m-0">Technic Mentors | +923111122144</h6>
                        </div>
                    </center>
                </div>
                <br>
                <center>
                    <a class="btn btn-light text-capitalize border-0" onclick="printA4();" data-mdb-ripple-color="dark">
                        <i class="fas fa-print text-primary"></i> Print
                    </a>
                </center>
            </div>';
         return response()->json([
            "invoice"=>$invoice,
            "status"=>200
         ]);


    }
    public function approvedpaymentlist()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $firstDayOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
        return view('journals.approvedpaymentlist',compact('mytime','firstDayOfMonth'));   
    }
    public function fetchapprovedpaymentlist(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $branch_id = $request->branch_id;
        $approvedpaymentslist ="";
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        
            if($from!='' && $to!='' )
            {
                $approvedpaymentslist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.jv_date','ASC')
                ->get();
            }
            else
            {
                $approvedpaymentslist = DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '=',$mytime)
                ->orderBy('tbl_journal_vouchers.jv_date','ASC')
                ->get();
            }
        
        
        if($approvedpaymentslist->count()>0)
            {
                $output .='<table id="example" class="display table-bordered table-sm" style="width:100%">
                <thead style="background-color:lightgray;color:black" >
                    <tr style="padding: 1px;" >
                        <th class="text-center" style="padding: 1px;">Sr#</th>
                        <th class="text-center" style="padding: 1px;">Date</th>
                        <th class="text-center" style="padding: 1px;">Invoice#</th>
                        <th class="text-center" style="padding: 1px;">Debit Account</th>
                        <th class="text-center" style="padding: 1px;">Credit Account</th>
                        <th class="text-center" style="padding: 1px;" class="text-right">Amount</th>
                        <th class="text-center" style="padding: 1px;">Voucher Type</th>
                        <th class="text-center" style="padding: 1px;">Action</th>
                    </tr>
                </thead>
                <tbody>';   
                foreach($approvedpaymentslist as $key=>$list)
                {
                $sr=$key+1;
                $output .='<tr style="padding: 1px;" >
                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left" style="padding: 1px;">'.Carbon::parse($list->jv_date)->format('d-M-Y').'</td>
                <td class="text-left" style="padding: 1px;">'.$list->jv_invoice_no.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->jv_debiter.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->jv_crediter.'</td>
                <th class="text-right" style="padding: 1px;" >'.number_format($list->jv_amount, 2, '.', ',').'</th>
                <td class="text-left" style="padding: 1px;">'.$list->jv_transaction_type.'</td>
                <td class="text-left" style="padding: 1px;">
                    <!-- Action buttons dropdown -->
                    <div class="btn-group">
                        <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                            Actions
                        </button>
                        <div class="dropdown-menu dropdown-menu-left p-2">
                            <!-- Show Task action -->
                            <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#showmodal" title="Show Task" class="d-flex align-items-center text-primary showicon" data-original-title="Show Task">
                                <i class="fa fa-eye mr-2"></i> Show Payment state
                            </a>
                            
                            <!-- Show Invoice action -->
                            <a href="#" id="' . $list->id . '" class="d-flex align-items-center text-danger showinvoiceicon" data-toggle="modal" data-target="#showinvoicemodal">
                                <i class="fas fa-file-invoice mr-2"></i> Show Invoice
                            </a>
                        </div>
                    </div>
                </td>

                </tr>';
                }
                $output .='</tbody></table>';
                echo $output;
            }
        else 
        {
            echo '<h4 class="text-center text-secondary my-5">No record present in the database for this Date range!</h4>';
        }
    }
    public function showapprovedpayment(Request $request)
    {
        $id = $request->id;
        $approvedpayment = TbljournalVoucher::find($id);
        $invoice="";
        if($approvedpayment->jv_expense_status === 'Y')
        {
            $detaildata = TblExpenseDetail::where('expdd_invoice_no',$approvedpayment->jv_invoice_no)->get();
            $totalexpenseamount=0;
            $invoice .= '<table style="border: 1px solid black;width: 90%;">
                                    <thead style="padding: 1px;border: 1px solid black;">
                                        <tr style="padding: 1px;border: 1px solid black;">
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Sr#</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Expense Account</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Narration</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody style="padding: 1px;border: 1px solid black;">';
    
                                    foreach ($detaildata as $key => $list) {
                                    $sr = $key + 1;
                                    $totalexpenseamount +=$list->amount;
                                    $expenseaccountname = TblExpenditure::where('id',$list->expdd_acc_id)->first();
                                    $invoice .= '<tr style="padding: 1px;border: 1px solid black;">
                                    <td style="padding: 1px;border: 1px solid black;">' . $sr . '</td>
                                    <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .$expenseaccountname->expd_bussiness_name . '</td>
                                    <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .($list->expdd_description ?? '--') . '</td>
                                    <td style="padding: 1px;border: 1px solid black;">' . number_format($list->expdd_amount, 2, '.', '') . '</td>
                                    </tr>';
                                }
    
                            $invoice .= '
                            <tr style="padding: 1px;border: 1px solid black;">
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">Total</th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                            <th style="font-size:14px;padding: 1px;border: 1px solid black;">'.number_format($totalexpenseamount, 2, '.', '').'</th>
                                        </tr>
                        </tbody></table>';
        }
        return response()->json([
            "approvedpayment"=>$approvedpayment,
            "invoice"=>$invoice,
        ]);
    }
/* ------------------------------------------------------------------------------------------------------ */
    //Reports
    public function journalreport()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $rpt_data = TblBusinessDetails::latest('id')->first();
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->orderBy('name', 'asc')
            ->get();
        }
        else
        {
            // Split the store_id values into an array
            $storeIds = explode(',', Auth::user()->store_id);
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->where(function($query) use ($storeIds) {
                $query->whereIn('tbl_user_profiles.store_id', $storeIds)
                    ->orWhereNull('tbl_user_profiles.store_id');
            })
            ->where(function($query) {
                $query->where('tbl_user_profiles.branch_id', Auth::user()->branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
        }
        $branches = TblBranch::where('bran_status','Y')->get();
        return view('reports.journalreport',compact('mytime','rpt_data','user','branches'));
    }
    public function fetchjournalreport(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $businessaccount_id = $request->businessaccount_id;
        $paymenttransfertype = $request->paymenttransfertype;
        $branch_id = $request->branch_id;
        $status = $request->status;
        $journalvoucherlist ="";
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        $branch="";
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $datefrom = Carbon::parse($request->from)->format('d-m-Y');
        $dateto = Carbon::parse($request->to)->format('d-m-Y');
        $branchname="";
        $accountname="";
        $voucherstatus="";
        $vouchertype="";
        $mytime = Carbon::now()->format('Y-m-d');
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            if($from!='' && $to!=''&& $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!=''&& $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!=''&& $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!=''&& $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!=''&& $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!=''&& $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!=''&& $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!=''&& $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
               ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!=''&& $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!=''&& $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!=''&& $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!=''&& $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!=''&& $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!=''&& $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            else
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.jv_date', '=',$mytime)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
        }
        else
        {
            $branch = TblBranch::where('id',Auth::user()->branch_id)->first();
            if($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else
            {
                $journalvoucherlist = DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '=',$mytime)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }      
        }
        if($businessaccount_id)
        {
            $accountname = $businessaccount_id;
        }
        if($branch_id)
        {
            $branchname = TblBranch::where('id',$branch_id)->first();
        }
        if($status === 'N')
        {
            $voucherstatus = 'Not Finalized';
        }   
        elseif($status === 'Y')
        {
            $voucherstatus = 'Finalized';
        }
        if($paymenttransfertype)
        {
            $vouchertype = $paymenttransfertype;
        }
        $output .='<table id="example" class="table-sm table-condensed" style="width:100%">
        <thead style="background-color:lightgray;color:black" >
            <tr style="padding: 1px;" >
                <th class="text-left" style="padding: 1px;" >Sr#</th>
                <th class="text-left" style="padding: 1px;" >Date</th>
                <th class="text-left" style="padding: 1px;" >Invoice#</th>
                <th class="text-left" style="padding: 1px;">Debit Account</th>
                <th class="text-left" style="padding: 1px;">Credit Account</th>
                <th class="text-right" style="padding: 1px;">Amount</th>
            </tr>
        </thead>
        <tbody >';
        $totaldebitamount=0;
        $totalcreditamount=0;
        if($journalvoucherlist->count()>0)
        {   
            foreach($journalvoucherlist as $key=>$list)
            {
            $sr=$key+1;
            $totaldebitamount+=$list->amount;
            $totalcreditamount+=$list->amount;
            $output .='<tr style="padding: 1px;" >
            <td class="text-left" style="padding: 1px;">'.$sr.'</td>
            <td class="text-left" style="padding: 1px;">'.Carbon::parse($list->date)->format('d-M-Y').'</td>
            <td class="text-left" style="padding: 1px;">'.$list->invoice_no.'</td>
            <td class="text-left" style="padding: 1px;white-space: normal">'.$list->debiter.'</td>
            <td class="text-left" style="padding: 1px;white-space: normal">'.$list->crediter.'</td>
            <td class="text-right" style="padding: 1px;">'.number_format($list->amount, 2, '.', ',').'</td>';
            
            $output .='</tr>';
            }
            $output .='<tr style="padding: 1px;" >
                    <th class="text-left" style="padding: 1px;" >Total</th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-right" style="padding: 1px;">'.number_format($totalcreditamount, 2, '.', ',').'</th>
                </tr>';
        }
        else
        {
            $output .='<tr><td colspan="6"><center>No record found...!</center></td></tr>';
        }
        $output .='</tbody></table>';
            
        
        return response()->json([
            'output'=>$output,
            'rpt_name'=>'All Payments Report',
            'branch'=>$branch,
            'rpt_data'=>$rpt_data,
            'role'=>$role,
            'accountname'=>$accountname,
            'branchname'=>$branchname,
            'voucherstatus'=>$voucherstatus,
            'vouchertype'=>$vouchertype,
            'datefrom'=>$datefrom,
            'dateto'=>$dateto,
        ]);
    }
    public function jvdebitreport()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $rpt_data = TblBusinessDetails::latest('id')->first();
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->orderBy('name', 'asc')
            ->get();
        }
        else
        {
            // Split the store_id values into an array
            $storeIds = explode(',', Auth::user()->store_id);
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->where(function($query) use ($storeIds) {
                $query->whereIn('tbl_user_profiles.store_id', $storeIds)
                    ->orWhereNull('tbl_user_profiles.store_id');
            })
            ->where(function($query) {
                $query->where('tbl_user_profiles.branch_id', Auth::user()->branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
        }
        $branches = TblBranch::where('bran_status','Y')->get();
        return view('reports.jvdebitreport',compact('mytime','rpt_data','user','branches'));
    }
    public function fetchjvdebitreport(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $businessaccount_id = $request->businessaccount_id;
        $paymenttransfertype = $request->paymenttransfertype;
        $branch_id = $request->branch_id;
        $status = $request->status;
        $journalvoucherlist ="";
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        $branch="";
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $datefrom = Carbon::parse($request->from)->format('d-m-Y');
        $dateto = Carbon::parse($request->to)->format('d-m-Y');
        $branchname="";
        $accountname="";
        $voucherstatus="";
        $vouchertype="";
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            if($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
        }
        else
        {
            $branch = TblBranch::where('id',Auth::user()->branch_id)->first();
            if($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval','=',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else
            {
                $journalvoucherlist = DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '=',$mytime)
                ->get();
            }
        }
        if($businessaccount_id)
        {
            $accountname = $businessaccount_id;
        }
        if($branch_id)
        {
            $branchname = TblBranch::where('id',$branch_id)->first();
        }
        if($status === 'N')
        {
            $voucherstatus = 'Not Finalized';
        }   
        elseif($status === 'Y')
        {
            $voucherstatus = 'Finalized';
        }
        if($paymenttransfertype)
        {
            $vouchertype = $paymenttransfertype;
        }
        
        $output .='<table id="example" class="table-sm table-condensed w-100 lnies">
        <thead >
            <tr >
                <th class="text-left">Sr#</th>
                <th class="text-left">Date</th>
                <th class="text-left">Invoice#</th>
                <th class="text-left">Debit Account</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody >';
        $totaldebitamount=0;
        if($journalvoucherlist->count()>0)
        {  
            foreach($journalvoucherlist as $key=>$list)
            {
            $sr=$key+1;
            $totaldebitamount+=$list->amount;
            $output .='<tr style="padding: 1px;" >
            <td  class="text-left" style="padding: 1px;">'.$sr.'</td>
            <td  class="text-left" style="padding: 1px;">'.Carbon::parse($list->date)->format('d-M-Y').'</td>
            <td  class="text-left" style="padding: 1px;">'.$list->invoice_no.'</td>
            <td  class="text-left" style="padding: 1px;">'.$list->debiter.'</td>
            <td class="text-right" style="padding: 1px;">'.number_format($list->amount, 2, '.', ',').'</td>
            ';
          
            $output .='</tr>';
            }
            $output .='<tr style="padding: 1px;" >
                    <th class="text-left" style="padding: 1px;" >Total</th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-right" style="padding: 1px;">'.number_format($totaldebitamount, 2, '.', ',').'</th>
                </tr>';
        }
        else
        {
            $output .='<tr><td colspan="5"><center>No record found...!</center></td></tr>';
        }
        $output .='</tbody><table>';
        return response()->json([
            'output'=>$output,
            'rpt_name'=>'JV Report Debit',
            'branch'=>$branch,
            'rpt_data'=>$rpt_data,
            'role'=>$role,
            'accountname'=>$accountname,
            'branchname'=>$branchname,
            'voucherstatus'=>$voucherstatus,
            'vouchertype'=>$vouchertype,
            'datefrom'=>$datefrom,
            'dateto'=>$dateto,
        ]);
    }
    public function jvcreditreport()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $rpt_data = TblBusinessDetails::latest('id')->first();
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->orderBy('name', 'asc')
            ->get();
        }
        else
        {
            // Split the store_id values into an array
            $storeIds = explode(',', Auth::user()->store_id);
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->where(function($query) use ($storeIds) {
                $query->whereIn('tbl_user_profiles.store_id', $storeIds)
                    ->orWhereNull('tbl_user_profiles.store_id');
            })
            ->where(function($query) {
                $query->where('tbl_user_profiles.branch_id', Auth::user()->branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
        }
        $branches = TblBranch::where('bran_status','Y')->get();
        return view('reports.jvcreditreport',compact('mytime','rpt_data','user','branches'));
    }
    public function fetchjvcreditreport(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $businessaccount_id = $request->businessaccount_id;
        $paymenttransfertype = $request->paymenttransfertype;
        $branch_id = $request->branch_id;
        $status = $request->status;
        $journalvoucherlist ="";
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        $branch="";
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $datefrom = Carbon::parse($request->from)->format('d-m-Y');
        $dateto = Carbon::parse($request->to)->format('d-m-Y');
        $branchname="";
        $accountname="";
        $voucherstatus="";
        $vouchertype="";
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            if($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
        }
        else
        {
            $branch = TblBranch::where('id',Auth::user()->branch_id)->first();
            if($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
           
            else if($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else
            {
                $journalvoucherlist = DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->whereDate('tbl_journal_vouchers.jv_date', '=',$mytime)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
        }

        if($businessaccount_id)
        {
            $accountname = $businessaccount_id;
        }
        if($branch_id)
        {
            $branchname = TblBranch::where('id',$branch_id)->first();
        }
        if($status === 'N')
        {
            $voucherstatus = 'Not Finalized';
        }   
        elseif($status === 'Y')
        {
            $voucherstatus = 'Finalized';
        }
        if($paymenttransfertype)
        {
            $vouchertype = $paymenttransfertype;
        }

        $output .='<table id="example" class="table-sm table-condensed w-100 lnies">
        <thead >
            <tr >
                <th class="text-left">Sr#</th>
                <th class="text-left">Date</th>
                <th class="text-left">Invoice#</th>
                <th class="text-left">Credit Account</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody >';   
        $totalcreditamount=0;
        if($journalvoucherlist->count()>0)
        {
            foreach($journalvoucherlist as $key=>$list)
            {
                $totalcreditamount+=$list->amount;
            $sr=$key+1;
            $output .='<tr style="padding: 1px;" >
            <td class="text-left" style="padding: 1px;">'.$sr.'</td>
            <td class="text-left" style="padding: 1px;">'.Carbon::parse($list->date)->format('d-M-Y').'</td>
            <td class="text-left" style="padding: 1px;">'.$list->invoice_no.'</td>
            <td class="text-left" style="padding: 1px;">'.$list->crediter.'</td>
            <td class="text-right" style="padding: 1px;">'.number_format($list->amount, 2, '.', ',').'</td>
            ';
            
            $output .='</tr>';
            }
            $output .='<tr style="padding: 1px;" >
                    <th class="text-left" style="padding: 1px;" >Total</th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-right" style="padding: 1px;">'.number_format($totalcreditamount, 2, '.', ',').'</th>
                    
                </tr>';
        }
        else
        {
            $output .='<tr><td colspan="5"><center>No record found...!</center></td></tr>';
        }
        $output .='</tbody></table>';
            
        
        return response()->json([
            'output'=>$output,
            'rpt_name'=>'JV Report Credit',
            'branch'=>$branch,
            'rpt_data'=>$rpt_data,
            'role'=>$role,
            'accountname'=>$accountname,
            'branchname'=>$branchname,
            'voucherstatus'=>$voucherstatus,
            'vouchertype'=>$vouchertype,
            'datefrom'=>$datefrom,
            'dateto'=>$dateto,
        ]);
    }
    public function cashreport()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $rpt_data = TblBusinessDetails::latest('id')->first();
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->orderBy('name', 'asc')
            ->get();
        }
        else
        {
            // Split the store_id values into an array
            $storeIds = explode(',', Auth::user()->store_id);
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->where(function($query) use ($storeIds) {
                $query->whereIn('tbl_user_profiles.store_id', $storeIds)
                    ->orWhereNull('tbl_user_profiles.store_id');
            })
            ->where(function($query) {
                $query->where('tbl_user_profiles.branch_id', Auth::user()->branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
        }
        $branches = TblBranch::where('bran_status','Y')->get();
        return view('reports.cashreport',compact('mytime','rpt_data','user','branches'));
    }
    public function fetchcashreport(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $businessaccount_id = $request->businessaccount_id;
        $paymenttransfertype = $request->paymenttransfertype;
        $branch_id = $request->branch_id;
        $status = $request->status;
        $journalvoucherlist ="";
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        $branch="";
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $datefrom = Carbon::parse($request->from)->format('d-m-Y');
        $dateto = Carbon::parse($request->to)->format('d-m-Y');
        $branchname="";
        $accountname="";
        $voucherstatus="";
        $vouchertype="";
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            if($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            { 
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',NULL)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.branch_id','=',$branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }

        }
        else
        {
            $branch = TblBranch::where('id',Auth::user()->branch_id)->first();
            if($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orWhere('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '=',$mytime)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
        }
        if($businessaccount_id)
        {
            $accountname = $businessaccount_id;
        }
        if($branch_id)
        {
            $branchname = TblBranch::where('id',$branch_id)->first();
        }
        if($status === 'N')
        {
            $voucherstatus = 'Not Finalized';
        }   
        elseif($status === 'Y')
        {
            $voucherstatus = 'Finalized';
        }
        if($paymenttransfertype)
        {
            $vouchertype = $paymenttransfertype;
        }
        $output .='<table id="example" class="table-sm table-condensed" style="width:100%">
        <thead style="background-color:lightgray;color:black" >
            <tr style="padding: 1px;" >
                <th class="text-left" style="padding: 1px;">Sr#</th>
                <th class="text-left" style="padding: 1px;">Date</th>
                <th class="text-left" style="padding: 1px;">Invoice#</th>
                <th class="text-left" style="padding: 1px;">Debiter Account</th>
                <th class="text-left" style="padding: 1px;">Crediter Account</th>
                <th class="text-right" style="padding: 1px;">Amount</th>
            </tr>
        </thead>
        <tbody >'; 
        $totaldebitamount=0;
        $totalcreditamount=0;
        if($journalvoucherlist->count()>0)
        {  
            foreach($journalvoucherlist as $key=>$list)
            {
            $sr=$key+1;
            $totaldebitamount+=$list->amount;
            $totalcreditamount+=$list->amount;
            $output .='<tr style="padding: 1px;" >
            <td class="text-left" style="padding: 1px;">'.$sr.'</td>
            <td class="text-left" style="padding: 1px;">'.Carbon::parse($list->date)->format('d-M-Y').'</td>
            <td class="text-left" style="padding: 1px;">'.$list->invoice_no.'</td>
            <td class="text-left" style="padding: 1px;white-space: normal">'.$list->debiter.'</td>
            <td class="text-left" style="padding: 1px;white-space: normal">'.$list->crediter.'</td>
            <td class="text-right" style="padding: 1px;">'.number_format($list->amount, 2, '.', ',').'</td>
            ';
            
            $output .='</tr>';
            }
            $output .='<tr style="padding: 1px;" >
                    <th class="text-left" style="padding: 1px;" >Total</th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-right" style="padding: 1px;">'.number_format($totaldebitamount, 2, '.', ',').'</th>
                </tr>';
        }
        else
        {
            $output .='<tr><td colspan="6"><center>No record found...!</center></td></tr>';
        }
        $output .='</tbody></table>';
            
        
        return response()->json([
            'output'=>$output,
            'rpt_name'=>'Cash Report',
            'branch'=>$branch,
            'rpt_data'=>$rpt_data,
            'role'=>$role,
            'accountname'=>$accountname,
            'branchname'=>$branchname,
            'voucherstatus'=>$voucherstatus,
            'vouchertype'=>$vouchertype,
            'datefrom'=>$datefrom,
            'dateto'=>$dateto,
        ]);
    }
    public function cashdebitreport()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $rpt_data = TblBusinessDetails::latest('id')->first();
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->orderBy('name', 'asc')
            ->get();
        }
        else
        {
            // Split the store_id values into an array
            $storeIds = explode(',', Auth::user()->store_id);
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->where(function($query) use ($storeIds) {
                $query->whereIn('tbl_user_profiles.store_id', $storeIds)
                    ->orWhereNull('tbl_user_profiles.store_id');
            })
            ->where(function($query) {
                $query->where('tbl_user_profiles.branch_id', Auth::user()->branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
        }
        $branches = TblBranch::where('bran_status','Y')->get();
        return view('reports.cashdebitreport',compact('mytime','rpt_data','user','branches'));
    }
    public function fetchcashdebitreport(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $businessaccount_id = $request->businessaccount_id;
        $paymenttransfertype = $request->paymenttransfertype;
        $branch_id = $request->branch_id;
        $status = $request->status;
        $journalvoucherlist ="";
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        $branch="";
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $datefrom = Carbon::parse($request->from)->format('d-m-Y');
        $dateto = Carbon::parse($request->to)->format('d-m-Y');
        $branchname="";
        $accountname="";
        $voucherstatus="";
        $vouchertype="";
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            if($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id', $branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id', $branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id', $branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id', $branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval', $status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval', $status)
                ->where('tbl_journal_vouchers.branch_id', $branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval', $status)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.branch_id', $branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            elseif($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval', $status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!="" && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval', $status)
                ->where('tbl_journal_vouchers.branch_id', $branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
        }
        else
        {
            $branch = TblBranch::where('id',Auth::user()->branch_id)->first();
            if($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!=""  && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id', Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype==""  && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id', Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!=""  && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id', Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype==""  && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id', Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype==""  && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval', $status)
                ->where('tbl_journal_vouchers.branch_id', Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype==""  && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval', $status)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.branch_id', Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=="" && $paymenttransfertype!=""  && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval', $status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.branch_id', Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!="" && $paymenttransfertype!=""  && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval', $status)
                ->where('tbl_journal_vouchers.debiter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.branch_id', Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '=',$mytime)
                ->where('tbl_journal_vouchers.branch_id', Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
        }
        if($businessaccount_id)
        {
            $accountname = $businessaccount_id;
        }
        if($branch_id)
        {
            $branchname = TblBranch::where('id',$branch_id)->first();
        }
        if($status === 'N')
        {
            $voucherstatus = 'Not Finalized';
        }   
        elseif($status === 'Y')
        {
            $voucherstatus = 'Finalized';
        }
        if($paymenttransfertype)
        {
            $vouchertype = $paymenttransfertype;
        }
        
        $output .='<table id="example" class="table-sm table-condensed w-100 lnies">
        <thead >
            <tr >
                <th class="text-left">Sr#</th>
                <th class="text-left">Date</th>
                <th class="text-left">Invoice#</th>
                <th class="text-left">Debiter Account</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody >';   
        $totaldebitamount=0;
        if($journalvoucherlist->count()>0)
        {
            foreach($journalvoucherlist as $key=>$list)
            {
            $sr=$key+1;
            $totaldebitamount+=$list->amount;
            $output .='<tr style="padding: 1px;" >
            <td class="text-left" style="padding: 1px;">'.$sr.'</td>
            <td class="text-left" style="padding: 1px;">'.Carbon::parse($list->date)->format('d-M-Y').'</td>
            <td class="text-left" style="padding: 1px;">'.$list->invoice_no.'</td>
            <td class="text-left" style="padding: 1px;">'.$list->debiter.'</td>
            <td class="text-right" style="padding: 1px;">'.number_format($list->amount, 2, '.', ',').'</td>
            ';
            $output .='</tr>';
            }
            $output .='<tr style="padding: 1px;" >
                    <th class="text-left" style="padding: 1px;" >Total</th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-left" style="padding: 1px;"></th>
                    <th class="text-right" style="padding: 1px;">'.number_format($totaldebitamount, 2, '.', ',').'</th>
                    
                </tr>';
        }
        else
        {
            $output .='<tr><td colspan="5"><center>No record found...!</center></td></tr>';
        }
        $output .='</tbody></table>';
            
        
        return response()->json([
            'output'=>$output,
            'rpt_name'=>'Cash Debit Report',
            'branch'=>$branch,
            'rpt_data'=>$rpt_data,
            'role'=>$role,
            'accountname'=>$accountname,
            'branchname'=>$branchname,
            'voucherstatus'=>$voucherstatus,
            'vouchertype'=>$vouchertype,
            'datefrom'=>$datefrom,
            'dateto'=>$dateto,
        ]);
    }
    public function cashcreditreport()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $rpt_data = TblBusinessDetails::latest('id')->first();
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->orderBy('name', 'asc')
            ->get();
        }
        else
        {
            // Split the store_id values into an array
            $storeIds = explode(',', Auth::user()->store_id);
            $user = TblUserProfile::where('user_status','Hybrid')
            ->where('name','!=','Purchase Account')
            ->where('name','!=','Sales')
            ->where('name','!=','walk_in_customer')
            ->where(function($query) use ($storeIds) {
                $query->whereIn('tbl_user_profiles.store_id', $storeIds)
                    ->orWhereNull('tbl_user_profiles.store_id');
            })
            ->where(function($query) {
                $query->where('tbl_user_profiles.branch_id', Auth::user()->branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
        }
        $branches = TblBranch::where('bran_status','Y')->get();
        return view('reports.cashcreditreport',compact('mytime','rpt_data','user','branches'));
    }
    public function fetchcashcreditreport(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $businessaccount_id = $request->businessaccount_id;
        $paymenttransfertype = $request->paymenttransfertype;
        $branch_id = $request->branch_id;
        $status = $request->status;
        $journalvoucherlist ="";
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        $branch="";
        $role = Auth::user()->role;
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $datefrom = Carbon::parse($request->from)->format('d-m-Y');
        $dateto = Carbon::parse($request->to)->format('d-m-Y');
        $branchname="";
        $accountname="";
        $voucherstatus="";
        $vouchertype="";
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            if($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=='' && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=='' && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',$branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            else if($from!='' && $to!='' && $branch_id=="" && $businessaccount_id!='' && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=='' && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!='' && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',$branch_id)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            else if($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=='' && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',$branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            else if($from!='' && $to!='' && $branch_id=="" && $businessaccount_id!='' && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!='' && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',$branch_id)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
                
            }
            else if($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=='' && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                
            }
            else if($from!='' && $to!='' && $branch_id!="" && $businessaccount_id=='' && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.branch_id',$branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            else if($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!='' && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.branch_id',$branch_id)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
            else if($from!='' && $to!='' && $branch_id=="" && $businessaccount_id=='' && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else if($from!='' && $to!='' && $branch_id!="" && $businessaccount_id!='' && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.branch_id',$branch_id)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
                $branch = TblBranch::where('id',$branch_id)->first();
            }
        }
        else
        {
            $branch = TblBranch::where('id',Auth::user()->branch_id)->first();
            if($from!='' && $to!='' && $businessaccount_id!='' && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!='' && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=='' && $paymenttransfertype!="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=='' && $paymenttransfertype=="" && $status=="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=='' && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!='' && $paymenttransfertype=="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id=='' && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            elseif($from!='' && $to!='' && $businessaccount_id!='' && $paymenttransfertype!="" && $status!="")
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
                ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
                ->where('tbl_journal_vouchers.jv_approval',$status)
                ->Where('tbl_journal_vouchers.crediter','=',$businessaccount_id)
                ->where('tbl_journal_vouchers.transaction_type','=',$paymenttransfertype)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
            else
            {
                $journalvoucherlist =  DB::table('tbl_journal_vouchers')
                ->select('tbl_journal_vouchers.*')
                ->whereIn('tbl_journal_vouchers.transaction_type', ['Cash Received', 'Cash Paid'])
                ->whereDate('tbl_journal_vouchers.jv_date', '=',$mytime)
                ->where('tbl_journal_vouchers.branch_id',Auth::user()->branch_id)
                ->orderBy('tbl_journal_vouchers.id','ASC')
                ->get();
            }
        }
        if($businessaccount_id)
        {
            $accountname = $businessaccount_id;
        }
        if($branch_id)
        {
            $branchname = TblBranch::where('id',$branch_id)->first();
        }
        if($status === 'N')
        {
            $voucherstatus = 'Not Finalized';
        }   
        elseif($status === 'Y')
        {
            $voucherstatus = 'Finalized';
        }
        if($paymenttransfertype)
        {
            $vouchertype = $paymenttransfertype;
        }
        
      
                $output .='<table id="example" class="table-sm table-condensed w-100 lnies">
                <thead >
                    <tr >
                        <th class="text-left">Sr#</th>
                        <th class="text-left">Date</th>
                        <th class="text-left">Invoice#</th>
                        <th class="text-left">Crediter Account</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody >';
                $totalcreditamount=0;
                if($journalvoucherlist->count()>0)
                {
                foreach($journalvoucherlist as $key=>$list)
                {
                $sr=$key+1;
                $totalcreditamount+=$list->amount;
                $output .='<tr  style="padding: 1px;" >
                <td class="text-left" style="padding: 1px;">'.$sr.'</td>
                <td class="text-left" style="padding: 1px;">'.Carbon::parse($list->date)->format('d-M-Y').'</td>
                <td class="text-left" style="padding: 1px;">'.$list->invoice_no.'</td>
                <td class="text-left" style="padding: 1px;">'.$list->crediter.'</td>
                <td class="text-right" style="padding: 1px;">'.number_format($list->amount, 2, '.', ',').'</td>
                ';
                
                
                $output .='</tr>';
                }
                $output .='<tr style="padding: 1px;" >
                        <th class="text-left" style="padding: 1px;" >Total</th>
                        <th class="text-left" style="padding: 1px;"></th>
                        <th class="text-left" style="padding: 1px;"></th>
                        <th class="text-left" style="padding: 1px;"></th>
                        <th class="text-right" style="padding: 1px;">'.number_format($totalcreditamount, 2, '.', ',').'</th>
                    </tr>';
            }
            else
            {
                $output .='<tr><td colspan="5"><center>No record found...!</center></td></tr>';
            }
                $output .='</tbody></table>';
           
        
        return response()->json([
            'output'=>$output,
            'rpt_name'=>'Cash Credit Report',
            'branch'=>$branch,
            'rpt_data'=>$rpt_data,
            'role'=>$role,
            'accountname'=>$accountname,
            'branchname'=>$branchname,
            'voucherstatus'=>$voucherstatus,
            'vouchertype'=>$vouchertype,
            'datefrom'=>$datefrom,
            'dateto'=>$dateto,
        ]);
    }
    //----------------------------------------------------
    public function fetchdebitaccounterdata(Request $request)
    {
        $debiter_area = "";
        $debiter_balance = "";
        $role = $request->debiter_role;
        $debiter_id = $request->debiter_id;
        $id = $request->id;
        $branch_id= $request->branch_id;
        if($role == 'Student')
        {
            $debiter_area = DB::table('tbl_candidates')
            ->where('tbl_candidates.id',$debiter_id)
            ->first();
            $debiter_balance = TblCustomerAccount::where('custac_cust_id',$debiter_id)->sum('custac_balance');
        }
       
        else if($role == 'Expense Account')
        {
            $debiter_balance = TblExpenseAccount::where('expac_expd_id',$debiter_id)->sum('expac_balance_amount');
        }
        else if($role == 'Cash Account')
        {
            $debiter_balance = TblCashAccount::where('cashac_cashprf_id',$debiter_id)->sum('cashac_balance');
        }
        else if($role == 'Bank Account')
        {
            $debiter_balance = TblBankAccount::where('bankac_bankprf_id',$debiter_id)->sum('bankac_balance');
        }
        else if($role == 'Employee')
        {
            $debiter_balance = TblEmployeeAccount::where('empac_emp_id',$debiter_id)->sum('empac_balance');
        }
        return response()->json([
            "debiter_area"=>$debiter_area,
            "debiter_balance"=>$debiter_balance,
        ]);
    }
    
    public function fetchcreditaccounterdata(Request $request)
    {
        $crediter_area = "";
        $crediter_balance = "";
        $role = $request->credit_role;
        $credit_id = $request->credit_id;
        $branch_id = $request->branch_id;
        $id = $request->id;
        if($role == 'Student')
        {
            $crediter_area = DB::table('tbl_candidates')
            ->where('tbl_candidates.id',$credit_id)
            ->first();
            $crediter_balance = TblCustomerAccount::where('custac_cust_id',$credit_id)->sum('custac_balance');
        }
        else if($role == 'Expense Account')
        {
            $crediter_balance = TblExpenseAccount::where('expac_expd_id',$credit_id)->sum('expac_balance_amount');
        }
        else if($role == 'Cash Account')
        {
            $crediter_balance = TblCashAccount::where('cashac_cashprf_id',$credit_id)
            
            ->sum('cashac_balance');
        }
        else if($role == 'Bank Account')
        {
            $crediter_balance = TblBankAccount::where('bankac_bankprf_id',$credit_id)->sum('bankac_balance');
        }
        
        else if($role == 'Employee')
        {
            $crediter_balance = TblEmployeeAccount::where('empac_emp_id',$credit_id)->sum('empac_balance');
        }
        return response()->json([
            "crediter_area"=>$crediter_area,
            "crediter_balance"=>$crediter_balance,
        ]);
    }
    
    public function fetchcashreceivedlist(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $journalvoucherlist ="";
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        if($from!='' && $to!='')
        {
            $journalvoucherlist =  DB::table('tbl_journal_vouchers')
            ->select('tbl_journal_vouchers.*')
            ->where('tbl_journal_vouchers.cash_type','Cash Received')
            ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
            ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
            ->get();
        }
        else
        {
            $journalvoucherlist = DB::table('tbl_journal_vouchers')
            ->select('tbl_journal_vouchers.*')
            ->where('tbl_journal_vouchers.cash_type','Cash Received')
            ->whereDate('tbl_journal_vouchers.jv_date', '=',$mytime)
            ->get();
        }
        if($journalvoucherlist->count()>0)
            {
                $output .='<table id="example" class=" table-sm table-bordered  "style="width:100%">
                <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Invoice#</th>
                        <th>Payment Type</th>
                        <th>Payment Instrument#</th>
                        <th>Bank</th>
                        <th>Branch Code/Area</th>
                        <th>Debit Account</th>
                        <th>Credit Account</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>';   
                foreach($journalvoucherlist as $key=>$list)
                {
                $sr=$key+1;
                $output .='<tr>
                <td>'.$sr.'</td>
                <td>'.$list->invoice_no.'</td>
                <td>'.$list->payment_type.'</td>
                <td>'.$list->paymentinstrumentno.'</td>
                <td>'.$list->bank.'</td>
                <td>'.$list->branchcode.'</td>
                <td>'.$list->debiter.'</td>
                <td>'.$list->crediter.'</td>
                <td>'.$list->amount.'</td>
                <td>'.Carbon::parse($list->date)->format('d-M-Y').'</td>
                <td>
                 <a href="#" id="'.$list->id.'" data-toggle="modal" data-target="#showmodal" title="" class="fa fa-eye text-primary mr-1 showicon" data-original-title="Show Task">
                 </a>
                </td>
                </tr>';
                }
                $output .='</tbody></table>';
                echo $output;
            }
        else 
        {
            echo '<h4 class="text-center text-secondary my-5">No record present in the database for this Date range!</h4>';
        }
    }
    public function fetchcashpaidlist(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $journalvoucherlist ="";
        $output = "";
        $mytime = Carbon::now()->format('Y-m-d');
        if($from!='' && $to!='')
        {
            $journalvoucherlist =  DB::table('tbl_journal_vouchers')
            ->select('tbl_journal_vouchers.*')
            ->where('tbl_journal_vouchers.cash_type','Cash Paid')
            ->whereDate('tbl_journal_vouchers.jv_date', '>=',$from)
            ->whereDate('tbl_journal_vouchers.jv_date', '<=', $to)
            ->get();
        }
        else
        {
            $journalvoucherlist = DB::table('tbl_journal_vouchers')
            ->select('tbl_journal_vouchers.*')
            ->where('tbl_journal_vouchers.cash_type','Cash Paid')
            ->whereDate('tbl_journal_vouchers.jv_date', '=',$mytime)
            ->get();
        }
        if($journalvoucherlist->count()>0)
            {
                $output .='<table id="example" class=" table-sm table-bordered  "style="width:100%">
                <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Invoice#</th>
                        <th>Payment Type</th>
                        <th>Payment Instrument#</th>
                        <th>Bank</th>
                        <th>Branch Code/Area</th>
                        <th>Debit Account</th>
                        <th>Credit Account</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>';   
                foreach($journalvoucherlist as $key=>$list)
                {
                $sr=$key+1;
                $output .='<tr>
                <td>'.$sr.'</td>
                <td>'.$list->invoice_no.'</td>
                <td>'.$list->payment_type.'</td>
                <td>'.$list->paymentinstrumentno.'</td>
                <td>'.$list->bank.'</td>
                <td>'.$list->branchcode.'</td>
                <td>'.$list->debiter.'</td>
                <td>'.$list->crediter.'</td>
                <td>'.$list->amount.'</td>
                <td>'.Carbon::parse($list->date)->format('d-M-Y').'</td>
                <td>
                 <a href="#" id="'.$list->id.'" data-toggle="modal" data-target="#showmodal" title="" class="fa fa-eye text-primary mr-1 showicon" data-original-title="Show Task">
                 </a>
                </td>
                </tr>';
                }
                $output .='</tbody></table>';
                echo $output;
            }
        else 
        {
            echo '<h4 class="text-center text-secondary my-5">No record present in the database for this Date range!</h4>';
        }
    }
    public function fethcdailycashdata(Request $request)
    {
        $dailycash = 0; // Initialize with 0 instead of an empty string

        $id = 1;
        
        $dailycash = TblCashAccount::where('cashac_cashprf_id', $id)->sum('balance');
        
        // Simply return the sum of 'balance' column
        return response()->json(['dailycash' => $dailycash]);
    }
    public function fethcdailycashdatafordebit(Request $request)
    {
        $dailycash = 0; // Initialize with 0 instead of an empty string

        $id = 1;
        
        $dailycash = TblCashAccount::where('cashac_cashprf_id', $id)->sum('balance');
        
        // Simply return the sum of 'balance' column
        return response()->json(['dailycash' => $dailycash]);
    }
    public function fetchbrancheusers(Request $request)
    {
        $branch_id = $request->id;
        $data['users'] = TblUserProfile::where('user_status', 'Hybrid')
            ->where('name', '!=', 'Purchase Account')
            ->where('name', '!=', 'Sales')
            ->where('name', '!=', 'walk_in_customer')
            ->where(function($query) use ($branch_id) {
                $query->where('tbl_user_profiles.branch_id', $branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
            
        return response()->json($data);
    }
    public function addjvexpense()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $branch_id = Auth::user()->branch_id;
        if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Manager' )
        {
            $user = TblUserProfile::where('user_status', 'Hybrid')
            ->whereIn('role',['Expense Account'])
            ->where('account_type','Expense Account')
            ->orderBy('name', 'asc')
            ->get();
            
        }
        else
        {
            // Split the store_id values into an array
            $storeIds = explode(',', Auth::user()->store_id);
            $user = TblUserProfile::where('user_status', 'Hybrid')
            ->whereIn('role',['Expense Account'])
            ->where('account_type','Expense Account')
            ->orderBy('name', 'asc')
            ->get();
           
        }
        $userdebit = TblUserProfile::where('user_status', 'Hybrid')
        ->whereIn('role',['Cash Account'])
        ->orderBy('name', 'asc')
        ->get();
        $branches = TblBranch::where('bran_status','Y')->get();
        $branch_name = TblBranch::where('bran_status','Y')->where('id',Auth::user()->branch_id)->first();
        $payment_type = TblPaymentType::where('status','Y')->orderBy('type_name', 'asc')->get();
        $bank = TblBank::where('status','Y')->orderBy('name', 'asc')->get();
        //Access Control Work
        $moduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_modules','tbl_modules.id','=','tbl_access_controls.acs_mod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_modules.id',8)
        ->select('tbl_access_controls.acs_status','tbl_modules.mod_name','tbl_access_controls.acs_role')
        ->get();
        //Sub Module Access Control
        $submoduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_sub_modules','tbl_sub_modules.id','=','tbl_access_controls.acs_smod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_sub_modules.smod_mod_id',8)
        ->whereIn('tbl_sub_modules.smod_name',['Cash Paid','Cash Received'])
        ->select('tbl_access_controls.acs_status','tbl_sub_modules.smod_name','tbl_access_controls.acs_role')
        ->get();
        $branchname = TblBranch::where('bran_status','Y')->latest('id')->first();
        return view('journals.addjvexpense',compact('mytime','user','payment_type','bank','branches','branch_name','moduleaccess','submoduleaccess','userdebit','branchname'));
    }
    public function fetchbranchexpenseusers(Request $request)
    {
        $branch_id = $request->id;
        $data['users'] = TblUserProfile::where('user_status', 'Hybrid')
            ->whereIn('role',['Cash Account'])
            ->where(function($query) use ($branch_id) {
                $query->where('tbl_user_profiles.branch_id', $branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
            
        return response()->json($data);
    }
    public function fetchbranchpettyexpenseusers(Request $request)
    {
        $branch_id = $request->id;
        $data['users'] = TblUserProfile::where('user_status', 'Hybrid')
            ->whereIn('role',['Expense Account'])
            ->where('account_type','Expense Account')
            ->where(function($query) use ($branch_id) {
                $query->where('tbl_user_profiles.branch_id', $branch_id)
                    ->orWhereNull('tbl_user_profiles.branch_id');
            })
            ->orderBy('name', 'asc')
            ->get();
            
        return response()->json($data);
    }
    public function fetchdailycashaccountbalancebranchwise(Request $request)
    {
        $id = $request->branch_id;
        if($id)
        {
            $dailycashaccount = TblCashAccount::where('branch_id',$id)->where('cashac_cashprf_id',1)->sum('balance');
        }
        else
        {
            $dailycashaccount = TblCashAccount::where('cashac_cashprf_id',1)->sum('balance');
        }
        return response()->json([
            'dailycashaccount'=>$dailycashaccount
        ]);
    }
    public function jvexpenseaddtocart(Request $request)
    {
        $description = $request->expense_description;
        if ($request->expense_amount == 0) {
            return response()->json(["status" => 201]);
        } else {
            // Get the existing cart or initialize an empty array if not exists
            $cart = session()->get('jvexpensecart', []);

            // Check if an expense with the same account already exists in the cart
            $exists = false;
            foreach ($cart as &$item) {
                if ($item['credit_id'] === $request->credit_id) {
                    // Update the amount for the existing credit account
                    $item['amount'] = number_format(floatval($request->expense_amount), 2, '.', '');
                    $item['description'] = $description;
                    $exists = true;
                    break;
                }
            }

            // If the credit account doesn't exist, add a new entry
            if (!$exists) {
                $cart[] = [
                    "credit_id" => $request->credit_id,
                    "description" => $description,
                    "credit_role" => $request->credit_role,
                    "amount" => number_format(floatval($request->expense_amount), 2, '.', ''),
                ];
            }

            // Save the cart back to the session
            session()->put('jvexpensecart', $cart);

            return response()->json(["status" => 200]);
        }
    }

    public function loadjvexpensecart()
    {
        $cartdata = '';
        $totalamount = 0;
        $sr = 1; // Initialize serial number
        $cart = session('jvexpensecart', []); // Retrieve the cart, default to empty array if not found

        if (!empty($cart)) {
            foreach ($cart as $key => $details) {
                if (is_array($details) && isset($details['amount'], $details['credit_id'])) {
                    // Increment total amount
                    $totalamount += floatval($details['amount']);
                    $expense = TblExpenditure::where('id',$details['credit_id'])->first();
                    // Add data to table row with Action column
                    $cartdata .= '<tr style="border: 1px solid black;">
                        <td class="text-left" style="border: 1px solid black;">' . $sr++ . '</td>
                        <td class="text-left" style="border: 1px solid black;">' . $expense->bussiness_name . '</td>
                        <td class="text-left" style="border: 1px solid black;white-space: normal">' . $details['description'] . '</td>
                        <td class="text-right" style="border: 1px solid black;">' . number_format(floatval($details['amount']), 2, '.', '') . '</td>
                        <td class="text-right" style="border: 1px solid black;">
                            <button class="btn btn-danger btn-sm delete-expense" data-credit_id="' . htmlspecialchars($details['credit_id'], ENT_QUOTES, 'UTF-8') . '">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>';
                }
            }
            
            // Total row
            $cartdata .= '<tr style="border: 1px solid black;">
                            <th class="text-left" style="border: 1px solid black;"></th>
                            <th class="text-left" style="border: 1px solid black;">Total</th>
                            <th class="text-left" style="border: 1px solid black;"></th>
                            <th class="text-right" style="border: 1px solid black;">' . number_format($totalamount, 2, '.', '') . '</th>
                            <th class="text-center" style="border: 1px solid black;"></th>
                        </tr>';

            // Calculate the number of empty rows needed
            $empty_rows = max(0, 5 - count($cart));

            // Add empty rows to the table
            for ($i = 0; $i < $empty_rows; $i++) {
                $cartdata .= '<tr><td colspan="5" style="border: none">&nbsp;</td></tr>';
            }
        } else {
            // Add empty rows if cart is empty
            for ($i = 0; $i < 5; $i++) {
                $cartdata .= '<tr><td colspan="5" style="border: none">&nbsp;</td></tr>';
            }
        }

        return response()->json([
            'cart' => $cartdata,
            'totalamount' => number_format($totalamount, 2, '.', ''),
        ]);
    }

    public function jvexpensedeletefromcart(Request $request)
    {
        // Get the cart from the session
        $cart = session()->get('jvexpensecart', []);

        // Get the credit_id of the item to be deleted
        $credit_idToDelete = $request->input('credit_id');

        // Filter out the item to be deleted
        $cart = array_filter($cart, function ($item) use ($credit_idToDelete) {
            return $item['credit_id'] !== $credit_idToDelete;
        });

        // Reindex the array to prevent gaps in the array indices
        $cart = array_values($cart);

        // Save the updated cart back to the session
        session()->put('jvexpensecart', $cart);

        return response()->json(["status" => 200]);
    }
    public function jvexpensecheckout(Request $request)
    {
        if($request->amount > $request->debiter_balance)
        {
            return response()->json(["status"=>205]);
        }
        $cart = session('jvexpensecart', []);
        $date = $request->date;
        $branch_id = $request->branch_id;
        $debiter_id = $request->debiter_id;
        $debiter_role = $request->debiter_role;
        $total_amount = $request->amount;
        $voucher_type = 'Expense';
        $payment_type = 'Expense';
        $paymentinstrument_no = 'Expense';
        $bank = 'Expense';
        $branch_code = 'Expense';
     
        $description = $request->description;
        if(!$cart)
        {
            return response()->json(["status"=>201]);
        }
        elseif(!$branch_id)
        {
            return response()->json(["status"=>202]);
        }
        elseif(!$debiter_id)
        {
            return response()->json(["status"=>203]);
        }
        else
        {
            //generate invoice_no
            $branch = TblBranch::where('id',$branch_id)->first();
            $branch_abbreviation = $branch->abbreviation;

            // Check if there's an existing invoice number for the branch
            $invoiceNo = TblInvoiceNo::where('branch_id', $branch_id)->first();

            if (is_null($invoiceNo)) {
                // No existing invoice number for this branch, create a new one
                $invoiceNo = new TblInvoiceNo();
                $invoiceNo->branch_id = $branch_id;
                $invoiceNo->expense_no = 1;
                $invoiceNo->save();
            } else {
                // Increment the existing invoice number for the branch
                $invoiceNo->expense_no++;
                $invoiceNo->save();
            }

            $invoice_no = $branch_abbreviation . '-XP-' . $invoiceNo->expense_no;
            //get debiter 
            $user = TblUserProfile::where('type_id',$debiter_id)->where('role',$debiter_role)->first();
            
            //add data into temp journal voucher table
            $journalvoucher = new TblTempJournalVoucher();
            $journalvoucher->invoice_no = $invoice_no;
            $journalvoucher->date = $date;
            $journalvoucher->jv_transaction_type = $voucher_type;
            $journalvoucher->debiter = 'Expense Accounts';
            $journalvoucher->crediter = $user->usrprf_name;
            $journalvoucher->deb_id = NULL;
            $journalvoucher->cred_id = $debiter_id;
            $journalvoucher->cash_type = 'Both';
            $journalvoucher->payment_type = $payment_type;
            $journalvoucher->deb_role = 'Expense Account';
            $journalvoucher->cred_role = $debiter_role;
            $journalvoucher->paymentinstrumentno = $paymentinstrument_no;
            $journalvoucher->bank = $bank;
            $journalvoucher->branchcode = $branch_code;
            $journalvoucher->description = $description;
            $journalvoucher->amount = number_format($total_amount, 2, '.', '');
            $journalvoucher->status = 'Y';
            $journalvoucher->user_id = Auth::user()->id;
            $journalvoucher->branch_id = $branch_id;
            $journalvoucher->approval = 'N';
            $journalvoucher->jv_expense_status = 'Y';
            $journalvoucher->save();
            //insert into detail jv expense
            foreach($cart as $list)
            {
                $detail = new TblTempExpenseDetail();
                $detail->tempexpd_user_id = Auth::user()->id;
                $detail->tempexpd_branch_id = $branch_id;
                $detail->tempexpd_expense_id = $user->id;
                $detail->tempexpd_invoice_no = $invoice_no;
                $detail->tempexpd_account_id = $list['credit_id'];
                $detail->tempexpd_role = $list['credit_role'];
                $detail->tempexpd_description = $list['description'];
                $detail->tempexpd_amount = number_format($list['amount'], 2, '.', '');
                $detail->tempexpd_status = 'Y';
                $detail->tempexpd_approval = 'N';
                $detail->save();
            }
            $journalvoucherdata = TblTempJournalVoucher::where('tempjv_invoice_no',$journalvoucher->invoice_no)->first();
            $detaildata = TempExpenseDetail::where('tempexpd_invoice_no',$journalvoucher->invoice_no)->where('status','Y')->get();
            $rpt_data = TblBusinessDetails::latest('id')->first();
            $branch = TblBranch::where('id',$journalvoucher->branch_id)->first();
            $enteryuser = User::where('id',$journalvoucherdata->user_id)->first();
            $totalexpenseamount =0;
            $invoice = '
                <div class="container printreceipt">
                    <div class="myDiv">
                        <center>
                            <div class="mb-3">
                                <div id="comp_logo_name">
                                    <h2 class="pt-0 mt-3"><strong>' . ( $rpt_data->Bus_Name ?? 'Technic Mentors') . '</strong></h2>
                                </div>
                                <div id="comp_logo_name">
                                    <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>' . $branch->bran_name . '</strong></h4>
                                    <h5 class="mb-2" style="text-decoration: underline;">' . $branch->bran_address . '</h5>
                                    <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>'.$journalvoucherdata->jv_transaction_type.' Voucher</strong></h4>
                                </div>
                            </div>
                        </center>
                        <hr>
                        <div class="row" style="height: 100%;">
                            <div class="col-md-6" style="border-right: 1px solid black; height: 100%;">
                                <p style="margin-top:-20px"><span><b>Invoice# </b></span>' . ($journalvoucherdata->tempjv_invoice_no) . '</p>
                                <p style="margin-top:-20px"><span><b>Date:&nbsp;&nbsp;</b></span>' . Carbon::parse($journalvoucherdata->tempjv_date)->format('d-M-Y') . '</p>
                                <p style="margin-top:-20px"><span><b>Amount:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_amount ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Invoice Status:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_approval === 'Y' ? 'Finalized' : 'Not Finalized') . '</p>
                            </div>
                            <div class="col-md-6">
                                <p style="margin-top:-20px"><span><b>Voucher Type:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_transaction_type ?? '--') . '</p>
                                <p style="margin-top:-20px"><span><b>Entery User:&nbsp;&nbsp;</b></span>' . ($enteryuser->name ?? '--') . '</p>
                                
                                <p style="margin-top:-20px"><span><b>Payment Instrument#&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_paymentinstrumentno ?? '--') . '</p>
                            </div>
                                ';
                            $invoice .= '
                        </div><br>
                        <div class="row">
                            <div class="col-md-11">
                                <p class="d-flex">
                                    <span><b>Debiter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_debiter . '</span>
                                </p>
                            </div>
                            <div class="col-md-11">
                                <p class="d-flex" style="margin-top:-20px">
                                    <span><b>Crediter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_crediter . '</span>
                                </p>
                            </div>
                        </div>
                        <table style="border: 1px solid black;width: 90%;">
                                <thead style="padding: 1px;border: 1px solid black;">
                                    <tr style="padding: 1px;border: 1px solid black;">
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Sr#</th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Expense Account</th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Narration</th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody style="padding: 1px;border: 1px solid black;">';

                                foreach ($detaildata as $key => $list) {
                                    $petty_cashaccount= TblExpenditure::where('id',$list->account_id)->first();
                                $sr = $key + 1;
                                $totalexpenseamount +=$list->amount;
                                $invoice .= '<tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;">' . $sr . '</td>
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' .$petty_cashaccount->expd_bussiness_name . '</td>
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' .($list->description ?? '--') . '</td>
                                <td style="padding: 1px;border: 1px solid black;">' . $list->amount . '</td>
                                </tr>';
                            }

                        $invoice .= '
                        <tr style="padding: 1px;border: 1px solid black;">
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Total</th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">'.number_format($totalexpenseamount, 2, '.', '').'</th>
                                    </tr>
                        </tbody></table><br>
                        <table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Description</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">
                            <tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' . ($journalvoucherdata->description ?? '--') . '</td>
                    </tr>';
                    $invoice .= '</tbody>
                    </table>
                    <hr>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>' . DNS1D::getBarcodeSVG($journalvoucherdata->tempjv_invoice_no, "C128", 1.4, 50) . '</center>
                    </div>
                    <center>
                        <div class="col-xl-12 mx-auto mt-2">
                            <h5 class="m-0">Thank you for your visit</h5>
                            <h6 class="m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="m-0">Technic Mentors | +923111122144</h6>
                        </div>
                    </center>
                </div>
                <br>
                <center>
                    <a class="btn btn-light text-capitalize border-0" onclick="printA4();" data-mdb-ripple-color="dark">
                        <i class="fas fa-print text-primary"></i> Print
                    </a>
                </center>
            </div>';

            return response()->json([
                "status"=>200,
                "invoice"=>$invoice,
            ]);            
        }
    }
    public function jvexepnseemptycart()
    {
        $cart = session()->forget('jvexpensecart');
        return response()->json([
            'status'=>200
        ]);
    }
    public function editjvexpense(Request $request, $id)
    {
        $tempjv = TblTempJournalVoucher::find($id);
        $branch_id = Auth::user()->branch_id;
        $mytime = Carbon::now()->format('Y-m-d');
        if(Auth::user()->role == 'Admin' || Auth::user()->role == 'Super Admin' || Auth::user()->role == 'Market Manager')
        {
            $userdebit = TblUserProfile::where('user_status', 'Hybrid')
            ->whereIn('role',['Expense Account','Cash Account'])
            ->where('account_type','Petty Cash Account')
            ->orderBy('name', 'asc')
            ->get();
            
            $user = TblUserProfile::where('user_status', 'Hybrid')
                ->whereIn('role',['Expense Account'])
                ->where('account_type','Expense Account')
                ->orderBy('name', 'asc')
                ->get();

        }
        else
        {
            $userdebit = TblUserProfile::where('user_status', 'Hybrid')
            ->whereIn('role',['Expense Account','Cash Account'])
            ->where('account_type','Petty Cash Account')
            ->orderBy('name', 'asc')
            ->get();
            
            $user = TblUserProfile::where('user_status', 'Hybrid')
                ->whereIn('role',['Expense Account'])
                ->where('account_type','Expense Account')
                ->orderBy('name', 'asc')
                ->get();
        }
        

        
        $debiter_area="";
        $debiter_balance="";
        if($tempjv->tempjv_deb_role == 'Expense Account')
        {
            $debiter_balance = TblExpenseAccount::where('expac_expd_id',$tempjv->tempjv_deb_id)->where('branch_id',$tempjv->branch_id)->sum('balance_amount');
        }
        else if($tempjv->tempjv_deb_role == 'Cash Account')
        {
            $debiter_balance = TblCashAccount::where('cashac_cashprf_id',$tempjv->tempjv_deb_id)->where('branch_id',$tempjv->branch_id)->sum('balance');
        }
        
        // Combine the values for debiter
        $debiter_data = ($debiter_balance ?? '0');
        
        if($tempjv->tempjv_cred_role == 'Expense Account')
        {
            $crediter_balance = TblExpenseAccount::where('expac_expd_id',$tempjv->tempjv_cred_id)->where('branch_id',$tempjv->branch_id)->sum('balance_amount');
        }
        else if($tempjv->tempjv_cred_role == 'Cash Account')
        {
            $crediter_balance = TblCashAccount::where('cashac_cashprf_id',$tempjv->tempjv_cred_id)->where('branch_id',$tempjv->branch_id)->sum('balance');
        }
        
        // Combine the values for crediter
        $crediter_data = ($crediter_balance ?? '0');
        $branches = TblBranch::where('bran_status','Y')->get();
        $branchname = TblBranch::where('bran_status','Y')->latest('id')->first();
        return view('journals.editjvexpense',compact('tempjv','mytime','user','debiter_area','debiter_balance','debiter_data','crediter_data','branches','userdebit','branchname'));
    }
    public function editloadjvexpensecart(Request $request)
    {
        $invoice_no = $request->invoice_no;
        $cartdata = '';
        $totalamount = 0;
        $sr = 1; // Initialize serial number
        $cart = TempExpenseDetail::where('tempexpd_invoice_no',$invoice_no)->where('status','Y')->get();

        if ($cart->count() > 0) {
            foreach ($cart as $key => $details) {
                
                // Increment total amount
                $totalamount += floatval($details->amount);
                $petty_cashaccount = TblExpenditure::where('id',$details->account_id)->first();
                // Add data to table row with Action column
                $cartdata .= '<tr style="border: 1px solid black;" id="' . $details->id . '">
                    <td class="text-left" style="border: 1px solid black;">' . $sr++ . '</td>
                    <td class="text-left" style="border: 1px solid black;white-space: normal">' . $petty_cashaccount->expd_bussiness_name . '</td>
                    <td class="text-left" style="border: 1px solid black;white-space: normal">' . ($details->description ?? '--') . '</td>
                    <td class="text-right" style="border: 1px solid black;">' . number_format(floatval($details->amount), 2, '.', '') . '</td>
                    <td class="text-right" style="border: 1px solid black;">
                        <a href="#" id="' . $details->id . '" class="text-danger mx-1 delete-expense"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>';
                
            }
            
            // Total row
            $cartdata .= '<tr style="border: 1px solid black;">
                            <th class="text-left" style="border: 1px solid black;"></th>
                            <th class="text-left" style="border: 1px solid black;">Total</th>
                            <th class="text-left" style="border: 1px solid black;"></th>
                            <th class="text-right" style="border: 1px solid black;">' . number_format($totalamount, 2, '.', '') . '</th>
                            <th class="text-center" style="border: 1px solid black;"></th>
                        </tr>';

            // Calculate the number of empty rows needed
            $empty_rows = max(0, 5 - count($cart));

            // Add empty rows to the table
            for ($i = 0; $i < $empty_rows; $i++) {
                $cartdata .= '<tr><td colspan="4" style="border: none">&nbsp;</td></tr>';
            }
        } else {
            // Add empty rows if cart is empty
            for ($i = 0; $i < 5; $i++) {
                $cartdata .= '<tr><td colspan="4" style="border: none">&nbsp;</td></tr>';
            }
        }

        return response()->json([
            'cart' => $cartdata,
            'totalamount' => number_format($totalamount, 2, '.', ''),
        ]);
    }
    public function editdeletejvexpensecart(Request $request)
    {
        $id = $request->id;
        $jvexpensedetail = TempExpenseDetail::find($id);
        $jvexpensedetail->status = 'N';
        $jvexpensedetail->save();
        return response()->json([
            "status"=>200,
        ]);
    }
    public function editjvexpenseaddtocart(Request $request)
    {
        $invoice_no = $request->expenseinvoice_no;

        if ($request->expense_amount == 0) {
            return response()->json(["status" => 201]);
        } else {
            // Check if an expense already exists with the same account for that invoice
            $existingDetail = TempExpenseDetail::where('tempexpd_invoice_no', $invoice_no)
                                ->where('account_id', $request->credit_id)
                                ->where('status', 'Y')
                                ->first();

            if ($existingDetail) {
                // Update the amount for the existing expense detail
                $existingDetail->amount = $request->expense_amount;
                $existingDetail->description = $request->expense_description;
                $existingDetail->save();
                return response()->json(["status" => 202]);
            } else {
                // Insert new expense detail if no existing record is found
                $detail = new TempExpenseDetail();
                $detail->user_id = Auth::user()->id;
                $detail->branch_id = $request->expensebranch_id;
                $detail->expense_id = $request->expense_id;
                $detail->invoice_no = $invoice_no;
                $detail->account_id = $request->credit_id;
                $detail->role = $request->credit_role;
                $detail->description = $request->expense_description;
                $detail->amount = $request->expense_amount;
                $detail->status = 'Y';
                $detail->approval = 'new';
                $detail->save();

                return response()->json(["status" => 200]);
            }
        }
    }

    public function editjvexpensedoubleclick(Request $request)
    {
        $id = $request->id;
        $jvexpensedetail = TblTempExpenseDetail::find($id);
        $jvexpensedetail->tempexpd_status = 'N';
        $jvexpensedetail->save();
        $account = TblUserProfile::where('usrprf_type_id',$jvexpensedetail->tempexpd_acc_id)->where('usrprf_role',$jvexpensedetail->tempexpd_role)->first();
        return response()->json([
            "status"=>200,
            "account"=>$account,
        ]);
    }
    public function editjvexpenseupdateTempStatus(Request $request)
    {
        $invoice_no = $request->id;
        $tempjv = TblTempJournalVoucher::where('tempjv_invoice_no',$invoice_no)->first();
        TblTempExpenseDetail::where('tempexpd_status', 'N')->where('tempexpd_invoice_no',$tempjv->tempjv_invoice_no)->where('tempexpd_approval','N')->update(['tempexpd_status' => 'Y']);
        TblTempExpenseDetail::where('tempexpd_invoice_no',$tempjv->tempjv_invoice_no)->where('approval','new')->delete();
        return response()->json(['success' => true]);
    }
    public function editjvexpensecheckout(Request $request)
    {
        if($request->debiter_role == 'Expense Account')
        {
            $crediter_balance = TblExpenseAccount::where('expac_expd_id',$request->debiter_id)->sum('expac_balance_amount');
        }
        else if($request->debiter_role == 'Cash Account')
        {
            $crediter_balance = TblCashAccount::where('cashac_cashprf_id',$request->debiter_id)->sum('cashac_balance');
        }
        if($request->amount > $crediter_balance)
        {
            return response()->json(["status"=>205]);
        }
        $date = $request->date;
        $branch_id = $request->branch_id;
        $debiter_id = $request->debiter_id;
        $crediter_role = 'Expense Account';
        $debiter_role = $request->debiter_role;
        $total_amount = $request->amount;
        $voucher_type = 'Expense';
        $payment_type = 'Expense';
        $paymentinstrument_no = 'Expense';
        $bank = 'Expense';
        $branch_code = 'Expense';
        $depositer_name = $request->depositer_name;
        $depositer_cnic = $request->depositer_cnic;
        $depositer_contact = $request->depositer_contact;
        $description = $request->description;
        $invoice_no = $request->invoice_no;
        $cart = TblTempExpenseDetail::where('tempexpd_invoice_no',$invoice_no)->where('tempexpd_status','Y')->get();
        if(!$cart)
        {
            return response()->json(["status"=>201]);
        }
        elseif(!$branch_id)
        {
            return response()->json(["status"=>202]);
        }
        elseif(!$debiter_id)
        {
            return response()->json(["status"=>203]);
        }
        else
        {
            //update from temp jv
            $tempjournalvoucher = TblTempJournalVoucher::where('tempjv_invoice_no',$invoice_no)->first();
            $tempjournalvoucher->approval = 'Y';
            //get crediter 
            $user = TblUserProfile::where('usrprf_type_id',$debiter_id)->where('usrprf_role',$debiter_role)->first();
            //add data into journal voucher table
            $journalvoucher = new TblJournalVoucher();
            $journalvoucher->jv_invoice_no = $invoice_no;
            $journalvoucher->jv_date = $date;
            $journalvoucher->jv_transaction_type = $voucher_type;
            $journalvoucher->jv_debiter = 'Expense Accounts';
            $journalvoucher->jv_crediter = $user->usrprf_name;
            $journalvoucher->jv_deb_id = NULL;
            $journalvoucher->jv_cred_id = $debiter_id;
            $journalvoucher->jv_cash_type = 'Both';
            $journalvoucher->jv_payment_type = $payment_type;
            $journalvoucher->jv_deb_role = 'Expense Account';
            $journalvoucher->jv_cred_role = $debiter_role;
            $journalvoucher->jv_paymentinstrumentno = $paymentinstrument_no;
            $journalvoucher->jv_bank = $bank;
            $journalvoucher->jv_dep_name = $depositer_name;
            $journalvoucher->jv_dep_cnic = $depositer_cnic;
            $journalvoucher->jv_depositer_contact = $depositer_contact;
            $journalvoucher->jv_branchcode = $branch_code;
            $journalvoucher->jv_description = $description;
            $journalvoucher->jv_amount = number_format($total_amount, 2, '.', '');
            $journalvoucher->jv_status = 'Y';
            $journalvoucher->jv_user_id = Auth::user()->id;
            $journalvoucher->jv_branch_id = $branch_id;
            $journalvoucher->jv_approval = 'Y';
            $journalvoucher->jv_expense_status = 'Y';
            $journalvoucher->save();
            $tempjournalvoucher->save();
            //get account type from user profile
            $userprofile_accounttype = TblUserProfile::where('type_id',$journalvoucher->cred_id)
            ->where('role',$journalvoucher->cred_role)->first();
            //insert into detail jv expense and udpate from temp detail
            foreach($cart as $list)
            {
                $detail = new TblExpenseDetail();
                $detail->user_id = Auth::user()->id;
                $detail->branch_id = $list->branch_id;
                $detail->expense_id = $list->expense_id;
                $detail->invoice_no = $invoice_no;
                $detail->account_id = $list->account_id;
                $detail->role = $list->role;
                $detail->description = $list->description;
                $detail->amount = number_format($list->amount, 2, '.', '');
                $detail->status = 'Y';
                $detail->save();
                // insert data into exepnse accounts as debiter
                $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $list->branch_id;
                $expense_account->expac_expd_id = $list->account_id;
                $expense_account->expac_total_amount = number_format($list->amount, 2, '.', '');
                $expense_account->expac_paid_amount = 0;
                $expense_account->expac_balance_amount = 0 - number_format($list->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $invoice_no;
                $expense_account->expac_payment_type = 'Debit';
                $expense_account->expac_date = $date;
                $expense_account->expac_description = 'Expense add';
                $expense_account->save();
                #if credit role Cash Account then insert into general ledger so that daily cash can be hit
                if($journalvoucher->cred_role === 'Cash Account')
                {
                    //insert into general ledger for expense accounts
                    $expenseaccount_generalledger = new TblGeneralLedger();
                    $expenseaccount_generalledger->user_id = Auth::user()->id;
                    $expenseaccount_generalledger->branch_id = $list->branch_id;
                    $expenseaccount_generalledger->account_id = $list->account_id;
                    $expenseaccount_generalledger->role = $list->role;
                    $expenseaccount_generalledger->invoice_no = $invoice_no;
                    $expenseaccount_generalledger->date = $date;
                    if($userprofile_accounttype->account_type === 'Cash Account')
                    {
                        $expenseaccount_generalledger->type = 'PMT Debit';
                    }
                    else
                    {
                        $expenseaccount_generalledger->type = 'Petty Cash Expense';
                    }
                    $expenseaccount_generalledger->transaction_type = $journalvoucher->jv_transaction_type;
                    $expenseaccount_generalledger->freight = 0;
                    $expenseaccount_generalledger->debit = number_format($list->amount, 2, '.', '');
                    $expenseaccount_generalledger->credit = 0;
                    $expenseaccount_generalledger->balance = number_format($list->amount, 2, '.', '');
                    $expenseaccount_generalledger->save();
                }
                
            }
            TempExpenseDetail::where('status','Y')->where('approval','new')->delete();
            foreach($cart as $list)
            {
                $list->status = 'Y';
                $list->save();
            }
                //insert into cash account or expense account as credit
                if($journalvoucher->cred_role === 'Cash Account')
                {
                    $cash_account = new TblCashAccount();
                    $cash_account->cashac_user_id = Auth::user()->id;
                    $cash_account->cashac_branch_id = $branch_id;
                    $cash_account->cashac_cashprf_id = $debiter_id;
                    $cash_account->cashac_total_bill_amount = 0;
                    $cash_account->cashac_paid_amount = number_format($total_amount, 2, '.', '');
                    $cash_account->cashac_balance = 0 - number_format($total_amount, 2, '.', '');
                    $cash_account->cashac_invoice_no = $invoice_no;
                    $cash_account->cashac_payment_type = 'Credit';
                    $cash_account->cashac_payment_method = 'By Cash';
                    $cash_account->cashac_date = $date;
                    $cash_account->cashac_description = 'JV Entery';
                    $cash_account->save();
                }
                
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $invoice_no;
                $generalledger->date = $date;
                if($userprofile_accounttype->account_type === 'Cash Account')
                {
                    $generalledger->type = 'PMT Debit';
                }
                else
                {
                    $generalledger->type = 'Petty Cash Expense';
                }
                $generalledger->transaction_type = $journalvoucher->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($total_amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($total_amount, 2, '.', '');
                $generalledger->save();
            }
           
            $journalvoucherdata = TblJournalVoucher::where('jv_invoice_no',$invoice_no)->first();
            $detaildata = TblExpenseDetail::where('expdd_invoice_no',$invoice_no)->where('status','Y')->get();
            $rpt_data = TblBusinessDetails::latest('id')->first();
            $branch = TblBranch::where('id',$branch_id)->first();
            $enteryuser = User::where('id',$journalvoucherdata->user_id)->first();
            $totalexpenseamount =0;
            $invoice="";
            $invoice = '
                <div class="container printreceipt">
                    <div class="myDiv">
                        <center>
                            <div class="mb-3">
                                <div id="comp_logo_name">
                                    <h2 class="pt-0 mt-3"><strong>' . ( $rpt_data->Bus_Name ?? 'Technic Mentors') . '</strong></h2>
                                </div>
                                <div id="comp_logo_name">
                                    <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>' . $branch->bran_name . '</strong></h4>
                                    <h5 class="mb-2" style="text-decoration: underline;">' . $branch->bran_address . '</h5>
                                    <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>'.$journalvoucherdata->jv_transaction_type.' Voucher</strong></h4>
                                </div>
                            </div>
                        </center>
                        <hr>
                        <div class="row" style="height: 100%;">
                            <div class="col-md-6" style="border-right: 1px solid black; height: 100%;">
                                <p ><span><b>Invoice# </b></span>' . ($journalvoucherdata->tempjv_invoice_no) . '</p>
                                <p style="margin-top:-20px"><span><b>Date:</b></span>' . Carbon::parse($journalvoucherdata->tempjv_date)->format('d-M-Y') . '</p>
                                <p style="margin-top:-15px"><span><b>Amount:</b></span>' . ($journalvoucherdata->jv_amount ?? '--') . '</p>
                                                                <p style="margin-top:-20px"><span><b>Invoice Status:&nbsp;&nbsp;</b></span>' . ($journalvoucherdata->jv_approval === 'Y' ? 'Finalized' : 'Not Finalized') . '</p>
                                </div>
                                <div class="col-md-6">
                                    <p><span><b>Voucher Type:</b></span>' . ($journalvoucherdata->jv_transaction_type ?? '--') . '</p>
                                    
                                    <p style="margin-top:-20px"><span><b>Entery User:</b></span>' . ($enteryuser->name ?? '--') . '</p>
                                    <p style="margin-top:-20px"><span><b>Payment Instrument#:</b></span>' . ($journalvoucherdata->jv_paymentinstrumentno ?? '--') . '</p>
                            </div>
                                <br>';
                            $invoice .= '
                        </div>
                        <div class="row">
                            <div class="col-md-11">
                                <p class="d-flex">
                                    <span><b>Debiter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_debiter . '</span>
                                </p>
                            </div>
                            <div class="col-md-11">
                                <p class="d-flex" style="margin-top:-20px">
                                    <span><b>Crediter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_crediter . '</span>
                                </p>
                            </div>
                        </div>
                        <table style="border: 1px solid black;width: 90%;">
                                <thead style="padding: 1px;border: 1px solid black;">
                                    <tr style="padding: 1px;border: 1px solid black;">
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Sr#</th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Expense Account</th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Narration</th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody style="padding: 1px;border: 1px solid black;">';

                                foreach ($detaildata as $key => $list) {
                                $sr = $key + 1;
                                $totalexpenseamount +=$list->amount;
                                $expenseaccountsname = TblExpenditure::where('id',$list->account_id)->first();
                                $invoice .= '<tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;">' . $sr . '</td>
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .$expenseaccountsname->bussiness_name . '</td>
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .($list->description ?? '--') . '</td>
                                <td style="padding: 1px;border: 1px solid black;">' . $list->amount . '</td>
                                </tr>';
                            }

                        $invoice .= '
                        <tr style="padding: 1px;border: 1px solid black;">
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Total</th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">'.number_format($totalexpenseamount, 2, '.', '').'</th>
                                    </tr>
                        </tbody></table><br>
                        <table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Description</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">
                            <tr style="padding: 1px;border: 1px solid black;">
                                <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' . ($journalvoucherdata->description ?? '--') . '</td>
                    </tr>';
                    $invoice .= '</tbody>
                    </table>
                    <hr>
                    <div class="col-sm-12 mb-4">
                        <hr>
                        <center>' . DNS1D::getBarcodeSVG($journalvoucherdata->tempjv_invoice_no, "C128", 1.4, 50) . '</center>
                    </div>
                    <center>
                        <div class="col-xl-12 mx-auto mt-2">
                            <h5 class="m-0">Thank you for your visit</h5>
                            <h6 class="m-0"><b>Software Developed with love by</b></h6>
                            <h6 class="m-0">Technic Mentors | +923111122144</h6>
                        </div>
                    </center>
                </div>
                <br>
                <center>
                    <a class="btn btn-light text-capitalize border-0" onclick="printA4();" data-mdb-ripple-color="dark">
                        <i class="fas fa-print text-primary"></i> Print
                    </a>
                </center>
            </div>';

            return response()->json([
                "status"=>200,
                "invoice"=>$invoice,
            ]);            
        
    }
    public function canceljournalvoucherinvoicedata(Request $request)
    {
        $id = $request->id;
        $journalvoucher=TblTempJournalVoucher::find($id);
        return response()->json([
            "journalvoucher"=>$journalvoucher,
        ]);
    }
    public function storecanceljournalvoucherinvoice(Request $request)
    {
        $invoice_no = $request->journalvoucherinvoice_no;
        $journalvoucher = TblTempJournalVoucher::where('tempjv_invoice_no',$invoice_no)->first();
        if($request->reason)
        {
            $journalvoucher->tempjv_cancel_status = 'Y';
            $journalvoucher->tempjv_cancel_reason = $request->reason;
            $journalvoucher->tempjv_cancel_date = Carbon::now()->format('Y-m-d');
            $journalvoucher->tempjv_cancel_user_id = Auth::user()->id;
            $journalvoucher->save();
            return response()->json(["status"=>200]);
        }
        else
        {
            return response()->json(["status"=>201]);            
        }
    }
    public function cancelledjvinvoices()
    {
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $mytime = Carbon::now()->format('Y-m-d');
        return view('journals.cancelledjvinvoices',compact('mytime','rpt_data'));
    }
    public function fetchcancelledjvinvoiceslist(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        
            if($from != "" && $to != "")
            {
                $orderlis = DB::table('tbl_temp_journal_vouchers')
                ->whereDate('tbl_temp_journal_vouchers.tempjv_cancel_date','>=',$from)
                ->whereDate('tbl_temp_journal_vouchers.tempjv_cancel_date','<=',$to)
                ->where('tbl_temp_journal_vouchers.tempjv_cancel_status','=','Y')
                ->select('tbl_temp_journal_vouchers.*')
                ->orderBy('tbl_temp_journal_vouchers.id','ASC')
                ->get();
            }
            
            
        
        $output='';

        if($orderlis->count()>0)
        {

            $output .='<table id="example" class="display table-bordered table-sm" style="width:100%">
            <thead style="background-color:lightgray;color:black" >
            <tr style="padding: 1px;" >
                <th class="text-center" style="padding: 1px;">Sr#</th>
                <th class="text-center" style="padding: 1px;">Cancelled Date</th>
                <th class="text-center" style="padding: 1px;">Invoice#</th>
                <th class="text-center" style="padding: 1px;">Debiter</th>
                <th class="text-center" style="padding: 1px;">Crediter</th>
                <th class="text-center" style="padding: 1px;">Amount</th>
                <th class="text-center" style="padding: 1px;">Status</th>
                <th class="text-center" style="padding: 1px;">Action</th>  
            </tr>
            </thead>
            <tbody>';
            $jvinvoicestatus="";
            foreach($orderlis as $key=> $list)
            // Access the value associated with a specific ID
            {
                $sr=$key+1;
               
                $jvinvoicestatus = '<span class="badge badge-danger">Cancelled</span>';
                
                    $output .='
                    <tr  style="padding: 1px;"  >
                    <td class="text-left" style="padding: 1px;" >'.$sr.'</td>              
                    <td class="text-left" style="padding: 1px;" >'.date('d-m-Y', strtotime($list->tempjv_cancel_date)).'</td>
                    <td class="text-left" style="padding: 1px;" >'.$list->tempjv_invoice_no.'</td>
                   
                    <td class="text-left" style="padding: 1px;" >'.$list->tempjv_debiter.'</td>
                    <td class="text-left" style="padding: 1px;" >'.$list->tempjv_crediter.'</td>
                    ';
                    $output .='<td class="text-right" style="padding: 1px;">'.number_format($list->tempjv_amount, 2, '.', ',').'</td>';
                    $output .='<td class="text-left" style="padding: 1px;" >'.$jvinvoicestatus.'</td>';
                    $output .= '<td class="text-left" style="padding: 1px;">
                        <!-- Action buttons dropdown -->
                        <div class="btn-group">
                            <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                                Actions
                            </button>
                            <div class="dropdown-menu dropdown-menu-left p-2">
                                <!-- Show Task action -->
                                <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#showmodal" title="Show Task" class="d-flex align-items-center text-primary showicon" data-original-title="Show Task">
                                    <i class="fa fa-eye mr-2"></i> Show Payment State
                                </a>
                                
                                <!-- View Reason action -->
                                <a href="#" id="' . $list->id . '" data-toggle="modal" data-target="#cancelreason" title="View Reason" class="d-flex align-items-center text-success showreasonIcon" data-original-title="View Task">
                                    <i class="fa fa-file-text mr-2"></i> View Reason
                                </a>
                            </div>
                        </div>
                    </td>';

                
                $output .= '</tr>';
            }
            $output .='</tbody></table>';
        }
        else 
        {
            $output .='<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
        }
        return response()->json($output);       
    }
    public function showcanceljvinvoicereason(Request $request)
    {
        $id = $request->id;
        $jvinvoice = TblTempJournalVoucher::find($id);
        $usermaker = User::where('id',$jvinvoice->tempjv_cancel_user_id)->first();
        return response()->json([
            "jvinvoice"=>$jvinvoice,
            "usermaker"=>$usermaker,
        ]);
    }
    public function dailycashpayments()
    {
        $mytime = Carbon::now()->format('Y-m-d');
       
            $users = TblUserProfile::where('usrprf_user_status', 'Hybrid')
            ->where('usrprf_name', '!=', 'walk_in_customer')
            ->orderBy('usrprf_name', 'asc')
            ->get();
            $cashusers = TblUserProfile::where('usrprf_user_status', 'Hybrid')
            ->where('usrprf_name', '!=', 'walk_in_customer')
            ->orderBy('usrprf_name', 'asc')
            ->get();
            $bankusers = TblUserProfile::where('usrprf_user_status', 'Hybrid')
            ->where('usrprf_role', '=', 'Bank Account')
            ->orderBy('usrprf_name', 'asc')
            ->get(); 
        
        return view('journals.dailycashpayments',compact('mytime','users','cashusers','bankusers'));
    }
    public function storecashreceivedpayment(Request $request)
    {
       
        //insert data into tbl_journal_voucher
        $payment_type="";
        $paymentinstrumentnumber="";
        $bank="";
        $branchcode="";

        $cred_user_id="";
        $credit_id="";
        $credit_role="";

        $deb_user_id = "";
        $debiter_id = "";
        $debiter_role = "";
        $invoice_no="";
        if($request->transaction_type == 'Cash Paid' || $request->transaction_type == 'Cash Received')
        {
            $payment_type = $request->cashpayment_type;
            $paymentinstrumentnumber = $request->cashpaymentinstrumentnumber;
            $bank = $request->cashbank;
            $branchcode = $request->cashbranchcode;
        }
        else
        {
            $payment_type = $request->payment_type;
            $paymentinstrumentnumber = $request->paymentinstrumentnumber;
            $bank = $request->bank;
            $branchcode = $request->branchcode;
        }
        if($request->transaction_type == 'Cash Received' && $request->credit_id == NULL)
        {
            $cred_user_id = $request->cashcred_user_id;
            $credit_id = $request->cashcredit_id;
            $credit_role = $request->cashcredit_role;
        }
        else
        {
            $cred_user_id = $request->cred_user_id;
            $credit_id = $request->credit_id;
            $credit_role = $request->credit_role;
        }
        if($request->transaction_type == 'Cash Received' && $request->debiter_id == NULL)
        {
            $deb_user_id = $request->cashdeb_user_id;
            $debiter_id = $request->cashdebiter_id;
            $debiter_role = $request->cashdebiter_role;
            
        }
        else
        {
            $deb_user_id = $request->deb_user_id;
            $debiter_id = $request->debiter_id;
            $debiter_role = $request->debiter_role;
        }
        

            /* $duplicatedata = TblJournalVoucher::where('branch_id',$request->branch_id)
                ->where('date',$request->date)
                ->where('transaction_type','=',$request->transaction_type)
                ->where('deb_id','=',$debiter_id)
                ->where('cred_id','=',$credit_id)
                ->where('deb_role',$debiter_role)
                ->where('cred_role',$credit_role)
                ->where('description',$request->description)
                ->count();
            if($duplicatedata > 0)
            {
                return response()->json(["status"=>204]);
            } */

        
            if($debiter_id == NULL)
            {
                return response()->json(["status"=>202]);
            }
            elseif($credit_id == NULL)
            {
                return response()->json(["status"=>203]);
            }
            //check debit and credit account holder should not be same
            if ($debiter_id == $credit_id && $debiter_role == $credit_role) 
            {
                return response()->json(["status"=>201]);
            }
            //get branch_id
            if($credit_role == 'Student')
            {
                $creditbranch_id = TblCandidate::where('id',$credit_id)->first();
            }
           
            else if($credit_role == 'Employee')
            {
                $creditbranch_id = TblEmployee::where('id',$credit_id)->first();
            }
            
            else if($credit_role == 'Expense Account')
            {
                $creditbranch_id = TblExpenditure::where('id',$credit_id)->first();
            }
            else if($credit_role == 'Cash Account')
            {
                $creditbranch_id = TblCashAccountProfile::where('id',$credit_id)->first();
            }
            else if($credit_role == 'Bank Account')
            {
                $creditbranch_id = TblBankProfile::where('id',$credit_id)->first();
            }
                // Check if there's an existing invoice number for the branch
                $invoiceNo = TblInvoiceNo::first();

                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->inv_cashreceived_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->inv_cashreceived_no++;
                    $invoiceNo->save();
                }

                $invoice_no = 'CR-' . $invoiceNo->inv_cashreceived_no;
         
            
            //add data into jounal voucher table
            $journals = new TblJournalVoucher();
            $journals->jv_invoice_no = $invoice_no;
            $journals->jv_date = $request->date;
            $journals->jv_deb_id = $debiter_id;
            $journals->jv_cred_id = $credit_id;
            $journals->jv_deb_role = $debiter_role;
            $journals->jv_cred_role = $credit_role;
            if($debiter_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
           
            //save crediter name
            if($credit_role == 'Student')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Supplier')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Supplier')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Employee')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Employee')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Transporter')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Transporter')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Expense Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Bank Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Revenue Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Revenue Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Sales Man')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Sales Man')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Market Manager')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Market Manager')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            $journals->jv_cash_type = $request->cash_type;
            $journals->jv_jv_transaction_type = $request->transaction_type;
            $journals->jv_payment_type = $payment_type;
            $journals->jv_bank = $bank;
            $journals->jv_paymentinstrumentno = $paymentinstrumentnumber;
            $journals->jv_branchcode = $branchcode;
            $journals->jv_description = $request->description;
            if($request->cash_type == 'Both')
            {
                $journals->jv_dep_name = $request->dep_name;
                $journals->jv_dep_cnic = $request->dep_cnic;
                $journals->jv_depositer_contact = $request->depositer_contact;
            }
            elseif($request->transaction_type == 'Cash Received')
            {
                $journals->jv_status = 'Cash Received';
            }
            elseif($request->transaction_type == 'Cash Paid')
            {
                $journals->jv_status = 'Cash Paid';
            }
            $journals->jv_amount = number_format($request->amount, 2, '.', '');
            $journals->jv_status = 'Y';
            $journals->jv_approval = 'Y';
            $journals->jv_user_id = Auth::user()->id;
            $journals->jv_branch_id = NULL;
            $journals->save();
        
        //(6)if debiter is Cash Account Profile
        if ($credit_role == 'Student' && $debiter_role == 'Cash Account')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Employee' && $debiter_role == 'Cash Account')
        {
            //add data into employee account table for credit (Employee Account is Crediter cash out)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $credit_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = NULL;
            $employee_account->empac_withdrawl = 0;
            $employee_account->empac_income = number_format($request->amount, 2, '.', '');
            $employee_account->empac_payment_type = 'Credit';
            $employee_account->empac_invoice_no = $invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = NULL;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Cash Account')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = NULL;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = NULL;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Cash Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = NULL;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();

            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = NULL;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Cash Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = NULL;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = NULL;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
           
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = NULL;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        
        return response()->json(["status"=>200]);
    }
    public function storecashpaidpayment(Request $request)
    {
        //insert data into tbl_journal_voucher
        $payment_type="";
        $paymentinstrumentnumber="";
        $bank="";
        $branchcode="";

        $cred_user_id="";
        $credit_id="";
        $credit_role="";

        $deb_user_id = "";
        $debiter_id = "";
        $debiter_role = "";
        $invoice_no="";
        if($request->transaction_type == 'Cash Paid' || $request->transaction_type == 'Cash Received')
        {
            $payment_type = $request->cashpayment_type;
            $paymentinstrumentnumber = $request->cashpaymentinstrumentnumber;
            $bank = $request->cashbank;
            $branchcode = $request->cashbranchcode;
        }
        else
        {
            $payment_type = $request->payment_type;
            $paymentinstrumentnumber = $request->paymentinstrumentnumber;
            $bank = $request->bank;
            $branchcode = $request->branchcode;
        }
        if($request->transaction_type == 'Cash Paid' && $request->credit_id == NULL)
        {
            $cred_user_id = $request->cashcred_user_id;
            $credit_id = $request->cashcredit_id;
            $credit_role = $request->cashcredit_role;
        }
        else
        {
            $cred_user_id = $request->cred_user_id;
            $credit_id = $request->credit_id;
            $credit_role = $request->credit_role;
        }
        if($request->transaction_type == 'Cash Paid' && $request->debiter_id == NULL)
        {
            $deb_user_id = $request->cashdeb_user_id;
            $debiter_id = $request->cashdebiter_id;
            $debiter_role = $request->cashdebiter_role;
            
        }
        else
        {
            $deb_user_id = $request->deb_user_id;
            $debiter_id = $request->debiter_id;
            $debiter_role = $request->debiter_role;
        }
        

        /* $duplicatedata = TblJournalVoucher::where('branch_id',$request->branch_id)
            ->where('date',$request->date)
            ->where('transaction_type','=',$request->transaction_type)
            ->where('deb_id','=',$debiter_id)
            ->where('cred_id','=',$credit_id)
            ->where('deb_role',$debiter_role)
            ->where('cred_role',$credit_role)
            ->where('description',$request->description)
            ->count();
        if($duplicatedata > 0)
        {
            return response()->json(["status"=>204]);
        } */

        
            if($debiter_id == NULL)
            {
                return response()->json(["status"=>202]);
            }
            elseif($credit_id == NULL)
            {
                return response()->json(["status"=>203]);
            }
            //check debit and credit account holder should not be same
            if ($debiter_id == $credit_id && $debiter_role == $credit_role) 
            {
                return response()->json(["status"=>201]);
            }
            //get branch_id
            if($debiter_role == 'Student')
            {
                $debitbranch_id = TblCandidate::where('id',$debiter_id)->first();
            }
            
            else if($debiter_role == 'Employee')
            {
                $debitbranch_id = TblEmployee::where('id',$debiter_id)->first();
            }
           
            else if($debiter_role == 'Expense Account')
            {
                $debitbranch_id = TblExpenditure::where('id',$debiter_id)->first();
            }
            else if($debiter_role == 'Cash Account')
            {
                $debitbranch_id = TblCashAccountProfile::where('id',$debiter_id)->first();
            }
            else if($debiter_role == 'Bank Account')
            {
                $debitbranch_id = TblBankProfile::where('id',$debiter_id)->first();
            }
            
            
            

                // Check if there's an existing invoice number for the branch
                $invoiceNo = TblInvoiceNo::where('branch_id', NULL )->first();

                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->branch_id = NULL;
                    $invoiceNo->inv_cashpaid_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->inv_cashpaid_no++;
                    $invoiceNo->save();
                }

                $invoice_no =  'CP-' . $invoiceNo->inv_cashpaid_no;
            //add data into jounal voucher table
            $journals = new TblJournalVoucher();
            $journals->jv_invoice_no = $invoice_no;
            $journals->jv_date = $request->date;
            $journals->jv_deb_id = $debiter_id;
            $journals->jv_cred_id = $credit_id;
            $journals->jv_deb_role = $debiter_role;
            $journals->jv_cred_role = $credit_role;
            if($credit_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
           
            //save debiter name
            if($debiter_role == 'Student')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            
            else if($debiter_role == 'Employee')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Employee')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
           
            else if($debiter_role == 'Expense Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Bank Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            
            $journals->jv_cash_type = $request->cash_type;
            $journals->jv_transaction_type = $request->transaction_type;
            $journals->jv_payment_type = $payment_type;
            $journals->jv_bank = $bank;
            $journals->jv_paymentinstrumentno = $paymentinstrumentnumber;
            $journals->jv_branchcode = $branchcode;
            $journals->jv_description = $request->description;
            if($request->cash_type == 'Both')
            {
                $journals->jv_dep_name = $request->dep_name;
                $journals->jv_dep_cnic = $request->dep_cnic;
                $journals->jv_depositer_contact = $request->depositer_contact;
            }
            elseif($request->transaction_type == 'Cash Received')
            {
                $journals->jv_status = 'Cash Received';
            }
            elseif($request->transaction_type == 'Cash Paid')
            {
                $journals->jv_status = 'Cash Paid';
            }
            $journals->jv_amount = number_format($request->amount, 2, '.', '');
            $journals->jv_status = 'Y';
            $journals->jv_approval = 'Y';
            $journals->jv_user_id = Auth::user()->id;
            $journals->jv_branch_id = NULL;
            $journals->save();
        
        //(6)if crediter is Cash Account Profile
        if($credit_role == 'Cash Account' && $debiter_role == 'Student')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $debitbranch_id->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            //add data into customer account table for debit (Customer Account is debiter cash in)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_branch_id = $debitbranch_id->branch_id;
            $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_paid_amount = 0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }

        elseif($credit_role == 'Cash Account' && $debiter_role == 'Employee')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $debitbranch_id->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $debitbranch_id->branch_id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }


        elseif($credit_role == 'Cash Account' && $debiter_role == 'Expense Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $debitbranch_id->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $debitbranch_id->branch_id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Cash Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $debitbranch_id->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();

            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $debitbranch_id->branch_id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();
          
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            $generalledger->transaction_type =  $journals->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Bank Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $debitbranch_id->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();

            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $debitbranch_id->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
         
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $debitbranch_id->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }


        return response()->json(["status"=>200]);
    }
    public function storejvpayment(Request $request)
    {
        
        //insert data into tbl_journal_voucher
        $payment_type="";
        $paymentinstrumentnumber="";
        $bank="";
        $branchcode="";

        $cred_user_id="";
        $credit_id="";
        $credit_role="";

        $deb_user_id = "";
        $debiter_id = "";
        $debiter_role = "";
        $invoice_no="";
        
        $payment_type = $request->payment_type;
        $paymentinstrumentnumber = $request->paymentinstrumentnumber;
        $bank = $request->bank;
        $branchcode = $request->branchcode;
        
        $cred_user_id = $request->cred_user_id;
        $credit_id = $request->credit_id;
        $credit_role = $request->credit_role;
        
        $deb_user_id = $request->deb_user_id;
        $debiter_id = $request->debiter_id;
        $debiter_role = $request->debiter_role;
        
        
            if($debiter_id == NULL)
            {
                return response()->json(["status"=>202]);
            }
            elseif($credit_id == NULL)
            {
                return response()->json(["status"=>203]);
            }
            //check debit and credit account holder should not be same
            if ($debiter_id == $credit_id && $debiter_role == $credit_role) 
            {
                return response()->json(["status"=>201]);
            }
            //get branch_id
            if($debiter_role == 'Student')
            {
                $debitbranch_id = TblCandidate::where('id',$debiter_id)->first();
            }
            
            else if($debiter_role == 'Employee')
            {
                $debitbranch_id = TblEmployee::where('id',$debiter_id)->first();
            }
            
            else if($debiter_role == 'Expense Account')
            {
                $debitbranch_id = TblExpenditure::where('id',$debiter_id)->first();
            }
            else if($debiter_role == 'Cash Account')
            {
                $debitbranch_id = TblCashAccountProfile::where('id',$debiter_id)->first();
            }
            else if($debiter_role == 'Bank Account')
            {
                $debitbranch_id = TblBankProfile::where('id',$debiter_id)->first();
            }
            
            /* if($debitbranch_id->branch_id != NULL)
            {
                $branch = TblBranch::where('id',$debitbranch_id->branch_id)->first();
                $branch_id = $branch->id;
                $branch_abbreviation = $branch->abbreviation;
    
                // Check if there's an existing invoice number for the branch
                $invoiceNo = TblInvoiceNo::where('branch_id', $branch_id)->first();
    
                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->branch_id = $branch_id;
                    $invoiceNo->inv_jv_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->inv_jv_no++;
                    $invoiceNo->save();
                }
    
                $invoice_no = $branch_abbreviation . '-JV-' . $invoiceNo->inv_jv_no;
            }
            else
            { */
                

                // Check if there's an existing invoice number for the branch
                $invoiceNo = TblInvoiceNo::first();

                if (is_null($invoiceNo)) {
                    // No existing invoice number for this branch, create a new one
                    $invoiceNo = new TblInvoiceNo();
                    $invoiceNo->inv_jv_no = 1;
                    $invoiceNo->save();
                } else {
                    // Increment the existing invoice number for the branch
                    $invoiceNo->inv_jv_no++;
                    $invoiceNo->save();
                }

                $invoice_no =  'PMT-' . $invoiceNo->inv_jv_no;
            /* } */
            
            //add data into jounal voucher table
            $journals = new TblJournalVoucher();
            $journals->jv_invoice_no = $invoice_no;
            $journals->jv_date = $request->date;
            $journals->jv_deb_id = $debiter_id;
            $journals->jv_cred_id = $credit_id;
            $journals->jv_deb_role = $debiter_role;
            $journals->jv_cred_role = $credit_role;
            
            if($debiter_role == 'Student')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Supplier')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Supplier')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Employee')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Employee')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Transporter')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Transporter')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Expense Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Bank Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Revenue Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Revenue Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Sales Man')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Sales Man')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            else if($debiter_role == 'Market Manager')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Market Manager')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
                $journals->jv_debiter = $user->usrprf_name;
            }
            //save crediter name
            if($credit_role == 'Student')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            
            else if($credit_role == 'Employee')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Employee')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            
            else if($credit_role == 'Expense Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Cash Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
            else if($credit_role == 'Bank Account')
            {
                //get data from user table
                $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
                $journals->jv_crediter = $user->usrprf_name;
            }
           
            $journals->jv_cash_type = $request->cash_type;
            $journals->jv_jv_transaction_type = $request->transaction_type;
            $journals->jv_payment_type = $payment_type;
            $journals->jv_bank = $bank;
            $journals->jv_paymentinstrumentno = $paymentinstrumentnumber;
            $journals->jv_branchcode = $branchcode;
            $journals->jv_description = $request->description;
            if($request->cash_type == 'Both')
            {
                $journals->jv_dep_name = $request->dep_name;
                $journals->jv_dep_cnic = $request->dep_cnic;
                $journals->jv_depositer_contact = $request->depositer_contact;
            }
            elseif($request->transaction_type == 'Cash Received')
            {
                $journals->jv_status = 'Cash Received';
            }
            elseif($request->transaction_type == 'Cash Paid')
            {
                $journals->jv_status = 'Cash Paid';
            }
            $journals->jv_amount = number_format($request->amount, 2, '.', '');
            $journals->jv_status = 'Y';
            $journals->jv_approval = 'Y';
            $journals->jv_user_id = Auth::user()->id;
            $journals->jv_branch_id = NULL;
            $journals->save();
            if ($credit_role == 'Student' && $debiter_role == 'Student')
            {
                //add data into customer account table for credit (Customer is Crediter cash out)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_total_bill_amount = 0;
                $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_payment_type = 'Credit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $credit_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                // add data into customer account table for debit (Customer is Debiter Cash in )
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_paid_amount = 0;
                $customer_account->custac_payment_type = 'Debit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $debiter_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            elseif($credit_role == 'Supplier' && $debiter_role == 'Student')
            {
                //add data into supplier account table for credit (Supplier is crediter Cash Out)
                $supplier_account = new SupplierAccount();
                $supplier_account->user_id = Auth::user()->id;
                $supplier_account->branch_id = $journals->branch_id;
                $supplier_account->payment_type = 'Credit';
                $supplier_account->total_bill_amount = 0;
                $supplier_account->paid_amount = number_format($request->amount, 2, '.', '');
                $supplier_account->supp_invoice_no = $journals->jv_invoice_no;
                $supplier_account->supp_id = $credit_id;
                $supplier_account->payment_method = 'By Cash';
                $supplier_account->balance = 0 - number_format($request->amount, 2, '.', '');
                $supplier_account->supp_acc_date = $request->date;
                $supplier_account->save();
                //add data into customer account table for debit (Customer is crediter Cash In)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount =number_format($request->amount, 2, '.', '');
                $customer_account->custac_paid_amount = 0;
                $customer_account->custac_payment_type = 'Debit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $debiter_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = number_format($request->amount, 2, '.', '') - 0;
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
                
            }
            elseif($credit_role == 'Employee' && $debiter_role == 'Student')
            {
                //add data into employee account table for credit (Employee is crediter cash out)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $credit_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $journals->branch_id;
                $employee_account->empac_withdrawl = 0;
                $employee_account->empac_income = number_format($request->amount, 2, '.', '');
                $employee_account->empac_payment_type = 'Credit';
                $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                //add data into customer account table for debit (Customer is debiter cash in)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount =$request->amount;
                $customer_account->custac_paid_amount =  0;
                $customer_account->custac_payment_type = 'Debit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $debiter_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
                
            }
            elseif($credit_role == 'Transporter' && $debiter_role == 'Student')
            {
                //add data into transporter account table for credit (Transporter is crediter cash out)
                $transporter_account = new TblTransporterAccount();
                $transporter_account->transporter_id = $credit_id;
                $transporter_account->user_id = Auth::user()->id;
                $transporter_account->branch_id = $journals->branch_id;
                $transporter_account->transporter_earning = 0;
                $transporter_account->transporter_withdraw_amount = number_format($request->amount, 2, '.', '');
                $transporter_account->payment_type = 'Credit';
                $transporter_account->transporter_invoice_no = $journals->jv_invoice_no;
                $transporter_account->transporter_acc_date = $request->date;
                $transporter_account->processed_by = Auth::user()->name;
                $transporter_account->balance = 0 - number_format($request->amount, 2, '.', '');
                $transporter_account->save();
                //add data into customer account table for debit (Customer is debiter cash in)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_paid_amount = 0;
                $customer_account->custac_payment_type = 'Debit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $debiter_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
                
            }
            elseif($credit_role == 'Expense Account' && $debiter_role == 'Student')
            {
                //add data into expense account table for credit (Expense Account is crediter cash out)
                $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $journals->branch_id;
                $expense_account->expac_expd_id = $credit_id;
                $expense_account->expac_total_amount = 0;
                $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $journals->jv_invoice_no;
                $expense_account->expac_payment_type = 'Credit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
                //add data into customer account table for debit (Customer is debiter cash in)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_paid_amount = 0;
                $customer_account->custac_payment_type = 'Debit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $debiter_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                    
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
                
            }
            elseif($credit_role == 'Cash Account' && $debiter_role == 'Student')
            {
                //add data into cash account table for credit (Cash Account is crediter cash out)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $journals->branch_id;
                $cash_account->cashac_cashprf_id = $credit_id;
                $cash_account->cashac_total_bill_amount = 0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
                //add data into customer account table for debit (Customer Account is debiter cash in)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_paid_amount = 0;
                $customer_account->custac_payment_type = 'Debit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $debiter_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Bank Account' && $debiter_role == 'Student')
            {
                //add data into bank account table for credit (Bank Account is crediter cash out)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $credit_id;
                $bank_account->bankac_total_bill_amount = 0;
                $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_payment_type = 'Credit';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();
                //add data into customer account table for debit (Customer is debiter cash in)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_paid_amount = 0;
                $customer_account->custac_payment_type = 'Debit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $debiter_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = $request->amount - 0;
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Revenue Account' && $debiter_role == 'Student')
            {
                //add data into revenue account table for credit (Revenue Account is Crediter cash out)
                $revenue_account = new TblRevenueAccount();
                $revenue_account->user_id = Auth::user()->id;
                $revenue_account->branch_id = $journals->branch_id;
                $revenue_account->revenue_id = $credit_id;
                $revenue_account->invoice_no = $journals->jv_invoice_no;
                $revenue_account->total_amount = 0;
                $revenue_account->paid_amount = number_format($request->amount, 2, '.', '');
                $revenue_account->balance = 0 - number_format($request->amount, 2, '.', '');
                $revenue_account->date = $request->date;
                $revenue_account->payment_type = 'Credit';
                $revenue_account->save();
                //add data into customer account table for debit (Customer Account is debiter cash in)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_paid_amount = 0;
                $customer_account->custac_payment_type = 'Debit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $debiter_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            
            
            //(3)-if debiter is employee  
            if ($credit_role == 'Student' && $debiter_role == 'Employee')
            {
                //add data into customer account table for credit (Customer is crediter cash out)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount = 0;
                $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_payment_type = 'Credit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $credit_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                //add data into employee account table for debit (Employee is debiter cash in)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $debiter_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $journals->branch_id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = $request->amount - 0;
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            
            elseif($credit_role == 'Employee' && $debiter_role == 'Employee')
            {
                //add data into employee account table for credit (Employee Account is Crediter cash out)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $credit_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $journals->branch_id;
                $employee_account->empac_withdrawl = 0;
                $employee_account->empac_income = number_format($request->amount, 2, '.', '');
                $employee_account->empac_payment_type = 'Credit';
                $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                //add data into employee account table for debit (Employee is debiter cash in)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $debiter_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $journals->branch_id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = $request->amount - 0;
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            elseif($credit_role == 'Expense Account' && $debiter_role == 'Employee')
            {
                //add data into expense account table for credit (Expense Account is crediter cash out)
                $expense_account = new TblExpenseAccount();
                    $expense_account->expac_user_id = Auth::user()->id;
                    $expense_account->expac_branch_id = $journals->branch_id;
                $expense_account->expac_expd_id = $credit_id;
                $expense_account->expac_total_amount = 0;
                $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $journals->jv_invoice_no;
                $expense_account->expac_payment_type = 'Credit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
                //add data into employee account table for debit (Employee is debiter cash in)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $debiter_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $journals->branch_id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = $request->amount - 0;
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Cash Account' && $debiter_role == 'Employee')
            {
                if($request->transaction_type == 'Cash Paid')
                {
                    //add data into cash account table for credit (Cash Account is crediter cash out)
                    $cash_account = new TblCashAccount();
                    $cash_account->cashac_user_id = Auth::user()->id;
                    $cash_account->cashac_branch_id = $journals->branch_id;
                    $cash_account->cashac_cashprf_id = $credit_id;
                    $cash_account->cashac_total_bill_amount = 0;
                    $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                    $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                    $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                    $cash_account->cashac_payment_method = 'By Cash';
                    $cash_account->cashac_payment_type = 'Credit';
                    $cash_account->cashac_date = $request->date;
                    $cash_account->save();
                    //add data into employee account table for debit (Employee is debiter cash in)
                    $employee_account = new TblEmployeeAccount();
                    $employee_account->empac_emp_id = $debiter_id;
                    $employee_account->empac_user_id = Auth::user()->id;
                    $employee_account->empac_branch_id = $journals->branch_id;
                    $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                    $employee_account->empac_income = 0;
                    $employee_account->empac_payment_type = 'Debit';
                    $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                    $employee_account->empac_processed_by = Auth::user()->name;
                    $employee_account->empac_balance = number_format($request->amount, 2, '.', '');
                    $employee_account->empac_date = $request->date;
                    $employee_account->save();
                    
                    //insert data into general ledeger table
                    $generalledger = new TblGeneralLedger();
                    $generalledger->user_id = Auth::user()->id;
                    $generalledger->branch_id = $journals->branch_id;
                    $generalledger->account_id = $debiter_id;
                    $generalledger->role = $debiter_role;
                    $generalledger->invoice_no = $journals->jv_invoice_no;
                    $generalledger->date = $request->date;
                    $generalledger->type = 'PMT Debit';
                    $generalledger->transaction_type =  $journals->jv_transaction_type;
                    $generalledger->freight = 0;
                    $generalledger->debit = number_format($request->amount, 2, '.', '');
                    $generalledger->credit = 0;
                    $generalledger->balance = number_format($request->amount, 2, '.', '');
                    $generalledger->save();
                    //insert data into general ledeger table
                    $generalledger = new TblGeneralLedger();
                    $generalledger->user_id = Auth::user()->id;
                    $generalledger->branch_id = $journals->branch_id;
                    $generalledger->account_id = $credit_id;
                    $generalledger->role = $credit_role;
                    $generalledger->invoice_no = $journals->jv_invoice_no;
                    $generalledger->date = $request->date;
                    $generalledger->type = 'PMT Credit';
                    $generalledger->transaction_type =  $journals->jv_transaction_type;
                    $generalledger->freight = 0;
                    $generalledger->debit = 0;
                    $generalledger->credit = number_format($request->amount, 2, '.', '');
                    $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                    $generalledger->save();
                }
                else
                {
                    //add data into cash account table for credit (Cash Account is crediter cash out)
                    $cash_account = new TblCashAccount();
                    $cash_account->cashac_user_id = Auth::user()->id;
                    $cash_account->cashac_branch_id = $journals->branch_id;
                    $cash_account->cashac_cashprf_id = $credit_id;
                    $cash_account->cashac_total_bill_amount = 0;
                    $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                    $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                    $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                    $cash_account->cashac_payment_method = 'By Cash';
                    $cash_account->cashac_payment_type = 'Credit';
                    $cash_account->cashac_date = $request->date;
                    $cash_account->save();
                    //add data into employee account table for debit (Employee is debiter cash in)
                    $employee_account = new TblEmployeeAccount();
                    $employee_account->empac_emp_id = $debiter_id;
                    $employee_account->empac_user_id = Auth::user()->id;
                    $employee_account->empac_branch_id = $journals->branch_id;
                    $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                    $employee_account->empac_income = 0;
                    $employee_account->empac_payment_type = 'Debit';
                    $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                    $employee_account->empac_processed_by = Auth::user()->name;
                    $employee_account->empac_balance = $request->amount - 0;
                    $employee_account->empac_date = $request->date;
                    $employee_account->save();
                    
                    //insert data into general ledeger table
                    $generalledger = new TblGeneralLedger();
                    $generalledger->user_id = Auth::user()->id;
                    $generalledger->branch_id = $journals->branch_id;
                    $generalledger->account_id = $debiter_id;
                    $generalledger->role = $debiter_role;
                    $generalledger->invoice_no = $journals->jv_invoice_no;
                    $generalledger->date = $request->date;
                    $generalledger->type = 'PMT Debit';
                    $generalledger->transaction_type =  $journals->jv_transaction_type;
                    $generalledger->freight = 0;
                    $generalledger->debit = number_format($request->amount, 2, '.', '');
                    $generalledger->credit = 0;
                    $generalledger->balance = number_format($request->amount, 2, '.', '');
                    $generalledger->save();
                    //insert data into general ledeger table
                    $generalledger = new TblGeneralLedger();
                    $generalledger->user_id = Auth::user()->id;
                    $generalledger->branch_id = $journals->branch_id;
                    $generalledger->account_id = $credit_id;
                    $generalledger->role = $credit_role;
                    $generalledger->invoice_no = $journals->jv_invoice_no;
                    $generalledger->date = $request->date;
                    $generalledger->type = 'PMT Credit';
                    $generalledger->transaction_type =  $journals->jv_transaction_type;
                    $generalledger->freight = 0;
                    $generalledger->debit = 0;
                    $generalledger->credit = number_format($request->amount, 2, '.', '');
                    $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                    $generalledger->save();
                }
                
            
            }
            elseif($credit_role == 'Bank Account' && $debiter_role == 'Employee')
            {
                //add data into bank account table for credit (Bank Account is crediter cash out)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $credit_id;
                $bank_account->bankac_total_bill_amount = 0;
                $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_payment_type = 'Credit';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();
                //add data into employee account table for debit (Employee is debiter cash in)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $debiter_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $journals->branch_id;
                $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                $employee_account->empac_income = 0;
                $employee_account->empac_payment_type = 'Debit';
                $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = $request->amount - 0;
                $employee_account->empac_date = $request->date;
                $employee_account->save();

                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            
         
            //(5)-if debiter is Expense Account
            if ($credit_role == 'Student' && $debiter_role == 'Expense Account')
            {
                //add data into customer account table for credit (Customer is crediter cash out)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount = 0;
                $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_payment_type = 'Credit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $credit_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                //add data into expense account table for debit (Expense Account is debiter cash in)
                $expense_account = new TblExpenseAccount();
                    $expense_account->expac_user_id = Auth::user()->id;
                    $expense_account->expac_branch_id = $journals->branch_id;
                $expense_account->expac_expd_id = $debiter_id;
                $expense_account->expac_total_amount =$request->amount;
                $expense_account->expac_paid_amount = 0;
                $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $journals->jv_invoice_no;
                $expense_account->expac_payment_type = 'Debit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Employee' && $debiter_role == 'Expense Account')
            {
            //add data into employee account table for credit (Employee Account is Crediter cash out)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $credit_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $journals->branch_id;
            $employee_account->empac_withdrawl = 0;
            $employee_account->empac_income = number_format($request->amount, 2, '.', '');
            $employee_account->empac_payment_type = 'Credit';
            $employee_account->empac_invoice_no = $journals->jv_invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
                    $expense_account->expac_user_id = Auth::user()->id;
                    $expense_account->expac_branch_id = $journals->branch_id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $journals->jv_invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            }
            elseif($credit_role == 'Expense Account' && $debiter_role == 'Expense Account')
            {
                //add data into expense account table for credit (Expense Account is crediter cash out)
                $expense_account = new TblExpenseAccount();
                    $expense_account->expac_user_id = Auth::user()->id;
                    $expense_account->expac_branch_id = $journals->branch_id;
                $expense_account->expac_expd_id = $credit_id;
                $expense_account->expac_total_amount = 0;
                $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $journals->jv_invoice_no;
                $expense_account->expac_payment_type = 'Credit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
                //add data into expense account table for debit (Expense Account is debiter cash in)
                $expense_account = new TblExpenseAccount();
                    $expense_account->expac_user_id = Auth::user()->id;
                    $expense_account->expac_branch_id = $journals->branch_id;
                $expense_account->expac_expd_id = $debiter_id;
                $expense_account->expac_total_amount =$request->amount;
                $expense_account->expac_paid_amount = 0;
                $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $journals->jv_invoice_no;
                $expense_account->expac_payment_type = 'Debit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Cash Account' && $debiter_role == 'Expense Account')
            {
                //add data into cash account table for credit (Cash Account is crediter cash out)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $journals->branch_id;
                $cash_account->cashac_cashprf_id = $credit_id;
                $cash_account->cashac_total_bill_amount = 0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
                //add data into expense account table for debit (Expense Account is debiter cash in)
                $expense_account = new TblExpenseAccount();
                    $expense_account->expac_user_id = Auth::user()->id;
                    $expense_account->expac_branch_id = $journals->branch_id;
                $expense_account->expac_expd_id = $debiter_id;
                $expense_account->expac_total_amount =$request->amount;
                $expense_account->expac_paid_amount = 0;
                $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $journals->jv_invoice_no;
                $expense_account->expac_payment_type = 'Debit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Bank Account' && $debiter_role == 'Expense Account')
            {
                //add data into bank account table for credit (Bank Account is crediter cash out)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $credit_id;
                $bank_account->bankac_total_bill_amount = 0;
                $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_payment_type = 'Credit';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();

                //add data into expense account table for debit (Expense Account is debiter cash in)
                $expense_account = new TblExpenseAccount();
                    $expense_account->expac_user_id = Auth::user()->id;
                    $expense_account->expac_branch_id = $journals->branch_id;
                $expense_account->expac_expd_id = $debiter_id;
                $expense_account->expac_total_amount =$request->amount;
                $expense_account->expac_paid_amount = 0;
                $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $journals->jv_invoice_no;
                $expense_account->expac_payment_type = 'Debit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            
            //(6)if debiter is Cash Account Profile
            if ($credit_role == 'Student' && $debiter_role == 'Cash Account')
            {
                //add data into customer account table for credit (Customer is crediter cash out)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount = 0;
                $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_payment_type = 'Credit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $credit_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                //add data into cash account table for debit (Cash Account is debiter cash in)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $journals->branch_id;
                $cash_account->cashac_cashprf_id = $debiter_id;
                $cash_account->cashac_total_bill_amount =$request->amount;
                $cash_account->cashac_paid_amount = 0;
                $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                $cash_account->cashac_payment_type = 'Debit';
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Employee' && $debiter_role == 'Cash Account')
            {
                if($request->transaction_type == 'Cash Paid')
                {
                    //add data into employee account table for credit (Employee Account is Crediter cash out)
                    $employee_account = new TblEmployeeAccount();
                    $employee_account->empac_emp_id = $credit_id;
                    $employee_account->empac_user_id = Auth::user()->id;
                    $employee_account->empac_branch_id = $journals->branch_id;
                    $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
                    $employee_account->empac_income = 0;
                    $employee_account->empac_payment_type = 'Debit';
                    $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                    $employee_account->empac_processed_by = Auth::user()->name;
                    $employee_account->empac_balance = number_format($request->amount, 2, '.', '');
                    $employee_account->empac_date = $request->date;
                    $employee_account->save();
                    //add data into cash account table for debit (Cash Account is debiter cash in)
                    $cash_account = new TblCashAccount();
                    $cash_account->cashac_user_id = Auth::user()->id;
                    $cash_account->cashac_branch_id = $journals->branch_id;
                    $cash_account->cashac_cashprf_id = $debiter_id;
                    $cash_account->cashac_total_bill_amount =0;
                    $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                    $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                    $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                    $cash_account->cashac_payment_type = 'Credit';
                    $cash_account->cashac_payment_method = 'By Cash';
                    $cash_account->cashac_date = $request->date;
                    $cash_account->save();
                
                    //insert data into general ledeger table
                    $generalledger = new TblGeneralLedger();
                    $generalledger->user_id = Auth::user()->id;
                    $generalledger->branch_id = $journals->branch_id;
                    $generalledger->account_id = $debiter_id;
                    $generalledger->role = $debiter_role;
                    $generalledger->invoice_no = $journals->jv_invoice_no;
                    $generalledger->date = $request->date;
                    $generalledger->type = 'PMT Debit';
                    $generalledger->transaction_type =  $journals->jv_transaction_type;
                    $generalledger->freight = 0;
                    $generalledger->debit = number_format($request->amount, 2, '.', '');
                    $generalledger->credit = 0;
                    $generalledger->balance = number_format($request->amount, 2, '.', '');
                    $generalledger->save();
                    //insert data into general ledeger table
                    $generalledger = new TblGeneralLedger();
                    $generalledger->user_id = Auth::user()->id;
                    $generalledger->branch_id = $journals->branch_id;
                    $generalledger->account_id = $credit_id;
                    $generalledger->role = $credit_role;
                    $generalledger->invoice_no = $journals->jv_invoice_no;
                    $generalledger->date = $request->date;
                    $generalledger->type = 'PMT Credit';
                    $generalledger->transaction_type =  $journals->jv_transaction_type;
                    $generalledger->freight = 0;
                    $generalledger->debit = 0;
                    $generalledger->credit = number_format($request->amount, 2, '.', '');
                    $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                    $generalledger->save();
                }
                else
                {
                    //add data into employee account table for credit (Employee Account is Crediter cash out)
                    $employee_account = new TblEmployeeAccount();
                    $employee_account->empac_emp_id = $credit_id;
                    $employee_account->empac_user_id = Auth::user()->id;
                    $employee_account->empac_branch_id = $journals->branch_id;
                    $employee_account->empac_withdrawl = 0;
                    $employee_account->empac_income = number_format($request->amount, 2, '.', '');
                    $employee_account->empac_payment_type = 'Credit';
                    $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                    $employee_account->empac_processed_by = Auth::user()->name;
                    $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
                    $employee_account->empac_date = $request->date;
                    $employee_account->save();
                    //add data into cash account table for debit (Cash Account is debiter cash in)
                    $cash_account = new TblCashAccount();
                    $cash_account->cashac_user_id = Auth::user()->id;
                    $cash_account->cashac_branch_id = $journals->branch_id;
                    $cash_account->cashac_cashprf_id = $debiter_id;
                    $cash_account->cashac_total_bill_amount =number_format($request->amount, 2, '.', '');
                    $cash_account->cashac_paid_amount = 0;
                    $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
                    $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                    $cash_account->cashac_payment_type = 'Debit';
                    $cash_account->cashac_payment_method = 'By Cash';
                    $cash_account->cashac_date = $request->date;
                    $cash_account->save();
                
                    //insert data into general ledeger table
                    $generalledger = new TblGeneralLedger();
                    $generalledger->user_id = Auth::user()->id;
                    $generalledger->branch_id = $journals->branch_id;
                    $generalledger->account_id = $debiter_id;
                    $generalledger->role = $debiter_role;
                    $generalledger->invoice_no = $journals->jv_invoice_no;
                    $generalledger->date = $request->date;
                    $generalledger->type = 'PMT Debit';
                    $generalledger->transaction_type =  $journals->jv_transaction_type;
                    $generalledger->freight = 0;
                    $generalledger->debit = number_format($request->amount, 2, '.', '');
                    $generalledger->credit = 0;
                    $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                    $generalledger->save();
                    //insert data into general ledeger table
                    $generalledger = new TblGeneralLedger();
                    $generalledger->user_id = Auth::user()->id;
                    $generalledger->branch_id = $journals->branch_id;
                    $generalledger->account_id = $credit_id;
                    $generalledger->role = $credit_role;
                    $generalledger->invoice_no = $journals->jv_invoice_no;
                    $generalledger->date = $request->date;
                    $generalledger->type = 'PMT Credit';
                    $generalledger->transaction_type =  $journals->jv_transaction_type;
                    $generalledger->freight = 0;
                    $generalledger->debit = 0;
                    $generalledger->credit = number_format($request->amount, 2, '.', '');
                    $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                    $generalledger->save();
                }
            }
            elseif($credit_role == 'Expense Account' && $debiter_role == 'Cash Account')
            {
                //add data into expense account table for credit (Expense Account is crediter cash out)
                $expense_account = new TblExpenseAccount();
                    $expense_account->expac_user_id = Auth::user()->id;
                    $expense_account->expac_branch_id = $journals->branch_id;
                $expense_account->expac_expd_id = $credit_id;
                $expense_account->expac_total_amount = 0;
                $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $journals->jv_invoice_no;
                $expense_account->expac_payment_type = 'Credit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
                //add data into cash account table for debit (Cash Account is debiter cash in)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $journals->branch_id;
                $cash_account->cashac_cashprf_id = $debiter_id;
                $cash_account->cashac_total_bill_amount =$request->amount;
                $cash_account->cashac_paid_amount = 0;
                $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                $cash_account->cashac_payment_type = 'Debit';
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Cash Account' && $debiter_role == 'Cash Account')
            {
                //add data into cash account table for credit (Cash Account is crediter cash out)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $journals->branch_id;
                $cash_account->cashac_cashprf_id = $credit_id;
                $cash_account->cashac_total_bill_amount = 0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();

                //add data into cash account table for debit (Cash Account is debiter cash in)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $journals->branch_id;
                $cash_account->cashac_cashprf_id = $debiter_id;
                $cash_account->cashac_total_bill_amount =$request->amount;
                $cash_account->cashac_paid_amount = 0;
                $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                $cash_account->cashac_payment_type = 'Debit';
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                $generalledger->transaction_type =  $journals->jv_transaction_type;
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Bank Account' && $debiter_role == 'Cash Account')
            {
                //add data into bank account table for credit (Bank Account is crediter cash out)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $credit_id;
                $bank_account->bankac_total_bill_amount = 0;
                $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_payment_type = 'Credit';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();

                //add data into cash account table for debit (Cash Account is debiter cash in)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $journals->branch_id;
                $cash_account->cashac_cashprf_id = $debiter_id;
                $cash_account->cashac_total_bill_amount =$request->amount;
                $cash_account->cashac_paid_amount = 0;
                $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                $cash_account->cashac_payment_type = 'Debit';
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            //(7)if debiter is Bank Account Profile
            if ($credit_role == 'Student' && $debiter_role == 'Bank Account')
            {
                //add data into customer account table for credit (Customer is crediter cash out)
                $customer_account = new TblCustomerAccount();
                
                $customer_account->custac_branch_id = $journals->branch_id;
                $customer_account->custac_total_bill_amount = 0;
                $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
                $customer_account->custac_payment_type = 'Credit';
                $customer_account->custac_invoice_no = $journals->jv_invoice_no;
                $customer_account->custac_cust_id = $credit_id;
                $customer_account->custac_payment_method = 'By Cash';
                $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
                $customer_account->custac_date = $request->date;
                $customer_account->save();
                //add data into bank account table for debit (Bank Account is debiter cash in)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $debiter_id;
                $bank_account->bankac_total_bill_amount =$request->amount;
                $bank_account->bankac_paid_amount = 0;
                $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_type = 'Debit';
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();
                
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            
            elseif($credit_role == 'Employee' && $debiter_role == 'Bank Account')
            {
                //add data into employee account table for credit (Employee Account is Crediter cash out)
                $employee_account = new TblEmployeeAccount();
                $employee_account->empac_emp_id = $credit_id;
                $employee_account->empac_user_id = Auth::user()->id;
                $employee_account->empac_branch_id = $journals->branch_id;
                $employee_account->empac_withdrawl = 0;
                $employee_account->empac_income = number_format($request->amount, 2, '.', '');
                $employee_account->empac_payment_type = 'Credit';
                $employee_account->empac_invoice_no = $journals->jv_invoice_no;
                $employee_account->empac_processed_by = Auth::user()->name;
                $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
                $employee_account->empac_date = $request->date;
                $employee_account->save();
                //add data into bank account table for debit (Bank Account is debiter cash in)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $debiter_id;
                $bank_account->bankac_total_bill_amount =$request->amount;
                $bank_account->bankac_paid_amount = 0;
                $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_type = 'Debit';
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Expense Account' && $debiter_role == 'Bank Account')
            {
                //add data into expense account table for credit (Expense Account is crediter cash out)
                $expense_account = new TblExpenseAccount();
                    $expense_account->expac_user_id = Auth::user()->id;
                    $expense_account->expac_branch_id = $journals->branch_id;
                $expense_account->expac_expd_id = $credit_id;
                $expense_account->expac_total_amount = 0;
                $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
                $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
                $expense_account->expac_invoice_no = $journals->jv_invoice_no;
                $expense_account->expac_payment_type = 'Credit';
                $expense_account->expac_date = $request->date;
                $expense_account->save();
                //add data into bank account table for debit (Bank Account is debiter cash in)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $debiter_id;
                $bank_account->bankac_total_bill_amount =$request->amount;
                $bank_account->bankac_paid_amount = 0;
                $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_type = 'Debit';
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Cash Account' && $debiter_role == 'Bank Account')
            {
                //add data into cash account table for credit (Cash Account is crediter cash out)
                $cash_account = new TblCashAccount();
                $cash_account->cashac_user_id = Auth::user()->id;
                $cash_account->cashac_branch_id = $journals->branch_id;
                $cash_account->cashac_cashprf_id = $credit_id;
                $cash_account->cashac_total_bill_amount = 0;
                $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
                $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
                $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
                $cash_account->cashac_payment_method = 'By Cash';
                $cash_account->cashac_payment_type = 'Credit';
                $cash_account->cashac_date = $request->date;
                $cash_account->save();

                //add data into bank account table for debit (Bank Account is debiter cash in)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $debiter_id;
                $bank_account->bankac_total_bill_amount =$request->amount;
                $bank_account->bankac_paid_amount = 0;
                $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_type = 'Debit';
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            elseif($credit_role == 'Bank Account' && $debiter_role == 'Bank Account')
            {
                //add data into bank account table for credit (Bank Account is crediter cash out)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $credit_id;
                $bank_account->bankac_total_bill_amount = 0;
                $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_payment_type = 'Credit';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();

                //add data into bank account table for debit (Bank Account is debiter cash in)
                $bank_account = new TblBankAccount();
                $bank_account->bankac_user_id = Auth::user()->id;
                $bank_account->bankac_branch_id = $journals->branch_id;
                $bank_account->bankac_bankprf_id = $debiter_id;
                $bank_account->bankac_total_bill_amount =$request->amount;
                $bank_account->bankac_paid_amount = 0;
                $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
                $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
                $bank_account->bankac_payment_type = 'Debit';
                $bank_account->bankac_payment_method = 'By Cash';
                $bank_account->bankac_date = $request->date;
                $bank_account->save();
            
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $debiter_id;
                $generalledger->role = $debiter_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Debit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = number_format($request->amount, 2, '.', '');
                $generalledger->credit = 0;
                $generalledger->balance = number_format($request->amount, 2, '.', '');
                $generalledger->save();
                //insert data into general ledeger table
                $generalledger = new TblGeneralLedger();
                $generalledger->user_id = Auth::user()->id;
                $generalledger->branch_id = $journals->branch_id;
                $generalledger->account_id = $credit_id;
                $generalledger->role = $credit_role;
                $generalledger->invoice_no = $journals->jv_invoice_no;
                $generalledger->date = $request->date;
                $generalledger->type = 'PMT Credit';
                if($journals->jv_transaction_type === 'JV')
                {
                    $generalledger->transaction_type = 'Banking Transaction'; 
                }
                else
                {
                    $generalledger->transaction_type =  $journals->jv_transaction_type; 
                }
                $generalledger->freight = 0;
                $generalledger->debit = 0;
                $generalledger->credit = number_format($request->amount, 2, '.', '');
                $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
                $generalledger->save();
            
            }
            
           
        return response()->json(["status"=>200]);
    }
    public function cashreceived()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        
            $user = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_name','!=','walk_in_customer')
            ->orderBy('usrprf_name', 'asc')
            ->get();
        $payment_type = TblPaymentType::where('status','Y')->orderBy('type_name', 'asc')->get();
        $bank = TblBank::where('bank_status','Y')->orderBy('bank_name', 'asc')->get();
        //Access Control Work
        $moduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_modules','tbl_modules.id','=','tbl_access_controls.acs_mod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_modules.id',8)
        ->select('tbl_access_controls.acs_status','tbl_modules.mod_name','tbl_access_controls.acs_role')
        ->get();
        //Sub Module Access Control
        $submoduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_sub_modules','tbl_sub_modules.id','=','tbl_access_controls.acs_smod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_sub_modules.smod_mod_id',8)
        ->whereIn('tbl_sub_modules.smod_name',['Cash Paid','Cash Received'])
        ->select('tbl_access_controls.acs_status','tbl_sub_modules.smod_name','tbl_access_controls.acs_role')
        ->get();
        $dailycashaccount = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        $singlebranchdailycashaccount = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        return view('journals.cashreceived',compact('mytime','user','payment_type','bank','moduleaccess','submoduleaccess','dailycashaccount','singlebranchdailycashaccount'));   
    }
    public function cashpaid()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        
            $user = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_name','!=','walk_in_customer')
            ->orderBy('usrprf_name', 'asc')
            ->get();
            
       $payment_type = TblPaymentType::where('status','Y')->orderBy('type_name', 'asc')->get();
        $bank = TblBank::where('bank_status','Y')->orderBy('bank_name', 'asc')->get();
        //Access Control Work
        $moduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_modules','tbl_modules.id','=','tbl_access_controls.acs_mod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_modules.id',8)
        ->select('tbl_access_controls.acs_status','tbl_modules.mod_name','tbl_access_controls.acs_role')
        ->get();
        //Sub Module Access Control
        $submoduleaccess = DB::table('tbl_access_controls')
        ->join('tbl_sub_modules','tbl_sub_modules.id','=','tbl_access_controls.acs_smod_id')
        ->where('tbl_access_controls.acs_role',Auth::user()->role)
        ->distinct()
        ->where('tbl_sub_modules.smod_mod_id',8)
        ->whereIn('tbl_sub_modules.smod_name',['Cash Paid','Cash Received'])
        ->select('tbl_access_controls.acs_status','tbl_sub_modules.smod_name','tbl_access_controls.acs_role')
        ->get();
        $dailycashaccount = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        
        $singlebranchdailycashaccount = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        return view('journals.cashpaid',compact('mytime','user','payment_type','bank','moduleaccess','submoduleaccess','dailycashaccount','singlebranchdailycashaccount'));   
    }
    public function jvexpensedirectapproved(Request $request)
    {
        $credit_role = $request->cred_role;
        $debiter_role = $request->deb_role;
        $credit_id = $request->cred_id;
        $debiter_id = $request->deb_id;
        $invoice_no = $request->invoice_no;
        //get data from temp tbl journal voucher
        $tempjv = TblTempJournalVoucher::where('tempjv_invoice_no',$request->invoice_no)->where('tempjv_approval','N')->first();
        if($tempjv->tempjv_cred_role == 'Expense Account')
        {
            $crediter_balance = TblExpenseAccount::where('expac_expd_id',$credit_id)->sum('expac_balance_amount');
        }
        else if($tempjv->tempjv_cred_role == 'Cash Account')
        {
            $crediter_balance = TblCashAccount::where('cashac_cashprf_id',$credit_id)
            ->sum('cashac_balance');
        }
        if($tempjv->amount > $crediter_balance)
        {
            return response()->json(["status"=>205]);
        }
        //update its approval status
        $tempjv->approval = 'Y';
        $duplicatedata = TblJournalVoucher::where('jv_date',$tempjv->tempjv_date)
            ->where('jv_transaction_type','=',$tempjv->tempjv_transaction_type)
            ->where('jv_deb_id','=',$tempjv->tempjv_deb_id)
            ->where('jv_cred_id','=',$tempjv->tempjv_cred_id)
            ->where('jv_deb_role',$tempjv->tempjv_deb_role)
            ->where('jv_cred_role',$tempjv->tempjv_cred_role)
            ->where('jv_description',$tempjv->description)
            ->count();
        if($duplicatedata > 0)
        {
            return response()->json(["status"=>204]);
        }
        $tempjv->save();
        //insert data into tbl_journal_voucher
        $journalvoucher = new TblJournalVoucher();
        $journalvoucher->jv_invoice_no = $tempjv->tempjv_invoice_no;
        $journalvoucher->jv_deb_id = $tempjv->tempjv_deb_id;
        $journalvoucher->jv_cred_id = $tempjv->tempjv_cred_id;
        $journalvoucher->jv_deb_role = $tempjv->tempjv_deb_role;
        $journalvoucher->jv_cred_role = $tempjv->tempjv_cred_role;
        $journalvoucher->jv_date = Carbon::now()->format('Y-m-d');
        $journalvoucher->jv_transaction_type = $tempjv->tempjv_transaction_type;
        $journalvoucher->jv_debiter = $tempjv->tempjv_debiter;
        $journalvoucher->jv_crediter = $tempjv->tempjv_crediter;
        $journalvoucher->jv_cash_type = $tempjv->tempjv_cash_type;
        $journalvoucher->jv_payment_type = $tempjv->tempjv_payment_type;
        $journalvoucher->jv_paymentinstrumentno = $tempjv->tempjv_paymentinstrumentno;
        $journalvoucher->jv_bank = $tempjv->tempjv_bank;
        $journalvoucher->jv_dep_name = $tempjv->tempjv_dep_name;
        $journalvoucher->jv_dep_cnic = $tempjv->tempjv_dep_cnic;
        $journalvoucher->jv_depositer_contact = $tempjv->tempjv_depositer_contact;
        $journalvoucher->jv_branchcode = $tempjv->tempjv_branchcode;
        $journalvoucher->jv_description = $tempjv->tempjv_description;
        $journalvoucher->jv_amount = $tempjv->tempjv_amount;
        $journalvoucher->jv_status = 'Y';
        $journalvoucher->jv_approval = 'Y';
        $journalvoucher->jv_user_id = Auth::user()->id;
        $journalvoucher->jv_expense_status = $tempjv->tempjv_expense_status;
        $journalvoucher->save();
        if($journalvoucher->jv_expense_status === 'Y')
        {
            //get data from tempexepnse detail
            $tempexpensedetail = TblTempExpenseDetail::where('tempexpd_invoice_no',$journalvoucher->jv_invoice_no)->where('tempexpd_status','Y')->get();
            //check if crediter is daily cash account
            $userprofile_accounttype = TblUserProfile::where('usrprf_type_id',$journalvoucher->jv_cred_id)->where('usrprf_role',$journalvoucher->jv_cred_role)->first();
            foreach($tempexpensedetail as $list)
            {
                //insert into expense detail
                $expensedetail = new TblExpenseDetail();
                $expensedetail->expd_user_id = Auth::user()->id;
                $expensedetail->expd_exp_id = $list->tempexpd_expense_id;
                $expensedetail->expd_invoice_no = $list->tempexpd_invoice_no;
                $expensedetail->expd_acc_id = $list->tempexpd_acc_id;
                $expensedetail->expd_role = $list->tempexpd_role;
                $expensedetail->expd_description = $list->tempexpd_description;
                $expensedetail->expd_amount = $list->tempexpd_amount;
                $expensedetail->expd_status = $list->tempexpd_status;
                $expensedetail->save();
                #lets hit accounts
                //add data into expense account table for debit (Expense Account is debiter cash out)
                $pettycash_account = new TblExpenseAccount();
                $pettycash_account->user_id = Auth::user()->id;
                $pettycash_account->expenditure_id = $list->tempexpd_acc_id;
                $pettycash_account->total_amount = number_format($list->tempexpd_amount, 2, '.', '');
                $pettycash_account->paid_amount = 0;
                $pettycash_account->balance_amount = number_format($list->tempexpd_amount, 2, '.', '');
                $pettycash_account->invoice_no = $invoice_no;
                $pettycash_account->payment_type = 'Debit';
                $pettycash_account->date = Carbon::now()->format('Y-m-d');
                $pettycash_account->description = 'Expense add';
                $pettycash_account->save();
                #if credit role is cash account then insert into general ledger so that daily cash book can be hit
                if($credit_role === 'Cash Account')
                {
                    //insert data into general ledeger table
                    $generalledger = new TblGeneralLedger();
                    $generalledger->user_id = Auth::user()->id;
                    $generalledger->branch_id = $list->branch_id;
                    $generalledger->account_id = $list->account_id;
                    $generalledger->role = $list->role;
                    $generalledger->invoice_no = $invoice_no;
                    $generalledger->date = Carbon::now()->format('Y-m-d');
                    if($userprofile_accounttype->account_type === 'Cash Account')
                    {
                        $generalledger->type = 'PMT Debit';
                    }
                    else
                    {
                        $generalledger->type = 'Petty Cash Expense';
                    }
                    $generalledger->transaction_type =  $journalvoucher->jv_transaction_type;
                    $generalledger->freight = 0;
                    $generalledger->debit = number_format($list->amount, 2, '.', '');
                    $generalledger->credit = 0;
                    $generalledger->balance = number_format($list->amount, 2, '.', '');
                    $generalledger->save();
                    $list->status = 'Y';
                    $list->save();
                }
                
            }
            if($credit_role === 'Cash Account')
            {
                //insert into cash account
                $cashaccount = new TblCashAccount();
                $cashaccount->cashac_user_id = Auth::user()->id;
                $cashaccount->cashac_invoice_no = $invoice_no;
                $cashaccount->cashac_total_bill_amount = 0;
                $cashaccount->cashac_paid_amount = number_format($journalvoucher->amount, 2, '.', '');
                $cashaccount->cashac_payment_type = 'Credit';
                $cashaccount->cashac_cashprf_id = $credit_id;
                $cashaccount->cashac_payment_method = 'Cash';
                $cashaccount->cashac_balance = 0 - number_format($journalvoucher->amount, 2, '.', '');
                $cashaccount->cashac_date = Carbon::now()->format('Y-m-d');
                $cashaccount->cashac_description  = 'JV Entery';
                $cashaccount->save();
            }
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $tempjv->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $invoice_no;
            $generalledger->date = Carbon::now()->format('Y-m-d');
            if($userprofile_accounttype->account_type === 'Cash Account')
            {
                $generalledger->type = 'PMT Credit';
            }
            else
            {
                $generalledger->type = 'Petty Cash Expense';
            }
            $generalledger->transaction_type =  $journalvoucher->jv_transaction_type;
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($journalvoucher->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($journalvoucher->amount, 2, '.', '');
            $generalledger->save();
        }
        $journalvoucherdata = TblJournalVoucher::where('jv_invoice_no',$invoice_no)->first();
        $detaildata = TblExpenseDetail::where('expdd_invoice_no',$invoice_no)->where('expdd_status','Y')->get();
        $rpt_data = TblBusinessDetails::latest('id')->first();
        $enteryuser = User::where('id',$journalvoucherdata->jv_user_id)->first();
        $totalexpenseamount =0;
        $invoice="";
        $invoice = '
            <div class="container printreceipt">
                <div class="myDiv">
                    <center>
                        <div class="mb-3">
                            <div id="comp_logo_name">
                                <h2 class="pt-0 mt-3"><strong>' . ( $rpt_data->Bus_Name ?? 'Technic Mentors') . '</strong></h2>
                            </div>
                            <div id="comp_logo_name">
                                <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>' . $branch->bran_name . '</strong></h4>
                                <h5 class="mb-2" style="text-decoration: underline;">' . $branch->bran_address . '</h5>
                                <h4 class="pt-0 mt-2" style="text-decoration: underline;"><strong>'.$journalvoucherdata->jv_transaction_type.' Voucher</strong></h4>
                            </div>
                        </div>
                    </center>
                    <hr>
                    <div class="row" style="height: 100%;">
                        <div class="col-md-6" style="border-right: 1px solid black; height: 100%;">
                            <p ><span><b>Invoice# </b></span>' . ($journalvoucherdata->tempjv_invoice_no) . '</p>
                            <p style="margin-top:-20px"><span><b>Date:</b></span>' . Carbon::parse($journalvoucherdata->tempjv_date)->format('d-M-Y') . '</p>
                             <p style="margin-top:-20px"><span><b>Entery User:</b></span>' . ($enteryuser->name ?? '--') . '</p>
                            
                            </div>
                            <div class="col-md-6">
                                <p><span><b>Voucher Type:</b></span>' . ($journalvoucherdata->jv_transaction_type ?? '--') . '</p>
                                <p style="margin-top:-15px"><span><b>Amount:</b></span>' . ($journalvoucherdata->jv_amount ?? '--') . '</p>
                               
                                <p style="margin-top:-20px"><span><b>Payment Instrument#:</b></span>' . ($journalvoucherdata->jv_paymentinstrumentno ?? '--') . '</p>
                            </div>
                            <br>';
                        $invoice .= '
                    </div>
                    <div class="row">
                            <div class="col-md-11">
                                <p class="d-flex">
                                    <span><b>Debiter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_debiter . '</span>
                                </p>
                            </div>
                            <div class="col-md-11">
                                <p class="d-flex" style="margin-top:-20px">
                                    <span><b>Crediter:&nbsp;&nbsp;</b></span>
                                    <span>' . $journalvoucherdata->tempjv_crediter . '</span>
                                </p>
                            </div>
                        </div>
                    <table style="border: 1px solid black;width: 90%;">
                            <thead style="padding: 1px;border: 1px solid black;">
                                <tr style="padding: 1px;border: 1px solid black;">
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Sr#</th>
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Expense Account</th>
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Narration</th>
                                    <th style="font-size:14px;padding: 1px;border: 1px solid black;">Amount</th>
                                </tr>
                            </thead>
                            <tbody style="padding: 1px;border: 1px solid black;">';

                            foreach ($detaildata as $key => $list) {
                            $sr = $key + 1;
                            $totalexpenseamount +=$list->expdd_amount;
                            $pettycash_account = TblExpenditure::where('id',$list->expdd_acc_id)->first();
                            $invoice .= '<tr style="padding: 1px;border: 1px solid black;">
                            <td style="padding: 1px;border: 1px solid black;">' . $sr . '</td>
                            <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .$pettycash_account->expd_bussiness_name . '</td>
                            <td style="padding: 1px;border: 1px solid black;white-space: normal" >' .($list->expdd_description ?? '--') . '</td>
                            <td style="padding: 1px;border: 1px solid black;">' . $list->expdd_amount . '</td>
                            </tr>';
                        }

                    $invoice .= '
                    <tr style="padding: 1px;border: 1px solid black;">
                        <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">Total</th>
                        <th style="font-size:14px;padding: 1px;border: 1px solid black;"></th>
                        <th style="font-size:14px;padding: 1px;border: 1px solid black;">'.number_format($totalexpenseamount, 2, '.', '').'</th>
                    </tr>
                    </tbody></table><br>
                    <table style="border: 1px solid black;width: 90%;">
                        <thead style="padding: 1px;border: 1px solid black;">
                            <tr style="padding: 1px;border: 1px solid black;">
                                <th style="font-size:14px;padding: 1px;border: 1px solid black;">Description</th>
                            </tr>
                        </thead>
                        <tbody style="padding: 1px;border: 1px solid black;">
                        <tr style="padding: 1px;border: 1px solid black;">
                            <td style="padding: 1px;border: 1px solid black;white-space: normal" class="lines text-wrap">' . ($journalvoucherdata->jv_description ?? '--') . '</td>
                </tr>';
                $invoice .= '</tbody>
                </table>
                <hr>
                <div class="col-sm-12 mb-4">
                    <hr>
                    <center>' . DNS1D::getBarcodeSVG($journalvoucherdata->jv_invoice_no, "C128", 1.4, 50) . '</center>
                </div>
                <center>
                    <div class="col-xl-12 mx-auto mt-2">
                        <h5 class="m-0">Thank you for your visit</h5>
                        <h6 class="m-0"><b>Software Developed with love by</b></h6>
                        <h6 class="m-0">Technic Mentors | +923111122144</h6>
                    </div>
                </center>
            </div>
            <br>
            <center>
                <a class="btn btn-light text-capitalize border-0" onclick="printA4();" data-mdb-ripple-color="dark">
                    <i class="fas fa-print text-primary"></i> Print
                </a>
            </center>
        </div>';

        return response()->json([
            "status"=>200,
            "invoice"=>$invoice,
        ]);            
    }
    public function bankreceived()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        
            $bankuser = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_role','=','Bank Account')
            ->orderBy('usrprf_name', 'asc')
            ->get();
            $user = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_name','!=','walk_in_customer')
            ->orderBy('usrprf_name', 'asc')
            ->get();
        $dailycashaccount = TblCashAccount::where('cashac_cashprf_id',1)->sum('balance');
        
        $singlebranchdailycashaccount = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        return view('journals.bankreceived',compact('mytime','bankuser','dailycashaccount','user','singlebranchdailycashaccount'));
    }
    public function fetchbrancheusersbankaccounts(Request $request)
    {
        $branch_id = $request->id;
        $data['users'] = TblUserProfile::where('usrprf_user_status', 'Hybrid')
            ->where('usrprf_role', '=', 'Bank Account')
            
            ->orderBy('usrprf_name', 'asc')
            ->get();
            
        return response()->json($data);
    }
    public function fetchbranchcashusers(Request $request)
    {
        $branch_id = $request->id;
        $data['users'] = TblUserProfile::where('usrprf_user_status', 'Hybrid')
            ->where('usrprf_name', '!=', 'walk_in_customer')
            
            ->orderBy('usrprf_name', 'asc')
            ->get();
            
        return response()->json($data);
    }
    public function bankpaid()
    {
        $mytime = Carbon::now()->format('Y-m-d');
        
            $bankuser = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_role','=','Bank Account')
            ->orderBy('usrprf_name', 'asc')
            ->get();
            $user = TblUserProfile::where('usrprf_user_status','Hybrid')
            ->where('usrprf_name','!=','walk_in_customer')
            ->orderBy('usrprf_name', 'asc')
            ->get();
            
        
        $dailycashaccount = TblCashAccount::where('cashac_cashprf_id',1)->sum('cashac_balance');
        return view('journals.bankpaid',compact('mytime','user','bankuser','dailycashaccount'));
    }
    public function storebankreceivedpayment(Request $request)
    {
        //insert data into tbl_journal_voucher
        $payment_type="";
        $paymentinstrumentnumber="";
        $bank="";
        $branchcode="";

        $cred_user_id="";
        $credit_id="";
        $credit_role="";

        $deb_user_id = "";
        $debiter_id = "";
        $debiter_role = "";
        $invoice_no="";
        
        $payment_type = $request->cashpayment_type;
        $paymentinstrumentnumber = $request->cashpaymentinstrumentnumber;
        $bank = $request->cashbank;
        $branchcode = $request->cashbranchcode;

        $deb_user_id = $request->deb_user_id;
        $debiter_id = $request->cashdebiter_id;
        $debiter_role = $request->cashdebiter_role;

        $cred_user_id = $request->cred_user_id;
        $credit_id = $request->credit_id;
        $credit_role = $request->credit_role;
        
        if($debiter_id == NULL)
        {
            return response()->json(["status"=>202]);
        }
        elseif($credit_id == NULL)
        {
            return response()->json(["status"=>203]);
        }
        //check debit and credit account holder should not be same
        if ($debiter_id == $credit_id && $debiter_role == $credit_role) 
        {
            return response()->json(["status"=>201]);
        }
        
        //For invoice no
        $branch_abbreviation = 'MAIN';

        // Check if there's an existing invoice number for the branch
        $invoiceNo = TblInvoiceNo::where('branch_id', NULL )->first();

        if (is_null($invoiceNo)) {
            // No existing invoice number for this branch, create a new one
            $invoiceNo = new TblInvoiceNo();
            $invoiceNo->branch_id = NULL;
            $invoiceNo->inv_bankreceived_no = 1;
            $invoiceNo->save();
        } else {
            // Increment the existing invoice number for the branch
            $invoiceNo->inv_bankreceived_no++;
            $invoiceNo->save();
        }

        $invoice_no = $branch_abbreviation . '-BR-' . $invoiceNo->inv_bankreceived_no;
        
        //add data into jounal voucher table
        $journals = new TblJournalVoucher();
        $journals->jv_invoice_no = $invoice_no;
        $journals->date = $request->date;
        $journals->deb_id = $debiter_id;
        $journals->cred_id = $credit_id;
        $journals->deb_role = $debiter_role;
        $journals->cred_role = $credit_role;
        if($debiter_role == 'Bank Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
            $journals->tempjv_debiter = $user->usrprf_name;
        }
        //Save crediter name
        if($credit_role == 'Student')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
            $journals->tempjv_crediter = $user->usrprf_name;
        }
        else if($credit_role == 'Supplier')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Supplier')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
            $journals->tempjv_crediter = $user->usrprf_name;
        }
        else if($credit_role == 'Employee')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Employee')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
            $journals->tempjv_crediter = $user->usrprf_name;
        }
        else if($credit_role == 'Transporter')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Transporter')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
            $journals->tempjv_crediter = $user->usrprf_name;
        }
        else if($credit_role == 'Expense Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
            $journals->tempjv_crediter = $user->usrprf_name;
        }
        else if($credit_role == 'Cash Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
            $journals->tempjv_crediter = $user->usrprf_name;
        }
        else if($credit_role == 'Bank Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
            $journals->tempjv_crediter = $user->usrprf_name;
        }
        else if($credit_role == 'Revenue Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Revenue Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
            $journals->tempjv_crediter = $user->usrprf_name;
        }
        $journals->cash_type = $request->cash_type;
        $journals->jv_transaction_type = $request->transaction_type;
        $journals->payment_type = $payment_type;
        $journals->bank = $bank;
        $journals->paymentinstrumentno = $paymentinstrumentnumber;
        $journals->branchcode = $branchcode;
        $journals->description = $request->description;
        
        $journals->status = 'Bank Received';
        $journals->amount = number_format($request->amount, 2, '.', '');
        $journals->approval = 'Y';
        $journals->user_id = Auth::user()->id;
        $journals->branch_id = NULL;
        $journals->save();
        
        //Store Accounting Enteries
        if ($credit_role == 'Student' && $debiter_role == 'Bank Account')
        {
            //add data into customer account table for credit (Customer is crediter cash out)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_branch_id = $journals->branch_id;
            $customer_account->custac_total_bill_amount = 0;
            $customer_account->custac_paid_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_payment_type = 'Credit';
            $customer_account->custac_invoice_no = $journals->jv_invoice_no;
            $customer_account->custac_cust_id = $credit_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = 0 - number_format($request->amount, 2, '.', '');
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Supplier' && $debiter_role == 'Bank Account')
        {
            //add data into supplier account table for credit (Supplier Account is crediter cash out)
            $supplier_account = new SupplierAccount();
                $supplier_account->user_id = Auth::user()->id;
                $supplier_account->branch_id = $journals->branch_id;
            $supplier_account->payment_type = 'Credit';
            $supplier_account->total_bill_amount = 0;
            $supplier_account->paid_amount = number_format($request->amount, 2, '.', '');
            $supplier_account->supp_invoice_no = $journals->jv_invoice_no;
            $supplier_account->supp_id = $credit_id;
            $supplier_account->payment_method = 'By Cash';
            $supplier_account->balance = 0 - number_format($request->amount, 2, '.', '');
            $supplier_account->supp_acc_date = $request->date;
            $supplier_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
        
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        
        elseif($credit_role == 'Employee' && $debiter_role == 'Bank Account')
        {
            //add data into employee account table for credit (Employee Account is Crediter cash out)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $credit_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $journals->branch_id;
            $employee_account->empac_withdrawl = 0;
            $employee_account->empac_income = number_format($request->amount, 2, '.', '');
            $employee_account->empac_payment_type = 'Credit';
            $employee_account->empac_invoice_no = $journals->jv_invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = 0 - number_format($request->amount, 2, '.', '');
            $employee_account->empac_date = $request->date;
            $employee_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
        
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Transporter' && $debiter_role == 'Bank Account')
        { 
            //add data into transporter account table for credit (Transporter is crediter cash out)
            $transporter_account = new TblTransporterAccount();
            $transporter_account->transporter_id = $credit_id;
            $transporter_account->user_id = Auth::user()->id;
            $transporter_account->branch_id = $journals->branch_id;
            $transporter_account->transporter_earning = 0;
            $transporter_account->transporter_withdraw_amount = number_format($request->amount, 2, '.', '');
            $transporter_account->payment_type = 'Credit';
            $transporter_account->transporter_invoice_no = $journals->jv_invoice_no;
            $transporter_account->transporter_acc_date = $request->date;
            $transporter_account->processed_by = Auth::user()->name;
            $transporter_account->balance = 0 - number_format($request->amount, 2, '.', '');
            $transporter_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Expense Account' && $debiter_role == 'Bank Account')
        {
            //add data into expense account table for credit (Expense Account is crediter cash out)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $journals->branch_id;
            $expense_account->expac_expd_id = $credit_id;
            $expense_account->expac_total_amount = 0;
            $expense_account->expac_paid_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_balance_amount = 0 - number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $journals->jv_invoice_no;
            $expense_account->expac_payment_type = 'Credit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();
            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
        
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Cash Account' && $debiter_role == 'Bank Account')
        {
            //add data into cash account table for credit (Cash Account is crediter cash out)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $journals->branch_id;
            $cash_account->cashac_cashprf_id = $credit_id;
            $cash_account->cashac_total_bill_amount = 0;
            $cash_account->cashac_paid_amount = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_balance = 0 - number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_payment_type = 'Credit';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();

            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
        
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Bank Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
        
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Revenue Account' && $debiter_role == 'Bank Account')
        {
            //add data into revenue account table for credit (Revenue Account is crediter cash out)
            $revenue_account = new TblRevenueAccount();
            $revenue_account->user_id = Auth::user()->id;
            $revenue_account->branch_id = $journals->branch_id;
            $revenue_account->revenue_id = $credit_id;
            $revenue_account->invoice_no = $journals->jv_invoice_no;
            $revenue_account->total_amount = 0;
            $revenue_account->paid_amount = number_format($request->amount, 2, '.', '');
            $revenue_account->balance = 0 - number_format($request->amount, 2, '.', '');
            $revenue_account->date = $request->date;
            $revenue_account->payment_type = 'Credit';
            $revenue_account->save();

            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        return response()->json(["status"=>200]);
    }
    public function storebankpaidpayment(Request $request)
    {
        //insert data into tbl_journal_voucher
        $payment_type="";
        $paymentinstrumentnumber="";
        $bank="";
        $branchcode="";

        $cred_user_id="";
        $credit_id="";
        $credit_role="";

        $deb_user_id = "";
        $debiter_id = "";
        $debiter_role = "";
        $invoice_no="";
        
        $payment_type = $request->cashpayment_type;
        $paymentinstrumentnumber = $request->cashpaymentinstrumentnumber;
        $bank = $request->cashbank;
        $branchcode = $request->cashbranchcode;

        $deb_user_id = $request->deb_user_id;
        $debiter_id = $request->debiter_id;
        $debiter_role = $request->debiter_role;

        $cred_user_id = $request->cred_user_id;
        $credit_id = $request->cashpaidcrediter_id;
        $credit_role = $request->cashpaidcrediter_role;


        if($debiter_id == NULL)
        {
            return response()->json(["status"=>202]);
        }
        elseif($credit_id == NULL)
        {
            return response()->json(["status"=>203]);
        }
        //check debit and credit account holder should not be same
        if ($debiter_id == $credit_id && $debiter_role == $credit_role) 
        {
            return response()->json(["status"=>201]);
        }
        //For invoice no
        $branch_abbreviation = 'MAIN';

        // Check if there's an existing invoice number for the branch
        $invoiceNo = TblInvoiceNo::where('branch_id', NULL )->first();

        if (is_null($invoiceNo)) {
            // No existing invoice number for this branch, create a new one
            $invoiceNo = new TblInvoiceNo();
            $invoiceNo->branch_id = NULL;
            $invoiceNo->inv_bankpaid_no = 1;
            $invoiceNo->save();
        } else {
            // Increment the existing invoice number for the branch
            $invoiceNo->inv_bankpaid_no++;
            $invoiceNo->save();
        }

        $invoice_no = $branch_abbreviation . '-BP-' . $invoiceNo->inv_bankpaid_no;
        
        
        //add data into jounal voucher table
        $journals = new TblJournalVoucher();
        $journals->jv_invoice_no = $invoice_no;
        $journals->date = $request->date;
        $journals->deb_id = $debiter_id;
        $journals->cred_id = $credit_id;
        $journals->deb_role = $debiter_role;
        $journals->cred_role = $credit_role;
        //save crediter name
        if($credit_role == 'Bank Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$credit_id)->first();
            $journals->tempjv_crediter = $user->usrprf_name;
        }
        //Save debiter name
        if($debiter_role == 'Student')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Student')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
            $journals->tempjv_debiter = $user->usrprf_name;
        }
        else if($debiter_role == 'Supplier')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Supplier')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
            $journals->tempjv_debiter = $user->usrprf_name;
        }
        else if($debiter_role == 'Employee')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Employee')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
            $journals->tempjv_debiter = $user->usrprf_name;
        }
        else if($debiter_role == 'Transporter')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Transporter')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
            $journals->tempjv_debiter = $user->usrprf_name;
        }
        else if($debiter_role == 'Expense Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Expense Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
            $journals->tempjv_debiter = $user->usrprf_name;
        }
        else if($debiter_role == 'Cash Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Cash Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
            $journals->tempjv_debiter = $user->usrprf_name;
        }
        else if($debiter_role == 'Bank Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Bank Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
            $journals->tempjv_debiter = $user->usrprf_name;
        }
        else if($debiter_role == 'Revenue Account')
        {
            //get data from user table
            $user = TblUserProfile::where('usrprf_role','Revenue Account')->where('usrprf_user_status','Hybrid')->where('usrprf_type_id',$debiter_id)->first();
            $journals->tempjv_debiter = $user->usrprf_name;
        }
        $journals->cash_type = $request->cash_type;
        $journals->jv_transaction_type = $request->transaction_type;
        $journals->payment_type = $payment_type;
        $journals->bank = $bank;
        $journals->paymentinstrumentno = $paymentinstrumentnumber;
        $journals->branchcode = $branchcode;
        $journals->description = $request->description;
        
        $journals->status = 'Bank Paid';
        $journals->amount = number_format($request->amount, 2, '.', '');
        $journals->approval = 'Y';
        $journals->user_id = Auth::user()->id;
        $journals->branch_id = NULL;
        $journals->save();
        //Store accounting enteries
        if($credit_role == 'Bank Account' && $debiter_role == 'Student')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            //add data into customer account table for debit (Customer is debiter cash in)
            $customer_account = new TblCustomerAccount();
            
            $customer_account->custac_branch_id = $journals->branch_id;
            $customer_account->custac_total_bill_amount = number_format($request->amount, 2, '.', '');
            $customer_account->custac_paid_amount = 0;
            $customer_account->custac_payment_type = 'Debit';
            $customer_account->custac_invoice_no = $journals->jv_invoice_no;
            $customer_account->custac_cust_id = $debiter_id;
            $customer_account->custac_payment_method = 'By Cash';
            $customer_account->custac_balance = $request->amount - 0;
            $customer_account->custac_date = $request->date;
            $customer_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Supplier')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into supplier account table for debit (Supplier is debiter cash in)
            $supplier_account = new SupplierAccount();
                $supplier_account->user_id = Auth::user()->id;
                $supplier_account->branch_id = $journals->branch_id;
            $supplier_account->payment_type = 'Debit';
            $supplier_account->total_bill_amount = number_format($request->amount, 2, '.', '');
            $supplier_account->paid_amount = 0;
            $supplier_account->supp_invoice_no = $journals->jv_invoice_no;
            $supplier_account->supp_id = $debiter_id;
            $supplier_account->payment_method = 'By Cash';
            $supplier_account->balance = number_format($request->amount, 2, '.', '');
            $supplier_account->supp_acc_date = $request->date;
            $supplier_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Employee')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            //add data into employee account table for debit (Employee is debiter cash in)
            $employee_account = new TblEmployeeAccount();
            $employee_account->empac_emp_id = $debiter_id;
            $employee_account->empac_user_id = Auth::user()->id;
            $employee_account->empac_branch_id = $journals->branch_id;
            $employee_account->empac_withdrawl = number_format($request->amount, 2, '.', '');
            $employee_account->empac_income = 0;
            $employee_account->empac_payment_type = 'Debit';
            $employee_account->empac_invoice_no = $journals->jv_invoice_no;
            $employee_account->empac_processed_by = Auth::user()->name;
            $employee_account->empac_balance = $request->amount - 0;
            $employee_account->empac_date = $request->date;
            $employee_account->save();

            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();

        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Transporter')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();
            //add data into transporter account table for credit (Transporter is debiter cash in)
            $transporter_account = new TblTransporterAccount();
            $transporter_account->transporter_id = $debiter_id;
            $transporter_account->user_id = Auth::user()->id;
            $transporter_account->branch_id = $journals->branch_id;
            $transporter_account->transporter_earning = number_format($request->amount, 2, '.', '');
            $transporter_account->transporter_withdraw_amount =0;
            $transporter_account->payment_type = 'Debit';
            $transporter_account->transporter_invoice_no = $journals->jv_invoice_no;
            $transporter_account->transporter_acc_date = $request->date;
            $transporter_account->processed_by = Auth::user()->name;
            $transporter_account->balance = $request->amount - 0;
            $transporter_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();


        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Expense Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $request->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into expense account table for debit (Expense Account is debiter cash in)
            $expense_account = new TblExpenseAccount();
                $expense_account->expac_user_id = Auth::user()->id;
                $expense_account->expac_branch_id = $request->branch_id;
            $expense_account->expac_expd_id = $debiter_id;
            $expense_account->expac_total_amount =$request->amount;
            $expense_account->expac_paid_amount = 0;
            $expense_account->expac_balance_amount = number_format($request->amount, 2, '.', '');
            $expense_account->expac_invoice_no = $journals->jv_invoice_no;
            $expense_account->expac_payment_type = 'Debit';
            $expense_account->expac_date = $request->date;
            $expense_account->save();

            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $request->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();

        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Cash Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into cash account table for debit (Cash Account is debiter cash in)
            $cash_account = new TblCashAccount();
            $cash_account->cashac_user_id = Auth::user()->id;
            $cash_account->cashac_branch_id = $journals->branch_id;
            $cash_account->cashac_cashprf_id = $debiter_id;
            $cash_account->cashac_total_bill_amount =$request->amount;
            $cash_account->cashac_paid_amount = 0;
            $cash_account->cashac_balance = number_format($request->amount, 2, '.', '');
            $cash_account->cashac_invoice_no = $journals->jv_invoice_no;
            $cash_account->cashac_payment_type = 'Debit';
            $cash_account->cashac_payment_method = 'By Cash';
            $cash_account->cashac_date = $request->date;
            $cash_account->save();

            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();

        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Bank Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into bank account table for debit (Bank Account is debiter cash in)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $debiter_id;
            $bank_account->bankac_total_bill_amount =$request->amount;
            $bank_account->bankac_paid_amount = 0;
            $bank_account->bankac_balance = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_type = 'Debit';
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();

        }
        elseif($credit_role == 'Bank Account' && $debiter_role == 'Revenue Account')
        {
            //add data into bank account table for credit (Bank Account is crediter cash out)
            $bank_account = new TblBankAccount();
            $bank_account->bankac_user_id = Auth::user()->id;
            $bank_account->bankac_branch_id = $journals->branch_id;
            $bank_account->bankac_bankprf_id = $credit_id;
            $bank_account->bankac_total_bill_amount = 0;
            $bank_account->bankac_paid_amount = number_format($request->amount, 2, '.', '');
            $bank_account->bankac_balance = 0 - number_format($request->amount, 2, '.', '');
            $bank_account->bankac_invoice_no = $journals->jv_invoice_no;
            $bank_account->bankac_payment_method = 'By Cash';
            $bank_account->bankac_payment_type = 'Credit';
            $bank_account->bankac_date = $request->date;
            $bank_account->save();

            //add data into revenue account table for debit (Revenue Account is debiter cash in)
            $revenue_account = new TblRevenueAccount();
            $revenue_account->user_id = Auth::user()->id;
            $revenue_account->branch_id = $journals->branch_id;
            $revenue_account->revenue_id = $debiter_id;
            $revenue_account->invoice_no =$journals->jv_invoice_no;
            $revenue_account->total_amount = number_format($request->amount, 2, '.', '');
            $revenue_account->paid_amount = 0;
            $revenue_account->balance = number_format($request->amount, 2, '.', '');
            $revenue_account->date = $request->date;
            $revenue_account->payment_type = 'Debit';
            $revenue_account->save();
            
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $debiter_id;
            $generalledger->role = $debiter_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Debit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = number_format($request->amount, 2, '.', '');
            $generalledger->credit = 0;
            $generalledger->balance = number_format($request->amount, 2, '.', '');
            $generalledger->save();
            //insert data into general ledeger table
            $generalledger = new TblGeneralLedger();
            $generalledger->user_id = Auth::user()->id;
            $generalledger->branch_id = $journals->branch_id;
            $generalledger->account_id = $credit_id;
            $generalledger->role = $credit_role;
            $generalledger->invoice_no = $journals->jv_invoice_no;
            $generalledger->date = $request->date;
            $generalledger->type = 'PMT Credit';
            if($journals->jv_transaction_type === 'JV')
            {
                $generalledger->transaction_type = 'Banking Transaction'; 
            }
            else
            {
                $generalledger->transaction_type =  $journals->jv_transaction_type; 
            }
            $generalledger->freight = 0;
            $generalledger->debit = 0;
            $generalledger->credit = number_format($request->amount, 2, '.', '');
            $generalledger->balance = 0 - number_format($request->amount, 2, '.', '');
            $generalledger->save();
        }
        return response()->json(["status"=>200]);
    }
}