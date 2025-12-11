<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->unique()->sentence(3),
            'poster' => $this->faker->imageUrl(200, 300, 'movies'),
            'intro' => $this->faker->text(100),
            'release_date' => $this->faker->date(),
            'genre_id' => \App\Models\Genre::inRandomOrder()->first()->id ?? 1,
        ];

    }
}
