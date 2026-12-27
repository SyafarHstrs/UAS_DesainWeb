<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait ManagesMedia
{
    protected function storeMedia(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, config('filesystems.media_disk'));
    }

    protected function deleteMediaPath(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'images/')) {
            return;
        }

        Storage::disk(config('filesystems.media_disk'))->delete($path);
    }
}
