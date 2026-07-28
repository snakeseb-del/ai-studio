<?php
namespace AIStudio\Modules\ModelManager\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\ModelManager\Service;
use AIStudio\Services\ServiceContainer;

echo "=== MODEL MANAGER MODULE INTEGRATION TEST ===\n";

try {
    echo "[1] Creating service instance...\n";
    $service = new Service(new ServiceContainer());
    echo "✓ Service created\n";

    echo "\n[2] Creating a model...\n";
    $created = $service->createModel('gpt-4', 'openai', ['max_tokens' => 2048]);
    if (!$created['ok']) {
        echo "✗ Create failed: " . ($created['error'] ?? 'unknown') . "\n";
        exit(1);
    }
    $modelId = $created['data']['id'];
    echo "✓ Model created: " . $modelId . "\n";

    echo "\n[3] Listing models...\n";
    $list = $service->listModels();
    if (!$list['ok'] || count($list['data']) < 1) {
        echo "✗ List failed\n";
        exit(1);
    }
    echo "✓ Models listed: " . count($list['data']) . "\n";

    echo "\n[4] Retrieving model...\n";
    $get = $service->getModel($modelId);
    if (!$get['ok'] || ($get['data']['name'] ?? '') !== 'gpt-4') {
        echo "✗ Get failed\n";
        exit(1);
    }
    echo "✓ Model retrieved\n";

    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}

