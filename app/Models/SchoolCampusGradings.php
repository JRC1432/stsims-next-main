<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolCampusGradings extends Model
{
    protected $table = 'school_campus_gradings';

    protected $fillable = [
        'grade',
        'lower_limit',
        'upper_limit',
        'is_incomplete',
        'is_failed',
        'is_active',
        'campus_id'
    ];
    protected $casts = [
        'is_active'     => 'boolean',
        'is_failed'     => 'boolean',
        'is_incomplete' => 'boolean',
    ];


    public function campus()
    {
        return $this->belongsTo(SchoolCampus::class, 'campus_id');
    }
}
