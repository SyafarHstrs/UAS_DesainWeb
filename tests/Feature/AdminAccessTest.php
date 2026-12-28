<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('cms.users.index'))
            ->assertOk();
    }

    public function test_admin_pages_do_not_render_double_encoded_ampersands(): void
    {
        $admin = User::factory()->admin()->create();

        foreach ([route('cms.dashboard'), route('cms.programs.index'), route('cms.settings.edit')] as $url) {
            $this->actingAs($admin)
                ->get($url)
                ->assertOk()
                ->assertDontSee('&amp;amp;');
        }
    }

    public function test_editor_gets_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('cms.users.index'))
            ->assertForbidden();
    }

    public function test_editor_cannot_change_user_role(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->put(route('cms.users.update', $target), [
                'name' => $target->name,
                'email' => $target->email,
                'role' => 'admin',
            ])
            ->assertForbidden();

        $this->assertSame('editor', $target->fresh()->role);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('cms.users.destroy', $admin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
