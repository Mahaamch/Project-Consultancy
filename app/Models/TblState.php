<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblState extends Model
{
    use HasFactory;
    protected $fillable=[
        'st_con_id',
        'st_name',
        'st_status',
       
        
    ];
}
