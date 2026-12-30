<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionStabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_persists_across_refresh_and_page_navigation(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('cms.dashboard'));

        // Simulasi refresh + pindah halaman CMS berulang.
        $this->get(route('cms.dashboard'))->assertOk();
        $this->assertAuthenticatedAs($user);
        $this->get(route('cms.dashboard'))->assertOk();
        $this->assertAuthenticatedAs($user);
        $this->get(route('home'))->assertOk();
        $this->get(route('cms.dashboard'))->assertOk();
        $this->assertAuthenticatedAs($user);
    }

    public function test_session_cookie_is_secure_in_production_https(): void
    {
        $this->assertTrue(config('session.secure') || ! app()->environment('production'));
        $this->assertNotSame('file', config('session.driver'));
    }
}
