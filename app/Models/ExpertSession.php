<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpertSession extends Model
{
    use HasFactory;

    protected $table = 'expert_sessions';

    protected $fillable = [
        'expert_id',
        'title',
        'description',
        'session_type',
        'youtube_link',
        'audio_file',
    ];

    public function courses()
    {
        return $this->belongsToMany(
            ExpertCourse::class,
            'course_session',
            'session_id',
            'course_id'
        );
    }
}
