<?php

declare(strict_types=1);

namespace Iamgerwin\FilamentTinymce\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TinymceUploadController extends Controller
{
    public function upload(Request $request): JsonResponse
    {
        if (! config('filament-tinymce.upload_images.enabled', false)) {
            return response()->json(['error' => 'Upload is disabled'], 403);
        }

        $request->validate([
            'file' => [
                'required',
                'image',
                'max:' . config('filament-tinymce.upload_images.max_size', 2048),
            ],
        ]);

        $file = $request->file('file');
        /** @var string $directory */
        $directory = config('filament-tinymce.upload_images.folder', 'images');
        /** @var string $disk */
        $disk = config('filament-tinymce.upload_images.disk', 'public');

        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($directory, $filename, $disk);

        if (! $path) {
            return response()->json(['error' => 'Upload failed'], 500);
        }

        $url = Storage::disk($disk)->url((string) $path);

        return response()->json(['location' => $url]);
    }
}
