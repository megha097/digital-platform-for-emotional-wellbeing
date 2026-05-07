<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ExpertCourse>
 */
class ExpertCourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    : array
    {
        $title = $this->faker->sentence(3);
        return [
            'expert_id'   => null, // will attach automatically
            'title'       => $title,
            'description' => $this->faker->paragraph(),
            'cover_image' => 'placeholder.png',
            'status'      => $this->faker->randomElement(['draft', 'published']),
        ];
    }
}
