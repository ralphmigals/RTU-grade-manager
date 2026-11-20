<?php

namespace Database\Seeders;

use App\GradingMode;
use App\Models\Assessment;
use App\Models\AssessmentType;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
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

        $course = Course::where('user_id', $user->id)->where('code', 'DD161')->first();

        if (! $course) {
            return;
        }

        foreach ([
            ['title' => '1. kontroldarbs', 'type' => 'control-work', 'score' => 8.5, 'max_score' => 10],
            ['title' => 'Mājasdarbs #3', 'type' => 'homework', 'score' => 9, 'max_score' => 10],
            ['title' => 'SQL ieskaite', 'type' => 'pass-fail', 'passed' => true],
        ] as $item) {
            $type = AssessmentType::where('slug', $item['type'])->first();

            if (! $type) {
                continue;
            }

            Assessment::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id, 'title' => $item['title']],
                [
                    'assessment_type_id' => $type->id,
                    'due_at' => now()->addDays(7),
                    'score' => $item['score'] ?? null,
                    'max_score' => $item['max_score'] ?? null,
                    'passed' => $item['passed'] ?? null,
                    'include_in_average' => $type->grading_mode === GradingMode::Points,
                    'completed_at' => isset($item['passed']) ? now()->subDay() : null,
                ],
            );
        }
    }
}
