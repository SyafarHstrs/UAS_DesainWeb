<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\News;
use App\Models\Program;
use App\Models\Seminar;
use App\Support\IndonesianDate;
use App\Support\PublicData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $seminar = Seminar::query()
            ->published()
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->first()
            ?? Seminar::query()->published()->latest('event_date')->first();

        return view('home', [
            'slides' => PublicData::heroSlides(),
            'programs' => Program::query()->published()->orderBy('degree_level')->orderBy('name')->limit(3)->get(),
            'news' => News::query()->published()->latest('published_at')->limit(2)->get(),
            'seminar' => $seminar ? [
                'title' => $seminar->title,
                'description' => $seminar->description ?? \Illuminate\Support\Str::limit(strip_tags((string) $seminar->content), 200),
                'date' => IndonesianDate::format($seminar->event_date),
                'time' => trim(($seminar->event_time ? substr($seminar->event_time, 0, 5) : '')
                    .($seminar->event_time && $seminar->event_end_time ? ' – ' : '')
                    .($seminar->event_end_time ? substr($seminar->event_end_time, 0, 5) : '')) . ' WIB',
                'location' => $seminar->location,
                'image' => $seminar->image_url,
                'image_alt' => 'Suasana seminar akademik di auditorium Arunika',
                'slug' => $seminar->slug,
            ] : null,
            'announcements' => Announcement::query()->published()
                ->orderByDesc('is_priority')->latest('published_at')->limit(2)->get()
                ->map(fn (Announcement $item) => [
                    'badge' => $item->is_priority ? 'Prioritas' : ($item->category ?: 'Akademik'),
                    'badge_style' => $item->is_priority ? 'golden' : 'olive',
                    'title' => $item->title,
                    'date' => IndonesianDate::format($item->published_at),
                    'slug' => $item->slug,
                ]),
        ]);
    }
}
