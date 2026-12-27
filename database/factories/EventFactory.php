<?php

namespace Database\Factories;

use App\Enums\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        $start = now()->addDays(fake()->numberBetween(2, 60))->setTime(20, 0);

        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(Category::cases()),
            'date_start' => $start,
            'date_end' => $start->copy()->addHours(2),
            'location' => fake()->city(),
            'price' => 100,
            'capacity' => 50,
        ];
    }
}
