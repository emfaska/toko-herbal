<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_order_without_authentication(): void
    {
        $category = Category::create(['name' => 'General', 'slug' => 'general']);
        $product1 = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Real A',
            'slug' => 'produk-real-a',
            'price' => 10000,
            'stock' => 50,
        ]);

        $payload = [
            'notes' => 'Tanpa Auth Customer',
            'items' => [
                [
                    'product_id' => $product1->id,
                    'quantity' => 2,
                ],
            ],
        ];

        $response = $this->postJson('/api/orders', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.total_amount', 20000)
            ->assertJsonPath('data.status', 'pending');
    }

    public function test_customer_submitted_price_is_ignored(): void
    {
        $category = Category::create(['name' => 'General', 'slug' => 'general']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Madu Original',
            'slug' => 'madu-original',
            'price' => 50000, // Harga asli DB: 50.000
            'stock' => 20,
        ]);

        $payload = [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                    'price' => 1000, // Customer mencoba manipulasi harga 1.000
                ],
            ],
        ];

        $response = $this->postJson('/api/orders', $payload);

        // Server harus mengabaikan harga 1.000 dan menggunakan 50.000 -> Total = 100.000
        $response->assertStatus(201)
            ->assertJsonPath('data.total_amount', 100000);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'price' => 50000,
            'subtotal' => 100000,
        ]);
    }

    public function test_stock_does_not_change_on_pending_order(): void
    {
        $category = Category::create(['name' => 'General', 'slug' => 'general']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Jahe Merah',
            'slug' => 'jahe-merah',
            'price' => 15000,
            'stock' => 30,
        ]);

        $payload = [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 5,
                ],
            ],
        ];

        $this->postJson('/api/orders', $payload)->assertStatus(201);

        // Stock tetap 30 (belum berkurang karena status pending)
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 30,
        ]);
    }

    public function test_transaction_rollback_when_item_fails(): void
    {
        $category = Category::create(['name' => 'General', 'slug' => 'general']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kunyit Asam',
            'slug' => 'kunyit-asam',
            'price' => 12000,
            'stock' => 10,
        ]);

        $initialOrdersCount = Order::count();

        // Mengirimkan product_id yang tidak ada di database
        $response = $this->postJson('/api/orders', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
                ['product_id' => 999999, 'quantity' => 1],
            ],
        ]);

        $response->assertStatus(422);

        // Tidak boleh ada order yang tersimpan di DB
        $this->assertEquals($initialOrdersCount, Order::count());
    }

    public function test_admin_order_list_requires_authentication(): void
    {
        $response = $this->getJson('/api/orders');
        $response->assertStatus(401);

        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $authResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/orders');

        $authResponse->assertStatus(200);
    }

    public function test_admin_can_update_order_status(): void
    {
        $order = Order::create([
            'order_number' => 'TH-20260810-0099',
            'status' => 'pending',
            'total_amount' => 50000,
            'ordered_at' => now(),
        ]);

        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/orders/{$order->id}", [
                'status' => 'confirmed',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'confirmed');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_api_order_creation_stores_service_type(): void
    {
        $category = Category::create(['name' => 'General', 'slug' => 'general']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kapsul Jahe',
            'slug' => 'kapsul-jahe',
            'price' => 30000,
            'stock' => 20,
        ]);

        $response = $this->postJson('/api/orders', [
            'service_type' => 'delivery',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.service_type', 'delivery');

        $this->assertDatabaseHas('orders', [
            'service_type' => 'delivery',
        ]);
    }

    public function test_store_status_public_and_admin_endpoints(): void
    {
        // Public GET endpoint
        $getResponse = $this->getJson('/api/store-status');
        $getResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'data' => ['is_open', 'mode', 'schedule', 'timezone', 'current_time'],
            ]);

        // Admin POST update endpoint
        $user = User::create([
            'name' => 'Admin Store',
            'email' => 'admin_store@test.com',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createToken('admin-token')->plainTextToken;

        // Admin forces store to closed
        $postResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/store-status', ['mode' => 'closed']);

        $postResponse->assertStatus(200)
            ->assertJsonPath('data.mode', 'manual_closed')
            ->assertJsonPath('data.is_open', false);

        // Admin reverts to auto
        $autoResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/store-status', ['mode' => 'auto']);

        $autoResponse->assertStatus(200)
            ->assertJsonPath('data.mode', 'auto');
    }
}

