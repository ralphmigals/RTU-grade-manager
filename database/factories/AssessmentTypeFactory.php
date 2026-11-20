<?php

namespace Database\Factories;

use App\GradingMode;
use App\Models\AssessmentType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentType>
 */
class AssessmentTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => fake()->unique()->slug(2),
            'grading_mode' => GradingMode::Points,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }

    /**
     * Indicate that this type is a pass/fail assessment.
     */
    public function passFail(): static
    {
        return $this->state(fn (array $attributes): array => [
            'grading_mode' => GradingMode::PassFail,
        ]);
    }
}
