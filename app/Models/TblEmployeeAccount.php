<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblEmployeeAccount extends Model
{
    use HasFactory;
    protected $table='tbl_employee_accounts';
    protected $fillable=[
        'empac_emp_id',
        'empac_user_id',
        'empac_earning',
        'empac_withdraw_amount',
        'empac_note',
        'empac_addedby',
        'empac_balance',
    ];
}
