<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Media
{
    /** URL publik file di storage/app/public (butuh: php artisan storage:link) */
    public static function url(?string $path): ?string
    {
        return $path ? asset('storage/' . $path) : null;
    }

    public static function store(UploadedFile $file, string $dir): string
    {
        return $file->store($dir, 'public');
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
