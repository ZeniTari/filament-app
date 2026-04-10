<?php

namespace Database\Factories;

use App\Models\Animal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Animal>
 */
class AnimalFactory extends Factory
{
    protected $model = Animal::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['available', 'medical_hold', 'adopted']);

        return [
            'name' => fake()->firstName(),
            'species' => fake()->randomElement(['Dog', 'Cat']),
            'breed' => fake()->optional()->word(),
            'sex' => fake()->randomElement(['male', 'female']),
            'birth_date' => fake()->optional()->dateTimeBetween('-12 years', '-3 months'),
            'intake_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'adoption_status' => $status,
            'adopted_at' => $status === 'adopted' ? fake()->dateTimeBetween('-1 years', 'now') : null,
            'is_neutered' => fake()->boolean(),
            'description' => fake()->optional()->sentence(),
            'photos' => [],
        ];
    }
}
