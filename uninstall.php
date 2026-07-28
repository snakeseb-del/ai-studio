<?php
/**
 * Uninstaller for AI Development Studio (safe): removes only files created
 * inside ai-development-studio/storage and does not touch host project files.
 */
require_once __DIR__ . '/bootstrap.php';

$storage = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage';
if (!is_dir($storage)) {
    echo "No storage folder to remove.\n";
    exit(0);
}

$files = glob($storage . DIRECTORY_SEPARATOR . '*');
foreach ($files as $f) {
    if (is_file($f)) {
        @unlink($f);
        echo "Removed: " . basename($f) . "\n";
    }
}

echo "AI Development Studio storage cleared.\n";
