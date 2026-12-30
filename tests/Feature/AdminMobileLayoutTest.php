<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMobileLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_drawer_contains_logout_for_admin_and_editor(): void
    {
        foreach (['admin', 'editor'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $html = $this->actingAs($user)->get(route('cms.dashboard'))->assertOk()->getContent();

            // Formulir Keluar pada sidebar desktop DAN drawer mobile (2 form logout).
            $this->assertSame(2, substr_count($html, 'action="'.route('logout').'"'), "Logout drawer mobile tidak ditemukan untuk role {$role}");
            $this->assertStringContainsString('overflow-y-auto', $html);
            $this->assertStringContainsString('max-w-[85vw]', $html);
            $this->assertStringContainsString('aria-label="Buka menu"', $html);
        }
    }

    public function test_editor_menu_still_excludes_admin_only_items(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $html = $this->actingAs($editor)->get(route('cms.dashboard'))->assertOk()->getContent();

        $this->assertStringNotContainsString(route('cms.users.index'), $html);
        $this->assertStringNotContainsString(route('cms.settings.edit'), $html);
        $this->assertStringContainsString(route('cms.news.index'), $html);
    }
}
