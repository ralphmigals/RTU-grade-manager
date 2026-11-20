<?php

use App\Models\Assessment;
use App\Models\CalendarEvent;
use App\Models\CalendarSource;
use App\Models\Course;
use App\Models\StudyPlan;
use App\Models\Task;
use App\Models\User;

test('index pages only list resources belonging to the authenticated student', function () {
    $student = User::factory()->create();
    $otherStudent = User::factory()->create();

    $ownCourse = Course::factory()->create([
        'user_id' => $student->id,
        'name' => 'Own course',
    ]);
    $otherCourse = Course::factory()->create([
        'user_id' => $otherStudent->id,
        'name' => 'Another student course',
    ]);

    $ownAssessment = Assessment::factory()->forCourse($ownCourse)->create([
        'title' => 'Own assessment',
    ]);
    Assessment::factory()->forCourse($otherCourse)->create([
        'title' => 'Another student assessment',
    ]);

    $ownTask = Task::factory()->forCourse($ownCourse)->create([
        'title' => 'Own task',
    ]);
    Task::factory()->forCourse($otherCourse)->create([
        'title' => 'Another student task',
    ]);

    $ownPlan = StudyPlan::factory()->create([
        'user_id' => $student->id,
        'name' => 'Own plan',
    ]);
    StudyPlan::factory()->create([
        'user_id' => $otherStudent->id,
        'name' => 'Another student plan',
    ]);

    $ownSource = CalendarSource::factory()->create(['user_id' => $student->id]);
    $otherSource = CalendarSource::factory()->create(['user_id' => $otherStudent->id]);
    $ownEvent = CalendarEvent::factory()->create([
        'user_id' => $student->id,
        'calendar_source_id' => $ownSource->id,
        'title' => 'Own event',
    ]);
    CalendarEvent::factory()->create([
        'user_id' => $otherStudent->id,
        'calendar_source_id' => $otherSource->id,
        'title' => 'Another student event',
    ]);

    $this->actingAs($student);

    $courseProps = $this->get(route('courses.index'))->inertiaProps();
    expect(array_column($courseProps['courses'], 'id'))->toBe([$ownCourse->id]);

    $assessmentProps = $this->get(route('assessments.index'))->inertiaProps();
    expect(array_column($assessmentProps['assessments']['data'], 'id'))->toBe([$ownAssessment->id]);

    $taskProps = $this->get(route('tasks.index'))->inertiaProps();
    expect(array_column($taskProps['tasks']['data'], 'id'))->toBe([$ownTask->id]);

    $planProps = $this->get(route('study-plans.index'))->inertiaProps();
    expect(array_column($planProps['plans'], 'id'))->toBe([$ownPlan->id]);

    $calendarProps = $this->get(route('calendar.index'))->inertiaProps();
    expect(array_column($calendarProps['events']['data'], 'id'))->toBe([$ownEvent->id]);
});
