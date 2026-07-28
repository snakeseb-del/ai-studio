<?php
namespace AIStudio\Modules\AgentManager\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\AgentManager\Service;
use AIStudio\Services\ServiceContainer;

echo "=== AGENT MANAGER MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $list = $service->listAgents();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Agent list invalid\n";
        exit(1);
    }

    $created = $service->createAgent(['name' => 'Review Agent']);
    if (!$created['ok']) {
        echo "✗ Create agent failed\n";
        exit(1);
    }

    echo "✓ Agent manager workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

