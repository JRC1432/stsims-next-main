<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dropdowns extends Model
{
    //
        protected $table = 'list_dropdowns';
        public $timestamps = false;
        


        protected $fillable = [
        'name',
        'classification',
        'type',
        'color',
        'others',
        'is_active',
    ];
}
