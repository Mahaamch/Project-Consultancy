<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblLabour extends Model
{
    use HasFactory;
    protected $fillable=[
        'labour_name',
        'address',
        'contact',
        'email',
        'cnic',
        'contact_person_one',
        'contact_person_two',
        'sec_contact',
        'third_contact',
        'labour_image',
        
    ];
}
