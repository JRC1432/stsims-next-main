<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Factories\HasFactory;   

class Scholars extends Model
{
    //
    // use HasFactory;
    protected $table = 'scholars';



    public function education()
    {
        return $this->hasOne(ScholarEducation::class, 'scholar_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}
