<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempTrade extends Model
{
    use HasFactory;
    protected $table="temp_trades";
    protected $fillable=[
        'prod_id',
        'Invoice_no',
        'prod_name',
        'UPC_EAN',
        'QTY',
        'cost_price',
        'total_cost',
        'status',
    ];
}
