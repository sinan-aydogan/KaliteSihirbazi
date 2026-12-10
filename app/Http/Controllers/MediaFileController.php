<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Serves uploaded files to signed-in users holding a signed link (see PrivateUrlGenerator). */
class MediaFileController extends Controller
{
    /** Shown in the browser; anything else (HTML, SVG, ...) could run scripts and is downloaded */
    private const INLINE = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif', 'text/plain'];

    public function show(Request $request, Media $media, string $name): BinaryFileResponse
    {
        $conversion = $request->string('conversion')->toString();
        $path = $media->getPath($conversion);
        abort_unless(is_file($path), 404);

        $mime = $conversion === '' ? (string) $media->mime_type : (string) mime_content_type($path);
        $inline = in_array($mime, self::INLINE, true);
        $headers = [
            'Content-Type' => $inline ? $mime : 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            // Always asked again, so a signed-out browser does not show it from its cache
            'Cache-Control' => 'private, no-cache',
        ];

        $response = $inline ? response()->file($path, $headers) : response()->download($path, $media->file_name, $headers);
        $response->isNotModified($request);

        return $response;
    }
}
