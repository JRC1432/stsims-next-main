<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provinces extends Model
{
    //
    public $timestamps = false;
    protected $table = 'location_provinces';

     protected $fillable = [
        'code',
        'name',
        'old_name',
        'region_code',
    ];
}
