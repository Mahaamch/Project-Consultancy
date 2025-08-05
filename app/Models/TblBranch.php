<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblBranch extends Model
{
    use HasFactory;
    protected $fillable=[
        'branch_con_id',
        'branch_state_id',
        'branch_uni_id',
        'branch_town_id',
        'branch_name',
        'branch_status',
       
        
    ];
}
