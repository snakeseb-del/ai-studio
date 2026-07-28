<?php
namespace AIStudio\Modules\Registry\Tests;

require dirname(__DIR__, 3) . '/bootstrap.php';

use AIStudio\Modules\Registry\Service;

echo "=== REGISTRY MODULE INTEGRATION TEST ===\n";

$service = new Service();
$list = $service->listEntries();
if (!$list['ok'] || count($list['data']) < 2) {
    echo "✗ Registry list invalid\n";
    exit(1);
}
$created = $service->createEntry(['name' => 'Feature flag', 'value' => 'on']);
if (!$created['ok']) {
    echo "✗ Registry create failed\n";
    exit(1);
}

echo "✓ Registry workflow completed\n";
echo "\n✅ ALL TESTS PASSED!\n";

