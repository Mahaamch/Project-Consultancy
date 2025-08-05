<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblTopup extends Model
{
    use HasFactory;
     protected $fillable=[
        'topup_uni_id',
        
    ];
}
