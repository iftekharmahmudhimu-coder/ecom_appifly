<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    public static function getFileUrl(?string $path = null): string
    {
        if (!$path) {
            return asset('placeholder.svg');
        }

        $appUrl = rtrim((string) config('app.url'), '/');
        if ($appUrl !== '' && str_starts_with($path, $appUrl . '/')) {
            $path = ltrim(substr($path, strlen($appUrl)), '/');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    public function uploadImage(?UploadedFile $file, string $directory = 'products/images'): ?string
    {
        if (!$file) {
            return null;
        }

        $filename = $this->buildFilename($file);
        return $file->storeAs($directory, $filename, 'public');
    }

    public function uploadVideo(?UploadedFile $file, string $directory = 'products/videos'): ?string
    {
        if (!$file) {
            return null;
        }

        $filename = $this->buildFilename($file);
        return $file->storeAs($directory, $filename, 'public');
    }

    public function delete(?string $path): void
    {
        if (!$path) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function buildFilename(UploadedFile $file): string
    {
        return now()->format('YmdHis') . '_' . Str::random(12) . '.' . $file->getClientOriginalExtension();
    }
}
