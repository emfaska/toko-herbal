<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerApiTest extends TestCase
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

    public function test_customer_endpoints_require_authentication(): void
    {
        $response = $this->getJson('/api/customers');
        $response->assertStatus(401);
    }

    public function test_can_list_customers_with_token(): void
    {
        $token = $this->createAdminToken();
        Customer::create(['name' => 'Budi', 'phone' => '08123456789']);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/customers');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_can_create_customer(): void
    {
        $token = $this->createAdminToken();
        $payload = [
            'name' => 'Siti',
            'phone' => '08987654321',
            'email' => 'siti@example.com',
            'address' => 'Jl. Herbal No. 12',
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/customers', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Siti')
            ->assertJsonPath('data.phone', '08987654321');

        $this->assertDatabaseHas('customers', [
            'name' => 'Siti',
            'phone' => '08987654321',
        ]);
    }

    public function test_can_update_customer(): void
    {
        $token = $this->createAdminToken();
        $customer = Customer::create(['name' => 'Budi Lama', 'phone' => '0811111']);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/customers/{$customer->id}", [
                'name' => 'Budi Baru',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Budi Baru');
    }

    public function test_can_delete_customer(): void
    {
        $token = $this->createAdminToken();
        $customer = Customer::create(['name' => 'Hapus', 'phone' => '0822222']);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/customers/{$customer->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }
}
