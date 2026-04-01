<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $fruits = [
            'Apple', 'Banana', 'Orange', 'Strawberry', 'Kiwi', 'Mango', 'Pineapple', 'Grapes', 'Watermelon', 'Peach',
            'Pear', 'Cherry', 'Blueberry', 'Lemon', 'Lime', 'Apricot', 'Plum', 'Papaya', 'Apricot', 'Guava',
        ];

        return [
            'name' => $this->faker->unique()->randomElement($fruits),
            'description' => $this->faker->sentence,
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'supplier_id' => Supplier::factory(),
        ];
    }
}