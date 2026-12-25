<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_profile_success(): void
    {
        $user = User::create([
            'name' => 'Admin Awal',
            'username' => 'adminawal',
            'email' => 'adminawal@test.com',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/profile', [
                'name' => 'Admin Baru',
                'username' => 'adminbaru',
                'email' => 'adminbaru@test.com',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Profil berhasil diperbarui')
            ->assertJsonPath('data.name', 'Admin Baru')
            ->assertJsonPath('data.username', 'adminbaru')
            ->assertJsonPath('data.email', 'adminbaru@test.com');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Admin Baru',
            'username' => 'adminbaru',
            'email' => 'adminbaru@test.com',
        ]);
    }

    public function test_change_password_success(): void
    {
        $user = User::create([
            'name' => 'Admin User',
            'username' => 'adminuser',
            'email' => 'adminuser@test.com',
            'password' => Hash::make('oldpassword123'),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/profile/password', [
                'current_password' => 'oldpassword123',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Password berhasil diubah');

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_change_password_fails_when_current_password_wrong(): void
    {
        $user = User::create([
            'name' => 'Admin User',
            'username' => 'adminuser',
            'email' => 'adminuser@test.com',
            'password' => Hash::make('correctpassword'),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/profile/password', [
                'current_password' => 'wrongpassword',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', 'Password saat ini tidak sesuai.');
    }
}
