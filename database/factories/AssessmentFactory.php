<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\AssessmentType;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assessment>
 */
class AssessmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $maxScore = fake()->randomElement([5, 10, 20, 100]);

        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'assessment_type_id' => AssessmentType::factory(),
            'title' => fake()->sentence(3),
            'due_at' => fake()->dateTimeBetween('-1 month', '+2 months'),
            'score' => fake()->numberBetween(1, $maxScore),
            'max_score' => $maxScore,
            'passed' => null,
            'include_in_average' => true,
            'notes' => fake()->optional()->sentence(),
            'completed_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Attach the assessment to an existing course and its owner.
     */
    public function forCourse(Course $course): static
    {
        return $this->state(fn (array $attributes): array => [
            'user_id' => $course->user_id,
            'course_id' => $course->id,
        ]);
    }

    /**
     * Exclude the assessment from statistics.
     */
    public function excluded(): static
    {
        return $this->state(fn (array $attributes): array => [
            'include_in_average' => false,
        ]);
    }
}
