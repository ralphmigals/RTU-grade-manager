<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'semester_id' => Semester::factory(),
            'code' => strtoupper(fake()->unique()->lexify('???')).fake()->numberBetween(100, 999),
            'name' => fake()->words(3, true),
            'credits' => fake()->numberBetween(1, 9),
            'color' => fake()->hexColor(),
            'description' => fake()->sentence(),
        ];
    }
}
