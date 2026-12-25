<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PublicMediaController extends Controller
{
    public function show(string $path): StreamedResponse|RedirectResponse
    {
        $extension = Str::lower(pathinfo($path, PATHINFO_EXTENSION));
        abort_unless(Str::startsWith($path, 'portal/') && in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true), 404);

        $diskName = (string) config('filesystems.default');
        $disk = Storage::disk($diskName);

        if (config('filesystems.disks.'.$diskName.'.driver') !== 'local') {
            try {
                return redirect()->away($disk->url($path));
            } catch (Throwable) {
                abort(404);
            }
        }

        try {
            $fileExists = $disk->exists($path);
        } catch (Throwable) {
            $fileExists = false;
        }

        abort_unless($fileExists, 404);

        return $disk->response($path, basename($path), [
            'Content-Type' => $disk->mimeType($path) ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
