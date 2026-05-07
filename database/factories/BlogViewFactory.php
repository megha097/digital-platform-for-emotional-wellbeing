<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BlogViewFactory extends Factory
{
    public function definition()
    : array
    {
        return [
            'blog_id'    => null,
            'user_id'    => null,
            'ip_address' => $this->faker->ipv4(),
        ];
    }
}
