<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use App\Models\Program;
use App\Models\Seminar;
use App\Support\DashboardCountsCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        // Payload dashboard (hitungan + daftar) di-cache 60 dtk; observer model
        // konten menginvalidasi setiap ada perubahan data (saved/deleted).
        $payload = app()->environment('testing')
            ? $this->loadPayload()
            : Cache::store('file')->remember(
                DashboardCountsCache::KEY,
                60,
                fn () => $this->loadPayload()
            );

        return view('admin.dashboard', $payload);
    }

    /**
     * @return array<string, mixed>
     */
    protected function loadPayload(): array
    {
        // Payload disimpan sebagai array polos: cache file tidak mengizinkan
        // unserialize Collection/model (cache.serializable_classes=false).
        $upcomingSeminars = Seminar::query()
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->limit(5)
            ->get(['title', 'event_date', 'location', 'status'])
            ->map(fn (Seminar $item) => [
                'title' => $item->title,
                'event_date' => $item->event_date?->toDateString(),
                'location' => $item->location,
                'status' => $item->status,
            ])
            ->all();

        $recentActivity = collect()
            ->merge(News::query()->latest()->limit(5)->get()->map(fn (News $item) => [
                'title' => $item->title,
                'type' => 'Berita',
                'status' => $item->status,
                'date' => ($item->published_at ?? $item->created_at)?->toDateTimeString(),
                'created_at' => $item->created_at?->toDateTimeString(),
            ]))
            ->merge(Announcement::query()->latest()->limit(5)->get()->map(fn (Announcement $item) => [
                'title' => $item->title,
                'type' => 'Pengumuman',
                'status' => $item->status,
                'date' => ($item->published_at ?? $item->created_at)?->toDateTimeString(),
                'created_at' => $item->created_at?->toDateTimeString(),
            ]))
            ->merge(Seminar::query()->latest()->limit(5)->get()->map(fn (Seminar $item) => [
                'title' => $item->title,
                'type' => 'Seminar',
                'status' => $item->status,
                'date' => $item->created_at?->toDateTimeString(),
                'created_at' => $item->created_at?->toDateTimeString(),
            ]))
            ->sortByDesc('created_at')
            ->take(5)
            ->values()
            ->all();

        return $this->loadCounts() + [
            'upcomingSeminars' => $upcomingSeminars,
            'recentActivity' => $recentActivity,
        ];
    }

    /**
     * @return array<string, int>
     */
    protected function loadCounts(): array
    {
        return [
            'totalSeminars' => Seminar::query()->count(),
            'publishedSeminars' => Seminar::query()->published()->count(),
            'totalNews' => News::query()->count(),
            'totalAnnouncements' => Announcement::query()->count(),
            'priorityAnnouncements' => Announcement::query()->where('is_priority', true)->count(),
            'totalPrograms' => Program::query()->count(),
        ];
    }
}
