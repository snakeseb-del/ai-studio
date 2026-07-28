<?php
namespace AIStudio\Modules\Context\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Context\Service;
use AIStudio\Services\ServiceContainer;

echo "=== CONTEXT MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $list = $service->listSnapshots();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Snapshot list invalid\n";
        exit(1);
    }

    $created = $service->createSnapshot(['label' => 'Manual Snapshot', 'summary' => 'Created during test']);
    if (!$created['ok']) {
        echo "✗ Create snapshot failed\n";
        exit(1);
    }

    echo "✓ Context workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

