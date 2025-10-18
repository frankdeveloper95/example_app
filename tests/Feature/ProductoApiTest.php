<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_un_producto_valido(): void
    {
        $categoria = Categoria::factory()->create();

        $payload = [
            'categoria_id' => $categoria->id,
            'nombre' => 'Laptop HP',
            'descripcion' => 'Descripción del producto de prueba',
            'precio' => 1500.50,
            'sku' => 'SKU-2345',
            'stock' => 8,
            'activo' => true
        ];
        $res = $this->postJson('/api/product/save', $payload);
        $res->assertCreated()
            ->assertJsonFragment([
                'nombre' => 'Laptop HP',
                'sku' => 'SKU-2345',
            ]);
        $this->assertDatabaseHas('products', ['sku' => 'SKU-2345']);
    }

    // funcion para validar los datos requeridos y otra para listar los productos
}

