<?php
namespace AIStudio\Modules\PluginManager\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\PluginManager\Service;
use AIStudio\Services\ServiceContainer;

echo "=== PLUGIN MANAGER MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());

    $list = $service->listPlugins();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Initial plugin list is invalid\n";
        exit(1);
    }

    $created = $service->createPlugin(['name' => 'Test Plugin', 'version' => '1.0.0']);
    if (!$created['ok']) {
        echo "✗ Create plugin failed\n";
        exit(1);
    }

    $get = $service->getPlugin($created['data']['id']);
    if (!$get['ok'] || ($get['data']['name'] ?? '') !== 'Test Plugin') {
        echo "✗ Get plugin failed\n";
        exit(1);
    }

    echo "✓ Plugin manager workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

