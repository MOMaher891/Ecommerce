<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_endpoint_returns_hierarchical_data(): void
    {
        $parent = Category::create(['name' => 'Men', 'slug' => 'men']);
        Category::create(['name' => 'Shirts', 'slug' => 'shirts', 'parent_id' => $parent->id]);

        $response = $this->getJson('/api/v1/categories');

        $response->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => ['id', 'name', 'slug', 'children'],
                ],
                'errors',
            ]);
    }

    public function test_products_endpoint_returns_envelope_and_filtering_works(): void
    {
        $category = Category::create(['name' => 'Tailoring', 'slug' => 'tailoring']);

        $p1 = Product::create([
            'category_id' => $category->id,
            'name' => 'Pleated Linen Trouser',
            'slug' => 'pleated-linen-trouser',
            'sku' => 'PLT-001',
            'price' => 190.00,
            'stock_quantity' => 20,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $p1->id,
            'size' => 'L',
            'color_name' => 'Noir',
            'stock_quantity' => 10,
        ]);

        $p2 = Product::create([
            'category_id' => $category->id,
            'name' => 'Silk Scarf',
            'slug' => 'silk-scarf',
            'sku' => 'SS-002',
            'price' => 50.00,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        // Filter by size L
        $response = $this->getJson('/api/v1/products?size=L');

        $response->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonCount(1, 'data.items')
            ->assertJsonPath('data.items.0.sku', 'PLT-001');

        // Test product detail
        $detail = $this->getJson('/api/v1/products/pleated-linen-trouser');
        $detail->assertStatus(200)
            ->assertJsonPath('data.name', 'Pleated Linen Trouser')
            ->assertJsonPath('data.available_sizes.0', 'L');
    }
}
