<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_credentials_show_an_error_on_the_login_page(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'status' => 'active',
        ]);

        $this->from('/login')
            ->followingRedirects()
            ->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->assertSee('Invalid credentials');

        $this->assertGuest();
    }

    public function test_missing_credentials_show_validation_errors_on_the_login_page(): void
    {
        $this->from('/login')
            ->followingRedirects()
            ->post('/login', [])
            ->assertSee('The email field is required.')
            ->assertSee('The password field is required.');
    }

    public function test_a_newly_registered_user_can_log_in_after_logging_out(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->post('/register', [
            'name' => 'New Member',
            'email' => 'new-member@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect('/email/verify');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');

        $this->from('/login')
            ->post('/login', [
                'email' => 'new-member@example.com',
                'password' => 'Password123!',
            ])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_a_reset_password_can_be_used_to_log_in(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@example.com',
            'status' => 'active',
            'password' => Hash::make('old-password'),
        ]);

        $token = app('auth.password.broker')->createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect('/login')
            ->assertSessionHas('status');

        $this->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'new-password',
            ])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user->fresh());
    }
}
