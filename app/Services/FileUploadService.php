<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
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

