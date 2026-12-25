<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminToken(): string
    {
        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
        ]);

        return $user->createToken('test-token')->plainTextToken;
    }

    public function test_can_list_products_publicly_with_filters(): void
    {
        $cat1 = Category::create(['name' => 'Kategori 1', 'slug' => 'kategori-1']);
        $cat2 = Category::create(['name' => 'Kategori 2', 'slug' => 'kategori-2']);

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Teh Herbal Alpha',
            'slug' => 'teh-herbal-alpha',
            'price' => 10000,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $cat2->id,
            'name' => 'Jamu Beta',
            'slug' => 'jamu-beta',
            'price' => 20000,
            'stock' => 5,
            'is_active' => false,
        ]);

        // Filter search
        $response = $this->getJson('/api/products?search=Alpha');
        $response->assertStatus(200)->assertJsonCount(1, 'data');

        // Filter category_id
        $responseCat = $this->getJson("/api/products?category_id={$cat2->id}");
        $responseCat->assertStatus(200)->assertJsonCount(1, 'data');
    }

    public function test_creating_product_requires_auth(): void
    {
        $category = Category::create(['name' => 'General', 'slug' => 'general']);

        $response = $this->postJson('/api/products', [
            'category_id' => $category->id,
            'name' => 'Produk Without Auth',
            'price' => 10000,
            'stock' => 5,
        ]);

        $response->assertStatus(401);
    }

    public function test_can_create_product_with_token(): void
    {
        $token = $this->createAdminToken();
        $category = Category::create(['name' => 'General', 'slug' => 'general']);

        $payload = [
            'category_id' => $category->id,
            'name' => 'Madu Murni',
            'sku' => 'MD-001',
            'price' => 50000,
            'stock' => 20,
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/products', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Madu Murni')
            ->assertJsonPath('data.price', 50000);

        $this->assertDatabaseHas('products', [
            'name' => 'Madu Murni',
            'sku' => 'MD-001',
        ]);
    }

    public function test_can_update_product(): void
    {
        $token = $this->createAdminToken();
        $category = Category::create(['name' => 'General', 'slug' => 'general']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Lama',
            'slug' => 'produk-lama',
            'price' => 10000,
            'stock' => 10,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/products/{$product->id}", [
                'name' => 'Produk Update',
                'price' => 15000,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Produk Update')
            ->assertJsonPath('data.price', 15000);
    }

    public function test_can_delete_product(): void
    {
        $token = $this->createAdminToken();
        $category = Category::create(['name' => 'General', 'slug' => 'general']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Dihapus',
            'slug' => 'dihapus',
            'price' => 5000,
            'stock' => 1,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
