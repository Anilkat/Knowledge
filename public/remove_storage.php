<?php
$publicStoragePath = __DIR__ . '/storage';

if (file_exists($publicStoragePath) && is_dir($publicStoragePath)) {
    // Remove recursively
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($publicStoragePath, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );

    foreach ($files as $fileinfo) {
        $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
        $todo($fileinfo->getRealPath());
    }

    rmdir($publicStoragePath);
    echo "Removed public/storage directory.\n";
} else {
    echo "public/storage directory does not exist or is not a directory.\n";
}
