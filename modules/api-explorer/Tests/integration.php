<?php
namespace AIStudio\Modules\ApiExplorer\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\ApiExplorer\Service;
use AIStudio\Services\ServiceContainer;

echo "=== API EXPLORER MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $list = $service->listEndpoints();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Endpoint list invalid\n";
        exit(1);
    }

    $created = $service->createEndpoint(['name' => 'Ping', 'path' => '/api/ping']);
    if (!$created['ok']) {
        echo "✗ Create endpoint failed\n";
        exit(1);
    }

    echo "✓ API explorer workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

