<?php

namespace App\Models;

use App\Models\Concerns\HasMediaImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seminar extends Model
{
    use HasFactory, HasMediaImage, \App\Models\Concerns\InvalidatesDashboardCounts;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'title', 'slug', 'description', 'content', 'image', 'category', 'speaker',
        'degree_level', 'event_date', 'event_time', 'event_end_time', 'location',
        'registration_url', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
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

    public function getDegreeLabelAttribute(): string
    {
        return match ($this->degree_level) {
            'S2' => 'Magister (S2)',
            'S3' => 'Doktor (S3)',
            default => 'Magister (S2) & Doktor (S3)',
        };
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->published()->whereDate('event_date', '>=', now()->toDateString());
    }
}
