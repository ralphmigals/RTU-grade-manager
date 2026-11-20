<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Task;
use App\Models\User;
use App\TaskPriority;
use App\TaskStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'test@example.com')->first();
        $course = Course::where('user_id', $user?->id)->where('code', 'DD162')->first();

        if (! $user || ! $course) {
            return;
        }

        Task::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id, 'title' => 'Vue komponenta mājasdarbs'],
            [
                'description' => 'Izveidot reaktīvu komponentu un pievienot validāciju.',
                'due_at' => now()->addDays(3),
                'status' => TaskStatus::InProgress,
                'priority' => TaskPriority::High,
            ],
        );
    }
}
