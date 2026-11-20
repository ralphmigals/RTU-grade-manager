<?php

use App\CalendarSourceType;
use App\Models\CalendarEvent;
use App\Models\CalendarSource;
use App\Models\User;
use App\Services\CalendarImporter;
use Illuminate\Http\UploadedFile;

function rtuCalendarIcs(): string
{
    return implode("\r\n", [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'BEGIN:VEVENT',
        'UID:lesson-123@rtu.lv',
        'SUMMARY:Advanced Databases - ',
        ' lecture',
        'DTSTART:20261201T090000Z',
        'DTEND:20261201T103000Z',
        'END:VEVENT',
        'END:VCALENDAR',
    ]);
}

test('calendar importer unfolds lines and parses event fields', function () {
    $events = app(CalendarImporter::class)->parse(rtuCalendarIcs());

    expect($events)->toHaveCount(1);

    $event = $events[0];

    expect($event['uid'])->toBe('lesson-123@rtu.lv')
        ->and($event['title'])->toBe('Advanced Databases - lecture')
        ->and($event['description'])->toBeNull()
        ->and($event['location'])->toBeNull()
        ->and($event['starts_at']->toIso8601String())->toBe('2026-12-01T09:00:00+00:00')
        ->and($event['ends_at']->toIso8601String())->toBe('2026-12-01T10:30:00+00:00')
        ->and($event['all_day'])->toBeFalse();
});

test('import endpoint stores a parsed event for the authenticated student', function () {
    $student = User::factory()->create();

    $this->actingAs($student)
        ->post(route('calendar.import'), [
            'calendar_file' => UploadedFile::fake()->createWithContent('schedule.ics', rtuCalendarIcs()),
            'source_type' => CalendarSourceType::Ics->value,
            'name' => 'Faculty calendar',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('calendar.index'));

    $event = CalendarEvent::where('user_id', $student->id)->firstOrFail();

    expect($event->external_uid)->toBe('lesson-123@rtu.lv')
        ->and($event->title)->toBe('Advanced Databases - lecture')
        ->and($event->starts_at->toIso8601String())->toBe('2026-12-01T09:00:00+00:00')
        ->and($event->ends_at->toIso8601String())->toBe('2026-12-01T10:30:00+00:00')
        ->and(CalendarSource::where('user_id', $student->id)->count())->toBe(1);
});

test('repeated imports do not duplicate events for the same student and source', function () {
    $student = User::factory()->create();

    foreach (range(1, 2) as $importNumber) {
        $this->actingAs($student)
            ->post(route('calendar.import'), [
                'calendar_file' => UploadedFile::fake()->createWithContent(
                    "schedule-{$importNumber}.ics",
                    rtuCalendarIcs(),
                ),
                'source_type' => CalendarSourceType::Ics->value,
                'name' => 'Faculty calendar',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('calendar.index'));
    }

    $events = CalendarEvent::where('user_id', $student->id)->get();

    expect($events)->toHaveCount(1)
        ->and($events->first()->external_uid)->toBe('lesson-123@rtu.lv')
        ->and(CalendarSource::where('user_id', $student->id)->count())->toBe(1);
});

test('the same event uid can be imported by different students', function () {
    $firstStudent = User::factory()->create();
    $secondStudent = User::factory()->create();

    foreach ([$firstStudent, $secondStudent] as $student) {
        $this->actingAs($student)
            ->post(route('calendar.import'), [
                'calendar_file' => UploadedFile::fake()->createWithContent('schedule.ics', rtuCalendarIcs()),
                'source_type' => CalendarSourceType::Ics->value,
                'name' => 'Faculty calendar',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('calendar.index'));
    }

    expect(CalendarEvent::where('external_uid', 'lesson-123@rtu.lv')->count())->toBe(2)
        ->and(CalendarEvent::where('user_id', $firstStudent->id)->count())->toBe(1)
        ->and(CalendarEvent::where('user_id', $secondStudent->id)->count())->toBe(1);
});
