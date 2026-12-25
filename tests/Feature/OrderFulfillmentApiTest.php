<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderFulfillmentApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@test.com',
            'password' => Hash::make('password123'),
        ]);

        $this->token = $this->admin->createToken('test-token')->plainTextToken;
    }

    private function makeOrderWithItems(array $itemOverrides = []): array
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal']);

        $product1 = Product::create([
            'category_id' => $category->id,
            'name'        => 'Teh Meniran',
            'slug'        => 'teh-meniran',
            'price'       => 25000,
            'stock'       => 50,
        ]);

        $product2 = Product::create([
            'category_id' => $category->id,
            'name'        => 'Jamu Kunyit',
            'slug'        => 'jamu-kunyit',
            'price'       => 15000,
            'stock'       => 30,
        ]);

        $order = Order::create([
            'order_number' => 'TH-20260811-TEST',
            'status'       => 'pending',
            'total_amount' => 65000,
            'ordered_at'   => now(),
        ]);

        $item1 = OrderItem::create(array_merge([
            'order_id'     => $order->id,
            'product_id'   => $product1->id,
            'product_name' => $product1->name,
            'price'        => 25000,
            'quantity'     => 2,
            'subtotal'     => 50000,
            'is_available' => true,
        ], $itemOverrides['item1'] ?? []));

        $item2 = OrderItem::create(array_merge([
            'order_id'     => $order->id,
            'product_id'   => $product2->id,
            'product_name' => $product2->name,
            'price'        => 15000,
            'quantity'     => 1,
            'subtotal'     => 15000,
            'is_available' => true,
        ], $itemOverrides['item2'] ?? []));

        return [$order, $item1, $item2];
    }

    /** @test */
    public function test_order_item_has_is_available_field_in_response(): void
    {
        [$order] = $this->makeOrderWithItems();

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson("/api/orders/{$order->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.order_items.0.is_available', true);
    }

    /** @test */
    public function test_fulfillment_all_available_sets_status_confirmed(): void
    {
        [$order, $item1, $item2] = $this->makeOrderWithItems();

        $payload = [
            'items' => [
                ['order_item_id' => $item1->id, 'is_available' => true],
                ['order_item_id' => $item2->id, 'is_available' => true],
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/orders/{$order->id}", $payload);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'confirmed')
            ->assertJsonPath('data.total_amount', 65000.0);

        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => 'confirmed',
        ]);
    }

    /** @test */
    public function test_fulfillment_partially_available_sets_status_partially_fulfilled(): void
    {
        [$order, $item1, $item2] = $this->makeOrderWithItems();

        $payload = [
            'items' => [
                ['order_item_id' => $item1->id, 'is_available' => true],
                ['order_item_id' => $item2->id, 'is_available' => false],
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/orders/{$order->id}", $payload);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'partially_fulfilled')
            ->assertJsonPath('data.total_amount', 50000.0); // hanya item1 = 50000

        $this->assertDatabaseHas('order_items', [
            'id'           => $item2->id,
            'is_available' => false,
        ]);
    }

    /** @test */
    public function test_fulfillment_all_unavailable_sets_status_cancelled(): void
    {
        [$order, $item1, $item2] = $this->makeOrderWithItems();

        $payload = [
            'items' => [
                ['order_item_id' => $item1->id, 'is_available' => false],
                ['order_item_id' => $item2->id, 'is_available' => false],
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/orders/{$order->id}", $payload);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'cancelled')
            ->assertJsonPath('data.total_amount', 0.0);
    }

    /** @test */
    public function test_fulfillment_total_recalculated_correctly(): void
    {
        [$order, $item1, $item2] = $this->makeOrderWithItems();

        // item1 = 25000 x 2 = 50000 (available)
        // item2 = 15000 x 1 = 15000 (not available)
        // expected total = 50000

        $payload = [
            'items' => [
                ['order_item_id' => $item1->id, 'is_available' => true],
                ['order_item_id' => $item2->id, 'is_available' => false],
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/orders/{$order->id}", $payload);

        $response->assertStatus(200);

        $this->assertDatabaseHas('orders', [
            'id'           => $order->id,
            'total_amount' => 50000,
        ]);
    }

    /** @test */
    public function test_fulfillment_requires_authentication(): void
    {
        [$order, $item1] = $this->makeOrderWithItems();

        $payload = [
            'items' => [
                ['order_item_id' => $item1->id, 'is_available' => true],
            ],
        ];

        $response = $this->putJson("/api/orders/{$order->id}", $payload);
        $response->assertStatus(401);
    }

    /** @test */
    public function test_fulfillment_validates_order_item_id_exists(): void
    {
        [$order] = $this->makeOrderWithItems();

        $payload = [
            'items' => [
                ['order_item_id' => 99999, 'is_available' => true],
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/orders/{$order->id}", $payload);

        $response->assertStatus(422);
    }

    /** @test */
    public function test_backward_compatible_status_only_update_still_works(): void
    {
        [$order] = $this->makeOrderWithItems();

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/orders/{$order->id}", [
                'status' => 'confirmed',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'confirmed');

        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => 'confirmed',
        ]);
    }

    /** @test */
    public function test_existing_orders_have_is_available_default_true(): void
    {
        // Pastikan item lama yang tidak ada is_available tetap aman
        [$order, $item1] = $this->makeOrderWithItems();

        $this->assertDatabaseHas('order_items', [
            'id'           => $item1->id,
            'is_available' => true,
        ]);
    }

    /** @test */
    public function test_cannot_update_item_belonging_to_another_order(): void
    {
        // Buat dua order berbeda
        [$order1, $item1] = $this->makeOrderWithItems();

        $category = Category::first() ?? Category::create(['name' => 'X', 'slug' => 'x']);
        $product  = Product::create([
            'category_id' => $category->id,
            'name'        => 'Produk Lain',
            'slug'        => 'produk-lain-' . uniqid(),
            'price'       => 10000,
            'stock'       => 5,
        ]);
        $order2 = Order::create([
            'order_number' => 'TH-TEST-CROSS-' . uniqid(),
            'status'       => 'pending',
            'total_amount' => 10000,
            'ordered_at'   => now(),
        ]);
        $itemOtherOrder = OrderItem::create([
            'order_id'     => $order2->id,
            'product_name' => 'Produk Lain',
            'price'        => 10000,
            'quantity'     => 1,
            'subtotal'     => 10000,
        ]);

        // Coba kirim item milik order2 ke update order1 — harus ditolak
        $payload = [
            'items' => [
                ['order_item_id' => $item1->id, 'is_available' => true],
                ['order_item_id' => $itemOtherOrder->id, 'is_available' => true],
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/orders/{$order1->id}", $payload);

        $response->assertStatus(422);
    }

    /** @test */
    public function test_duplicate_order_item_id_in_payload_returns_422(): void
    {
        [$order, $item1] = $this->makeOrderWithItems();

        $payload = [
            'items' => [
                ['order_item_id' => $item1->id, 'is_available' => true],
                ['order_item_id' => $item1->id, 'is_available' => false], // duplikat
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/orders/{$order->id}", $payload);

        $response->assertStatus(422);
    }
}
