<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_shows_register_page()
    {
        $response = $this->get(route('auth.register.get'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
    }

    /** @test */
    public function it_validates_register_request_and_creates_user()
    {
        Storage::fake('public');

        $data = [
            'UserNama' => 'John Doe',
            'UserRole' => 'Pembeli',
            'UserEmail' => 'johndoe@example.com',
            'UserPassword' => 'password',
            'UserNomorTelepon' => '08123456789',
            'UserGambar' => UploadedFile::fake()->image('user.jpg'),
        ];

        $response = $this->post(route('auth.register.post'), $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'UserEmail' => 'johndoe@example.com'
        ]);

        $this->assertTrue(Storage::disk('public')->exists('users/' . $data['UserGambar']->hashName()));
    }

    /** @test */
    public function it_shows_login_page()
    {
        $response = $this->get(route('auth.login.get'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    /** @test */
    public function it_validates_login_credentials()
    {
        $user = User::factory()->create([
            'UserEmail' => 'johndoe@example.com',
            'UserPassword' => Hash::make('password'),
        ]);

        $data = [
            'UserEmail' => 'johndoe@example.com',
            'UserPassword' => 'password',
        ];

        $response = $this->post(route('auth.login.post'), $data);
        $response->assertStatus(302); // Redirects to different route based on role

        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function it_redirects_to_correct_page_based_on_role()
    {
        $roles = [
            'Pembeli' => 'welcome',
            'Penjual' => 'penjual.index',
            'Admin' => 'admin.index',
        ];

        foreach ($roles as $role => $route) {
            $user = User::factory()->create([
                'UserEmail' => "user_$role@example.com",
                'UserPassword' => Hash::make('password'),
                'UserRole' => $role,
            ]);

            $response = $this->actingAs($user)->post(route('auth.login.post'), [
                'UserEmail' => $user->UserEmail,
                'UserPassword' => 'password',
            ]);

            $response->assertRedirect(route($route));
        }
    }

    /** @test */
    public function it_logs_out_user()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('auth.logout'));
        $response->assertRedirect(route('auth.login'));
        $this->assertGuest();
    }
}
