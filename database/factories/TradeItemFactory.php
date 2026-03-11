<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Trade;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TradeItem>
 */
class TradeItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $trade = Trade::factory();

        return [
            'trade_id' => $trade,
            'offered_by' => User::factory(),
            'item_id' => Item::factory(),
            'quantity' => fake()->numberBetween(1, 5),
        ];
    }
}
