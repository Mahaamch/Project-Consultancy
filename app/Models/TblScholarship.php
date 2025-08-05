<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblScholarship extends Model
{
    use HasFactory;
    protected $fillable=[
        'schlr_uni_id',
        'schlr_name',
        'schlr_type',
        'schlr_amount',
        'schlr_status',
       
        
    ];
}
