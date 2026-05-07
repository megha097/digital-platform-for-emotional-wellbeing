<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Expert extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',
        'phone',
        'specialization',
        'experience',
        'profile_image',
        'bio',
        'password',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    public function webinars()
    {
        return $this->hasMany(ExpertWebinar::class);
    }

    public static function fetchUnReadMessageCount()
    {
        if ( Auth::check() && Auth::user()->role == 'expert' ) {
            return Message::where('expert_id', Auth::user()->id)->where('seen_by_expert', 0)->count();
        }

        return null;
    }
}
