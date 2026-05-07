<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpertCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'expert_id',
        'title',
        'description',
        'cover_image',
        'status',
    ];

    // Course belongs to an Expert
    public function expert()
    {
        return $this->belongsTo(Expert::class);
    }

    // Many-to-Many: Course has many Sessions
    public function sessions()
    {
        return $this->belongsToMany(ExpertSession::class, 'course_session', 'course_id', 'session_id');
    }
}