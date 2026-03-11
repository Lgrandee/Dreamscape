<?php

namespace Database\Factories;

use App\Models\Trade;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trade>
 */
class TradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sender = User::factory();
        $receiver = User::factory();

        return [
            'sender_id' => $sender,
            'receiver_id' => $receiver,
            'status' => fake()->randomElement(['In afwachting', 'Voltooid', 'Geweigerd']),
            'completed_at' => fake()->optional()->dateTime(),
        ];
    }
}
