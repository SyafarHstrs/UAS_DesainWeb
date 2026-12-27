<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@arunika.ac.id',
            'password' => 'secret-password',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@arunika.ac.id',
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('cms.dashboard'));
        $this->actingAs($admin)->get('/cms')->assertOk();
    }

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $this->get('/cms')->assertRedirect(route('login'));
    }

    public function test_login_with_wrong_password_fails(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@arunika.ac.id',
            'password' => 'secret-password',
        ]);

        $this->post('/login', [
            'email' => 'admin@arunika.ac.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_public_registration_route_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
