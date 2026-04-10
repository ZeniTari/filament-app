<?php

namespace Database\Factories;

use App\Models\Animal;
use App\Models\HealthRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HealthRecord>
 */
class HealthRecordFactory extends Factory
{
    protected $model = HealthRecord::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'animal_id' => Animal::factory(),
            'visited_at' => fake()->dateTimeBetween('-1 years', 'now'),
            'veterinarian' => 'lek. wet. '.fake()->lastName(),
            'diagnosis' => fake()->sentence(3),
            'treatment' => fake()->optional()->sentence(),
            'notes' => fake()->optional()->sentence(),
            'next_visit_at' => fake()->optional()->dateTimeBetween('now', '+6 months'),
        ];
    }
}
