<?php

namespace Database\Factories;

use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Semester>
 */
class SemesterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsOn = fake()->dateTimeBetween('-1 year', '+6 months');

        return [
            'name' => $startsOn->format('Y').'/'.($startsOn->format('Y') + 1).' · '.fake()->numberBetween(1, 2).'. semestris',
            'starts_on' => $startsOn->format('Y-m-d'),
            'ends_on' => (clone $startsOn)->modify('+5 months')->format('Y-m-d'),
            'is_active' => false,
        ];
    }
}
