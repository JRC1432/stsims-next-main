<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    //

    protected $table = 'list_statuses';


    protected $fillable = [
        'name',
        'type',
        'color',
        'others',
        'is_active',
    ];


    public function scholars()
    {
        return $this->hasMany(Scholars::class, 'status_id');
    }
}
