<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblJournalVoucher extends Model
{
    use HasFactory;
    protected $fillable = ['debiter', 'crediter'];

}
