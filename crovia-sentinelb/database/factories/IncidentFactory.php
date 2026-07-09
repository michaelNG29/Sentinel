<?php

namespace Database\Factories;

use App\Models\Incident;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Incident>
 */
class IncidentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid'=>Str::uuid(),

            'reporter_id'=>User::factory(),

            'incident_type_id'=>1,

            'title'=>$this->faker->sentence(),

            'description'=>$this->faker->paragraph(),

            'severity'=>'medium',

            'status'=>'pending',

            'occurred_at'=>now()
        ];
    }
}
