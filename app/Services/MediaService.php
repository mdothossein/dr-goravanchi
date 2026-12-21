<?php

namespace App\Services;

use App\Models\Media;
use DOMDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Image uploads (from Charminja), written straight into public/uploads/.
 * public_path() is the cPanel document root at runtime (see
 * deploy/cpanel/index.php), so files are served directly by the web server.
 */
class MediaService
{
    public const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
        'video/mp4' => 'mp4',
    ];

    /** widths (px) of the smaller WebP copies */
    private const SIZES = ['thumb' => 300, 'medium' => 1000];

    public function store(UploadedFile $file, ?int $userId = null): Media
    {
        $mime = $file->getMimeType();
        if (strtolower($file->getClientOriginalExtension()) === 'svg' && ! str_contains((string) $mime, 'svg')
            && in_array($mime, ['text/plain', 'text/xml', 'application/xml', 'image/svg'], true)) {
            $mime = 'image/svg+xml';
        }
        abort_unless(isset(self::ALLOWED[$mime]), 422, 'فقط تصویر jpg، png، webp، gif، svg یا ویدیوی mp4 مجاز است.');

        $ext = self::ALLOWED[$mime];
        $dir = 'uploads/'.now()->format('Y/m');
        $name = Str::random(24).'.'.$ext;
        $rel = "{$dir}/{$name}";
        $abs = public_path($rel);
        File::ensureDirectoryExists(dirname($abs));

        if ($ext === 'svg') {
            $clean = $this->sanitizeSvg((string) file_get_contents($file->getRealPath()));
            abort_if($clean === null, 422, 'فایل SVG معتبر نیست.');
            file_put_contents($abs, $clean);
            $width = $height = null;
        } else {
            $file->move(dirname($abs), $name);
            [$width, $height] = str_starts_with($mime, 'image/') ? (@getimagesize($abs) ?: [null, null]) : [null, null];
        }

        return Media::create([
            'user_id' => $userId,
            'path' => $rel,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 250),
            'mime' => $mime,
            'size' => (int) @filesize($abs),
            'width' => $width,
            'height' => $height,
            'variants' => in_array($ext, ['svg', 'gif', 'mp4'], true) ? null : $this->makeVariants($abs, $dir, $name, $mime, $width),
        ]);
    }

    public function delete(Media $media): void
    {
        foreach (array_filter([$media->path, ...array_values($media->variants ?? [])]) as $path) {
            File::delete(public_path($path));
        }
        $media->delete();
    }

    /** smaller WebP copies with GD; skipped silently if GD is missing */
    private function makeVariants(string $source, string $dir, string $name, string $mime, ?int $width): ?array
    {
        if (! function_exists('imagecreatetruecolor') || ! function_exists('imagewebp') || ! $width) {
            return null;
        }

        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($source),
            'image/png' => @imagecreatefrompng($source),
            'image/webp' => @imagecreatefromwebp($source),
            default => false,
        };
        if (! $src) {
            return null;
        }

        $variants = [];
        $base = pathinfo($name, PATHINFO_FILENAME);
        foreach (self::SIZES as $key => $target) {
            if ($width <= $target) {
                continue;
            }
            $scaled = imagescale($src, $target);
            if (! $scaled) {
                continue;
            }
            imagealphablending($scaled, false);
            imagesavealpha($scaled, true);
            $rel = "{$dir}/{$base}-{$key}.webp";
            if (imagewebp($scaled, public_path($rel), 82)) {
                $variants[$key] = $rel;
            }
            imagedestroy($scaled);
        }
        imagedestroy($src);

        return $variants ?: null;
    }

    /** strips scripts and event handlers from SVG (served from this domain) */
    private function sanitizeSvg(string $svg): ?string
    {
        if (stripos($svg, '<!ENTITY') !== false) {
            return null;
        }

        $doc = new DOMDocument;
        $prev = libxml_use_internal_errors(true);
        $ok = $doc->loadXML($svg, LIBXML_NONET);
        libxml_use_internal_errors($prev);
        if (! $ok || strtolower($doc->documentElement?->localName ?? '') !== 'svg') {
            return null;
        }

        $remove = [];
        foreach ($doc->getElementsByTagName('*') as $el) {
            if (in_array(strtolower($el->localName), ['script', 'foreignobject', 'iframe', 'embed', 'object'], true)) {
                $remove[] = $el;

                continue;
            }
            foreach (iterator_to_array($el->attributes) as $attr) {
                $n = strtolower($attr->nodeName);
                $v = strtolower(trim($attr->nodeValue));
                if (str_starts_with($n, 'on') || (in_array($n, ['href', 'xlink:href'], true) && str_starts_with($v, 'javascript:'))) {
                    $el->removeAttributeNode($attr);
                }
            }
        }
        foreach ($remove as $el) {
            $el->parentNode?->removeChild($el);
        }

        return $doc->saveXML($doc->documentElement);
    }
}
