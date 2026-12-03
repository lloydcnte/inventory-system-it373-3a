<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'     => ucfirst(fake()->words(2, true)),
            'category' => fake()->randomElement(Item::CATEGORIES),
            'quantity' => fake()->numberBetween(0, 100),
            'price'    => fake()->randomFloat(2, 10, 5000),
        ];
    }
}
