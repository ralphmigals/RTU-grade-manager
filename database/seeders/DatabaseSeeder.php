<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AssessmentTypeSeeder::class,
            SemesterSeeder::class,
        ]);

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'RTU Students',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ],
        );

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'RTU Administrators',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'role_id' => Role::where('name', UserRole::Admin->value)->value('id'),
            ],
        );

        $this->call([
            CourseSeeder::class,
            AssessmentSeeder::class,
            TaskSeeder::class,
            StudyPlanSeeder::class,
            CalendarSourceSeeder::class,
            CalendarEventSeeder::class,
        ]);
    }
}
