<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $hasFilter = filled($request->query('q')) || filled($request->query('category'));
        $page = max(1, (int) $request->query('page', 1));

        $priority = (! $hasFilter && $page === 1)
            ? Announcement::query()->published()->where('is_priority', true)->latest('published_at')->first()
            : null;

        $query = Announcement::query()->published()->orderByDesc('is_priority')->latest('published_at')->latest('id');

        if ($priority) {
            $query->where('id', '!=', $priority->id);
        }

        if (filled($q = $request->query('q'))) {
            $query->where(fn ($sub) => $sub->whereLike('title', \App\Support\SearchPattern::contains($q))->orWhereLike('content', \App\Support\SearchPattern::contains($q)));
        }

        if (filled($category = $request->query('category'))) {
            $query->where('category', $category);
        }

        return view('announcements.index', [
            'priorityAnnouncement' => $priority,
            'announcements' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['q', 'category']),
            'categories' => Announcement::query()->published()->distinct()->whereNotNull('category')->orderBy('category')->pluck('category'),
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::query()->published()->where('slug', $slug)->firstOrFail();

        $related = Announcement::query()->published()
            ->where('id', '!=', $announcement->id)
            ->where('category', $announcement->category)
            ->latest('published_at')
            ->limit(3)
            ->get();

        if ($related->count() < 3) {
            $more = Announcement::query()->published()
                ->where('id', '!=', $announcement->id)
                ->whereNotIn('id', $related->pluck('id')->all())
                ->latest('published_at')
                ->limit(3 - $related->count())
                ->get();

            $related = $related->merge($more);
        }

        return view('announcements.show', [
            'announcement' => $announcement,
            'relatedAnnouncements' => $related,
        ]);
    }
}
