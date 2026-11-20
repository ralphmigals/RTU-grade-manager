<?php

use App\GradingMode;
use App\Models\Assessment;
use App\Models\AssessmentType;
use App\Models\Course;
use App\Models\User;

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function rtuAssessmentPayload(User $student, AssessmentType $type, array $overrides = []): array
{
    return array_merge([
        'course_id' => Course::where('user_id', $student->id)->value('id'),
        'assessment_type_id' => $type->id,
        'title' => 'Midterm exam',
        'score' => 8,
        'max_score' => 10,
        'include_in_average' => true,
    ], $overrides);
}

beforeEach(function () {
    $this->student = User::factory()->create();
    $this->course = Course::factory()->create(['user_id' => $this->student->id]);
    $this->pointsType = AssessmentType::factory()->create([
        'name' => 'Exam',
        'grading_mode' => GradingMode::Points,
    ]);
    $this->passFailType = AssessmentType::factory()->create([
        'name' => 'Credit',
        'grading_mode' => GradingMode::PassFail,
    ]);
});

test('points assessments require score and max score together', function () {
    $payload = rtuAssessmentPayload($this->student, $this->pointsType);
    unset($payload['score']);

    $this->actingAs($this->student)
        ->post(route('assessments.store'), $payload)
        ->assertSessionHasErrors('score');

    expect(Assessment::where('user_id', $this->student->id)->count())->toBe(0);
});

test('points assessments require max score when a score is provided', function () {
    $payload = rtuAssessmentPayload($this->student, $this->pointsType);
    unset($payload['max_score']);

    $this->actingAs($this->student)
        ->post(route('assessments.store'), $payload)
        ->assertSessionHasErrors('score');

    expect(Assessment::where('user_id', $this->student->id)->count())->toBe(0);
});

test('points assessments reject a score greater than the maximum score', function () {
    $payload = rtuAssessmentPayload($this->student, $this->pointsType, [
        'score' => 12,
        'max_score' => 10,
    ]);

    $this->actingAs($this->student)
        ->post(route('assessments.store'), $payload)
        ->assertSessionHasErrors('score');

    expect(Assessment::where('user_id', $this->student->id)->count())->toBe(0);
});

test('points assessments accept a valid score and maximum score', function () {
    $payload = rtuAssessmentPayload($this->student, $this->pointsType);

    $this->actingAs($this->student)
        ->post(route('assessments.store'), $payload)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('assessments.index'));

    $assessment = Assessment::where('user_id', $this->student->id)->firstOrFail();

    expect($assessment->score)->toBe(8.0)
        ->and($assessment->max_score)->toBe(10.0)
        ->and($assessment->percentage)->toBe(80.0);
});

test('pass fail assessments reject points', function () {
    $payload = rtuAssessmentPayload($this->student, $this->passFailType, [
        'score' => 1,
        'max_score' => 2,
        'passed' => true,
    ]);

    $this->actingAs($this->student)
        ->post(route('assessments.store'), $payload)
        ->assertSessionHasErrors('score');

    expect(Assessment::where('user_id', $this->student->id)->count())->toBe(0);
});

test('pass fail assessments reject a maximum score without a score', function () {
    $payload = rtuAssessmentPayload($this->student, $this->passFailType, [
        'max_score' => 2,
        'passed' => true,
    ]);
    unset($payload['score']);

    $this->actingAs($this->student)
        ->post(route('assessments.store'), $payload)
        ->assertSessionHasErrors('score');

    expect(Assessment::where('user_id', $this->student->id)->count())->toBe(0);
});

test('pass fail assessments accept a passed flag without points', function () {
    $payload = rtuAssessmentPayload($this->student, $this->passFailType, ['passed' => false]);
    unset($payload['score'], $payload['max_score']);

    $this->actingAs($this->student)
        ->post(route('assessments.store'), $payload)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('assessments.index'));

    $assessment = Assessment::where('user_id', $this->student->id)->firstOrFail();

    expect($assessment->passed)->toBeFalse()
        ->and($assessment->score)->toBeNull()
        ->and($assessment->max_score)->toBeNull();
});

test('updating an assessment applies the same points validation', function () {
    $assessment = Assessment::factory()->forCourse($this->course)->create([
        'assessment_type_id' => $this->pointsType->id,
        'score' => 8,
        'max_score' => 10,
    ]);

    $payload = rtuAssessmentPayload($this->student, $this->pointsType, [
        'score' => 12,
        'max_score' => 10,
    ]);

    $this->actingAs($this->student)
        ->put(route('assessments.update', $assessment), $payload)
        ->assertSessionHasErrors('score');

    expect($assessment->refresh()->score)->toBe(8.0);
});
