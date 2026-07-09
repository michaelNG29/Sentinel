<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;


class MissingPersonFactory extends Factory
{
    public function definition(): array
    {
        return [

            'reporter_id' => User::inRandomOrder()->first()?->id ?? User::factory()->create([])->id,

            'first_name' => fake()->firstName(),

            'last_name' => fake()->lastName(),

            'gender' => fake()->randomElement([
                'male',
                'female'
            ]),

            'birth_date' => fake()->date(),

            'photo' => 'missing/default.jpg',

            'last_seen_location' => fake()->city(),

            'latitude' => fake()->latitude(),

            'longitude' => fake()->longitude(),

            'last_seen_at' => now(),

            'status' => 'missing',
        ];
    }
}