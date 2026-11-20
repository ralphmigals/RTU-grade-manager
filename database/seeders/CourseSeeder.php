<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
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

        $semester = Semester::where('is_active', true)->first();

        foreach ([
            ['code' => 'DD161', 'name' => 'Datubāzu sistēmas', 'credits' => 6, 'color' => '#2563eb'],
            ['code' => 'DD162', 'name' => 'Web tehnoloģijas', 'credits' => 6, 'color' => '#7c3aed'],
            ['code' => 'DM101', 'name' => 'Matemātika', 'credits' => 4, 'color' => '#059669'],
        ] as $course) {
            Course::firstOrCreate(
                ['user_id' => $user->id, 'code' => $course['code']],
                [...$course, 'semester_id' => $semester?->id, 'description' => 'RTU mācību plāna kurss.'],
            );
        }
    }
}
