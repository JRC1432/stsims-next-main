<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScholarGrades extends Model
{
    //
    protected $table = 'scholar_grade';

     protected $fillable = [
        'term_id',
        'subject_code',
        'academic_type',
        'unit',
        'grade',
        'completion',
        'remarks',
        'active_flag',
    ];
}
