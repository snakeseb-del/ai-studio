<?php
namespace AIStudio\Modules\MemoryManager\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\MemoryManager\Api;
use AIStudio\Modules\MemoryManager\Repository;
use AIStudio\Modules\MemoryManager\Services\MemoryService;

echo "=== MEMORY MANAGER MODULE INTEGRATION TEST ===\n";

try {
    $repo = new Repository();
    $service = new MemoryService($repo);
    $api = new Api($service);

    $created = $api->handleAction('create', ['type' => 'context', 'key' => 'demo', 'value' => 'ok']);
    if (!$created['ok']) {
        echo "✗ Create memory failed\n";
        exit(1);
    }

    $listed = $api->handleAction('list', ['type' => 'context']);
    if (!$listed['ok'] || count($listed['data'] ?? []) < 1) {
        echo "✗ List memory failed\n";
        exit(1);
    }

    echo "✓ Memory manager workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

