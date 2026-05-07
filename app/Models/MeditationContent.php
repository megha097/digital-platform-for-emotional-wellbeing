<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeditationContent extends Model
{
    protected $fillable = [
        'created_by',
        'title',
        'type_id',
        'description',
        'steps',
        'video_url',
        'image',
        'duration',
        'status',
    ];

    // Creator relationship
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function meditationType()
    {
        return $this->belongsTo(MeditationType::class, 'type_id', 'id');
    }
}
