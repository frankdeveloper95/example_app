<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::factory()
            ->count(5)
            ->has(Product::factory()->count(8), 'productos')
            ->create();
    }
}
