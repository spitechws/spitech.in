<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class BaseAdminController extends Controller
{
    /**
     * Upload a file to the specified directory
     * 
     * @param UploadedFile $file
     * @param string $directory Directory name (e.g., 'services', 'blog', 'sliders')
     * @param string|null $subDirectory Optional subdirectory (e.g., 'images', 'videos')
     * @return array ['path' => relative path, 'url' => full URL]
     */
    protected function uploadFile(UploadedFile $file, string $directory, ?string $subDirectory = null): array
    {
        try {
            // Build the storage path
            $storagePath = trim($directory, '/');
            
            if ($subDirectory) {
                $storagePath .= '/' . trim($subDirectory, '/');
            }
            
            // Generate unique filename with timestamp
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName = time() . '_' . Str::random(10) . '.' . $extension;
            
            // Store file using Laravel's storage system
            $path = $file->storeAs("public/{$storagePath}", $fileName);
            
            // Remove 'public/' from path for database storage
            $relativePath = str_replace('public/', '', $path);
            
            // Generate public URL
            $url = Storage::url($relativePath);
            
            return [
                'success' => true,
                'path' => $relativePath,
                'url' => $url,
                'original_name' => $originalName,
                'size' => $file->getSize(),
            ];
            
        } catch (\Exception $e) {
            \Log::error("File upload failed: " . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'File upload failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Delete a file from storage
     * 
     * @param string $path Relative path (e.g., 'services/image.jpg')
     * @return bool
     */
    protected function deleteFile(string $path): bool
    {
        try {
            if (empty($path)) {
                return false;
            }
            
            // Check if file exists
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                return true;
            }
            
            return false;
            
        } catch (\Exception $e) {
            \Log::error("File deletion failed for {$path}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Upload and replace a file (delete old + upload new)
     * 
     * @param UploadedFile $newFile
     * @param string|null $oldPath Old file path to delete
     * @param string $directory Storage directory
     * @param string|null $subDirectory Optional subdirectory
     * @return array
     */
    protected function uploadAndReplace(UploadedFile $newFile, ?string $oldPath, string $directory, ?string $subDirectory = null): array
    {
        // Delete old file if exists
        if ($oldPath) {
            $this->deleteFile($oldPath);
        }
        
        // Upload new file
        return $this->uploadFile($newFile, $directory, $subDirectory);
    }

    /**
     * Handle file upload from request
     * 
     * @param \Illuminate\Http\Request $request
     * @param string $fieldName Input field name
     * @param string $directory Storage directory
     * @param string|null $subDirectory Optional subdirectory
     * @param string|null $existingPath Existing file path (for replacement)
     * @return string|null Relative path or null
     */
    protected function handleUpload($request, string $fieldName, string $directory, ?string $subDirectory = null, ?string $existingPath = null): ?string
    {
        if ($request->hasFile($fieldName)) {
            $file = $request->file($fieldName);
            $result = $this->uploadAndReplace($file, $existingPath, $directory, $subDirectory);
            
            if ($result['success']) {
                return $result['path'];
            }
            
            throw new \Exception("Failed to upload {$fieldName}: " . ($result['error'] ?? 'Unknown error'));
        }
        
        return $existingPath;
    }

    /**
     * Validate file upload
     * 
     * @param \Illuminate\Http\Request $request
     * @param string $fieldName
     * @param array $rules
     * @return bool
     */
    protected function validateFile($request, string $fieldName, array $rules = []): bool
    {
        if (!$request->hasFile($fieldName)) {
            return false;
        }
        
        $defaultRules = [
            'image' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB default
            'document' => 'mimes:pdf,doc,docx,txt,xlsx|max:10240', // 10MB
            'video' => 'mimes:mp4,avi,mov,wmv,flv|max:51200', // 50MB
        ];
        
        $rule = $rules['type'] ?? 'image';
        $validationRule = $rules['custom'] ?? ($defaultRules[$rule] ?? $defaultRules['image']);
        
        return true; // Validation will be done in controller
    }

    /**
     * Get file size in human readable format
     * 
     * @param int $bytes
     * @return string
     */
    protected function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Sanitize filename
     * 
     * @param string $filename
     * @return string
     */
    protected function sanitizeFilename(string $filename): string
    {
        // Remove special characters and spaces
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        return $filename;
    }
}
