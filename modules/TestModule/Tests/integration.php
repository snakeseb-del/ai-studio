<?php
require_once __DIR__ . '/../../../bootstrap.php';

use AIStudio\Modules\TestModule\Service;
use AIStudio\Services\ServiceContainer;

$service = new Service(new ServiceContainer());
$data = $service->getSampleData();

if (!isset($data['items']) || !is_array($data['items']) || count($data['items']) === 0) {
    throw new RuntimeException('TestModule service should return sample items');
}

echo "=== TESTMODULE INTEGRATION TEST ===\n";
echo "✓ TestModule workflow completed\n";
echo "✅ ALL TESTS PASSED!\n";
