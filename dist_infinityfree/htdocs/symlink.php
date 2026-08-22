<?php
// Boiyets Fitness Gym - InfinityFree Storage Link Helper
$target = __DIR__ . '/../core/storage/app/public';
$link = __DIR__ . '/storage';

if (file_exists($link)) {
    echo "Storage directory already exists!";
} else {
    if (symlink($target, $link)) {
        echo "Storage symlink created successfully! You can now delete symlink.php.";
    } else {
        echo "Symlink creation failed. Please check folder permissions.";
    }
}