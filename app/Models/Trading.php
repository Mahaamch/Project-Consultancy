<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trading extends Model
{
    use HasFactory;
    protected $table="tradings";
    protected $fillable=[
        'id',
        'supplier_id',
        'invoice_no',
        'customer_id',
        'ref_no',
        'date',
        'total_cost',
        'total_sale',
        'profit/loss',
        'paid',
        'status',
    ];
}
