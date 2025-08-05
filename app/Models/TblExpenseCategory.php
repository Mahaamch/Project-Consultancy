<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblExpenseCategory extends Model
{
    use HasFactory;
    protected $table='tbl_expense_categories';
    protected $fillable=[
      'expcat_name',
      'expcat_status',
    ];
}
