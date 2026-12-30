<?php

namespace App\Models;

use App\Models\Concerns\HasMediaImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class News extends Model
{
    use HasFactory, HasMediaImage, \App\Models\Concerns\InvalidatesDashboardCounts;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    protected $table = 'news';

    protected $fillable = [
        'title', 'slug', 'category', 'excerpt', 'content', 'featured_image',
        'status', 'published_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getAuthorAttribute(): string
    {
        return $this->creator?->name ?? 'Redaksi Akademik';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    protected static function booted(): void
    {
        static::saving(function (News $news) {
            if ($news->status === self::STATUS_PUBLISHED && blank($news->published_at)) {
                $news->published_at = now();
            }
        });
    }
}
