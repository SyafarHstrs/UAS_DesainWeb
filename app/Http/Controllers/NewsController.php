<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $hasFilter = filled($request->query('q')) || filled($request->query('category'));
        $page = max(1, (int) $request->query('page', 1));

        $featuredNews = (! $hasFilter && $page === 1)
            ? News::query()->published()->latest('published_at')->first()
            : null;

        $query = News::query()->published()->latest('published_at')->latest('id');

        if ($featuredNews) {
            $query->where('id', '!=', $featuredNews->id);
        }

        if (filled($q = $request->query('q'))) {
            $query->where(fn ($sub) => $sub->whereLike('title', \App\Support\SearchPattern::contains($q))->orWhereLike('excerpt', \App\Support\SearchPattern::contains($q))->orWhereLike('content', \App\Support\SearchPattern::contains($q)));
        }

        if (filled($category = $request->query('category'))) {
            $query->where('category', $category);
        }

        return view('news.index', [
            'featuredNews' => $featuredNews,
            'news' => $query->paginate(9)->withQueryString(),
            'categories' => ['Riset & Inovasi', 'Akademik', 'Kemahasiswaan', 'Umum'],
            'filters' => $request->only(['q', 'category']),
        ]);
    }

    public function show(string $slug): View
    {
        $news = News::query()->published()->where('slug', $slug)->firstOrFail();

        $related = News::query()->published()
            ->where('id', '!=', $news->id)
            ->where('category', $news->category)
            ->latest('published_at')
            ->limit(2)
            ->get();

        if ($related->count() < 2) {
            $more = News::query()->published()
                ->where('id', '!=', $news->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->latest('published_at')
                ->limit(2 - $related->count())
                ->get();

            $related = $related->merge($more);
        }

        return view('news.show', [
            'news' => $news,
            'relatedNews' => $related,
        ]);
    }
}
