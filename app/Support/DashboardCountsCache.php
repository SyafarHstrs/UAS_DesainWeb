<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Cache hitungan dashboard CMS (file store, TTL 60 dtk).
 * Di-invalidasi otomatis oleh model konten setiap kali ada perubahan (lihat trait InvalidatesDashboardCounts).
 */
class DashboardCountsCache
{
    public const KEY = 'cms-dashboard-counts';

    public static function forget(): void
    {
        if (! app()->environment('testing')) {
            Cache::store('file')->forget(self::KEY);
        }
    }
}
