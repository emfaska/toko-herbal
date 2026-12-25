<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_1_home_page_can_be_opened(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Agency Herbal')
            ->assertSee('Solusi Kesehatan Herbal Keluarga Indonesia');
    }

    public function test_2_product_listing_can_be_opened(): void
    {
        $category = Category::create(['name' => 'Minuman Herbal', 'slug' => 'minuman-herbal', 'is_active' => true]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Teh Jahe Merah',
            'slug' => 'teh-jahe-merah',
            'price' => 20000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $response = $this->get('/products');

        $response->assertStatus(200)
            ->assertSee('Katalog Produk Herbal')
            ->assertSee('Teh Jahe Merah');
    }

    public function test_3_product_search_works(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Kunyit Asam Segar',
            'slug' => 'kunyit-asam-segar',
            'price' => 15000,
            'stock' => 10,
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Madu Murni',
            'slug' => 'madu-murni',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $response = $this->get('/products?search=kunyit');

        $response->assertStatus(200)
            ->assertSee('Kunyit Asam Segar')
            ->assertDontSee('Madu Murni');
    }

    public function test_4_category_filter_works(): void
    {
        $cat1 = Category::create(['name' => 'Jamu', 'slug' => 'jamu', 'is_active' => true]);
        $cat2 = Category::create(['name' => 'Suplemen', 'slug' => 'suplemen', 'is_active' => true]);

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Jamu Beras Kencur',
            'slug' => 'jamu-beras-kencur',
            'price' => 12000,
            'stock' => 10,
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $cat2->id,
            'name' => 'Kapsul Habbatussauda',
            'slug' => 'kapsul-habbatussauda',
            'price' => 45000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $response = $this->get("/products?category_id={$cat1->id}");

        $response->assertStatus(200)
            ->assertSee('Jamu Beras Kencur')
            ->assertDontSee('Kapsul Habbatussauda');
    }

    public function test_5_product_detail_can_be_opened(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Madu Hutan Riau',
            'slug' => 'madu-hutan-riau',
            'description' => 'Madu murni dari hutan Riau.',
            'price' => 85000,
            'stock' => 20,
            'is_active' => true,
        ]);

        $response = $this->get("/products/{$product->slug}");

        $response->assertStatus(200)
            ->assertSee('Madu Hutan Riau')
            ->assertSee('Madu murni dari hutan Riau.');
    }

    public function test_6_inactive_product_returns_404(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Nonaktif',
            'slug' => 'produk-nonaktif',
            'price' => 10000,
            'stock' => 5,
            'is_active' => false,
        ]);

        $response = $this->get("/products/{$product->slug}");

        $response->assertStatus(404);
    }

    public function test_7_add_to_cart_works(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Teh Meniran',
            'slug' => 'teh-meniran',
            'price' => 25000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $response = $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertSessionHas('cart');
        $cart = session('cart');

        $this->assertArrayHasKey($product->id, $cart);
        $this->assertEquals(2, $cart[$product->id]['quantity']);
    }

    public function test_8_cart_quantity_increments(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Teh Meniran',
            'slug' => 'teh-meniran',
            'price' => 25000,
            'stock' => 10,
            'is_active' => true,
        ]);

        // Add 2
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);
        // Add 3 more
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 3]);

        $cart = session('cart');
        $this->assertEquals(5, $cart[$product->id]['quantity']);
    }

    public function test_9_update_cart_works(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Teh Meniran',
            'slug' => 'teh-meniran',
            'price' => 25000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);

        $response = $this->patch("/cart/{$product->id}", ['quantity' => 4]);

        $cart = session('cart');
        $this->assertEquals(4, $cart[$product->id]['quantity']);
    }

    public function test_10_remove_cart_works(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Teh Meniran',
            'slug' => 'teh-meniran',
            'price' => 25000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);

        $response = $this->delete("/cart/{$product->id}");

        $cart = session('cart');
        $this->assertArrayNotHasKey($product->id, $cart);
    }

    public function test_11_empty_cart_displays_correctly(): void
    {
        $response = $this->get('/cart');

        $response->assertStatus(200)
            ->assertSee('Tidak ada produk di keranjang.')
            ->assertSee('Kembali ke Produk');
    }

    public function test_12_cart_badge_displays_total_quantity(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);
        $p1 = Product::create(['category_id' => $category->id, 'name' => 'P1', 'slug' => 'p1', 'price' => 10000, 'stock' => 10, 'is_active' => true]);
        $p2 = Product::create(['category_id' => $category->id, 'name' => 'P2', 'slug' => 'p2', 'price' => 20000, 'stock' => 10, 'is_active' => true]);

        $this->post('/cart/add', ['product_id' => $p1->id, 'quantity' => 3]);
        $this->post('/cart/add', ['product_id' => $p2->id, 'quantity' => 2]);

        $response = $this->get('/cart');

        $response->assertStatus(200)
            ->assertSee('5 item');
    }

    public function test_13_product_with_stock_0_cannot_be_added(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Habis',
            'slug' => 'produk-habis',
            'price' => 30000,
            'stock' => 0,
            'is_active' => true,
        ]);

        $response = $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertSessionHas('error', 'Stok produk habis.');
        $cart = session('cart', []);
        $this->assertArrayNotHasKey($product->id, $cart);
    }

    public function test_14_homepage_displays_store_location_and_google_maps_link(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Lokasi Agency Herbal')
            ->assertSee('📍 Buka di Google Maps')
            ->assertSee('https://maps.app.goo.gl/53hH7WJtpQim59wA7', false)
            ->assertSee('maps.google.com/maps', false);
    }

    public function test_15_homepage_displays_whatsapp_contact_and_chat_link(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('0878-6118-3548')
            ->assertSee('Chat WhatsApp')
            ->assertSee('https://wa.me/6287861183548', false);
    }

    public function test_16_homepage_displays_operational_hours_and_sunday_closed(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Jam Operasional')
            ->assertSee('Senin')
            ->assertSee('09.00–19.00')
            ->assertSee('Sabtu')
            ->assertSee('Minggu')
            ->assertSee('Tutup');
    }

    public function test_17_homepage_displays_three_services(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Layanan Kami')
            ->assertSee('Belanja di Toko')
            ->assertSee('Pesan & Ambil di Toko')
            ->assertSee('Pesan Antar');
    }

    public function test_18_homepage_limits_featured_products_to_4_in_single_row(): void
    {
        $category = Category::create(['name' => 'Herbal', 'slug' => 'herbal', 'is_active' => true]);

        for ($i = 1; $i <= 8; $i++) {
            Product::create([
                'category_id' => $category->id,
                'name' => "Herbal Item {$i}",
                'slug' => "herbal-item-{$i}",
                'price' => 10000 * $i,
                'stock' => 10,
                'is_active' => true,
            ]);
        }

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Herbal Item 8')
            ->assertSee('Herbal Item 7')
            ->assertSee('Herbal Item 6')
            ->assertSee('Herbal Item 5')
            // Items older than the top 4 latest should not appear in the homepage 1-row featured list
            ->assertDontSee('Herbal Item 4')
            ->assertDontSee('Herbal Item 1');
    }

    public function test_19_categories_section_appears_before_featured_products(): void
    {
        $category = Category::create(['name' => 'Kategori Herbal Utama', 'slug' => 'kategori-herbal-utama', 'is_active' => true]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Jamu Spesial',
            'slug' => 'produk-jamu-spesial',
            'price' => 25000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $response = $this->get('/');
        $content = $response->getContent();

        $categoryPos = strpos($content, 'Kategori Pilihan');
        $productsPos = strpos($content, 'Produk Terbaru');

        $this->assertNotFalse($categoryPos);
        $this->assertNotFalse($productsPos);
        $this->assertLessThan($productsPos, $categoryPos, 'Section Kategori harus berada sebelum section Produk Terbaru.');
    }

    public function test_20_admin_manual_store_status_override_works(): void
    {
        \Illuminate\Support\Facades\Cache::forever('store_status_override', 'closed');

        $response = $this->get('/');
        $response->assertStatus(200)
            ->assertSee('Tutup sekarang');

        \Illuminate\Support\Facades\Cache::forever('store_status_override', 'open');

        $response = $this->get('/');
        $response->assertStatus(200)
            ->assertSee('Buka sekarang');

        \Illuminate\Support\Facades\Cache::forget('store_status_override');
    }
}

