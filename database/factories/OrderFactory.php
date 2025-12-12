<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition()
    {
        return [
            'invoice' => 'INV-' . $this->faker->unique()->numberBetween(1000, 9999),
            'customer_id' => \App\Models\Customer::factory(),
            'user_id' => \App\Models\User::factory(),
            'total' => $this->faker->randomFloat(2, 10, 500),
        ];
    }
}