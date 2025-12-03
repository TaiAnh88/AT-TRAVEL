<?php

namespace App\Models\clients;

use Illuminate\Database\Eloquent\Model;

class Timeline extends Model
{
    protected $table = 'tbl_timline'; 
    protected $primaryKey = 'timeLineid'; 
    public $timestamps = false;
}
