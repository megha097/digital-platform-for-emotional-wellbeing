<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ExpertSessionFactory extends Factory
{
    public function definition()
    : array
    {
        $type = $this->faker->randomElement(['youtube', 'audio']);

        return [
            'expert_id'    => null,
            'title'        => $this->faker->sentence(4),
            'description'  => $this->faker->paragraph(),
            'session_type' => $type,

            'youtube_link' => $type === 'youtube'
                ? 'https://www.youtube.com/watch?v=' .
                $this->faker->randomElement([
                    'dQw4w9WgXcQ',
                    '9bZkp7q19f0',
                    'l482T0yNkeo',
                    '3tmd-ClpJxA',
                ])
                : null,

            'audio_file' => $type === 'audio'
                ? $this->faker->randomElement([
                    'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                    'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
                    'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
                ])
                : null,
        ];
    }
}
