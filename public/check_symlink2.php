<?php
$publicStoragePath = __DIR__ . '/storage';

if (!file_exists($publicStoragePath)) {
    echo "public/storage does not exist.\n";
} else {
    echo "public/storage exists.\n";
    echo "Is Dir: " . (is_dir($publicStoragePath) ? 'Yes' : 'No') . "\n";
    echo "Is Link: " . (is_link($publicStoragePath) ? 'Yes' : 'No') . "\n";
    echo "Is File: " . (is_file($publicStoragePath) ? 'Yes' : 'No') . "\n";
    
    if (is_link($publicStoragePath)) {
        echo "Points to: " . readlink($publicStoragePath) . "\n";
    }
}
