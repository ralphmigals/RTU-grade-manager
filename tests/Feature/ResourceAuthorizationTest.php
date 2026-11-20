<?php

use App\Models\Assessment;
use App\Models\AssessmentType;
use App\Models\CalendarEvent;
use App\Models\Course;
use App\Models\StudyPlan;
use App\Models\Task;
use App\Models\User;

test('a student cannot access another student resource through resource routes', function (
    string $routeBase,
    string $parameterName,
    callable $factory,
    callable $updatePayload,
    array $actions,
) {
    $student = User::factory()->create();
    $otherStudent = User::factory()->create();
    $foreignModel = $factory($otherStudent);

    foreach ($actions as $action => $httpMethod) {
        $request = $this->actingAs($student);
        $url = route($routeBase.'.'.$action, [$parameterName => $foreignModel]);

        $response = $httpMethod === 'put'
            ? $request->put($url, $updatePayload($student))
            : $request->{$httpMethod}($url);

        $response->assertForbidden();
    }
})->with([
    'courses' => [
        'courses',
        'course',
        fn (User $owner): Course => Course::factory()->create(['user_id' => $owner->id]),
        fn (User $student): array => ['code' => 'UPD100', 'name' => 'Updated course', 'credits' => 3],
        ['show' => 'get', 'edit' => 'get', 'update' => 'put', 'destroy' => 'delete'],
    ],
    'assessments' => [
        'assessments',
        'assessment',
        function (User $owner): Assessment {
            $course = Course::factory()->create(['user_id' => $owner->id]);

            return Assessment::factory()->forCourse($course)->create();
        },
        function (User $student): array {
            $course = Course::factory()->create(['user_id' => $student->id]);

            return [
                'course_id' => $course->id,
                'assessment_type_id' => AssessmentType::factory()->create()->id,
                'title' => 'Updated assessment',
            ];
        },
        ['show' => 'get', 'edit' => 'get', 'update' => 'put', 'destroy' => 'delete'],
    ],
    'tasks' => [
        'tasks',
        'task',
        function (User $owner): Task {
            $course = Course::factory()->create(['user_id' => $owner->id]);

            return Task::factory()->forCourse($course)->create();
        },
        function (User $student): array {
            $course = Course::factory()->create(['user_id' => $student->id]);

            return [
                'course_id' => $course->id,
                'title' => 'Updated task',
                'status' => 'todo',
                'priority' => 'medium',
            ];
        },
        ['show' => 'get', 'edit' => 'get', 'update' => 'put', 'destroy' => 'delete'],
    ],
    'study plans' => [
        'study-plans',
        'studyPlan',
        fn (User $owner): StudyPlan => StudyPlan::factory()->create(['user_id' => $owner->id]),
        fn (User $student): array => ['name' => 'Updated plan'],
        ['show' => 'get', 'edit' => 'get', 'update' => 'put', 'destroy' => 'delete'],
    ],
    'calendar events' => [
        'calendar.events',
        'calendarEvent',
        fn (User $owner): CalendarEvent => CalendarEvent::factory()->create(['user_id' => $owner->id]),
        fn (User $student): array => [],
        ['destroy' => 'delete'],
    ],
]);

test('owners can view their own resources', function () {
    $student = User::factory()->create();
    $course = Course::factory()->create(['user_id' => $student->id]);
    $assessment = Assessment::factory()->forCourse($course)->create();
    $task = Task::factory()->forCourse($course)->create();
    $studyPlan = StudyPlan::factory()->create(['user_id' => $student->id]);

    $this->actingAs($student);

    $this->get(route('courses.show', $course))->assertOk();
    $this->get(route('assessments.show', $assessment))->assertOk();
    $this->get(route('tasks.show', $task))->assertOk();
    $this->get(route('study-plans.show', $studyPlan))->assertOk();
});
