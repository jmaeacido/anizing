<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StreamController extends Controller
{
    public function __invoke(Request $request, Episode $episode): StreamedResponse
    {
        abort_unless($episode->video_path, 404);
        $mediaRoot = realpath(storage_path('app/private/media'));
        $path = realpath(storage_path('app/private/'.$episode->video_path));
        abort_unless($mediaRoot && $path && str_starts_with($path, $mediaRoot.DIRECTORY_SEPARATOR) && is_file($path), 404);

        $size = filesize($path);
        $start = 0;
        $end = $size - 1;
        $status = 200;
        $range = $request->header('Range');
        if ($range && preg_match('/bytes=(\d*)-(\d*)/', $range, $matches)) {
            $start = $matches[1] !== '' ? min((int) $matches[1], $end) : 0;
            $end = $matches[2] !== '' ? min((int) $matches[2], $end) : $end;
            abort_if($start > $end, 416);
            $status = 206;
        }
        $length = $end - $start + 1;
        $headers = [
            'Content-Type' => mime_content_type($path) ?: 'application/octet-stream',
            'Content-Length' => (string) $length,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'private, no-store',
        ];
        if ($status === 206) {
            $headers['Content-Range'] = "bytes {$start}-{$end}/{$size}";
        }

        return response()->stream(function () use ($path, $start, $length) {
            $handle = fopen($path, 'rb');
            fseek($handle, $start);
            $remaining = $length;
            while ($remaining > 0 && ! feof($handle)) {
                $chunk = fread($handle, min(1024 * 1024, $remaining));
                if ($chunk === false) {
                    break;
                }
                echo $chunk;
                $remaining -= strlen($chunk);
                flush();
            }
            fclose($handle);
        }, $status, $headers);
    }
}
