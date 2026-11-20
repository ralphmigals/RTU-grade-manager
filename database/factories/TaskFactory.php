<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Task;
use App\Models\User;
use App\TaskPriority;
use App\TaskStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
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
            'course_id' => Course::factory(),
            'assessment_id' => null,
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'due_at' => fake()->dateTimeBetween('-1 month', '+2 months'),
            'status' => fake()->randomElement(TaskStatus::cases()),
            'priority' => fake()->randomElement(TaskPriority::cases()),
        ];
    }

    /**
     * Attach the task to an existing course and its owner.
     */
    public function forCourse(Course $course): static
    {
        return $this->state(fn (array $attributes): array => [
            'user_id' => $course->user_id,
            'course_id' => $course->id,
        ]);
    }
}
