<?php
namespace AIStudio\Modules\Monitoring\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Monitoring\Service;
use AIStudio\Services\ServiceContainer;

echo "=== MONITORING MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $list = $service->listMetrics();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Metrics invalid\n";
        exit(1);
    }

    $created = $service->createMetric(['name' => 'Disk', 'value' => '12%']);
    if (!$created['ok']) {
        echo "✗ Create metric failed\n";
        exit(1);
    }

    echo "✓ Monitoring workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

