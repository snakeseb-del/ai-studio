<?php
namespace AIStudio\Modules\ComponentExplorer\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\ComponentExplorer\Service;
use AIStudio\Services\ServiceContainer;

echo "=== COMPONENT EXPLORER MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $list = $service->listComponents();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Component list invalid\n";
        exit(1);
    }

    $created = $service->createComponent(['name' => 'Tabs', 'type' => 'ui']);
    if (!$created['ok']) {
        echo "✗ Create component failed\n";
        exit(1);
    }

    echo "✓ Component explorer workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

