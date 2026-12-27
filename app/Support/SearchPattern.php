<?php

namespace App\Support;

class SearchPattern
{
    /**
     * Build a "contains" LIKE/ILIKE pattern with user input escaped so that
     * %, _ and \ are treated literally on MySQL, PostgreSQL and SQLite.
     */
    public static function contains(string $query): string
    {
        return '%'.addcslashes($query, '%_\\').'%';
    }
}
