<?php
namespace AIStudio\Modules\Forum\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Forum\Service;
use AIStudio\Services\ServiceContainer;

echo "=== FORUM MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $threads = $service->listThreads();
    if (count($threads) < 2) {
        echo "✗ Forum list invalid\n";
        exit(1);
    }
    $created = $service->createThread(['title' => 'New topic']);
    if (!$created) {
        echo "✗ Create thread failed\n";
        exit(1);
    }
    echo "✓ Forum workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

