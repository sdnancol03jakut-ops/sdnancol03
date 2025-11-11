<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherPhotoController extends Controller
{
    /**
     * Upload teacher profile photo
     */
    public function upload(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
            'teacher_name' => 'required|string',
        ]);

        try {
            $file = $request->file('photo');
            $teacherName = $request->input('teacher_name');
            
            // Create safe filename from teacher name
            $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $teacherName);
            $extension = $file->getClientOriginalExtension();
            $filename = $safeName . '_' . time() . '.' . $extension;
            
            // Store in public/teacher-photos directory
            $path = $file->storeAs('teacher-photos', $filename, 'public');
            
            // Get URL
            $url = Storage::url($path);
            
            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil diupload!',
                'url' => $url,
                'path' => $path
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get teacher photo URL
     */
    public function getPhoto(Request $request)
    {
        $teacherName = $request->input('teacher_name');
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $teacherName);
        
        // Find latest photo for this teacher
        $files = Storage::disk('public')->files('teacher-photos');
        $teacherPhotos = array_filter($files, function($file) use ($safeName) {
            $filename = basename($file);
            return strpos($filename, $safeName . '_') === 0;
        });
        
        if (!empty($teacherPhotos)) {
            // Get the latest file
            usort($teacherPhotos, function($a, $b) {
                $pathA = storage_path('app/public/' . $a);
                $pathB = storage_path('app/public/' . $b);
                return filemtime($pathA) < filemtime($pathB);
            });
            
            $latestPhoto = $teacherPhotos[0];
            $url = Storage::disk('public')->url($latestPhoto);
            
            return response()->json([
                'success' => true,
                'url' => $url
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Foto tidak ditemukan'
        ], 404);
    }
}

