<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblUniversity extends Model
{
    use HasFactory;
    protected $fillable=[
        'uni_con_id',
        'uni_state_id',
        'uni_city_id',
        'uni_town_id',
        'uni_name',
        'uni_address',
        'uni_rej_points',
        'uni_main_camp',
        'uni_branch_camp',
        'uni_rank',
        'uni_agent_portal',
        'uni_def_process',
        'uni_pg_deg',
        'uni_comp_exp',
        'uni_jan_courses',
        'uni_intake',
        'uni_status',
        
    ];

}
