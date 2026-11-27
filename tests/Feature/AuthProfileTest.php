<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'no_hp' => '081111111111',
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/profile', [
            'name' => 'Nama Baru',
            'email' => 'lama@example.com',
            'no_hp' => '082222222222',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.name', 'Nama Baru')
            ->assertJsonPath('user.no_hp', '082222222222');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'no_hp' => '082222222222',
        ]);
    }

    public function test_profile_update_rejects_email_used_by_another_user(): void
    {
        $user = User::factory()->create();
        User::factory()->create(['email' => 'dipakai@example.com']);

        Sanctum::actingAs($user);

        $this->putJson('/api/profile', [
            'email' => 'dipakai@example.com',
        ])->assertUnprocessable();
    }

    public function test_authenticated_user_can_upload_profile_photo(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        Storage::fake('public');

        $response = $this->postJson('/api/profile/photo', [
            'foto' => UploadedFile::fake()->image('profile.jpg'),
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Foto profil berhasil diperbarui.');

        $photoPath = $response->json('user.foto');

        $this->assertIsString($photoPath);
        Storage::disk('public')->assertExists($photoPath);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'foto' => $photoPath,
        ]);
    }

    public function test_profile_photo_upload_rejects_non_image_files(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        Storage::fake('public');

        $this->postJson('/api/profile/photo', [
            'foto' => UploadedFile::fake()->create('profile.txt', 10, 'text/plain'),
        ])->assertUnprocessable();

        Storage::disk('public')->assertDirectoryEmpty("profile-photos/{$user->id}");
    }

    public function test_authenticated_user_can_update_password(): void
    {
        $user = User::factory()->create(['password' => 'password-lama']);
        Sanctum::actingAs($user);

        $this->putJson('/api/profile/password', [
            'current_password' => 'password-lama',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Kata sandi berhasil diperbarui.');

        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
    }

    public function test_password_update_rejects_incorrect_current_password(): void
    {
        $user = User::factory()->create(['password' => 'password-lama']);
        Sanctum::actingAs($user);

        $this->putJson('/api/profile/password', [
            'current_password' => 'password-salah',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Kata sandi lama yang Anda masukkan salah.');

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }
}
