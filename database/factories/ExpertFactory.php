<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\BlogLike;
use App\Models\BlogView;
use App\Models\ExpertCourse;
use App\Models\ExpertSession;
use App\Models\ExpertWebinar;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expert>
 */
class ExpertFactory extends Factory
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
            'phone'          => '1234567890',
            'specialization' => $this->faker->jobTitle,
            'experience'     => $this->faker->numberBetween(0, 20),
            'bio'            => $this->faker->paragraphs(3, true),
            'status'         => $this->faker->randomElement(['active', 'inactive']),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function ($expert) {

            // Create sessions
            $sessions = ExpertSession::factory()
                ->count(3)
                ->create([
                    'expert_id' => $expert->id,
                ]);

            // Create courses
            $courses = ExpertCourse::factory()
                ->count(2)
                ->create([
                    'expert_id' => $expert->id,
                ]);

            // Attach courses to sessions (pivot table)
            foreach ($courses as $course) {
                $course->sessions()->attach(
                    $sessions->random(rand(1, $sessions->count()))->pluck('id')
                );
            }

            // Create Webinars
            ExpertWebinar::factory()
                ->count(2)
                ->create(['expert_id' => $expert->id]);


            // Create Blogs
            $blogs = Blog::factory()
                ->count(3)
                ->create([
                    'expert_id' => $expert->id,
                ]);

            $users = User::inRandomOrder()->take(10)->get();

            foreach ($blogs as $blog) {

                // Random Likes
                $likedUsers = $users->random(rand(1, $users->count()));

                foreach ($likedUsers as $user) {
                    BlogLike::create([
                        'blog_id' => $blog->id,
                        'user_id' => $user->id,
                    ]);
                }

                // Random Views
                $viewCount = rand(10, 100);

                for ($i = 0; $i < $viewCount; $i++) {
                    BlogView::create([
                        'blog_id'    => $blog->id,
                        'user_id'    => $users->random()->id,
                        'ip_address' => fake()->ipv4(),
                    ]);
                }

                // Sync counter column
                $blog->update([
                    'views_count' => $viewCount,
                ]);
            }
        });
    }
}
