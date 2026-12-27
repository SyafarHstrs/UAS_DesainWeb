<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasMediaImage
{
    protected function resolveMediaUrl(?string $path, ?string $fallback = 'images/design/campus.jpg'): string
    {
        if (blank($path)) {
            return asset($fallback);
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(config('filesystems.media_disk'))->url($path);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->image ?? null);
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->featured_image ?? null, 'images/design/news-featured.jpg');
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        if (blank($this->attachment ?? null)) {
            return null;
        }

        if (str_starts_with($this->attachment, 'images/')) {
            return asset($this->attachment);
        }

        return Storage::disk(config('filesystems.media_disk'))->url($this->attachment);
    }
}
