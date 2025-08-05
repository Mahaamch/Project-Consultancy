<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblUserProfile extends Model
{
    use HasFactory;
    protected $fillable = ['usrprf_type_id', 'usrprf_role', 'usrprf_name'];
}
