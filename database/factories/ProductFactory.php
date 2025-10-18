<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'nombre' => $this->faker->words(3, true),
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-####')),
            'precio' => $this->faker->randomFloat(2, 1, 500),
            'stock' => $this->faker->numberBetween(0, 200),
            'activo' => $this->faker->boolean(90),
        ];
    }
}
