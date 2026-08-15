<?php
$target = __DIR__ . '/../public/storage';
if (is_link($target)) {
    unlink($target);
    echo "Unlinked symlink.\n";
} elseif (is_dir($target)) {
    exec("rmdir /s /q " . escapeshellarg($target), $out, $ret);
    echo "Removed dir. Code: $ret\n";
} else {
    echo "public/storage does not exist.\n";
}

// verify
if (file_exists($target) || is_link($target)) {
    echo "Still there!\n";
} else {
    echo "Gone forever!\n";
}
