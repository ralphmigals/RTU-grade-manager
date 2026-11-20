<?php

namespace Database\Factories;

use App\CalendarSourceType;
use App\Models\CalendarSource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CalendarSource>
 */
class CalendarSourceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true).' kalendārs',
            'source_type' => fake()->randomElement(CalendarSourceType::cases()),
            'imported_at' => now(),
        ];
    }
}
