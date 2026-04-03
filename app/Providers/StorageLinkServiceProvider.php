<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class StorageLinkServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Auto-create storage link if it doesn't exist
        $this->createStorageLink();
    }

    /**
     * Create storage symlink automatically
     */
    private function createStorageLink(): void
    {
        $publicStorage = public_path('storage');
        $appPublic = storage_path('app/public');

        // Check if symlink already exists
        if (File::exists($publicStorage)) {
            return;
        }

        // Check if target directory exists
        if (!File::exists($appPublic)) {
            File::makeDirectory($appPublic, 0755, true);
        }

        // Create symlink based on OS
        if (PHP_OS_FAMILY === 'Windows') {
            // Windows - create junction or copy
            $this->createWindowsLink($publicStorage, $appPublic);
        } else {
            // Linux/Mac - create symbolic link
            $this->createUnixLink($publicStorage, $appPublic);
        }
    }

    /**
     * Create link on Windows
     */
    private function createWindowsLink(string $link, string $target): void
    {
        try {
            // Try to create junction (admin rights not required)
            exec("mklink /J \"{$link}\" \"{$target}\" 2>&1", $output, $returnCode);
            
            if ($returnCode !== 0) {
                // If junction fails, copy the directory
                $this->copyDirectory($target, $link);
            }
        } catch (\Exception $e) {
            // Fallback: copy directory
            $this->copyDirectory($target, $link);
        }
    }

    /**
     * Create link on Unix/Linux/Mac
     */
    private function createUnixLink(string $link, string $target): void
    {
        try {
            @symlink($target, $link);
        } catch (\Exception $e) {
            // If symlink fails, copy the directory
            $this->copyDirectory($target, $link);
        }
    }

    /**
     * Copy directory as fallback
     */
    private function copyDirectory(string $source, string $destination): void
    {
        if (!File::exists($destination)) {
            File::copyDirectory($source, $destination);
        }
    }
}
