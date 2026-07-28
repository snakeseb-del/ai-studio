<?php
namespace AIStudio\Modules\WorkflowBuilder\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\WorkflowBuilder\Service;
use AIStudio\Services\ServiceContainer;

echo "=== WORKFLOW BUILDER MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());

    $list = $service->listWorkflows();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Workflow list invalid\n";
        exit(1);
    }

    $created = $service->createWorkflow(['name' => 'QA Flow', 'steps' => ['lint', 'test']]);
    if (!$created['ok']) {
        echo "✗ Create workflow failed\n";
        exit(1);
    }

    echo "✓ Workflow builder workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

