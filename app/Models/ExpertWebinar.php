<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpertWebinar extends Model
{
    use HasFactory;

    protected $fillable = [
        'expert_id',
        'title',
        'description',
        'date_time',
        'meeting_link',
        'status',
    ];

    protected $casts = [
        'date_time' => 'datetime',
    ];

    // Relation with Expert
    public function expert()
    {
        return $this->belongsTo(Expert::class);
    }

    public function getCanJoinAttribute()
    {
        $now = now()->utc();
        $start = $this->date_time->utc();

        return $now->between(
            $start->copy()->subMinutes(30),
            $start->copy()->addMinutes(30)
        );
    }
}
