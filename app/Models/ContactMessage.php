<?php

namespace App\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ContactMessage extends Model
{
    use HasFactory;

    public const UNREAD_COUNT_CACHE_KEY = 'contact-unread-count';

    protected static function booted(): void
    {
        // Badge sidebar membaca dari cache; perubahan pesan apa pun menginvalidasi.
        static::saved(fn () => static::forgetUnreadCountCache());
        static::deleted(fn () => static::forgetUnreadCountCache());
    }

    public static function unreadCountCached(): int
    {
        if (app()->environment('testing')) {
            return static::query()->unread()->count();
        }

        return (int) Cache::store('file')->remember(
            self::UNREAD_COUNT_CACHE_KEY,
            60,
            fn () => static::query()->unread()->count()
        );
    }

    public static function forgetUnreadCountCache(): void
    {
        if (! app()->environment('testing')) {
            Cache::store('file')->forget(self::UNREAD_COUNT_CACHE_KEY);
        }
    }

    protected $fillable = [
        'name', 'email', 'subject', 'message', 'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead(Builder $query): Builder
    {
        return $query->whereNotNull('read_at');
    }
}
