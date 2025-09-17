<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_profile';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'fname',
        'mname',
        'lname',
        'agencies_id',
        'designation',
        'contact_number',
        'avatar',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function agency()
    {
        return $this->belongsTo(UserAgencies::class, 'agencies_id', 'id');
    }
    public function role()
    {
        return $this->hasOne(UserRole::class, 'role_id', 'id');
    }

    public function getFullnameAttribute()
    {
        return ucwords(strtolower($this->fname . ' ' . $this->lname));
    }
}
