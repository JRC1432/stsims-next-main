<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barangay extends Model
{
    //
    public $timestamps = false;
    protected $table = 'location_barangay';


     protected $fillable = [
        'code',
        'name',
        'old_name',
        'district',
    ];
}
