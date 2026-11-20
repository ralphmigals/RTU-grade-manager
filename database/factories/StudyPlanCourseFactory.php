<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\StudyPlan;
use App\Models\StudyPlanCourse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyPlanCourse>
 */
class StudyPlanCourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'study_plan_id' => StudyPlan::factory(),
            'course_id' => Course::factory(),
            'planned_credits' => fake()->numberBetween(1, 9),
            'status' => 'planned',
        ];
    }
}
