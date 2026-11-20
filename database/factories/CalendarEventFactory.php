<?php

namespace Database\Factories;

use App\Models\CalendarEvent;
use App\Models\CalendarSource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CalendarEvent>
 */
class CalendarEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('-1 month', '+3 months');

        return [
            'user_id' => User::factory(),
            'calendar_source_id' => CalendarSource::factory(),
            'course_id' => null,
            'external_uid' => fake()->unique()->uuid(),
            'title' => fake()->sentence(3),
            'description' => fake()->optional()->sentence(),
            'location' => fake()->optional()->address(),
            'starts_at' => $startsAt,
            'ends_at' => (clone $startsAt)->modify('+1 hour'),
            'all_day' => false,
        ];
    }
}
