<?php
namespace AIStudio\Modules\Documentation\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Documentation\Service;
use AIStudio\Services\ServiceContainer;

echo "=== DOCUMENTATION MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());

    $list = $service->listDocs();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Documentation list missing entries\n";
        exit(1);
    }

    $created = $service->createDoc(['title' => 'Release Notes', 'category' => 'changelog']);
    if (!$created['ok']) {
        echo "✗ Create doc failed\n";
        exit(1);
    }

    echo "✓ Documentation workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

