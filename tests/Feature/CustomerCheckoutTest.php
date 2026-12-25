<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleProduct(int $stock = 10, bool $isActive = true, float $price = 25000): Product
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Teh Meniran Alami',
            'slug' => 'teh-meniran-alami',
            'price' => $price,
            'stock' => $stock,
            'is_active' => $isActive,
        ]);
    }

    public function test_1_checkout_page_can_be_opened_if_cart_contains_item(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 2,
                    'stock' => $product->stock,
                ]
            ]
        ]);

        $response = $this->get('/checkout');

        $response->assertStatus(200)
            ->assertSee('Checkout Pesanan')
            ->assertSee('Teh Meniran Alami');
    }

    public function test_2_checkout_redirects_if_cart_is_empty(): void
    {
        $response = $this->get('/checkout');

        $response->assertRedirect('/cart')
            ->assertSessionHas('error', 'Keranjang masih kosong.');
    }

    public function test_3_checkout_validation_works(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                ]
            ]
        ]);

        $response = $this->post('/checkout', []);

        $response->assertSessionHasErrors(['name', 'phone', 'address']);
    }

    public function test_4_new_customer_is_created(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 2,
                ]
            ]
        ]);

        $payload = [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
            'address' => 'Jl. Merdeka No. 10',
            'notes' => 'Tolong titip pak satpam',
        ];

        $response = $this->post('/checkout', $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('customers', [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
        ]);
    }

    public function test_5_existing_customer_by_phone_is_reused(): void
    {
        $customer = Customer::create([
            'name' => 'Budi Lama',
            'phone' => '081234567890',
            'email' => 'lama@example.com',
            'address' => 'Alamat Lama',
        ]);

        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                ]
            ]
        ]);

        $payload = [
            'name' => 'Budi Baru',
            'phone' => '081234567890',
            'email' => 'baru@example.com',
            'address' => 'Alamat Baru',
        ];

        $this->post('/checkout', $payload);

        $this->assertEquals(1, Customer::where('phone', '081234567890')->count());
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Budi Baru',
            'address' => 'Alamat Baru',
        ]);
    }

    public function test_6_order_is_created_successfully(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 2,
                ]
            ]
        ]);

        $payload = [
            'name' => 'Siti Aminah',
            'phone' => '089876543210',
            'address' => 'Jl. Melati No. 5',
        ];

        $response = $this->post('/checkout', $payload);

        $order = Order::latest()->first();
        $response->assertRedirect("/order-success/{$order->order_number}");
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'total_amount' => 50000,
        ]);
    }

    public function test_7_order_number_format_is_correct(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                ]
            ]
        ]);

        $this->post('/checkout', [
            'name' => 'Test Format',
            'phone' => '08111111111',
            'address' => 'Jl. Test',
        ]);

        $order = Order::latest()->first();
        $this->assertMatchesRegularExpression('/^TH-\d{8}-\d{4}$/', $order->order_number);
    }

    public function test_8_initial_status_is_pending(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                ]
            ]
        ]);

        $this->post('/checkout', [
            'name' => 'Test Status',
            'phone' => '08222222222',
            'address' => 'Jl. Status',
        ]);

        $order = Order::latest()->first();
        $this->assertEquals('pending', $order->status);
    }

    public function test_9_total_amount_is_calculated_by_server(): void
    {
        $product = $this->createSampleProduct(10, true, 30000);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 3,
                ]
            ]
        ]);

        $this->post('/checkout', [
            'name' => 'Test Server Calc',
            'phone' => '08333333333',
            'address' => 'Jl. Server Calc',
        ]);

        $order = Order::latest()->first();
        $this->assertEquals(90000, $order->total_amount);
    }

    public function test_10_session_price_is_ignored(): void
    {
        $product = $this->createSampleProduct(10, true, 40000);

        // Session cart mencoba manipulasi harga 100 rupiah
        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => 100,
                    'quantity' => 2,
                ]
            ]
        ]);

        $this->post('/checkout', [
            'name' => 'Hacker Price',
            'phone' => '08444444444',
            'address' => 'Jl. Hacker',
        ]);

        $order = Order::latest()->first();
        // Server harus menggunakan harga DB 40.000 x 2 = 80.000
        $this->assertEquals(80000, $order->total_amount);
    }

    public function test_11_database_price_is_used(): void
    {
        $product = $this->createSampleProduct(10, true, 15000);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => 5000,
                    'quantity' => 1,
                ]
            ]
        ]);

        $this->post('/checkout', [
            'name' => 'Test DB Price',
            'phone' => '08555555555',
            'address' => 'Jl. DB Price',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'price' => 15000,
            'subtotal' => 15000,
        ]);
    }

    public function test_12_stock_is_not_reduced(): void
    {
        $product = $this->createSampleProduct(15, true, 20000);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 5,
                ]
            ]
        ]);

        $this->post('/checkout', [
            'name' => 'Test Stock Untouched',
            'phone' => '08666666666',
            'address' => 'Jl. Stock Untouched',
        ]);

        // Stok DB tetap 15
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 15,
        ]);
    }

    public function test_13_cart_is_cleared_after_successful_checkout(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                ]
            ]
        ]);

        $this->post('/checkout', [
            'name' => 'Test Clear Cart',
            'phone' => '08777777777',
            'address' => 'Jl. Clear Cart',
        ]);

        $this->assertNull(session('cart'));
    }

    public function test_14_cart_is_not_cleared_when_checkout_fails(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                ]
            ]
        ]);

        // Submit form tanpa alamat (validasi gagal)
        $this->post('/checkout', [
            'name' => 'Test Gagal',
            'phone' => '08888888888',
        ]);

        $this->assertNotNull(session('cart'));
    }

    public function test_15_inactive_product_is_rejected(): void
    {
        $product = $this->createSampleProduct(10, false, 20000); // Nonaktif

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                ]
            ]
        ]);

        $response = $this->post('/checkout', [
            'name' => 'Test Nonaktif',
            'phone' => '08999999999',
            'address' => 'Jl. Nonaktif',
        ]);

        $response->assertRedirect('/cart')
            ->assertSessionHas('error', "Produk '{$product->name}' sudah tidak aktif.");
    }

    public function test_16_quantity_exceeding_stock_is_rejected(): void
    {
        $product = $this->createSampleProduct(3, true, 20000); // Stock 3

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 5, // Diminta 5
                ]
            ]
        ]);

        $response = $this->post('/checkout', [
            'name' => 'Test Overstock',
            'phone' => '081212121212',
            'address' => 'Jl. Overstock',
        ]);

        $response->assertRedirect('/cart')
            ->assertSessionHas('error', "Stok produk '{$product->name}' hanya tersisa 3.");
    }

    public function test_17_success_page_can_be_opened(): void
    {
        $order = Order::create([
            'order_number' => 'TH-20260810-0088',
            'status' => 'pending',
            'total_amount' => 50000,
            'ordered_at' => now(),
        ]);

        $response = $this->get("/order-success/{$order->order_number}");

        $response->assertStatus(200)
            ->assertSee('Pesanan Berhasil Dibuat!')
            ->assertSee('TH-20260810-0088');
    }

    public function test_18_order_tracking_works(): void
    {
        $order = Order::create([
            'order_number' => 'TH-20260810-0077',
            'status' => 'pending',
            'total_amount' => 45000,
            'ordered_at' => now(),
        ]);

        $response = $this->get('/track-order?order_number=TH-20260810-0077');

        $response->assertStatus(200)
            ->assertSee('TH-20260810-0077')
            ->assertSee('Menunggu Konfirmasi');
    }

    public function test_19_order_tracking_for_non_existent_order_shows_error(): void
    {
        $response = $this->get('/track-order?order_number=TH-00000000-0000');

        $response->assertStatus(200)
            ->assertSee('Pesanan tidak ditemukan.');
    }

    public function test_20_order_status_is_displayed_with_correct_indonesian_label(): void
    {
        $order = Order::create([
            'order_number' => 'TH-20260810-0066',
            'status' => 'completed',
            'total_amount' => 100000,
            'ordered_at' => now(),
        ]);

        $response = $this->get('/track-order?order_number=TH-20260810-0066');

        $response->assertStatus(200)
            ->assertSee('Pesanan Selesai');
    }

    public function test_21_checkout_with_pickup_service_saves_service_type(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                    'stock' => $product->stock,
                ]
            ]
        ]);

        $response = $this->post('/checkout', [
            'service_type' => 'pickup',
            'name' => 'Budi Ambil Toko',
            'phone' => '081234567891',
            'email' => 'budi@test.com',
            'notes' => 'Siap ambil jam 11 siang',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'service_type' => 'pickup',
            'status' => 'pending',
        ]);
    }

    public function test_22_checkout_with_delivery_service_requires_address(): void
    {
        $product = $this->createSampleProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                    'stock' => $product->stock,
                ]
            ]
        ]);

        // Attempt delivery without address
        $response = $this->post('/checkout', [
            'service_type' => 'delivery',
            'name' => 'Rina Antar',
            'phone' => '081234567892',
            'address' => '',
        ]);

        $response->assertSessionHasErrors('address');

        // Submit delivery with address
        $responseSuccess = $this->post('/checkout', [
            'service_type' => 'delivery',
            'name' => 'Rina Antar',
            'phone' => '081234567892',
            'address' => 'Jl. Herbal Raya No. 45, Jakarta Selatan',
        ]);

        $responseSuccess->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'service_type' => 'delivery',
        ]);
    }
}

