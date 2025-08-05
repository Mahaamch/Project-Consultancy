<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $table='customers';
    protected $fillable=[
        'cust_name',
        'address',
        'contact',
        'contact_person_one',
        'contact_person_two',
        'third_contact',
        'sec_contact',
        'cnic',
        'email',
        'cust_image',
        'fathername',
        'area_id',
        'cust_type',
        'status',
        'supp_id',
        'witness1',
        'witness2',
        'witness3',
        'type_id'
    ];
}
