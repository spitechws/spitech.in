<?php
/**
 * 🔧 SpiTech Storage Diagnostic & Fix Script
 * Run this file in browser: http://127.0.0.1:8000/fix-storage.php
 * ⚠️ IMPORTANT: Delete this file after fixing!
 */

echo "<!DOCTYPE html>
<html>
<head>
    <title>SpiTech Storage Fix</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 20px auto; padding: 20px; background: #f5f5f5; }
        h2 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; }
        h3 { color: #34495e; margin-top: 30px; }
        .success { color: #27ae60; font-weight: bold; }
        .error { color: #e74c3c; font-weight: bold; }
        .warning { color: #f39c12; font-weight: bold; }
        .info { color: #3498db; }
        pre { background: #fff; padding: 15px; border-radius: 5px; border-left: 4px solid #3498db; overflow-x: auto; }
        .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
        .btn-danger { background: #e74c3c; }
        .btn-success { background: #27ae60; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #3498db; color: white; }
    </style>
</head>
<body>";

echo "<h2>🔧 SpiTech Storage Diagnostic & Auto Fix</h2>";
echo "<pre>";

// 1. Check Laravel base path
$basePath = dirname(__FILE__);
echo "<span class='info'>📁 Base Path:</span> " . $basePath . "\n\n";

// 2. Create storage directories
echo "<h3>📂 Step 1: Checking Storage Directories</h3>";
$directories = [
    'storage/app/public',
    'storage/app/public/admin',
    'storage/app/public/admin/logo',
    'storage/app/public/sliders/images',
    'storage/app/public/blog',
    'storage/app/public/products',
    'storage/app/public/services',
    'storage/app/public/partners',
    'storage/app/public/testimonials',
    'storage/app/public/testimonials/images',
    'storage/app/public/categories',
    'storage/app/public/brands',
    'storage/app/public/job_applications/resumes',
    'storage/app/public/internships/resumes',
    'storage/logs',
    'storage/framework',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'public/storage',
];

$created = 0;
$exists = 0;

foreach ($directories as $dir) {
    $fullPath = $basePath . '/' . $dir;
    if (!is_dir($fullPath)) {
        if (@mkdir($fullPath, 0755, true)) {
            echo "<span class='success'>✅ Created:</span> $dir\n";
            $created++;
        } else {
            echo "<span class='error'>❌ Failed to create:</span> $dir\n";
        }
    } else {
        echo "<span class='success'>✅ Exists:</span> $dir\n";
        $exists++;
    }
}

echo "\n<span class='info'>📊 Result:</span> $exists exist, $created created\n\n";

// 3. Check/Create public/storage symlink
echo "<h3>🔗 Step 2: Storage Symlink</h3>";
$publicStorage = $basePath . '/public/storage';
$target = $basePath . '/storage/app/public';

echo "Target: $target\n";
echo "Link: $publicStorage\n\n";

if (is_link($publicStorage)) {
    $currentTarget = readlink($publicStorage);
    if ($currentTarget === $target) {
        echo "<span class='success'>✅ Symlink exists and correct</span> → $currentTarget\n";
    } else {
        echo "<span class='warning'>⚠️ Symlink exists but points to wrong location:</span> $currentTarget\n";
        echo "Attempting to fix...\n";
        @unlink($publicStorage);
        if (@symlink($target, $publicStorage)) {
            echo "<span class='success'>✅ Symlink fixed!</span>\n";
        } else {
            echo "<span class='error'>❌ Failed to fix symlink</span>\n";
        }
    }
} elseif (is_dir($publicStorage)) {
    echo "<span class='warning'>⚠️ public/storage is a directory, not a symlink</span>\n";
    echo "Renaming to backup...\n";
    $backupName = $publicStorage . '_backup_' . time();
    @rename($publicStorage, $backupName);
    
    if (@symlink($target, $publicStorage)) {
        echo "<span class='success'>✅ Symlink created successfully!</span>\n";
    } else {
        echo "<span class='error'>❌ Failed to create symlink</span>\n";
    }
} else {
    echo "Attempting to create symlink...\n";
    
    // Method 1: PHP symlink()
    if (function_exists('symlink')) {
        if (@symlink($target, $publicStorage)) {
            echo "<span class='success'>✅ Symlink created using PHP symlink()!</span>\n";
        } else {
            echo "<span class='warning'>⚠️ PHP symlink() failed, trying alternative...</span>\n";
            
            // Method 2: exec/jshell
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                // Windows
                $cmd = "mklink /J \"$publicStorage\" \"$target\"";
                $output = [];
                @exec($cmd, $output, $returnCode);
                if (is_dir($publicStorage)) {
                    echo "<span class='success'>✅ Junction created (Windows)!</span>\n";
                } else {
                    echo "<span class='error'>❌ Windows junction failed</span>\n";
                }
            } else {
                // Linux/Mac
                $cmd = "ln -s \"$target\" \"$publicStorage\" 2>&1";
                $output = [];
                @exec($cmd, $output, $returnCode);
                if (is_link($publicStorage)) {
                    echo "<span class='success'>✅ Symlink created using exec(ln -s)!</span>\n";
                } else {
                    echo "<span class='error'>❌ exec(ln -s) failed</span>\n";
                }
            }
        }
    }
    
    // Method 3: If all else fails, copy method
    if (!is_link($publicStorage) && !is_dir($publicStorage)) {
        echo "<span class='warning'>⚠️ Creating directory instead of symlink (fallback)</span>\n";
        @mkdir($publicStorage, 0755, true);
        echo "<span class='info'>ℹ️ You may need to manually copy files from storage/app/public to public/storage</span>\n";
    }
}

echo "\n";

// 4. Check and fix permissions
echo "<h3>🔒 Step 3: Checking Permissions</h3>";
$checkFolders = [
    $basePath . '/storage',
    $basePath . '/storage/app',
    $basePath . '/storage/app/public',
    $basePath . '/storage/logs',
    $basePath . '/storage/framework',
    $basePath . '/bootstrap/cache',
];

echo "<table>";
echo "<tr><th>Folder</th><th>Permissions</th><th>Writable</th><th>Status</th></tr>";

foreach ($checkFolders as $folder) {
    if (is_dir($folder)) {
        $perms = substr(sprintf('%o', fileperms($folder)), -4);
        $writable = is_writable($folder);
        $status = $writable ? '<span class="success">✅ OK</span>' : '<span class="error">❌ Fix needed</span>';
        
        // Try to fix if not writable
        if (!$writable) {
            @chmod($folder, 0755);
            if (is_writable($folder)) {
                $status = '<span class="success">✅ Fixed</span>';
            }
        }
        
        $writableText = $writable ? '<span class="success">Yes</span>' : '<span class="error">No</span>';
        echo "<tr><td>$folder</td><td>$perms</td><td>$writableText</td><td>$status</td></tr>";
    } else {
        echo "<tr><td>$folder</td><td colspan='3'><span class='error'>❌ Not found</span></td></tr>";
    }
}
echo "</table>\n\n";

// 5. Test file upload
echo "<h3>📝 Step 4: Testing File Upload</h3>";
$testFile = $basePath . '/storage/app/public/test_' . time() . '.txt';
if (@file_put_contents($testFile, 'Test file created at ' . date('Y-m-d H:i:s'))) {
    echo "<span class='success'>✅ Test file created successfully!</span>\n";
    echo "<span class='info'>📍 Access URL:</span> /storage/" . basename($testFile) . "\n";
    
    // Check if accessible via web
    $testUrl = "http://127.0.0.1:8000/storage/" . basename($testFile);
    echo "<span class='info'>🌐 Test URL:</span> <a href='$testUrl' target='_blank'>$testUrl</a>\n";
    
    @unlink($testFile);
    echo "<span class='success'>✅ Test file cleaned up</span>\n";
} else {
    echo "<span class='error'>❌ Cannot create test file - Check permissions!</span>\n";
}

echo "\n";

// 6. Check existing uploaded files
echo "<h3>📷 Step 5: Existing Uploaded Files</h3>";
$uploadPaths = [
    'Products' => $basePath . '/storage/app/public/products',
    'Blog Images' => $basePath . '/storage/app/public/blog',
    'Slider Images' => $basePath . '/storage/app/public/sliders/images',
    'Services' => $basePath . '/storage/app/public/services',
    'Partners' => $basePath . '/storage/app/public/partners',
    'Testimonials' => $basePath . '/storage/app/public/testimonials',
];

echo "<table>";
echo "<tr><th>Type</th><th>Path</th><th>Files</th><th>Status</th></tr>";

foreach ($uploadPaths as $name => $path) {
    if (is_dir($path)) {
        $files = glob($path . '/*.{jpg,jpeg,png,gif,webp,pdf,doc,docx}', GLOB_BRACE);
        $fileCount = count($files);
        $status = $fileCount > 0 ? "<span class='success'>✅ $fileCount files</span>" : '<span class="info">ℹ️ Empty</span>';
        echo "<tr><td>$name</td><td>$path</td><td>$fileCount</td><td>$status</td></tr>";
    } else {
        echo "<tr><td>$name</td><td>$path</td><td>-</td><td><span class='error'>❌ Not found</span></td></tr>";
    }
}
echo "</table>\n\n";

// 7. Clear cache
echo "<h3>🗑️ Step 6: Clearing Laravel Cache</h3>";
$cacheDirs = [
    $basePath . '/bootstrap/cache',
    $basePath . '/storage/framework/cache',
    $basePath . '/storage/framework/views',
];

foreach ($cacheDirs as $dir) {
    if (is_dir($dir)) {
        $files = glob($dir . '/*');
        $deleted = 0;
        foreach ($files as $file) {
            if (is_file($file) && !str_contains($file, '.gitkeep')) {
                @unlink($file);
                $deleted++;
            }
        }
        echo "<span class='success'>✅ Cleared " . basename($dir) . ":</span> $deleted files\n";
    }
}

echo "\n";
echo str_repeat("=", 80) . "\n";
echo "<span class='success'>🎉 Diagnostic & Fix Complete!</span>\n\n";

// Final status
echo "<h3>✅ Final Status</h3>";
$allGood = true;

if (!is_dir($basePath . '/storage/app/public')) {
    echo "<span class='error'>❌ Storage directory issue - Manual fix needed</span>\n";
    $allGood = false;
}

if (!is_link($basePath . '/public/storage') && !is_dir($basePath . '/public/storage')) {
    echo "<span class='error'>❌ Storage link issue - Manual fix needed</span>\n";
    echo "<span class='info'>Run:</span> php artisan storage:link\n";
    $allGood = false;
}

if ($allGood) {
    echo "<span class='success'>✅ All storage configurations look good!</span>\n";
    echo "<span class='info'>📍 Test upload at:</span> <a href='http://127.0.0.1:8000/admin/products' target='_blank'>Admin Products</a>\n";
}

echo "</pre>";

echo "<hr>";
echo "<div style='margin-top: 20px;'>";
echo "<a href='http://127.0.0.1:8000/admin/products' class='btn btn-success'>📦 Go to Products</a>";
echo "<a href='http://127.0.0.1:8000/admin/sliders' class='btn'>🖼️ Go to Sliders</a>";
echo "<a href='http://127.0.0.1:8000/admin/blog-posts' class='btn'>📝 Go to Blog</a>";
echo "</div>";

echo "<div style='margin-top: 30px; padding: 15px; background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 5px;'>";
echo "<strong>⚠️ IMPORTANT SECURITY WARNING:</strong><br>";
echo "Delete this file immediately after fixing! File location: <code>" . __FILE__ . "</code><br>";
echo "<a href='javascript:if(confirm(\"Are you sure you want to delete this file?\")) { window.location.href=\"?delete=1\"; }' class='btn btn-danger'>🗑️ Delete This File Now</a>";
echo "</div>";

// Self-delete functionality
if (isset($_GET['delete']) && $_GET['delete'] == '1') {
    echo "<hr><pre>";
    if (@unlink(__FILE__)) {
        echo "<span class='success'>✅ File deleted successfully!</span>\n";
        echo "<span class='info'>Redirecting to admin in 3 seconds...</span>\n";
        echo "<meta http-equiv='refresh' content='3;url=http://127.0.0.1:8000/admin/products'>";
    } else {
        echo "<span class='error'>❌ Failed to delete file. Please delete manually:</span>\n";
        echo __FILE__ . "\n";
    }
    echo "</pre>";
}

echo "</body></html>";
