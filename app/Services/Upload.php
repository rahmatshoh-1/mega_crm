<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Upload {
    static function image ($base64Image, $path = 'images') {
        preg_match("/^data:image\/(.*);base64/i", $base64Image, $match);
        $extension = $match[1] ?? 'png';

        // Clean base64
        $base64Data = preg_replace('/^data:image\/.*;base64,/', '', $base64Image);
        $base64Data = str_replace(' ', '+', $base64Data);
        $imageData = base64_decode($base64Data);

        if ($imageData === false) {
            throw new \Exception('Invalid base64 image data');
        }

        // Generate filename
        $filename = Str::uuid() . '.' . $extension;
        $originalPath = $path . '/' . $filename;

        Storage::disk('public')->put($originalPath, $imageData, 'public');

        return "/storage/$originalPath";
    }
}