<?php

namespace App\Services;

use App\Models\ContentItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

final class ContentMedia
{
    public function storeImage(ContentItem $item, UploadedFile $upload, string $field): string
    {
        $image = function_exists('imagewebp') ? @imagecreatefromstring($upload->get()) : false;
        if (! $image) {
            throw ValidationException::withMessages([$field => 'The image could not be processed. Use a JPG, PNG or WebP image.']);
        }
        imagepalettetotruecolor($image);
        imagesavealpha($image, true);

        $token = 'cms:'.Str::uuid().'.webp';
        try {
            foreach ([false => 1800, true => 640] as $preview => $maximum) {
                $path = $this->path($item, $token, (bool) $preview);
                File::ensureDirectoryExists(dirname($path));
                $width = imagesx($image);
                $height = imagesy($image);
                $scale = min(1, $maximum / max($width, $height));
                $resized = $scale < 1 ? imagescale($image, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale))) : $image;
                if (! $resized || ! imagewebp($resized, $path, $preview ? 78 : 86) || ! filesize($path)) {
                    throw new RuntimeException('The image could not be written.');
                }
            }
        } catch (Throwable $exception) {
            $this->remove($item, [$token]);
            throw $exception;
        }

        return $token;
    }

    public function storePdf(ContentItem $item, UploadedFile $upload): string
    {
        if (file_get_contents($upload->getRealPath(), length: 5) !== '%PDF-') {
            throw ValidationException::withMessages(['pdf_upload' => 'Upload a valid PDF file.']);
        }
        $token = 'cms:'.Str::uuid().'.pdf';
        $path = $this->path($item, $token);
        try {
            File::ensureDirectoryExists(dirname($path));
            if (! copy($upload->getRealPath(), $path)) {
                throw new RuntimeException('The PDF could not be written.');
            }
        } catch (Throwable $exception) {
            $this->remove($item, [$token]);
            throw $exception;
        }

        return $token;
    }

    public function url(ContentItem $item, ?string $token, bool $preview = false, string $legacyDirectory = 'media/'): ?string
    {
        if (! $token) {
            return null;
        }

        return str_starts_with($token, 'cms:')
            ? route('content.media', ['item' => $item->id, 'name' => substr($token, 4), 'variant' => $preview ? 'preview' : null])
            : asset($legacyDirectory.$token);
    }

    public function remove(ContentItem $item, array $tokens): void
    {
        foreach ($tokens as $token) {
            foreach ([false, true] as $preview) {
                $path = $this->path($item, $token, $preview);
                if (is_file($path)) {
                    @unlink($path);
                }
            }
        }
    }

    public function serve(ContentItem $item, string $token, bool $preview = false, bool $attachment = false): StreamedResponse
    {
        abort_unless($item->ownsMedia($token), 404);
        $isPdf = str_ends_with($token, '.pdf');
        $stream = @fopen($this->path($item, $token, ! $isPdf && $preview), 'rb');
        abort_unless($stream, 404);

        $headers = [
            'Content-Type' => $isPdf ? 'application/pdf' : 'image/webp',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
            'Content-Length' => (string) fstat($stream)['size'],
        ];
        $send = function () use ($stream): void {
            try {
                fpassthru($stream);
            } finally {
                fclose($stream);
            }
        };

        return $attachment
            ? response()->streamDownload($send, $item->slug.'.pdf', $headers)
            : response()->stream($send, 200, $headers);
    }

    private function path(ContentItem $item, string $token, bool $preview = false): string
    {
        $filename = substr($token, 4);
        if (! preg_match('/\A[a-f0-9-]{36}\.(webp|pdf)\z/', $filename)) {
            throw new RuntimeException('Invalid CMS media token.');
        }

        return Storage::disk('local')->path('qma-cms/'.$item->id.'/'.($preview ? 'preview-' : '').$filename);
    }
}
