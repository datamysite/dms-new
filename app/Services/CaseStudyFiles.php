<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Files uploaded for case studies in the admin panel. They go to public/storage/case-studies/ (git-ignored, like the other
 * admin uploads). Paths are returned from the project root, e.g. "public/storage/case-studies/nike-....jpg".
 *
 * The 16 original files in public/case-studies/v2/ are tracked in git and are never deleted from here.
 */
class CaseStudyFiles
{
    public const DIR = 'public/storage/case-studies/';

    public const COVER_WIDTH = 1080;

    public const COVER_HEIGHT = 605;

    /** Can this server create the cover and its WebP versions? */
    public function canMakeCovers(): bool
    {
        return function_exists('imagecreatefromstring') && function_exists('imagejpeg') && function_exists('imagewebp');
    }

    public function storePdf(UploadedFile $file, string $name): string
    {
        $this->ensureDir();
        $filename = $this->baseName($name) . '.pdf';
        $file->move(base_path(self::DIR), $filename);

        return self::DIR . $filename;
    }

    /**
     * Centre-crops the upload to 1080x605 and writes name.jpg plus name.webp, name-w480.webp and name-w960.webp
     * (v2_img() builds the srcset from those). Returns the .jpg path.
     */
    public function storeCover(UploadedFile $file, string $name): string
    {
        if (!$this->canMakeCovers()) {
            throw new RuntimeException('This server cannot create WebP images: enable the PHP "gd" extension (with WebP support) and try again.');
        }
        $source = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (!$source) {
            throw new RuntimeException('The cover image could not be read. Please upload a JPG, PNG or WebP file.');
        }
        $this->ensureDir();
        $base = $this->baseName($name);
        $w = imagesx($source);
        $h = imagesy($source);
        $scale = max(self::COVER_WIDTH / $w, self::COVER_HEIGHT / $h);
        $cropW = (int) min($w, round(self::COVER_WIDTH / $scale));
        $cropH = (int) min($h, round(self::COVER_HEIGHT / $scale));

        $cover = $this->resample($source, (int) (($w - $cropW) / 2), (int) (($h - $cropH) / 2), $cropW, $cropH, self::COVER_WIDTH, self::COVER_HEIGHT);
        $path = base_path(self::DIR . $base);
        $ok = imagejpeg($cover, $path . '.jpg', 80) && imagewebp($cover, $path . '.webp', 75);
        foreach ([480 => 269, 960 => 538] as $width => $height) {
            $small = $this->resample($cover, 0, 0, self::COVER_WIDTH, self::COVER_HEIGHT, $width, $height);
            $ok = imagewebp($small, $path . '-w' . $width . '.webp', 75) && $ok;
        }
        if (!$ok) {
            $this->delete(self::DIR . $base . '.jpg');
            throw new RuntimeException('The cover image could not be saved. Check that public/storage/case-studies is writable.');
        }

        return self::DIR . $base . '.jpg';
    }

    /** Deletes an uploaded file (and a cover's WebP versions). Anything outside the upload folder is left alone. */
    public function delete(?string $path): void
    {
        $path = (string) $path;
        if (!Str::startsWith($path, self::DIR) || basename($path) !== Str::after($path, self::DIR)) {
            return;
        }
        $files = [$path];
        if (Str::endsWith($path, '.jpg')) {
            $base = Str::beforeLast($path, '.jpg');
            array_push($files, $base . '.webp', $base . '-w480.webp', $base . '-w960.webp');
        }
        foreach ($files as $f) {
            File::delete(base_path($f));
        }
    }

    private function resample($source, int $x, int $y, int $w, int $h, int $toW, int $toH)
    {
        $out = imagecreatetruecolor($toW, $toH);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255)); /* transparent PNGs get a white background */
        imagecopyresampled($out, $source, 0, 0, $x, $y, $toW, $toH, $w, $h);

        return $out;
    }

    private function ensureDir(): void
    {
        File::ensureDirectoryExists(base_path(self::DIR));
    }

    /* a new name for every upload: images and PDFs are cached for a year under their address */
    private function baseName(string $name): string
    {
        return (Str::limit(Str::slug($name), 60, '') ?: 'case-study') . '-' . date('ymdHis') . '-' . Str::lower(Str::random(4));
    }
}
