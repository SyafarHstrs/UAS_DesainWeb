<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

trait ManagesMedia
{
    protected function storeMedia(UploadedFile $file, string $directory): string
    {
        $field = match ($directory) {
            'news' => 'featured_image',
            'announcements' => 'attachment',
            default => 'image',
        };

        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                $field => 'Berkas tidak valid atau melebihi batas ukuran unggah server (maksimal 5 MB). Silakan coba lagi dengan berkas yang lebih kecil.',
            ]);
        }

        $disk = config('filesystems.media_disk');

        try {
            $path = $file->store($directory, $disk);
        } catch (Throwable) {
            $path = false;
        }

        // Pastikan berkas benar-benar tersimpan — bukan hanya tercatat di database.
        if (! $path || ! Storage::disk($disk)->exists($path)) {
            throw ValidationException::withMessages([
                $field => 'Berkas gagal disimpan ke penyimpanan. Periksa koneksi dan konfigurasi penyimpanan, lalu coba lagi.',
            ]);
        }

        return $path;
    }

    protected function deleteMediaPath(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'images/')) {
            return;
        }

        try {
            Storage::disk(config('filesystems.media_disk'))->delete($path);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
