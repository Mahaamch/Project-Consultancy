<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblType extends Model
{
    use HasFactory;
    protected $fillable=[
        'type_name',
        'type_status',
        
    ];

}
