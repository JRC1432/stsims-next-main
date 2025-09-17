<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campuses extends Model
{
    //
    protected $table = 'school_campus_names';
    protected $fillable = [
        'name',
    ];
}
