<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_players_cannot_open_the_admin_area(): void
    {
        $this->actingAs($this->makePlayer())->get('/admin')->assertForbidden();
        $this->actingAs($this->makePlayer())->get('/admin/games')->assertForbidden();
    }

    public function test_admins_can_open_the_admin_area(): void
    {
        $this->actingAs($this->makeAdmin())->get('/admin')->assertOk();
    }

    public function test_registration_cannot_create_an_admin(): void
    {
        $this->post('/register', [
            'name' => 'Mallory',
            'email' => 'mallory@example.com',
            'password' => 'password12345',
            'password_confirmation' => 'password12345',
            'role' => 'admin',
        ]);

        $user = User::where('email', 'mallory@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('player', $user->role);
    }
}
