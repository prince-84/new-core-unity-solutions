<?php

namespace App\Http\Controllers;

use App\Support\WebpConverter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SummernoteUploadController extends Controller
{
    /**
     * Summernote image upload (sirf logged-in admin, route middleware).
     * Image seedha public/cms-uploads/summernote/ mein save hoti hai taake
     * storage symlink na ho tab bhi UI par image dikhe.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,gif,webp,svg,avif', 'max:10240'],
        ]);

        $file = $request->file('file');
        $dir = 'cms-uploads/summernote/' . now()->format('Y/m');
        File::ensureDirectoryExists(public_path($dir));

        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $ext = strtolower((string) $file->getClientOriginalExtension());
        $sourcePath = $file->getRealPath();

        if ($sourcePath && WebpConverter::isConvertibleExtension($ext)) {
            $webpFilename = $name . '-' . Str::random(8) . '.webp';
            $webpDest = public_path($dir . '/' . $webpFilename);
            if (WebpConverter::convertToWebp($sourcePath, $webpDest)) {
                return response()->json(['url' => asset($dir . '/' . $webpFilename)]);
            }
        }

        $filename = $name . '-' . Str::random(8) . '.' . $ext;
        $file->move(public_path($dir), $filename);

        return response()->json(['url' => asset($dir . '/' . $filename)]);
    }
}
