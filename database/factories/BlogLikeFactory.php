<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BlogLikeFactory extends Factory
{
    public function definition()
    : array
    {
        return [
            'blog_id' => null,
            'user_id' => null,
        ];
    }
}
