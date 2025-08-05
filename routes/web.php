<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\uomController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomeraccountController;
use App\Http\Controllers\SupplieraccountController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\TransporterController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CombineController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\EmployeeraccountController;
use App\Http\Controllers\whatsapppdfController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\CustTypeAreaReportController;
use App\Http\Controllers\OrderbookerController;
use App\Http\Controllers\TakeOrderController;
use App\Http\Controllers\OrderWiseRecordController;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\LabourController;
use App\Http\Controllers\TransporterAccountController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\LabourAccountController;
use App\Http\Controllers\AccessControlController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\TownController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\UniFeaturesController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\DegreeController;
use App\Http\Controllers\UniversityCourseController;
use App\Http\Controllers\ConfigureSalaryController;
use App\Http\Controllers\SalaryCycleController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\EmployeeLoanController;
use App\Http\Controllers\EmployeeWithdrawController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\BankAccoutnProfileController;
use App\Http\Controllers\CashAccountProfileController;
use App\Http\Controllers\JournalVoucherController;
use App\Http\Controllers\CashAdjustmentController;
use App\Http\Controllers\ExpenditureController;
use App\Http\Controllers\IntakeController;
use App\Http\Controllers\DegreeLevelController;
use App\Http\Controllers\MaritalController;
use App\Http\Controllers\GenderController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ChangePasswordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// ✅ These 4 routes are outside the auth middleware
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
Route::get('/', function () {
    return view('auth.login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
// web.php
Route::get('/change-password', [ChangePasswordController::class, 'showChangePasswordForm'])->name('change.password');
Route::post('/change-password', [ChangePasswordController::class, 'updatePassword'])->name('update.password');



//Employee Account Management
Route::get('/empaccount',[EmployeeraccountController::class,'empaccount'])->name('empaccount'); 
Route::post('/addpayment',[EmployeeraccountController::class,'addpayment'])->name('addpayment');
Route::get('/fetchemppayment',[EmployeeraccountController::class,'fetchemppayment'])->name('fetchemppayment');
Route::post('/withdrawpayment',[EmployeeraccountController::class,'withdrawpayment'])->name('withdrawpayment');
//Employee withdraws module
Route::get('indexemployeewithdraw',[EmployeeWithdrawController::class,'index'])->name('indexemployeewithdraw');
Route::post('storeemployeewithdraw',[EmployeeWithdrawController::class,'storeemployeewithdraw'])->name('storeemployeewithdraw');
Route::get('fetchemployeeswithdraw',[EmployeeWithdrawController::class,'fetchemployeeswithdraw'])->name('fetchemployeeswithdraw');
Route::get('showemployeewithdraw',[EmployeeWithdrawController::class,'showemployeewithdraw'])->name('showemployeewithdraw');
/* Cash Close POS */
 Route::get('poscashregister',[SaleController::class,'poscashregister'])->name('poscashregister');    
/* Password Update */
Route::get('passwords/{id}',[PasswordController::class,'edit'])->name('passwords.edit');
Route::put('updatepassword/{id}',[PasswordController::class,'updatepassword'])->name('passwords.updatepassword');     
/* Barcode */
Route::get('barcode',[BarcodeController::class,'showbarcode'])->name('barcodes.showbarcode');
Route::get('printbarcode', [BarcodeController::class, 'generatebarcode'])->name('barcodes.printbarcode');
Route::get('/generate-pdf/{upcEan}/{productName}', [BarcodeController::class, 'generatePDF']);
    
//Combine Account
Route::get('/combines',[CombineController::class,'index'])->name('combines');    
Route::get('/loadcombine',[CombineController::class,'loadcombine'])->name('loadcombine');    
Route::post('/singlecombineaccount',[CombineController::class,'singlecombineaccount'])->name('singlecombineaccount');    
Route::post('/singledatecombineaccount',[CombineController::class,'singledatecombineaccount'])->name('singledatecombineaccount');    
//Company
Route::get('/companies',[CompanyController::class,'index'])->name('companies');
Route::post('/addcomp',[CompanyController::class,'addcomp'])->name('addcomp');
Route::get('/fetchcomp',[CompanyController::class,'fetchcomp'])->name('fetchcomp');
Route::get('/editcomp',[CompanyController::class,'editcomp'])->name('editcomp');
Route::post('/updatecomp',[CompanyController::class,'updatecomp'])->name('updatecomp');
Route::post('/compdelete',[CompanyController::class,'compdelete'])->name('compdelete');
//User 
Route::get('/users',[UserController::class,'index'])->name('users');
Route::post('/adduser',[UserController::class,'adduser'])->name('adduser');
Route::get('/fetchusers',[UserController::class,'fetchusers'])->name('fetchusers');
Route::get('/editusers',[UserController::class,'editusers'])->name('editusers');
Route::put('/updateusers',[UserController::class,'updateusers'])->name('updateusers');
Route::post('/userdelete',[UserController::class,'userdelete'])->name('userdelete');
Route::get('/fetchpo',[UserController::class,'fetchpo'])->name('fetchpo');
Route::get('/fetchcounsellors',[UserController::class,'fetchcounsellors'])->name('fetchcounsellors');
Route::get('/polist',[UserController::class,'polist'])->name('users.polist');
Route::get('/counsellorlist',[UserController::class,'counsellorlist'])->name('users.counsellorlist');
Route::get('/editprofile/{id}',[UserController::class,'editprofile'])->name('users.editprofile');
Route::get('getChartData', [UniFeaturesController::class, 'getChartData'])->name('getChartData');
//hold invoice
Route::post('/holdinvoice',[SaleController::class,'holdinvoice'])->name('holdinvoice');
Route::get('/holdinvoiceslist',[SaleController::class,'holdinvoiceslist'])->name('holdinvoiceslist');
//Expenses
Route::get('/expenses',[ExpenseController::class,'index'])->name('expenses');
Route::post('/addexpense',[ExpenseController::class,'addexpense'])->name('addexpense');
Route::get('/fetchexpenses',[ExpenseController::class,'fetchexpenses'])->name('fetchexpenses');
Route::get('/editexpenses',[ExpenseController::class,'editexpenses'])->name('editexpenses');
Route::put('/updateexpenses',[ExpenseController::class,'updateexpenses'])->name('updateexpenses');
Route::post('/expdelete',[ExpenseController::class,'expdelete'])->name('expdelete');
Route::get('/expshow',[ExpenseController::class,'show'])->name('expshow');
//Expense Categories
Route::get('/expensecategories',[ExpenseCategoryController::class,'index'])->name('expensecategories');
Route::post('/addexpensecategory',[ExpenseCategoryController::class,'addexpensecategory'])->name('addexpensecategory');
Route::get('/fetchexpensecategories',[ExpenseCategoryController::class,'fetchexpensecategories'])->name('fetchexpensecategories');
Route::get('/editexpensecategory',[ExpenseCategoryController::class,'editexpensecategory'])->name('editexpensecategory');
Route::post('/updateexpensecategory',[ExpenseCategoryController::class,'updateexpensecategory'])->name('updateexpensecategory');
Route::post('/expcatdelete',[ExpenseCategoryController::class,'expcatdelete'])->name('expcatdelete');
//categories Ajax Crud
Route::get('/categories',[CategoriesController::class,'index'])->name('categories');
Route::post('/addcategory',[CategoriesController::class,'addcategory'])->name('addcategory');
Route::get('/fetchcategories',[CategoriesController::class,'fetchcategories'])->name('fetchcategories');
Route::get('/fetchcombocat',[CategoriesController::class,'fetchcombocat'])->name('fetchcombocat');
Route::get('/editcategory',[CategoriesController::class,'editcategory'])->name('editcategory');
Route::post('/updatecategory',[CategoriesController::class,'updatecategory'])->name('updatecategory');
Route::post('/catdelete',[CategoriesController::class,'catdelete'])->name('catdelete');

//areas Ajax Crud
Route::get('/areas',[AreaController::class,'index'])->name('areas');
Route::post('/uniquearea',[AreaController::class,'uniquearea'])->name('uniquearea');
Route::post('/addarea',[AreaController::class,'addarea'])->name('addarea');
Route::get('/fetchareas',[AreaController::class,'fetchareas'])->name('fetchareas');
Route::get('/editarea',[AreaController::class,'editarea'])->name('editarea');
Route::post('/updatearea',[AreaController::class,'updatearea'])->name('updatearea');
Route::post('/areadelete',[AreaController::class,'areadelete'])->name('areadelete');

//types Ajax Crud
Route::get('/types',[TypeController::class,'index'])->name('Type.index');
Route::post('/addtype',[TypeController::class,'addtype'])->name('addtype');
Route::post('/uniquetype',[TypeController::class,'uniquetype'])->name('uniquetype');
Route::get('/fetchtypes',[TypeController::class,'fetchtypes'])->name('fetchtypes');
Route::get('/edittype',[TypeController::class,'edittype'])->name('edittype');
Route::post('/updatetype',[TypeController::class,'updatetype'])->name('updatetype');
Route::post('/typedelete',[TypeController::class,'typedelete'])->name('typedelete'); 

//UOM Ajax Crud
Route::get('/uoms',[uomController::class,'index'])->name('uoms');
Route::post('/adduom',[uomController::class,'adduom'])->name('adduom');
Route::get('/fetchuoms',[uomController::class,'fetchuoms'])->name('fetchuoms');
Route::get('/fetchcombouom',[uomController::class,'fetchcombouom'])->name('fetchcombouom');
Route::get('/edituom',[uomController::class,'edituom'])->name('edituom');
Route::post('/updateuom',[uomController::class,'updateuom'])->name('updateuom');
Route::post('/uomdelete',[uomController::class,'uomdelete'])->name('uomdelete');
// transporter
Route::get('/transporter',[TransporterController::class,'index'])->name('transporter.index'); 
Route::post('/addTransporter',[TransporterController::class,'addTransporter'])->name('addTransporter');
Route::get('/editTransporter',[TransporterController::class,'editTransporter'])->name('editTransporter');
Route::get('/fetchTransportersdata',[TransporterController::class,'fetchTransportersdata'])->name('fetchTransportersdata');
Route::post('/updateTransporter',[TransporterController::class,'updateTransporter'])->name('updateTransporter');
Route::post('/Transporterdelete',[TransporterController::class,'Transporterdelete'])->name('Transporterdelete');
Route::get('/showTransporter',[TransporterController::class,'showTransporter'])->name('showTransporter');
Route::post('/Transporterdelete',[TransporterController::class,'Transporterdelete'])->name('Transporterdelete');
Route::post('/transport_de_active',[TransporterController::class,'transport_de_active'])->name('transport_de_active');
Route::post('/transport_active',[TransporterController::class,'transport_active'])->name('transport_active');
Route::post('/fetchtransporterdata',[TransporterController::class,'fetchtransporterdata'])->name('fetchtransporterdata');
Route::get('/loadtransporter',[TransporterController::class,'loadtransporter'])->name('loadtransporter');
// labour
Route::get('/labour',[LabourController::class,'index'])->name('labours.index'); 
Route::post('/addlabour',[LabourController::class,'addlabour'])->name('addlabour');
Route::get('/editlabour',[LabourController::class,'editlabour'])->name('editlabour');
Route::get('/fetchlaboursdata',[LabourController::class,'fetchlaboursdata'])->name('fetchlaboursdata');
Route::post('/updatelabour',[LabourController::class,'updatelabour'])->name('updatelabour');
Route::post('/Labourdelete',[LabourController::class,'Labourdelete'])->name('Labourdelete');
Route::get('/showlabour',[LabourController::class,'showlabour'])->name('showlabour');
Route::get('/fetchlabourList',[LabourController::class,'fetchlabourList'])->name('fetchlabourList');
Route::post('/fetchlabourdata',[LabourController::class,'fetchlabourdata'])->name('fetchlabourdata');
//employee Ajax Crud
Route::get('/employees',[EmployeeController::class,'index'])->name('employees');
Route::get('/employeesshow',[EmployeeController::class,'show'])->name('showemp');
Route::post('/addemployee',[EmployeeController::class,'addemployee'])->name('addemployee');
Route::get('/fetchemployeedata',[EmployeeController::class,'fetchemployeedata'])->name('fetchemployeedata');
Route::get('/editemployee',[EmployeeController::class,'editemployee'])->name('editemployee');
Route::post('/updateemployee',[EmployeeController::class,'updateemployee'])->name('updateemployee');
Route::post('/employeedelete',[EmployeeController::class,'employeedelete'])->name('employeedelete');
Route::get('fetchcombodesignation',[EmployeeController::class,'fetchcombodesignation'])->name('fetchcombodesignation');

//Customer Ajax Crud
Route::get('/customers',[CustomerController::class,'index'])->name('customers');
Route::get('/custlist',[CustomerController::class,'custlist'])->name('custlist');
Route::get('/custshow',[CustomerController::class,'show'])->name('show');
Route::get('/fetchdropcustomer',[CustomerController::class,'fetchdropcustomer'])->name('fetchdropcustomer');//for dropdown
Route::post('/addcustomer',[CustomerController::class,'addcustomer'])->name('addcustomer');
Route::get('/fetchcustomersdata',[CustomerController::class,'fetchcustomersdata'])->name('fetchcustomersdata');
Route::get('/editcustomer',[CustomerController::class,'editcustomer'])->name('editcustomer');
Route::post('/updatecustomer',[CustomerController::class,'updatecustomer'])->name('updatecustomer');
Route::post('/customerdelete',[CustomerController::class,'customerdelete'])->name('customerdelete');
//remove cust mage
Route::post('/remove_cut_img',[CustomerController::class,'remove_cut_img'])->name('remove_cut_img');

// fill comboboxes
Route::get('/fetchareadata',[AreaController::class,'fetchareadata'])->name('fetchareadata');
Route::get('/fetchtypedata',[TypeController::class,'fetchtypedata'])->name('fetchtypedata');


Route::get('/fetchcomboinstitute',[UniFeaturesController::class,'fetchcomboinstitute'])->name('fetchcomboinstitute');
Route::get('/fetchcombotype',[UniFeaturesController::class,'fetchcombotype'])->name('fetchcombotype');
Route::get('/fetchcombocourse',[UniFeaturesController::class,'fetchcombocourse'])->name('fetchcombocourse');
Route::get('/fetchcombolevel',[UniFeaturesController::class,'fetchcombolevel'])->name('fetchcombolevel');

//Supplier Ajax Crud
Route::get('/suppliers',[SupplierController::class,'index'])->name('supplierss');
Route::get('/suppliersshow',[SupplierController::class,'show'])->name('showsupp');
Route::post('/addsupplier',[SupplierController::class,'addsupplier'])->name('addsupplier');
Route::get('/fetchsuppliersdata',[SupplierController::class,'fetchsuppliersdata'])->name('fetchsuppliersdata');
Route::get('/loadsuppliers',[SupplierController::class,'loadsuppliers'])->name('loadsuppliers');
Route::get('/editsupplier',[SupplierController::class,'editsupplier'])->name('editsupplier');
Route::post('/updatesupplier',[SupplierController::class,'updatesupplier'])->name('updatesupplier');
Route::post('/supplierdelete',[SupplierController::class,'supplierdelete'])->name('supplierdelete');

// Product Crud
Route::get('/fetchproductlist',[ProductsController::class,'fetchproducts'])->name('fetchproductlist');
Route::get('/products',[ProductsController::class,'index'])->name('products');
Route::get('/productsshow',[ProductsController::class,'show'])->name('showproduct');
Route::get('/auto_gen_barcode',[ProductsController::class,'auto_gen_barcode'])->name('auto_gen_barcode');
Route::post('/addproducts',[ProductsController::class,'addproduct'])->name('addproducts');
Route::get('/editproduct',[ProductsController::class,'editproduct'])->name('editproduct');
Route::post('/updateproduct',[ProductsController::class,'updateproduct'])->name('updateproduct');
Route::post('/productdelete',[ProductsController::class,'productdelete'])->name('productdelete');
//deleted Product
Route::get('/deletedproducts',[ProductsController::class,'deletedProductsView'])->name('deletedProductsView');
Route::get('/fetchDeletedProducts',[ProductsController::class,'fetchDeletedProducts'])->name('fetchDeletedProducts');
Route::get('/activateProduct/{id}',[ProductsController::class,'activateProduct'])->name('activateProduct');




//sale pos
Route::post('/openregister',[SaleController::class,'openregister'])->name('openregister');//open cashregister
Route::get('/cashclose',[SaleController::class,'cashclose'])->name('cashclose');//open cash register
Route::get('/chkclose',[SaleController::class,'chkclose'])->name('chkclose');//check if register is close
Route::post('/closeregister',[SaleController::class,'closeregister'])->name('closeregister');//Close register

//pos
Route::get('/pointofsale',[SaleController::class,'index'])->name('pointofsale');

//load previous balance
Route::get('/loadpreviousbalance',[SaleController::class,'loadpreviousbalance'])->name('loadpreviousbalance');



/* Saleinline */
Route::post('/posinlinechange',[SaleController::class,'posinlinechange'])->name('posinlinechange');
//fetch pos related data
Route::get('/fetchall',[SaleController::class,'fetchall'])->name('fetchall');
    //fetch category wise Products
Route::get('/fetchprods',[SaleController::class,'fetchprods'])->name('fetchprods');
//fetch cust info
Route::get('/fetchcustinfo',[SaleController::class,'fetchcustinfo'])->name('fetchcustinfo');
//fetch proinfo
Route::get('/fetchproinfo',[SaleController::class,'fetchproinfo'])->name('fetchproinfo');
//searching products
Route::get('/searchproducts',[SaleController::class,'searchproducts'])->name('searchproducts');
// cart management
Route::get('/invoice_generator',[SaleController::class,'invoice_generator'])->name('invoice_generator');
Route::post('/addtocart',[SaleController::class,'addtocart'])->name('addtocart');
Route::post('/loadholdinvoice',[SaleController::class,'loadholdinvoice'])->name('loadholdinvoice');
Route::post('/addcartgrid',[SaleController::class,'addcartgrid'])->name('addcartgrid');
Route::get('/loadcart',[SaleController::class,'loadcart'])->name('loadcart');
Route::get('/emptycart',[SaleController::class,'emptycart'])->name('emptycart');
Route::post('/invoiceprint',[SaleController::class,'invoiceprint'])->name('invoiceprint');
Route::get('/removefromcart',[SaleController::class,'removefromcart'])->name('removefromcart');
Route::post('/salecheckout',[SaleController::class,'salecheckout'])->name('salecheckout');
Route::get('/plusincart',[SaleController::class,'plusincart'])->name('plusincart');
Route::get('/minusfromcart',[SaleController::class,'minusfromcart'])->name('minusfromcart');
//autocomplete product textbox
Route::post('/autocomplete',[SaleController::class,'autocomplete'])->name('autocomplete');

// Sale Invoices index page
Route::get('/invoices',[SaleController::class,'invoices'])->name('invoices');
//get invoices
Route::post('/getinvoices',[SaleController::class,'getinvoices'])->name('getinvoices');

// Sales return
Route::get('/salereturn',[SaleController::class,'salereturn'])->name('salereturn');
Route::post('/addtoreturncart',[SaleController::class,'addtoreturncart'])->name('addtoreturncart');
Route::get('/loadreturncart',[SaleController::class,'loadreturncart'])->name('loadreturncart');
Route::get('/removesalereturn',[SaleController::class,'removesalereturn'])->name('removesalereturn');
Route::post('/inlinechange',[SaleController::class,'inlinechange'])->name('inlinechange');
Route::post('/inlinechangesubqty',[SaleController::class,'inlinechangesubqty'])->name('inlinechangesubqty');
Route::get('/emptyreturncart',[SaleController::class,'emptyreturncart'])->name('emptyreturncart');
Route::get('/salereturninvoice',[SaleController::class,'salereturninvoice'])->name('salereturninvoice');
Route::post('/productreturn',[SaleController::class,'productreturn'])->name('productreturn');

Route::get('/salesreturnlist',[SaleController::class,'salesreturnlist'])->name('salesreturnlist');
Route::post('/getsalereturnlist',[SaleController::class,'getsalereturnlist'])->name('getsalereturnlist');
Route::post('/salereturndetail',[SaleController::class,'salereturndetail'])->name('salereturndetail');

//withinvoice
Route::post('/srinvautocomplete',[SaleController::class,'srinvautocomplete'])->name('srinvautocomplete');
Route::post('/addtoinvoicecart',[SaleController::class,'addtoinvoicecart'])->name('addtoinvoicecart');
Route::get('/loadinvoicereturncart',[SaleController::class,'loadinvoicereturncart'])->name('loadinvoicereturncart');
Route::post('/inlineinvoicechange',[SaleController::class,'inlineinvoicechange'])->name('inlineinvoicechange');
Route::post('/inlineinvoicechangesubqty',[SaleController::class,'inlineinvoicechangesubqty'])->name('inlineinvoicechangesubqty');
Route::get('/removesaleinvoicereturn',[SaleController::class,'removesaleinvoicereturn'])->name('removesaleinvoicereturn');
Route::get('/emptyinvoicecart',[SaleController::class,'emptyinvoicecart'])->name('emptyinvoicecart');
Route::post('/productinvoicereturn',[SaleController::class,'productinvoicereturn'])->name('productinvoicereturn');
// sale return with inv edit
Route::get('/editsalewithinvoicereturn',[SaleController::class,'editsalewithinvoicereturn'])->name('editsalewithinvoicereturn');
Route::post('/updatesalewithinvoicereturn',[SaleController::class,'updatesalewithinvoicereturn'])->name('updatesalewithinvoicereturn');
//Stock Mangement

//current stock
Route::get('/currentstock',[ProductsController::class,'currentstock'])->name('currentstock');
Route::post('/loadstock',[ProductsController::class,'loadstock'])->name('loadstock');

//Reorder Products
Route::get('/reorder',[ProductsController::class,'reorder'])->name('reorder');
Route::get('/loadreorder',[ProductsController::class,'loadreorder'])->name('loadreorder');

//Expired Products
Route::get('/expired',[ProductsController::class,'expired'])->name('expired');
Route::post('/loadexpired',[ProductsController::class,'loadexpired'])->name('loadexpired');

//Purcahse
Route::get('/purchase',[PurchaseController::class,'purchase'])->name('purchase');
//purchase cart management
Route::get('/purchaseinvoice',[PurchaseController::class,'purchaseinvoice'])->name('purchaseinvoice');     // generate Invoive
Route::post('/addtopurchasecart',[PurchaseController::class,'addtopurchasecart'])->name('addtopurchasecart');
Route::get('/loadpurchasecart',[PurchaseController::class,'loadpurchasecart'])->name('loadpurchasecart');
Route::get('/removefrompurchasecart',[PurchaseController::class,'removefrompurchasecart'])->name('removefrompurchasecart');
Route::get('/emptypurchasecart',[PurchaseController::class,'emptypurchasecart'])->name('emptypurchasecart');
Route::post('/completepurchase',[PurchaseController::class,'completepurchase'])->name('completepurchase');

//purchaselist
Route::get('/purchaselist',[PurchaseController::class,'purchaselist'])->name('purchaselist');     // generate Invoive
Route::post('/getpurchaseinvoices',[PurchaseController::class,'getpurchaseinvoices'])->name('getpurchaseinvoices');     // generate Invoive
Route::get('/getPurchaseList/{invoice}',[PurchaseController::class,'getPurchaseList'])->name('getPurchaseList');     // generate Invoive

//customer account management
Route::get('/customeraccount',[CustomeraccountController::class,'customeraccount'])->name('customeraccount'); // customer account
Route::post('/singlecustomeraccount',[CustomeraccountController::class,'singlecustomeraccount'])->name('singlecustomeraccount'); // snigle customer account
Route::post('/singlecustomeraccountwithoutdetail',[CustomeraccountController::class,'singlecustomeraccountwithoutdetail'])->name('singlecustomeraccountwithoutdetail'); // snigle customer account
Route::post('/singledatecustomeraccount',[CustomeraccountController::class,'singledatecustomeraccount'])->name('singledatecustomeraccount'); // snigle customer account
Route::get('/allcustomeraccount',[CustomeraccountController::class,'allcustomeraccount'])->name('allcustomeraccount'); // customer account
Route::get('/customeraddpayview',[CustomeraccountController::class,'customeraddpayview'])->name('customeraddpayview'); // 
Route::post('/addcashpayment',[CustomeraccountController::class,'addcashpayment'])->name('addcashpayment'); // addpayment
Route::post('/addchqpayment',[CustomeraccountController::class,'addchqpayment'])->name('addchqpayment'); // addpayment
Route::post('/fetchcustdata',[CustomeraccountController::class,'fetchcustdata'])->name('fetchcustdata');

//cheque clearance
Route::get('/chqclearanceview',[CustomeraccountController::class,'chqclearanceview'])->name('chqclearanceview'); // customer account
Route::post('/fetchchequeinfo',[CustomeraccountController::class,'fetchchequeinfo'])->name('fetchchequeinfo'); // fetch cheques data
Route::post('/clearcheque',[CustomeraccountController::class,'clearcheque'])->name('clearcheque'); // clear cheque


//Supplier account management
Route::get('/supplieraccount',[SupplieraccountController::class,'supplieraccount'])->name('supplieraccount'); // supplier account
Route::post('/singlesupplieraccount',[SupplieraccountController::class,'singlesupplieraccount'])->name('singlesupplieraccount'); // snigle supplier account
Route::post('/singlesupplieraccountwithoutdetail',[SupplieraccountController::class,'singlesupplieraccountwithoutdetail'])->name('singlesupplieraccountwithoutdetail'); // snigle supplier account
Route::post('/singledatesupplieraccount',[SupplieraccountController::class,'singledatesupplieraccount'])->name('singledatesupplieraccount'); // snigle supplier account
Route::get('/allsupplieraccount',[SupplieraccountController::class,'allsupplieraccount'])->name('allsupplieraccount'); // supplier account
Route::get('/supplieraddpayview',[SupplieraccountController::class,'supplieraddpayview'])->name('supplieraddpayview'); // 
Route::post('/addsuppcashpayment',[SupplieraccountController::class,'addsuppcashpayment'])->name('addsuppcashpayment'); // addpayment
Route::post('/addsuppchqpayment',[SupplieraccountController::class,'addsuppchqpayment'])->name('addsuppchqpayment'); // addpayment

//Suppliercheque clearance
Route::get('/suppchqclearanceview',[SupplieraccountController::class,'suppchqclearanceview'])->name('suppchqclearanceview'); // supplier account
Route::post('/fetchsuppchequeinfo',[SupplieraccountController::class,'fetchsuppchequeinfo'])->name('fetchsuppchequeinfo'); // fetch cheques data
Route::post('/clearsuppcheque',[SupplieraccountController::class,'clearsuppcheque'])->name('clearsuppcheque'); // clear cheque
Route::get('/receivables',[SupplieraccountController::class,'receivables'])->name('receivables'); // clear cheque


//customer list
Route::get('/company_detail',[ReportController::class,'company_detail'])->name('company_detail');
Route::get('/loadcust_id',[ReportController::class,'loadcust_id'])->name('loadcust_id');
Route::get('/fetchcustList',[CustomerController::class,'fetchcustList'])->name('fetchcustList');

//supplier list
Route::get('/loadsupp_id',[ReportController::class,'loadsupp_id'])->name('loadsupp_id');
Route::get('/suplist',[SupplierController::class,'suplist'])->name('suplist'); //Supplier Report
Route::get('/fetchsuppliers', [SupplierController::class, 'fetchsuppliers'])->name('fetchsuppliers');

//employee list
Route::get('/loademp_id',[ReportController::class,'loademp_id'])->name('loademp_id');
Route::get('/emplist',[EmployeeController::class,'emplist'])->name('emplist'); //Employee Report
Route::get('/fetchemployees', [EmployeeController::class, 'fetchemployees'])->name('fetchemployees');

//Product List
Route::get('/loadcat_id',[ReportController::class,'loadcat_id'])->name('loadcat_id');
Route::get('/productlist',[ReportController::class,'productlist'])->name('productlist'); //Product List Report
Route::post('/fetchproducts', [ReportController::class, 'fetchproducts'])->name('fetchproducts');

//trade
Route::get('/trading',[TradeController::class,'index'])->name('trade.index');
Route::post('/temp_store',[TradeController::class,'addtocart'])->name('trade.temp_store');
Route::get('/temp_loadproductcart',[TradeController::class,'loadproductcart'])->name('trade.loadproductcart');
Route::get('/deletetemptrade',[TradeController::class,'deletetemptrade'])->name('trade.deletetemptrade');
Route::get('/tradeinvoice_generator',[TradeController::class,'tradeinvoice_generator'])->name('tradeinvoice_generator');
Route::post('/checkouttrade',[TradeController::class,'checkouttrade'])->name('checkouttrade');
Route::get('/checkouttradelist',[TradeController::class,'tradelist'])->name('trade.tradelist');
Route::get('/fetchalltrade',[TradeController::class,'fetchalltrade'])->name('trade.fetchalltrade');
Route::get('/showtrade',[TradeController::class,'showtrade'])->name('trade.showtrade');
Route::get('/loadtrade_id',[ReportController::class,'loadtrade_id'])->name('loadtrade_id');
Route::get('/traderpt',[TradeController::class,'traderpt'])->name('traderpt');
Route::post('/fetchalltradelist',[ReportController::class,'fetchalltradelist'])->name('fetchalltradelist');
Route::get('fetchalltradereport',[TradeController::class,'fetchalltradereport'])->name('fetchalltradereport');
Route::get('/fetchdropcustomers',[TradeController::class,'fetchdropcustomers'])->name('fetchdropcustomers');

//Employee attendance
Route::get('indexemployeeattendance',[EmployeeAttendanceController::class,'index'])->name('indexemployeeattendance');
Route::get('allemployeeattendance',[EmployeeAttendanceController::class,'allemployeeattendance'])->name('allemployeeattendance');
Route::post('addtoEmployeeattendancecart',[EmployeeAttendanceController::class,'addtoEmployeeattendancecart'])->name('addtoEmployeeattendancecart');
Route::get('loademployeecart',[EmployeeAttendanceController::class,'loademployeecart'])->name('loademployeecart');
Route::post('clearEmployeecart',[EmployeeAttendanceController::class,'clearEmployeecart'])->name('clearEmployeecart');
Route::post('updateattendance',[EmployeeAttendanceController::class,'updateattendance'])->name('updateattendance');
Route::post('updateattendanceclockout',[EmployeeAttendanceController::class,'updateattendanceclockout'])->name('updateattendanceclockout');
Route::post('updateattendancestatus',[EmployeeAttendanceController::class,'updateattendancestatus'])->name('updateattendancestatus');
Route::post('updateattendancedate',[EmployeeAttendanceController::class,'updateattendancedate'])->name('updateattendancedate');
Route::post('completeattendance',[EmployeeAttendanceController::class,'completeattendance'])->name('completeattendance');
Route::get('emptyattendancecart',[EmployeeAttendanceController::class,'emptyattendancecart'])->name('emptyattendancecart');
Route::get('fetchattendancelist',[EmployeeAttendanceController::class,'fetchattendancelist'])->name('fetchattendancelist');
Route::post('storeemployeeattendance',[EmployeeAttendanceController::class,'storeemployeeattendance'])->name('storeemployeeattendance');
Route::get('editempattendance',[EmployeeAttendanceController::class,'editempattendance'])->name('editempattendance');
Route::post('updateempattendance',[EmployeeAttendanceController::class,'updateempattendance'])->name('updateempattendance');
Route::post('deleteemployeeattendance',[EmployeeAttendanceController::class,'deleteemployeeattendance'])->name('deleteemployeeattendance');
Route::get('employeeattendancereport',[EmployeeAttendanceController::class,'employeeattendancereport'])->name('employeeattendancereport');
Route::get('fetchemployeeattendancereport',[EmployeeAttendanceController::class,'fetchemployeeattendancereport'])->name('fetchemployeeattendancereport');
Route::get('fetchAttendance',[EmployeeAttendanceController::class,'fetchAttendance'])->name('fetchAttendance');
Route::get('fetchhikvisionAttendance',[EmployeeAttendanceController::class,'fetchhikvisionAttendance'])->name('fetchhikvisionAttendance');
Route::get('/check-authentication', [EmployeeAttendanceController::class, 'checkAuthentication']);
//
//configure salary module
Route::get('indexconfiguresalary',[ConfigureSalaryController::class,'index'])->name('indexconfiguresalary');
Route::post('storeconfiguresalary',[ConfigureSalaryController::class,'storeconfiguresalary'])->name('storeconfiguresalary');
Route::get('fetchconfiguresalary',[ConfigureSalaryController::class,'fetchconfiguresalary'])->name('fetchconfiguresalary');
Route::get('editconfiguresalary',[ConfigureSalaryController::class,'editconfiguresalary'])->name('editconfiguresalary');
Route::post('updateconfiguresalary',[ConfigureSalaryController::class,'updateconfiguresalary'])->name('updateconfiguresalary');
Route::get('deleteconfiguresalary',[ConfigureSalaryController::class,'deleteconfiguresalary'])->name('deleteconfiguresalary');
Route::post('fetchbranchesalaryusers',[ConfigureSalaryController::class,'fetchbranchesalaryusers'])->name('fetchbranchesalaryusers');
Route::post('fetchemployeetype',[ConfigureSalaryController::class,'fetchemployeetype'])->name('fetchemployeetype');
//employee loan module
Route::get('indexemployeeloan',[EmployeeLoanController::class,'index'])->name('indexemployeeloan');
Route::post('storeloan',[EmployeeLoanController::class,'storeloan'])->name('storeloan');
Route::get('fetchemployeeloan',[EmployeeLoanController::class,'fetchemployeeloan'])->name('fetchemployeeloan');
Route::get('receiveloan',[EmployeeLoanController::class,'receiveloan'])->name('receiveloan');
Route::post('fetchdynamicemployeeremainingloanamount',[EmployeeLoanController::class,'fetchdynamicemployeeremainingloanamount'])->name('fetchdynamicemployeeremainingloanamount');
Route::post('storeemployeereceiveloan',[EmployeeLoanController::class,'storeemployeereceiveloan'])->name('storeemployeereceiveloan');
Route::get('fetchemployeereceiveloan',[EmployeeLoanController::class,'fetchemployeereceiveloan'])->name('fetchemployeereceiveloan');
Route::get('showemployeeloandetail',[EmployeeLoanController::class,'showemployeeloandetail'])->name('showemployeeloandetail');
//Calendar module
Route::get('indexcalendars',[CalendarController::class,'index'])->name('indexcalendars');
Route::post('storecalendar',[CalendarController::class,'storecalendar'])->name('storecalendar');
Route::get('fetchcalendar',[CalendarController::class,'fetchcalendar'])->name('fetchcalendar');
//salarycycle module
Route::get('indexsalarycycle',[SalaryCycleController::class,'index'])->name('indexsalarycycle');
Route::post('fetchbranchwiseyear',[SalaryCycleController::class,'fetchbranchwiseyear'])->name('fetchbranchwiseyear');
Route::post('runsalarycycle',[SalaryCycleController::class,'runsalarycycle'])->name('runsalarycycle');
Route::get('fetchsalarycalendar',[SalaryCycleController::class,'fetchsalarycalendar'])->name('fetchsalarycalendar');

// stock movement
Route::get('/stockreport',[ReportController::class,'stockreport'])->name('stockreport'); //Stock  Report
Route::post('/fetchstock', [ReportController::class, 'fetchstock'])->name('fetchstock');

//below order
Route::get('/fetchreorder', [ReportController::class, 'fetchreorder'])->name('fetchreorder');

// Expired products
Route::get('/fetchexpire', [ReportController::class, 'fetchexpire'])->name('fetchexpire');

//customer account
Route::get('/loadcust_acc_id',[ReportController::class,'loadcust_acc_id'])->name('loadcust_acc_id'); //Customer Account  Report
Route::get('/customeraccountreport',[ReportController::class,'customeraccountreport'])->name('customeraccountreport'); //Customer Account  Report
Route::post('/fetchcustaccount', [ReportController::class, 'fetchcustaccount'])->name('fetchcustaccount');
Route::post('/fetchsinglecustaccount', [ReportController::class, 'fetchsinglecustaccount'])->name('fetchsinglecustaccount');

// supplier account report
Route::get('/supplieraccountreport',[ReportController::class,'supplieraccountreport'])->name('supplieraccountreport'); //Supplier Account  Report
Route::post('/fetchsuppaccount', [ReportController::class, 'fetchsuppaccount'])->name('fetchsuppaccount');
Route::post('/fetchsinglesuppaccount', [ReportController::class, 'fetchsinglesuppaccount'])->name('fetchsinglesuppaccount');

// employee account report
Route::get('/empaccountreport',[ReportController::class,'empaccountreport'])->name('empaccountreport'); //Supplier Account  Report
Route::post('/fetchempaccount', [ReportController::class, 'fetchempaccount'])->name('fetchempaccount');
Route::post('/fetchsingleempaccount', [ReportController::class, 'fetchsingleempaccount'])->name('fetchsingleempaccount');

//all user sale
Route::get('/allusersale',[ReportController::class,'allusersale'])->name('allusersale'); //Sales  Report
Route::post('categorywiseproducts', [ReportController::class, 'categorywiseproducts']);//Dynamic DD
Route::post('/fetchsales', [ReportController::class, 'fetchsales'])->name('fetchsales');
Route::post('/fetchsaledetails', [ReportController::class, 'fetchsaledetails'])->name('fetchsaledetails');

//single user sale
Route::get('/singleusersale',[ReportController::class,'singleusersale'])->name('singleusersale'); //Sales Detail  Report
Route::post('/fetchsinglesales', [ReportController::class, 'fetchsinglesales'])->name('fetchsinglesales');
Route::post('/fetchsinglesaledetails', [ReportController::class, 'fetchsinglesaledetails'])->name('fetchsinglesaledetails');

//sale return 
Route::get('/salereturnreport',[ReportController::class,'salereturnreport'])->name('salereturnreport'); //Cust Cheques Report
Route::post('/fetchsalereturn',[ReportController::class,'fetchsalereturn'])->name('fetchsalereturn'); //Cust Cheques Report
Route::post('/fetchprodsalereturn',[ReportController::class,'fetchprodsalereturn'])->name('fetchprodsalereturn'); //Cust Cheques Report

//profit loss report
Route::get('/profitlossreport',[ReportController::class,'profitlossreport'])->name('profitlossreport'); //Cust Cheques Report
Route::post('/fetchprofitloss',[ReportController::class,'fetchprofitloss'])->name('fetchprofitloss'); //Cust Cheques Report

//chequelist
Route::get('/chequelistreport',[ReportController::class,'chequelistreport'])->name('chequelistreport'); //Cust Cheques Report
Route::post('/fetchcheques', [ReportController::class, 'fetchcheques'])->name('fetchcheques');
Route::post('/fetchsuppliercheques', [ReportController::class, 'fetchsuppliercheques'])->name('fetchsuppliercheques');

//expense Report
Route::get('/expensereport',[ReportController::class,'expensereport'])->name('expensereport'); //Customer Balances Report
Route::post('/fetchexpense', [ReportController::class, 'fetchexpense'])->name('fetchexpense');
Route::post('/fetchcatexpense', [ReportController::class, 'fetchcatexpense'])->name('fetchcatexpense');

//Business Capital
Route::get('/fetchcapital', [ReportController::class, 'fetchcapital'])->name('fetchcapital');

//customer receivables
Route::get('/customerreceivable',[ReportController::class,'customerreceivable'])->name('customerreceivable'); //All Customer Receivable Report
Route::post('/fetchallreceivale', [ReportController::class, 'fetchallreceivale'])->name('fetchallreceivale');
Route::post('/fetchcustreceivable', [ReportController::class, 'fetchcustreceivable'])->name('fetchcustreceivable');

//customer payables
Route::get('/allpayables',[ReportController::class,'allpayables'])->name('allpayables'); //All Supplier Payables Report
Route::post('/fetchallpayables', [ReportController::class, 'fetchallpayables'])->name('fetchallpayables');
Route::post('/singlepayable',[ReportController::class,'singlepayable'])->name('singlepayable'); //Single Supplier Payables Report

//supplier payables
Route::get('/supp_payables', [ReportController::class, 'supp_payables'])->name('supp_payables');
Route::post('/fetchsupplierpayable', [ReportController::class, 'fetchsupplierpayable'])->name('fetchsupplierpayable');
Route::post('/singlesupplierpayable', [ReportController::class, 'singlesupplierpayable'])->name('singlesupplierpayable');

Route::get('/customerbalance',[ReportController::class,'customerbalance'])->name('customerbalance'); //Customer Balances Report
Route::post('/fetchbalances', [ReportController::class, 'fetchbalances'])->name('fetchbalances');
Route::post('/fetchcustbalances', [ReportController::class, 'fetchcustbalances'])->name('fetchcustbalances');


Route::get('/cashregister',[ReportController::class,'cashregister'])->name('cashregister'); //Customer Balances Report
Route::get('/fetchcashregister', [ReportController::class, 'fetchcashregister'])->name('fetchcashregister');
// ledger 
Route::get('/ledger', [LedgerController::class, 'index'])->name('reports.ledger');
Route::get('fetchledger', [LedgerController::class, 'fetchledger'])->name('reports.fetchledger');
// dailybook
Route::get('dailybook', [ReportController::class, 'dailybook'])->name('reports.dailybook');
Route::get('daybookdetail', [ReportController::class, 'daybookdetail'])->name('daybookdetail');
// area wise customer 
Route::get('areawisecust', [CustTypeAreaReportController::class, 'indexarea'])->name('reports.areawisecust');
Route::get('fetchcustareareport', [CustTypeAreaReportController::class, 'fetchcustareareport'])->name('reports.fetchcustareareport');
// type wise customer
Route::get('custtype', [CustTypeAreaReportController::class, 'indextype'])->name('reports.typewisecust');
Route::get('fetchcusttypereport', [CustTypeAreaReportController::class, 'fetchcusttypereport'])->name('reports.fetchcusttypereport');
// inactive customers 
Route::get('fetchinactivecust', [CustTypeAreaReportController::class, 'fetchinactivecust'])->name('reports.fetchinactivecust');
//all customer reports
Route::get('allcustreports', [ReportController::class, 'allcustreports'])->name('reports.allcustreports');
//Purchase Return without Invoice
Route::get('/purchasereturn',[PurchaseController::class,'purchasereturn'])->name('purchasereturn');
Route::post('/addtopurchreturncart',[PurchaseController::class,'addtopurchreturncart'])->name('addtopurchreturncart');
Route::get('/loadpurchasereturncart',[PurchaseController::class,'loadpurchasereturncart'])->name('loadpurchasereturncart');
Route::get('/removepurchitem',[PurchaseController::class,'removepurchitem'])->name('removepurchitem');
Route::post('/inlinePurchasechange',[PurchaseController::class,'inlinePurchasechange'])->name('inlinePurchasechange');
Route::get('purchasereturninvoice', [PurchaseController::class, 'purchasereturninvoice'])->name('purchasereturninvoice');    
Route::get('/emptypurchasereturncart',[PurchaseController::class,'emptypurchasereturncart'])->name('emptypurchasereturncart');
Route::post('/completepurchasereturn',[PurchaseController::class,'completepurchasereturn'])->name('completepurchasereturn');

//purchase return invoice
Route::post('/prinvautocomplete',[PurchaseController::class,'prinvautocomplete'])->name('prinvautocomplete');
Route::post('/addtopinvoicecart',[PurchaseController::class,'addtopinvoicecart'])->name('addtopinvoicecart');
Route::get('/removepurinvoicereturn',[PurchaseController::class,'removepurinvoicereturn'])->name('removepurinvoicereturn');
Route::get('/loadpinvoicereturncart',[PurchaseController::class,'loadpinvoicereturncart'])->name('loadpinvoicereturncart');
Route::post('/inlinepurinvoicechange',[PurchaseController::class,'inlinepurinvoicechange'])->name('inlinepurinvoicechange');
Route::get('/emptypurchaseinvreturncart',[PurchaseController::class,'emptypurchaseinvreturncart'])->name('emptypurchaseinvreturncart');
Route::post('/purchaseinvoicereturn',[PurchaseController::class,'purchaseinvoicereturn'])->name('purchaseinvoicereturn');
// gender 
Route::get('indexgender',[GenderController::class,'index'])->name('genders.index');
Route::post('addgender',[GenderController::class,'addgender'])->name('addgender');
Route::get('fetchgenders',[GenderController::class,'fetchgenders'])->name('fetchgenders');
Route::get('editgender',[GenderController::class,'editgender'])->name('editgender');
Route::post('updategender',[GenderController::class,'updategender'])->name('updategender');
Route::get('deletegender',[GenderController::class,'deletegender'])->name('deletegender');
//purchase return list
Route::get('/purchasereturnlist',[PurchaseController::class,'purchasereturnlist'])->name('purchasereturnlist');
Route::post('/getpurchasereturnlist',[PurchaseController::class,'getpurchasereturnlist'])->name('getpurchasereturnlist');
Route::post('/purchasereturndetail',[PurchaseController::class,'purchasereturndetail'])->name('purchasereturndetail');
Route::post('/fetchsuppdata',[PurchaseController::class,'fetchsuppdata'])->name('fetchsuppdata');

//unique validations
//customer
Route::post('/uniquecustomercnic',[CustomerController::class,'uniquecustomercnic'])->name('uniquecustomercnic');
Route::post('/uniquecustomername',[CustomerController::class,'uniquecustomername'])->name('uniquecustomername');
Route::post('/uniquecustomermail',[CustomerController::class,'uniquecustomermail'])->name('uniquecustomermail');
Route::post('/uniquecustomercontact',[CustomerController::class,'uniquecustomercontact'])->name('uniquecustomercontact');

// supplier
Route::post('/uniquesuppliercontact',[SupplierController::class,'uniquesuppliercontact'])->name('uniquesuppliercontact');
Route::post('/uniquesuppliername',[SupplierController::class,'uniquesuppliername'])->name('uniquesuppliername');
Route::post('/uniquesuppliermail',[SupplierController::class,'uniquesuppliermail'])->name('uniquesuppliermail');

//unique cat/uom
Route::post('/uniquecat',[CategoriesController::class,'uniquecat'])->name('uniquecat');
Route::post('/uniqueuom',[uomController::class,'uniqueuom'])->name('uniqueuom');

//invoice changes
Route::post('/addinvoicematerial',[SaleController::class,'addinvoicematerial'])->name('addinvoicematerial');
Route::post('fetchsubuomdata',[SaleController::class,'fetchsubuomdata'])->name('fetchsubuomdata');
Route::get('/getinvdetail',[SaleController::class,'getinvdetail'])->name('getinvdetail');
Route::get('/delinvlogo',[SaleController::class,'delinvlogo'])->name('delinvlogo');
Route::get('getposconfig',[SaleController::class,'getposconfig'])->name('getposconfig');
Route::get('updateposconfig',[SaleController::class,'updateposconfig'])->name('updateposconfig');
Route::post('dispatchdetail',[SaleController::class,'dispatchdetail'])->name('dispatchdetail');
Route::post('inlinesaledispatchchange',[SaleController::class,'inlinesaledispatchchange'])->name('inlinesaledispatchchange');
Route::get('dispatchlist',[SaleController::class,'dispatchlist'])->name('Invoices.dispatchlist');
Route::get('fetchdispatch',[SaleController::class,'fetchdispatch'])->name('fetchdispatch');
Route::post('storedispatch',[SaleController::class,'storedispatch'])->name('storedispatch');
Route::post('viewdispatchdetail',[SaleController::class,'viewdispatchdetail'])->name('viewdispatchdetail');

//whatsapp account message route
Route::post('/whatsappcustaccount',[whatsapppdfController::class,'whatsappcustaccount'])->name('whatsappcustaccount');
Route::get('/printSmallReciept/{invoice}',[SaleController::class,'printSmallReciept'])->name('printSmallReciept');
Route::get('saledispatchinvoice_generator',[SaleController::class,'saledispatchinvoice_generator'])->name('saledispatchinvoice_generator');
Route::get('emptydispatchcart',[SaleController::class,'emptydispatchcart'])->name('emptydispatchcart');

// Order Booker route
Route::get('/orderbookerlist',[OrderbookerController::class,'index'])->name('orderbooker');
Route::post('/orderbookestore',[OrderbookerController::class,'store'])->name('addbooker.store');
Route::get('/fetchorderbooker',[OrderbookerController::class,'fetchorderbooker'])->name('orderbooker.fetchorderbooker');
Route::get('/editorderbooker',[OrderbookerController::class,'edit'])->name('orderbooker.edit');
Route::post('/updateorderbooker',[OrderbookerController::class,'update'])->name('orderbooker.update');
Route::post('/deleteorderbooker',[OrderbookerController::class,'delete'])->name('orderbooker.delete');
Route::get('/vieworderbooker',[OrderbookerController::class,'view'])->name('orderbooker.view');
//// take order route
Route::get('/orderlist',[TakeOrderController::class,'index'])->name('orderlist');
Route::post('/orderstore',[TakeOrderController::class,'store'])->name('order.store');
Route::get('/fetchorder',[TakeOrderController::class,'fetchorder'])->name('order.fetchorder');
Route::get('/editorder',[TakeOrderController::class,'edit'])->name('takeorder.edit');
Route::post('/updateorder',[TakeOrderController::class,'update'])->name('order.update');
Route::get('/deleteorder',[TakeOrderController::class,'delete'])->name('order.delete');
Route::post('/fetcharea',[TakeOrderController::class,'fetcharea'])->name('fetch-area');
Route::post('/fetchproductdata',[TakeOrderController::class,'fetchproductdata'])->name('fetch-productdata');
Route::post('/ordercomplete',[TakeOrderController::class,'ordercomplete'])->name('ordercomplete');
Route::get('/orderinvoicegenerator',[TakeOrderController::class,'orderinvoice_generator'])->name('orderinvoice_generator');
// Order Wise record
Route::get('/orderwiserecord',[OrderWiseRecordController::class,'index'])->name('orderwiserecord');
Route::get('/fetchorderlist',[OrderWiseRecordController::class,'fetchorderlist'])->name('orderwiserecord.fetchorderlist');
Route::get('/orderwiseinvc',[OrderWiseRecordController::class,'orderwiseinvc'])->name('orderwiseinvc');
// Route::get('/orderprocess/{id}',[OrderWiseRecordController::class,'orderprocess'])->name('orderprocess');
// Route::get('/orderprocess',[OrderWiseRecordController::class,'loadorderprocess'])->name('loadorderprocess');
// Route::post('/addorderprocess',[OrderWiseRecordController::class,'addorderprocess'])->name('addorderprocess');

Route::post('/completeorderprocess',[OrderWiseRecordController::class,'addorderprocess_complete'])->name('addorderprocess_complete');
Route::get('ordpointofsale',[OrderWiseRecordController::class,'index1'])->name('ordpointofsale');
Route::get('loadorderprocesspos',[OrderWiseRecordController::class,'loadorderprocessposall'])->name('loadorderprocess.pos');
Route::get('loadorderprocessdelte',[OrderWiseRecordController::class,'delete'])->name('loadorderprocess.delete');
Route::post('searchorderprocess',[OrderWiseRecordController::class,'loadorderprocesspos'])->name('searchorderprocess');
/// plus card minus card
Route::get('/plusincard',[OrderWiseRecordController::class,'plusincard'])->name('plusincard');
Route::get('/minusfromcard',[OrderWiseRecordController::class,'minusfromcard'])->name('minusfromcard');
// fetch_customerinfo
Route::get('/fetchcustomer_info',[OrderWiseRecordController::class,'fetchcustomer_info'])->name('fetchcustomer_info');
//ssalecheckoutcomplete
Route::post('salecheckoutcomplete',[OrderWiseRecordController::class,'salecheckoutcomplete'])->name('salecheckoutcomplete');
Route::get('fetchcust',[OrderWiseRecordController::class,'fetchcust'])->name('fetchcust');
Route::get('/fetch_prods',[OrderWiseRecordController::class,'fetch_prods'])->name('fetch_prods');
Route::get('/fetch_all',[OrderWiseRecordController::class,'fetch_all'])->name('fetch_all');
Route::post('/addtocard_list_prod',[OrderWiseRecordController::class,'addtocard_list_prod'])->name('addtocard_list_prod');
Route::get('/redirect_orderlist',[OrderWiseRecordController::class,'redirect_orderlist'])->name('redirect_orderlist');
// Order reports
Route::get('/orderreports',[ReportController::class,'orderreports'])->name('reports.orderreports');
Route::get('/getOrderList',[ReportController::class,'getOrderList'])->name('getOrderList');
// transporter account report 
Route::get('/transporteraccountreport',[ReportController::class,'transporteraccountreport'])->name('accountreports.transporteraccountreport');
Route::post('/fetchtransporteraccount', [ReportController::class, 'fetchtransporteraccount'])->name('fetchtransporteraccount');
Route::post('/fetchsingletransporteraccount', [ReportController::class, 'fetchsingletransporteraccount'])->name('fetchsingletransporteraccount'); // Account  Report

// transporter account report 
Route::get('/labouraccountreport',[ReportController::class,'labouraccountreport'])->name('accountreports.labouraccountreport');
Route::post('/fetchlabouraccount', [ReportController::class, 'fetchlabouraccount'])->name('fetchlabouraccount');
Route::post('/fetchsinglelabouraccount', [ReportController::class, 'fetchsinglelabouraccount'])->name('fetchsinglelabouraccount'); // Account  Report
// transporter Account 
Route::get('/transporteraccount',[TransporterAccountController::class,'transporteraccount'])->name('transporteraccount.account');
Route::post('/singletransporteraccount',[TransporterAccountController::class,'singletransporteraccount'])->name('singletransporteraccount');
Route::get('/alltransporteraccount',[TransporterAccountController::class,'alltransporteraccount'])->name('alltransporteraccount');
Route::get('/transporteraccountaddpayment',[TransporterAccountController::class,'addpayment'])->name('transporteraccount.addpayment');
Route::post('/addtransportercashpayment',[TransporterAccountController::class,'addtransportercashpayment'])->name('addtransportercashpayment');
// labour account 
Route::get('/labouraccount',[LabourAccountController::class,'labouraccount'])->name('labouraccount.account');
Route::post('/singlelabouraccount',[LabourAccountController::class,'singlelabouraccount'])->name('singlelabouraccount');
Route::get('/alllabouraccount',[LabourAccountController::class,'alllabouraccount'])->name('alllabouraccount');
Route::get('/addpayment',[LabourAccountController::class,'addpayment'])->name('labouraccount.addpayment');
Route::post('/addlabourcashpayment',[LabourAccountController::class,'addlabourcashpayment'])->name('addlabourcashpayment');
//Roles Module
Route::get('rolesindex',[RoleController::class,'index'])->name('roles.index');
Route::post('rolesstore',[RoleController::class,'store'])->name('roles.store');
Route::get('fetchroleslist',[RoleController::class,'fetchroleslist'])->name('roles.fetchroleslist');
Route::get('rolesedit',[RoleController::class,'edit'])->name('roles.edit');
Route::post('rolesupdate',[RoleController::class,'update'])->name('roles.update');
Route::get('rolesdelete',[RoleController::class,'delete'])->name('roles.delete');
//Access Control
Route::get('indexaccesscontrol',[AccessControlController::class,'index'])->name('accesscontrols.index');
Route::post('storemoduleaccess',[AccessControlController::class,'storemoduleaccess'])->name('accesscontrols.storemoduleaccess');
Route::get('fetchaccesscontrollist',[AccessControlController::class,'fetchaccesscontrollist'])->name('accesscontrols.fetchaccesscontrollist');
Route::get('editschoolaccess',[AccessControlController::class,'editschoolaccess'])->name('accesscontrols.editschoolaccess');
Route::post('updateaccesscontrol',[AccessControlController::class,'updateaccesscontrol'])->name('accesscontrols.updateaccesscontrol');
// university 
Route::get('university',[UniversityController::class,'index'])->name('universities.index');
Route::post('addUniversity',[UniversityController::class,'addUniversity'])->name('addUniversity');
Route::post('universitydelete',[UniversityController::class,'universitydelete'])->name('universitydelete');
Route::get('showuni/{id}',[UniversityController::class,'show'])->name('universities.show');
Route::get('universityshow',[UniversityController::class,'universityshow'])->name('showuniversity');
Route::get('list',[UniversityController::class,'list'])->name('universities.list');
Route::get('fetchalluniversities',[UniversityController::class,'fetchalluniversities'])->name('fetchalluniversities');
Route::get('edituni/{id}',[UniversityController::class,'edit'])->name('universities.edit');
Route::get('universityedit',[UniversityController::class,'universityedit'])->name('universityedit');
Route::post('updateuniversity',[UniversityController::class,'updateuniversity'])->name('updateuniversity');
// country
Route::get('country',[CountryController::class,'index'])->name('countries.index');
Route::post('addcountry',[CountryController::class,'addcountry'])->name('addcountry');
Route::get('countrylist',[CountryController::class,'countrylist'])->name('countries.countrylist');
Route::get('fetchallcountries',[CountryController::class,'fetchallcountries'])->name('fetchallcountries');
Route::get('editcountry/{id}',[CountryController::class,'edit'])->name('countries.edit');
Route::get('countryedit',[CountryController::class,'countryedit'])->name('countryedit');
Route::post('updatecountry',[CountryController::class,'updatecountry'])->name('updatecountry');
Route::post('countrydelete',[CountryController::class,'countrydelete'])->name('countrydelete');
// state
Route::get('state',[StateController::class,'index'])->name('states.index');
Route::post('addstate',[StateController::class,'addstate'])->name('addstate');
Route::get('statelist',[StateController::class,'statelist'])->name('states.statelist');
Route::get('fetchallstates',[StateController::class,'fetchallstates'])->name('fetchallstates');
Route::get('statesedit/{id}',[StateController::class,'edit'])->name('states.edit');
Route::post('statedelete',[StateController::class,'statedelete'])->name('statedelete');
Route::post('updatestate',[StateController::class,'updatestate'])->name('updatestate');
// cities
Route::get('cities',[CityController::class,'index'])->name('cities.index');
Route::get('citieslist',[CityController::class,'citieslist'])->name('cities.citieslist');
Route::post('addcity',[CityController::class,'addcity'])->name('addcity');
Route::get('fetchcities',[CityController::class,'fetchcities'])->name('fetchcities');
Route::post('citydelete',[CityController::class,'citydelete'])->name('citydelete');
Route::get('cityedit/{id}',[CityController::class,'edit'])->name('cities.edit');
Route::get('/get-states/{countryId}',[CityController::class,'getStates'])->name('getstates');
Route::post('updatecity',[CityController::class,'updatecity'])->name('updatecity');
Route::post('fetchstates',[CityController::class,'fetchstates'])->name('fetchstates');
// towns
Route::get('towns',[TownController::class,'index'])->name('towns.index');
Route::get('townlist',[TownController::class,'townlist'])->name('townlist');
Route::get('townsedit/{id}',[TownController::class,'edit'])->name('towns.edit');
Route::post('addtown',[TownController::class,'addtown'])->name('addtown');
Route::post('fetchcitiesdd',[TownController::class,'fetchcitiesdd'])->name('fetchcitiesdd');
Route::get('fetchtowns',[TownController::class,'fetchtowns'])->name('fetchtowns');
Route::post('towndelete',[TownController::class,'towndelete'])->name('towndelete');
Route::post('updatetown',[TownController::class,'updatetown'])->name('updatetown');
// branches 
Route::get('indexbranch',[BranchController::class,'index'])->name('branches.index');
Route::get('branchadd',[BranchController::class,'add'])->name('branches.add');
Route::post('addbranch',[BranchController::class,'addbranches'])->name('addbranches');
Route::get('editbranch/{id}',[BranchController::class,'edit'])->name('branches.edit');
Route::post('fetchtowndd',[BranchController::class,'fetchtowndd'])->name('fetchtowndd');
Route::get('fetchbranches',[BranchController::class,'fetchbranches'])->name('fetchbranches');
Route::post('branchdelete',[BranchController::class,'branchdelete'])->name('branchdelete');
Route::post('updatebranch',[BranchController::class,'updatebranch'])->name('updatebranch');
//designation module
Route::get('indexdesignations',[DesignationController::class,'index'])->name('indexdesignations');
Route::post('adddesignation',[DesignationController::class,'adddesignation'])->name('adddesignation');
Route::get('fetchdesignations',[DesignationController::class,'fetchdesignations'])->name('fetchdesignations');
Route::get('editdesignation',[DesignationController::class,'editdesignation'])->name('editdesignation');
Route::post('updatedesignation',[DesignationController::class,'updatedesignation'])->name('updatedesignation');
Route::get('deletedesignation',[DesignationController::class,'deletedesignation'])->name('deletedesignation');
// degree levels 
Route::get('indexlevels',[DegreeLevelController::class,'index'])->name('levels.index');
Route::post('adddegreelevel',[DegreeLevelController::class,'adddegreelevel'])->name('adddegreelevel');
Route::get('fetchdegreelevels',[DegreeLevelController::class,'fetchdegreelevels'])->name('fetchdegreelevels');
Route::get('editdegreelevel',[DegreeLevelController::class,'editdegreelevel'])->name('editdegreelevel');
Route::post('updatedegreelevel',[DegreeLevelController::class,'updatedegreelevel'])->name('updatedegreelevel');
Route::get('deletedegreelevel',[DegreeLevelController::class,'deletedegreelevel'])->name('deletedegreelevel');

// marital status
Route::get('indexmarital',[MaritalController::class,'index'])->name('maritals.index');
Route::post('addmaritalstatus',[MaritalController::class,'addmaritalstatus'])->name('addmaritalstatus');
Route::get('fetchmaritalstatuss',[MaritalController::class,'fetchmaritalstatuss'])->name('fetchmaritalstatuss');
Route::get('editmaritalstatus',[MaritalController::class,'editmaritalstatus'])->name('editmaritalstatus');
Route::post('updatemaritalstatus',[MaritalController::class,'updatemaritalstatus'])->name('updatemaritalstatus');
Route::get('deletemaritalstatus',[MaritalController::class,'deletemaritalstatus'])->name('deletemaritalstatus');
// supervising officer 
Route::get('indexsup',[SupervisorController::class,'index'])->name('supervisiors.index');
Route::get('editsupervisior/{id}',[SupervisorController::class,'editsupervisior'])->name('supervisors.edit');
Route::get('addsup',[SupervisorController::class,'addsup'])->name('supervisors.add');
Route::get('showsup/{id}',[SupervisorController::class,'showsup'])->name('supervisors.show');
Route::post('addsupervisors',[SupervisorController::class,'addsupervisors'])->name('addsupervisors');
Route::get('fetchsupervisor',[SupervisorController::class,'fetchsupervisor'])->name('fetchsupervisor');
Route::post('supervisordelete',[SupervisorController::class,'supervisordelete'])->name('supervisordelete');
Route::post('updatesupervisor',[SupervisorController::class,'updatesupervisor'])->name('updatesupervisor');
// student form
Route::get('indexstudent',[StudentController::class,'index'])->name('students.index');
Route::get('applicationstudent',[StudentController::class,'application'])->name('students.application');
Route::get('processlist',[StudentController::class,'processlist'])->name('students.processlist');
Route::get('processstudent/{id}',[StudentController::class,'process'])->name('students.process');
Route::get('addpage',[StudentController::class,'addpage'])->name('students.add');
Route::get('generateformno',[StudentController::class,'generateformno'])->name('generateformno');
Route::post('storecand',[StudentController::class,'storecand'])->name('storecand');
Route::get('fetchallcandidates',[StudentController::class,'fetchallcandidates'])->name('fetchallcandidates');
Route::get('fetchallapplications',[StudentController::class,'fetchallapplications'])->name('fetchallapplications');
Route::get('candedit/{id}',[StudentController::class,'candedit'])->name('students.edit');
Route::get('candshow/{id}',[StudentController::class,'candshow'])->name('students.show');
Route::post('updatecand',[StudentController::class,'updatecand'])->name('updatecand');
Route::get('canddelete',[StudentController::class,'canddelete'])->name('canddelete');
Route::get('recomresult',[StudentController::class,'recomresult'])->name('recomresult');
Route::get('viewprocess/{id}/{course_id}', [StudentController::class, 'viewprocess'])->name('students.viewprocess');
Route::post('processstudent/{id}', [StudentController::class, 'storeprocess'])->name('students.storeprocess');
Route::get('fetchallapplicationsprocessed', [StudentController::class, 'fetchallapplicationsprocessed'])->name('fetchallapplicationsprocessed');

// scholarship
Route::get('schlrlist',[ScholarshipController::class,'index'])->name('scholarships.index');
Route::post('addscholarship',[ScholarshipController::class,'addscholarship'])->name('addscholarship');
Route::post('scholarshipdelete',[ScholarshipController::class,'scholarshipdelete'])->name('scholarshipdelete');
Route::get('addschlr',[ScholarshipController::class,'add'])->name('scholarships.add');
Route::get('fetchallscholarships',[ScholarshipController::class,'fetchallscholarships'])->name('fetchallscholarships');
Route::get('editschlr/{id}',[ScholarshipController::class,'edit'])->name('scholarships.edit');
Route::post('updatescholarship',[ScholarshipController::class,'updatescholarship'])->name('updatescholarship');

Route::get('degreelist',[DegreeController::class,'index'])->name('degrees.index');
Route::post('adddegree',[DegreeController::class,'adddegree'])->name('adddegree');
Route::post('degreedelete',[DegreeController::class,'degreedelete'])->name('degreedelete');
Route::get('adddeg',[DegreeController::class,'add'])->name('degrees.add');
Route::get('fetchalldegrees',[DegreeController::class,'fetchalldegrees'])->name('fetchalldegrees');
Route::get('editdeg/{id}',[DegreeController::class,'edit'])->name('degrees.edit');
Route::post('updatedegree',[DegreeController::class,'updatedegree'])->name('updatedegree');
Route::post('fetchdegreenames',[DegreeController::class,'fetchdegreenames'])->name('fetchdegreenames');
Route::post('fetchdegreenamesapply',[DegreeController::class,'fetchdegreenamesapply'])->name('fetchdegreenamesapply');
Route::post('fetchdegreelevelnames',[DegreeController::class,'fetchdegreelevelnames'])->name('fetchdegreelevelnames');
Route::post('fetchdegreetypes',[MatchController::class,'fetchdegreetypes'])->name('fetchdegreetypes');
// courses
Route::get('courselist',[UniversityCourseController::class,'index'])->name('courses.index');
Route::post('addcourse',[UniversityCourseController::class,'addcourse'])->name('addcourse');
Route::post('coursedelete',[UniversityCourseController::class,'coursedelete'])->name('coursedelete');
Route::get('addcourses',[UniversityCourseController::class,'add'])->name('courses.add');
Route::get('fetchallcourses',[UniversityCourseController::class,'fetchallcourses'])->name('fetchallcourses');
Route::get('editcrs/{id}',[UniversityCourseController::class,'edit'])->name('courses.edit');
Route::post('updatecourse',[UniversityCourseController::class,'updatecourse'])->name('updatecourse');
Route::post('fetchuniversities',[UniFeaturesController::class,'fetchuniversities'])->name('fetchuniversities');
Route::post('fetchuniversitiesmultiselected',[UniFeaturesController::class,'fetchuniversitiesmultiselected'])->name('fetchuniversitiesmultiselected');
Route::post('fetchschloarships',[UniFeaturesController::class,'fetchschloarships'])->name('fetchschloarships');
Route::get('showcrs',[UniversityCourseController::class,'show'])->name('courses.show');
// uni features 
Route::get('unifeaturesadd',[UniFeaturesController::class,'addfeatures'])->name('unifeatures.add');
Route::get('unifeatureslist',[UniFeaturesController::class,'index'])->name('unifeatures.index');
Route::post('storefeatures',[UniFeaturesController::class,'storefeatures'])->name('storefeatures');
Route::get('fetchallfeatures',[UniFeaturesController::class,'fetchallfeatures'])->name('fetchallfeatures');
Route::get('featuresdelete',[UniFeaturesController::class,'featuresdelete'])->name('featuresdelete');
Route::get('featuresshow/{id}',[UniFeaturesController::class,'featuresshow'])->name('unifeatures.show');
Route::get('featuresedit/{id}',[UniFeaturesController::class,'featuresedit'])->name('unifeatures.edit');
Route::post('updatefeatures',[UniFeaturesController::class,'updatefeatures'])->name('updatefeatures');
Route::get('generateformnofeatures',[UniFeaturesController::class,'generateformnofeatures'])->name('generateformnofeatures');
Route::get('fetchallfeaturesdashboard',[UniFeaturesController::class,'fetchallfeaturesdashboard'])->name('fetchallfeaturesdashboard');
Route::get('/get-campuses/{institute_id}', [UniFeaturesController::class, 'getCampuses'])->name('getCampuses');



/*  match data  */
Route::get('matchindex',[MatchController::class,'matchindex'])->name('matches.index');
/* dynamic dd */
Route::post('fetchdegrees',[MatchController::class,'fetchdegrees'])->name('fetchdegrees');
Route::post('fetchpercentage',[MatchController::class,'fetchpercentage'])->name('fetchpercentage');
Route::post('fetchgaps',[MatchController::class,'fetchgaps'])->name('fetchgaps');
Route::post('fetchdeggap',[MatchController::class,'fetchdeggap'])->name('fetchdeggap');
Route::post('fetchlangs',[MatchController::class,'fetchlangs'])->name('fetchlangs');
Route::post('fetchcandcountry',[MatchController::class,'fetchcandcountry'])->name('fetchcandcountry');
Route::post('fetchdegreeapplyname',[MatchController::class,'fetchdegreeapplyname'])->name('fetchdegreeapplyname');
Route::post('fetchdegreeapplylevel',[MatchController::class,'fetchdegreeapplylevel'])->name('fetchdegreeapplylevel');
Route::post('fetchallfeatureslist',[MatchController::class,'fetchallfeatureslist'])->name('fetchallfeatureslist');
Route::post('fetchcandage',[MatchController::class,'fetchcandage'])->name('fetchcandage');
Route::post('fetchfeedeposit',[MatchController::class,'fetchfeedeposit'])->name('fetchfeedeposit');
Route::post('fetchdependents',[MatchController::class,'fetchdependents'])->name('fetchdependents');
Route::post('fetchcandidateTests',[MatchController::class,'fetchcandidateTests'])->name('fetchcandidateTests');
Route::get('/fetch-student-data/{id}', [MatchController::class, 'fetchStudentData'])->name('matches.fetchStudentData');




//dynamic dropdown
Route::post('fetchcoursedd',[UniFeaturesController::class,'fetchcoursedd'])->name('fetchcoursedd');
Route::post('fetchcourseddstudent',[UniFeaturesController::class,'fetchcourseddstudent'])->name('fetchcourseddstudent');
Route::post('fetchscholarshipdd',[UniFeaturesController::class,'fetchscholarshipdd'])->name('fetchscholarshipdd');
Route::post('fetchdegreescourse',[UniFeaturesController::class,'fetchdegreescourse'])->name('fetchdegreescourse');

Route::post('fetchcourseddstudentselected',[StudentController::class,'fetchcourseddstudentselected'])->name('fetchcourseddstudentselected');

Route::get('bankprofileindex',[BankAccoutnProfileController::class,'index'])->name('bankprofile.index');
Route::get('bank_profile_register',[BankAccoutnProfileController::class,'bank_profile_register'])->name('bank_profile_register');
Route::post('bankprofilestore',[BankAccoutnProfileController::class,'store'])->name('bankprofile.store');
Route::get('fetchbankprofile',[BankAccoutnProfileController::class,'fetchbankprofile'])->name('fetchbankprofile');
Route::get('showbankprofile',[BankAccoutnProfileController::class,'show'])->name('bankprofile.show');
Route::get('editbankprofile',[BankAccoutnProfileController::class,'edit'])->name('bankprofile.edit');
Route::post('updatebankprofile',[BankAccoutnProfileController::class,'update'])->name('bankprofile.update');
Route::post('bankprofiledelete',[BankAccoutnProfileController::class,'delete'])->name('bankprofile.delete');
Route::post('/bank_de_active',[BankAccoutnProfileController::class,'bank_de_active'])->name('bank_de_active');
Route::post('/bank_active',[BankAccoutnProfileController::class,'bank_active'])->name('bank_active');
Route::get('bankaccountprofilereport',[BankAccoutnProfileController::class,'bankaccountprofilereport'])->name('bankaccountprofilereport');
Route::get('fetchbankaccountprofilereport',[BankAccoutnProfileController::class,'fetchbankaccountprofilereport'])->name('fetchbankaccountprofilereport');
Route::get('downloadBankaccountprifilePDF',[BankAccoutnProfileController::class,'downloadBankaccountprifilePDF'])->name('downloadBankaccountprifilePDF');
//banks module
Route::get('/bank',[BankController::class,'index'])->name('bank.index');
Route::post('/uniqueBank',[BankController::class,'uniquebank'])->name('uniqueBank');
Route::post('/addBank',[BankController::class,'addBank'])->name('addBank');
Route::get('/fetchBanks',[BankController::class,'fetchBanks'])->name('fetchBanks');
Route::get('/editBank',[BankController::class,'editBank'])->name('editBank');
Route::post('/updateBank',[BankController::class,'updateBank'])->name('updateBank');
Route::post('/Bankdelete',[BankController::class,'Bankdelete'])->name('Bankdelete');
Route::get('/bank_registration_generator',[BankController::class,'registration_generator'])->name('bank_registration_generator');
//cash adjustment
Route::get('cashadjustment',[CashAdjustmentController::class,'cashadjustment'])->name('cashadjustment');
Route::post('storecashadjustment',[CashAdjustmentController::class,'storecashadjustment'])->name('storecashadjustment');
Route::get('cashadjustmentinvoice',[CashAdjustmentController::class,'cashadjustmentinvoice'])->name('cashadjustmentinvoice');
Route::get('fetchcashadjustmentlist',[CashAdjustmentController::class,'fetchcashadjustmentlist'])->name('fetchcashadjustmentlist');
// Cash profile  
Route::get('cashprofielindex',[CashAccountProfileController::class,'index'])->name('cashprofielindex');
Route::get('cashacc',[CashAccountProfileController::class,'cashacc'])->name('cashprofile.cashacc');
Route::get('cash_profile_register',[CashAccountProfileController::class,'cash_profile_register'])->name('cash_profile_register');
Route::post('cashprofielstore',[CashAccountProfileController::class,'store'])->name('cashprofiel.store');
Route::get('fetchcashprofile',[CashAccountProfileController::class,'fetchcashprofile'])->name('fetchcashprofile');
Route::get('fetchcashprofilelist',[CashAccountProfileController::class,'fetchcashprofilelist'])->name('fetchcashprofilelist');
Route::get('cashprofileshow',[CashAccountProfileController::class,'show'])->name('cashprofile.show');
Route::get('cashprofileedit',[CashAccountProfileController::class,'edit'])->name('cashprofile.edit');
Route::post('cashprofileupdate',[CashAccountProfileController::class,'update'])->name('cashprofile.update');
Route::post('cashprofiledelete',[CashAccountProfileController::class,'delete'])->name('cashprofile.delete');
Route::post('/cash_de_active',[CashAccountProfileController::class,'cash_de_active'])->name('cash_de_active');
Route::post('/cash_active',[CashAccountProfileController::class,'cash_active'])->name('cash_active');
Route::get('cashaccountprofilereport',[CashAccountProfileController::class,'cashaccountprofilereport'])->name('cashaccountprofilereport');
Route::get('fetchcashaccountprofilereport',[CashAccountProfileController::class,'fetchcashaccountprofilereport'])->name('fetchcashaccountprofilereport');
Route::get('downloadCashaccountprifilePDF',[CashAccountProfileController::class,'downloadCashaccountprifilePDF'])->name('downloadCashaccountprifilePDF');
// bank accoutn profile
Route::get('bankacc',[BankController::class,'bankacc'])->name('bank.bankacc');
Route::get('fetchbankacclist',[BankController::class,'fetchbankacclist'])->name('fetchbankacclist');
//Expenditures Modules
/* Route::get('expendituresindex',[ExpenditureController::class,'index'])->name('expenditures.index');
Route::get('expenseacc',[ExpenditureController::class,'expenseacc'])->name('expenditures.expenseacc');
Route::post('expendituresstore',[ExpenditureController::class,'store'])->name('expenditures.store');
Route::get('expendituresstore',[ExpenditureController::class,'fetchexpenditures'])->name('expenditures.fetchexpenditures');
Route::get('fetchexpenditureslist',[ExpenditureController::class,'fetchexpenditureslist'])->name('expenditures.fetchexpenditureslist');
Route::get('expendituresshow',[ExpenditureController::class,'show'])->name('expenditures.show');
Route::get('expendituresedit',[ExpenditureController::class,'edit'])->name('expenditures.edit');
Route::post('expendituresupdate',[ExpenditureController::class,'update'])->name('expenditures.update');
Route::get('expendituresdelete',[ExpenditureController::class,'delete'])->name('expenditures.delete');
Route::get('expendituerregister',[ExpenditureController::class,'expendituerregister'])->name('expendituerregister');
Route::post('/exp_de_active',[ExpenditureController::class,'exp_de_active'])->name('exp_de_active');
Route::post('/exp_active',[ExpenditureController::class,'exp_active'])->name('exp_active');
Route::get('expenseaccountprofilereport',[ExpenditureController::class,'expenseaccountprofilereport'])->name('expenseaccountprofilereport');
Route::get('fetchexpenseaccountprofilereport',[ExpenditureController::class,'fetchexpenseaccountprofilereport'])->name('fetchexpenseaccountprofilereport');
Route::get('downloadExpenseaccountPDF',[ExpenditureController::class,'downloadExpenseaccountPDF'])->name('downloadExpenseaccountPDF'); */

//journal Voucher
Route::get('journalindex',[JournalVoucherController::class,'index'])->name('journals.index');
Route::get('transferpayment',[JournalVoucherController::class,'transferpayment'])->name('journals.transferpayment');
Route::post('fetchdebiterdata',[JournalVoucherController::class,'fetchdebiterdata']);
Route::post('fetchcrediterdata',[JournalVoucherController::class,'fetchcrediterdata']);
Route::post('journalstore',[JournalVoucherController::class,'store'])->name('journals.store');
Route::get('transactionno',[JournalVoucherController::class,'transactionno'])->name('transactionno');
Route::get('fetchjournalvouchlist',[JournalVoucherController::class,'fetchjournalvouchlist'])->name('fetchjournalvouchlist');
Route::get('journalreport',[JournalVoucherController::class,'journalreport'])->name('reports.journalreport');
Route::get('fetchjournalreport',[JournalVoucherController::class,'fetchjournalreport'])->name('reports.fetchjournalreport');
Route::get('showjournalvoucher',[JournalVoucherController::class,'show'])->name('journals.show');
Route::post('fetchdebitaccounterdata',[JournalVoucherController::class,'fetchdebitaccounterdata'])->name('journals.fetchdebitaccounterdata');
Route::post('fetchcreditaccounterdata',[JournalVoucherController::class,'fetchcreditaccounterdata'])->name('journals.fetchcreditaccounterdata');
Route::get('cashreceived',[JournalVoucherController::class,'cashreceived'])->name('journals.cashreceived');
Route::get('fetchcashreceivedlist',[JournalVoucherController::class,'fetchcashreceivedlist'])->name('journals.fetchcashreceivedlist');
Route::get('cashpaid',[JournalVoucherController::class,'cashpaid'])->name('journals.cashpaid');
Route::get('fetchcashpaidlist',[JournalVoucherController::class,'fetchcashpaidlist'])->name('journals.fetchcashpaidlist');
Route::get('journalvoucher',[JournalVoucherController::class,'journalvoucher'])->name('journals.journalvoucher');
Route::get('jvdebitreport',[JournalVoucherController::class,'jvdebitreport'])->name('journals.jvdebitreport');
Route::get('fetchjvdebitreport',[JournalVoucherController::class,'fetchjvdebitreport'])->name('journals.fetchjvdebitreport');
Route::get('jvcreditreport',[JournalVoucherController::class,'jvcreditreport'])->name('journals.jvcreditreport');
Route::get('fetchjvcreditreport',[JournalVoucherController::class,'fetchjvcreditreport'])->name('journals.fetchjvcreditreport');
Route::get('cashreport',[JournalVoucherController::class,'cashreport'])->name('journals.cashreport');
Route::get('fetchcashreport',[JournalVoucherController::class,'fetchcashreport'])->name('journals.fetchcashreport');
Route::get('cashdebitreport',[JournalVoucherController::class,'cashdebitreport'])->name('journals.cashdebitreport');
Route::get('fetchcashdebitreport',[JournalVoucherController::class,'fetchcashdebitreport'])->name('journals.fetchcashdebitreport');
Route::get('cashcreditreport',[JournalVoucherController::class,'cashcreditreport'])->name('journals.cashcreditreport');
Route::get('fetchcashcreditreport',[JournalVoucherController::class,'fetchcashcreditreport'])->name('journals.fetchcashcreditreport');
Route::post('fethcdailycashdata',[JournalVoucherController::class,'fethcdailycashdata'])->name('journals.fethcdailycashdata');
Route::post('fethcdailycashdatafordebit',[JournalVoucherController::class,'fethcdailycashdatafordebit'])->name('journals.fethcdailycashdatafordebit');
//JV Approval Work
Route::get('jvapprovaldetail',[JournalVoucherController::class,'jvapprovaldetail'])->name('journals.jvapprovaldetail');
Route::post('jvapproved',[JournalVoucherController::class,'jvapproved'])->name('journals.jvapproved');
Route::get('editjv/{id}', [JournalVoucherController::class, 'editjv'])->name('editjv');
Route::post('updatejv', [JournalVoucherController::class, 'updatejv'])->name('updatejv');
Route::get('approvedpaymentlist', [JournalVoucherController::class, 'approvedpaymentlist'])->name('approvedpaymentlist');
Route::get('fetchapprovedpaymentlist', [JournalVoucherController::class, 'fetchapprovedpaymentlist'])->name('fetchapprovedpaymentlist');
Route::get('showapprovedpayment', [JournalVoucherController::class, 'showapprovedpayment'])->name('showapprovedpayment');
Route::post('fetchbrancheusers', [JournalVoucherController::class, 'fetchbrancheusers'])->name('fetchbrancheusers');
Route::get('showprepostjvinvoice', [JournalVoucherController::class, 'showprepostjvinvoice'])->name('showprepostjvinvoice');
Route::get('showpostjvinvoice', [JournalVoucherController::class, 'showpostjvinvoice'])->name('showpostjvinvoice');
Route::get('addjvexpense', [JournalVoucherController::class, 'addjvexpense'])->name('addjvexpense');
Route::post('fetchbranchexpenseusers', [JournalVoucherController::class, 'fetchbranchexpenseusers'])->name('fetchbranchexpenseusers');
Route::post('fetchbranchpettyexpenseusers', [JournalVoucherController::class, 'fetchbranchpettyexpenseusers'])->name('fetchbranchpettyexpenseusers');
Route::post('fetchdailycashaccountbalancebranchwise', [JournalVoucherController::class, 'fetchdailycashaccountbalancebranchwise'])->name('fetchdailycashaccountbalancebranchwise');
Route::post('jvexpenseaddtocart', [JournalVoucherController::class, 'jvexpenseaddtocart'])->name('jvexpenseaddtocart');
Route::get('loadjvexpensecart', [JournalVoucherController::class, 'loadjvexpensecart'])->name('loadjvexpensecart');
Route::post('jvexpensedeletefromcart', [JournalVoucherController::class, 'jvexpensedeletefromcart'])->name('jvexpensedeletefromcart');
Route::post('jvexpensecheckout', [JournalVoucherController::class, 'jvexpensecheckout'])->name('jvexpensecheckout');
Route::get('jvexepnseemptycart', [JournalVoucherController::class, 'jvexepnseemptycart'])->name('jvexepnseemptycart');
Route::get('editjvexpense/{id}', [JournalVoucherController::class, 'editjvexpense'])->name('editjvexpense');
Route::get('editloadjvexpensecart', [JournalVoucherController::class, 'editloadjvexpensecart'])->name('editloadjvexpensecart');
Route::post('editjvexpenseaddtocart', [JournalVoucherController::class, 'editjvexpenseaddtocart'])->name('editjvexpenseaddtocart');
Route::post('editjvexpensedoubleclick', [JournalVoucherController::class, 'editjvexpensedoubleclick'])->name('editjvexpensedoubleclick');
Route::post('editjvexpenseupdateTempStatus', [JournalVoucherController::class, 'editjvexpenseupdateTempStatus'])->name('editjvexpenseupdateTempStatus');
Route::post('editjvexpensecheckout', [JournalVoucherController::class, 'editjvexpensecheckout'])->name('editjvexpensecheckout');
Route::get('canceljournalvoucherinvoicedata', [JournalVoucherController::class, 'canceljournalvoucherinvoicedata'])->name('canceljournalvoucherinvoicedata');
Route::post('storecanceljournalvoucherinvoice', [JournalVoucherController::class, 'storecanceljournalvoucherinvoice'])->name('storecanceljournalvoucherinvoice');
Route::get('cancelledjvinvoices', [JournalVoucherController::class, 'cancelledjvinvoices'])->name('cancelledjvinvoices');
Route::get('fetchcancelledjvinvoiceslist', [JournalVoucherController::class, 'fetchcancelledjvinvoiceslist'])->name('fetchcancelledjvinvoiceslist');
Route::get('showcanceljvinvoicereason', [JournalVoucherController::class, 'showcanceljvinvoicereason'])->name('showcanceljvinvoicereason');
Route::get('dailycashpayments', [JournalVoucherController::class, 'dailycashpayments'])->name('dailycashpayments');
Route::post('storecashreceivedpayment', [JournalVoucherController::class, 'storecashreceivedpayment'])->name('storecashreceivedpayment');
Route::post('storecashpaidpayment', [JournalVoucherController::class, 'storecashpaidpayment'])->name('storecashpaidpayment');
Route::post('jvexpensedirectapproved', [JournalVoucherController::class, 'jvexpensedirectapproved'])->name('jvexpensedirectapproved');
Route::get('editdeletejvexpensecart', [JournalVoucherController::class, 'editdeletejvexpensecart'])->name('editdeletejvexpensecart');
Route::post('storejvpayment', [JournalVoucherController::class, 'storejvpayment'])->name('storejvpayment');
Route::get('bankreceived', [JournalVoucherController::class, 'bankreceived'])->name('bankreceived');
Route::post('fetchbrancheusersbankaccounts', [JournalVoucherController::class, 'fetchbrancheusersbankaccounts'])->name('fetchbrancheusersbankaccounts');
Route::post('fetchbranchcashusers', [JournalVoucherController::class, 'fetchbranchcashusers'])->name('fetchbranchcashusers');
Route::get('bankpaid', [JournalVoucherController::class, 'bankpaid'])->name('bankpaid');
Route::post('storebankreceivedpayment', [JournalVoucherController::class, 'storebankreceivedpayment'])->name('storebankreceivedpayment');
Route::post('storebankpaidpayment', [JournalVoucherController::class, 'storebankpaidpayment'])->name('storebankpaidpayment');
Route::get('jvadjustment', [JournalVoucherController::class, 'jvadjustment'])->name('jvadjustment');

//Expenditures Modules
Route::get('expendituresindex',[ExpenditureController::class,'index'])->name('expenditures.index');
Route::get('expenseacc',[ExpenditureController::class,'expenseacc'])->name('expenditures.expenseacc');
Route::post('expendituresstore',[ExpenditureController::class,'store'])->name('expenditures.store');
Route::get('fetchexpenditures',[ExpenditureController::class,'fetchexpenditures'])->name('expenditures.fetchexpenditures');
Route::get('fetchexpenditureslist',[ExpenditureController::class,'fetchexpenditureslist'])->name('expenditures.fetchexpenditureslist');
Route::get('expendituresshow',[ExpenditureController::class,'show'])->name('expenditures.show');
Route::get('expendituresedit',[ExpenditureController::class,'edit'])->name('expenditures.edit');
Route::post('expendituresupdate',[ExpenditureController::class,'update'])->name('expenditures.update');
Route::get('expendituresdelete',[ExpenditureController::class,'delete'])->name('expenditures.delete');
Route::get('expendituerregister',[ExpenditureController::class,'expendituerregister'])->name('expendituerregister');
Route::post('/exp_de_active',[ExpenditureController::class,'exp_de_active'])->name('exp_de_active');
Route::post('/exp_active',[ExpenditureController::class,'exp_active'])->name('exp_active');
Route::get('expenseaccountprofilereport',[ExpenditureController::class,'expenseaccountprofilereport'])->name('expenseaccountprofilereport');
Route::get('fetchexpenseaccountprofilereport',[ExpenditureController::class,'fetchexpenseaccountprofilereport'])->name('fetchexpenseaccountprofilereport');
Route::get('downloadExpenseaccountPDF',[ExpenditureController::class,'downloadExpenseaccountPDF'])->name('downloadExpenseaccountPDF');

// Cash profile  
Route::get('cashprofielindex',[CashAccountProfileController::class,'index'])->name('cashprofielindex');
Route::get('cashacc',[CashAccountProfileController::class,'cashacc'])->name('cashprofile.cashacc');
Route::get('cash_profile_register',[CashAccountProfileController::class,'cash_profile_register'])->name('cash_profile_register');
Route::post('cashprofielstore',[CashAccountProfileController::class,'store'])->name('cashprofiel.store');
Route::get('fetchcashprofile',[CashAccountProfileController::class,'fetchcashprofile'])->name('fetchcashprofile');
Route::get('fetchcashprofilelist',[CashAccountProfileController::class,'fetchcashprofilelist'])->name('fetchcashprofilelist');
Route::get('cashprofileshow',[CashAccountProfileController::class,'show'])->name('cashprofile.show');
Route::get('cashprofileedit',[CashAccountProfileController::class,'edit'])->name('cashprofile.edit');
Route::post('cashprofileupdate',[CashAccountProfileController::class,'update'])->name('cashprofile.update');
Route::post('cashprofiledelete',[CashAccountProfileController::class,'delete'])->name('cashprofile.delete');
Route::post('/cash_de_active',[CashAccountProfileController::class,'cash_de_active'])->name('cash_de_active');
Route::post('/cash_active',[CashAccountProfileController::class,'cash_active'])->name('cash_active');
Route::get('cashaccountprofilereport',[CashAccountProfileController::class,'cashaccountprofilereport'])->name('cashaccountprofilereport');
Route::get('fetchcashaccountprofilereport',[CashAccountProfileController::class,'fetchcashaccountprofilereport'])->name('fetchcashaccountprofilereport');
Route::get('downloadCashaccountprifilePDF',[CashAccountProfileController::class,'downloadCashaccountprifilePDF'])->name('downloadCashaccountprifilePDF');
// bank accoutn profile
Route::get('/fetchemployeeattendancelist',[EmployeeAttendanceController::class,'fetchemployeeattendancelist'])->name('fetchemployeeattendancelist');
Route::post('/empattendancedelete',[EmployeeAttendanceController::class,'empattendancedelete'])->name('empattendancedelete');
Route::post('/empcompleteattendance',[EmployeeAttendanceController::class,'empcompleteattendance'])->name('empcompleteattendance');

/* intake */
Route::get('/intake',[IntakeController::class,'index'])->name('intakes.index');
Route::post('/addintake',[IntakeController::class,'addintake'])->name('addintake');
Route::get('/fetchintakes',[IntakeController::class,'fetchintakes'])->name('fetchintakes');
Route::post('/intakedelete',[IntakeController::class,'intakedelete'])->name('intakedelete');
Route::post('/updateintake',[IntakeController::class,'updateintake'])->name('updateintake');
Route::get('/editintake',[IntakeController::class,'editintake'])->name('editintake');




});



