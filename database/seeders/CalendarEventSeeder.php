<?php

namespace Database\Seeders;

use App\Models\CalendarEvent;
use App\Models\CalendarSource;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CalendarEventSeeder extends Seeder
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

        $source = CalendarSource::where('user_id', $user->id)->first();
        $course = Course::where('user_id', $user->id)->first();

        CalendarEvent::firstOrCreate(
            ['user_id' => $user->id, 'external_uid' => 'demo-lecture-1'],
            [
                'calendar_source_id' => $source?->id,
                'course_id' => $course?->id,
                'title' => 'Lekcija: datu normalizācija',
                'location' => 'RTU, K1-205',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 30),
                'all_day' => false,
            ],
        );

        CalendarEvent::firstOrCreate(
            ['user_id' => $user->id, 'external_uid' => 'demo-exam-1'],
            [
                'calendar_source_id' => $source?->id,
                'course_id' => $course?->id,
                'title' => 'Eksāmens: datubāzu sistēmas',
                'location' => 'RTU, K1-301',
                'starts_at' => now()->addDays(14)->setTime(9, 0),
                'ends_at' => now()->addDays(14)->setTime(12, 0),
                'all_day' => false,
            ],
        );
    }
}
