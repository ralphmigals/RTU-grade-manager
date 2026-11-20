<?php

namespace Database\Seeders;

use App\GradingMode;
use App\Models\AssessmentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssessmentTypeSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Kontroldarbs', 'slug' => 'control-work', 'grading_mode' => GradingMode::Points, 'sort_order' => 10],
            ['name' => 'Mājasdarbs', 'slug' => 'homework', 'grading_mode' => GradingMode::Points, 'sort_order' => 20],
            ['name' => 'Eksāmens', 'slug' => 'exam', 'grading_mode' => GradingMode::Points, 'sort_order' => 30],
            ['name' => 'Tests', 'slug' => 'quiz', 'grading_mode' => GradingMode::Points, 'sort_order' => 40],
            ['name' => 'Projekts', 'slug' => 'project', 'grading_mode' => GradingMode::Points, 'sort_order' => 50],
            ['name' => 'Ieskaite', 'slug' => 'pass-fail', 'grading_mode' => GradingMode::PassFail, 'sort_order' => 60],
        ];

        foreach ($types as $type) {
            AssessmentType::firstOrCreate(
                ['slug' => $type['slug']],
                $type,
            );
        }
    }
}
