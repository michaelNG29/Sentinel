<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SosAlertFactory extends Factory
{
    public function definition(): array
    {
        return [

            'user_id' => User::inRandomOrder()->first()?->id,

            'latitude' => fake()->latitude(),

            'longitude' => fake()->longitude(),

            'emergency_type' => fake()->randomElement([
                'security',
                'medical',
                'fire',
                'accident'
            ]),

            'status' => 'pending',
        ];
    }
}