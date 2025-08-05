<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblExpense extends Model
{
    use HasFactory;
    protected $table='tbl_expenses';
    protected $fillable=[
        'exp_expcat_id',
        'exp_amount',
        'exp_addedby',
        'exp_desc',
        'exp_date',
        'exp_status',
    ];
}
