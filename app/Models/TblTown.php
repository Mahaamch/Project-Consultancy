<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblTown extends Model
{
    use HasFactory;
    protected $fillable=[
        'town_con_id',
        'town_state_id',
        'town_city_id',
        'town_name',
        'town_status',
       
        
    ];
}
