<?php

namespace App\Http\Controllers;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class PublicMediaController extends Controller
{
    public function show(string $path): StreamedResponse|RedirectResponse
    {
        $normalizedPath = ltrim($path, '/');
        $extension = Str::lower(pathinfo($normalizedPath, PATHINFO_EXTENSION));

        $isAllowed = Str::startsWith($normalizedPath, 'portal/')
            && ! Str::contains($normalizedPath, '..')
            && in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);

        if (! $isAllowed) {
            abort(404);
        }

        $diskName = (string) config('filesystems.default', 'public');
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk($diskName);
        $driver = (string) config('filesystems.disks.'.$diskName.'.driver');

        if ($driver !== 'local') {
            try {
                $url = $disk->url($normalizedPath);
            } catch (Throwable $e) {
                report($e);
                abort(404);
            }

            if (! is_string($url) || ! preg_match('#^https?://#i', $url)) {
                abort(404);
            }

            return redirect()->away($url);
        }

        try {
            $fileExists = $disk->exists($normalizedPath);
        } catch (Throwable $e) {
            report($e);
            $fileExists = false;
        }

        if (! $fileExists) {
            abort(404);
        }

        try {
            $mimeType = $disk->mimeType($normalizedPath) ?: 'application/octet-stream';

            return $disk->response($normalizedPath, basename($normalizedPath), [
                'Content-Type' => $mimeType,
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (Throwable $e) {
            if ($e instanceof HttpExceptionInterface) {
                throw $e;
            }

            report($e);
            abort(404);
        }
    }
}