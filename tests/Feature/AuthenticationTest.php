<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_exactly_two_users_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseHas('users', ['username' => 'Badar']);
        $this->assertDatabaseHas('users', ['username' => 'Riri']);
    }

    public function test_login_screen_can_be_rendered_and_registration_is_unavailable(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Our Wedding Gifts')
            ->assertSee('Username')
            ->assertDontSee('Daftar');

        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_badar_can_login_and_access_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/login', [
            'username' => 'Badar',
            'password' => 'Nikah2028!',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Badar')
            ->assertSee('Our Wedding Gifts');
    }

    public function test_riri_can_login_and_access_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/login', [
            'username' => 'Riri',
            'password' => 'Nikah2028!',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Riri')
            ->assertSee('Our Wedding Gifts');
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->from('/login')->post('/login', [
            'username' => 'Badar',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
    }

    public function test_authenticated_user_is_redirected_away_from_login(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('username', 'Badar')->firstOrFail();

        $this->actingAs($user)
            ->get('/login')
            ->assertRedirect(route('dashboard'));
    }

    public function test_authenticated_user_can_logout(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('username', 'Riri')->firstOrFail();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));

        $this->get('/')->assertRedirect(route('login'));
    }
}
