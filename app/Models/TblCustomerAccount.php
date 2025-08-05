<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblCustomerAccount extends Model
{
    use HasFactory;
    protected $table="tbl_customer_accounts";
    protected $fillable=[
        'custac_total_bill_amount',
        'custac_paid_amount',
        'custac_payment_type',
        'custac_invoice_no',
        'custac_cust_id',
        'custac_payment_method',
        'custac_supp_id',
        'custac_balance',

    ];
}
