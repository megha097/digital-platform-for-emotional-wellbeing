<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BlogFactory extends Factory
{
    public function definition()
    : array
    {
        $title = $this->faker->sentence(6);

        return [
            'expert_id'   => null, // assigned later
            'title'       => $title,
            'slug'        => Str::slug($title) . '-' . uniqid(),
            'description' => $this->faker->paragraphs(5, true),
            'image'       => 'placeholder.png',
            'status'      => $this->faker->randomElement(['draft', 'published']),
            'views_count' => 0,
            'is_active'   => true,
        ];
    }
}
