<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblCity extends Model
{
    use HasFactory;
    protected $fillable=[
        'ct_con_id',
        'ct_state_id',
        'ct_name',
        'ct_status',
       
        
    ];
}
