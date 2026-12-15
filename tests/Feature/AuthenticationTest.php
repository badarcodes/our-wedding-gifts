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
        $this->assertDatabaseHas('users', ['email' => 'pria@ourweddinggifts.com']);
        $this->assertDatabaseHas('users', ['email' => 'wanita@ourweddinggifts.com']);
    }

    public function test_login_screen_can_be_rendered_and_registration_is_unavailable(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Our Wedding Gifts')
            ->assertDontSee('Daftar');

        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_first_seeded_user_can_login_and_access_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/login', [
            'email' => 'pria@ourweddinggifts.com',
            'password' => 'seserahan123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Mempelai Pria')
            ->assertSee('Our Wedding Gifts');
    }

    public function test_second_seeded_user_can_login_and_access_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/login', [
            'email' => 'wanita@ourweddinggifts.com',
            'password' => 'seserahan123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Mempelai Wanita')
            ->assertSee('Our Wedding Gifts');
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->from('/login')->post('/login', [
            'email' => 'pria@ourweddinggifts.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_authenticated_user_is_redirected_away_from_login(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('email', 'pria@ourweddinggifts.com')->firstOrFail();

        $this->actingAs($user)
            ->get('/login')
            ->assertRedirect(route('dashboard'));
    }

    public function test_authenticated_user_can_logout(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('email', 'wanita@ourweddinggifts.com')->firstOrFail();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));

        $this->get('/')->assertRedirect(route('login'));
    }
}
