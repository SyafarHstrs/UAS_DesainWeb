<?php

namespace Tests\Feature;

use App\Models\Seminar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsSeminarTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_seminar_created_in_cms_appears_on_public_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('cms.seminars.store'), [
            'title' => 'Kolokium Uji Coba Publikasi',
            'slug' => 'kolokium-uji-coba-publikasi',
            'content' => 'Isi seminar uji coba.',
            'category' => 'Kolokium Riset',
            'speaker' => 'Pembicara Uji',
            'degree_level' => 'S2 & S3',
            'event_date' => now()->addDays(5)->toDateString(),
            'event_time' => '09:00',
            'event_end_time' => '12:00',
            'location' => 'Auditorium Utama',
            'status' => 'published',
        ])->assertRedirect(route('cms.seminars.index'));

        $this->assertDatabaseHas('seminars', ['slug' => 'kolokium-uji-coba-publikasi', 'status' => 'published']);

        $this->get(route('seminars.index'))->assertOk()->assertSee('Kolokium Uji Coba Publikasi');
        $this->get(route('seminars.show', 'kolokium-uji-coba-publikasi'))->assertOk()->assertSee('Pembicara Uji');
    }

    public function test_draft_and_archived_seminars_are_not_visible_publicly(): void
    {
        Seminar::factory()->draft()->create(['slug' => 'seminar-draf']);
        Seminar::factory()->archived()->create(['slug' => 'seminar-arsip']);

        $this->get(route('seminars.index'))->assertDontSee('seminar-draf');
        $this->get('/seminar/seminar-draf')->assertNotFound();
        $this->get('/seminar/seminar-arsip')->assertNotFound();
    }

    public function test_seminar_slug_must_be_unique(): void
    {
        $admin = User::factory()->admin()->create();
        Seminar::factory()->create(['slug' => 'slug-sama']);

        $this->actingAs($admin)->post(route('cms.seminars.store'), [
            'title' => 'Seminar Lain',
            'slug' => 'slug-sama',
            'content' => 'Isi seminar.',
            'event_date' => now()->addDays(3)->toDateString(),
            'status' => 'draft',
        ])->assertSessionHasErrors('slug');
    }

    public function test_editor_can_update_seminar_publication_status(): void
    {
        $editor = User::factory()->editor()->create();
        $seminar = Seminar::factory()->draft()->create();

        $this->actingAs($editor)->put(route('cms.seminars.update', $seminar), [
            'title' => $seminar->title,
            'slug' => $seminar->slug,
            'content' => $seminar->content,
            'event_date' => $seminar->event_date->format('Y-m-d'),
            'status' => 'published',
        ])->assertRedirect(route('cms.seminars.index'));

        $this->assertSame('published', $seminar->fresh()->status);
    }
}
