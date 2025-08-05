<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradingDetail extends Model
{
    use HasFactory;
    protected $table="trading_details";
    protected $fillable=[
        'id',
        'prod_id',
        'invoice_no',
        'qty',
        'ref_no',
        'date',
        'cost_price',
        'sale_price',
        'sub_total',
        'status',
    ];
}
