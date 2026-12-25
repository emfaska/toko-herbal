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

class OrderReceiptApiTest extends TestCase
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

    private function createSampleOrder(array $options = []): array
    {
        $customer = Customer::create([
            'name'    => 'Budi Santoso',
            'phone'   => '08123456789',
            'address' => 'Kediri',
            'email'   => 'budi@gmail.com',
        ]);

        $order = Order::create([
            'customer_id'  => $customer->id,
            'order_number' => 'TH-20260811-RECEIPT',
            'status'       => $options['status'] ?? 'confirmed',
            'total_amount' => $options['total_amount'] ?? 65000,
            'ordered_at'   => now(),
        ]);

        $item1 = OrderItem::create([
            'order_id'     => $order->id,
            'product_name' => 'Teh Meniran Alami',
            'price'        => 25000,
            'quantity'     => 2,
            'subtotal'     => 50000,
            'is_available' => $options['item1_available'] ?? true,
        ]);

        $item2 = OrderItem::create([
            'order_id'     => $order->id,
            'product_name' => 'Jamu Kunyit Asam',
            'price'        => 15000,
            'quantity'     => 1,
            'subtotal'     => 15000,
            'is_available' => $options['item2_available'] ?? true,
        ]);

        return [$order, $customer, $item1, $item2];
    }

    /** @test */
    public function receipt_endpoint_accessible_by_authenticated_admin(): void
    {
        [$order] = $this->createSampleOrder();

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson("/api/orders/{$order->id}/receipt");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.order_number', 'TH-20260811-RECEIPT');
    }

    /** @test */
    public function unauthorized_receipt_request_returns_401(): void
    {
        [$order] = $this->createSampleOrder();

        $response = $this->getJson("/api/orders/{$order->id}/receipt");
        $response->assertStatus(401);
    }

    /** @test */
    public function receipt_order_not_found_returns_404(): void
    {
        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/orders/999999/receipt');

        $response->assertStatus(404);
    }

    /** @test */
    public function receipt_includes_customer_and_items_data(): void
    {
        [$order, $customer] = $this->createSampleOrder();

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson("/api/orders/{$order->id}/receipt");

        $response->assertStatus(200)
            ->assertJsonPath('data.customer.name', 'Budi Santoso')
            ->assertJsonPath('data.customer.phone', '08123456789')
            ->assertJsonPath('data.customer.address', 'Kediri')
            ->assertJsonPath('data.items.0.name', 'Teh Meniran Alami')
            ->assertJsonPath('data.items.0.price', 25000.0)
            ->assertJsonPath('data.items.0.quantity', 2)
            ->assertJsonPath('data.items.0.subtotal', 50000.0)
            ->assertJsonPath('data.items.0.is_available', true);
    }

    /** @test */
    public function receipt_total_amount_excludes_unavailable_items(): void
    {
        // item1 available (50000), item2 NOT available (15000)
        [$order] = $this->createSampleOrder([
            'item1_available' => true,
            'item2_available' => false,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson("/api/orders/{$order->id}/receipt");

        $response->assertStatus(200)
            ->assertJsonPath('data.total_amount', 50000.0)
            ->assertJsonPath('data.items.1.is_available', false);
    }

    /** @test */
    public function receipt_with_all_items_unavailable_has_zero_total(): void
    {
        [$order] = $this->createSampleOrder([
            'item1_available' => false,
            'item2_available' => false,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson("/api/orders/{$order->id}/receipt");

        $response->assertStatus(200)
            ->assertJsonPath('data.total_amount', 0.0);
    }
}
