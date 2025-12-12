<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $products = [
            'Espresso', 'Latte', 'Cappuccino', 'Americano', 'Green Tea', 'Black Tea',
            'Chocolate Cake', 'Cheesecake', 'Croissant', 'Muffin', 'Club Sandwich', 'Panini'
        ];
        return [
            'name' => $this->faker->randomElement($products),
            'description' => $this->faker->sentence,
            'stock' => $this->faker->numberBetween(1, 100),
            'price' => $this->faker->randomFloat(2, 1, 100),
            'category_id' => \App\Models\Category::factory(),
        ];
    }
}