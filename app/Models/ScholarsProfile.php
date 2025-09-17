<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ScholarsProfile extends Model
{
    //
    use HasFactory;
    protected $table = 'scholar_profiles';



    protected $fillable = [
        'firstname',
        'lastname',
        'middlename',
        'suffix',
        'sex',
        'birthday'
    ];
}
