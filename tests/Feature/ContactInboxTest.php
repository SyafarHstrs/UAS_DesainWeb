<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactInboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_contact_form_persists_message_to_inbox(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Pengunjung Uji',
            'email' => 'pengunjung@example.com',
            'subject' => 'Pertanyaan Pendaftaran S2',
            'message' => 'Halo, bagaimana cara mendaftar program magister?',
        ])->assertRedirect(route('contact.show'));

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Pengunjung Uji',
            'email' => 'pengunjung@example.com',
            'subject' => 'Pertanyaan Pendaftaran S2',
            'read_at' => null,
        ]);
        Mail::assertSent(ContactMessageMail::class);
    }

    public function test_admin_can_list_search_filter_toggle_and_delete_messages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $unread = ContactMessage::factory()->create([
            'name' => 'Raka Pratama', 'subject' => 'Info Pendaftaran S2',
        ]);
        ContactMessage::factory()->create([
            'name' => 'Dewi Anggraini', 'subject' => 'Konsultasi Kurikulum S3',
        ]);
        ContactMessage::factory()->read()->create(['name' => 'Hendra Wijaya']);

        // Daftar + pill belum dibaca + badge sidebar (2 belum dibaca).
        $html = $this->actingAs($admin)->get(route('cms.contact-messages.index'))
            ->assertOk()
            ->assertSee('Raka Pratama')
            ->assertSee('Semua (3)')
            ->assertSee('Belum Dibaca (2)')
            ->assertSee('Sudah Dibaca (1)')
            ->assertSee('2 Belum Dibaca')
            ->getContent();
        $this->assertSame(2, substr_count($html, 'aria-label="2 belum dibaca"'));

        // Pencarian nama/subjek.
        $this->actingAs($admin)->get(route('cms.contact-messages.index', ['q' => 'Dewi']))
            ->assertOk()->assertSee('Dewi Anggraini')->assertDontSee('Raka Pratama');

        // Filter belum dibaca.
        $this->actingAs($admin)->get(route('cms.contact-messages.index', ['status' => 'unread']))
            ->assertOk()->assertSee('Raka Pratama')->assertDontSee('Hendra Wijaya');

        // Detail via parameter message.
        $this->actingAs($admin)->get(route('cms.contact-messages.index', ['message' => $unread->id]))
            ->assertOk()->assertSee('Info Pendaftaran S2')->assertSee('Tandai Sudah Dibaca');

        // Tandai sudah dibaca, lalu kembali belum dibaca.
        $this->actingAs($admin)->patch(route('cms.contact-messages.toggle-read', $unread))
            ->assertRedirect();
        $this->assertNotNull($unread->refresh()->read_at);

        $this->actingAs($admin)->patch(route('cms.contact-messages.toggle-read', $unread))
            ->assertRedirect();
        $this->assertNull($unread->refresh()->read_at);

        // Hapus pesan.
        $this->actingAs($admin)->delete(route('cms.contact-messages.destroy', $unread))
            ->assertRedirect(route('cms.contact-messages.index'));
        $this->assertDatabaseMissing('contact_messages', ['id' => $unread->id]);
    }

    public function test_editor_has_no_access_via_ui_or_backend(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $message = ContactMessage::factory()->create();

        $this->actingAs($editor)->get(route('cms.dashboard'))->assertOk()
            ->assertDontSee(route('cms.contact-messages.index'));

        $this->actingAs($editor)->get(route('cms.contact-messages.index'))->assertForbidden();
        $this->actingAs($editor)->patch(route('cms.contact-messages.toggle-read', $message))->assertForbidden();
        $this->actingAs($editor)->delete(route('cms.contact-messages.destroy', $message))->assertForbidden();

        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'read_at' => null]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('cms.contact-messages.index'))->assertRedirect(route('login'));
    }
}
