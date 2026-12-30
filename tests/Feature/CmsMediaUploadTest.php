<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsMediaUploadTest extends TestCase
{
    use RefreshDatabase;

    private function realImage(string $name): UploadedFile
    {
        // GD tidak tersedia di semua lingkungan uji; gunakan berkas JPEG nyata dari repo.
        $tmp = tempnam(sys_get_temp_dir(), 'img').'.jpg';
        copy(public_path('images/design/campus.jpg'), $tmp);

        return new UploadedFile($tmp, $name, 'image/jpeg', null, true);
    }

    public function test_admin_can_upload_replace_and_delete_news_image_on_media_disk(): void
    {
        Storage::fake('supabase');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('cms.news.store'), [
                'title' => 'Berita Uji Media',
                'category' => 'Akademik',
                'content' => 'Isi berita uji media.',
                'status' => 'draft',
                'featured_image' => $this->realImage('sampul.jpg'),
            ])
            ->assertRedirect(route('cms.news.index'));

        $news = News::query()->where('title', 'Berita Uji Media')->firstOrFail();
        $this->assertNotEmpty($news->featured_image);
        Storage::disk('supabase')->assertExists($news->featured_image);
        $oldPath = $news->featured_image;

        $this->actingAs($admin)
            ->put(route('cms.news.update', $news), [
                'title' => 'Berita Uji Media',
                'category' => 'Akademik',
                'content' => 'Isi berita uji media.',
                'status' => 'draft',
                'featured_image' => $this->realImage('pengganti.jpg'),
            ])
            ->assertRedirect(route('cms.news.index'));

        $news->refresh();
        Storage::disk('supabase')->assertExists($news->featured_image);
        Storage::disk('supabase')->assertMissing($oldPath);

        $newPath = $news->featured_image;
        $this->actingAs($admin)->delete(route('cms.news.destroy', $news))
            ->assertRedirect(route('cms.news.index'));
        Storage::disk('supabase')->assertMissing($newPath);
    }

    public function test_non_image_upload_is_rejected_with_validation_error(): void
    {
        Storage::fake('supabase');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('cms.news.store'), [
                'title' => 'Berita Uji Media',
                'category' => 'Akademik',
                'content' => 'Isi berita uji media.',
                'status' => 'draft',
                'featured_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('featured_image');

        $this->assertSame(0, News::query()->count());
    }
}
