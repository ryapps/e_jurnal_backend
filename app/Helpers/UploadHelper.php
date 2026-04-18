<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadHelper
{
    public static function uploadImage(UploadedFile $file, string $folder = 'images', string $disk = 'public'): string
    {
        // Simpan dengan struktur folder: folder/YYYY/mm
        $folder = $folder . '/' . date('Y/m');

        // Buat nama file unik
        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();

        // Simpan ke disk public
        return $file->storeAs($folder, $filename, $disk);
    }

    public static function deleteFile(?string $path, string $disk = 'public'): void
    {
        if (!empty($path) && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
