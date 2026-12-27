<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        return ['user_id' => User::factory(), 'event_id' => Event::factory(), 'price' => 100, 'quantity' => 1, 'paid_at' => now()];
    }

    public function unpaid(): static
    {
        return $this->state(['paid_at' => null]);
    }
}
