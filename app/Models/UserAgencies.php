<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAgencies extends Model
{
    use HasFactory;

    protected $table = 'user_agencies';

    protected $fillable = [
        'name',
        'acronym',
        'region_code',
        'updated_at',
        'status',
    ];



    public function profile()
    {
        return $this->hasMany(UserProfile::class, 'agencies_id', 'id');
    }
}
