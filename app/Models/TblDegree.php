<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblDegree extends Model
{
    use HasFactory;
    protected $fillable=[

        'deg_name',
        'deg_status',
        'deg_deglvl_id',
    ];

}
