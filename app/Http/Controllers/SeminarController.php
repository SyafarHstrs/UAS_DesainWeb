<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeminarController extends Controller
{
    public function index(Request $request): View
    {
        $query = Seminar::query()->published()->orderBy('event_date')->orderBy('event_time');

        if (filled($q = $request->query('q'))) {
            $query->where(fn ($sub) => $sub->whereLike('title', \App\Support\SearchPattern::contains($q))->orWhereLike('speaker', \App\Support\SearchPattern::contains($q)));
        }

        if (filled($category = $request->query('category'))) {
            $query->where('category', $category);
        }

        if (filled($degree = $request->query('degree_level'))) {
            $query->where('degree_level', $degree);
        }

        return view('seminars.index', [
            'seminars' => $query->paginate(9)->withQueryString(),
            'filters' => $request->only(['q', 'category', 'degree_level']),
            'categories' => Seminar::query()->published()->distinct()->whereNotNull('category')->orderBy('category')->pluck('category'),
        ]);
    }

    public function show(string $slug): View
    {
        $seminar = Seminar::query()->published()->where('slug', $slug)->firstOrFail();

        $related = Seminar::query()->published()
            ->where('id', '!=', $seminar->id)
            ->where(fn ($sub) => $sub->where('category', $seminar->category)->orWhere('degree_level', $seminar->degree_level))
            ->orderBy('event_date')
            ->limit(2)
            ->get();

        if ($related->count() < 2) {
            $more = Seminar::query()->published()
                ->where('id', '!=', $seminar->id)
                ->whereNotIn('id', $related->pluck('id')->all())
                ->orderBy('event_date')
                ->limit(2 - $related->count())
                ->get();

            $related = $related->merge($more);
        }

        return view('seminars.show', [
            'seminar' => $seminar,
            'relatedSeminars' => $related,
        ]);
    }
}
