<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class FileConverterService
{
    /** @var list<string> */
    public const IMAGE_FORMATS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'avif'];

    /** Max upload size in kilobytes (10 MB) */
    public const MAX_KB = 10240;

    /**
     * Convert uploaded file based on conversion type.
     *
     * @return array{path:string,download_name:string,mime:string}
     */
    public function convert(UploadedFile $file, string $type, ?string $targetFormat = null): array
    {
        $workDir = storage_path('app/conversions/'.Str::uuid()->toString());
        File::ensureDirectoryExists($workDir);

        try {
            return match ($type) {
                'pdf-to-word' => $this->convertWithLibreOffice($file, $workDir, 'docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
                'word-to-pdf' => $this->convertWithLibreOffice($file, $workDir, 'pdf', 'application/pdf'),
                'image' => $this->convertImage($file, $workDir, $targetFormat ?: 'png'),
                default => throw new RuntimeException('Unsupported conversion type.'),
            };
        } catch (\Throwable $e) {
            File::deleteDirectory($workDir);
            throw $e;
        }
    }

    /**
     * @return array{path:string,download_name:string,mime:string}
     */
    private function convertWithLibreOffice(UploadedFile $file, string $workDir, string $outExt, string $mime): array
    {
        $soffice = $this->findLibreOffice();
        if (! $soffice) {
            throw new RuntimeException('Document conversion is temporarily unavailable (LibreOffice not installed).');
        }

        $originalName = $file->getClientOriginalName();
        $inputExt = strtolower($file->getClientOriginalExtension()) ?: 'bin';
        $inputName = 'input.'.$inputExt;
        $inputPath = $workDir.'/'.$inputName;
        $file->move($workDir, $inputName);

        $profileDir = $workDir.'/lo-profile';
        File::ensureDirectoryExists($profileDir);

        $envPrefix = sprintf(
            'HOME=%s SAL_USE_VCLPLUGIN=svp',
            escapeshellarg($workDir)
        );

        $inFilter = $outExt === 'docx' && str_ends_with(strtolower($inputPath), '.pdf')
            ? ' --infilter='.escapeshellarg('writer_pdf_import')
            : '';

        $cmd = sprintf(
            '%s %s --headless --nologo --nofirststartwizard --norestore "-env:UserInstallation=file://%s"%s --convert-to %s --outdir %s %s 2>&1',
            $envPrefix,
            escapeshellarg($soffice),
            $profileDir,
            $inFilter,
            escapeshellarg($outExt),
            escapeshellarg($workDir),
            escapeshellarg($inputPath)
        );

        $output = [];
        $code = 0;
        exec($cmd, $output, $code);

        $base = pathinfo($inputName, PATHINFO_FILENAME);
        $resultPath = $workDir.'/'.$base.'.'.$outExt;

        // LibreOffice sometimes writes with slightly different casing/extension
        if (! is_file($resultPath)) {
            $matches = File::glob($workDir.'/*.'.$outExt);
            if (! empty($matches)) {
                $resultPath = $matches[0];
            }
        }

        if (! is_file($resultPath)) {
            $detail = trim(implode(' ', array_slice($output, 0, 5)));
            throw new RuntimeException('Conversion failed. Please upload a valid file and try again.'.($detail ? ' '.$detail : ''));
        }

        $originalBase = pathinfo($originalName, PATHINFO_FILENAME) ?: 'converted';

        return [
            'path' => $resultPath,
            'download_name' => Str::slug($originalBase).'.'.$outExt,
            'mime' => $mime,
            'cleanup_dir' => $workDir,
        ];
    }

    /**
     * @return array{path:string,download_name:string,mime:string,cleanup_dir:string}
     */
    private function convertImage(UploadedFile $file, string $workDir, string $targetFormat): array
    {
        $targetFormat = strtolower($targetFormat);
        if ($targetFormat === 'jpeg') {
            $targetFormat = 'jpg';
        }

        if (! in_array($targetFormat, self::IMAGE_FORMATS, true)) {
            throw new RuntimeException('Unsupported target image format.');
        }

        $originalName = $file->getClientOriginalName();
        $sourcePath = $workDir.'/source';
        $file->move($workDir, 'source');

        $imageInfo = @getimagesize($sourcePath);
        if (! $imageInfo) {
            throw new RuntimeException('Invalid or unsupported image file.');
        }

        $src = $this->createImageResource($sourcePath, $imageInfo[2]);
        if (! $src) {
            throw new RuntimeException('Could not read the source image.');
        }

        // Flatten transparency onto white for JPEG/BMP
        if (in_array($targetFormat, ['jpg', 'bmp'], true) && (imageistruecolor($src) || imagecolortransparent($src) >= 0)) {
            $w = imagesx($src);
            $h = imagesy($src);
            $canvas = imagecreatetruecolor($w, $h);
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefilledrectangle($canvas, 0, 0, $w, $h, $white);
            imagecopy($canvas, $src, 0, 0, 0, 0, $w, $h);
            imagedestroy($src);
            $src = $canvas;
        }

        $outPath = $workDir.'/converted.'.$targetFormat;
        $ok = match ($targetFormat) {
            'jpg' => imagejpeg($src, $outPath, 90),
            'png' => imagepng($src, $outPath, 6),
            'webp' => function_exists('imagewebp') ? imagewebp($src, $outPath, 90) : false,
            'gif' => imagegif($src, $outPath),
            'bmp' => function_exists('imagebmp') ? imagebmp($src, $outPath) : false,
            'avif' => function_exists('imageavif') ? imageavif($src, $outPath, 60) : false,
            default => false,
        };

        imagedestroy($src);

        if (! $ok || ! is_file($outPath)) {
            throw new RuntimeException("Failed to convert image to {$targetFormat}. This format may not be supported on the server.");
        }

        $originalBase = pathinfo($originalName, PATHINFO_FILENAME) ?: 'converted';
        $mime = match ($targetFormat) {
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'avif' => 'image/avif',
            default => 'application/octet-stream',
        };

        return [
            'path' => $outPath,
            'download_name' => Str::slug($originalBase).'.'.$targetFormat,
            'mime' => $mime,
            'cleanup_dir' => $workDir,
        ];
    }

    /**
     * @return \GdImage|resource|false
     */
    private function createImageResource(string $path, int $type)
    {
        return match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG => imagecreatefrompng($path),
            IMAGETYPE_GIF => imagecreatefromgif($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($path) : false,
            IMAGETYPE_BMP => function_exists('imagecreatefrombmp') ? imagecreatefrombmp($path) : false,
            IMAGETYPE_AVIF => function_exists('imagecreatefromavif') ? imagecreatefromavif($path) : false,
            default => false,
        };
    }

    private function findLibreOffice(): ?string
    {
        foreach (['/usr/bin/soffice', '/usr/bin/libreoffice', 'soffice', 'libreoffice'] as $bin) {
            if ($bin[0] === '/' && is_executable($bin)) {
                return $bin;
            }
            $which = trim((string) shell_exec('command -v '.escapeshellarg($bin).' 2>/dev/null'));
            if ($which !== '' && is_executable($which)) {
                return $which;
            }
        }

        return null;
    }

    public function libreOfficeAvailable(): bool
    {
        return $this->findLibreOffice() !== null;
    }

    /**
     * Delete conversion work directories older than the given number of minutes.
     *
     * @return array{deleted:int,kept:int}
     */
    public function cleanupOlderThan(int $minutes = 10): array
    {
        $root = storage_path('app/conversions');
        File::ensureDirectoryExists($root);

        $cutoff = now()->subMinutes($minutes)->getTimestamp();
        $deleted = 0;
        $kept = 0;

        foreach (File::directories($root) as $dir) {
            $mtime = File::lastModified($dir);
            if ($mtime <= $cutoff) {
                File::deleteDirectory($dir);
                $deleted++;
            } else {
                $kept++;
            }
        }

        // Also remove any stray loose files in the root
        foreach (File::files($root) as $file) {
            if ($file->getMTime() <= $cutoff) {
                File::delete($file->getPathname());
                $deleted++;
            }
        }

        return compact('deleted', 'kept');
    }
}
