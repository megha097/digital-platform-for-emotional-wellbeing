<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ExpertWebinar>
 */
class ExpertWebinarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    : array
    {
        return [
            'expert_id'    => null, // assigned from ExpertFactory
            'title'        => $this->faker->sentence(4),
            'description'  => $this->faker->paragraph(),
            'date_time'    => $this->faker->dateTimeBetween('now', '+3 months'),
            'meeting_link' => $this->faker->randomElement([
                'https://zoom.us/j/123456789',
                'https://meet.google.com/abc-defg-hij',
                'https://teams.microsoft.com/l/meetup-join/123456',
            ]),
            'status'       => $this->faker->randomElement(['draft', 'published']),
        ];
    }
}
