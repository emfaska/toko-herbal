<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StoreInformationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_can_get_store_information(): void
    {
        $response = $this->getJson('/api/store-information');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.store_name', 'Agency Herbal')
            ->assertJsonPath('data.whatsapp_number', '087861183548')
            ->assertJsonPath('data.timezone', 'Asia/Jakarta')
            ->assertJsonStructure([
                'success',
                'data' => [
                    'name',
                    'store_name',
                    'tagline',
                    'whatsapp',
                    'whatsapp_number',
                    'whatsapp_formatted',
                    'whatsapp_url',
                    'address',
                    'store_address',
                    'maps_url',
                    'google_maps_url',
                    'status_mode',
                    'is_open',
                    'status_label',
                    'schedule',
                    'services',
                ]
            ]);
    }

    public function test_unauthenticated_user_cannot_update_store_information(): void
    {
        $response = $this->putJson('/api/store-information', [
            'store_name' => 'Toko Herbal Baru',
        ]);

        $response->assertStatus(401);
    }

    public function test_admin_can_update_store_information_and_settings(): void
    {
        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin_info@test.com',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createToken('admin-info-token')->plainTextToken;

        $updatePayload = [
            'store_name' => 'Agency Herbal Sejahtera',
            'tagline' => 'Solusi Herbal Alami Keluarga',
            'whatsapp_number' => '081299998888',
            'store_address' => 'Jl. Kebon Jeruk No. 88, Jakarta Barat',
            'google_maps_url' => 'https://maps.app.goo.gl/newlocation123',
            'status_mode' => 'closed',
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/store-information', $updatePayload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.store_name', 'Agency Herbal Sejahtera')
            ->assertJsonPath('data.whatsapp_number', '081299998888')
            ->assertJsonPath('data.whatsapp_formatted', '0812-9999-8888')
            ->assertJsonPath('data.address', 'Jl. Kebon Jeruk No. 88, Jakarta Barat')
            ->assertJsonPath('data.maps_url', 'https://maps.app.goo.gl/newlocation123')
            ->assertJsonPath('data.status_mode', 'closed')
            ->assertJsonPath('data.is_open', false);

        // Verify website homepage dynamically reads updated store info
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200)
            ->assertSee('Agency Herbal Sejahtera')
            ->assertSee('0812-9999-8888')
            ->assertSee('https://maps.app.goo.gl/newlocation123', false)
            ->assertSee('Tutup sekarang');
    }

    public function test_admin_can_set_store_mode_to_open_and_auto(): void
    {
        $user = User::create([
            'name' => 'Admin Mode Test',
            'email' => 'admin_mode@test.com',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createToken('admin-token')->plainTextToken;

        // Force open
        $openResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/store-information', [
                'mode' => 'open',
            ]);

        $openResponse->assertStatus(200)
            ->assertJsonPath('data.status_mode', 'open')
            ->assertJsonPath('data.is_open', true)
            ->assertJsonPath('data.status_label', 'Buka (Manual Admin)');

        // Revert to auto
        $autoResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/store-status', [
                'mode' => 'auto',
            ]);

        $autoResponse->assertStatus(200)
            ->assertJsonPath('data.status_mode', 'auto');
    }

    public function test_admin_can_update_operational_hours_schedule(): void
    {
        $user = User::create([
            'name' => 'Admin Schedule Test',
            'email' => 'admin_sched@test.com',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createToken('admin-token')->plainTextToken;

        $customSchedule = [
            ['day' => 'Senin', 'day_index' => 1, 'open_time' => '08:00', 'close_time' => '21:00', 'is_open' => true, 'hours_display' => '08.00–21.00'],
            ['day' => 'Selasa', 'day_index' => 2, 'open_time' => '08:00', 'close_time' => '21:00', 'is_open' => true, 'hours_display' => '08.00–21.00'],
            ['day' => 'Rabu', 'day_index' => 3, 'open_time' => '08:00', 'close_time' => '21:00', 'is_open' => true, 'hours_display' => '08.00–21.00'],
            ['day' => 'Kamis', 'day_index' => 4, 'open_time' => '08:00', 'close_time' => '21:00', 'is_open' => true, 'hours_display' => '08.00–21.00'],
            ['day' => 'Jumat', 'day_index' => 5, 'open_time' => '08:00', 'close_time' => '21:00', 'is_open' => true, 'hours_display' => '08.00–21.00'],
            ['day' => 'Sabtu', 'day_index' => 6, 'open_time' => '08:00', 'close_time' => '21:00', 'is_open' => true, 'hours_display' => '08.00–21.00'],
            ['day' => 'Minggu', 'day_index' => 0, 'open_time' => '10:00', 'close_time' => '15:00', 'is_open' => true, 'hours_display' => '10.00–15.00'],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/settings', [
                'schedule' => $customSchedule,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertEquals('08.00–21.00', Setting::getStoreInformation()['schedule'][0]['hours_display']);
    }
}
