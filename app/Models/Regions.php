<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regions extends Model
{
    //

    public $timestamps = false; 
    protected $table = 'location_regions';

    protected $fillable = [
        'code',
        'name',
        'region',
        'island',
    ];
}
