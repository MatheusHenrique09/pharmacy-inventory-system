<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => 'Medicamento '.fake()->unique()->word(),
            'manufacturer' => 'Lab '.fake()->lastName(),
            'batch' => fake()->bothify('LOTE-####'),
            'expiration_date' => today()->addYear(),
            'quantity' => 50,
            'min_quantity' => 10,
            'price' => fake()->randomFloat(2, 1, 100),
        ];
    }
}
