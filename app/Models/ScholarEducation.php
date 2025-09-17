<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScholarEducation extends Model
{
    protected $table = 'scholar_education';



    public function education()
    {
        return $this->belongsTo(Scholars::class, 'scholar_id');
    }
}
