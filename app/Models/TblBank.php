<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblBank extends Model
{
    use HasFactory;
    protected $fillable=[
        'reg_no',
        'name',
        'short_name',
        'status',
        
    ];
}
