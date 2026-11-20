<?php

namespace Database\Seeders;

use App\Models\Semester;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Semester::firstOrCreate(
            ['name' => '2026/27 · 1. semestris'],
            [
                'starts_on' => '2026-09-01',
                'ends_on' => '2027-01-31',
                'is_active' => true,
            ],
        );

        Semester::firstOrCreate(
            ['name' => '2026/27 · 2. semestris'],
            [
                'starts_on' => '2027-02-01',
                'ends_on' => '2027-06-30',
                'is_active' => false,
            ],
        );
    }
}
