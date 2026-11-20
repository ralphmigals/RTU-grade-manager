<?php

use App\GradingMode;
use App\Models\Assessment;
use App\Models\AssessmentType;
use App\Models\Course;
use App\Models\User;
use App\Services\GradeStatistics;

test('statistics use only included points assessments in the average', function () {
    $student = User::factory()->create();

    $math = Course::factory()->create([
        'user_id' => $student->id,
        'name' => 'Mathematics',
        'credits' => 3,
    ]);
    $physics = Course::factory()->create([
        'user_id' => $student->id,
        'name' => 'Physics',
        'credits' => 5,
    ]);

    $examType = AssessmentType::factory()->create(['name' => 'Exam']);
    $creditType = AssessmentType::factory()->create([
        'name' => 'Credit',
        'grading_mode' => GradingMode::PassFail,
    ]);

    Assessment::factory()->forCourse($math)->create([
        'assessment_type_id' => $examType->id,
        'score' => 8,
        'max_score' => 10,
        'passed' => null,
        'include_in_average' => true,
    ]);
    Assessment::factory()->forCourse($physics)->create([
        'assessment_type_id' => $examType->id,
        'score' => 4.5,
        'max_score' => 5,
        'passed' => null,
        'include_in_average' => true,
    ]);
    Assessment::factory()->forCourse($math)->create([
        'assessment_type_id' => $examType->id,
        'score' => 0,
        'max_score' => 10,
        'passed' => false,
        'include_in_average' => false,
    ]);
    Assessment::factory()->forCourse($physics)->create([
        'assessment_type_id' => $creditType->id,
        'score' => null,
        'max_score' => null,
        'passed' => true,
        'include_in_average' => true,
    ]);

    $assessments = Assessment::where('user_id', $student->id)
        ->with(['course', 'assessmentType'])
        ->get();

    $summary = app(GradeStatistics::class)->summarize($assessments);

    expect($summary['total'])->toBe(4)
        ->and($summary['graded'])->toBe(2)
        ->and($summary['average'])->toBe(85.0)
        ->and($summary['weighted_average'])->toBe(86.25)
        ->and($summary['excluded'])->toBe(1)
        ->and($summary['passed'])->toBe(1)
        ->and($summary['failed'])->toBe(1)
        ->and($summary['pending'])->toBe(0);

    expect(array_column($summary['by_type'], 'label'))->toBe(['Exam'])
        ->and(array_column($summary['by_course'], 'label'))->toBe(['Mathematics', 'Physics']);
});

test('statistics return null averages when no assessment can be graded', function () {
    $student = User::factory()->create();
    $course = Course::factory()->create(['user_id' => $student->id]);
    $creditType = AssessmentType::factory()->create([
        'name' => 'Credit',
        'grading_mode' => GradingMode::PassFail,
    ]);

    Assessment::factory()->forCourse($course)->create([
        'assessment_type_id' => $creditType->id,
        'score' => null,
        'max_score' => null,
        'passed' => true,
        'include_in_average' => true,
    ]);

    $summary = app(GradeStatistics::class)->summarize(
        Assessment::where('user_id', $student->id)->with(['course', 'assessmentType'])->get(),
    );

    expect($summary['graded'])->toBe(0)
        ->and($summary['average'])->toBeNull()
        ->and($summary['weighted_average'])->toBeNull()
        ->and($summary['passed'])->toBe(1);
});
