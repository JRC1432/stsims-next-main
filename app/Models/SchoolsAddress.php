<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolsAddress extends Model
{
    //

    protected $table = 'school_addresses';

     protected $fillable = [
        'address',
        'barangay_code',
        'municipality_code',
        'province_code',
        'region_code',
        'campus_id',
    ];
}
