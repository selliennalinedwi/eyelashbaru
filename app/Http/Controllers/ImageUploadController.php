<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ImageUploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|string'
        ]);

        // Decode base64 image
        $imageData = $request->input('image');
        $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $imageData = base64_decode($imageData);

        // Generate unique filename
        $filename = 'uploads/' . uniqid() . '.jpg';

        // Save image using Intervention Image
        $image = Image::make($imageData);
        $image->save(storage_path('app/public/' . $filename));

        return response()->json([
            'success' => true,
            'path' => Storage::url($filename)
        ]);
    }
}