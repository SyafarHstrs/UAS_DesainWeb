<?php

namespace App\Models\Concerns;

use App\Support\DashboardCountsCache;

trait InvalidatesDashboardCounts
{
    protected static function bootInvalidatesDashboardCounts(): void
    {
        static::saved(fn () => DashboardCountsCache::forget());
        static::deleted(fn () => DashboardCountsCache::forget());
    }
}
