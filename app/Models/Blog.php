<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function getHasLikeAttribute()
    {
        return auth()->check() ? $this->likedByUsers()->where("user_id", auth()->id())->exists() : false;
    }

    public function likes()
    {
        return $this->hasMany(BlogLike::class);
    }

    public function views()
    {
        return $this->hasMany(BlogView::class);
    }

    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'blog_likes');
    }

    public function expert()
    {
        return $this->belongsTo(Expert::class);
    }
}
