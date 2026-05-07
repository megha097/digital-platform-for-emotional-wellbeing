<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class)->where('role', 'user');
    }

    public function expert()
    {
        return $this->belongsTo(Expert::class)->where('role', 'expert');
    }
}