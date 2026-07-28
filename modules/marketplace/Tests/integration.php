<?php
namespace AIStudio\Modules\Marketplace\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Marketplace\Service;
use AIStudio\Services\ServiceContainer;

echo "=== MARKETPLACE MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());

    $list = $service->listItems();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Marketplace items missing\n";
        exit(1);
    }

    $created = $service->createItem(['name' => 'New Pack', 'category' => 'tools']);
    if (!$created['ok']) {
        echo "✗ Create item failed\n";
        exit(1);
    }

    echo "✓ Marketplace workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

