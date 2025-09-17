<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolCampus extends Model
{
    //
    protected $table = 'school_campuses';

    protected $fillable = [
        'campus',
        'term_id',
        'grading_id',
        'school_id',
        'agency_id',
        'is_active',
    ];



    public function school()
    {
        return $this->belongsTo(Schools::class, 'school_id', 'id');
    }
}
