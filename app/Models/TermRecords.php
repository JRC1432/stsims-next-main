<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermRecords extends Model
{
    //
      protected $table = 'scholar_term_records';


       protected $fillable = [
        'spas_id',
        'term_id',
        'sy',
        'term',
        'term_type',
        'total_units',
        'gwa',
    ];
}
