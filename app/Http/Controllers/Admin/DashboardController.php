<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use App\Models\Program;
use App\Models\Seminar;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $upcomingSeminars = Seminar::query()
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->limit(5)
            ->get();

        $recentActivity = collect()
            ->merge(News::query()->latest()->limit(5)->get()->map(fn (News $item) => [
                'title' => $item->title,
                'type' => 'Berita',
                'status' => $item->status,
                'date' => $item->published_at ?? $item->created_at,
                'created_at' => $item->created_at,
            ]))
            ->merge(Announcement::query()->latest()->limit(5)->get()->map(fn (Announcement $item) => [
                'title' => $item->title,
                'type' => 'Pengumuman',
                'status' => $item->status,
                'date' => $item->published_at ?? $item->created_at,
                'created_at' => $item->created_at,
            ]))
            ->merge(Seminar::query()->latest()->limit(5)->get()->map(fn (Seminar $item) => [
                'title' => $item->title,
                'type' => 'Seminar',
                'status' => $item->status,
                'date' => $item->created_at,
                'created_at' => $item->created_at,
            ]))
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return view('admin.dashboard', [
            'totalSeminars' => Seminar::query()->count(),
            'publishedSeminars' => Seminar::query()->published()->count(),
            'totalNews' => News::query()->count(),
            'totalAnnouncements' => Announcement::query()->count(),
            'priorityAnnouncements' => Announcement::query()->where('is_priority', true)->count(),
            'totalPrograms' => Program::query()->count(),
            'upcomingSeminars' => $upcomingSeminars,
            'recentActivity' => $recentActivity,
        ]);
    }
}
