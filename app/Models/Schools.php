<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schools extends Model
{
    //

    protected $fillable = [
        'name',
        'shortcut',
        'combiner',
        'avatar',
        'is_upsystem',
        'is_active',
        'class_id',
    ];


    public function campuses()
    {
        return $this->hasMany(SchoolCampus::class, 'school_id', 'id');
    }
}
