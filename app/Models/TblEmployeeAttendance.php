<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblEmployeeAttendance extends Model
{
    use HasFactory;
    protected $fillable=[
        'empatt_emp_id',
        'empatt_date',
        'empatt_clockin',
        'empatt_clockout',
        'empatt_att_status',
        'empatt_status',
    ];
}
