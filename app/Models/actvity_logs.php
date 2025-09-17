<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class actvity_logs extends Model
{

    protected $fillable = [
        'scholar_id',
        'user_id',
        'changes',
        'previous',
    ];

    protected $casts = [
        'changes' => 'array',
        'previous' => 'array',
        'created_at' => 'datetime:F d, Y | h:i a',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function scholar()
    {
        return $this->belongsTo(Scholars::class, 'scholar_id', 'id');
    }
    public function profile()
    {
        return $this->belongsTo(UserProfile::class, 'user_id', 'user_id');
    }
}
