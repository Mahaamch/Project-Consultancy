<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblEmployee extends Model
{
    use HasFactory;
    protected $table='tbl_employees';
    protected $fillable=[
        'emp_des_id',
        'emp_name',
        'emp_address',
        'emp_contact',
        'emp_fathername',
        'emp_contact_person_two',
        'emp_sec_contact',
        'emp_contact_person_one',
        'emp_third_contact',
        'emp_cnic',
        'emp_email',
        'emp_status',
        'emp_image',
        'emp_type',
    ];
}
