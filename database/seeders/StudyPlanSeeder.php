<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Semester;
use App\Models\StudyPlan;
use App\Models\StudyPlanCourse;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudyPlanSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'test@example.com')->first();

        if (! $user) {
            return;
        }

        $plan = StudyPlan::firstOrCreate(
            ['user_id' => $user->id, 'name' => '1. semestra mācību plāns'],
            ['semester_id' => Semester::where('is_active', true)->first()?->id],
        );

        Course::where('user_id', $user->id)->each(function (Course $course) use ($plan): void {
            StudyPlanCourse::firstOrCreate(
                ['study_plan_id' => $plan->id, 'course_id' => $course->id],
                ['planned_credits' => $course->credits, 'status' => 'planned'],
            );
        });
    }
}
