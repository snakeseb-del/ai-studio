<?php
namespace AIStudio\Modules\Plugins\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Plugins\Service;
use AIStudio\Services\ServiceContainer;

echo "=== PLUGINS MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $plugins = $service->listPlugins();
    if (count($plugins) < 2) {
        echo "✗ Plugins list invalid\n";
        exit(1);
    }
    $created = $service->createPlugin(['name' => 'Insights']);
    if (!$created) {
        echo "✗ Create plugin failed\n";
        exit(1);
    }
    echo "✓ Plugins workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

