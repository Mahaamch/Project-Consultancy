<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblSuperVisor extends Model
{
    use HasFactory;
    protected $fillable=[
        'sup_name',
        'sup_address',
        'sup_contact',
        'sup_email',
        'sup_cnic',
        'sup_contact_person_one',
        'sup_contact_person_two',
        'sup_sec_contact',
        'sup_third_contact',
        'sup_image',
        'sup_status',
        
    ];
}
