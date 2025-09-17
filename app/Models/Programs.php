<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programs extends Model
{
    //

    protected $table = 'list_programs';

     protected $fillable = [
        'name',
        'others',
        'is_sub',
        'is_active',
        'program_id', 
        'type_id',
    ];
}
