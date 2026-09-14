<?php

namespace App\Http\Controllers;

use App\Services\FileConverterService;
use App\Services\PageViewTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FileConverterController extends Controller
{
    public function index(Request $request, PageViewTracker $tracker, FileConverterService $converter)
    {
        $pageViews = $tracker->track('free-file-converter', $request);

        return view('frontend.file-converter', [
            'pageViews' => $pageViews,
            'libreOfficeAvailable' => $converter->libreOfficeAvailable(),
            'imageFormats' => FileConverterService::IMAGE_FORMATS,
        ]);
    }

    public function convert(Request $request, FileConverterService $converter)
    {
        $request->validate([
            'type' => 'required|in:pdf-to-word,word-to-pdf,image',
            'file' => 'required|file|max:'.FileConverterService::MAX_KB,
            'target_format' => 'nullable|string|in:'.implode(',', FileConverterService::IMAGE_FORMATS),
        ]);

        $type = $request->string('type')->toString();
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());

        $error = match (true) {
            $type === 'pdf-to-word' && $ext !== 'pdf' => 'Please upload a PDF file.',
            $type === 'word-to-pdf' && ! in_array($ext, ['doc', 'docx', 'odt', 'rtf'], true) => 'Please upload a Word document (DOC, DOCX, ODT, or RTF).',
            $type === 'image' && ! in_array($ext, FileConverterService::IMAGE_FORMATS, true) => 'Please upload a supported image (JPG, PNG, WEBP, GIF, BMP, AVIF).',
            default => null,
        };

        if ($error) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $error], 422);
            }

            return back()->withErrors(['file' => $error]);
        }

        try {
            set_time_limit(180);
            $result = $converter->convert($file, $type, $request->input('target_format'));
        } catch (\Throwable $e) {
            \Log::warning('File conversion failed: '.$e->getMessage());

            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage() ?: 'Conversion failed.'], 500);
            }

            return back()->withErrors(['file' => $e->getMessage() ?: 'Conversion failed.']);
        }

        $path = $result['path'];
        $downloadName = $result['download_name'];
        $mime = $result['mime'];
        $cleanupDir = $result['cleanup_dir'] ?? dirname($path);

        return response()->streamDownload(function () use ($path, $cleanupDir) {
            echo File::get($path);
            File::deleteDirectory($cleanupDir);
        }, $downloadName, [
            'Content-Type' => $mime,
        ]);
    }
}
