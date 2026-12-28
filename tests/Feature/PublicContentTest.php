<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_published_news_is_visible_publicly(): void
    {
        News::factory()->create(['title' => 'Berita Terbit Uji', 'slug' => 'berita-terbit-uji']);
        News::factory()->draft()->create(['title' => 'Berita Draf Rahasia', 'slug' => 'berita-draf-rahasia']);

        $this->get(route('news.index'))->assertOk()->assertSee('Berita Terbit Uji')->assertDontSee('Berita Draf Rahasia');
        $this->get('/berita/berita-terbit-uji')->assertOk();
        $this->get('/berita/berita-draf-rahasia')->assertNotFound();
    }

    public function test_only_published_programs_are_visible_publicly(): void
    {
        Program::factory()->create(['name' => 'Program Terbit Uji', 'slug' => 'program-terbit-uji']);
        Program::factory()->draft()->create(['name' => 'Program Draf Rahasia', 'slug' => 'program-draf-rahasia']);

        $this->get(route('programs.index'))->assertOk()->assertSee('Program Terbit Uji')->assertDontSee('Program Draf Rahasia');
        $this->get('/program-studi/program-draf-rahasia')->assertNotFound();
    }

    public function test_only_published_announcements_are_visible_publicly(): void
    {
        Announcement::factory()->create(['title' => 'Pengumuman Terbit Uji', 'slug' => 'pengumuman-terbit-uji']);
        Announcement::factory()->draft()->create(['title' => 'Pengumuman Draf Rahasia', 'slug' => 'pengumuman-draf-rahasia']);

        $this->get(route('announcements.index'))->assertOk()->assertSee('Pengumuman Terbit Uji')->assertDontSee('Pengumuman Draf Rahasia');
        $this->get('/pengumuman/pengumuman-draf-rahasia')->assertNotFound();
    }

    public function test_news_search_is_case_insensitive_and_escapes_wildcards(): void
    {
        News::factory()->create(['title' => 'Berita Terbit Uji', 'slug' => 'berita-terbit-uji-2']);

        $this->get(route('news.index', ['q' => 'terbit']))->assertOk()->assertSee('Berita Terbit Uji');
        $this->get(route('news.index', ['q' => '%']))->assertOk()->assertDontSee('Berita Terbit Uji');
    }

    public function test_home_page_does_not_render_double_encoded_ampersands(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('&amp;amp;');
    }

    public function test_contact_page_loads_with_default_contact_settings(): void
    {
        $this->get(route('contact.show'))
            ->assertOk()
            ->assertSee('Formulir Pesan')
            ->assertSee('Sekretariat Akademik Arunika Pascasarjana melalui formulir kontak');
    }
}
