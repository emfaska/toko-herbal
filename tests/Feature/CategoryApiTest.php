<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CategoryApiTest extends TestCase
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

    public function test_can_list_categories_publicly(): void
    {
        Category::create(['name' => 'Kategori A', 'slug' => 'kategori-a']);

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'slug', 'description', 'is_active', 'created_at', 'updated_at'],
                ],
            ]);
    }

    public function test_creating_category_requires_auth(): void
    {
        $response = $this->postJson('/api/categories', ['name' => 'Tanpa Auth']);
        $response->assertStatus(401);
    }

    public function test_can_create_category_with_token(): void
    {
        $token = $this->createAdminToken();

        $payload = [
            'name' => 'Minuman Sehat',
            'description' => 'Kategori minuman sehat',
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/categories', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Minuman Sehat')
            ->assertJsonPath('data.slug', 'minuman-sehat');

        $this->assertDatabaseHas('categories', [
            'name' => 'Minuman Sehat',
            'slug' => 'minuman-sehat',
        ]);
    }

    public function test_can_update_category(): void
    {
        $token = $this->createAdminToken();

        $category = Category::create([
            'name' => 'Kategori Lama',
            'slug' => 'kategori-lama',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/categories/{$category->id}", [
                'name' => 'Kategori Baru',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Kategori Baru');
    }

    public function test_can_delete_category(): void
    {
        $token = $this->createAdminToken();

        $category = Category::create([
            'name' => 'Untuk Dihapus',
            'slug' => 'untuk-dihapus',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
