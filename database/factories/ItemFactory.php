<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word() . ' ' . fake()->word(),
            'description' => fake()->sentence(),
            'type' => fake()->randomElement(['Wapen', 'Armor', 'Accessoire']),
            'rarity' => fake()->randomElement(['Algemeen', 'Zeldzaam', 'Episch', 'Legendarisch']),
            'power' => fake()->numberBetween(0, 100),
            'speed' => fake()->numberBetween(0, 50),
            'durability' => fake()->numberBetween(0, 150),
            'magic_property' => fake()->optional()->word(),
            'required_level' => fake()->numberBetween(1, 50),
        ];
    }
}
