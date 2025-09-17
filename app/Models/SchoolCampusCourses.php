<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolCampusCourses extends Model
{
    protected $table = 'school_campus_courses';


    protected $fillable = [
        'type',
        'years',
        'is_active',
        'course_id',
        'campus_id',

    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];


    public function campus()
    {
        return $this->belongsTo(SchoolCampus::class, 'campus_id');
    }

    public function course()
    {
        return $this->belongsTo(Courses::class, 'course_id');
    }
}
