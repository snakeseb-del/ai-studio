<?php
namespace AIStudio\Modules\Logs\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Logs\Service;
use AIStudio\Services\ServiceContainer;

echo "=== LOGS MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $list = $service->listEntries();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Log entries invalid\n";
        exit(1);
    }

    $created = $service->createEntry(['level' => 'info', 'message' => 'Test entry']);
    if (!$created['ok']) {
        echo "✗ Create log entry failed\n";
        exit(1);
    }

    echo "✓ Logs workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

