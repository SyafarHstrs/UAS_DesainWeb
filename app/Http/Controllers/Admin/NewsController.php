<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    use ManagesMedia;

    public function __construct()
    {
        $this->authorizeResource(News::class, 'news');
    }

    public function index(Request $request): View
    {
        $query = News::query()->with('creator')->latest('published_at')->latest('id');

        if (filled($q = $request->query('q'))) {
            $query->where(fn ($sub) => $sub->whereLike('title', \App\Support\SearchPattern::contains($q))->orWhereLike('excerpt', \App\Support\SearchPattern::contains($q)));
        }

        if (filled($category = $request->query('category'))) {
            $query->where('category', $category);
        }

        if (filled($status = $request->query('status'))) {
            $query->where('status', $status);
        }

        return view('admin.news.index', [
            'newsItems' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['q', 'category', 'status']),
            'categories' => ['Riset & Inovasi', 'Akademik', 'Kemahasiswaan', 'Umum'],
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create', ['news' => new News]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->prepareData($data);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->storeMedia($request->file('featured_image'), 'news');
        }

        $data['created_by'] = $request->user()->id;
        News::query()->create($data);

        return redirect()->route('cms.news.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', ['news' => $news]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        $this->prepareData($data);

        if ($request->hasFile('featured_image')) {
            $this->deleteMediaPath($news->featured_image);
            $data['featured_image'] = $this->storeMedia($request->file('featured_image'), 'news');
        } else {
            unset($data['featured_image']);
        }

        $news->update($data);

        return redirect()->route('cms.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deleteMediaPath($news->featured_image);
        $news->delete();

        return redirect()->route('cms.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function prepareData(array &$data): void
    {
        if (blank($data['excerpt'] ?? null) && filled($data['content'] ?? null)) {
            $data['excerpt'] = Str::limit(strip_tags($data['content']), 280);
        }
    }
}
