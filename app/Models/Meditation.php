<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use SebastianBergmann\Timer\Duration;

class Meditation extends Model
{
    protected $fillable = [
        'title',
        'type',
        'description',
        'duration',
        'steps',
        'video_url',
        'image'
    ];
}
