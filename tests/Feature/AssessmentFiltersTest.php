<?php

use App\GradingMode;
use App\Models\Assessment;
use App\Models\AssessmentType;
use App\Models\Course;
use App\Models\User;

/**
 * @param  array<string, mixed>  $props
 * @return array<int, int>
 */
function rtuAssessmentIds(array $props): array
{
    return array_column($props['assessments']['data'], 'id');
}

beforeEach(function () {
    $this->student = User::factory()->create();
    $this->otherStudent = User::factory()->create();

    $this->courseA = Course::factory()->create([
        'user_id' => $this->student->id,
        'code' => 'AAA100',
    ]);
    $this->courseB = Course::factory()->create([
        'user_id' => $this->student->id,
        'code' => 'BBB200',
    ]);
    $otherCourse = Course::factory()->create(['user_id' => $this->otherStudent->id]);

    $this->pointsType = AssessmentType::factory()->create([
        'name' => 'Exam',
        'grading_mode' => GradingMode::Points,
    ]);
    $this->passFailType = AssessmentType::factory()->create([
        'name' => 'Credit',
        'grading_mode' => GradingMode::PassFail,
    ]);

    $this->exam = Assessment::factory()->forCourse($this->courseA)->create([
        'assessment_type_id' => $this->pointsType->id,
        'title' => 'Database midterm',
        'score' => 8,
        'max_score' => 10,
        'passed' => null,
        'due_at' => now()->addDays(5),
    ]);

    $this->pendingAssessment = Assessment::factory()->forCourse($this->courseB)->create([
        'assessment_type_id' => $this->pointsType->id,
        'title' => 'Physics lab report',
        'score' => null,
        'max_score' => null,
        'passed' => null,
        'due_at' => now()->addDays(1),
    ]);

    $this->credit = Assessment::factory()->forCourse($this->courseA)->create([
        'assessment_type_id' => $this->passFailType->id,
        'title' => 'Seminar credit',
        'score' => null,
        'max_score' => null,
        'passed' => true,
        'due_at' => now()->addDays(3),
    ]);

    Assessment::factory()->forCourse($otherCourse)->create([
        'assessment_type_id' => $this->pointsType->id,
        'title' => 'Database midterm from another student',
        'score' => 10,
        'max_score' => 10,
        'passed' => null,
        'due_at' => now()->addDays(10),
    ]);

    $this->actingAs($this->student);
});

test('assessments index filters by course', function () {
    $props = $this->get(route('assessments.index', ['course' => $this->courseA->id]))->inertiaProps();

    expect(rtuAssessmentIds($props))->toBe([$this->exam->id, $this->credit->id]);
});

test('assessments index filters by assessment type', function () {
    $props = $this->get(route('assessments.index', ['type' => $this->passFailType->id]))->inertiaProps();

    expect(rtuAssessmentIds($props))->toBe([$this->credit->id]);
});

test('assessments index filters by pending status', function () {
    $props = $this->get(route('assessments.index', ['status' => 'pending']))->inertiaProps();

    expect(rtuAssessmentIds($props))->toBe([$this->pendingAssessment->id]);
});

test('assessments index filters by completed status', function () {
    $props = $this->get(route('assessments.index', ['status' => 'completed']))->inertiaProps();

    expect(rtuAssessmentIds($props))->toBe([$this->exam->id, $this->credit->id]);
});

test('assessments index filters by title search and only searches the students own assessments', function () {
    $props = $this->get(route('assessments.index', ['search' => 'midterm']))->inertiaProps();

    expect(rtuAssessmentIds($props))->toBe([$this->exam->id]);
});

test('assessments index combines course and status filters', function () {
    $props = $this->get(route('assessments.index', [
        'course' => $this->courseA->id,
        'status' => 'pending',
    ]))->inertiaProps();

    expect(rtuAssessmentIds($props))->toBe([]);
});
