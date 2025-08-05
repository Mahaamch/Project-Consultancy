<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblInvoiceNo extends Model
{
    use HasFactory;
    protected $table='tbl_invoice_nos';
    protected $fillable=[
       'inv_invoice_no',
    ];
}
