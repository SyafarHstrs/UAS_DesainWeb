<?php

namespace App\Models;

use App\Models\Concerns\HasMediaImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory, HasMediaImage, \App\Models\Concerns\InvalidatesDashboardCounts;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'name', 'slug', 'degree_level', 'description', 'content', 'image', 'status',
        'duration', 'graduate_title', 'objectives', 'graduate_profiles', 'curriculum',
    ];

    protected function casts(): array
    {
        return [
            'objectives' => 'array',
            'graduate_profiles' => 'array',
            'curriculum' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getDegreeLabelAttribute(): string
    {
        return match ($this->degree_level) {
            'S3' => 'Doktor (S3)',
            default => 'Magister (S2)',
        };
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }
}
