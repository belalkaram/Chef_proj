<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ImageController extends Controller
{
    public function serveRecipeImage($filename)
    {
        try {
            // Security: validate filename
            if (!preg_match('/^[a-zA-Z0-9_\-\.]+\.(jpg|jpeg|png|gif|webp)$/i', $filename)) {
                abort(404, 'Invalid filename');
            }

            $path = 'recipes/' . $filename;
            
            // Check if file exists in public disk
            if (!Storage::disk('public')->exists($path)) {
                // Try direct path as fallback
                $directPath = storage_path('app/public/recipes/' . $filename);
                if (!file_exists($directPath)) {
                    abort(404, 'Image not found');
                }
                
                return response()->file($directPath, [
                    'Content-Type' => mime_content_type($directPath),
                    'Cache-Control' => 'public, max-age=31536000',
                ]);
            }

            $fullPath = Storage::disk('public')->path($path);
            
            // Get mime type
            $mimeType = Storage::disk('public')->mimeType($path);
            
            // Return file response with proper headers
            return response()->file($fullPath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=31536000', // Cache for 1 year
                'Access-Control-Allow-Origin' => '*',
            ]);
            
        } catch (\Exception $e) {
            abort(500, 'Error serving image: ' . $e->getMessage());
        }
    }
}
