<?php

namespace Database\Seeders;

use App\CalendarSourceType;
use App\Models\CalendarSource;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CalendarSourceSeeder extends Seeder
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

        CalendarSource::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'RTU stundu saraksts'],
            ['source_type' => CalendarSourceType::Ics, 'imported_at' => now()],
        );
    }
}
