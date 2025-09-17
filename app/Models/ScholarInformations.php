<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScholarInformations extends Model
{
    protected $table = 'scholar_information';

    protected $fillable = [
        'email',
        'account_no',
        'contact',
        'scholar_id'
    ];

    public function scholar()
    {
        return $this->belongsTo(Scholars::class, 'scholar_id');
    }
}
