<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScholarsAddress extends Model
{
    protected $table = 'scholar_addresses';

    protected $fillable = [
        'address',
        'barangay_code',
        'municipality_code',
        'province_code',
        'region_code',
        'scholar_id'
    ];



    public function scholar()
    {
        return $this->belongsTo(Scholars::class, 'scholar_id');
    }
}
